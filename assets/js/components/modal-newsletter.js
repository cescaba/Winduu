/**
 * Modal Newsletter
 * Archivo: assets/js/components/modal-newsletter.js
 *
 * Sigue el mismo patrón que com11-winduu-form.js:
 * - Usa admin-ajax.php
 * - Lee ajax_url desde modalNewsletterData (wp_localize_script)
 * - Gestiona status con clases is-success / is-error
 */

document.addEventListener('DOMContentLoaded', () => {

    const modal = document.getElementById('modalNewsletter');
    const overlay = document.getElementById('modalNewsletterOverlay');
    const closeBtn = document.getElementById('modalNewsletterClose');
    const submitBtn = document.getElementById('modalNewsletterSubmit');
    const emailInput = document.getElementById('modalNewsletterEmail');
    const status = document.getElementById('modalNewsletterStatus');
    const tabs = document.querySelectorAll('.modal-newsletter__tab');
    const nonceInput = modal?.querySelector('input[name="modal_newsletter_nonce"]');

    if (!modal) return;

    let activeTab = 'particular';

    // ── Tabs ────────────────────────────────────────────────────
    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            tabs.forEach(t => {
                t.classList.remove('modal-newsletter__tab--active');
                t.setAttribute('aria-selected', 'false');
            });
            tab.classList.add('modal-newsletter__tab--active');
            tab.setAttribute('aria-selected', 'true');
            activeTab = tab.dataset.tab;
        });
    });

    // ── Abrir / cerrar ──────────────────────────────────────────
    function openModal() {
        modal.classList.add('is-open');
        modal.setAttribute('aria-hidden', 'false');
        setTimeout(() => emailInput?.focus(), 350);

        // Cerrar automáticamente a los 15 segundos en tablet/desktop
        if (window.innerWidth > 768) {
            setTimeout(() => {
                closeModal();
            }, 15000);
        }
    }

    function closeModal() {
        modal.classList.remove('is-open');
        modal.setAttribute('aria-hidden', 'true');
    }

    closeBtn?.addEventListener('click', () => {
        sessionStorage.setItem('nl_dismissed', '1');
        closeModal();
    });

    overlay?.addEventListener('click', () => {
        sessionStorage.setItem('nl_dismissed', '1');
        closeModal();
    });

    document.addEventListener('keydown', e => {
        if (e.key === 'Escape' && modal.classList.contains('is-open')) {
            closeModal();
        }
    });

    // Auto-open tras 4 segundos (solo si no fue descartado antes)
    if (!sessionStorage.getItem('nl_dismissed')) {
        setTimeout(openModal, 8000);
    }

    // API pública: window.ModalNewsletter.open() desde cualquier botón del sitio
    window.ModalNewsletter = { open: openModal, close: closeModal };

    // ── Submit ──────────────────────────────────────────────────
    submitBtn?.addEventListener('click', handleSubmit);
    emailInput?.addEventListener('keydown', e => {
        if (e.key === 'Enter') handleSubmit();
    });

    async function handleSubmit() {
        const email = emailInput.value.trim();

        if (!isValidEmail(email)) {
            setStatus('Introduce un correo electrónico válido.', 'error');
            return;
        }

        submitBtn.disabled = true;
        setStatus('', '');

        // Mismo patrón que COM11: FormData + admin-ajax.php
        const ajaxUrl = window.modalNewsletterData?.ajax_url;

        if (!ajaxUrl) {
            setStatus('Error de configuración (ajax_url no encontrada).', 'error');
            console.error('Falta modalNewsletterData.ajax_url. Revisa wp_localize_script en newsletter.php');
            submitBtn.disabled = false;
            return;
        }

        const fd = new FormData();
        fd.append('action', 'modal_newsletter_subscribe');
        fd.append('email', email);
        fd.append('type', activeTab);
        fd.append('nonce', nonceInput?.value || '');

        try {
            const res = await fetch(ajaxUrl, {
                method: 'POST',
                body: fd,
                credentials: 'same-origin',
            });

            const text = await res.text();
            console.log('Newsletter AJAX response:', text);

            let data = null;
            try {
                data = JSON.parse(text);
            } catch (e) {
                console.error('Respuesta no es JSON válido:', e);
            }

            if (!data) {
                setStatus('El servidor no devolvió una respuesta válida.', 'error');
                return;
            }

            if (!res.ok || !data.success) {
                setStatus(data?.data?.message || 'Ha ocurrido un error.', 'error');
                return;
            }

            setStatus(data?.data?.message || '¡Suscripción realizada con éxito!', 'success');
            emailInput.value = '';
            sessionStorage.setItem('nl_dismissed', '1');
            setTimeout(closeModal, 2500);

        } catch (err) {
            console.error('Newsletter fetch error:', err);
            setStatus('Error de red. Inténtalo de nuevo.', 'error');
        } finally {
            submitBtn.disabled = false;
        }
    }

    // ── Helpers ─────────────────────────────────────────────────
    function setStatus(msg, type) {
        status.textContent = msg;
        status.className = 'modal-newsletter__status' + (type ? ` is-${type}` : '');
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

});