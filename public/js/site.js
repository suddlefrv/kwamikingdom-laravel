(function () {
    'use strict';

    function setupAdBlockGate() {
        var gate = document.getElementById('kk-adblock-gate');
        var app = document.getElementById('app');

        if (!gate || !app) {
            return;
        }

        function blockSite() {
            gate.hidden = false;
            app.setAttribute('aria-hidden', 'true');
            document.body.classList.add('kk-adblock-gated');
        }

        if (window.kkAdScriptBlocked === true) {
            blockSite();
            return;
        }

        window.addEventListener('kk-ad-script-blocked', blockSite, { once: true });
        window.setTimeout(function () {
            if (window.kkAdScriptLoaded !== true) {
                blockSite();
            }
        }, 3000);
    }

    function setupPageTransitions() {
        var body = document.body;
        var transitionDelay = 180;

        function finishEnter() {
            body.classList.add('kk-page-ready');
            body.classList.remove('kk-page-leaving');
            body.removeAttribute('aria-busy');
        }

        function isInternalPageLink(link, event) {
            if (!link || event.defaultPrevented || event.button !== 0) {
                return false;
            }
            if (event.metaKey || event.ctrlKey || event.shiftKey || event.altKey) {
                return false;
            }
            if (link.target && link.target !== '_self') {
                return false;
            }
            if (link.hasAttribute('download') || link.dataset.noTransition !== undefined) {
                return false;
            }

            var rawHref = link.getAttribute('href');
            if (!rawHref || rawHref.charAt(0) === '#' || rawHref.indexOf('javascript:') === 0) {
                return false;
            }

            try {
                var destination = new URL(rawHref, window.location.href);
                return destination.origin === window.location.origin
                    && destination.href !== window.location.href
                    && (destination.pathname !== window.location.pathname
                        || destination.search !== window.location.search);
            } catch (error) {
                return false;
            }
        }

        window.addEventListener('DOMContentLoaded', finishEnter);
        window.addEventListener('pageshow', finishEnter);
        document.addEventListener('click', function (event) {
            var link = event.target.closest ? event.target.closest('a') : null;
            if (!isInternalPageLink(link, event)) {
                return;
            }

            event.preventDefault();
            body.classList.add('kk-page-leaving');
            body.setAttribute('aria-busy', 'true');
            window.setTimeout(function () {
                window.location.href = link.href;
            }, transitionDelay);
        });
    }

    function setupEnhancements() {
        if (typeof window.LazyLoad === 'function') {
            var lazyLoadInstance = new window.LazyLoad({});
            window.addEventListener('DOMContentLoaded', function () {
                lazyLoadInstance.update();
            });
        }

        if (typeof window.AOS !== 'undefined' && typeof window.AOS.init === 'function') {
            window.AOS.init({ duration: 1100 });
        }

        window.addEventListener('load', function () {
            var loader = document.getElementById('loader');
            if (!loader) {
                return;
            }
            loader.style.opacity = '0';
            window.setTimeout(function () {
                loader.style.display = 'none';
            }, 500);
        });
    }

    function showConsoleWarning() {
        var language = (document.documentElement.lang || '').toLowerCase();
        var isTurkish = language.indexOf('tr') === 0;
        var title = isTurkish ? 'Dikkat: Geliştirici konsolu' : 'Stop: Developer console';
        var message = isTurkish
            ? 'Bu alan Kwami Kingdom tarafından kullanılan geliştirici araçlarıdır. Buraya bilmediğiniz kodları yapıştırmayın veya çalıştırmayın. Kötü amaçlı kodlar hesabınıza ve kişisel bilgilerinize erişebilir.'
            : 'This area contains developer tools used by Kwami Kingdom. Do not paste or run code here unless you fully understand it. Malicious code can access your account and personal information.';
        var help = isTurkish
            ? 'Güvenliğiniz için şüpheli kodları çalıştırmadan önce bu konsolu kapatın.'
            : 'For your safety, close this console before running anything you do not understand.';

        if (typeof console === 'undefined' || typeof console.log !== 'function') {
            return;
        }

        console.log('%c' + title, 'color:#c084fc;font-size:20px;font-weight:800;line-height:1.5;');
        console.log('%c' + message, 'color:#f8fafc;font-size:13px;line-height:1.7;');
        console.log('%c' + help, 'color:#fbbf24;font-size:12px;font-weight:700;line-height:1.7;');
    }

    document.documentElement.classList.add('kk-transition-enabled');
    showConsoleWarning();
    setupAdBlockGate();
    setupPageTransitions();
    setupEnhancements();
}());
