document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll("[data-com24-glosario]").forEach(function (list) {
    list.querySelectorAll(".COM24-Glosario__item").forEach(function (item) {
      const button = item.querySelector(".COM24-Glosario__question");
      const panel = item.querySelector(".COM24-Glosario__answer");
      if (!button || !panel) return;

      if (item.classList.contains("is-open")) {
        panel.style.maxHeight = panel.scrollHeight + "px";
      }

      button.addEventListener("click", function () {
        const isOpen = item.classList.contains("is-open");

        list.querySelectorAll(".COM24-Glosario__item.is-open").forEach(function (openItem) {
          if (openItem === item) return;
          const openPanel = openItem.querySelector(".COM24-Glosario__answer");
          const openButton = openItem.querySelector(".COM24-Glosario__question");
          openItem.classList.remove("is-open");
          if (openPanel) openPanel.style.maxHeight = "0px";
          if (openButton) openButton.setAttribute("aria-expanded", "false");
        });

        if (isOpen) {
          item.classList.remove("is-open");
          panel.style.maxHeight = "0px";
          button.setAttribute("aria-expanded", "false");
        } else {
          item.classList.add("is-open");
          panel.style.maxHeight = panel.scrollHeight + "px";
          button.setAttribute("aria-expanded", "true");
        }
      });
    });
  });
});
