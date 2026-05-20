<?php
/**
 * Template Name: Contacto
 *
 * Estructura sin slider:
 * - Header (fixed)
 * - Contenedor de transición (js-main-content + h-slider__target-content)
 *   - Contenido de la página
 *   - Footer
 *
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <div class="js-main-content h-slider__target-content is-active">
        <div class="espacio-arriba-sin-slider-page espacio-arriba-sin-slider-page-modificado"></div>
        <main class="contacto-page" data-header-theme="dark">
                <div class="container-adaptado">
                    <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                    'title' => 'Formulario<br>de contacto',
                    'source_key' => 'contacto',
                    'display_origen' => 'Página de contacto',
                    'show_producto' => false,
                    ]); ?>
                </div>
        <div class="espacio-arriba-page"  data-header-theme="dark"></div>
        </main>

        <!-- =========================================================
             FOOTER CONTENT
        ========================================================== -->
        <?php get_template_part('template-parts/footer-content'); ?>
    </div><!-- .js-main-content -->
</div><!-- .site-content -->

<script>
// Forzar tema oscuro en el botón de contacto del header.
// El IntersectionObserver del header no funciona dentro de contenedores con CSS transform,
// así que usamos un MutationObserver para mantener is-dark-bg permanentemente.
window.addEventListener('load', function() {
    var waitBtn = setInterval(function() {
        var btn = document.querySelector('.js-contact-btn');
        if (!btn) return;
        clearInterval(waitBtn);
        btn.classList.add('is-dark-bg');
        // Vigilar: si header-logic quita la clase, re-añadirla
        new MutationObserver(function() {
            if (!btn.classList.contains('is-dark-bg')) {
                btn.classList.add('is-dark-bg');
            }
        }).observe(btn, { attributes: true, attributeFilter: ['class'] });
    }, 100);
});
</script>

<?php
/* =========================================================
   FOOTER MINIMAL (Cierra tags html/body)
========================================================= */
get_footer('minimal');
?>