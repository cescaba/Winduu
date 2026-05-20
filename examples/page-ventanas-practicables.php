<?php
/**
 * Template Name: Ventanas Practicables
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title'                 => 'Ventanas practicables',
            'description'           => 'Las ventanas que combinan arquitectura, diseño y funcionalidad. Una ventana que ofrece apertura total y un cierre completamente hermético, lo que garantiza un nivel de aislamiento acústico y térmico inmejorable.',
            'image'                 => get_template_directory_uri() . '/assets/images/ventana-practicable-category-slide1.png',
            'scroll_down_text'      => 'Descubrir',
        ],
        [
            'title'                 => 'Ventanas practicables',
            'description'           => 'Las ventanas que combinan arquitectura, diseño y funcionalidad. Una ventana que ofrece apertura total y un cierre completamente hermético, lo que garantiza un nivel de aislamiento acústico y térmico inmejorable.',
            'image'                 => get_template_directory_uri() . '/assets/images/ventana-practicable-category-slide1.png',
            'scroll_down_text'      => 'Descubrir',
        ],
        [
            'title'                 => 'Ventanas practicables',
            'description'           => 'Las ventanas que combinan arquitectura, diseño y funcionalidad. Una ventana que ofrece apertura total y un cierre completamente hermético, lo que garantiza un nivel de aislamiento acústico y térmico inmejorable.',
            'image'                 => get_template_directory_uri() . '/assets/images/ventana-practicable-category-slide1.png',
            'scroll_down_text'      => 'Descubrir',
        ],
        [
            'title'                 => 'Ventanas practicables',
            'description'           => 'Las ventanas que combinan arquitectura, diseño y funcionalidad. Una ventana que ofrece apertura total y un cierre completamente hermético, lo que garantiza un nivel de aislamiento acústico y térmico inmejorable.',
            'image'                 => get_template_directory_uri() . '/assets/images/ventana-practicable-category-slide1.png',
            'scroll_down_text'      => 'Descubrir',
        ],
    ];

    get_template_part('template-parts/components/slider-horizontal', null, [
        'slides_data' => $slides_data,
        'slider_id'   => 'ventanas-practicables-slider'
    ]);
    ?>

    <div class="js-main-content h-slider__target-content">
        <main class="page-main">

            <section class="section-hero" data-header-theme="dark">
                <div class="container">
                    <h1>Ventanas Practicables de Aluminio</h1>
                    <p>La combinación perfecta entre diseño, funcionalidad y eficiencia energética.</p>
                </div>
            </section>

            <section class="section-content" data-header-theme="dark" style="height: 300vh;">
                <div class="container">
                    <h2>Características principales</h2>
                    <p>Contenido de la sección...</p>
                </div>
            </section>

        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>
