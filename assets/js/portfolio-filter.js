/**
 * Portfolio Filter
 *
 * Vanilla JS filtering by data-category attributes.
 *
 * @package PK_Developer
 */
(function () {
    'use strict';

    function init() {
        var filterBtns = document.querySelectorAll('.filter-btn');
        var items = document.querySelectorAll('.project-item');
        var announceEl = document.getElementById('portfolio-announce');

        if (!filterBtns.length || !items.length) return;

        filterBtns.forEach(function (btn) {
            btn.addEventListener('click', function () {
                var filter = btn.dataset.filter;

                // Update active button + aria-pressed
                filterBtns.forEach(function (b) {
                    b.classList.remove('filter-btn--active');
                    b.setAttribute('aria-pressed', 'false');
                });
                btn.classList.add('filter-btn--active');
                btn.setAttribute('aria-pressed', 'true');

                // Filter items
                var visibleCount = 0;
                items.forEach(function (item) {
                    var categories = item.dataset.category
                        ? item.dataset.category.split(' ')
                        : [];

                    if (filter === '*' || categories.indexOf(filter) !== -1) {
                        item.hidden = false;
                        item.style.display = '';
                        visibleCount++;
                    } else {
                        item.hidden = true;
                        item.style.display = 'none';
                    }
                });

                // Announce to screen readers
                if (announceEl) {
                    announceEl.textContent =
                        'Showing ' + visibleCount + ' project' + (visibleCount !== 1 ? 's' : '');
                }
            });
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();
