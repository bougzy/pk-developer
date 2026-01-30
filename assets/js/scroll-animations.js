/**
 * Scroll Animations
 *
 * IntersectionObserver-based reveal animations for elements with data-animate.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    function init() {
        var elements = document.querySelectorAll('[data-animate]');
        if (!elements.length) return;

        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReducedMotion) {
            // Make all elements visible immediately
            elements.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        if (!('IntersectionObserver' in window)) {
            // Fallback: show all
            elements.forEach(function (el) {
                el.classList.add('is-visible');
            });
            return;
        }

        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            },
            {
                threshold: 0.1,
                rootMargin: '0px 0px -50px 0px',
            }
        );

        elements.forEach(function (el) {
            observer.observe(el);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
