document.addEventListener("DOMContentLoaded", function () {
  const modals = document.querySelectorAll(".com14-modal-solicitar-catalogo");
  if (!modals.length) return;
  const openModalSelector = '.modal-plus-control.is-open, .com14-modal-solicitar-catalogo.is-open, .modal-prestaciones.is-open, .modal-testimonial.is-open, .com08-store-locator__compare-modal.is-open';

  function syncGlobalModalState() {
    const hasOpenModal = !!document.querySelector(openModalSelector);
    document.body.classList.toggle("has-site-modal-open", hasOpenModal);
    document.body.style.overflow = hasOpenModal ? "hidden" : "";
  }

  function openModal(modal) {
    if (!modal) return;
    modal.classList.add("is-open");
    modal.classList.remove("is-success");
    modal.setAttribute("aria-hidden", "false");
    document.body.classList.add("com14-modal-open");
    syncGlobalModalState();
  }

  function closeModal(modal) {
    if (!modal) return;
    modal.classList.remove("is-open");
    modal.classList.remove("is-success");
    modal.setAttribute("aria-hidden", "true");
    if (!document.querySelector(".com14-modal-solicitar-catalogo.is-open")) {
      document.body.classList.remove("com14-modal-open");
    }
    syncGlobalModalState();
  }

  function initEmailButtonState(modal) {
    if (!modal) return;
    const form = modal.querySelector(".winduu-tipo-form-ajax");
    if (!form) return;
    const email = form.querySelector('input[type="email"]');
    const submitBtn = form.querySelector(".winduu-btn");
    if (!email || !submitBtn) return;

    function updateState() {
      const hasValue = email.value.trim().length > 0;
      submitBtn.classList.toggle("is-disabled", !hasValue);
    }

    updateState();
    email.addEventListener("input", updateState);
  }

  function setPdfTarget(modal, pdfTarget) {
    if (!modal) return;
    const form = modal.querySelector(".winduu-tipo-form-ajax");
    if (!form) return;
    const pdfInput = form.querySelector('input[name="pdf"]');
    if (!pdfInput) return;

    const nextValue = typeof pdfTarget === "string" ? pdfTarget.trim() : "";
    pdfInput.value = nextValue;
    pdfInput.dataset.fixed = nextValue;
  }

  document.querySelectorAll("[data-com14-open]").forEach(function (btn) {
    btn.addEventListener("click", function (e) {
      e.preventDefault();
      const targetId = btn.getAttribute("data-com14-target");
      const pdfTarget = btn.getAttribute("data-com14-file-target") || "";
      const modal = targetId ? document.getElementById(targetId) : modals[0];
      setPdfTarget(modal, pdfTarget);
      openModal(modal);
      initEmailButtonState(modal);
    });
  });

  document.querySelectorAll("[data-com14-close]").forEach(function (el) {
    el.addEventListener("click", function (e) {
      e.preventDefault();
      const modal = el.closest(".com14-modal-solicitar-catalogo");
      closeModal(modal);
    });
  });

  modals.forEach((modal) => initEmailButtonState(modal));

  window.addEventListener("keydown", function (e) {
    if (e.key === "Escape") {
      modals.forEach((modal) => closeModal(modal));
    }
  });
});

document.addEventListener('DOMContentLoaded', () => {
  const forms = document.querySelectorAll('.winduu-tipo-form-ajax');
  if (!forms.length) return;

  forms.forEach((form) => {
    const ajaxUrl = form.dataset.ajaxUrl;
    const status  = form.querySelector('.winduu-status');
    const btn     = form.querySelector('button[type="submit"]');
    const txt     = form.querySelector('.winduu-btn-text');
    const loading = form.querySelector('.winduu-btn-loading');
    const modal   = form.closest('.com14-modal-solicitar-catalogo');

    const setStatus = (msg, type) => {
      if (!status) return;
      status.textContent = msg || '';
      status.classList.remove('is-success', 'is-error');
      if (type) status.classList.add(type);
    };

    form.addEventListener('submit', async (e) => {
      e.preventDefault();

      setStatus('', null);

      // UI: loading
      if (btn) btn.disabled = true;
      if (txt) txt.style.display = 'none';
      if (loading) loading.style.display = 'inline';

      try {
        const fd = new FormData(form);

        const res = await fetch(ajaxUrl, {
          method: 'POST',
          body: fd,
          credentials: 'same-origin'
        });

        const data = await res.json().catch(() => null);

        if (!res.ok || !data || !data.success) {
          const msg = data?.data?.message || 'Error al enviar. Intenta de nuevo.';
          setStatus(msg, 'is-error');
          return;
        }

        setStatus(data.data?.message || 'Enviado correctamente ✅', 'is-success');
        form.reset();

        // IMPORTANTE: reponer page_code y action (reset los borra a veces según navegador)
        const actionInput = form.querySelector('input[name="action"]');
        const pageCodeInput = form.querySelector('input[name="page_code"]');
        const pdfInput = form.querySelector('input[name="pdf"]');
        if (actionInput) actionInput.value = 'winduu_tipo_submit_ajax';
        if (pageCodeInput && pageCodeInput.dataset.fixed) pageCodeInput.value = pageCodeInput.dataset.fixed;
        if (pdfInput) pdfInput.value = pdfInput.dataset.fixed || '';

        if (modal) modal.classList.add('is-success');

      } catch (err) {
        setStatus('Error de red. Intenta de nuevo.', 'is-error');
      } finally {
        if (btn) btn.disabled = false;
        if (txt) txt.style.display = 'inline';
        if (loading) loading.style.display = 'none';
      }
    });
  });
});
