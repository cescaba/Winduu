/**
 * Header Megamenu
 * Maneja la expansión del menú y el overlay
 */

function initHeaderMenu() {
  const header = document.querySelector('.js-header');
  const headerInner = document.querySelector('.js-header-inner');
  const desktopLogoImage = headerInner?.querySelector('.js-header-logo img');
  const menuTriggers = document.querySelectorAll('.js-menu-trigger');
  const dropdownContents = document.querySelectorAll('.js-dropdown-content');
  const collapseOnHoverElements = document.querySelectorAll('.js-no-expand, .js-header-logo');

  if (!header || !headerInner) return;

  let isExpanded = false;
  let currentMenu = null;

  // Función para prevenir scroll
  function preventScroll(e) {
    e.preventDefault();
  }

  // Función para prevenir scroll con teclado
  function preventKeyScroll(e) {
    const keys = [32, 33, 34, 35, 36, 37, 38, 39, 40]; // space, pageup, pagedown, end, home, arrows
    if (keys.includes(e.keyCode)) {
      e.preventDefault();
    }
  }

  // Función para bloquear scroll
  function disableScroll() {
    window.addEventListener('wheel', preventScroll, { passive: false });
    window.addEventListener('touchmove', preventScroll, { passive: false });
    window.addEventListener('keydown', preventKeyScroll, { passive: false });
  }

  // Función para desbloquear scroll
  function enableScroll() {
    window.removeEventListener('wheel', preventScroll);
    window.removeEventListener('touchmove', preventScroll);
    window.removeEventListener('keydown', preventKeyScroll);
  }

  // Menús con altura pequeña
  const smallMenus = ['complementos', 'nosotros'];

  initMegaMenuPreview({
    menuSelector: '.megamenu',
    triggerSelector: '.js-practicables-preview',
    contentSelector: '.megamenu__producto-content',
    detailTitleSelector: '.megamenu__detalle-titulo',
    productTitleSelector: '.megamenu__producto-titulo',
    productDescriptionSelector: '.megamenu__producto-descripcion',
  });

  initMegaMenuPreview({
    menuSelector: '.megamenu-correderas',
    triggerSelector: '.js-correderas-preview',
    contentSelector: '.megamenu-correderas__producto-content',
    detailTitleSelector: '.megamenu-correderas__detalle-titulo',
    productTitleSelector: '.megamenu-correderas__producto-titulo',
    productDescriptionSelector: '.megamenu-correderas__producto-descripcion',
  });

  initMegaMenuPreview({
    menuSelector: '.megamenu-puertas',
    triggerSelector: '.js-puertas-preview',
    contentSelector: '.megamenu-puertas__producto-content',
    detailTitleSelector: '.megamenu-puertas__detalle-titulo',
    productDescriptionSelector: '.megamenu-puertas__producto-descripcion',
  });

  function syncDesktopLogo(isMenuOpen) {
    if (!desktopLogoImage) return;

    const defaultSrc = desktopLogoImage.dataset.defaultSrc || desktopLogoImage.getAttribute('src');
    const openSrc = desktopLogoImage.dataset.openSrc;

    if (!openSrc) return;

    desktopLogoImage.setAttribute('src', isMenuOpen ? openSrc : defaultSrc);
  }

  // Función para expandir el menú
  function expandMenu(menuName) {
    isExpanded = true;
    currentMenu = menuName;
    header.classList.add('is-expanded');
    syncDesktopLogo(true);

    // Agregar clase para altura pequeña si corresponde
    if (smallMenus.includes(menuName)) {
      header.classList.add('is-expanded--small');
    } else {
      header.classList.remove('is-expanded--small');
    }

    disableScroll();

    // Quitar clase activa de todos los triggers y agregar al activo
    menuTriggers.forEach(trigger => {
      if (trigger.dataset.menu === menuName) {
        trigger.classList.add('is-active');
      } else {
        trigger.classList.remove('is-active');
      }
    });

    // Ocultar todos los contenidos y mostrar el activo
    dropdownContents.forEach(content => {
      if (content.dataset.menu === menuName) {
        content.classList.add('is-active');
      } else {
        content.classList.remove('is-active');
      }
    });
  }

  // Función para colapsar el menú
  function collapseMenu() {
    isExpanded = false;
    currentMenu = null;
    header.classList.remove('is-expanded');
    header.classList.remove('is-expanded--small');
    syncDesktopLogo(false);
    enableScroll();

    menuTriggers.forEach(trigger => {
      trigger.classList.remove('is-active');
    });

    dropdownContents.forEach(content => {
      content.classList.remove('is-active');
    });
  }

  // Event listeners para los triggers del menú
  menuTriggers.forEach(trigger => {
    trigger.addEventListener('mouseenter', () => {
      const menuName = trigger.dataset.menu;
      expandMenu(menuName);
    });
  });

  // Elementos que cierran el menú al pasar por encima mientras está abierto.
  collapseOnHoverElements.forEach(element => {
    element.addEventListener('mouseenter', () => {
      if (isExpanded) {
        collapseMenu();
      }
    });
  });

  // Cerrar menú cuando el mouse sale del header inner
  headerInner.addEventListener('mouseleave', () => {
    collapseMenu();
  });

  // Prevenir que el mouseleave se dispare cuando se mueve dentro del dropdown
  headerInner.addEventListener('mouseenter', () => {
    // Mantener el estado actual
  });

  function initMegaMenuPreview({
    menuSelector,
    triggerSelector,
    contentSelector,
    detailTitleSelector,
    productTitleSelector = null,
    productDescriptionSelector,
  }) {
    const menu = document.querySelector(menuSelector);
    const previewTriggers = document.querySelectorAll(triggerSelector);

    if (!menu || !previewTriggers.length) return;

    const previewContent = menu.querySelector(contentSelector);
    const detailTitle = menu.querySelector(detailTitleSelector);
    const productTitle = productTitleSelector ? menu.querySelector(productTitleSelector) : null;
    const productDescription = menu.querySelector(productDescriptionSelector);
    const panelImage = menu.querySelector('[class$="__imagen"] img');

    if (!previewContent || !detailTitle || !productDescription) return;

    const defaultState = {
      detailTitle: previewContent.dataset.defaultDetailTitle || detailTitle.textContent.trim(),
      productTitle: productTitle
        ? (previewContent.dataset.defaultProductTitle || productTitle.textContent.trim())
        : '',
      productDescription: previewContent.dataset.defaultProductDescription || productDescription.textContent.trim(),
      panelImageSrc: panelImage ? panelImage.getAttribute('src') : '',
    };

    function updatePreview(trigger) {
      detailTitle.textContent = trigger.dataset.detailTitle || defaultState.detailTitle;

      if (productTitle) {
        productTitle.textContent = trigger.dataset.productTitle || defaultState.productTitle;
      }

      productDescription.textContent = trigger.dataset.productDescription || defaultState.productDescription;

      if (panelImage && trigger.dataset.image) {
        panelImage.src = trigger.dataset.image;
      }
    }

    function resetPreview() {
      detailTitle.textContent = defaultState.detailTitle;

      if (productTitle) {
        productTitle.textContent = defaultState.productTitle;
      }

      productDescription.textContent = defaultState.productDescription;

      if (panelImage) {
        panelImage.src = defaultState.panelImageSrc;
      }
    }

    previewTriggers.forEach((trigger) => {
      trigger.addEventListener('mouseenter', () => {
        updatePreview(trigger);
      });

      trigger.addEventListener('focus', () => {
        updatePreview(trigger);
      });
    });

    menu.addEventListener('mouseleave', resetPreview);
    menu.addEventListener('focusout', (event) => {
      if (!menu.contains(event.relatedTarget)) {
        resetPreview();
      }
    });
  }
}

