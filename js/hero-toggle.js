document.addEventListener('DOMContentLoaded', function () {

    // Aplica el estado visual de los iconos directamente via JS
    // (evita dependencia del CSS compilado en producción)
    function setIcons(btn, isMediaMode) {
        const iconMedia = btn.querySelector('.hero-toggle-btn__icon-media');
        const iconText  = btn.querySelector('.hero-toggle-btn__icon-text');
        if (iconMedia) iconMedia.style.display = isMediaMode ? 'none' : 'inline-flex';
        if (iconText)  iconText.style.display  = isMediaMode ? 'inline-flex' : 'none';
    }

    // Cerramientos
    const toggleBtnCerramientos   = document.getElementById('hero-glass-toggle');
    const heroGlassCerramientos   = document.querySelector('.hero-glass');
    const heroCerramientosSection = document.querySelector('.hero-cerramientos');

    if (toggleBtnCerramientos && heroGlassCerramientos) {
        setIcons(toggleBtnCerramientos, false); // estado inicial
        toggleBtnCerramientos.addEventListener('click', function () {
            heroGlassCerramientos.classList.toggle('glass-hidden');
            heroCerramientosSection.classList.toggle('is-media-mode');
            const isMediaMode = heroCerramientosSection.classList.contains('is-media-mode');
            toggleBtnCerramientos.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
            toggleBtnCerramientos.setAttribute('aria-label', isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen');
            setIcons(toggleBtnCerramientos, isMediaMode);
        });
    }

    // Domotica
    const toggleBtnDomotica = document.getElementById('hero-domotica-toggle');
    const heroDomotica      = document.querySelector('.hero-domotica');

    if (toggleBtnDomotica && heroDomotica) {
        setIcons(toggleBtnDomotica, false); // estado inicial
        toggleBtnDomotica.addEventListener('click', function () {
            heroDomotica.classList.toggle('glass-hidden');
            heroDomotica.classList.toggle('is-media-mode');
            const isMediaMode = heroDomotica.classList.contains('is-media-mode');
            toggleBtnDomotica.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
            toggleBtnDomotica.setAttribute('aria-label', isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen');
            setIcons(toggleBtnDomotica, isMediaMode);
        });
    }
});
