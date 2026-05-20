// assets/js/components/com12-blog-cards.js

document.addEventListener('DOMContentLoaded', function () {
  const sliders = document.querySelectorAll('.js-com12-slider');
  if (!sliders.length) return;

  sliders.forEach(function (sliderEl) {
    const container = sliderEl.closest('.com-blog-cards');
    const prevBtn = container.querySelector('.com-blog-cards__nav-button--prev');
    const nextBtn = container.querySelector('.com-blog-cards__nav-button--next');

    new Swiper(sliderEl, {
      watchOverflow: true,
      pagination: false,
      navigation: {
        nextEl: nextBtn,
        prevEl: prevBtn,
      },
      breakpoints: {
        0: {
          slidesPerView: 'auto',
          spaceBetween: 12,
        },
        656: {
          slidesPerView: 2,
          spaceBetween: 20,
        },
        1195: {
          slidesPerView: 3,
          spaceBetween: 20,
        },
      },
    });
  });
});
