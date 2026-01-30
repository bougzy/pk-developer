/**
 * Back to Top Button
 *
 * Shows/hides on scroll, smooth scrolls to top on click.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    function init() {
        var btn = document.querySelector('.back-to-top');
        if (!btn) return;

        var scrollThreshold = 400;
        var ticking = false;

        function update() {
            if (window.scrollY > scrollThreshold) {
                btn.classList.add('back-to-top--visible');
            } else {
                btn.classList.remove('back-to-top--visible');
            }
        }

        window.addEventListener('scroll', function () {
            if (!ticking) {
                requestAnimationFrame(function () {
                    update();
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });

        btn.addEventListener('click', function () {
            var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            window.scrollTo({
                top: 0,
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
            });
        });

        // Initial check
        update();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
