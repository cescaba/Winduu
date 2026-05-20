document.addEventListener("DOMContentLoaded", function () {
  const sliders = document.querySelectorAll(".js-com28-slider-materiales");

  if (!sliders.length) return;

  sliders.forEach((sliderEl) => {
    const paginationClones = [];
    const sliderContainer = sliderEl.closest(".com28-slider-materiales");
    if (!sliderContainer) return;
    let keepMediaView = false;

    function refreshProgressAfterModeToggle() {
      const swiper = sliderEl.swiper;
      if (!swiper || !sliderEl.resetProgress || !sliderEl.animateProgress) return;

      const configuredDelay =  60000;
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
      sliderContainer.querySelectorAll(".js-com28-view-toggle").forEach((toggleBtn) => {
        toggleBtn.setAttribute("aria-pressed", keepMediaView ? "true" : "false");
        toggleBtn.setAttribute(
          "aria-label",
          keepMediaView ? "Mostrar texto y botones" : "Mostrar vista de imagen",
        );
      });
    }

    sliderContainer.addEventListener("click", (event) => {
      const toggleBtn = event.target.closest(".js-com28-view-toggle");
      if (!toggleBtn || !sliderContainer.contains(toggleBtn)) return;
      event.preventDefault();
      keepMediaView = !keepMediaView;
      syncMediaMode();
      refreshProgressAfterModeToggle();
    });

    const mobileNextButtons = Array.from(
      sliderContainer.querySelectorAll(".com28-slider-materiales__nav-button--mobile-next"),
    );
    const mobilePrevButtons = Array.from(
      sliderContainer.querySelectorAll(".com28-slider-materiales__nav-button--mobile-prev"),
    );
    const desktopNextButtons = Array.from(
      sliderContainer.querySelectorAll(".com28-slider-materiales__nav-button--next"),
    );
    const desktopPrevButtons = Array.from(
      sliderContainer.querySelectorAll(".com28-slider-materiales__nav-button--prev"),
    );

    const nextNavEl = desktopNextButtons[0] || mobileNextButtons[0] || null;
    const prevNavEl = desktopPrevButtons[0] || mobilePrevButtons[0] || null;

    const swiperInstance = new Swiper(sliderEl, {
      loop: true,
      speed: 800,
      autoplay: {
        delay: 60000,
        disableOnInteraction: false,
      },
      navigation: {
        nextEl: nextNavEl,
        prevEl: prevNavEl,
      },
      pagination: {
        el: sliderEl.querySelector(".com28-slider-materiales__pagination"),
        clickable: true,
        renderBullet: function (index, className) {
          return `
            <span class="${className}">
              <span class="com28-slider-materiales__progress"></span>
            </span>
          `;
        },
      },
      on: {
        init: function () {
          const swiper = this;
          const originalPagination = sliderEl.querySelector(
            ".com28-slider-materiales__pagination",
          );
          const textWrappers = sliderEl.querySelectorAll(
            ".com28-slider-materiales__text-wrapper",
          );

          if (!originalPagination) return;

          textWrappers.forEach((wrapper) => {
            const clone = originalPagination.cloneNode(true);
            clone.classList.add("com28-slider-materiales__pagination-clone");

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
          sliderEl.querySelectorAll(".swiper-slide").forEach((slide) => {
            const media = slide.querySelector(".com28-slider-materiales__media");
            if (!media) return;

            const clone = originalPagination.cloneNode(true);
            clone.classList.add(
              "com28-slider-materiales__pagination-clone",
              "com28-slider-materiales__pagination-clone--media",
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
                ".swiper-pagination-bullet-active .com28-slider-materiales__progress",
              );
              if (activeBar) {
                activeBar.style.transition = `width ${delay}ms linear`;
                activeBar.style.width = "100%";
              }
            });
          }

          function resetProgress() {
            paginationClones.forEach((clone) => {
              clone.querySelectorAll(".com28-slider-materiales__progress").forEach((bar) => {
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
