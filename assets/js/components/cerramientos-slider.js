document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.featured-image-wide').forEach(function (wrapper) {
        const swiperEl = wrapper.querySelector('.featured-slider');
        const prevBtn = wrapper.querySelector('.featured-slider__prev');
        const nextBtn = wrapper.querySelector('.featured-slider__next');

        if (!swiperEl) return;

        new Swiper(swiperEl, {
            loop: true,
            speed: 600,
            navigation: {
                prevEl: prevBtn,
                nextEl: nextBtn,
            },
        });

        [prevBtn, nextBtn].forEach(function (btn) {
            if (!btn) return;
            btn.addEventListener('click', function () {
                btn.blur();
            });
        });
    });
});
