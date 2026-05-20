document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('.panels-showcase');
    const MOBILE_BREAKPOINT = 768;
    const MOBILE_STICKY_TOP = 120;
    const MOBILE_STICKY_STOP_GAP = 120;
    const RELEASE_HYSTERESIS = 24;

    sections.forEach(section => {
        const layout = section.querySelector('.panels-showcase__layout');
        const grid = section.querySelector('.panels-grid');
        const scrollArea = section.querySelector('.panels-showcase__scroll-area');
        const sidebar = section.querySelector('.panels-showcase__sidebar');
        const filterBtns = section.querySelectorAll('.filter-menu__btn');
        const cards = Array.from(section.querySelectorAll('.panel-card'));

        const removeEmptyCards = () => {
            if (!grid) return;
            grid.querySelectorAll('.panel-card--empty').forEach(card => card.remove());
        };

        const getVisibleCards = () => cards.filter(card => !card.classList.contains('is-hidden'));

        const getGridColumns = () => {
            if (!grid) return 4;

            const cssColumns = parseInt(window.getComputedStyle(grid).getPropertyValue('--panels-columns'), 10);
            if (!Number.isNaN(cssColumns) && cssColumns > 0) {
                return cssColumns;
            }

            const template = window.getComputedStyle(grid).gridTemplateColumns;
            if (!template || template === 'none') {
                return window.innerWidth <= 768 ? 2 : 4;
            }

            const cols = template.split(' ').filter(Boolean).length;
            return Math.max(cols, 1);
        };

        const syncEmptyCards = () => {
            if (!grid) return;

            removeEmptyCards();

            const visibleCards = getVisibleCards();
            if (!visibleCards.length) return;

            const columns = getGridColumns();
            const remainder = visibleCards.length % columns;

            if (remainder === 0) return;

            const missing = columns - remainder;
            for (let i = 0; i < missing; i++) {
                const empty = document.createElement('div');
                empty.className = 'panel-card panel-card--empty';
                empty.setAttribute('aria-hidden', 'true');
                grid.appendChild(empty);
            }
        };

        const getScrollOffset = () => {
            const header = document.querySelector('.js-header');
            const headerHeight = header ? header.getBoundingClientRect().height : 0;
            const extraGap = 12;
            return Math.max(headerHeight + extraGap, 88);
        };

        const scrollToFilteredStart = () => {
            if (!section) return;

            section.style.scrollMarginTop = `${getScrollOffset()}px`;
            section.scrollIntoView({ behavior: 'auto', block: 'start' });
        };

        const applyFilter = (filter) => {
            cards.forEach(card => {
                const category = card.getAttribute('data-category');
                if (filter === 'all' || category === filter) {
                    card.classList.remove('is-hidden');
                } else {
                    card.classList.add('is-hidden');
                }
            });

            syncEmptyCards();
            checkStickyState();
        };

        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                const filter = btn.getAttribute('data-panel-filter');

                filterBtns.forEach(b => b.classList.remove('is-active'));
                btn.classList.add('is-active');

                applyFilter(filter);

                requestAnimationFrame(scrollToFilteredStart);
            });
        });
        
        let ticking = false;
        let isEndReleased = false;
        
        const checkStickyState = () => {
            if (window.innerWidth <= MOBILE_BREAKPOINT && sidebar) {
                const visibleCards = getVisibleCards();
                const columns = 2;
                const rows = Math.ceil(visibleCards.length / columns);
                
                const hasEnoughRows = rows > 1;
                
                if (!hasEnoughRows) {
                    isEndReleased = false;
                    sidebar.classList.add('no-sticky');
                } else {
                    const stopContainer = scrollArea || section;
                    const stopRect = stopContainer.getBoundingClientRect();
                    const releaseThreshold = MOBILE_STICKY_TOP + sidebar.offsetHeight + MOBILE_STICKY_STOP_GAP;

                    if (!isEndReleased && stopRect.bottom <= releaseThreshold) {
                        isEndReleased = true;
                    } else if (isEndReleased && stopRect.bottom > releaseThreshold + RELEASE_HYSTERESIS) {
                        isEndReleased = false;
                    }

                    sidebar.classList.toggle('no-sticky', isEndReleased);
                }
            } else {
                isEndReleased = false;
                sidebar.classList.remove('no-sticky');
            }
            
            ticking = false;
        };
        
        const handleScroll = () => {
            if (!ticking) {
                window.requestAnimationFrame(checkStickyState);
                ticking = true;
            }
        };
        
        window.addEventListener('scroll', handleScroll, { passive: true, capture: true });
        document.addEventListener('scroll', handleScroll, { passive: true, capture: true });
        window.addEventListener('resize', () => {
            syncEmptyCards();
            handleScroll();
        });

        syncEmptyCards();
        checkStickyState();
    });
});