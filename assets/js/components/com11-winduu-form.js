document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.com-winduu-form__form').forEach((form) => {
    const status = form.querySelector('.winduu-form-status');
    const submitBtn = form.querySelector('button[type="submit"]');

    if (!status || !submitBtn) return;

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      status.textContent = '';
      status.classList.remove('is-error', 'is-success');
      submitBtn.disabled = true;

      try {
        // 1) Verifica que existe el objeto localizado
        console.log('winduuFormData:', window.winduuFormData);

        const ajaxUrl = window.winduuFormData?.ajax_url;
        if (!ajaxUrl) {
          status.textContent = 'Falta ajax_url (winduuFormData.ajax_url no existe).';
          status.classList.add('is-error');
          console.error('Falta winduuFormData.ajax_url. Revisa wp_localize_script.');
          return;
        }

        const fd = new FormData(form);

        // 2) Acción necesaria para admin-ajax.php
        if (!fd.get('action')) fd.append('action', 'winduu_form_submit_ajax');

        // 3) Asegura nonce (si por lo que sea no viene)
        if (!fd.get('winduu_form_nonce')) {
          const nonceEl = form.querySelector('input[name="winduu_form_nonce"]');
          if (nonceEl?.value) fd.append('winduu_form_nonce', nonceEl.value);
        }

        // Debug rápido (opcional)
        console.log('AJAX URL:', ajaxUrl);
        console.log('action:', fd.get('action'));
        console.log('nonce exists:', !!fd.get('winduu_form_nonce'));

        const res = await fetch(ajaxUrl, {
          method: 'POST',
          body: fd,
          credentials: 'same-origin',
        });

        const text = await res.text();
        console.log('AJAX raw response:', text);

        let data = null;
        try {
          data = JSON.parse(text);
        } catch (jsonErr) {
          console.error('No es JSON válido:', jsonErr);
        }

        if (!data) {
          status.textContent = 'El servidor no devolvió JSON. Mira consola.';
          status.classList.add('is-error');
          return;
        }

        if (!res.ok || !data.success) {
          const msg = data?.data?.message || 'Error enviando el formulario.';
          status.textContent = msg;
          status.classList.add('is-error');
          return;
        }

        status.textContent = data?.data?.message || 'Mensaje enviado ✅';
        status.classList.add('is-success');
        resetWinduuForm(form);
      } catch (err) {
        console.error('FETCH ERROR:', err);
        status.textContent = 'Error de red. Intenta de nuevo.';
        status.classList.add('is-error');
      } finally {
        submitBtn.disabled = false;
      }
    });
  });
});

document.addEventListener('DOMContentLoaded', function () {
  initWinduuSelects();
  initWinduuFileInputs();
});

document.addEventListener('click', function (event) {
  const clearButton = event.target.closest('.winduu-field__clear');
  if (!clearButton) return;

  const field = clearButton.closest('.winduu-field');
  if (!field) return;

  const input = field.querySelector('input, textarea');
  if (!input) return;

  input.value = '';
  input.dispatchEvent(new Event('input', { bubbles: true }));
  input.focus();
});

