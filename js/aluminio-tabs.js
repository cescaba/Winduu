function initSostHeroToggle() {
  const hero = document.querySelector('.sost-hero');
  if (!hero) return;
  const toggleBtn = hero.querySelector('.js-sost-hero-toggle');
  if (!toggleBtn) return;
  let isMediaMode = false;
  function syncMode() {
    hero.classList.toggle('is-media-mode', isMediaMode);
    toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
    toggleBtn.setAttribute('aria-label', isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen');
  }
  toggleBtn.addEventListener('click', function(e) {
    e.preventDefault();
    isMediaMode = !isMediaMode;
    syncMode();
  });
  syncMode();
}

document.addEventListener("DOMContentLoaded", () => {
  initSostHeroToggle();
  const wrapper = document.querySelector(".page-aluminio");
  if (!wrapper) {
    console.error("No se encontró .page-aluminio");
    return;
  }

  const buttons = wrapper.querySelectorAll(".btns .btn[data-target]");
  const panels = wrapper.querySelectorAll("[data-panel]");

  // Al hacer clic en los botones, hacer scroll suave a la sección correspondiente
  buttons.forEach(btn => {
    btn.addEventListener("click", () => {
      const targetPanel = wrapper.querySelector(`[data-panel="${btn.dataset.target}"]`);
      if (targetPanel) {
        // Ajustamos la posición restando un poco para que los botones flotantes no tapen el contenido
        // Damos más margen a PVC para que quede más abajo en la pantalla al hacer scroll
        const offsetLimit = btn.dataset.target === "pvc" ? 30 : 200;
        const offsetTop = targetPanel.getBoundingClientRect().top + window.scrollY - offsetLimit;
        window.scrollTo({
          top: offsetTop,
          behavior: 'smooth'
        });
      }
    });
  });

  // Usar IntersectionObserver para cambiar la clase is-active de los botones según el scroll
  const observerOptions = {
    root: null,
    rootMargin: "-20% 0px -70% 0px", // Ajusta los márgenes para detectar qué sección está en el área principal de lectura
    threshold: 0
  };

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        const panelName = entry.target.dataset.panel;
        buttons.forEach(btn => {
          btn.classList.toggle("is-active", btn.dataset.target === panelName);
        });
      }
    });
  }, observerOptions);

  panels.forEach(panel => {
    if (panel) observer.observe(panel);
  });
});
