document.addEventListener('DOMContentLoaded', function () {
  document.querySelectorAll('[data-faq]').forEach(function (list) {
    list.querySelectorAll('.com-faq__item').forEach(function (item) {
      const button = item.querySelector('.com-faq__question');
      const panel = item.querySelector('.com-faq__answer');
      if (!button || !panel) return;

      if (item.classList.contains('is-open')) {
        panel.style.maxHeight = panel.scrollHeight + 'px';
      }

      button.addEventListener('click', function () {
        const isOpen = item.classList.contains('is-open');
        list.querySelectorAll('.com-faq__item.is-open').forEach(function (openItem) {
          if (openItem === item) return;
          const openPanel = openItem.querySelector('.com-faq__answer');
          const openButton = openItem.querySelector('.com-faq__question');
          openItem.classList.remove('is-open');
          if (openPanel) openPanel.style.maxHeight = '0px';
          if (openButton) openButton.setAttribute('aria-expanded', 'false');
        });

        if (isOpen) {
          item.classList.remove('is-open');
          panel.style.maxHeight = '0px';
          button.setAttribute('aria-expanded', 'false');
        } else {
          item.classList.add('is-open');
          panel.style.maxHeight = panel.scrollHeight + 'px';
          button.setAttribute('aria-expanded', 'true');
        }
      });
    });
  });
});
