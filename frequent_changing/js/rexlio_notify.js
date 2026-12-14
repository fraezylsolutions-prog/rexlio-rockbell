/* Rexlio notifications - the bell, and asking the browser for push.
 *
 * The bell polls. It does not hold a socket open: a POS runs for sixteen hours
 * on a till that sleeps, and a dropped socket that never reconnects is a bell
 * that goes quiet without telling anyone. A poll that fails simply tries again.
 */
(function () {
    if (typeof window.IR_BASE === 'undefined') {
        var m = document.querySelector('script[src*="rexlio_notify.js"]');
        window.IR_BASE = m ? m.src.replace(/frequent_changing\/js\/rexlio_notify\.js.*$/, '') : '/';
    }
    var BASE   = window.IR_BASE;
    var bellLi = document.querySelector('.ir-bell-li');
    if (!bellLi) { return; }

    var badge = bellLi.querySelector('.ir-bell-count');
    var list  = bellLi.querySelector('.ir-bell-list');
    var known = 0;

    function esc(s) {
        return String(s == null ? '' : s).replace(/[&<>"']/g, function (c) {
            return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
        });
    }

    function render(d) {
        if (!d || !d.ok) { return; }
        if (d.count > 0) { badge.textContent = d.count > 99 ? '99+' : d.count; badge.style.display = ''; }
        else { badge.style.display = 'none'; }

        if (!d.items || !d.items.length) {
            list.innerHTML = '<div style="padding:18px 12px;text-align:center;opacity:.6;font-size:12px;">Nothing yet.</div>';
        } else {
            var h = '';
            for (var i = 0; i < d.items.length; i++) {
                var it = d.items[i];
                h += '<a href="' + esc(it.url || '#') + '" class="ir-bell-item" data-id="' + it.id + '"'
                   + ' style="display:block;padding:9px 12px;border-bottom:1px solid rgba(0,0,0,.06);'
                   + 'text-decoration:none;' + (it.unread ? 'background:rgba(229,57,53,.06);' : '') + '">'
                   + '<div style="font-size:12px;font-weight:600;' + (it.critical ? 'color:#e53935;' : '') + '">'
                   + (it.critical ? '&#9888; ' : '') + esc(it.title)
                   + (it.test ? ' <span style="font-weight:400;opacity:.6;">(test)</span>' : '')
                   + '</div>'
                   + '<div style="font-size:11px;opacity:.75;white-space:pre-line;margin-top:2px;">'
                   + esc(String(it.body || '').slice(0, 160)) + '</div>'
                   + '<div style="font-size:10px;opacity:.5;margin-top:3px;">' + esc(it.when || '') + '</div>'
                   + '</a>';
            }
            list.innerHTML = h;
        }

        /* A new alert while the page is open should be noticed without the
           staff member having to look at the corner of the screen. */
        if (d.count > known && known !== 0) { ping(); }
        known = d.count;
    }

    function ping() {
        try {
            var C = window.AudioContext || window.webkitAudioContext;
            if (!C) { return; }
            var ctx = new C(), o = ctx.createOscillator(), g = ctx.createGain();
            o.connect(g); g.connect(ctx.destination);
            o.frequency.value = 880; g.gain.value = 0.07;
            o.start(); o.stop(ctx.currentTime + 0.12);
        } catch (e) { /* a blocked audio context must never break the bell */ }
    }

    function poll() {
        fetch(BASE + 'notification/bell', { credentials: 'same-origin',
              headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(function (r) { return r.ok ? r.json() : null; })
            .then(render)
            .catch(function () { /* offline till: try again next tick */ });
    }

    function markRead(id) {
        var b = new FormData(); if (id) { b.append('id', id); }
        return fetch(BASE + 'notification/read', { method: 'POST', body: b,
                     credentials: 'same-origin', headers: { 'X-Requested-With': 'XMLHttpRequest' } });
    }

    bellLi.addEventListener('click', function (e) {
        var all = e.target.closest('.ir-bell-readall');
        if (all) { e.preventDefault(); markRead(0).then(poll); return; }
        var item = e.target.closest('.ir-bell-item');
        if (item) { markRead(item.getAttribute('data-id')); }
    });

    poll();
    setInterval(poll, 30000);
    document.addEventListener('visibilitychange', function () { if (!document.hidden) { poll(); } });

    /* ---------------------------------------------------------------- push --
       Only ever on a click, and only if the server says push is on. Asking for
       notification permission on page load is how a site gets permanently
       blocked by the browser before anyone has decided they want it.
    ------------------------------------------------------------------------ */
    function b64ToU8(s) {
        var pad = '='.repeat((4 - s.length % 4) % 4);
        var raw = atob((s + pad).replace(/-/g, '+').replace(/_/g, '/'));
        var out = new Uint8Array(raw.length);
        for (var i = 0; i < raw.length; i++) { out[i] = raw.charCodeAt(i); }
        return out;
    }

    window.irEnablePush = function () {
        if (!('serviceWorker' in navigator) || !('PushManager' in window)) {
            alert('This browser cannot do push notifications.'); return;
        }
        if (location.protocol !== 'https:' && location.hostname !== 'localhost') {
            alert('Push needs HTTPS. On localhost it works without it.'); return;
        }
        fetch(BASE + 'notification/vapid', { credentials: 'same-origin' })
          .then(function (r) { return r.json(); })
          .then(function (d) {
            if (!d.ok) { alert(d.error || 'Push is not available.'); return; }
            return Notification.requestPermission().then(function (p) {
                if (p !== 'granted') { alert('You did not allow notifications.'); return; }
                return navigator.serviceWorker.register(BASE + 'rexlio-sw.js', { scope: BASE })
                  .then(function (reg) { return navigator.serviceWorker.ready.then(function () { return reg; }); })
                  .then(function (reg) {
                    return reg.pushManager.getSubscription().then(function (existing) {
                        return existing || reg.pushManager.subscribe({
                            userVisibleOnly: true,
                            applicationServerKey: b64ToU8(d.key)
                        });
                    });
                  })
                  .then(function (sub) {
                    var j = sub.toJSON(), b = new FormData();
                    b.append('endpoint', j.endpoint);
                    b.append('p256dh', (j.keys && j.keys.p256dh) || '');
                    b.append('auth',   (j.keys && j.keys.auth)   || '');
                    return fetch(BASE + 'notification/subscribe', { method: 'POST', body: b,
                                 credentials: 'same-origin' }).then(function (r) { return r.json(); });
                  })
                  .then(function (r) {
                    alert(r && r.ok ? 'This device will now receive Rexlio alerts.'
                                    : 'Could not save this device: ' + ((r && r.error) || 'unknown'));
                  });
            });
          })
          .catch(function (e) { alert('Push setup failed: ' + e.message); });
    };

    /* If this browser already subscribed, keep the worker registered so a
       reinstall or a cleared cache quietly repairs itself. */
    if ('serviceWorker' in navigator && window.Notification && Notification.permission === 'granted') {
        navigator.serviceWorker.register(BASE + 'rexlio-sw.js', { scope: BASE }).catch(function () {});
    }
})();
