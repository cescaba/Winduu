document.addEventListener("DOMContentLoaded", function () {
  const sliders = document.querySelectorAll(".js-h-slider-header-text");

  if (!sliders.length) return;

  sliders.forEach((sliderEl) => {
    const paginationClones = [];
    const sliderContainer = sliderEl.closest(".h-slider-header-text");
    if (!sliderContainer) return;

    const mobileNextButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header-text__nav-button--mobile-next"),
    );
    const mobilePrevButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header-text__nav-button--mobile-prev"),
    );
    const desktopNextButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header-text__nav-button--next"),
    );
    const desktopPrevButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header-text__nav-button--prev"),
    );

    const nextNavEl = desktopNextButtons[0] || mobileNextButtons[0] || null;
    const prevNavEl = desktopPrevButtons[0] || mobilePrevButtons[0] || null;

    new Swiper(sliderEl, {
      loop: true,
      speed: 800,
      autoplay: {
        delay: 6000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: nextNavEl,
        prevEl: prevNavEl,
      },
      pagination: {
        el: sliderEl.querySelector(".h-slider-header-text__pagination"),
        clickable: true,
        renderBullet: function (index, className) {
          return `
            <span class="${className}">
              <span class="h-slider-header-text__progress"></span>
            </span>
          `;
        },
      },
      on: {
        init: function () {
          const swiper = this;
          const originalPagination = sliderEl.querySelector(
            ".h-slider-header-text__pagination",
          );
          const textWrappers = sliderEl.querySelectorAll(
            ".h-slider-header-text__text-wrapper",
          );

          if (!originalPagination) return;

          textWrappers.forEach((wrapper) => {
            const clone = originalPagination.cloneNode(true);
            clone.classList.add("h-slider-header-text__pagination-clone");

            wrapper.insertBefore(clone, wrapper.firstChild);
            paginationClones.push(clone);

            clone
              .querySelectorAll(".swiper-pagination-bullet")
              .forEach((bullet, index) => {
                bullet.addEventListener("click", () => {
                  swiper.slideToLoop(index);
                });
              });
          });

          originalPagination.style.display = "none";

          [...desktopNextButtons, ...mobileNextButtons].forEach((button) => {
            if (button === nextNavEl) return;
            button.addEventListener("click", (event) => {
              event.preventDefault();
              swiper.slideNext();
            });
          });

          [...desktopPrevButtons, ...mobilePrevButtons].forEach((button) => {
            if (button === prevNavEl) return;
            button.addEventListener("click", (event) => {
              event.preventDefault();
              swiper.slidePrev();
            });
          });

          function syncPaginationClones(activeIndex) {
            paginationClones.forEach((clone) => {
              const bullets = clone.querySelectorAll(
                ".swiper-pagination-bullet",
              );
              bullets.forEach((bullet, i) => {
                bullet.classList.toggle(
                  "swiper-pagination-bullet-active",
                  i === activeIndex,
                );
              });
            });
          }

          function animateProgress(delay) {
            paginationClones.forEach((clone) => {
              const activeBar = clone.querySelector(
                ".swiper-pagination-bullet-active .h-slider-header-text__progress",
              );
              if (activeBar) {
                activeBar.style.transition = `width ${delay}ms linear`;
                activeBar.style.width = "100%";
              }
            });
          }

          function resetProgress() {
            paginationClones.forEach((clone) => {
              clone.querySelectorAll(".h-slider-header-text__progress").forEach((bar) => {
                bar.style.transition = "none";
                bar.style.width = "0%";
              });
            });
          }

          sliderEl.syncPaginationClones = syncPaginationClones;
          sliderEl.animateProgress = animateProgress;
          sliderEl.resetProgress = resetProgress;

          syncPaginationClones(swiper.realIndex);

          setTimeout(() => {
            animateProgress(swiper.params.autoplay.delay);
          }, 100);
        },

        slideChangeTransitionStart: function () {
          if (sliderEl.resetProgress) {
            sliderEl.resetProgress();
          }

          if (sliderEl.syncPaginationClones) {
            sliderEl.syncPaginationClones(this.realIndex);
          }
        },

        slideChangeTransitionEnd: function () {
          if (sliderEl.animateProgress) {
            sliderEl.animateProgress(this.params.autoplay.delay);
          }
        },
      },
    });
  });
});
