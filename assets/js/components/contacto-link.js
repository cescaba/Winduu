/**
 * Enlace del botón "Contacto" del menú móvil a /contacto
 */
document.addEventListener('DOMContentLoaded', function () {
    var btns = document.querySelectorAll(
        '.site-header__secondcontainer .btn--negro'
    );
    btns.forEach(function (btn) {
        if (btn.textContent.trim() === 'Contacto') {
            btn.addEventListener('click', function () {
                window.location.href = '/contacto';
            });
            btn.style.cursor = 'pointer';
        }
    });
});
