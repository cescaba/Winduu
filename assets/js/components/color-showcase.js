document.addEventListener('DOMContentLoaded', function () {
    const sections = document.querySelectorAll('.color-showcase');
    if (!sections.length) return;

    const sliderTargetContent = document.querySelector('.h-slider__target-content') || document.querySelector('.v-slider__target-content');
    const scrollTarget = sliderTargetContent || window;
    let stickyTicking = false;

    function hasInlineProductHeaderVisible() {
        return !!document.querySelector('.js-inline-sticky-menu.is-visible, .pro-aluminio-sticky-menu.is-visible');
    }

    function updateStickyStates() {
        const isMobile = window.matchMedia('(max-width: 768px)').matches;

        sections.forEach((section) => {
            const stickyHeader = section.querySelector('.color-showcase__header');
            if (!stickyHeader) return;

            if (isMobile) {
                section.classList.remove('has-pro-header-sticky');
                stickyHeader.classList.remove('is-sticky-active');
                return;
            }

            const sectionRect = section.getBoundingClientRect();
            const defaultStickyTop = 40;
            const stickyHeight = stickyHeader.offsetHeight;

            const isStickyActive = sectionRect.top <= defaultStickyTop && sectionRect.bottom > (defaultStickyTop + stickyHeight);

            stickyHeader.classList.toggle('is-sticky-active', isStickyActive);
            section.classList.toggle('has-pro-header-hidden-sticky', isStickyActive && !hasInlineProductHeaderVisible());
        });
    }

    function onScrollUpdateStickyStates() {
        if (stickyTicking) return;
        stickyTicking = true;
        requestAnimationFrame(() => {
            updateStickyStates();
            stickyTicking = false;
        });
    }

    sections.forEach((section) => {
        const slider = section.querySelector('.color-showcase__slider');
        const grid = section.querySelector('.color-showcase__grid');
        const filters = section.querySelectorAll('[data-color-filter]');
        const cards = section.querySelectorAll('.color-card');

        function applyFilter(filter) {
            filters.forEach((button) => {
                button.classList.toggle('is-active', button.getAttribute('data-color-filter') === filter);
            });

            cards.forEach((card) => {
                const category = card.getAttribute('data-category');
                const shouldShow = filter === 'all' || category === filter;

                card.style.display = shouldShow ? '' : 'none';
                card.classList.toggle('swiper-slide-hidden', !shouldShow);
            });

            if (grid) {
                grid.scrollLeft = 0;
                grid.scrollTop = 0;
            }

            if (slider) {
                slider.scrollLeft = 0;
            }
        }

        filters.forEach((btn) => {
            btn.addEventListener('click', () => {
                applyFilter(btn.getAttribute('data-color-filter'));
            });
        });
    });

    scrollTarget.addEventListener('scroll', onScrollUpdateStickyStates, { passive: true });
    window.addEventListener('resize', onScrollUpdateStickyStates);
    updateStickyStates();
});
