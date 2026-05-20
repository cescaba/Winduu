document.addEventListener("DOMContentLoaded", function () {
  const sliderVisibilityThreshold = 0.35;

  // Inicializa Swiper y la transicion slider -> contenido principal.
  initBodySliders();

  const sliderContainers = document.querySelectorAll(".h-slider[data-mode='hero']");

  sliderContainers.forEach((sliderContainer) => {
    const targetSelector = sliderContainer.dataset.target;
    const targetContent = targetSelector
      ? document.querySelector(targetSelector)
      : document.querySelector(".js-main-content");

    if (!targetContent) return;

    setupSliderTransition(sliderContainer, targetContent);
  });

  function setupSliderTransition(sliderContainer, targetContent) {
    let touchStartY = 0;
    let isLocked = false;
    // Evita doble disparo de transicion por wheel/touch/click consecutivos.
    const scrollLockDuration = 1400;

    const themeUrl = sliderContainer.dataset.themeUrl || "";

    let scrollUpButton = targetContent.querySelector(".h-slider__scroll-up-wrapper");
    if (!scrollUpButton) {
      scrollUpButton = createScrollUpButton(themeUrl);
      targetContent.insertBefore(scrollUpButton, targetContent.firstChild);
    }

    document.body.classList.add("is-slider-active");

    function activateContent() {
      if (isLocked) return;
      isLocked = true;

      if (typeof sliderContainer.stopBodySliderAutoplay === "function") {
        sliderContainer.stopBodySliderAutoplay();
      }

      targetContent.classList.add("is-active");
      document.body.classList.remove("is-slider-active");

      setTimeout(() => {
        isLocked = false;
      }, scrollLockDuration);
    }

    function deactivateContent() {
      if (isLocked) return;
      isLocked = true;

      targetContent.classList.remove("is-active");
      document.body.classList.add("is-slider-active");

      if (typeof sliderContainer.startBodySliderAutoplay === "function") {
        sliderContainer.startBodySliderAutoplay();
      }

      setTimeout(() => {
        isLocked = false;
      }, scrollLockDuration);
    }

    sliderContainer.addEventListener(
      "wheel",
      (e) => {
        if (e.deltaY > 0 && !targetContent.classList.contains("is-active")) {
          activateContent();
        }
      },
      { passive: true },
    );

    sliderContainer.addEventListener(
      "touchstart",
      (e) => {
        if (!e.changedTouches?.length) return;
        touchStartY = e.changedTouches[0].clientY;
      },
      { passive: true },
    );

    sliderContainer.addEventListener(
      "touchend",
      (e) => {
        if (!e.changedTouches?.length) return;
        const deltaY = touchStartY - e.changedTouches[0].clientY;

        if (deltaY > 50 && !targetContent.classList.contains("is-active")) {
          activateContent();
        }
      },
      { passive: true },
    );

    sliderContainer.querySelectorAll(".js-scroll-down").forEach((btn) => {
      btn.addEventListener("click", (e) => {
        e.preventDefault();
        activateContent();
      });
    });

    const scrollUpTrigger = scrollUpButton.querySelector(".js-scroll-up");
    if (scrollUpTrigger) {
      scrollUpTrigger.addEventListener("click", (e) => {
        e.preventDefault();
        deactivateContent();
      });
    }

    sliderContainer.activateContent = activateContent;
    sliderContainer.deactivateContent = deactivateContent;
  }

  function createScrollUpButton(themeUrl) {
    const wrapper = document.createElement("div");
    wrapper.className = "h-slider__scroll-up-wrapper";

    wrapper.innerHTML = `
      <div class="container">
        <div class="h-slider__scroll-up js-scroll-up">
          <span class="h-slider__scroll-up-text">Subir</span>
          <span class="h-slider__scroll-up-icon">
            <img src="${themeUrl}/assets/icons/arrow-scroll-up.svg" alt="Scroll up">
          </span>
        </div>
      </div>
    `;

    return wrapper;
  }

  function initBodySliders() {
    const bodySliders = document.querySelectorAll(".h-slider--body .js-h-slider");
    if (!bodySliders.length) return;

    bodySliders.forEach((sliderEl) => {
      const paginationClones = [];
      const sliderContainer = sliderEl.closest(".h-slider");
      if (!sliderContainer) return;
      let keepMediaView = false;

      const mobileNextButtons = Array.from(
        sliderContainer.querySelectorAll(".h-slider-body__nav-button--mobile-next"),
      );
      const mobilePrevButtons = Array.from(
        sliderContainer.querySelectorAll(".h-slider-body__nav-button--mobile-prev"),
      );
      const desktopNextButtons = Array.from(
        sliderContainer.querySelectorAll(".h-slider-body__nav-button--next"),
      );
      const desktopPrevButtons = Array.from(
        sliderContainer.querySelectorAll(".h-slider-body__nav-button--prev"),
      );

      const nextNavEl = desktopNextButtons[0] || mobileNextButtons[0] || null;
      const prevNavEl = desktopPrevButtons[0] || mobilePrevButtons[0] || null;

      let isSliderVisible = false;

      function refreshProgressAfterModeToggle() {
        const swiper = sliderEl.swiper;
        if (!swiper || !sliderEl.resetProgress || !sliderEl.animateProgress) return;

        const configuredDelay = swiper.params?.autoplay?.delay || 6000;
        const rawTimeLeft =
          swiper.autoplay?.timeLeft ??
          swiper.timeLeft ??
          configuredDelay;
        const remainingDelay =
          Number.isFinite(rawTimeLeft) && rawTimeLeft > 0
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
        sliderContainer.querySelectorAll(".js-hsb-view-toggle").forEach((toggleBtn) => {
          toggleBtn.setAttribute("aria-pressed", keepMediaView ? "true" : "false");
          toggleBtn.setAttribute(
            "aria-label",
            keepMediaView ? "Mostrar texto y botones" : "Mostrar vista de imagen",
          );
        });
      }

      sliderContainer.addEventListener("click", (event) => {
        const toggleBtn = event.target.closest(".js-hsb-view-toggle");
        if (!toggleBtn || !sliderContainer.contains(toggleBtn)) return;

        event.preventDefault();
        keepMediaView = !keepMediaView;
        syncMediaMode();
        refreshProgressAfterModeToggle();
      });

      function syncPaginationState(activeIndex) {
        if (typeof sliderEl.syncPaginationClones === "function") {
          sliderEl.syncPaginationClones(activeIndex);
        }
      }

      function resetSliderProgress() {
        if (typeof sliderEl.resetProgress === "function") {
          sliderEl.resetProgress();
        }
      }

      function startSliderAutoplay(swiper) {
        if (!swiper?.autoplay || !sliderContainer.isConnected) return;

        window.clearTimeout(sliderEl.autoplayProgressTimeoutId);

        swiper.autoplay.stop();
        resetSliderProgress();
        syncPaginationState(swiper.realIndex);
        swiper.autoplay.start();

        sliderEl.autoplayProgressTimeoutId = window.setTimeout(() => {
          if (
            !isSliderVisible ||
            swiper.destroyed ||
            !swiper.autoplay?.running ||
            typeof sliderEl.animateProgress !== "function"
          ) {
            return;
          }

          sliderEl.animateProgress(swiper.params.autoplay.delay);
        }, 100);
      }

      function stopSliderAutoplay(swiper) {
        if (!swiper) return;

        window.clearTimeout(sliderEl.autoplayProgressTimeoutId);

        if (swiper.autoplay?.running) {
          swiper.autoplay.stop();
        }

        resetSliderProgress();
        syncPaginationState(swiper.realIndex);
      }

      function handleSliderVisibility(swiper, shouldBeVisible) {
        if (shouldBeVisible === isSliderVisible) return;

        isSliderVisible = shouldBeVisible;

        if (isSliderVisible) {
          startSliderAutoplay(swiper);
          return;
        }

        stopSliderAutoplay(swiper);
      }

      function isElementVisibleInViewport(element) {
        const rect = element.getBoundingClientRect();
        const viewportHeight =
          window.innerHeight || document.documentElement.clientHeight;
        const viewportWidth =
          window.innerWidth || document.documentElement.clientWidth;

        if (rect.width <= 0 || rect.height <= 0) {
          return false;
        }

        const visibleHeight =
          Math.min(rect.bottom, viewportHeight) - Math.max(rect.top, 0);
        const visibleWidth =
          Math.min(rect.right, viewportWidth) - Math.max(rect.left, 0);

        if (visibleHeight <= 0 || visibleWidth <= 0) {
          return false;
        }

        const visibleArea = visibleHeight * visibleWidth;
        const totalArea = rect.width * rect.height;

        return totalArea > 0 && visibleArea / totalArea >= sliderVisibilityThreshold;
      }

      function bindSliderVisibility(swiper) {
        sliderContainer.startBodySliderAutoplay = () => {
          handleSliderVisibility(swiper, true);
        };

        sliderContainer.stopBodySliderAutoplay = () => {
          handleSliderVisibility(swiper, false);
        };

        if (!("IntersectionObserver" in window)) {
          handleSliderVisibility(swiper, isElementVisibleInViewport(sliderContainer));
          return;
        }

        const observer = new IntersectionObserver(
          (entries) => {
            entries.forEach((entry) => {
              handleSliderVisibility(
                swiper,
                entry.isIntersecting &&
                  entry.intersectionRatio >= sliderVisibilityThreshold,
              );
            });
          },
          {
            threshold: [0, sliderVisibilityThreshold, 1],
          },
        );

        observer.observe(sliderContainer);
        handleSliderVisibility(swiper, isElementVisibleInViewport(sliderContainer));
      }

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
            const originalPagination = sliderEl.querySelector(".h-slider__pagination");
            const textWrappers = sliderEl.querySelectorAll(".h-slider__text-wrapper");

            if (!originalPagination) return;

            // Clona la paginacion para ubicarla dentro de cada variante de contenido.
            textWrappers.forEach((wrapper) => {
              const variants = wrapper.querySelectorAll(".h-slider__content-variant");

              if (variants.length) {
                variants.forEach((variant) => {
                  const clone = originalPagination.cloneNode(true);
                  clone.classList.add("h-slider__pagination-clone");

                  const progressSlot = variant.querySelector(".h-slider__progress-slot");
                  const eyebrow = variant.querySelector(".h-slider__eyebrow");
                  const subtitle = variant.querySelector(".h-slider__subtitle");

                  if (progressSlot) {
                    progressSlot.appendChild(clone);
                  } else if (eyebrow) {
                    eyebrow.after(clone);
                  } else if (subtitle) {
                    subtitle.after(clone);
                  } else {
                    variant.insertBefore(clone, variant.firstChild);
                  }

                  setCloneBulletCount(clone);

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

              setCloneBulletCount(clone);

              paginationClones.push(clone);

              clone
                .querySelectorAll(".swiper-pagination-bullet")
                .forEach((bullet, index) => {
                  bullet.addEventListener("click", () => {
                    swiper.slideToLoop(index);
                  });
                });
            });

            // En mobile, agrega tambien una copia dentro de la zona de media.
            sliderEl.querySelectorAll(".swiper-slide").forEach((slide) => {
              const media = slide.querySelector(".h-slider__media-mobile");
              if (!media) return;

              const clone = originalPagination.cloneNode(true);
              clone.classList.add(
                "h-slider__pagination-clone",
                "h-slider__pagination-clone--mobile-media",
              );

              media.appendChild(clone);
              setCloneBulletCount(clone);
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
                const bullets = clone.querySelectorAll(".swiper-pagination-bullet");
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
            syncMediaMode();
            resetProgress();
            stopSliderAutoplay(swiper);
            bindSliderVisibility(swiper);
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
            if (sliderEl.animateProgress && this.autoplay?.running && isSliderVisible) {
              sliderEl.animateProgress(this.params.autoplay.delay);
            }
          },
        },
      });
    });
  }

  function setCloneBulletCount(clone) {
    const bullets = clone.querySelectorAll(".swiper-pagination-bullet");
    const count = bullets.length > 0 ? bullets.length : 1;
    clone.style.setProperty("--hsb-bullet-count", String(count));
  }
});
