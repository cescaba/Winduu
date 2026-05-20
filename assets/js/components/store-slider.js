document.addEventListener('DOMContentLoaded', function () {
    const sliderSection = document.querySelector('.store-slider-section');
    const imgSliderEl = document.querySelector('.store-slider-img');
    const textSliderEl = document.querySelector('.store-slider__subtitle-swiper');
    
    if (!imgSliderEl || !textSliderEl) return;

    const AUTO_PLAY_MS = 6000;

    const textSwiper = new Swiper(textSliderEl, {
        loop: true,
        allowTouchMove: false,
        speed: 800,
        effect: 'slide'
    });

    const imgSwiper = new Swiper(imgSliderEl, {
        loop: true,
        speed: 800,
        autoplay: {
            delay: AUTO_PLAY_MS,
            disableOnInteraction: false,
            paused: true,
        },
        navigation: {
            nextEl: '.store-slider__next',
            prevEl: '.store-slider__prev',
        },
        on: {
            init: function() {
                animateProgress(0, AUTO_PLAY_MS);
            },
            slideChange: function () {
                textSwiper.slideToLoop(this.realIndex);
                
                syncMainSegments(this.realIndex);
                resetProgress();
            },
            slideChangeTransitionEnd: function() {
                animateProgress(this.realIndex, AUTO_PLAY_MS);
            }
        }
    });

    const observer = new IntersectionObserver((entries, observerInstance) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            imgSwiper.autoplay.start();
            
            resetProgress(); 
            animateProgress(imgSwiper.realIndex, AUTO_PLAY_MS);
            
            observerInstance.unobserve(entry.target);
        }
    });
}, { threshold: 0.3 });

    observer.observe(sliderSection);

    function animateProgress(activeIndex, delay) {
    const segments = document.querySelectorAll('.store-slider__segment');
    segments.forEach((seg) => {
        const index = parseInt(seg.dataset.index);
        const fill = seg.querySelector('.store-slider__segment-fill');
        
        if (fill) {
            fill.style.transition = 'none';
            fill.style.width = '0%';
            
            if (index === activeIndex) {
                void fill.offsetWidth; 
                
                fill.style.transition = `width ${delay}ms linear`;
                fill.style.width = '100%';
                seg.classList.add('is-active');
            } else {
                seg.classList.remove('is-active');
            }
        }
    });
}
    function resetProgress() {
        document.querySelectorAll('.store-slider__segment-fill').forEach(fill => {
            fill.style.transition = 'none';
            fill.style.width = '0%';
        });
    }

    function syncMainSegments(activeIndex) {
        document.querySelectorAll('.store-slider__segment').forEach(seg => {
            seg.classList.toggle('is-active', parseInt(seg.dataset.index) === activeIndex);
        });
    }
});