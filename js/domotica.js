document.addEventListener('DOMContentLoaded', function () {
    const pills  = Array.from(document.querySelectorAll('.domotica-nav .solar-pill'));
    const anchors = Array.from(document.querySelectorAll('[data-nav-anchor]'));
    const sectionIds = ['section-puertas', 'section-persianas', 'section-cancelas'];

    // Línea de disparo: justo debajo del sticky nav (top:50px + height:72px + margen)
    const TRIGGER_Y = 130;

    // ── Activa la pill correspondiente ─────────────────────────────────────────
    let currentActive = null;
    function setActivePill(targetId) {
        if (targetId === currentActive) return;
        currentActive = targetId;
        pills.forEach(function (a) {
            a.classList.toggle('is-active', a.dataset.target === targetId);
        });
    }

    // ── Scrollspy: el activo es el último h2 que cruzó la línea TRIGGER_Y ─────
    // Al bajar: el h2 sube hasta cruzar TRIGGER_Y → activa su sección.
    // Al subir: el h2 baja por debajo de TRIGGER_Y → reactiva la sección anterior.
    function updateActivePill() {
        let activeId = sectionIds[0];
        anchors.forEach(function (anchor) {
            if (anchor.getBoundingClientRect().top <= TRIGGER_Y) {
                activeId = anchor.dataset.navAnchor;
            }
        });
        setActivePill(activeId);
    }

    window.addEventListener('scroll', updateActivePill, { passive: true });
    updateActivePill(); // estado inicial

    // ── Click: scroll suave hasta la sección ──────────────────────────────────
    pills.forEach(function (a) {
        a.addEventListener('click', function (e) {
            e.preventDefault();
            const targetSection = document.getElementById(a.getAttribute('data-target'));
            if (!targetSection) return;
            const top = targetSection.getBoundingClientRect().top + window.scrollY - TRIGGER_Y;
            window.scrollTo({ top: top, behavior: 'smooth' });
        });
    });
});
