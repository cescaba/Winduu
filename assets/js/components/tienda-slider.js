document.addEventListener('DOMContentLoaded', function () {
    var section = document.querySelector('[data-tienda-slider]');
    if (!section) return;

    var swiperEl = section.querySelector('.hero-tienda__swiper') || section.querySelector('.hero-balmes__swiper');
    if (!swiperEl || typeof Swiper === 'undefined') return;

    var prevButton = section.querySelector('.hero-tienda__nav-btn--prev') || section.querySelector('.hero-balmes__nav-btn--prev');
    var nextButton = section.querySelector('.hero-tienda__nav-btn--next') || section.querySelector('.hero-balmes__nav-btn--next');
    var segments = section.querySelectorAll('.hero-tienda__segment, .hero-balmes__segment');

    var AUTO_PLAY_MS = 6000;

    var swiper = new Swiper(swiperEl, {
        loop: true,
        speed: 800,
        pagination: false,
        autoplay: {
            delay: AUTO_PLAY_MS,
            disableOnInteraction: false,
        },
        navigation: {
            prevEl: prevButton,
            nextEl: nextButton,
        },
        on: {
            init: function () {
                animateProgress(0, AUTO_PLAY_MS);
            },
            slideChange: function () {
                resetProgress();
            },
            slideChangeTransitionEnd: function () {
                animateProgress(this.realIndex, AUTO_PLAY_MS);
            },
        },
    });

    segments.forEach(function (btn) {
        btn.addEventListener('click', function () {
            var index = parseInt(btn.dataset.index);
            swiper.slideToLoop(index);
        });
    });

    function animateProgress(activeIndex, delay) {
        segments.forEach(function (seg) {
            var fill = seg.querySelector('.hero-tienda__segment-fill') || seg.querySelector('.hero-balmes__segment-fill');
            var index = parseInt(seg.dataset.index);
            if (!fill) return;
            fill.style.transition = 'none';
            fill.style.width = '0%';
            seg.classList.remove('is-active');
            if (index === activeIndex) {
                void fill.offsetWidth;
                fill.style.transition = 'width ' + delay + 'ms linear';
                fill.style.width = '100%';
                seg.classList.add('is-active');
            }
        });
    }

    function resetProgress() {
        section.querySelectorAll('.hero-tienda__segment-fill, .hero-balmes__segment-fill').forEach(function (fill) {
            fill.style.transition = 'none';
            fill.style.width = '0%';
        });
    }
});
