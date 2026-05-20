<?php
/**
 * The main template file
 *
 * Estructura para páginas con slider:
 * - Header (fixed)
 * - Slider (solo, fuera del contenedor de transición)
 * - Contenedor de transición (js-main-content)
 *   - Contenido de la página
 *   - Footer
 *
 * @package winduu
 */

get_header(); ?>


<div class="site-content">

    <!-- =========================================================
         HERO HOME SLIDER - DATA SOURCE
    ========================================================== -->
    <?php
    $hero_home_data = [
        [
            'title' => 'Asómate al futuro,<br>desde la ventana del presente',
            'image' => get_template_directory_uri() . '/assets/images/bg1-slide-home.webp',
            'scroll_down_text' => 'Descubrir',
        ],
        [
            'title' => 'Asómate al futuro,<br>desde la ventana del presente',
            'image' => get_template_directory_uri() . '/assets/images/bg1-slide-home.webp',
            'scroll_down_text' => 'Descubrir',
        ],
        [
            'title' => 'Asómate al futuro,<br>desde la ventana del presente',
            'image' => get_template_directory_uri() . '/assets/images/bg1-slide-home.webp',
            'scroll_down_text' => 'Descubrir',
        ],
        [
            'title' => 'Asómate al futuro,<br>desde la ventana del presente',
            'image' => get_template_directory_uri() . '/assets/images/bg1-slide-home.webp',
            'scroll_down_text' => 'Descubrir',
        ],
    ];

    /* =========================================================
       HERO HOME SLIDER - COMPONENT
    ========================================================== */
    get_template_part(
        'template-parts/components/slider-horizontal',
        null,
        [
            'slides_data' => $hero_home_data,
            'slider_id' => 'main-hero-slider'
        ]
    );
    ?>


    <div class="js-main-content h-slider__target-content">
        <main class="home-main">
            <!-- =========================================================
                 COMPONENTE: COM02 - CARTAS TRANSPARENTES
            ========================================================== -->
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
                            'description' => 'Ventanas de aluminio o PVC que mejoran la eficiencia de tu hogar. Consigues más confort y menos consumo energético',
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




            <!-- =========================================================
                 SLIDER HORIZONTAL BODY - DATA SOURCE
            ========================================================== -->
            <?php
            // DATA SOURCE (temporal):
            // Las imagenes definitivas de tablet/mobile aun no fueron entregadas por produccion.
            // Mientras tanto se reutilizan assets para no bloquear integracion del slider.
            
            $h_slider_body_data_source = [
                [
                    'layout' => 'spacious',
                    'title' => 'Asómate a una<br>completisima gama',
                    'title_mobile' => 'Asómate a<br>una completisima<br>gama',
                    'eyebrow' => 'VENTANAS PRACTICABLES',
                    'eyebrow_mobile' => 'VENTANAS PRACTICABLES',
                    'subtitle' => 'Ventanas practicables de<br>aluminio y PVC',
                    'subtitle_mobile' => 'Ventanas practicables de<br>aluminio y PVC',
                    'description' => 'Que no negocian el aislamiento: lo elevan. Ventilan mejor, sellan mejor y responden a cualquier exigencia técnica con un diseño que está hecho para durar, no para aparentar.',
                    'image_file' => 'gama-des4.png',
                    'image_file_tablet' => 'gama-tabl1.png',
                    'image_file_mobile' => 'gama-movil1.png',
                ],
                [
                    'layout' => 'compact',
                    'eyebrow' => 'VENTANAS CORREDERAS',
                    'subtitle' => 'Ventanas correderas de<br>aluminio y PVC',
                    'description' => 'La mejor solución para ganar amplitud y luz natural sin sacrificar espacio. Disponible en versiones de aluminio o PVC, ofrecen deslizamiento suave, gran superficie acristalada y un diseño que se integra con elegancia en cualquier ambiente.',
                    'image_file' => 'gama-des1.png',
                    'image_file_tablet' => 'gama-tabl1.png',
                    'image_file_mobile' => 'gama-movil1.png',
                ],
                [
                    'layout' => 'balanced',
                    'eyebrow' => 'PUERTAS DE ENTRADA',
                    'subtitle' => 'Puertas de aluminio y PVC',
                    'description' => 'Diseñadas para ofrecer seguridad, aislamiento y estilo, nuestras puertas se fabrican en aluminio o PVC con múltiples combinaciones de panel y vidrio. Resistentes, eficientes y personalizables, se adaptan a cualquier necesidad estética o funcional',
                    'image_file' => 'gama-des3.png',
                    'image_file_tablet' => 'gama-tabl1.png',
                    'image_file_mobile' => 'gama-movil1.png',
                ],
                [
                    'layout' => 'hero',
                    'eyebrow' => 'COMPLEMENTOS',
                    'subtitle' => 'Protecciones solares,<br>cerramientos de exterior y<br>decoración interior',
                    'description' => 'Completa tu proyecto con nuestras soluciones en protección solar, cerramientos de exterior y decoración interior. Funcionalidad, confort y estilo en una gama versátil de productos pensados para mejorar cada espacio, dentro y fuera de tu hogar.',
                    'image_file' => 'gama-des2.png',
                    'image_file_tablet' => 'gama-tabl1.png',
                    'image_file_mobile' => 'gama-movil1.png',
                ],
            ];


            /* =========================================================
               CONFIGURACIÓN Y HELPERS
            ========================================================== */

            $h_slider_body_defaults = [
                'layout' => 'hero',
                'title' => 'Asomate a una<br>completisima gama',
                'title_mobile' => 'Asomate a una<br>completisima gama',
                'eyebrow' => '',
                'eyebrow_mobile' => '',
                'subtitle' => '',
                'subtitle_mobile' => '',
                'description' => '',
                'button_primary_text' => 'Descubrir',
                'button_primary_link' => '#',
                'button_secondary_text' => '',
                'button_secondary_link' => '',
            ];

            $h_slider_body_allowed_layouts = ['hero', 'compact', 'balanced', 'spacious'];

            $h_slider_body_images_base_uri = trailingslashit(get_template_directory_uri() . '/assets/images/gamas/desktop');
            $h_slider_body_images_tablet_base_uri = trailingslashit(get_template_directory_uri() . '/assets/images/gamas/tablet');
            $h_slider_body_images_mobile_base_uri = trailingslashit(get_template_directory_uri() . '/assets/images/gamas/movil');


            /* =========================================================
               BUILDER FUNCTION
            ========================================================== */

            $build_h_slider_body_slide = static function (array $slide) use ($h_slider_body_defaults, $h_slider_body_allowed_layouts, $h_slider_body_images_base_uri, $h_slider_body_images_tablet_base_uri, $h_slider_body_images_mobile_base_uri): array {

                $layout = isset($slide['layout']) ? (string) $slide['layout'] : (string) $h_slider_body_defaults['layout'];

                if (!in_array($layout, $h_slider_body_allowed_layouts, true)) {
                    $layout = (string) $h_slider_body_defaults['layout'];
                }

                $image_file = isset($slide['image_file']) ? ltrim((string) $slide['image_file'], '/') : '';
                $image_file_tablet = isset($slide['image_file_tablet']) ? ltrim((string) $slide['image_file_tablet'], '/') : '';
                $image_file_mobile = isset($slide['image_file_mobile']) ? ltrim((string) $slide['image_file_mobile'], '/') : '';

                $title = isset($slide['title']) ? (string) $slide['title'] : (string) $h_slider_body_defaults['title'];
                $eyebrow = isset($slide['eyebrow']) ? (string) $slide['eyebrow'] : (string) $h_slider_body_defaults['eyebrow'];
                $subtitle = isset($slide['subtitle']) ? (string) $slide['subtitle'] : (string) $h_slider_body_defaults['subtitle'];
                $description = isset($slide['description']) ? (string) $slide['description'] : (string) $h_slider_body_defaults['description'];
                $title_mobile = isset($slide['title_mobile']) ? (string) $slide['title_mobile'] : (string) $h_slider_body_defaults['title_mobile'];
                $eyebrow_mobile = isset($slide['eyebrow_mobile']) ? (string) $slide['eyebrow_mobile'] : (string) $h_slider_body_defaults['eyebrow_mobile'];
                $subtitle_mobile = isset($slide['subtitle_mobile']) ? (string) $slide['subtitle_mobile'] : (string) $h_slider_body_defaults['subtitle_mobile'];

                if ($image_file_mobile !== '') {
                    $image_mobile = $h_slider_body_images_mobile_base_uri . $image_file_mobile;
                } elseif ($image_file_tablet !== '') {
                    $image_mobile = $h_slider_body_images_tablet_base_uri . $image_file_tablet;
                } elseif ($image_file !== '') {
                    $image_mobile = $h_slider_body_images_base_uri . $image_file;
                } else {
                    $image_mobile = '';
                }

                return [
                    'layout' => $layout,
                    'title' => $title,
                    'title_mobile' => $title_mobile !== '' ? $title_mobile : $title,
                    'eyebrow' => $eyebrow,
                    'eyebrow_mobile' => $eyebrow_mobile !== '' ? $eyebrow_mobile : $eyebrow,
                    'subtitle' => $subtitle,
                    'subtitle_mobile' => $subtitle_mobile !== '' ? $subtitle_mobile : $subtitle,
                    'description' => $description,
                    'button_primary_text' => isset($slide['button_primary_text']) ? (string) $slide['button_primary_text'] : (string) $h_slider_body_defaults['button_primary_text'],
                    'button_primary_link' => isset($slide['button_primary_link']) ? (string) $slide['button_primary_link'] : (string) $h_slider_body_defaults['button_primary_link'],
                    'button_secondary_text' => isset($slide['button_secondary_text']) ? (string) $slide['button_secondary_text'] : (string) $h_slider_body_defaults['button_secondary_text'],
                    'button_secondary_link' => isset($slide['button_secondary_link']) ? (string) $slide['button_secondary_link'] : (string) $h_slider_body_defaults['button_secondary_link'],
                    'image' => $image_file !== '' ? $h_slider_body_images_base_uri . $image_file : '',
                    'image_tablet' => $image_file_tablet !== '' ? $h_slider_body_images_tablet_base_uri . $image_file_tablet : '',
                    'image_mobile' => $image_mobile,
                ];
            };

            $h_slider_body_data = array_map($build_h_slider_body_slide, $h_slider_body_data_source);

            get_template_part(
                'template-parts/components/slider-horizontal-body',
                null,
                [
                    'slides_data' => $h_slider_body_data,
                    'slider_id' => 'h-slider-body-home',
                    'mode' => 'normal',
                ]
            );
            ?>
            <!-- Sección COM03 - Plus Control -->
            <section class="plus-control-section" data-header-theme="dark">
                <div class="container">
                    <div class="plus-control-section__header">
                        <h2 class="plus-control-section__title">Y hablando de premium, tres opciones más.</h2>
                        <p class="plus-control-section__subtitle">Opciones PLUS en control, silencio y seguridad.</p>
                    </div>

                    <div class="plus-control-section__grid">
                        <?php
                        get_template_part('template-parts/components/COM03-plus-control', null, [
                            'title' => 'Plus Control',
                            'description' => 'Solución domótica que te da el mando de la ventana: ventilación, apertura y persianas desde una app o desde un pulsador integrado. Incluye versiones avanzadas con detección de obstáculos para que todo funcione como debe.',
                            'link_text' => 'LEER MÁS',
                            'link_url' => '#',
                            'is_expanded' => false
                        ]);

                        get_template_part('template-parts/components/COM03-plus-control', null, [
                            'title' => 'Plus Urban',
                            'description' => 'Urban convierte tu hogar en un espacio mucho más silencioso. Su sistema de persiana y acristalamiento optimizado reduce al máximo el ruido exterior y permite vivir en la ciudad sin vivir con el ruido de la ciudad.',
                            'link_text' => 'LEER MÁS',
                            'link_url' => '#',
                            'is_expanded' => false
                        ]);

                        get_template_part('template-parts/components/COM03-plus-control', null, [
                            'title' => 'Plus Secure',
                            'description' => 'Secure blinda lo que más valoras con una protección que va un paso más allá. Refuerza el vidrio, optimiza los cierres y convierte la ventana en una barrera discreta, elegante e invisible: seguridad de alto nivel que no se ve, pero se siente.',
                            'link_text' => 'LEER MÁS',
                            'link_url' => '#',
                            'is_expanded' => false
                        ]);
                        ?>
                    </div>
                </div>
            </section>

            <!-- Sección Testimonios -->
            <section class="testimonials-section" data-header-theme="dark">
                <div class="container">
                    <div class="testimonials-section__header">
                        <?php
                        get_template_part('template-parts/elementos/encabezado-seccion', null, [
                            'title' => 'El silencio es lo nuestro. La voz, tuya.',
                            'class_name' => 'testimonials-section__heading',
                            'title_max_width' => '692px',
                            'title_max_width_tablet' => '438px',
                            'title_max_width_mobile' => '100%',
                        ]);
                        ?>
                    </div>
                    <!-- Grid (tablet/desktop): direct children are grid items -->
                    <div class="testimonials-section__grid">
                        <?php
                        echo '<div class="testimonials-grid-item">';
                        get_template_part('template-parts/components/COM04-testimonial-card', null, [
                            'rating' => 4.5,
                            'title' => 'Trato exquisito y empresa profesional',
                            'description' => 'En Winduu fabricamos e instalam...',
                            'author' => 'José Pérez',
                            'date' => '5 de enero de 2026'
                        ]);
                        echo '</div>';
                        echo '<div class="testimonials-grid-item">';
                        get_template_part('template-parts/components/COM04-testimonial-card', null, [
                            'rating' => 5,
                            'title' => 'Muy contentos con el resultado',
                            'description' => 'Profesionales de principio a fin...',
                            'author' => 'María González',
                            'date' => '12 de diciembre de 2025'
                        ]);
                        echo '</div>';
                        echo '<div class="testimonials-grid-item">';
                        get_template_part('template-parts/components/COM04-testimonial-card', null, [
                            'rating' => 5,
                            'title' => 'Recomendable 100%',
                            'description' => 'Calidad y servicio excepcional...',
                            'author' => 'Carlos Martínez',
                            'date' => '28 de noviembre de 2025'
                        ]);
                        echo '</div>';
                        echo '<div class="testimonials-grid-item">';
                        get_template_part('template-parts/components/COM04-testimonial-card', null, [
                            'rating' => 4,
                            'title' => 'Atención rápida y personalizada',
                            'description' => 'El equipo resolvió todas mis dudas y la instalación fue impecable. Muy recomendados.',
                            'author' => 'Lucía Fernández',
                            'date' => '10 de octubre de 2025'
                        ]);
                        echo '</div>';
                        ?>
                    </div>

                    <!-- Swiper (mobile only) -->
                    <div class="testimonials-section__swiper swiper" style="display:none;">
                        <div class="swiper-wrapper">
                            <?php
                            echo '<div class="testimonials-swiper-slide swiper-slide">';
                            get_template_part('template-parts/components/COM04-testimonial-card', null, [
                                'rating' => 4.5,
                                'title' => 'Trato exquisito y empresa profesional',
                                'description' => 'En Winduu fabricamos e instalam...',
                                'author' => 'José Pérez',
                                'date' => '5 de enero de 2026'
                            ]);
                            echo '</div>';
                            echo '<div class="testimonials-swiper-slide swiper-slide">';
                            get_template_part('template-parts/components/COM04-testimonial-card', null, [
                                'rating' => 5,
                                'title' => 'Muy contentos con el resultado',
                                'description' => 'Profesionales de principio a fin...',
                                'author' => 'María González',
                                'date' => '12 de diciembre de 2025'
                            ]);
                            echo '</div>';
                            echo '<div class="testimonials-swiper-slide swiper-slide">';
                            get_template_part('template-parts/components/COM04-testimonial-card', null, [
                                'rating' => 5,
                                'title' => 'Recomendable 100%',
                                'description' => 'Calidad y servicio excepcional...',
                                'author' => 'Carlos Martínez',
                                'date' => '28 de noviembre de 2025'
                            ]);
                            echo '</div>';
                            echo '<div class="testimonials-swiper-slide swiper-slide">';
                            get_template_part('template-parts/components/COM04-testimonial-card', null, [
                                'rating' => 4,
                                'title' => 'Atención rápida y personalizada',
                                'description' => 'El equipo resolvió todas mis dudas y la instalación fue impecable. Muy recomendados.',
                                'author' => 'Lucía Fernández',
                                'date' => '10 de octubre de 2025'
                            ]);
                            echo '</div>';
                            ?>
                        </div>
                    </div>
                </div>
            </section>

            <?php
                get_template_part('template-parts/components/COM07-store-slider');
            ?>

            <section class="cajas-ventajas-home" data-header-theme="dark">
                <div class="container">
                    <div class="cajas-ventajas-home__header">
                        <h2 class="cajas-ventajas-home__title">¿Que ventajas ofrecemos<br>a los instaladores?</h2>
                        <p class="cajas-ventajas-home__intro">
                            En Winduu hacemos que tu trabajo en obra sea más fácil. Hacemos que los pedidos sean
                            claros, que los plazos se cumplan y que la instalación no dependa de improvisaciones.
                        </p>
                    </div>

                    <div class="cajas-ventajas-home__layout">
                        <div class="cajas-ventajas-home__grid">
                            <button class="cajas-ventajas-home__card is-active" type="button"
                                data-title="Listas para instalar"
                                data-text="Ofrecemos ventanas totalmente acabadas para facilitar tu forma de trabajar. Tú eliges el método y nosotros garantizamos la precisión."
                                data-detail="Sabemos que cada instalador tiene su propio método. En Winduu te suministramos las ventanas listas para que las integres en tu proceso sin modificar tu forma de trabajar.">
                                <span class="cajas-ventajas-home__icon" aria-hidden="true"><svg width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 17.8547L4.812 19.6667L9.34133 13.7773" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M3 7.85468L4.812 9.66668L9.34133 3.77734" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13 7H21.6667" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13 17H21.6667" stroke="currentColor" stroke-width="1.5"
                                            strokeß-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                </span>
                                <h3 class="cajas-ventajas-home__card-title">Listas para instalar</h3>
                                <p class="cajas-ventajas-home__card-text">Ofrecemos ventanas totalmente acabadas para
                                    facilitar tu forma de trabajar. Tú eliges el método y nosotros garantizamos la
                                    precisión.</p>
                            </button>
                            <div class="cajas-ventajas-home__detail_movil" data-title="Listas para instalar">
                                <p class="cajas-ventajas-home__detail-text"></p>
                            </div>
                            <button class="cajas-ventajas-home__card" type="button" data-title="Plazos rápidos"
                                data-text="Presupuestos en 24–48 horas y fabricación ágil gracias a una planta altamente automatizada. Menos espera, más obra resuelta."
                                data-detail="Lorem ipsum dolor sit amet, consectetur adipiscing elit. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris.">
                                <span class="cajas-ventajas-home__icon" aria-hidden="true"><svg width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_622_2488)">
                                            <path
                                                d="M15.771 20.2263C14.8323 20.2263 13.8936 19.8689 13.179 19.1543L8.61764 14.5916C7.9243 13.8996 7.54297 12.9796 7.54297 11.9996C7.54297 11.0196 7.9243 10.0996 8.61764 9.4076L13.179 4.84494C14.6083 3.41694 16.935 3.4156 18.3643 4.84494L22.9256 9.4076C23.619 10.0996 24.0003 11.0196 24.0003 11.9996C24.0003 12.9796 23.619 13.8996 22.9256 14.5916L18.3643 19.1543C17.6496 19.8689 16.711 20.2263 15.771 20.2263Z"
                                                fill="currentColor" />
                                            <path
                                                d="M5.33333 13H1C0.448 13 0 12.552 0 12C0 11.448 0.448 11 1 11H5.33333C5.88533 11 6.33333 11.448 6.33333 12C6.33333 12.552 5.88533 13 5.33333 13Z"
                                                fill="currentColor" />
                                            <path
                                                d="M6.99967 8.66602H4.33301C3.78101 8.66602 3.33301 8.21802 3.33301 7.66602C3.33301 7.11402 3.78101 6.66602 4.33301 6.66602H6.99967C7.55167 6.99967 7.99967 7.11402 7.99967 7.66602C7.99967 8.21802 7.55167 8.66602 6.99967 8.66602Z"
                                                fill="currentColor" />
                                            <path
                                                d="M6.99967 17.333H4.33301C3.78101 17.333 3.33301 16.885 3.33301 16.333C3.33301 15.781 3.78101 15.333 4.33301 15.333H6.99967C7.55167 15.333 7.99967 15.781 7.99967 16.333C7.99967 16.885 7.55167 17.333 6.99967 17.333Z"
                                                fill="currentColor" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_622_2488">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                                <h3 class="cajas-ventajas-home__card-title">Plazos rápidos</h3>
                                <p class="cajas-ventajas-home__card-text">Presupuestos en 24–48 horas y fabricación ágil
                                    gracias a una planta altamente automatizada. Menos espera, más obra resuelta.
                                </p>
                            </button>
                            <div class="cajas-ventajas-home__detail_movil" data-title="Plazos rápidos">
                                <p class="cajas-ventajas-home__detail-text"></p>
                            </div>
                            <button class="cajas-ventajas-home__card" type="button" data-title="Con o sin instalación"
                                data-text="Si lo necesitas, podemos asumir la instalación. Si prefieres hacerlo tú, tendrás nuestro soporte técnico en cada paso."
                                data-detail="Lorem ipsum dolor sit amet, consectetur adipiscing elit. Duis aute irure dolor in reprehenderit in voluptate velit esse.">
                                <span class="cajas-ventajas-home__icon" aria-hidden="true"><svg width="19" height="21"
                                        viewBox="0 0 19 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M16.84 3.77967L11.1733 0.493C10.0373 -0.164333 8.62933 -0.164333 7.49333 0.493L1.82667 3.77967C0.7 4.433 0 5.649 0 6.95033V13.545C0 14.8477 0.7 16.0623 1.82667 16.717L7.49333 20.0037C8.06133 20.333 8.69733 20.497 9.33333 20.497C9.96933 20.497 10.6053 20.3317 11.1733 20.0037L16.84 16.717C17.9667 16.0637 18.6667 14.8477 18.6667 13.5463V6.95167C18.6667 5.649 17.9667 4.43433 16.84 3.77967ZM9.33333 13.249C7.676 13.249 6.33333 11.9063 6.33333 10.249C6.33333 8.59167 7.676 7.249 9.33333 7.249C10.9907 7.249 12.3333 8.59167 12.3333 10.249C12.3333 11.9063 10.9907 13.249 9.33333 13.249Z"
                                            fill="currentColor" />
                                    </svg>
                                </span>
                                <h3 class="cajas-ventajas-home__card-title">Con o sin instalación</h3>
                                <p class="cajas-ventajas-home__card-text">Si lo necesitas, podemos asumir la
                                    instalación. Si prefieres hacerlo tú, tendrás nuestro soporte técnico en cada paso.
                                </p>
                            </button>
                            <div class="cajas-ventajas-home__detail_movil" data-title="Con o sin instalación">
                                <p class="cajas-ventajas-home__detail-text"></p>
                            </div>
                            <button class="cajas-ventajas-home__card" type="button" data-title="Distribución"
                                data-text="Entregamos a pie de obra en toda la península, con embalaje seguro y controlado para evitar sorpresas al abrir."
                                data-detail="Lorem ipsum dolor sit amet, consectetur adipiscing elit. Excepteur sint occaecat cupidatat non proident.">
                                <span class="cajas-ventajas-home__icon" aria-hidden="true"><svg width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <g clip-path="url(#clip0_622_2505)">
                                            <path
                                                d="M23.6293 11.463L21.2347 7.73899C20.804 7.06833 20.0693 6.66699 19.272 6.66699H17.3333V6.33366C17.3333 4.31099 15.6893 2.66699 13.6667 2.66699H3.66667C1.644 2.66699 0 4.31099 0 6.33366V15.667C0 17.6897 1.644 19.3337 3.66667 19.3337H3.77467C3.71067 19.1217 3.66667 18.9003 3.66667 18.667C3.66667 17.3777 4.712 16.3337 6 16.3337C7.288 16.3337 8.33333 17.3777 8.33333 18.667C8.33333 18.9003 8.288 19.1217 8.22533 19.3337H14.1093C14.0453 19.1217 14.0013 18.9003 14.0013 18.667C14.0013 17.3777 15.0467 16.3337 16.3347 16.3337C17.6227 16.3337 18.668 17.3777 18.668 18.667C18.668 18.9003 18.6227 19.1217 18.56 19.3337H20.3347C22.3573 19.3337 24.0013 17.6897 24.0013 15.667V12.7257C24.0013 12.2777 23.872 11.8403 23.6293 11.463ZM17.3333 11.3337V8.66699H19.272C19.3853 8.66699 19.4907 8.72432 19.552 8.82032L21.168 11.3337H17.3333Z"
                                                fill="currentColor" />
                                            <path
                                                d="M6.00033 22.0007C4.16299 22.0007 2.66699 20.5047 2.66699 18.6673C2.66699 16.83 4.16299 15.334 6.00033 15.334C7.83766 15.334 9.33366 16.83 9.33366 18.6673C9.33366 20.5047 7.83766 22.0007 6.00033 22.0007ZM6.00033 17.334C5.26566 17.334 4.66699 17.9327 4.66699 18.6673C4.66699 19.402 5.26566 20.0007 6.00033 20.0007C6.73499 20.0007 7.33366 19.402 7.33366 18.6673C7.33366 17.9327 6.73499 17.334 6.00033 17.334Z"
                                                fill="currentColor" />
                                            <path
                                                d="M16.3333 22.0007C14.496 22.0007 13 20.5047 13 18.6673C13 16.83 14.496 15.334 16.3333 15.334C18.1707 15.334 19.6667 16.83 19.6667 18.6673C19.6667 20.5047 18.1707 22.0007 16.3333 22.0007ZM16.3333 17.334C15.5987 17.334 15 17.9327 15 18.6673C15 19.402 15.5987 20.0007 16.3333 20.0007C17.068 20.0007 17.6667 19.402 17.6667 18.6673C17.6667 17.9327 17.068 17.334 16.3333 17.334Z"
                                                fill="currentColor" />
                                        </g>
                                        <defs>
                                            <clipPath id="clip0_622_2505">
                                                <rect width="24" height="24" fill="white" />
                                            </clipPath>
                                        </defs>
                                    </svg>
                                </span>
                                <h3 class="cajas-ventajas-home__card-title">Distribución</h3>
                                <p class="cajas-ventajas-home__card-text">Entregamos a pie de obra en toda la península,
                                    con embalaje seguro y controlado para evitar sorpresas al abrir.</p>
                            </button>
                            <div class="cajas-ventajas-home__detail_movil" data-title="Distribución">
                                <p class="cajas-ventajas-home__detail-text"></p>
                            </div>
                        </div>

                        <div class="cajas-ventajas-home__detail">
                            <div class="cajas-ventajas-home__detail-head">
                                <span class="cajas-ventajas-home__detail-icon" aria-hidden="true"></span>
                                <div class="cajas-ventajas-home__detail-tag">Listas para instalar</div>
                            </div>
                            <p class="cajas-ventajas-home__detail-text">
                                Sabemos que cada instalador tiene su propio método. En Winduu te suministramos las
                                ventanas listas para que las integres en tu proceso sin modificar tu forma de trabajar.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="com-metrics" data-header-theme="dark">
                <div class="container">
                    <div class="com-metrics__grid">
                        <div class="com-metrics__item">
                            <div class="com-metrics__value" data-count="160">0</div>
                            <p class="com-metrics__label">Países distribuidos en los 5 continentes</p>
                        </div>
                        <div class="com-metrics__item">
                            <div class="com-metrics__value" data-count="500" data-suffix=" km">0</div>
                            <p class="com-metrics__label">Vidrio flotado producido cada día</p>
                        </div>
                        <div class="com-metrics__item">
                            <div class="com-metrics__value" data-count="24">0</div>
                            <p class="com-metrics__label">Líneas de vidrio float en todo el mundo</p>
                        </div>
                    </div>
                </div>
            </section>

            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'home-hero',
                'display_origen' => 'Home',
            ]); ?>
            <div class="container">
                <?php
                get_template_part('template-parts/components/COM12-blog-cards', null, [
                    'count' => 3,
                    'title' => 'Novedades Winduu<br>que ven la luz',
                ]); ?>
            </div>
        </main>

        <!-- =========================================================
             FOOTER CONTENT
        ========================================================== -->
        <?php get_template_part('template-parts/footer-content'); ?>
    </div><!-- .js-main-content -->
</div><!-- .site-content -->

<?php get_template_part('template-parts/components/popup/modal-plus-control'); ?>
<?php get_template_part('template-parts/components/modal-testimonial'); ?>

</div>
</div>

<?php
/* =========================================================
   FOOTER
========================================================= */
get_footer('minimal');
?>
