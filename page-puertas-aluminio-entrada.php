<?php
/**
 * Template Name: Puertas de Entrada Aluminio 
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title' => 'Puerta de entrada<br>de aluminio WPEA',
            'description' => 'Una puerta de entrada que deja pasar la luz sin renunciar a la seguridad. Diseño limpio, proporciones equilibradas y la presencia justa para acompañar la arquitectura desde el primer gesto.',
            'image' => get_template_directory_uri() . '/assets/images/bg-practicable-slide_1.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_primary_bg_color' => '#6E7894',
            'button_primary_bg_color_hover' => '#38425C',
            'button_secondary_text_color_hover' => '#6E7894',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'scroll_down_text' => 'Scroll Down',
        ],
        [
            'title' => 'Puerta de entrada<br>de aluminio WPEA',
            'description' => 'Pensada para viviendas unifamiliares, edificios residenciales o proyectos comerciales donde la entrada debe ser luminosa, segura y bien resuelta a nivel técnico.',
            'image' => get_template_directory_uri() . '/assets/images/bg-practicable-slide_2.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_primary_bg_color' => '#6E7894',
            'button_primary_bg_color_hover' => '#38425C',
            'button_secondary_text_color_hover' => '#6E7894',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'scroll_down_text' => 'Scroll Down',
        ],
        [
            'title' => 'Puerta de entrada<br>de aluminio WPEA',
            'description' => 'Fabricada en aluminio de alta calidad de 1,5 mm, con diseño multicámara y rotura de puente térmico en poliamida HiTech. Una estructura sólida que aporta rigidez, aislamiento y un funcionamiento fiable en el día a día.',
            'image' => get_template_directory_uri() . '/assets/images/bg-practicable-slide_3.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_primary_bg_color' => '#6E7894',
            'button_primary_bg_color_hover' => '#38425C',
            'button_secondary_text_color_hover' => '#6E7894',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'scroll_down_text' => 'Scroll Down',
        ],
        [
            'title' => 'Puerta de entrada<br>de aluminio WPEA',
            'description' => 'Un sistema versátil que admite acristalamientos fijos laterales o superiores, apertura interior o exterior y configuraciones de una o dos hojas. Se adapta al acceso, no al revés.',
            'image' => get_template_directory_uri() . '/assets/images/bg-practicable-slide_4.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_bg_color' => '#6E7894',
            'button_primary_bg_color_hover' => '#38425C',
            'button_secondary_text_color_hover' => '#6E7894',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'scroll_down_text' => 'Scroll Down',
        ],
    ];

    get_template_part('template-parts/components/slider-vertical', null, [
        'slides_data' => $slides_data,
        'slider_id' => 'practicable-pro-slider'
    ]);
    ?>
    <?php get_template_part('template-parts/components/COM14-modal-solicitar-catalogo', null, ['id' => 'ventanaspracticablesdealuminio']); ?>
    <?php get_template_part('template-parts/components/modal-testimonial'); ?>

    <div class="js-main-content v-slider__target-content">

        <main class="page-main">
            <?php
            get_template_part('template-parts/components/COM15_Header_Productos', null, [
                'title' => 'Puerta de Aluminio',
                'header_theme' => 'dark',
                'top_buttons' => [
                    [
                        'label' => 'Catálogo',
                        'url' => '#',
                        'variant' => 'dark',
                        'modal' => true,
                        'modal_target' => 'ventanaspracticablesdealuminio',
                        'file_target' => 'catalogo-wvpa-pro',
                    ],
                    [
                        'label' => 'Tiendas',
                        'template' => 'page-nuestras-tiendas.php',
                        'variant' => 'gray',
                    ],
                ],
                'discover' => [
                    'label' => 'Descubrir',
                    'template' => 'page-puertas-de-aluminio.php',

                ],
                'nav_links' => [
                    [
                        'label' => 'Puerta Pro de Aluminio',
                        'template' => 'page-puertas-aluminio-entrada-pro.php',

                    ],
                    [
                        'label' => 'Puerta de PVC',
                        'template' => 'page-puertas-pvc-entrada.php',
                    ],

                ],
            ]);
            ?>
            <div class="espacio-arriba-producto-movil" data-header-theme="dark"></div>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>

            <?php
            $com16_views = [
                [
                    'id' => 'exterior',
                    'label' => 'Exterior',
                    'image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 45,
                            'title' => 'Aislamiento exterior',
                            'description' => 'Perfil optimizado para reducir pérdidas energéticas y mejorar el confort en fachada.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 52,
                            'y' => 49,
                            'title' => 'Herraje de seguridad',
                            'description' => 'Cierre multipunto de alto rendimiento para una apertura precisa y mayor protección.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 60,
                            'y' => 56,
                            'title' => 'Juntas de estanqueidad',
                            'description' => 'Sistema perimetral diseñado para maximizar estanqueidad frente a agua y viento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio.webp',
                        ],
                    ],
                ],
                [
                    'id' => 'interior',
                    'label' => 'Interior',
                    'image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 43.5,
                            'x_mobile' => 32,
                            'y_mobile' => 19,
                            'title' => 'Detalle 1',
                            'description' => 'Opciones de cerradura en 1 o 3 puntos, con accionamiento manual, automático o electromecánico. Seguridad bien resuelta, acompañada de una manilla ergonómica de diseño exclusivo.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 50.5,
                            'y' => 44.7,
                            'x_mobile' => 52,
                            'y_mobile' => 21,
                            'title' => 'Detalle 2',
                            'description' => 'Solera de estanqueidad reducida de solo 15 mm. Facilita un paso cómodo y continuo, sin renunciar a la protección frente a lluvia y aire.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 56,
                            'y' => 51,
                            'x_mobile' => 61,
                            'y_mobile' => 33,
                            'title' => 'Detalle 3',
                            'description' => 'Posibilidad de integrar control de acceso mediante huella dactilar, teclado numérico o portero eléctrico. La entrada se adapta a cómo quieres acceder.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 4,
                            'x' => 48,
                            'y' => 56,
                            'x_mobile' => 46,
                            'y_mobile' => 35,
                            'title' => 'Detalle 4',
                            'description' => 'Junquillos y resaltes interiores configurables que aportan volumen y carácter al diseño. Desde una estética más clásica hasta una lectura claramente contemporánea.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 5,
                            'x' => 40,
                            'y' => 65,
                            'x_mobile' => 33,
                            'y_mobile' => 56,
                            'title' => 'Detalle 5',
                            'description' => 'Opciones de acristalamiento con vidrios de seguridad laminados, decorativos o mateados, según el nivel de privacidad, protección o estilo que requiera el proyecto.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 6,
                            'x' => 60,
                            'y' => 65,
                            'x_mobile' => 67,
                            'y_mobile' => 48,
                            'title' => 'Detalle 6',
                            'description' => 'Amplia gama de tiradores exteriores para terminar de definir el carácter de la puerta desde el primer contacto.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.png',
                        ],
                    ],
                ],
            ];

            get_template_part('template-parts/components/COM16_producto-detalle-imagen', null, [
                'title' => 'Descubre nuestra puerta',
                'views' => $com16_views,
                'default_view' => 'interior',
                'mobile_breakpoint' => 768,
            ]);
            ?>

            <?php
            $com19_items = [
                ['label' => 'Apertura máxima', 'value' => '1,2 W/m²K'],
                ['label' => 'Número de hojas', 'value' => '4'],
                ['label' => 'Protección térmica', 'value' => 'C5'],
                ['label' => 'Seguridad de serie', 'value' => 'E2100'],
                ['label' => 'Seguridad con opción secure', 'value' => '40db'],
                ['label' => 'Protección acústica de serie', 'value' => '100 kg/hoja'],
                ['label' => 'Protección acústica con opción secure', 'value' => 'hasta 30mm'],
                ['label' => 'Peso máximo de la hoja', 'value' => '10 kg'],
                ['label' => 'Espesor del vidrio', 'value' => '3cm'],
            ];

            get_template_part('template-parts/components/COM18_opciones_plus', null, [
                'title' => 'Con opciones PLUS',
                'header_theme' => 'dark',
                'description' => 'Cuando el contexto lo requiere, las tres opciones PLUS permiten llevar la puerta un paso más allá en seguridad, confort acústico y control.',
                'com19_title' => 'Detalles técnicos',
                'active_index' => 0, // 0 o vacío: ninguna activa al inicio
                'items' => [
                    [
                        'title' => 'Standard',
                        'excerpt' => 'Opción estándar de altísima calidad de serie',
                        'details' => 'Detalle adicional de Standard',
                        'tech_values' => $com19_items
                    ],
                    [
                        'title' => 'Plus Control',
                        'excerpt' => 'Opción premium en estanqueidad y confort térmico',
                        'details' => 'Equivalente en eficiencia térmica a las ventanas de madera y PVC',
                        'tech_values' => $com19_items
                    ],
                    [
                        'title' => 'Plus Secure',
                        'excerpt' => 'Opción premium en seguridad / sistema anti intrusión',
                        'details' => 'Detalle adicional de Plus Secure',
                        'tech_values' => $com19_items
                    ],
                ],
            ]);
            ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <?php
            get_template_part('template-parts/components/COM20-Banner-Producto-Negro', null, [
                'text' => 'Conoce al detalle la puerta de entrada de aluminio <strong>WPEA</strong>',
                'primary_text' => 'Descargar catálogo',
                'primary_bg_color' => '#6E7894',
                'primary_bg_color_hover' => '#38425C',
                'primary_modal_id' => 'ventanaspracticablesdealuminio',
                'primary_modal_system' => 'com14',
                'primary_file_target' => 'catalogo-wvpa-pro',
                'secondary_text' => 'Solicitar presupuesto',
                'secondary_template' => 'page-presupuesto.php',
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <section class="puertas-entrada-personaliza" data-header-theme="dark">
                <div class="container">
                    <?php
                    get_template_part('template-parts/elementos/encabezado-seccion', null, [
                        'title' => 'Personaliza tu puerta',
                        'subtitle' => 'Disponible con acristalamiento o con panel decorativo. Cada composición define el carácter de tu puerta y se adapta a las necesidades térmicas, acústicas y de seguridad de cada proyecto.',
                    ]);
                    ?>

                    <div class="puertas-entrada-personaliza__grid">
                        <article class="puertas-entrada-personaliza__card">
                            <span class="puertas-entrada-personaliza__tag">ACRISTALADA</span>
                            <img class="puertas-entrada-personaliza__image"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/acristalada.webp'); ?>"
                                alt="Puerta acristalada">
                        </article>

                        <article class="puertas-entrada-personaliza__card">
                            <span class="puertas-entrada-personaliza__tag">PANELADA</span>
                            <img class="puertas-entrada-personaliza__image"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/panelada.webp'); ?>"
                                alt="Puerta panelada">
                        </article>
                    </div>
                </div>
            </section>

            <?php
            get_template_part('template-parts/components/COM10-color-showcase', null, [
                'color' => '#C1F945',
                'title' => 'Asómate a una amplia gama de colores',
                'intro' => 'Una gama amplia de hasta 50 colores y acabados, como son lacados texturados, mates, anodizados y efecto madera, con opción bicolor para diferenciar interior y exterior.
',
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

            <?php
            get_template_part('template-parts/components/COM25-product-showcase', null, [
                'name' => 'Manillas',
                'intro' => 'Diseñamos manillas que no solo son bellas, sino cómodas y funcionales, en armonía con tu espacio.
',
                'color_tags' => [
                    ['name' => 'Blanco', 'slug' => 'blanco', 'hex' => '#FFFFFF', 'text_black' => true, 'has_border' => true],
                    ['name' => 'Negro', 'slug' => 'negro', 'hex' => '#000000', 'text_black' => false],
                    ['name' => 'Plata', 'slug' => 'plata', 'hex' => '#C0C0C0', 'text_black' => false],
                    ['name' => 'Acero', 'slug' => 'acero', 'hex' => '#BCC3C8', 'text_black' => false],
                ],
                'products' => [
                    [
                        'name' => 'Manilla Recta',
                        'images' => [
                            'blanco' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-recta.png',
                                'badge_dark' => false
                            ],
                            'negro' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-recta.png',
                                'badge_dark' => false
                            ],
                            'plata' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-recta.png',
                                'badge_dark' => true
                            ],
                        ]
                    ]

                ]
            ]);
            ?>

            <?php
            get_template_part('template-parts/components/COM23-Aperturas', null, [
                'title' => 'Aperturas',
                'items' => [
                    [
                        'title' => '1 hoja',
                        'image' => get_template_directory_uri() . '/assets/images/1-hoja-corredera.webp',
                        'image_alt' => 'Apertura fija',
                    ],
                    [
                        'title' => '2 hojas',
                        'image' => get_template_directory_uri() . '/assets/images/2-hojas-corredera.webp',
                        'image_alt' => 'Apertura practicable',
                    ]
                ],
            ]);
            ?>

            <?php
            get_template_part('template-parts/components/COM24-Glosario', null, [
                'title' => 'Glosario',
                'term_label' => 'Termino',
                'definition_label' => 'Definicion',
                'open_first_mobile' => false,
                'items' => [
                    [
                        'term' => 'Rotura de puente térmico',
                        'definition' => 'La rotura de puente térmico separa el aluminio interior del exterior mediante un material aislante.
En una puerta, este sistema es clave para evitar pérdidas de temperatura, mejorar el confort interior y eliminar sensaciones de frío o calor al contacto.',
                    ],
                    [
                        'term' => 'Sistema multicámara',
                        'definition' => 'El perfil incorpora varias cámaras interiores que refuerzan el aislamiento térmico y acústico.
Este diseño mejora el comportamiento de la puerta frente al exterior y contribuye a una sensación de solidez y estabilidad constante.',
                    ],
                    [
                        'term' => 'Solera de estanqueidad',
                        'definition' => 'La solera es la pieza inferior por donde se produce el paso.
Una solera de estanqueidad reducida permite un acceso más cómodo, sin obstáculos visuales, manteniendo una protección eficaz frente al aire y la lluvia.',
                    ],
                    [
                        'term' => 'Acristalamiento de seguridad',
                        'definition' => 'El vidrio no solo deja pasar la luz, también protege.
Los acristalamientos de seguridad laminados refuerzan la resistencia de la puerta y aportan tranquilidad sin renunciar a luminosidad ni diseño.',
                    ],
                ],
            ]);
            ?>
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'aluminio-puerta',
                'display_origen' => 'Aluminio Puerta',
                'producto' => 'Aluminio Puerta',

            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>

            <?php
            get_template_part('template-parts/components/COM20-Banner-Producto-Negro', null, [
                'text' => '<strong>¿Tienes dudas?</strong> Acércate a una de nuestras tiendas Winduu y déjate asesorar por nuestros expertos.',
                'primary_text' => 'Tiendas',
                'primary_bg_color' => '#6E7894',
                'primary_bg_color_hover' => '#38425C',
                'primary_template' => 'page-nuestras-tiendas.php',
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>

            <section class="testimonials-section testimonials-section--three-columns" data-header-theme="dark">
                <div class="container">
                    <div class="testimonials-section__header">
                        <?php
                        get_template_part('template-parts/elementos/encabezado-seccion', null, [
                            'title' => 'Valoraciones de clientes',
                            'class_name' => 'testimonials-section__heading',
                            'title_max_width' => '692px',
                            'title_max_width_tablet' => '438px',
                            'title_max_width_mobile' => '100%',
                        ]);
                        ?>
                    </div>

                    <div class="testimonials-section__grid">
                        <?php
                        echo '<div class="testimonials-grid-item">';
                        get_template_part('template-parts/components/COM04-testimonial-card', null, [
                            'rating' => 5,
                            'title' => 'Trato exquisito y empresa profesional',
                            'description' => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores. Selecciona tu...',
                            'long_description' => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores. Selecciona tu solución ideal según aislamiento, diseño y seguridad para tu proyecto.',
                            'author' => 'JOSÉ PÉREZ',
                            'date' => '5 DE ENERO DE 2026',
                            'card_color' => '#F9F8F6',
                            'oscuro' => true,
                        ]);
                        echo '</div>';

                        echo '<div class="testimonials-grid-item">';
                        get_template_part('template-parts/components/COM04-testimonial-card', null, [
                            'rating' => 5,
                            'title' => 'Trato exquisito y empresa profesional',
                            'description' => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores. Selecciona tu...',
                            'long_description' => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores. Selecciona tu solución ideal según aislamiento, diseño y seguridad para tu proyecto.',
                            'author' => 'JOSÉ PÉREZ',
                            'date' => '5 DE ENERO DE 2026',
                            'card_color' => '#F9F8F6',
                            'oscuro' => true,
                        ]);
                        echo '</div>';

                        echo '<div class="testimonials-grid-item">';
                        get_template_part('template-parts/components/COM04-testimonial-card', null, [
                            'rating' => 5,
                            'title' => 'Trato exquisito y empresa profesional',
                            'description' => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores. Selecciona tu...',
                            'long_description' => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores. Selecciona tu solución ideal según aislamiento, diseño y seguridad para tu proyecto.',
                            'author' => 'JOSÉ PÉREZ',
                            'date' => '5 DE ENERO DE 2026',
                            'card_color' => '#F9F8F6',
                            'oscuro' => true,
                        ]);
                        echo '</div>';
                        ?>
                    </div>
                </div>
            </section>
            <section class="com-metrics" data-header-theme="dark">
                <div class="container">
                    <div class="com-metrics__grid">
                        <div class="com-metrics__item">
                            <div class="com-metrics__value" data-count="3000" data-suffix="+">0</div>
                            <p class="com-metrics__label">Ventanas practicables instaladas cada año</p>
                        </div>
                        <div class="com-metrics__item">
                            <div class="com-metrics__value" data-count="9.3" data-suffix="/10">0</div>
                            <p class="com-metrics__label">Valoración media de nuestros clientes</p>
                        </div>
                        <div class="com-metrics__item">
                            <div class="com-metrics__value" data-count="28">0</div>
                            <p class="com-metrics__label">Puntos de control de calidad verificados en cada ventana</p>
                        </div>
                    </div>
                </div>
            </section>
            <div class="container">
                <?php
                get_template_part('template-parts/components/COM12-blog-cards', null, [
                    'count' => 3,
                    'title' => 'Novedades Winduu<br>que ven la luz',
                ]); ?>
            </div>
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Antes de decidir',
                'subtitle' => 'Las dudas habituales antes de elegir una puerta acristalada o panelada.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Una puerta acristalada es igual de segura que una puerta ciega?',
                        'a' => 'Sí. El vidrio no resta seguridad cuando el sistema está bien diseñado. Esta puerta combina aluminio estructural, sistemas de cierre avanzados y vidrios de seguridad para ofrecer protección real.
'
                    ],
                    [
                        'q' => '¿Voy a perder aislamiento al incorporar vidrio en la puerta?',
                        'a' => 'No. El conjunto está pensado para mantener un buen aislamiento térmico y acústico, incluso con superficies acristaladas amplias.'
                    ],
                    [
                        'q' => '¿Es una buena opción como puerta principal?',
                        'a' => 'Sí. Está diseñada precisamente para accesos principales donde se busca equilibrio entre seguridad, luz natural y presencia arquitectónica.
'
                    ],
                    [
                        'q' => '¿Encaja solo en viviendas unifamiliares?',
                        'a' => 'No. Funciona igual de bien en edificios residenciales y proyectos comerciales que necesitan una puerta representativa y luminosa.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <div class="producto-especial">
                <?php
                get_template_part('template-parts/components/COM09-faq', null, [
                    'title' => 'Sobre esta puerta',
                    'subtitle' => 'Lo que conviene saber de la puerta de aluminio WPEA.',
                    'open_first' => true,
                    'items' => [
                        [
                            'q' => '¿Qué aporta el aluminio en este tipo de puerta?',
                            'a' => 'Aporta rigidez, estabilidad y una respuesta sólida con el paso del tiempo, incluso en puertas de grandes dimensiones.'
                        ],
                        [
                            'q' => '¿Qué opciones de apertura y configuración admite?',
                            'a' => 'Apertura interior o exterior, una o dos hojas, con posibilidad de laterales o fijos superiores acristalados.'
                        ],
                        [
                            'q' => '¿Se puede personalizar el nivel de privacidad del vidrio?',
                            'a' => 'Sí. Se pueden incorporar vidrios laminados, mateados, decorativos o de seguridad según el grado de privacidad deseado.'
                        ],
                        [
                            'q' => '¿Qué papel juega la solera de estanqueidad reducida?',
                            'a' => 'Permite un paso cómodo y sin obstáculos, manteniendo protección frente a lluvia, aire y viento.'
                        ],
                        [
                            'q' => '¿Puedo integrar sistemas de control de acceso?',
                            'a' => 'Sí. Es compatible con huella dactilar, teclado numérico o portero eléctrico.'
                        ]
                    ],
                ]); ?>
            </div>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Información técnica',
                'subtitle' => 'Para perfiles técnicos y profesionales.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué significa que incorpore sistema multicámara?',
                        'a' => 'Que el perfil está diseñado con cámaras internas que mejoran el aislamiento térmico y la estabilidad estructural.'
                    ],
                    [
                        'q' => '¿Qué aporta la rotura de puente térmico en poliamida HiTech?',
                        'a' => 'Reduce la transmisión térmica entre interior y exterior, mejorando el confort y evitando condensaciones.'
                    ],
                    [
                        'q' => '¿Qué tipo de cerraduras admite?',
                        'a' => 'Configuraciones de 1 o 3 puntos, con accionamiento manual, automático o electromecánico.'
                    ],
                    [
                        'q' => '¿Qué durabilidad tienen los acabados?',
                        'a' => 'Los acabados anodizados o lacados están preparados para resistir uso intensivo y exposición exterior sin degradarse.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>