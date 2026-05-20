/**
 * Acabados de aluminio – Filtrado de categorías de colores
 */
document.addEventListener('DOMContentLoaded', () => {
    initAcabadosHeroToggle();
    initColoresScrollCapture();

    const tags = document.querySelectorAll('.acabados-tag');
    const items = document.querySelectorAll('.acabados-color-item, .pvc-swatch[data-category]');

    if (!tags.length || !items.length) return;

    tags.forEach(tag => {
        tag.addEventListener('click', () => {
            // Update active tag
            tags.forEach(t => t.classList.remove('acabados-tag--active'));
            tag.classList.add('acabados-tag--active');

            const filter = tag.dataset.filter;

            items.forEach(item => {
                if (filter === 'todas' || item.dataset.category === filter) {
                    item.style.display = '';
                    requestAnimationFrame(() => {
                        item.style.opacity = '1';
                        item.style.transform = 'scale(1)';
                    });
                } else {
                    item.style.opacity = '0';
                    item.style.transform = 'scale(0.95)';
                    setTimeout(() => {
                        item.style.display = 'none';
                    }, 300);
                }
            });
        });
    });
});

function initColoresScrollCapture() {
    const grid    = document.querySelector('.acabados-colores__grid') || document.querySelector('.pvc-swatches');
    const filters = document.querySelector('.acabados-colores__filters');
    if (!grid || !filters) return;
    if (grid.scrollHeight - grid.clientHeight <= 0) return;

    let capturing = false;

    window.addEventListener('wheel', function (e) {
        const filtersRect  = filters.getBoundingClientRect();
        const scrollingDown = e.deltaY > 0;
        const scrollingUp   = e.deltaY < 0;
        const isAtTop    = grid.scrollTop <= 0;
        const isAtBottom = grid.scrollTop + grid.clientHeight >= grid.scrollHeight - 2;

        if (!capturing) {
            // Activar bajando: filtros pasaron el top del viewport y el grid aún tiene scroll
            if (scrollingDown && filtersRect.top <= 0 && !isAtBottom) {
                capturing = true;
            }
            // Activar subiendo: volvemos a la zona de filtros desde abajo y el grid no está arriba del todo
            if (scrollingUp && filtersRect.bottom > 0 && filtersRect.top < 0 && !isAtTop) {
                capturing = true;
            }
            if (!capturing) return;
        }

        // Desactivar al llegar al límite
        if (scrollingDown && isAtBottom) { capturing = false; return; }
        if (scrollingUp   && isAtTop)    { capturing = false; return; }

        // Redirigir scroll al grid
        e.preventDefault();
        grid.scrollTop += e.deltaY;
    }, { passive: false });
}

function initAcabadosHeroToggle() {
    const heroSections = document.querySelectorAll('.acabados-hero');
    if (!heroSections.length) return;

    heroSections.forEach((hero) => {
        const toggleBtn = hero.querySelector('.js-acabados-hero-view-toggle');
        const heroCard = hero.querySelector('.acabados-hero__card');
        const mediaDuplicate = hero.querySelector('.acabados-hero__media-duplicate');
        if (!toggleBtn || !heroCard || !mediaDuplicate) return;

        let isMediaMode = false;

        function syncMode() {
            hero.classList.toggle('is-media-mode', isMediaMode);
            toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
            toggleBtn.setAttribute(
                'aria-label',
                isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen'
            );
            heroCard.setAttribute('aria-hidden', isMediaMode ? 'true' : 'false');
            mediaDuplicate.setAttribute('aria-hidden', isMediaMode ? 'false' : 'true');
        }

        toggleBtn.addEventListener('click', (event) => {
            event.preventDefault();
            isMediaMode = !isMediaMode;
            syncMode();
        });

        syncMode();
    });
}
