document.addEventListener("DOMContentLoaded", function () {
  const sliders = document.querySelectorAll(".js-h-slider-header");

  if (!sliders.length) return;

  sliders.forEach((sliderEl) => {
    const paginationClones = [];
    const sliderContainer = sliderEl.closest(".h-slider-header");
    if (!sliderContainer) return;
    let keepMediaView = false;

    function refreshProgressAfterModeToggle() {
      const swiper = sliderEl.swiper;
      if (!swiper || !sliderEl.resetProgress || !sliderEl.animateProgress) return;

      const configuredDelay = swiper.params?.autoplay?.delay || 6000;
      const rawTimeLeft =
        swiper.autoplay?.timeLeft ??
        swiper.timeLeft ??
        configuredDelay;
      const remainingDelay = Number.isFinite(rawTimeLeft) && rawTimeLeft > 0
        ? Math.min(rawTimeLeft, configuredDelay)
        : configuredDelay;

      sliderEl.resetProgress();
      if (sliderEl.syncPaginationClones) {
        sliderEl.syncPaginationClones(swiper.realIndex);
      }

      requestAnimationFrame(() => {
        sliderEl.animateProgress(remainingDelay);
      });
    }

    function syncMediaMode() {
      sliderContainer.classList.toggle("is-media-mode", keepMediaView);
      sliderContainer.querySelectorAll(".js-hsh-view-toggle").forEach((toggleBtn) => {
        toggleBtn.setAttribute("aria-pressed", keepMediaView ? "true" : "false");
        toggleBtn.setAttribute(
          "aria-label",
          keepMediaView ? "Mostrar texto y botones" : "Mostrar vista de imagen",
        );
      });
    }

    sliderContainer.addEventListener("click", (event) => {
      const toggleBtn = event.target.closest(".js-hsh-view-toggle");
      if (!toggleBtn || !sliderContainer.contains(toggleBtn)) return;
      event.preventDefault();
      keepMediaView = !keepMediaView;
      syncMediaMode();
      refreshProgressAfterModeToggle();
    });

    const mobileNextButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header__nav-button--mobile-next"),
    );
    const mobilePrevButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header__nav-button--mobile-prev"),
    );
    const desktopNextButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header__nav-button--next"),
    );
    const desktopPrevButtons = Array.from(
      sliderContainer.querySelectorAll(".h-slider-header__nav-button--prev"),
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
        el: sliderEl.querySelector(".h-slider-header__pagination"),
        clickable: true,
        renderBullet: function (index, className) {
          return `
            <span class="${className}">
              <span class="h-slider-header__progress"></span>
            </span>
          `;
        },
      },
      on: {
        init: function () {
          const swiper = this;
          const originalPagination = sliderEl.querySelector(
            ".h-slider-header__pagination",
          );
          const textWrappers = sliderEl.querySelectorAll(
            ".h-slider-header__text-wrapper",
          );

          if (!originalPagination) return;

          // Clonar paginacion dentro de cada slide (zona texto)
          textWrappers.forEach((wrapper) => {
            const clone = originalPagination.cloneNode(true);
            clone.classList.add("h-slider-header__pagination-clone");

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

          // Clonar paginacion en la imagen inferior (solo visible en mobile)
          sliderEl.querySelectorAll(".swiper-slide").forEach((slide) => {
            const media = slide.querySelector(".h-slider-header__media");
            if (!media) return;

            const clone = originalPagination.cloneNode(true);
            clone.classList.add(
              "h-slider-header__pagination-clone",
              "h-slider-header__pagination-clone--media",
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
                ".swiper-pagination-bullet-active .h-slider-header__progress",
              );
              if (activeBar) {
                activeBar.style.transition = `width ${delay}ms linear`;
                activeBar.style.width = "100%";
              }
            });
          }

          function resetProgress() {
            paginationClones.forEach((clone) => {
              clone.querySelectorAll(".h-slider-header__progress").forEach((bar) => {
                bar.style.transition = "none";
                bar.style.width = "0%";
              });
            });
          }

          sliderEl.syncPaginationClones = syncPaginationClones;
          sliderEl.animateProgress = animateProgress;
          sliderEl.resetProgress = resetProgress;

          syncPaginationClones(swiper.realIndex);
          syncMediaMode();

          setTimeout(() => {
            animateProgress(swiper.params.autoplay.delay);
          }, 100);
        },

        slideChangeTransitionStart: function () {
          syncMediaMode();

          if (sliderEl.resetProgress) {
            sliderEl.resetProgress();
          }

          if (sliderEl.syncPaginationClones) {
            sliderEl.syncPaginationClones(this.realIndex);
          }
        },

        slideChangeTransitionEnd: function () {
          syncMediaMode();

          if (sliderEl.animateProgress) {
            sliderEl.animateProgress(this.params.autoplay.delay);
          }
        },
      },
    });
  });
});
