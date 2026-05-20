document.addEventListener("DOMContentLoaded", () => {
  const selectors = [".contenedor-texto-button", ".contenedor-texto-buton"];
  const selectorQuery = selectors.join(",");
  const observeConfig = {
    subtree: true,
    childList: true,
    attributes: true,
    attributeFilter: ["class", "style", "hidden", "open", "aria-hidden"],
  };

  let observer = null;
  let rafId = null;

  function roundTextContainerWidths() {
    const elements = document.querySelectorAll(selectorQuery);
    if (!elements.length) return;

    if (observer) observer.disconnect();

    elements.forEach((el) => {
      // Reset before measuring to avoid cumulative rounding drift on resize.
      el.style.width = "auto";
      // Skip hidden nodes (e.g. display:none in filtered galleries).
      if (el.getClientRects().length === 0) {
        el.style.width = "";
        return;
      }

      const roundedWidth = Math.ceil(el.getBoundingClientRect().width);
      if (roundedWidth > 0) {
        el.style.width = `${roundedWidth}px`;
      } else {
        el.style.width = "";
      }
    });

    if (observer) observer.observe(document.body, observeConfig);
  }

  function scheduleRoundTextContainerWidths() {
    if (rafId) window.cancelAnimationFrame(rafId);
    rafId = window.requestAnimationFrame(roundTextContainerWidths);
  }

  function initObserver() {
    if (!document.body) return;

    observer = new MutationObserver((mutations) => {
      let shouldRecalc = false;

      for (const mutation of mutations) {
        if (mutation.type === "childList") {
          if (mutation.addedNodes.length || mutation.removedNodes.length) {
            shouldRecalc = true;
            break;
          }
          continue;
        }

        if (mutation.type === "attributes") {
          shouldRecalc = true;
          break;
        }
      }

      if (shouldRecalc) scheduleRoundTextContainerWidths();
    });

    observer.observe(document.body, observeConfig);
  }

  window.winduuRoundTextContainerWidths = roundTextContainerWidths;

  initObserver();
  scheduleRoundTextContainerWidths();

  window.addEventListener("load", scheduleRoundTextContainerWidths);
  window.addEventListener("resize", scheduleRoundTextContainerWidths);
  document.addEventListener("transitionend", scheduleRoundTextContainerWidths, true);
  document.addEventListener("animationend", scheduleRoundTextContainerWidths, true);

  const cmplzClose = document.querySelector('.cmplz-close');
  if (cmplzClose) {
    cmplzClose.innerHTML = `<svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M14.0833 0.75L0.75 14.0833" stroke="#312F2D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/><path d="M0.75 0.75L14.0833 14.0833" stroke="#312F2D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/></svg>`;
  }
});
