<?php
/**
 * Template Name: Acabados de Aluminio
 * Template para la página Acabados de aluminio
 *
 * @package winduu
 */

$hero_bg = get_template_directory_uri() . '/assets/images/acabados-aluminio/acabados-hero.png';

get_header(); ?>
<div class="site-content">
    <main class="acabados-main">

        <!-- ═══════════════════════════════════════════
             SECCIÓN 0 – Hero con imagen de fondo
        ════════════════════════════════════════════ -->
        <section class="acabados-hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
            <div class="acabados-hero__container container">
                <div class="acabados-hero__card">
                    <div class="acabados-hero__content">
                        <h1>Acabados <br>de aluminio</h1>
                        <p>Nuestras ventanas de aluminio ofrecen una amplia gama de acabados y colores para adaptarse a
                            tus preferencias o al estilo arquitectónico de cada edificio.</p>
                    </div>
                </div>
            </div>
            <div class="acabados-hero__media-duplicate" aria-hidden="true"
                style="background-image: url('<?php echo esc_url($hero_bg); ?>');"></div>
            <button type="button" class="acabados-hero__view-toggle js-acabados-hero-view-toggle"
                aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>" aria-pressed="false">
                <span class="acabados-hero__view-toggle-icon" aria-hidden="true">
                    <img class="acabados-hero__view-toggle-image acabados-hero__view-toggle-image--media"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                        alt="">
                </span>
                <span class="acabados-hero__view-toggle-text" aria-hidden="true">
                    <img class="acabados-hero__view-toggle-image acabados-hero__view-toggle-image--text"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                        alt="">
                </span>
            </button>
        </section>

        <!-- ═══════════════════════════════════════════
             SECCIÓN 1 – Ventajas de acabados
        ════════════════════════════════════════════ -->

        <div class="espacio-arriba-page" data-header-theme="dark"></div>

        <section data-header-theme="dark" class="acabados-ventajas container contenedor-paddings">

            <div class="acabados-ventajas__header">
                <h2>Opciones de acabados<br>de aluminio</h2>
                <p>Elige entre lacados en múltiples tonalidades y texturas hasta anodizados de alta durabilidad, que
                    combinan una estética natural, resistencia y larga vida útil.</p>
            </div>
            <div class="acabados-ventajas__grid">
                <div class="acabados-ventajas__card">
                    <h3>Lacados</h3>
                    <div class="acabados-ventajas__card-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/acabados-aluminio/ventaja-placeholder.png"
                            alt="Ventaja 1 de los acabados de aluminio">
                    </div>
                    <p>Aplicación de pintura en polvo sobre el aluminio que permite una amplia variedad de colores y
                        acabados. Ofrecen una superficie uniforme, resistente al uso y a la intemperie, manteniendo el
                        color y el aspecto con el paso del tiempo.

                        Pensados para integrarse en cualquier estilo arquitectónico, con opciones que van desde tonos
                        neutros hasta acabados más expresivos.
                    </p>
                </div>
                <div class="acabados-ventajas__card">
                    <h3>Anodizados</h3>
                    <div class="acabados-ventajas__card-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/acabados-aluminio/ventaja-placeholder.png"
                            alt="Ventaja 2 de los acabados de aluminio">
                    </div>
                    <p>Tratamiento electroquímico que transforma la superficie del aluminio, mejorando su resistencia y
                        durabilidad.
                        Genera un acabado metálico natural, más estable frente al desgaste, la corrosión y la exposición
                        exterior.
                        Una opción técnica y precisa, especialmente indicada cuando se busca un acabado duradero con
                        estética más sobria y uniforme.
                    </p>
                </div>
               
            </div>
        </section>

        <!-- ═══════════════════════════════════════════
             SECCIÓN 2 – Gama de colores
        ════════════════════════════════════════════ -->
        <?php
        get_template_part('template-parts/components/COM10-color-showcase', null, [
            'class' => 'color-showcase--acabados-pvc',
            'color' => '#C1F945',
            'title' => 'Asómate a una amplia gama de colores',
            'intro' => 'Más de 50 colores disponibles agrupados en 5 familias de acabados.',
            'categories' => [
                'texturados' => 'LACADOS TEXTURADOS',
                'mates' => 'LACADOS MATE',
                'madera' => 'LACADOS EFECTO MADERA',
                'anodizado' => 'LACADOS EFECTO ANODIZADO',
            ],
            'colors' => [
                [
                    'name' => '9016 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-9016-tx.png'
                ],
                [
                    'name' => '7016 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-7016-tx.png'
                ],
                [
                    'name' => '7022 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-7022-tx.png'
                ],
                [
                    'name' => '7035 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-7035-tx.png'
                ],
                [
                    'name' => '8014 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-8014-tx.png'
                ],
                [
                    'name' => '8019 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-8019-tx.png'
                ],
                [
                    'name' => '9005 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-9005-tx.png'
                ],
                [
                    'name' => '9006 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-9006-tx.png'
                ],
                [
                    'name' => '9007 TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-9007-tx.png'
                ],
                [
                    'name' => 'Noir 2100 Sablé TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-noir-2100.png'
                ],
                [
                    'name' => 'Noir 100 Sablé TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-noir-100.png'
                ],
                [
                    'name' => 'Noir 200 Sablé TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-noir-200.png',
                ],
                [
                    'name' => 'Gris 900 Sablé TX',
                    'category_slug' => 'texturados',
                    'category_name' => 'LACADO TEXTURADO',
                    'img' => get_template_directory_uri() . '/assets/images/lacados/lacado-gris-900.png',
                ]
            ]
        ]);
        ?>


        <!-- ═══════════════════════════════════════════
             SECCIÓN 3 – Certificaciones
        ════════════════════════════════════════════ -->
        <section class="acabados-certificaciones container contenedor-paddings">
            <div class="acabados-certificaciones__header">
                <h2>Certificaciones</h2>
                <p>En nuestro compromiso con la calidad, nuestras ventanas cumplen con
                    las certificaciones más exigentes del sector:
                </p>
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

        <!-- ═══════════════════════════════════════════
             SECCIÓN 4 – Asómate a un mundo
        ════════════════════════════════════════════ -->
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
                        'description' => 'Ventanas de aluminio que mejoran la eficiencia de tu hogar. Consigues más confort y menos consumo energético.',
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

        <!-- ═══════════════════════════════════════════
             SECCIÓN 5 – FAQ
        ════════════════════════════════════════════ -->
        <section class="acabados-faq contenedor-paddings">
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Preguntas frecuentes',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '1. ¿Cómo elegir el acabado según el estilo de tu vivienda?',
                        'a' => 'Los tonos oscuros y texturizados funcionan bien en arquitectura contemporánea. Los acabados claros o neutros permiten integrar la carpintería con la fachada. La elección depende del nivel de contraste o integración que busques.'
                    ],
                    [
                        'q' => '2. ¿Qué aporta el acabado en una ventana o puerta de aluminio?',
                        'a' => 'El acabado define tanto la estética como la resistencia del conjunto. Un buen acabado protege el perfil frente a uso, rayado y condiciones exteriores, manteniendo su aspecto con el paso del tiempo.'
                    ],
                    [
                        'q' => '3. ¿Los acabados de aluminio se degradan con el sol o la intemperie?',
                        'a' => 'No. Están diseñados para resistir radiación solar, humedad y cambios de temperatura sin perder color ni propiedades, incluso en exteriores exigentes.'
                    ],
                    [
                        'q' => '4. ¿Qué opciones de color existen en aluminio?',
                        'a' => 'Hay una amplia gama de colores y texturas, desde tonos neutros hasta acabados más oscuros o texturizados. Esto permite integrar la carpintería en cualquier estilo arquitectónico.'
                    ],
                    [
                        'q' => '5. ¿El acabado influye en el mantenimiento?',
                        'a' => 'Sí. Los acabados de calidad reducen la necesidad de mantenimiento y facilitan la limpieza, manteniendo el aspecto original durante más tiempo.'
                    ],
                ],
            ]); ?>
        </section>
        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main>
</div><!-- .site-content -->

<?php get_footer(); ?>