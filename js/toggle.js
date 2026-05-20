document.addEventListener("DOMContentLoaded", () => {
  const wrapper = document.querySelector(".toggle-container"); // ajusta si el wrapper tiene otro nombre
  if (!wrapper) {
    console.error("No se encontró el wrapper");
    return;
  }

  const buttons = wrapper.querySelectorAll(".btns .btn[data-target]");
  const panels  = wrapper.querySelectorAll(
    ".puertas-container, .persianas-container, .cancelas-container"
  );

  console.log("Botones encontrados:", buttons.length);
  console.log("Paneles encontrados:", panels.length);

  const showPanel = (name) => {
    console.log("Mostrando panel:", name);

    // Activar botón
    buttons.forEach(btn =>
      btn.classList.toggle("is-active", btn.dataset.target === name)
    );

    // Mostrar panel correspondiente
    panels.forEach(panel => {
      panel.classList.toggle(
        "is-visible",
        panel.dataset.panel === name
      );
    });
  };

  // Panel visible por defecto
  showPanel("puertas");

  // Click en botones
  buttons.forEach(btn => {
    btn.addEventListener("click", () => {
      showPanel(btn.dataset.target);
    });
  });
});
