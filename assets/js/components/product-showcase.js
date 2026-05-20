document.addEventListener('DOMContentLoaded', function() {
    const sections = document.querySelectorAll('.product-showcase');

    sections.forEach(section => {
        const allDots = section.querySelectorAll('.dot-btn');
        const allImages = section.querySelectorAll('.product-card__image');

        allDots.forEach(btn => {
            btn.addEventListener('click', () => {
                const targetColor = btn.getAttribute('data-target-color');

                allDots.forEach(dot => {
                    if (dot.getAttribute('data-target-color') === targetColor) {
                        dot.classList.add('is-active');
                    } else {
                        dot.classList.remove('is-active');
                    }
                });

                allImages.forEach(img => {
                    if (img.getAttribute('data-color-view') === targetColor) {
                        img.style.display = 'block';
                        setTimeout(() => img.style.opacity = '1', 10);
                    } else {
                        img.style.opacity = '0';
                        img.style.display = 'none';
                    }
                });
            });
        });
    });
});