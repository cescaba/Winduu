document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.product-showcase').forEach(function (section) {
        section.querySelectorAll('.product-card').forEach(function (card) {
            var dots = card.querySelectorAll('.dot-btn');
            dots.forEach(function (dot) {
                dot.addEventListener('click', function () {
                    var color = dot.dataset.targetColor;

                    card.querySelectorAll('.product-card__image').forEach(function (img) {
                        img.style.display = img.dataset.colorView === color ? '' : 'none';
                    });

                    dots.forEach(function (d) { d.classList.remove('is-active'); });
                    dot.classList.add('is-active');
                });
            });
        });
    });
});
