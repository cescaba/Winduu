function initContactBtnObserver() {
  const contactBtn = document.querySelector('.js-contact-btn');
  const darkElements = document.querySelectorAll('[data-header-theme="dark"]');
  const lightElements = document.querySelectorAll('[data-header-theme="light"]');

  if (!contactBtn) return;

  // Sets para trackear elementos activos
  const activeDarkElements = new Set();
  const activeLightElements = new Set();

  // Función para actualizar el estado del botón
  // Prioridad: light > dark > default
  function updateButtonState() {
    if (activeLightElements.size > 0) {
      // Si hay algún elemento light activo, vuelve al estado original
      contactBtn.classList.remove('is-dark-bg');
    } else if (activeDarkElements.size > 0) {
      // Si hay elementos dark activos (y ningún light), fondo oscuro
      contactBtn.classList.add('is-dark-bg');
    } else {
      // Sin elementos activos, estado original
      contactBtn.classList.remove('is-dark-bg');
    }
  }

  // Obtener la posición del botón
  function getButtonCenter() {
    const btnRect = contactBtn.getBoundingClientRect();
    return btnRect.top + (btnRect.height / 2);
  }

  // Crear observer con rootMargin dinámico
  function createObserver(activeSet) {
    const btnCenter = getButtonCenter();
    const topMargin = -btnCenter + 1;
    const bottomMargin = -(window.innerHeight - btnCenter) + 1;

    const observerOptions = {
      root: null,
      threshold: 0,
      rootMargin: `${topMargin}px 0px ${bottomMargin}px 0px`
    };

    return new IntersectionObserver((entries) => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          activeSet.add(entry.target);
        } else {
          activeSet.delete(entry.target);
        }
      });
      updateButtonState();
    }, observerOptions);
  }

  // Crear observers para dark y light
  let darkObserver = darkElements.length > 0 ? createObserver(activeDarkElements) : null;
  let lightObserver = lightElements.length > 0 ? createObserver(activeLightElements) : null;

  // Observar elementos
  if (darkObserver) darkElements.forEach(el => darkObserver.observe(el));
  if (lightObserver) lightElements.forEach(el => lightObserver.observe(el));

  // Verificación inicial inmediata
  function checkInitialState() {
    const btnCenter = getButtonCenter();

    darkElements.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (btnCenter >= rect.top && btnCenter <= rect.bottom) {
        activeDarkElements.add(el);
      }
    });

    lightElements.forEach(el => {
      const rect = el.getBoundingClientRect();
      if (btnCenter >= rect.top && btnCenter <= rect.bottom) {
        activeLightElements.add(el);
      }
    });

    updateButtonState();
  }

  checkInitialState();

  // Recrear observers en resize
  let resizeTimeout;
  window.addEventListener('resize', () => {
    clearTimeout(resizeTimeout);
    resizeTimeout = setTimeout(() => {
      if (darkObserver) darkObserver.disconnect();
      if (lightObserver) lightObserver.disconnect();
      activeDarkElements.clear();
      activeLightElements.clear();

      darkObserver = darkElements.length > 0 ? createObserver(activeDarkElements) : null;
      lightObserver = lightElements.length > 0 ? createObserver(activeLightElements) : null;

      if (darkObserver) darkElements.forEach(el => darkObserver.observe(el));
      if (lightObserver) lightElements.forEach(el => lightObserver.observe(el));

      checkInitialState();
    }, 100);
  });
}

function initHeaderScroll() {
  const header = document.querySelector('.js-header');
  const inlineStickyMenus = document.querySelectorAll('.js-inline-sticky-menu, .pro-aluminio-sticky-menu');

  if (!header) return;

  // Detectar si hay slider (h-slider o v-slider) con contenido scrolleable
  const sliderTargetContent = document.querySelector('.h-slider__target-content') || document.querySelector('.v-slider__target-content');
  const hasSlider = !!sliderTargetContent;

  let lastScrollY = 0;
  let ticking = false;

  // Función para obtener el scroll position actual
  function getScrollY() {
    if (hasSlider) {
      return sliderTargetContent.scrollTop;
    }
    return window.scrollY;
  }

  function setInlineStickyMenuVisibility(visible) {
    if (!inlineStickyMenus.length) return;
    inlineStickyMenus.forEach((menu) => {
      menu.classList.toggle('is-visible', visible);
    });
  }

  function updateHeader() {
    const currentScrollY = getScrollY();

    // Si estamos muy arriba, siempre mostrar
    if (currentScrollY < 100) {
      header.classList.remove('is-hidden');
      setInlineStickyMenuVisibility(false);
      lastScrollY = currentScrollY;
      ticking = false;
      return;
    }

    const delta = currentScrollY - lastScrollY;
    const directionThreshold = 6;

    if (Math.abs(delta) < directionThreshold) {
      ticking = false;
      return;
    }

    // Scroll hacia abajo → ocultar
    if (delta > 0) {
      header.classList.add('is-hidden');
      setInlineStickyMenuVisibility(true);
    }
    // Scroll hacia arriba → mostrar
    else {
      header.classList.remove('is-hidden');
      setInlineStickyMenuVisibility(false);
    }

    lastScrollY = currentScrollY;
    ticking = false;
  }

  // Escuchar scroll del elemento correcto
  const scrollTarget = hasSlider ? sliderTargetContent : window;

  scrollTarget.addEventListener('scroll', () => {
    if (!ticking) {
      requestAnimationFrame(updateHeader);
      ticking = true;
    }
  }, { passive: true });

  // Sincroniza estado al cargar
  updateHeader();
}

function initProCrumbsScroller() {
  const wrappers = document.querySelectorAll('.js-pro-crumbs-wrap');
  if (!wrappers.length) return;

  wrappers.forEach((wrap) => {
    const crumbs = wrap.querySelector('.js-pro-crumbs');
    const arrows = Array.from(wrap.querySelectorAll('.js-pro-crumbs-arrow'));
    if (!crumbs || !arrows.length) return;

    function updateState() {
      const maxScroll = Math.max(0, crumbs.scrollWidth - crumbs.clientWidth);
      const scrollLeft = crumbs.scrollLeft;
      const hasOverflow = maxScroll > 1;
      const atStart = scrollLeft <= 1;
      const atEnd = maxScroll - scrollLeft <= 1;

      wrap.classList.toggle('is-scrollable', hasOverflow);
      wrap.classList.toggle('is-at-start', hasOverflow && atStart && !atEnd);
      wrap.classList.toggle('is-at-end', hasOverflow && atEnd && !atStart);
      wrap.classList.toggle('is-middle', hasOverflow && !atStart && !atEnd);
    }

    arrows.forEach((arrow) => {
      arrow.addEventListener('click', () => {
        const dir = arrow.dataset.dir === 'left' ? -1 : 1;
        const delta = Math.max(140, Math.floor(crumbs.clientWidth * 0.6));
        crumbs.scrollBy({ left: dir * delta, behavior: 'smooth' });
      });
    });

    crumbs.addEventListener('scroll', updateState, { passive: true });
    window.addEventListener('resize', updateState);
    window.addEventListener('load', updateState);
    setTimeout(updateState, 0);
  });
}

document.addEventListener('DOMContentLoaded', () => {
  initContactBtnObserver();
  initHeaderScroll();
  initProCrumbsScroller();
});
