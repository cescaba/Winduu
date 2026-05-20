(() => {
  const openModalSelector = '.modal-plus-control.is-open, .com14-modal-solicitar-catalogo.is-open, .modal-prestaciones.is-open, .modal-testimonial.is-open, .com08-store-locator__compare-modal.is-open';
  const TABLET_MEDIA_QUERY = '(max-width: 1194px)';
  const PERMEABILIDAD_MODAL_ID = 'ensayo-permeabilidad-aire';

  function syncGlobalModalState() {
    const hasOpenModal = !!document.querySelector(openModalSelector);
    document.body.classList.toggle('has-site-modal-open', hasOpenModal);
    document.body.style.overflow = hasOpenModal ? 'hidden' : '';
  }

  function getScrollableTableContainer(modal) {
    if (!modal) return null;

    const tbody = modal.querySelector('.modal-prestaciones__table tbody');
    const tableWrap = modal.querySelector('.modal-prestaciones__table-wrap');

    const tbodyCanScroll = !!tbody && tbody.scrollHeight > tbody.clientHeight + 1;
    if (tbodyCanScroll) return tbody;

    const wrapCanScroll = !!tableWrap && tableWrap.scrollHeight > tableWrap.clientHeight + 1;
    if (wrapCanScroll) return tableWrap;

    return tbody || tableWrap;
  }

  function updateTableScrollState(scope) {
    if (!scope) return;

    scope.querySelectorAll('.modal-prestaciones__table').forEach((table) => {
      const tbody = table.querySelector('tbody');
      if (!tbody) return;

      const hasVerticalScroll = tbody.scrollHeight > tbody.clientHeight + 1;
      table.classList.toggle('has-tbody-scroll', hasVerticalScroll);
    });
  }

  function updateContentScrollState(modal) {
    if (!modal) return;
      const scrollContainer = getScrollableTableContainer(modal);
      if (!scrollContainer) return;
    
      // Agregar shadow al header si hay scroll en la zona de tabla
      if (scrollContainer.scrollTop > 0) {
        modal.classList.add('is-content-scrolled');
      } else {
        modal.classList.remove('is-content-scrolled');
      }
  }

  function bindTableScroll(modal) {
    if (!modal || modal.__modalPrestacionesScrollBound) return;
      const tbody = modal.querySelector('.modal-prestaciones__table tbody');
      const tableWrap = modal.querySelector('.modal-prestaciones__table-wrap');
      if (!tbody && !tableWrap) return;

    modal.__modalPrestacionesScrollBound = true;
      if (tbody) {
        tbody.addEventListener('scroll', () => updateContentScrollState(modal), { passive: true });
      }
      if (tableWrap) {
        tableWrap.addEventListener('scroll', () => updateContentScrollState(modal), { passive: true });
      }
  }

  function mountModalsInBody() {
    document.querySelectorAll('.modal-prestaciones').forEach((modal) => {
      if (modal.parentElement !== document.body) {
        document.body.appendChild(modal);
      }
    });
  }

  function ensureModalScrollBodyClass(modal, isTabletOrMobile) {
    if (!modal) return;

    if (!modal.dataset.scrollBodyBase) {
      modal.dataset.scrollBodyBase = modal.classList.contains('modal-prestaciones--scroll-body') ? '1' : '0';
    }

    if (isTabletOrMobile) {
      modal.classList.add('modal-prestaciones--scroll-body');
      return;
    }

    if (modal.dataset.scrollBodyBase === '1') {
      modal.classList.add('modal-prestaciones--scroll-body');
    } else {
      modal.classList.remove('modal-prestaciones--scroll-body');
    }
  }

  function syncResponsiveScrollBodyClass() {
    const isTabletOrMobile = window.matchMedia(TABLET_MEDIA_QUERY).matches;

    document.querySelectorAll('.modal-prestaciones').forEach((modal) => {
      ensureModalScrollBodyClass(modal, isTabletOrMobile);
    });
  }

  function syncResponsivePermeabilidadCarouselClass() {
    const isTabletOrMobile = window.matchMedia(TABLET_MEDIA_QUERY).matches;
    const modal = document.getElementById(PERMEABILIDAD_MODAL_ID);
    if (!modal) return;

    if (!modal.dataset.carouselBase) {
      modal.dataset.carouselBase = modal.classList.contains('modal-prestaciones--desktop-carrusel') ? '1' : '0';
    }

    if (isTabletOrMobile) {
      modal.classList.add('modal-prestaciones--desktop-carrusel');
    } else if (modal.dataset.carouselBase === '1') {
      modal.classList.add('modal-prestaciones--desktop-carrusel');
    } else {
      modal.classList.remove('modal-prestaciones--desktop-carrusel');
    }
  }

  function openModal(modal) {
    if (!modal) return;

    ensureModalScrollBodyClass(modal, window.matchMedia(TABLET_MEDIA_QUERY).matches);
    modal.classList.add('is-open');
    modal.setAttribute('aria-hidden', 'false');
    document.body.classList.add('modal-prestaciones-open');
    syncGlobalModalState();
    
    const tbody = modal.querySelector('.modal-prestaciones__table tbody');
    const tableWrap = modal.querySelector('.modal-prestaciones__table-wrap');
    if (tbody) tbody.scrollTop = 0;
    if (tableWrap) tableWrap.scrollTop = 0;
    
    requestAnimationFrame(() => {
      updateTableScrollState(modal);
      updateContentScrollState(modal);
    });
  }
  function setupWheelDelegation(modal) {
    if (!modal || modal.__wheelDelegationSetup) return;
    const dialog = modal.querySelector('.modal-prestaciones__dialog');
    const table = modal.querySelector('.modal-prestaciones__table');
    
    if (!dialog || !table) return;
    
    modal.__wheelDelegationSetup = true;
    
    dialog.addEventListener('wheel', (e) => {
      if (!modal.classList.contains('is-open')) return;

      const scrollContainer = getScrollableTableContainer(modal);
      if (!scrollContainer) return;

      const isInsideTable = e.target.closest('.modal-prestaciones__table-wrap, .modal-prestaciones__table');
      if (!isInsideTable) return;
      
      e.preventDefault();
      scrollContainer.scrollTop += e.deltaY;
      updateContentScrollState(modal);
    }, { passive: false });
  }

  function setupTouchBodyHorizontalDelegation(modal) {
    if (!modal || modal.__touchBodyHorizontalSetup) return;

    const tableWrap = modal.querySelector('.modal-prestaciones__table-wrap');
    const tbody = modal.querySelector('.modal-prestaciones__table tbody');
    if (!tableWrap || !tbody) return;

    modal.__touchBodyHorizontalSetup = true;

    let startX = 0;
    let startY = 0;
    let startScrollLeft = 0;
    let startScrollTop = 0;
    let verticalScrollContainer = null;
    let gestureMode = null;
    const gestureThreshold = 8;

    tbody.addEventListener('touchstart', (event) => {
      if (!event.touches?.length) return;
      const touch = event.touches[0];
      startX = touch.clientX;
      startY = touch.clientY;
      startScrollLeft = tableWrap.scrollLeft;
      verticalScrollContainer = getScrollableTableContainer(modal) || tbody;
      startScrollTop = verticalScrollContainer.scrollTop;
      gestureMode = null;
    }, { passive: true });

    tbody.addEventListener('touchmove', (event) => {
      if (!event.touches?.length) return;
      const touch = event.touches[0];
      const deltaX = touch.clientX - startX;
      const deltaY = touch.clientY - startY;

      if (!gestureMode) {
        if (Math.abs(deltaX) < gestureThreshold && Math.abs(deltaY) < gestureThreshold) return;

        if (Math.abs(deltaX) > Math.abs(deltaY) * 1.2) {
          gestureMode = 'x';
        } else {
          gestureMode = 'y';
        }
      }

      if (gestureMode === 'x') {
        event.preventDefault();
        tableWrap.scrollLeft = startScrollLeft - deltaX;
        return;
      }

      event.preventDefault();
      const scrollTarget = verticalScrollContainer || tbody;
      scrollTarget.scrollTop = startScrollTop - deltaY;
      updateContentScrollState(modal);
    }, { passive: false });

    tbody.addEventListener('touchend', () => {
      gestureMode = null;
    }, { passive: true });
  }

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove('is-open');
    modal.setAttribute('aria-hidden', 'true');
    if (!document.querySelector('.modal-prestaciones.is-open')) {
      document.body.classList.remove('modal-prestaciones-open');
    }
    modal.classList.remove('is-content-scrolled');
    syncGlobalModalState();
  }

  function setActiveRow(row) {
    if (!row) return;
    const tbody = row.closest('tbody');
    if (!tbody) return;
    tbody
      .querySelectorAll('.js-modal-prestaciones-row')
      .forEach((item) => item.classList.remove('is-active'));
    row.classList.add('is-active');
  }

  function isRowInteractionEnabled(row) {
    if (!row) return false;
    const modal = row.closest('.modal-prestaciones');
    if (!modal) return false;
    return modal.getAttribute('data-row-interactive') === '1';
  }

  function initModalPrestaciones() {
    if (window.__modalPrestacionesInitialized) return;
    window.__modalPrestacionesInitialized = true;
    mountModalsInBody();
    syncResponsiveScrollBodyClass();
    syncResponsivePermeabilidadCarouselClass();

    document.addEventListener('click', (event) => {
      const openTrigger = event.target.closest('[data-com17-open]');
      if (openTrigger) {
        event.preventDefault();
        syncResponsiveScrollBodyClass();
        syncResponsivePermeabilidadCarouselClass();
        const modalId = openTrigger.getAttribute('data-com17-modal-id');
        if (!modalId) return;
        const modal = document.getElementById(modalId);
        bindTableScroll(modal);
        setupWheelDelegation(modal);
        setupTouchBodyHorizontalDelegation(modal);
        openModal(modal);
        return;
      }

      const closeTrigger = event.target.closest('[data-modal-prestaciones-close]');
      if (closeTrigger) {
        event.preventDefault();
        const modal = closeTrigger.closest('.modal-prestaciones');
        closeModal(modal);
        return;
      }

      const row = event.target.closest('.js-modal-prestaciones-row');
      if (row) {
        if (!isRowInteractionEnabled(row)) return;
        setActiveRow(row);
      }
    });

    document.addEventListener('keydown', (event) => {
      if (event.key === 'Escape') {
        document
          .querySelectorAll('.modal-prestaciones.is-open')
          .forEach((modal) => closeModal(modal));
        return;
      }

      const row = event.target.closest('.js-modal-prestaciones-row');
      if (!row) return;
      if (!isRowInteractionEnabled(row)) return;

      if (event.key === 'Enter' || event.key === ' ') {
        event.preventDefault();
        setActiveRow(row);
      }
    });

    window.addEventListener('resize', () => {
      syncResponsiveScrollBodyClass();
      syncResponsivePermeabilidadCarouselClass();
      document
        .querySelectorAll('.modal-prestaciones.is-open')
        .forEach((modal) => {
          updateTableScrollState(modal);
          updateContentScrollState(modal);
        });
    });

    document.querySelectorAll('.modal-prestaciones').forEach((modal) => {
      bindTableScroll(modal);
      setupWheelDelegation(modal);
      setupTouchBodyHorizontalDelegation(modal);
        updateTableScrollState(modal);
        updateContentScrollState(modal);
      });
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initModalPrestaciones);
  } else {
    initModalPrestaciones();
  }
})();