function initWinduuSelects() {
  const wrappers = document.querySelectorAll('.winduu-select');
  if (!wrappers.length) return;

  wrappers.forEach(function (wrapper) {
    if (wrapper.dataset.enhanced === 'true') return;
    const select = wrapper.querySelector('select');
    if (!select) return;

    wrapper.dataset.enhanced = 'true';

    const placeholderOption = select.querySelector('option[value=""]') || select.options[0];
    const placeholderText = placeholderOption ? placeholderOption.textContent.trim() : '';
    wrapper.dataset.placeholderText = placeholderText;

    const trigger = document.createElement('button');
    trigger.type = 'button';
    trigger.className = 'winduu-select__trigger';
    trigger.setAttribute('aria-haspopup', 'listbox');
    trigger.setAttribute('aria-expanded', 'false');

    const panel = document.createElement('div');
    panel.className = 'winduu-select__panel';

    const header = document.createElement('div');
    header.className = 'winduu-select__header';

    const title = document.createElement('span');
    title.className = 'winduu-select__title';
    title.textContent = placeholderText;

    const close = document.createElement('button');
    close.type = 'button';
    close.className = 'winduu-select__close';
    close.setAttribute('aria-label', 'Cerrar');

    const list = document.createElement('div');
    list.className = 'winduu-select__list';

    Array.from(select.options).forEach(function (opt, index) {
      if (opt.value === '' && index === 0) return;
      if (opt.disabled && opt.value === '') return;

      const item = document.createElement('button');
      item.type = 'button';
      item.className = 'winduu-select__option';
      item.dataset.value = opt.value;
      item.textContent = opt.textContent;
      list.appendChild(item);
    });

    header.appendChild(title);
    header.appendChild(close);
    panel.appendChild(header);
    panel.appendChild(list);
    wrapper.appendChild(trigger);
    wrapper.appendChild(panel);

    function updateState() {
      updateWinduuSelect(wrapper);
    }

    function openPanel() {
      closeAllWinduuSelects();
      wrapper.classList.add('is-open');
      trigger.setAttribute('aria-expanded', 'true');
    }

    function closePanel() {
      wrapper.classList.remove('is-open');
      trigger.setAttribute('aria-expanded', 'false');
    }

    trigger.addEventListener('click', function (e) {
      e.preventDefault();
      if (wrapper.classList.contains('is-open')) {
        closePanel();
      } else {
        openPanel();
      }
    });

    close.addEventListener('click', function (e) {
      e.preventDefault();
      closePanel();
    });

    list.addEventListener('click', function (e) {
      const option = e.target.closest('.winduu-select__option');
      if (!option) return;
      select.value = option.dataset.value;
      select.dispatchEvent(new Event('change', { bubbles: true }));
      updateState();
      closePanel();
    });

    select.addEventListener('change', updateState);
    updateState();
  });

  document.addEventListener('click', function (e) {
    if (!e.target.closest('.winduu-select')) {
      closeAllWinduuSelects();
    }
  });

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') {
      closeAllWinduuSelects();
    }
  });
}

function closeAllWinduuSelects() {
  document.querySelectorAll('.winduu-select.is-open').forEach(function (wrapper) {
    wrapper.classList.remove('is-open');
    const trigger = wrapper.querySelector('.winduu-select__trigger');
    if (trigger) trigger.setAttribute('aria-expanded', 'false');
  });
}

function updateWinduuSelect(wrapper) {
  const select = wrapper.querySelector('select');
  const trigger = wrapper.querySelector('.winduu-select__trigger');
  if (!select || !trigger) return;

  const placeholderText = wrapper.dataset.placeholderText || '';
  const selected = select.options[select.selectedIndex];
  const hasValue = selected && selected.value !== '';
  trigger.textContent = hasValue ? selected.textContent : placeholderText;
  wrapper.classList.toggle('winduu-select--empty', !hasValue);

  const options = wrapper.querySelectorAll('.winduu-select__option');
  options.forEach(function (btn) {
    btn.classList.toggle('is-selected', btn.dataset.value === select.value);
  });
}

function initWinduuFileInputs() {
  const inputs = document.querySelectorAll('.winduu-file__input');
  if (!inputs.length) return;

  inputs.forEach(function (input) {
    const wrapper = input.closest('.winduu-file');
    if (!wrapper) return;
    const text = wrapper.querySelector('.winduu-file__text');
    const clear = wrapper.querySelector('.winduu-file__clear');
    if (!text) return;

    const emptyText = text.textContent.trim();
    text.dataset.emptyText = emptyText;

    input.addEventListener('change', function () {
      const fileName = input.files && input.files.length ? input.files[0].name : '';
      text.textContent = fileName || emptyText;
      if (clear) {
        clear.classList.toggle('is-visible', !!fileName);
      }
    });

    if (clear) {
      clear.classList.remove('is-visible');
      clear.addEventListener('click', function () {
        input.value = '';
        text.textContent = emptyText;
        clear.classList.remove('is-visible');
      });
    }
  });
}

function resetWinduuForm(form) {
  form.reset();

  form.querySelectorAll('.winduu-select').forEach(function (wrapper) {
    const select = wrapper.querySelector('select');
    if (select) select.selectedIndex = 0;
    updateWinduuSelect(wrapper);
    wrapper.classList.remove('is-open');
  });

  form.querySelectorAll('.winduu-file').forEach(function (wrapper) {
    const input = wrapper.querySelector('.winduu-file__input');
    const text = wrapper.querySelector('.winduu-file__text');
    const clear = wrapper.querySelector('.winduu-file__clear');
    if (input) input.value = '';
    if (text) text.textContent = text.dataset.emptyText || text.textContent;
    if (clear) clear.classList.remove('is-visible');
  });
}
