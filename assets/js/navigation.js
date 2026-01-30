/**
 * Navigation
 *
 * Sticky header, mobile menu toggle, smooth scroll, and keyboard handling.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    function init() {
        stickyHeader();
        mobileMenu();
        smoothScroll();
    }

    /**
     * Sticky header — add class on scroll
     */
    function stickyHeader() {
        var header = document.querySelector('.site-header');
        if (!header) return;

        var scrollThreshold = 50;

        function update() {
            if (window.scrollY > scrollThreshold) {
                header.classList.add('site-header--scrolled');
            } else {
                header.classList.remove('site-header--scrolled');
            }
        }

        // Throttle scroll events
        var ticking = false;
        window.addEventListener('scroll', function () {
            if (!ticking) {
                requestAnimationFrame(function () {
                    update();
                    ticking = false;
                });
                ticking = true;
            }
        }, { passive: true });

        // Initial check
        update();
    }

    /**
     * Mobile menu toggle
     */
    function mobileMenu() {
        var hamburger = document.querySelector('.nav__hamburger');
        var nav = document.querySelector('.nav');
        var menuList = document.querySelector('.nav__list');

        if (!hamburger || !nav || !menuList) return;

        // Create backdrop
        var backdrop = document.createElement('div');
        backdrop.className = 'nav-backdrop';
        backdrop.setAttribute('aria-hidden', 'true');
        nav.appendChild(backdrop);

        function openMenu() {
            nav.classList.add('nav--open');
            hamburger.setAttribute('aria-expanded', 'true');
            document.body.style.overflow = 'hidden';

            // Focus first menu link
            var firstLink = menuList.querySelector('.nav__link');
            if (firstLink) firstLink.focus();
        }

        function closeMenu() {
            nav.classList.remove('nav--open');
            hamburger.setAttribute('aria-expanded', 'false');
            document.body.style.overflow = '';
            hamburger.focus();
        }

        function toggleMenu() {
            var isOpen = nav.classList.contains('nav--open');
            if (isOpen) {
                closeMenu();
            } else {
                openMenu();
            }
        }

        hamburger.addEventListener('click', toggleMenu);
        backdrop.addEventListener('click', closeMenu);

        // Close on Escape
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && nav.classList.contains('nav--open')) {
                closeMenu();
            }
        });

        // Focus trap within mobile menu
        menuList.addEventListener('keydown', function (e) {
            if (e.key !== 'Tab' || !nav.classList.contains('nav--open')) return;

            var focusable = menuList.querySelectorAll('a, button');
            var first = focusable[0];
            var last = focusable[focusable.length - 1];

            if (e.shiftKey && document.activeElement === first) {
                e.preventDefault();
                hamburger.focus();
            } else if (!e.shiftKey && document.activeElement === last) {
                e.preventDefault();
                hamburger.focus();
            }
        });

        // Close on window resize to desktop
        var mediaQuery = window.matchMedia('(min-width: 1024px)');
        mediaQuery.addEventListener('change', function (e) {
            if (e.matches && nav.classList.contains('nav--open')) {
                closeMenu();
            }
        });
    }

    /**
     * Smooth scroll for anchor links
     */
    function smoothScroll() {
        var prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        document.addEventListener('click', function (e) {
            var link = e.target.closest('a[href^="#"]');
            if (!link) return;

            var targetId = link.getAttribute('href');
            if (targetId === '#') return;

            var target = document.querySelector(targetId);
            if (!target) return;

            e.preventDefault();

            target.scrollIntoView({
                behavior: prefersReducedMotion ? 'auto' : 'smooth',
                block: 'start',
            });

            // Update URL without triggering scroll
            history.pushState(null, null, targetId);

            // Set focus for accessibility
            target.setAttribute('tabindex', '-1');
            target.focus({ preventScroll: true });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
