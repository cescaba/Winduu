<?php
$hero_bg = get_template_directory_uri() . '/assets/images/quienes-somos/hero.webp';
$hero_bg2 = get_template_directory_uri() . '/assets/images/quienes-somos/hero2.webp';
/**
 * Template para la página Quiénes Somos
 * Template Name: Quienes Somos
 * Este template se usa automáticamente cuando el slug de la página es "quienes-somos"
 *
 * @package winduu
 */

get_header(); ?>

<div class="site-content">

    <main id="quienes-somos-main">
    

        <section class="quienes-somos-hero" style="background-image: url('<?php echo $hero_bg; ?>');">
                <div class="quienes-somos-hero__content">
                    <h1 class="quienes-somos-hero__title">Ventanas diseñadas desde la ingeniería</h1>
                    <p class="quienes-somos-hero__text">Una ventana decide cómo se vive un espacio. Así de simple y así de importante.
            Winduu es una marca de sistemas de ventanas en aluminio y PVC desarrollada desde la ingeniería, pensada para responder a altos niveles de exigencia en eficiencia energética, seguridad y durabilidad.
            Diseñamos y fabricamos en Barcelona, en las instalaciones del Grupo Macrisal, impulsor de la marca y referente en carpintería de ventanas, en un entorno industrial de más de 10.000 m² dedicado al desarrollo y producción de carpintería técnica.
            Cada proceso está definido, medido y controlado. La experiencia acumulada en producción e ingeniería nos permite fabricar cada ventana con criterios propios de la industria: precisión, repetibilidad y control técnico en cada fase.</p>
                </div>
        </section>
        <section class="quienes-somos-hero" style=" background-image: url('<?php echo $hero_bg2; ?>');">
            <div class="quienes-somos-hero__container2">
                <h2 class="quienes-somos-hero__title">No es sólo una ventana</h2>
                <p class="quienes-somos-hero__text">Cada ventana se concibe como un sistema completo. Se desarrolla pensando en cómo va a responder una vez instalada.
                    En Winduu, trabajamos con perfiles de aluminio y PVC desarrollados junto a fabricantes europeos como Indalsu y Gealan, herrajes de Siegenia y vidrios de Guardian Glass.
                    Los perfiles de aluminio destacan por su resistencia, su diseño y su capacidad de aislamiento mediante rotura de puente térmico.
                    Los sistemas de PVC incorporan perfiles multicámara y configuraciones que alcanzan estándares exigentes de eficiencia energética, incluyendo Passive House en determinadas configuraciones.
                    El resultado es un conjunto que responde con fiabilidad a lo largo del tiempo, con una estética que se integra en la arquitectura actual.
                    </p>
                <?php 
                    get_template_part(
                    'template-parts/elementos/principal-button',
                    null,
                    [
                    'primary_text' => 'Descubrir',
                    'primary_href' => '#'
                    ]
                    ); 
                    ?>
            </div>
            <div class="quienes-somos-hero__media-duplicate"
                aria-hidden="true"
                style="background-image: url('<?php echo esc_url($hero_bg2); ?>');"></div>
            <button type="button" class="quienes-somos-hero__view-toggle js-quienes-somos-hero-toggle"
                aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>"
                aria-pressed="false">
                <span class="quienes-somos-hero__view-toggle-icon" aria-hidden="true">
                    <img class="quienes-somos-hero__view-toggle-image quienes-somos-hero__view-toggle-image--media"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>" alt="">
                </span>
                <span class="quienes-somos-hero__view-toggle-text" aria-hidden="true">
                    <img class="quienes-somos-hero__view-toggle-image quienes-somos-hero__view-toggle-image--text"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>" alt="">
                </span>
            </button>
        </section>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
        
        <section class="quienes-somos-tec" data-header-theme="dark">
            <div class="container contenedor-paddings">
            <div class="quienes-somos-tec__content">
                <h2 class="quienes-somos-tec__title">Ingeniería en fábrica, instalación experta</h2>
                <p class="quienes-somos-tec__text">Winduu diseña y fabrica sus sistemas en Barcelona. La instalación se realiza a través de distribuidores oficiales, seleccionados por su experiencia en el sector y formados para trabajar con estos sistemas. Cada proyecto combina el desarrollo técnico desde fábrica con la instalación realizada por profesionales especializados. En Winduu, la ingeniería está en la marca y la instalación en el partner profesional. Ambos forman parte del mismo sistema.</p>
            </div>

            <div class="quienes-somos-tec__cap">
                <h2 class="quienes-somos-tec__cap-title">Capacidad productiva</h2>
                <p class="quienes-somos-tec__cap-text">Nuestra estructura industrial nos permite:</p>
            </div>

            <div class="quienes-somos-tec__opt">
                <div class="quienes-somos-tec__opt-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/quienes-somos/list.svg"
                        alt="icono">
                    <h3 class="quienes-somos-tec__opt-title">Fabricar ventanas a medida y con cualquier sistema de apertura</h3>
                </div>
                <div class="quienes-somos-tec__opt-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/quienes-somos/tamano.svg"
                        alt="icono">
                    <h3 class="quienes-somos-tec__opt-title">Adaptarnos a distintos volúmenes de producción</h3>
                </div>
                <div class="quienes-somos-tec__opt-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/quienes-somos/tuerca.svg"
                        alt="icono">
                    <h3 class="quienes-somos-tec__opt-title">Mantener plazos de fabricación estables y costes optimizados</h3>
                </div>
            </div>
            </div> 
        </section>
        <section class="quienes-somos-cert container contenedor-paddings" data-header-theme="dark">
            
            <div class="quienes-somos-cert__header">
                <h2 class="quienes-somos-cert__title">Rendimiento verificado</h2>
                <p class="quienes-somos-cert__text">Los sistemas Winduu cumplen con las certificaciones más exigentes en aislamiento térmico, estanqueidad, seguridad y durabilidad, en línea con los estándares de la carpintería técnica europea.</p>
            </div>

            <div class="cert-container-logos">
                <p>LOGO CERITIFICACIÓN</p>
                <p>LOGO CERITIFICACIÓN</p>
                <p>LOGO CERITIFICACIÓN</p>
                <p>LOGO CERITIFICACIÓN</p>
                <p>LOGO CERITIFICACIÓN</p>
                <p>LOGO CERITIFICACIÓN</p>
                <p>LOGO CERITIFICACIÓN</p>
                <p>LOGO CERITIFICACIÓN</p>
            </div>

           <div class="quienes-somos-cert__footer" data-header-theme="light">
           <div class="quienes-somos-cert__footer-inner">

            <p class="foot-cert__text">
                Nuestros perfiles cuentan con certificación RAL, marcado CE y norma UNE-EN 14351-1, y son compatibles con <span class="text-lima">Passive House:</span>
                garantía de calidad, eficiencia y alto rendimiento.
            </p>
            
            <section class="container-button">
            <?php 
            get_template_part(
                'template-parts/elementos/principal-button',
                null,
                [
                    'primary_text' => 'Passive House',
                    'primary_href' => '#',
                    'show_arrow' => true
                ]
            ); 
            ?>
            </section>
  
            
        </div>
        </div>
            
        </section>
        <section class="quienes-somos-innova container contenedor-paddings" data-header-theme="dark"> 
                <div class="quienes-somos-innova__header">
                    <h2 class="cert-title">Innovación Winduu</h2>
                    <p class="cert-text">Si deseas más información, accede a nuestros blogs donde te informamos con todo
                        tipo de detalles de nuestras novedades.</p>
                    <div class="quienes-somos-innova__btns">
                        <?php 
                            get_template_part(
                                'template-parts/elementos/principal-button',
                                null,
                                [
                                    'primary_text' => 'Blog',
                                    'primary_href' => '#',
                                    'show_arrow' => true
                                ]
                        ); 
                        ?>
                        <?php
                        get_template_part(
                            'template-parts/elementos/principal-button',
                            null,
                            [
                            'primary_text'     => 'YouTube',
                            'primary_href'     => '#',
                            'background_color' => '#ffffff',
                            'border_color'     => '#1a1a1a',
                            'text_color'       => '#1a1a1a',
                            'hover_bg_color'   => '#1a1a1a',
                            'hover_text_color' => '#ffffff',
                            'show_arrow'       => false,
                            ]
                        );
                        ?>
                    </div>
                </div>           
        </section>


        <div class="container" data-header-theme="dark">
            <?php
                get_template_part('template-parts/components/COM12-blog-cards', null, [
                    'count' => 3,
                    'title' => 'Novedades Winduu<br>que ven la luz',
                ]);
            ?>
        </div>

    <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main>

</div><!-- .site-content -->

<script src="<?php echo esc_url(get_template_directory_uri()); ?>/js/mobilehover.js"></script>
<?php get_footer(); ?>