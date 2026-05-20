// assets/js/components/v-slider.js

document.addEventListener('DOMContentLoaded', function() {
    const sliders = document.querySelectorAll('.js-v-slider');

    if (sliders.length > 0) {
        sliders.forEach(sliderEl => {
            const sliderContainer = sliderEl.closest('.v-slider');

            // Buscar el contenido objetivo para la transición
            const targetSelector = sliderContainer?.dataset.target;
            const targetContent = targetSelector
                ? document.querySelector(targetSelector)
                : document.querySelector('.js-main-content');

            // Configurar transición si existe contenido objetivo
            if (targetContent && sliderContainer) {
                setupVerticalSlider(sliderEl, sliderContainer, targetContent);
            }
        });
    }

    function setupVerticalSlider(sliderEl, sliderContainer, targetContent) {
        let touchStartY = 0;
        let isLocked = false;
        const scrollLockDuration = 700;
        const themeUrl = sliderContainer.dataset.themeUrl || '';
        const paginationEl = sliderEl.querySelector('.v-slider__pagination');

        function mountPaginationInSlide(slide) {
            if (!paginationEl || !slide) return;
            const slot = slide.querySelector('.v-slider__pagination-slot');
            if (!slot) return;
            if (paginationEl.parentElement !== slot) {
                slot.appendChild(paginationEl);
            }
        }

        // Crear botón scroll-up automáticamente
        const scrollUpButton = createScrollUpButton(themeUrl);
        targetContent.insertBefore(scrollUpButton, targetContent.firstChild);

        // Bloquear scroll inicial
        document.body.classList.add('is-v-slider-active');

        // Inicializar Swiper vertical
        const swiper = new Swiper(sliderEl, {
            direction: 'vertical',
            loop: false,
            slidesPerView: 1,
            speed: 1000,
            pagination: paginationEl ? {
                el: paginationEl,
                clickable: true,
                renderBullet: function (index, className) {
                    return `<span class="${className}"><span class="v-slider__progress"></span></span>`;
                }
            } : undefined,
            mousewheel: {
                releaseOnEdges: false,
            },
            on: {
                init: function() {
                    mountPaginationInSlide(this.slides[this.activeIndex]);
                    // Animar primer slide
                    animateSlide(this.slides[this.activeIndex]);
                },
                slideChangeTransitionStart: function() {
                    mountPaginationInSlide(this.slides[this.activeIndex]);
                    // Fade out del slide actual
                    fadeOutSlides();

                    // Mostrar overlay negro brevemente
                    const currentSlide = this.slides[this.activeIndex];
                    const overlay = currentSlide.querySelector('.v-slider__bg-overlay');
                    if (overlay) {
                        overlay.style.opacity = '1';
                    }

                    // Esperar para iniciar animación del nuevo slide
                    setTimeout(() => {
                        animateSlide(this.slides[this.activeIndex]);
                    }, 600);
                },
                slideChangeTransitionEnd: function() {
                    mountPaginationInSlide(this.slides[this.activeIndex]);
                    // Resetear overlays
                    resetOverlays();
                    // Manejar último slide
                    handleLastSlide(this, targetContent);
                }
            }
        });

        // Función para hacer fade out de todos los slides
        function fadeOutSlides() {
            sliderEl.querySelectorAll('.v-slider__slide').forEach(slide => {
                const content = slide.querySelector('.v-slider__content');
                const img = slide.querySelector('.v-slider__image');
                if (content) content.classList.remove('is-active');
                if (img) img.classList.remove('is-active');
            });
        }

        // Función para resetear overlays
        function resetOverlays() {
            sliderEl.querySelectorAll('.v-slider__bg-overlay').forEach(overlay => {
                overlay.style.opacity = '0';
            });
        }

        // Función para animar un slide
        function animateSlide(slide) {
            const overlay = slide.querySelector('.v-slider__bg-overlay');
            const img = slide.querySelector('.v-slider__image');
            const content = slide.querySelector('.v-slider__content');

            if (overlay) overlay.style.opacity = '0';
            if (img) img.classList.add('is-active');

            // Contenido aparece con delay
            setTimeout(() => {
                if (content) content.classList.add('is-active');
            }, 800);
        }

        // Función para manejar el último slide
        function handleLastSlide(swiperInstance, targetContent) {
            const lastSlideIndex = swiperInstance.slides.length - 1;

            if (swiperInstance.activeIndex === lastSlideIndex) {
                // Habilitar mousewheel para detectar scroll adicional
                swiperInstance.mousewheel.enable();

                const unlockScrollToPrincipal = (event) => {
                    if (event.deltaY > 0) {
                        activateContent();
                        window.removeEventListener('wheel', unlockScrollToPrincipal);
                    }
                };
                window.addEventListener('wheel', unlockScrollToPrincipal, { passive: false });
            }
        }

        // Función para activar el contenido principal
        function activateContent() {
            if (isLocked) return;
            isLocked = true;

            targetContent.classList.add('is-active');
            document.body.classList.remove('is-v-slider-active');

            setTimeout(() => {
                isLocked = false;
            }, scrollLockDuration);
        }

        // Función para desactivar el contenido (volver al slider)
        function deactivateContent() {
            if (isLocked) return;
            isLocked = true;

            targetContent.classList.remove('is-active');
            document.body.classList.add('is-v-slider-active');

            // Volver al primer slide
            swiper.slideTo(0);

            setTimeout(() => {
                isLocked = false;
            }, scrollLockDuration);
        }

        // Touch events para móvil en el último slide
        sliderContainer.addEventListener('touchstart', (e) => {
            if (!e.changedTouches || !e.changedTouches.length) return;
            touchStartY = e.changedTouches[0].clientY;
        }, { passive: true });

        sliderContainer.addEventListener('touchend', (e) => {
            if (!e.changedTouches || !e.changedTouches.length) return;
            const deltaY = touchStartY - e.changedTouches[0].clientY;
            const lastSlideIndex = swiper.slides.length - 1;

            // Swipe hacia arriba en el último slide
            if (deltaY > 50 && swiper.activeIndex === lastSlideIndex && !targetContent.classList.contains('is-active')) {
                activateContent();
            }
        }, { passive: true });

        // Click en botones scroll-down
        const scrollDownButtons = sliderContainer.querySelectorAll('.js-scroll-down');
        scrollDownButtons.forEach(btn => {
            btn.addEventListener('click', (e) => {
                e.preventDefault();
                activateContent();
            });
        });

        // Click en botón scroll-up
        const scrollUpBtn = scrollUpButton.querySelector('.js-scroll-up');
        scrollUpBtn.addEventListener('click', (e) => {
            e.preventDefault();
            deactivateContent();
        });

        // Exponer funciones globalmente si se necesitan
        sliderContainer.activateContent = activateContent;
        sliderContainer.deactivateContent = deactivateContent;
        sliderContainer.swiper = swiper;
    }

    // Función para crear el botón scroll-up con wrapper container
    function createScrollUpButton(themeUrl) {
        const wrapper = document.createElement('div');
        wrapper.className = 'v-slider__scroll-up-wrapper';
        wrapper.innerHTML = `
            <div class="container">
                <div class="v-slider__scroll-up js-scroll-up">
                    <span class="v-slider__scroll-up-text">Subir</span>
                    <span class="v-slider__scroll-up-icon">
                        <img src="${themeUrl}/assets/icons/arrow-scroll-up.svg" alt="Scroll up">
                    </span>
                </div>
            </div>
        `;
        return wrapper;
    }
});
