/* Rexlio service worker - browser push.
 *
 * The push itself carries NO data. It is a tickle: the browser vendor is told
 * only "wake this device", never what the alert says. The worker then asks
 * Rexlio directly, over the session cookie the browser already has, so takings
 * figures and guest names never pass through Google's or Mozilla's relays.
 */
self.addEventListener('activate', function (e) { e.waitUntil(self.clients.claim()); });

self.addEventListener('push', function (event) {
    event.waitUntil(
        fetch(new URL('notification/latest', self.registration.scope).href, {
            credentials: 'include',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
        .then(function (r) { return r.ok ? r.json() : null; })
        .then(function (d) {
            if (!d || !d.ok || !d.item) {
                /* The spec requires a visible notification for every push, or
                   the browser eventually revokes permission. */
                return self.registration.showNotification('Rexlio', {
                    body: 'You have a new notification.',
                    tag: 'rexlio-generic'
                });
            }
            return self.registration.showNotification(d.item.title || 'Rexlio', {
                body: d.item.body || '',
                tag: 'rexlio-' + d.item.id,
                requireInteraction: !!d.item.critical,
                data: { url: d.item.url || self.registration.scope },
                badge: self.registration.scope + 'images/icon-badge.png'
            });
        })
        .catch(function () {
            return self.registration.showNotification('Rexlio', {
                body: 'You have a new notification.',
                tag: 'rexlio-generic'
            });
        })
    );
});

self.addEventListener('notificationclick', function (event) {
    event.notification.close();
    var url = (event.notification.data && event.notification.data.url) || self.registration.scope;
    event.waitUntil(
        self.clients.matchAll({ type: 'window', includeUncontrolled: true }).then(function (list) {
            for (var i = 0; i < list.length; i++) {
                if (list[i].url.indexOf(self.registration.scope) === 0 && 'focus' in list[i]) {
                    list[i].navigate(url);
                    return list[i].focus();
                }
            }
            if (self.clients.openWindow) { return self.clients.openWindow(url); }
        })
    );
});

/* ---------------------------------------------------------------- install --
 * A service worker with no fetch handler is not installable: Chrome will not
 * offer "Install app" however complete the manifest is. So there has to be one.
 *
 * It deliberately caches NOTHING of the application. A till that served
 * yesterday's JavaScript out of a cache would take payments through yesterday's
 * code, and we have already been bitten this week by a two-second opcache
 * window doing a milder version of the same thing. Every request goes to the
 * network, untouched.
 *
 * The single exception is a NAVIGATION that fails because the network is gone,
 * which on a venue's wifi happens several times a night. That gets a small
 * offline page baked in here - not a cached copy of Rexlio, just an honest
 * "you are offline" with a retry.
 */
const IR_OFFLINE = 'rexlio-offline-v1';
const IR_OFFLINE_PAGE = `<!doctype html><html lang="en"><head><meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1"><title>Offline</title>
<style>body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;
background:#0f1115;color:#e8eaed;font:15px/1.5 system-ui,-apple-system,Segoe UI,sans-serif;text-align:center}
.b{max-width:22rem;padding:2rem}h1{font-size:1.1rem;margin:0 0 .5rem}p{margin:0 0 1.25rem;opacity:.75;font-size:.9rem}
button{font:inherit;padding:.6rem 1.2rem;border:0;border-radius:.5rem;background:#4C8DFF;color:#fff;cursor:pointer}</style>
</head><body><div class="b"><h1>Rexlio is offline</h1>
<p>This device has lost its connection. Orders already on the till are safe and will send when it is back.</p>
<button onclick="location.reload()">Try again</button></div></body></html>`;

self.addEventListener('install', function (event) {
    self.skipWaiting();
    event.waitUntil(
        caches.open(IR_OFFLINE).then(function (c) {
            return c.put('offline', new Response(IR_OFFLINE_PAGE, {
                headers: { 'Content-Type': 'text/html; charset=utf-8' }
            }));
        }).catch(function () { /* a device with no storage quota still installs */ })
    );
});

self.addEventListener('fetch', function (event) {
    /* Only navigations are touched, and only when the network refuses. Anything
       else - every script, every XHR, every receipt print - is left entirely
       alone, which is what keeps this from ever serving stale app code. */
    if (event.request.mode !== 'navigate') { return; }
    event.respondWith(
        fetch(event.request).catch(function () {
            return caches.open(IR_OFFLINE)
                .then(function (c) { return c.match('offline'); })
                .then(function (r) { return r || new Response('Offline', { status: 503 }); });
        })
    );
});
