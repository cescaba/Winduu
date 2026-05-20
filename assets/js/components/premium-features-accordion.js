/**
 * Premium Features Accordion
 * - Independent behavior per item.
 * - Keeps ARIA attributes in sync with native <details> state.
 */

function initPremiumFeaturesAccordion(root) {
  const accordionItems = Array.from(root.querySelectorAll(".js-premium-accordion-item"));
  if (!accordionItems.length) return;

  function syncItemState(item) {
    const trigger = item.querySelector(".premium-features__accordion-trigger");
    const panel = item.querySelector(".premium-features__accordion-panel");
    const isOpen = item.open;

    if (trigger) {
      trigger.setAttribute("aria-expanded", isOpen ? "true" : "false");
    }

    if (panel) {
      panel.setAttribute("aria-hidden", isOpen ? "false" : "true");
    }
  }

  accordionItems.forEach((item) => {
    syncItemState(item);

    // Native <details> toggle keeps each accordion independent.
    item.addEventListener("toggle", () => {
      syncItemState(item);
    });
  });
}

document.addEventListener("DOMContentLoaded", () => {
  const components = document.querySelectorAll(".js-premium-features");
  if (!components.length) return;

  components.forEach((component) => {
    initPremiumFeaturesAccordion(component);
  });
});
