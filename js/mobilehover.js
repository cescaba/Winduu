document.addEventListener("DOMContentLoaded", () => {
  const items = document.querySelectorAll(".tipologia-vidrio .grid-item");

  const isMobile = () => window.matchMedia("(max-width: 768px)").matches;

  const closeAll = (except = null) => {
    items.forEach((item) => {
      if (item !== except) item.classList.remove("is-open");
    });
  };

  const bind = () => {
    items.forEach((item) => {
      // Evita doble binding si esto se llama más de una vez
      if (item.dataset.bound === "true") return;
      item.dataset.bound = "true";

      // Para accesibilidad/tap: haz el bloque "tocable"
      item.style.cursor = "pointer";

      item.addEventListener("click", (e) => {
        // Si se hace click en un enlace/botón dentro, no togglear
        const interactive = e.target.closest("a, button, input, textarea, select, label");
        if (interactive) return;

        if (!isMobile()) return;

        const willOpen = !item.classList.contains("is-open");
        closeAll(item);
        item.classList.toggle("is-open", willOpen);
      });
    });

    // Click fuera: cerrar todo en móvil
    document.addEventListener("click", (e) => {
      if (!isMobile()) return;
      const inside = e.target.closest(".tipologia-vidrio .grid-item");
      if (!inside) closeAll();
    });
  };

  bind();

  // Si cambias de tamaño a desktop, limpiamos abiertos
  window.addEventListener("resize", () => {
    if (!isMobile()) closeAll();
  });
});

function initSolarHeroToggle() {
  const hero = document.querySelector('.glass-hero');
  if (!hero) return;

  const toggleBtn = hero.querySelector('.js-glass-hero-view-toggle');
  const content = hero.querySelector('.glass-hero__content'); // ← era .glass-hero__box
  if (!toggleBtn || !content) return;

  let isMediaMode = false;

  function syncMode() {
    hero.classList.toggle('is-media-mode', isMediaMode);
    toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
    toggleBtn.setAttribute(
      'aria-label',
      isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen'
    );
  }

  toggleBtn.addEventListener('click', (event) => {
    event.preventDefault();
    isMediaMode = !isMediaMode;
    syncMode();
  });

  syncMode();
}

function initTiendasHeroToggle() {
  const hero = document.querySelector('.hero-tiendas');
  if (!hero) return;

  const toggleBtn = hero.querySelector('.js-hero-tiendas-view-toggle');
  const content = hero.querySelector('.hero-tiendas__content');
  if (!toggleBtn || !content) return;

  let isMediaMode = false;

  function syncMode() {
    hero.classList.toggle('is-media-mode', isMediaMode);
    toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
    toggleBtn.setAttribute(
      'aria-label',
      isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen'
    );
  }

  toggleBtn.addEventListener('click', (event) => {
    event.preventDefault();
    isMediaMode = !isMediaMode;
    syncMode();
  });

  syncMode();
}

function initQuienesSomosHeroToggle() {
  const heroes = document.querySelectorAll('.quienes-somos-hero');
  if (heroes.length < 2) return;
  const hero = heroes[1]; // segundo hero (índice 1)
  const toggleBtn = hero.querySelector('.js-quienes-somos-hero-toggle');
  if (!toggleBtn) return;

  let isMediaMode = false;

  function syncMode() {
    hero.classList.toggle('is-media-mode', isMediaMode);
    toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
    toggleBtn.setAttribute(
      'aria-label',
      isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen'
    );
  }

  toggleBtn.addEventListener('click', (event) => {
    event.preventDefault();
    isMediaMode = !isMediaMode;
    syncMode();
  });

  syncMode();
}

document.addEventListener('DOMContentLoaded', function () {
  initSolarHeroToggle();
  initTiendasHeroToggle();
  initQuienesSomosHeroToggle();
});