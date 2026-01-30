/**
 * Cookie Consent Banner
 *
 * GDPR-compliant cookie consent with localStorage persistence.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    var STORAGE_KEY = 'pk_cookie_consent';

    function init() {
        var banner = document.getElementById('cookie-consent');
        if (!banner) return;

        // Check if consent has already been given
        var consent = localStorage.getItem(STORAGE_KEY);
        if (consent) return;

        // Show banner
        banner.hidden = false;

        var acceptBtn = banner.querySelector('.cookie-consent__btn--accept');
        var declineBtn = banner.querySelector('.cookie-consent__btn--decline');

        if (acceptBtn) {
            acceptBtn.addEventListener('click', function () {
                setConsent('accepted');
                hideBanner(banner);
            });
        }

        if (declineBtn) {
            declineBtn.addEventListener('click', function () {
                setConsent('declined');
                hideBanner(banner);
            });
        }
    }

    function setConsent(value) {
        try {
            localStorage.setItem(STORAGE_KEY, value);
        } catch (e) {
            // localStorage may be unavailable in private browsing
        }
    }

    function hideBanner(banner) {
        banner.style.opacity = '0';
        banner.style.transform = 'translateY(100%)';
        setTimeout(function () {
            banner.hidden = true;
        }, 300);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
