/* Rexlio service worker - browser push.
 *
 * The push itself carries NO data. It is a tickle: the browser vendor is told
 * only "wake this device", never what the alert says. The worker then asks
 * Rexlio directly, over the session cookie the browser already has, so takings
 * figures and guest names never pass through Google's or Mozilla's relays.
 */
self.addEventListener('install',  function (e) { self.skipWaiting(); });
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
