// assets/js/components/h-slider.js

document.addEventListener("DOMContentLoaded", function () {
  const sliders = document.querySelectorAll(".js-h-slider");

  if (!sliders.length) return;

  sliders.forEach((sliderEl) => {
    const paginationClones = [];
    const sliderContainer = sliderEl.closest(".h-slider");
    if (!sliderContainer) return;
    if (sliderContainer.classList.contains("h-slider--body")) return;

    const mobileNextButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider__nav-button--mobile-next"),
    );
    const mobilePrevButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider__nav-button--mobile-prev"),
    );
    const desktopNextButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider__nav-button--next"),
    );
    const desktopPrevButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider__nav-button--prev"),
    );

    const nextNavEl = desktopNextButtons[0] || mobileNextButtons[0] || null;
    const prevNavEl = desktopPrevButtons[0] || mobilePrevButtons[0] || null;

    const swiperInstance = new Swiper(sliderEl, {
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
        el: sliderEl.querySelector(".h-slider__pagination"),
        clickable: true,
        renderBullet: function (index, className) {
          return `
                        <span class="${className}">
                            <span class="h-slider__progress"></span>
                        </span>
                    `;
        },
      },
      on: {
        init: function () {
          const swiper = this;
          const originalPagination = sliderEl.querySelector(
            ".h-slider__pagination",
          );
          const textWrappers = sliderEl.querySelectorAll(
            ".h-slider__text-wrapper",
          );

          if (!originalPagination) return;

          // Clonar paginacion dentro de cada slide
          textWrappers.forEach((wrapper) => {
            const variants = wrapper.querySelectorAll(".h-slider__content-variant");

            // Slider body: inserta una paginacion por variante (desktop/tablet)
            if (variants.length) {
              variants.forEach((variant) => {
                const clone = originalPagination.cloneNode(true);
                clone.classList.add("h-slider__pagination-clone");

                const eyebrow = variant.querySelector(".h-slider__eyebrow");
                const subtitle = variant.querySelector(".h-slider__subtitle");

                if (eyebrow) {
                  eyebrow.after(clone);
                } else if (subtitle) {
                  subtitle.after(clone);
                } else {
                  variant.insertBefore(clone, variant.firstChild);
                }

                paginationClones.push(clone);

                clone
                  .querySelectorAll(".swiper-pagination-bullet")
                  .forEach((bullet, index) => {
                    bullet.addEventListener("click", () => {
                      swiper.slideToLoop(index);
                    });
                  });
              });
              return;
            }

            // Sliders sin variantes: insercion unica.
            const clone = originalPagination.cloneNode(true);
            clone.classList.add("h-slider__pagination-clone");

            const eyebrow = wrapper.querySelector(".h-slider__eyebrow");
            const subtitle = wrapper.querySelector(".h-slider__subtitle");

            if (eyebrow) {
              eyebrow.after(clone);
            } else if (subtitle) {
              subtitle.after(clone);
            } else {
              wrapper.insertBefore(clone, wrapper.firstChild);
            }

            paginationClones.push(clone);

            clone
              .querySelectorAll(".swiper-pagination-bullet")
              .forEach((bullet, index) => {
                bullet.addEventListener("click", () => {
                  swiper.slideToLoop(index);
                });
              });
          });

          // En layout mobile apilado: clona una paginacion adicional en la imagen nitida.
          sliderEl.querySelectorAll(".swiper-slide").forEach((slide) => {
            const media = slide.querySelector(".h-slider__media-mobile");
            if (!media) return;

            const clone = originalPagination.cloneNode(true);
            clone.classList.add(
              "h-slider__pagination-clone",
              "h-slider__pagination-clone--mobile-media",
            );

            media.appendChild(clone);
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

          // Botones secundarios de navegación sincronizados con la misma instancia.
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
                ".swiper-pagination-bullet-active .h-slider__progress",
              );
              if (activeBar) {
                activeBar.style.transition = `width ${delay}ms linear`;
                activeBar.style.width = "100%";
              }
            });
          }

          function resetProgress() {
            paginationClones.forEach((clone) => {
              clone.querySelectorAll(".h-slider__progress").forEach((bar) => {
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
