/**
 * Skill Bars Animation
 *
 * Animates skill bar fill width when scrolled into view.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    function init() {
        var bars = document.querySelectorAll('.skill-bar__fill');

        if (!bars.length) return;

        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        if (prefersReducedMotion) {
            // Set immediately without animation
            bars.forEach(function (bar) {
                bar.style.transition = 'none';
                bar.style.width = bar.dataset.level + '%';
            });
            return;
        }

        if (!('IntersectionObserver' in window)) {
            bars.forEach(function (bar) {
                bar.style.width = bar.dataset.level + '%';
            });
            return;
        }

        var observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        var bar = entry.target;
                        bar.style.width = bar.dataset.level + '%';
                        observer.unobserve(bar);
                    }
                });
            },
            { threshold: 0.3 }
        );

        bars.forEach(function (bar) {
            observer.observe(bar);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
