function initFooterReveal() {
  const footer = document.querySelector('.site-footer');
  const siteContent = document.querySelector('.site-content');
  const transitionContainer = document.querySelector('.h-slider__target-content') || document.querySelector('.v-slider__target-content');
  const disableRevealQuery = window.matchMedia('(max-width: 920px)');

  if (!footer) return;

  footer.classList.add('site-footer--reveal-opacity');

  // Si el footer está dentro del contenedor de transición (slider),
  // usa position: sticky, no necesita margin-bottom
  const isInsideTransition = transitionContainer && transitionContainer.contains(footer);
  const scrollTarget = isInsideTransition ? transitionContainer : window;
  let ticking = false;

  function clamp(value, min, max) {
    return Math.min(Math.max(value, min), max);
  }

  function setRevealProgress(progress) {
    const normalizedProgress = clamp(progress, 0, 1);
    const opacityDelay = 0.35;
    const delayedProgress = clamp((normalizedProgress - opacityDelay) / (1 - opacityDelay), 0, 1);
    const opacityProgress = 0.08 + (Math.pow(delayedProgress, 1.8) * 0.92);

    footer.style.setProperty('--footer-reveal-progress', opacityProgress.toFixed(3));
  }

  function updateFooterOpacity() {
    if (disableRevealQuery.matches) {
      setRevealProgress(1);
      return;
    }

    const footerHeight = footer.offsetHeight;

    if (!footerHeight) {
      setRevealProgress(0);
      return;
    }

    if (isInsideTransition) {
      const containerRect = transitionContainer.getBoundingClientRect();
      const footerRect = footer.getBoundingClientRect();
      const visibleTop = Math.max(footerRect.top, containerRect.top);
      const visibleBottom = Math.min(footerRect.bottom, containerRect.bottom);
      const visibleHeight = Math.max(0, visibleBottom - visibleTop);
      const maxVisibleHeight = Math.min(footerHeight, transitionContainer.clientHeight);

      setRevealProgress(visibleHeight / maxVisibleHeight);
      return;
    }

    if (!siteContent) {
      setRevealProgress(1);
      return;
    }

    const siteContentRect = siteContent.getBoundingClientRect();
    const revealDistance = window.innerHeight - siteContentRect.bottom;

    setRevealProgress(revealDistance / footerHeight);
  }

  if (isInsideTransition) {
    function requestFooterUpdate() {
      if (ticking) return;

      ticking = true;
      requestAnimationFrame(() => {
        updateFooterOpacity();
        ticking = false;
      });
    }

    updateFooterOpacity();
    transitionContainer.addEventListener('scroll', requestFooterUpdate, { passive: true });
    window.addEventListener('resize', requestFooterUpdate);
    window.addEventListener('load', requestFooterUpdate);

    if (typeof ResizeObserver !== 'undefined') {
      const resizeObserver = new ResizeObserver(requestFooterUpdate);
      resizeObserver.observe(footer);
      resizeObserver.observe(transitionContainer);
    }

    if (typeof disableRevealQuery.addEventListener === 'function') {
      disableRevealQuery.addEventListener('change', requestFooterUpdate);
    } else if (typeof disableRevealQuery.addListener === 'function') {
      disableRevealQuery.addListener(requestFooterUpdate);
    }

    return;
  }

  // Footer normal con efecto reveal (position fixed)
  if (!siteContent) return;

  function updateFooterSpacing() {
    if (disableRevealQuery.matches) {
      siteContent.style.marginBottom = '0px';
      return;
    }

    const footerRect = footer.getBoundingClientRect();
    const footerHeight = footerRect.height;

    siteContent.style.marginBottom = `${footerHeight}px`;
  }

  function requestFooterUpdate() {
    if (ticking) return;

    ticking = true;
    requestAnimationFrame(() => {
      updateFooterSpacing();
      updateFooterOpacity();
      ticking = false;
    });
  }

  // Aplicar inmediatamente
  updateFooterSpacing();
  updateFooterOpacity();

  // Reaplicar cuando todo esté completamente cargado (imágenes, fuentes, etc.)
  window.addEventListener('load', requestFooterUpdate);
  scrollTarget.addEventListener('scroll', requestFooterUpdate, { passive: true });
  window.addEventListener('resize', requestFooterUpdate);

  // Observar cambios en el tamaño del footer
  if (typeof ResizeObserver !== 'undefined') {
    const resizeObserver = new ResizeObserver(() => {
      requestFooterUpdate();
    });
    resizeObserver.observe(footer);
  } else {
    // Fallback para navegadores sin ResizeObserver
    window.addEventListener('resize', requestFooterUpdate);
  }

  if (typeof disableRevealQuery.addEventListener === 'function') {
    disableRevealQuery.addEventListener('change', requestFooterUpdate);
  } else if (typeof disableRevealQuery.addListener === 'function') {
    disableRevealQuery.addListener(requestFooterUpdate);
  }
}

// Ejecutar lo antes posible
if (document.readyState === 'loading') {
  document.addEventListener('DOMContentLoaded', initFooterReveal);
} else {
  initFooterReveal();
}
