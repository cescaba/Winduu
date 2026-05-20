// assets/js/components/testimonial-slider.js

document.addEventListener('DOMContentLoaded', function () {
  var swiperInstance = null;
  var container = document.querySelector('.testimonials-section__swiper.swiper');

  function initOrDestroy() {
    if (!container) return;
    if (swiperInstance) {
      try { swiperInstance.destroy(true, true); } catch (e) {}
      swiperInstance = null;
    }
    container.style.display = 'none';
  }

  initOrDestroy();

  var resizeTimer = null;
  window.addEventListener('resize', function () {
    clearTimeout(resizeTimer);
    resizeTimer = setTimeout(initOrDestroy, 150);
  });
});
