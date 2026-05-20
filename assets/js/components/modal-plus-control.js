// assets/js/components/modal-plus-control.js

document.addEventListener('DOMContentLoaded', function() {
  const modals = Array.from(document.querySelectorAll('.modal-plus-control'));
  if (modals.length === 0) return;
  const openModalSelector = '.modal-plus-control.is-open, .com14-modal-solicitar-catalogo.is-open, .modal-prestaciones.is-open, .modal-testimonial.is-open, .com08-store-locator__compare-modal.is-open';

  function syncGlobalModalState() {
    const hasOpenModal = !!document.querySelector(openModalSelector);
    document.body.classList.toggle('has-site-modal-open', hasOpenModal);
    document.body.style.overflow = hasOpenModal ? 'hidden' : '';
  }

  function syncScrollbarWidth(modal) {
    const container = modal.querySelector('.modal-plus-control__container');
    if (!container) return;
    const scrollbarWidth = Math.max(container.offsetWidth - container.clientWidth, 0);
    modal.style.setProperty('--modal-plus-control-scrollbar', `${scrollbarWidth}px`);
  }

  function bindContainerScroll(modal) {
    const container = modal.querySelector('.modal-plus-control__container');
    const header = modal.querySelector('.modal-plus-control__header');
    if (!container || !header) return;

    if (container.dataset.scrollBound === '1') return;
    container.dataset.scrollBound = '1';

    container.addEventListener('scroll', function() {
      if (container.scrollTop > 0) {
        header.classList.add('is-scrolled');
      } else {
        header.classList.remove('is-scrolled');
      }
    });
  }

  function resetModalScroll(modal) {
    const container = modal.querySelector('.modal-plus-control__container');
    const header = modal.querySelector('.modal-plus-control__header');

    if (container) {
      container.scrollTop = 0;
    }

    if (header) {
      header.classList.remove('is-scrolled');
    }
  }

  function switchTab(modal, tabName) {
    const tabs = modal.querySelectorAll('.modal-plus-control__tab');
    const panels = modal.querySelectorAll('.modal-plus-control__panel');

    tabs.forEach(function(tab) {
      tab.classList.remove('modal-plus-control__tab--active');
    });
    panels.forEach(function(panel) {
      panel.classList.remove('modal-plus-control__panel--active');
    });

    const activeTab = modal.querySelector(`[data-tab="${tabName}"]`);
    const activePanel = modal.querySelector(`[data-panel="${tabName}"]`);

    if (activeTab && activePanel) {
      activeTab.classList.add('modal-plus-control__tab--active');
      activePanel.classList.add('modal-plus-control__panel--active');
    }

    resetModalScroll(modal);
  }

  function clearActiveState(modal) {
    const tabs = modal.querySelectorAll('.modal-plus-control__tab');
    const panels = modal.querySelectorAll('.modal-plus-control__panel');

    tabs.forEach(function(tab) {
      tab.classList.remove('modal-plus-control__tab--active');
    });
    panels.forEach(function(panel) {
      panel.classList.remove('modal-plus-control__panel--active');
    });
  }

  function openModal(modal, tabName) {
    if (!modal) return;
    const resolvedTab = (tabName && String(tabName).trim() !== '') ? tabName : 'control';

    // Prepara estado antes de mostrar para evitar parpadeo visual entre tabs.
    clearActiveState(modal);
    switchTab(modal, resolvedTab);

    modal.classList.add('is-open');
    syncGlobalModalState();

    bindContainerScroll(modal);
    resetModalScroll(modal);

    requestAnimationFrame(function() {
      syncScrollbarWidth(modal);
    });
  }

  function closeModal(modal, e) {
    if (e) {
      e.preventDefault();
      e.stopPropagation();
    }

    if (!modal) return;
    modal.classList.remove('is-open');
    clearActiveState(modal);
    resetModalScroll(modal);
    syncGlobalModalState();
  }

  window.openPlusControlModal = function(tabName, modalId) {
    const resolvedId = (typeof modalId === 'string' && modalId.trim() !== '') ? modalId.trim() : 'modalPlusControl';
    const targetModal = document.getElementById(resolvedId) || modals[0];
    if (!targetModal || !targetModal.classList.contains('modal-plus-control')) return;

    openModal(targetModal, tabName || 'control');
  };

  modals.forEach(function(modal) {
    const overlay = modal.querySelector('.modal-plus-control__overlay');
    const closeBtn = modal.querySelector('.modal-plus-control__close');
    const tabs = modal.querySelectorAll('.modal-plus-control__tab');

    if (closeBtn) {
      closeBtn.addEventListener('click', function(e) {
        closeModal(modal, e);
      });
    }

    if (overlay) {
      overlay.addEventListener('click', function(e) {
        closeModal(modal, e);
      });
    }

    tabs.forEach(function(tab) {
      tab.addEventListener('click', function() {
        switchTab(modal, this.getAttribute('data-tab'));
      });
    });
  });

  window.addEventListener('resize', function() {
    modals.forEach(function(modal) {
      if (modal.classList.contains('is-open')) {
        syncScrollbarWidth(modal);
      }
    });
  });
});
