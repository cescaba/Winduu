<?php
$hero_bg = get_template_directory_uri() . '/assets/images/nuestras-tiendas/nostros-hero.webp';
/**
 * Template Name: Nuestras Tiendas
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package winduu
 */

get_header();
?>
<div class="site-content">
    <main id="primary" class="nuestras-tiendas">
        <div class="espacio-arriba-page" data-header-theme="dark"></div>


        <section class="hero-tiendas" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
            <div class="hero-tiendas__content">
                <h2>Nuestras tiendas Winduu</h2>
                <p>El lugar donde una ventana pasa de ser un producto a una decisión bien tomada. Aquí te mostramos por qué una ventana encaja mejor en tu espacio. Para que puedas decidir con seguridad, sabiendo qué eliges y por qué.</p>
                <button class="btn btn--lima">Descubrir</button>
            </div>
            <div class="hero-tiendas__media-duplicate"
                style="background-image: url('<?php echo esc_url($hero_bg); ?>');"
                aria-hidden="true"></div>
            <button type="button" class="hero-tiendas__view-toggle js-hero-tiendas-view-toggle"
                aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>" aria-pressed="false">
                <span class="hero-tiendas__view-toggle-icon" aria-hidden="true">
                    <img class="hero-tiendas__view-toggle-image hero-tiendas__view-toggle-image--media"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>" alt="">
                </span>
                <span class="hero-tiendas__view-toggle-text" aria-hidden="true">
                    <img class="hero-tiendas__view-toggle-image hero-tiendas__view-toggle-image--text"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>" alt="">
                </span>
            </button>
        </section>

        <section class="encontrar-tienda">
             <div class="nuestras-tiendas-container">
            <?php
            get_template_part('template-parts/components/COM08-store-locator', null, [
                'title' => 'Encontrar una tienda',
                'subtitle' => 'Ciudad, calle, código postal',
                'legend_title' => 'Estamos creciendo contigo',
                'legend_text' => 'Estamos construyendo una red de tiendas que está cambiando cómo se entienden y se venden las ventanas. Seguimos creciendo para estar presentes en más ubicaciones.',
                'stores' => winduu_get_store_locator_stores(),
            ]); ?>

            </div>
</section>

        <section class="formar-parte">
            <div class="nuestras-tiendas-container">
                <div class="formar-parte-txt">
                <h2>¿Quieres formar parte de Winduu?</h2>
                <p>Si ya trabajas en el sector, sabes vender ventanas. La cuestión es cómo quieres hacerlo a partir de ahora. Con Winduu trabajas con un producto que eleva el estándar, una marca detrás y una estructura que respalda cada proyecto.</p>
                <p>Abrir una tienda Winduu o integrar la marca en tu negocio es dar un paso más en cómo vendes, te posicionas y haces crecer tu negocio.</p>
                <div class="btns">
                    <a href="/profesionales" class="btn btn-icon--blanco">Profesionales <img
                            src="<?php echo get_template_directory_uri(); ?>/assets/images/nuestras-tiendas/arrowblack.png"
                            alt="icono"> </a>
                    <a href="/contacto" class="btn btn--negro">Contacto</a>
                </div>
            </div>
            <div class="img-formar-parte">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/nuestras-tiendas/nostros.png"
                    alt="imagen de grupo de personas">
            </div>
        </div>
        </section>    
    </main><!-- #main -->
</div><!-- .site-content -->
<script src="<?php echo get_template_directory_uri(); ?>/js/mobilehover.js"></script>
<?php
get_footer();
?>