function initMobileSlideMenu() {
  const toggleButton = document.querySelector('.btn-movil-menu');
  const exitButton = document.querySelector('.btn-movil-menu-exit');
  const exitButton2 = document.querySelector('.btn-movil-menu-exit2');
  const mobileMenu = document.querySelector('.site-header__containermovilmenu');
  const menuTriggers = document.querySelectorAll('.js-menu-movil-trigger');
  const mobilesubMenu = document.querySelector('.site-header__containermovilsubmenu');
  const titlesubMenu = document.querySelector('.submenu-movil-titulo');
  const backButton = document.querySelector('.btn-movil-menu-back');
  const submenuTitleLinks = {
    practicables: '/categoria-ventanas-practicables',
    correderas: '/categoria-ventanas-correderas',
    puertas: '/categoria-puertas',
  };

  if (!toggleButton || !mobileMenu) return;

  toggleButton.addEventListener('click', () => {
    mobileMenu.classList.toggle('is-active');
  });
  exitButton.addEventListener('click', () => {
    mobileMenu.classList.remove('is-active');
  });
  exitButton2.addEventListener('click', () => {
    mobileMenu.classList.remove('is-active');
    mobilesubMenu.classList.remove('is-active');
  });

  backButton.addEventListener('click', () => {
    //mobileMenu.classList.remove('is-active');
    mobilesubMenu.classList.remove('is-active');
  });

  menuTriggers.forEach(trigger => {
    trigger.addEventListener('click', () => {
      mobilesubMenu.classList.toggle('is-active');
      const titulo = trigger.dataset.menu;


      const submenuTriggers = document.querySelectorAll('.submenu-div');
      submenuTriggers.forEach(triggerx => {
        if (triggerx.dataset.menu === titulo) {
          triggerx.classList.add('is-active-submenu');

        } else {
          triggerx.classList.remove('is-active-submenu');
        }
      });
      if (titulo === 'complementos') {
 const icon = titlesubMenu.dataset.icon;
titlesubMenu.innerHTML = `<a><img src="${icon}" alt="Menú"></a>`;
      } else {
        const titleHref = submenuTitleLinks[titulo] || '';
        if(titulo === 'nosotros'){
          titlesubMenu.innerHTML = titleHref
            ? `<a class="submenu-movil-title-free" href="${titleHref}">${titulo}</a>`
            : `<a class="submenu-movil-title-free">${titulo}</a>`;
        }else{
          titlesubMenu.innerHTML = titleHref
            ? `<a class="submenu-movil-title" href="${titleHref}">${titulo}</a>`
            : `<a class="submenu-movil-title">${titulo}</a>`;
        }
        
      }

    });

  });



}

function initMobileSubmenuShadow() {
  const submenuContainer = document.querySelector('.site-header__containermovilsubmenu');
  const submenuHeader = document.querySelector('.movil-submenu-header');

  if (!submenuContainer || !submenuHeader) return;

  let ticking = false;

  function updateShadow() {
    const isScrolled = submenuContainer.scrollTop > 0;
    submenuHeader.classList.toggle('is-scrolled', isScrolled);
    ticking = false;
  }

  submenuContainer.addEventListener('scroll', () => {
    if (!ticking) {
      window.requestAnimationFrame(updateShadow);
      ticking = true;
    }
  }, { passive: true });

  updateShadow();
}

document.addEventListener('DOMContentLoaded', () => {
  initHeaderMenu();
  initMobileSlideMenu();
  initMobileSubmenuShadow();
});
