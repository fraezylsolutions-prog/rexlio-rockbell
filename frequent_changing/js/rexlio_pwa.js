/* Rexlio - install the app.
 *
 * ONE THING TO BE CLEAR ABOUT: a browser will not let a page open the install
 * dialog on its own. Chrome fires beforeinstallprompt, we keep it, and the
 * dialog only opens from a real tap. So "auto prompt" here means the BANNER
 * appears by itself on the dashboard; the system dialog follows the tap. Any
 * code claiming to install without a gesture is silently doing nothing.
 */
(function () {
    var BASE = (function () {
        var m = document.querySelector('script[src*="rexlio_pwa.js"]');
        return m ? m.src.replace(/frequent_changing\/js\/rexlio_pwa\.js.*$/, '') : '/';
    })();

    var SNOOZE_KEY = 'ir_install_snoozed_until';
    var SNOOZE_DAYS = 14;
    var deferred = null;

    function installed() {
        return (window.matchMedia && window.matchMedia('(display-mode: standalone)').matches)
            || window.navigator.standalone === true;
    }
    function snoozed() {
        try {
            var t = parseInt(localStorage.getItem(SNOOZE_KEY) || '0', 10);
            return t > Date.now();
        } catch (e) { return false; }   /* private window: just show it */
    }
    function snooze() {
        try { localStorage.setItem(SNOOZE_KEY, String(Date.now() + SNOOZE_DAYS * 864e5)); } catch (e) {}
    }
    function onDashboard() {
        return /\/dashboard(\/|$)/i.test(location.pathname) || location.pathname.replace(/\/+$/, '') === BASE.replace(/^https?:\/\/[^/]+/, '').replace(/\/+$/, '');
    }
    function isIos() {
        return /iphone|ipad|ipod/i.test(navigator.userAgent)
            || (navigator.platform === 'MacIntel' && navigator.maxTouchPoints > 1);
    }

    /* ------------------------------------------------------------- banner -- */
    function banner(opts) {
        if (document.querySelector('.ir-install-bar')) { return; }
        var d = document.createElement('div');
        d.className = 'ir-install-bar';
        d.setAttribute('role', 'dialog');
        d.setAttribute('aria-label', 'Install Rexlio');
        d.innerHTML =
            '<img src="' + BASE + 'assets/pwa/pwa-192.png" alt="" width="40" height="40" style="border-radius:8px;flex:0 0 auto">' +
            '<div style="flex:1 1 auto;min-width:0">' +
              '<div style="font-weight:600;font-size:13.5px">' + opts.title + '</div>' +
              '<div style="font-size:12px;opacity:.75;margin-top:1px">' + opts.body + '</div>' +
            '</div>' +
            (opts.action ? '<button type="button" class="ir-install-go">' + opts.action + '</button>' : '') +
            '<button type="button" class="ir-install-no" aria-label="Not now">&times;</button>';

        d.style.cssText = 'position:fixed;left:16px;right:16px;bottom:16px;z-index:10000;' +
            'display:flex;gap:12px;align-items:center;max-width:460px;margin:0 auto;' +
            'padding:12px 14px;border-radius:12px;background:#11151c;color:#e8eaed;' +
            'box-shadow:0 10px 30px rgba(0,0,0,.35);font:14px system-ui,-apple-system,"Segoe UI",sans-serif';

        var go = d.querySelector('.ir-install-go');
        if (go) {
            go.style.cssText = 'font:inherit;font-weight:600;font-size:13px;padding:.5rem .9rem;border:0;' +
                'border-radius:8px;background:#4C8DFF;color:#fff;cursor:pointer;flex:0 0 auto';
            go.addEventListener('click', opts.onAction);
        }
        var no = d.querySelector('.ir-install-no');
        no.style.cssText = 'font:inherit;font-size:20px;line-height:1;padding:.25rem .5rem;border:0;' +
            'border-radius:8px;background:transparent;color:inherit;opacity:.6;cursor:pointer;flex:0 0 auto';
        no.addEventListener('click', function () { snooze(); d.remove(); });

        document.body.appendChild(d);
    }

    function close() {
        var b = document.querySelector('.ir-install-bar');
        if (b) { b.remove(); }
    }

    /* --------------------------------------------------------- the prompt -- */
    window.addEventListener('beforeinstallprompt', function (e) {
        /* Hold it back so the banner can be shown where it belongs, in Rexlio's
           own styling, rather than wherever the browser decides to put its own. */
        e.preventDefault();
        deferred = e;
        if (!installed() && !snoozed() && onDashboard()) { show(); }
    });

    function show() {
        banner({
            title: 'Install Rexlio on this device',
            body: 'Opens full screen, without the browser bars.',
            action: 'Install',
            onAction: function () {
                if (!deferred) { close(); return; }
                var p = deferred;
                deferred = null;
                close();
                p.prompt();
                p.userChoice.then(function (c) {
                    /* Declining is an answer. Asking again next time somebody opens
                       the dashboard is how a prompt becomes something people learn
                       to dismiss without reading. */
                    if (c && c.outcome !== 'accepted') { snooze(); }
                });
            }
        });
    }

    /* iOS has no beforeinstallprompt and never will; Safari only offers Share ->
       Add to Home Screen. Saying so is more use than silence on an iPad till. */
    function showIos() {
        banner({
            title: 'Add Rexlio to the Home Screen',
            body: 'Tap Share, then "Add to Home Screen".',
            action: '',
            onAction: function () {}
        });
    }

    /* Anything can open it: a menu item, a settings button. */
    window.irInstallApp = function () {
        if (installed()) { alert('Rexlio is already installed on this device.'); return; }
        if (deferred) { show(); return; }
        if (isIos())  { showIos(); return; }
        alert('This browser has not offered an install yet. It needs HTTPS, and Chrome '
            + 'asks only after the site has been used once or twice. Try reloading, '
            + 'or use the browser menu: "Install app" / "Add to Home screen".');
    };

    window.addEventListener('appinstalled', function () {
        close();
        try { localStorage.removeItem(SNOOZE_KEY); } catch (e) {}
    });

    /* iOS gets its hint on the dashboard too, since no event will ever arrive. */
    document.addEventListener('DOMContentLoaded', function () {
        if (isIos() && !installed() && !snoozed() && onDashboard()) { setTimeout(showIos, 1200); }
    });
})();
