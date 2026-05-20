<?php
/**
 * Template Name: Acabados de PVC
 * Template para la página Acabados de aluminio
 *
 * @package winduu
 */

$hero_bg = get_template_directory_uri() . '/assets/images/acabados-pvc/zhao-yangyang-r8YXsXoRLI4-unsplash 1 (1).png';

get_header(); ?>
<div class="site-content">
    <main class="acabados-main">

    

    <!-- HERO -->
     <section class="acabados-hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
            <div class="acabados-hero__container container">
                <div class="acabados-hero__card">
                    <div class="acabados-hero__content">
                        <h1>Acabados de PVC</h1>
                   <p>Los acabados de PVC permiten adaptar la ventana al estilo del proyecto sin alterar su rendimiento. Desde el blanco base hasta opciones foliadas o Acrycolor®, cada solución aporta un equilibrio entre estética, resistencia y durabilidad.</p>
                    </div>
                </div>
            </div>
      
      <div
                class="acabados-hero__media-duplicate"
                aria-hidden="true"
                style="background-image: url('<?php echo esc_url($hero_bg); ?>');"></div>
            <button
                type="button"
                class="acabados-hero__view-toggle js-acabados-hero-view-toggle"
                aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>"
                aria-pressed="false">
                <span class="acabados-hero__view-toggle-icon" aria-hidden="true">
                    <img
                        class="acabados-hero__view-toggle-image acabados-hero__view-toggle-image--media"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                        alt="">
                </span>
                <span class="acabados-hero__view-toggle-text" aria-hidden="true">
                    <img
                        class="acabados-hero__view-toggle-image acabados-hero__view-toggle-image--text"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                        alt="">
                </span>
            </button>
        </section>


    <!-- VENTAJAS -->
   <div class="espacio-arriba-page" data-header-theme="dark"></div>

        <section class="acabados-ventajas container contenedor-paddings" data-header-theme="dark">
           
            <div class="acabados-ventajas__header">
                <h2>Opciones de acabados de PVC</h2>
                <p>Nuestros perfiles de PVC de Gealan, ofrecen de manera exclusiva, más allá de los colores básicos, opciones de texturas decorativas mediante foliado o tecnología Acrycolor®, un acabado acrílico coextrusionado con el PVC que proporciona mayor resistencia, estabilidad del color y una estética satinada de alta durabilidad.</p>
            </div>

            <div class="pvc-advantages__grid">
            <article class="pvc-adv-card js-modal-video-trigger"
                data-modal-title="El control también es diseño"
                data-modal-desc="Convénzase de la alta calidad de nuestra superficie premium con el siguiente vídeo."
                data-modal-video="<?php echo esc_url(get_template_directory_uri()); ?>/assets/videos/acabados-pvc/acrycolor-rayado.mp4">
                <h3>Básicos</h3>

                <div class="pvc-adv-card__media">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/acabados-pvc/acrycolor.webp" alt="Acrycolor®" loading="lazy" decoding="async" />
                </div>

                <p>Acabado blanco en masa, uniforme y estable. Una solución limpia y funcional que mantiene su aspecto con el paso del tiempo, sin necesidad de mantenimiento específico. Pensado para proyectos donde se busca neutralidad, luminosidad y fácil integración.</p>
                <span class="pvc-adv-card__btn">VER PRUEBA DE RAYADO</span>
            </article>

            <article class="pvc-adv-card js-modal-video-trigger"
                data-modal-title="Alta resistencia"
                data-modal-desc="Descubra la resistencia superior de nuestros acabados de PVC con el siguiente vídeo."
                data-modal-video="<?php echo esc_url(get_template_directory_uri()); ?>/assets/videos/acabados-pvc/alta-resistencia.mp4">
                <h3>Foliados</h3>

                <div class="pvc-adv-card__media">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/acabados-pvc/alta-resistencia.webp" alt="Alta resistencia" loading="lazy" decoding="async" />
                </div>

                <p>Láminas decorativas aplicadas sobre el perfil que permiten trabajar color y textura. Disponibles en acabados lisos, mates o efecto madera, aportan una mayor versatilidad estética sin perder las prestaciones del PVC. Una opción adecuada cuando el acabado forma parte del diseño del espacio.</p>
            </article>

            <article class="pvc-adv-card js-modal-video-trigger"
                data-modal-title="Acabado certificado"
                data-modal-desc="Conozca las certificaciones que avalan la calidad de nuestros acabados de PVC."
                data-modal-video="<?php echo esc_url(get_template_directory_uri()); ?>/assets/videos/acabados-pvc/acabado-certificado.mp4">
                <h3>Acrycolor® (exterior)</h3>

                <div class="pvc-adv-card__media">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/acabados-pvc/acabado-certificado.webp" alt="Acabado certificado" loading="lazy" decoding="async" />
                </div>

                <p>Acabado acrílico coextrusionado con el PVC que mejora la resistencia superficial y la estabilidad del color. Ofrece una textura satinada y un comportamiento más sólido frente a uso, rayado y exposición exterior. Pensado para exteriores exigentes o proyectos donde se prioriza durabilidad y consistencia en el acabado.</p>
            </article>
            </div>
        
    </section>
            <?php
            get_template_part('template-parts/components/COM10-color-showcase', null, [
                'class' => 'color-showcase--acabados-pvc',
                'color' => '#C1F945',
                'title' => 'Asómate a una amplia gama de colores',
                'intro' => 'Más de 50 colores disponibles agrupados en 5 familias de acabados.',
                'categories' => [
                    'acrycolor' => 'ACRYCOLOR® (VISTA EXTERIOR)',
                    'grano' => 'FOLIADOS GRANO LISO',
                    'mate' => 'FOLIADOS MATE',
                    'madera' => 'FOLIADOS EFECTO MADERA',
                    'metalico' => 'FOLIADOS EFECTO METÁLICO',
                ],
                'colors' => [
                    [
                        'name' => '7016 Real Wood',
                        'category_slug' => 'acrycolor',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/7016.webp'
                    ],
                    [
                        'name' => '9010 Real Wood',
                        'category_slug' => 'acrycolor',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/9010.webp'
                    ],
                    [
                        'name' => 'Ginger Real Wood',
                        'category_slug' => 'mate',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/Ginger.webp'
                    ],
                    [
                        'name' => 'Honey Real Wood',
                        'category_slug' => 'mate',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/honey.webp'
                    ],
                    [
                        'name' => 'Weissbach Real Wood',
                        'category_slug' => 'mate',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/weissbah.webp'
                    ],
                    [
                        'name' => 'Woodec Sheffield Real Wood',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/woodec.webp'
                    ],
                    [
                        'name' => 'Woodec Turner Malt Real Wood',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/woodec_turner.webp'
                    ],
                    [
                        'name' => 'Woodec Turner Tofee Real Wood',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/woodec-tuerner-tofee.webp'
                    ],
                    [
                        'name' => 'Abeto de Douglas Veteado',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/abeto.webp'
                    ],
                    [
                        'name' => 'AnTeak',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/anteak.webp'
                    ],
                    [
                        'name' => 'Meranti',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/meranti.webp'
                    ],
                    [
                        'name' => 'Nuez',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/nuez.webp',
                    ],
                    [
                        'name' => 'Oregón',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/oregon.webp',
                    ],
                    [
                        'name' => 'Pino Negro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/pino.webp',
                    ],
                    [
                        'name' => 'Roble Claro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble.webp',
                    ],
                    [
                        'name' => 'Roble Sheffield',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-sheffield.webp'
                    ],
                    [
                        'name' => 'Roble Negro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-negro.webp',
                    ],
                    [
                        'name' => 'Roble Oscuro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-oscuro.webp',
                    ],
                    [
                        'name' => 'Roble Rústico',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-rustico.webp',
                    ],
                    [
                        'name' => 'Winchester',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLIADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-sheffield.webp',
                    ]
                ]
            ]);
            ?>
    <!-- CERTIFICACIONES -->
         <section class="acabados-certificaciones container contenedor-paddings" data-header-theme="dark">
            <div class="acabados-certificaciones__header">
                <h2>Certificaciones</h2>
                <p>En nuestro compromiso con la calidad, nuestras ventanas cumplen con las certificaciones más exigentes del sector:</p>
            </div>
            <div class="acabados-certificaciones__grid">
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
                <div class="acabados-certificaciones__item">
                    <span>LOGO CERTIFICACIÓN</span>
                </div>
            </div>
        </section>

    <!-- MUNDO -->
        <?php
                    
            get_template_part(
                'template-parts/components/COM02-cartas-transparentes',
                null,
                [
                    'title' => 'Asómate a un mundo',
                    'subtitle' => '',
                    'columns' => 3,
                    'cards' => [
                        [
                            'title' => 'Sostenible',
                            'description' => 'Ventanas de PVC que mejoran la eficiencia de tu hogar. Consigues más confort y menos consumo energético',
                            'image' => get_template_directory_uri() . '/assets/images/home/sostenibilidad.png',
                        ],
                        [
                            'title' => 'Seguro',
                            'description' => 'Ventanas que refuerzan tu casa con cierres precisos y opciones premium de blindaje. Protección real sin alterar el diseño.',
                            'image' => get_template_directory_uri() . '/assets/images/home/seguro.png',
                        ],
                        [
                            'title' => 'Tranquilo',
                            'description' => 'Ventanas que reducen el ruido urbano con aislamiento acústico avanzado. Opciones premium que devuelven la calma incluso en entornos exigentes',
                            'image' => get_template_directory_uri() . '/assets/images/home/tranquilo.png',
                        ],
                    ]
                ]
            );
            ?>
        

   
        <section class="acabados-faq contenedor-paddings">
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Preguntas frecuentes',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '1. ¿Qué diferencia hay entre un acabado estándar y uno de alto nivel en PVC?',
                        'a' => 'La diferencia está en la resistencia, el acabado visual y la durabilidad. Soluciones como Acrycolor® ofrecen mayor resistencia al rayado y una estabilidad de color superior.'
                    ],
                    [
                        'q' => '2. ¿Los acabados de PVC imitan realmente materiales como la madera?',
                        'a' => 'Sí. Existen acabados foliados con textura y color que reproducen el aspecto de la madera u otros materiales, manteniendo las ventajas técnicas del PVC.'
                    ],
                    [
                        'q' => '3. ¿Se pueden elegir distintos acabados según el proyecto?',
                        'a' => 'Sí. Hay una amplia gama de colores y familias de acabado que permiten adaptar la ventana o puerta al estilo de la vivienda, tanto en interior como en exterior.'
                    ],
                    [
                        'q' => '4. ¿El acabado del PVC afecta a su durabilidad?',
                        'a' => 'Sí. Un acabado certificado mejora la resistencia frente a rayado, desgaste y condiciones climáticas, manteniendo la estabilidad del material a largo plazo.'
                    ],
                ],
            ]); ?>
        </section>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main>
</div><!-- .site-content -->

<?php get_template_part('template-parts/components/popup/modal-video'); ?>

<?php get_footer(); ?>
