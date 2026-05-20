document.addEventListener('DOMContentLoaded', () => {
  const blocks = document.querySelectorAll('.js-com18-opciones-plus');
  if (!blocks.length) return;

  blocks.forEach((block) => {
    const items = Array.from(block.querySelectorAll('.js-com18-opciones-item'));
    const triggers = Array.from(block.querySelectorAll('.js-com18-opciones-trigger'));

    if (!items.length || !triggers.length) return;

    const section = block.closest('.COM18_opciones_plus');
    // Las cards COM19 están en la sección siguiente del DOM
    const com19Cards = section
      ? Array.from(section.nextElementSibling ? section.nextElementSibling.querySelectorAll('.js-com18-com19-card') : [])
      : [];

    const initialActiveIndex = Number(block.getAttribute('data-active-index'));

    function clearActive() {
      block.classList.remove('has-active');
      items.forEach((item) => {
        item.classList.remove('is-active');
        const trigger = item.querySelector('.js-com18-opciones-trigger');
        if (trigger) {
          trigger.setAttribute('aria-expanded', 'false');
        }
      });
      com19Cards.forEach((card) => card.classList.remove('is-active'));
    }

    function setActive(index) {
      block.classList.add('has-active');
      items.forEach((item, itemIndex) => {
        const isActive = itemIndex === index;
        item.classList.toggle('is-active', isActive);

        const trigger = item.querySelector('.js-com18-opciones-trigger');
        if (trigger) {
          trigger.setAttribute('aria-expanded', isActive ? 'true' : 'false');
        }
      });
      com19Cards.forEach((card) => {
        const cardIndex = Number(card.getAttribute('data-index'));
        const isActive = cardIndex === index;
        card.classList.toggle('is-active', isActive);

        if (isActive) {
          const grid = card.parentElement;
          if (grid && grid.scrollWidth > grid.clientWidth) {
            const cardLeft = card.offsetLeft - grid.offsetLeft;
            grid.scrollTo({ left: cardLeft, behavior: 'smooth' });
          }
        }
      });
    }

    if (!Number.isNaN(initialActiveIndex) && initialActiveIndex >= 0 && initialActiveIndex < items.length) {
      setActive(initialActiveIndex);
    } else {
      clearActive();
    }

    triggers.forEach((trigger, index) => {
      trigger.addEventListener('click', () => {
        setActive(index);
      });
    });

    document.addEventListener('click', (event) => {
      if (block.contains(event.target)) return;
      clearActive();
    });
  });
});
