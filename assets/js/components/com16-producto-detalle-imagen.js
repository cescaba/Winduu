document.addEventListener('DOMContentLoaded', () => {
  const components = document.querySelectorAll('.js-com16');
  if (!components.length) return;

  components.forEach((component) => {
    const tabs = Array.from(component.querySelectorAll('.js-com16-tab'));
    const scenes = Array.from(component.querySelectorAll('.js-com16-scene'));
    const points = Array.from(component.querySelectorAll('.js-com16-point'));
    const detailNumber = component.querySelector('.js-com16-detail-number');
    const detailTitle = component.querySelector('.js-com16-detail-title');
    const detailDescription = component.querySelector('.js-com16-detail-description');
    const detailZoom = component.querySelector('.js-com16-detail-zoom');

    if (!tabs.length || !scenes.length) return;

    const activePointByTab = new Map();
    const mobileBreakpoint = parseInt(component.dataset.mobileBreakpoint || '768', 10) || 768;

    function isMobileViewport() {
      return window.matchMedia(`(max-width: ${mobileBreakpoint}px)`).matches;
    }

    function getPointValue(point, useMobile, axis) {
      const desktopValue = axis === 'x' ? (point.dataset.pointX || '50') : (point.dataset.pointY || '50');
      const mobileValue = axis === 'x'
        ? (point.dataset.pointMobileX || desktopValue)
        : (point.dataset.pointMobileY || desktopValue);
      return parseFloat(useMobile ? mobileValue : desktopValue) || 50;
    }

    function getCoverMappedCoordinates(scene, image, xPercent, yPercent) {
      const sceneWidth = scene.clientWidth;
      const sceneHeight = scene.clientHeight;
      const imageWidth = image.naturalWidth || image.clientWidth;
      const imageHeight = image.naturalHeight || image.clientHeight;

      if (!sceneWidth || !sceneHeight || !imageWidth || !imageHeight) {
        return {
          left: `${xPercent}%`,
          top: `${yPercent}%`,
        };
      }

      // object-fit: cover mapping
      const scale = Math.max(sceneWidth / imageWidth, sceneHeight / imageHeight);
      const renderedWidth = imageWidth * scale;
      const renderedHeight = imageHeight * scale;
      const offsetX = (sceneWidth - renderedWidth) / 2;
      const offsetY = (sceneHeight - renderedHeight) / 2;

      const leftPx = offsetX + (xPercent / 100) * renderedWidth;
      const topPx = offsetY + (yPercent / 100) * renderedHeight;

      return {
        left: `${leftPx}px`,
        top: `${topPx}px`,
      };
    }

    function updatePointCoordinates() {
      const useMobile = isMobileViewport();
      scenes.forEach((scene) => {
        const image = scene.querySelector('.COM16-producto-detalle-imagen__image');
        if (!image) return;

        scene.querySelectorAll('.js-com16-point').forEach((point) => {
          const x = getPointValue(point, useMobile, 'x');
          const y = getPointValue(point, useMobile, 'y');
          const mapped = getCoverMappedCoordinates(scene, image, x, y);
          point.style.left = mapped.left;
          point.style.top = mapped.top;
        });
      });
    }

    function getPointsByTab(tabId) {
      return points.filter((point) => point.dataset.tabId === tabId);
    }

    function updateDetail(point) {
      if (!point) return;

      if (detailNumber) detailNumber.textContent = point.dataset.detailNumber || '';
      if (detailTitle) detailTitle.textContent = point.dataset.detailTitle || '';
      if (detailDescription) detailDescription.textContent = point.dataset.detailDescription || '';

      if (detailZoom) {
        const zoomSrc = point.dataset.detailZoom || '';
        if (zoomSrc !== '') {
          detailZoom.src = zoomSrc;
        } else {
          detailZoom.removeAttribute('src');
        }
        detailZoom.alt = point.dataset.detailTitle || 'Detalle ampliado';
      }
    }

    function setActivePoint(tabId, pointKey) {
      const tabPoints = getPointsByTab(tabId);
      if (!tabPoints.length) {
        if (detailNumber) detailNumber.textContent = '';
        if (detailTitle) detailTitle.textContent = '';
        if (detailDescription) detailDescription.textContent = '';
        if (detailZoom) detailZoom.removeAttribute('src');
        return;
      }

      let point = tabPoints.find((item) => item.dataset.pointKey === pointKey);
      if (!point) point = tabPoints[0];

      tabPoints.forEach((item) => item.classList.remove('is-active'));
      point.classList.add('is-active');
      activePointByTab.set(tabId, point.dataset.pointKey || '0');
      updateDetail(point);
    }

    function setActiveTab(tabId) {
      tabs.forEach((tab) => {
        const isActive = tab.dataset.tabId === tabId;
        tab.classList.toggle('is-active', isActive);
        tab.setAttribute('aria-selected', isActive ? 'true' : 'false');
      });

      scenes.forEach((scene) => {
        scene.classList.toggle('is-active', scene.dataset.tabId === tabId);
      });

      updatePointCoordinates();
      setActivePoint(tabId, activePointByTab.get(tabId));
    }

    points.forEach((point) => {
      point.addEventListener('click', () => {
        const tabId = point.dataset.tabId || '';
        if (!tabId) return;
        setActiveTab(tabId);
        setActivePoint(tabId, point.dataset.pointKey || '0');
      });
    });

    tabs.forEach((tab) => {
      tab.addEventListener('click', () => {
        const tabId = tab.dataset.tabId || '';
        if (!tabId) return;
        setActiveTab(tabId);
      });
    });

    const initiallyActiveTab = tabs.find((tab) => tab.classList.contains('is-active')) || tabs[0];
    const initialTabId = initiallyActiveTab?.dataset.tabId || '';
    if (initialTabId !== '') {
      setActiveTab(initialTabId);
    }

    let resizeRafId = null;
    window.addEventListener('resize', () => {
      if (resizeRafId !== null) return;
      resizeRafId = window.requestAnimationFrame(() => {
        updatePointCoordinates();
        resizeRafId = null;
      });
    }, { passive: true });
    window.addEventListener('load', updatePointCoordinates);

    component.querySelectorAll('.COM16-producto-detalle-imagen__image').forEach((image) => {
      if (image.complete) return;
      image.addEventListener('load', updatePointCoordinates, { once: true });
    });
  });
});
