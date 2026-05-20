// COM06 Solutions Showcase JS

document.addEventListener('DOMContentLoaded', function() {
    function refreshRoundedTextWidths() {
        if (typeof window.winduuRoundTextContainerWidths === 'function') {
            window.requestAnimationFrame(() => {
                window.winduuRoundTextContainerWidths();
            });
        }
    }

    const filterButtons = document.querySelectorAll('.solutions-showcase__filters--main .solutions-showcase__btn-filter');
    filterButtons.forEach(btn => {
        btn.addEventListener('click', function() {
            const selected = this.getAttribute('data-filter');
            document.querySelectorAll('.solutions-showcase__filters--main .solutions-showcase__btn-filter').forEach(b => {
                b.classList.remove('is-active');
                if(b.getAttribute('data-filter') === selected) {
                    b.classList.add('is-active');
                }
            });
            document.querySelectorAll('.solutions-showcase__gallery .gallery-item').forEach(item => {
                if(item.getAttribute('data-filter') === selected) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
            refreshRoundedTextWidths();
        });
    });
    document.querySelectorAll('.solution-blocks-mobile .solutions-showcase__btn-filter').forEach(btn => {
        btn.addEventListener('click', function() {
            const selected = this.getAttribute('data-filter');
            document.querySelectorAll('.solution-blocks-mobile .solutions-showcase__btn-filter').forEach(b => {
                b.classList.remove('is-active');
                if(b.getAttribute('data-filter') === selected) {
                    b.classList.add('is-active');
                }
            });
            document.querySelectorAll('.solution-blocks-mobile .gallery-item').forEach(item => {
                if(item.getAttribute('data-filter') === selected) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            });
            refreshRoundedTextWidths();
        });
    });
});
