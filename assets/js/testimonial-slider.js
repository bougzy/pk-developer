/**
 * Testimonial Slider
 *
 * Simple carousel with prev/next, dots, auto-advance, and keyboard support.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    function init() {
        var slider = document.querySelector('.testimonials__slider');
        if (!slider) return;

        var slides = slider.querySelectorAll('.testimonials__slide');
        var dots = slider.querySelectorAll('.testimonials__dot');
        var prevBtn = slider.querySelector('.testimonials__btn--prev');
        var nextBtn = slider.querySelector('.testimonials__btn--next');

        if (slides.length <= 1) return;

        var current = 0;
        var autoplayInterval = null;
        var autoplayDelay = 5000;

        function goTo(index) {
            // Wrap around
            if (index < 0) index = slides.length - 1;
            if (index >= slides.length) index = 0;

            // Hide all slides
            slides.forEach(function (slide) {
                slide.hidden = true;
            });

            // Show target slide
            slides[index].hidden = false;

            // Update dots
            dots.forEach(function (dot, i) {
                dot.classList.toggle('testimonials__dot--active', i === index);
                dot.setAttribute('aria-selected', i === index ? 'true' : 'false');
            });

            current = index;
        }

        function next() {
            goTo(current + 1);
        }

        function prev() {
            goTo(current - 1);
        }

        function startAutoplay() {
            stopAutoplay();
            autoplayInterval = setInterval(next, autoplayDelay);
        }

        function stopAutoplay() {
            if (autoplayInterval) {
                clearInterval(autoplayInterval);
                autoplayInterval = null;
            }
        }

        // Button events
        if (prevBtn) {
            prevBtn.addEventListener('click', function () {
                prev();
                stopAutoplay();
            });
        }

        if (nextBtn) {
            nextBtn.addEventListener('click', function () {
                next();
                stopAutoplay();
            });
        }

        // Dot events
        dots.forEach(function (dot) {
            dot.addEventListener('click', function () {
                var slideIndex = parseInt(dot.dataset.slide, 10);
                goTo(slideIndex);
                stopAutoplay();
            });
        });

        // Keyboard navigation
        slider.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') {
                prev();
                stopAutoplay();
            } else if (e.key === 'ArrowRight') {
                next();
                stopAutoplay();
            }
        });

        // Pause on hover/focus
        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('focusin', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);
        slider.addEventListener('focusout', startAutoplay);

        // Respect reduced motion — no autoplay
        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        if (!prefersReducedMotion) {
            startAutoplay();
        }

        // Initialize
        goTo(0);
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
