/**
 * Stats Counter Animation
 *
 * Animates numbers from 0 to target value when they enter the viewport.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    function animateCounter(element) {
        const target = parseInt(element.dataset.count, 10);
        const suffix = element.dataset.suffix || '';

        if (prefersReducedMotion || isNaN(target)) {
            return;
        }

        const duration = 2000;
        const start = performance.now();

        element.textContent = '0' + suffix;

        function step(timestamp) {
            const elapsed = timestamp - start;
            const progress = Math.min(elapsed / duration, 1);

            // Ease out cubic
            const eased = 1 - Math.pow(1 - progress, 3);
            const current = Math.round(eased * target);

            element.textContent = current + suffix;

            if (progress < 1) {
                requestAnimationFrame(step);
            }
        }

        requestAnimationFrame(step);
    }

    function init() {
        const counters = document.querySelectorAll('[data-count]');

        if (!counters.length) {
            return;
        }

        if (!('IntersectionObserver' in window)) {
            // Fallback: no animation
            return;
        }

        const observer = new IntersectionObserver(
            function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        animateCounter(entry.target);
                        observer.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.5 }
        );

        counters.forEach(function (counter) {
            observer.observe(counter);
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
