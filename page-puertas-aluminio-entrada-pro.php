<?php
/**
 * Template Name: Puertas de Entrada Aluminio Pro
 * @package winduu
 */
/* Solicitar presupuesto */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title' => 'Puerta de entrada<br>de aluminio WPEA Pro',
            'description' => 'Puerta de entrada a medida con paneles monopanel de 80 mm de espesor y núcleos aislantes de alta densidad. Una solución pensada para ofrecer protección, aislamiento y una presencia sólida desde el primer vistazo.',
            'image' => get_template_directory_uri() . '/assets/images/bg-puertas-alum-slide_1.webp',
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
            'title' => 'Puerta de entrada<br>de aluminio WPEA Pro',
            'description' => 'Fabricada en aluminio de alta calidad de 1,5 mm, con sistema multicámara y rotura de puente térmico en poliamida HiTech. Una construcción precisa que aporta rigidez estructural y un aislamiento eficaz.',
            'image' => get_template_directory_uri() . '/assets/images/bg-puertas-alum-slide_2.webp',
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
            'title' => 'Puerta de entrada<br>de aluminio WPEA Pro',
            'description' => 'Indicada para proyectos residenciales o comerciales que buscan una puerta con imagen potente, altas prestaciones técnicas y un funcionamiento fiable sin mantenimiento continuo.',
            'image' => get_template_directory_uri() . '/assets/images/bg-puertas-alum-slide_3.webp',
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
            'title' => 'Puerta de entrada<br>de aluminio WPEA Pro',
            'description' => 'Las hojas monopanel de 80 mm, alineadas con el marco en el exterior, crean una fachada limpia y continua, con líneas puras y una estética contemporánea muy definida.',
            'image' => get_template_directory_uri() . '/assets/images/bg-puertas-alum-slide_4.webp',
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
                'title' => 'Puerta Pro de Aluminio',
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
                        'label' => 'Puerta de Aluminio',
                        'template' => 'page-puertas-aluminio-entrada.php',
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
                    'image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 45,
                            'title' => 'Aislamiento exterior',
                            'description' => 'Perfil optimizado para reducir pérdidas energéticas y mejorar el confort en fachada.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 52,
                            'y' => 49,
                            'title' => 'Herraje de seguridad',
                            'description' => 'Cierre multipunto de alto rendimiento para una apertura precisa y mayor protección.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 60,
                            'y' => 56,
                            'title' => 'Juntas de estanqueidad',
                            'description' => 'Sistema perimetral diseñado para maximizar estanqueidad frente a agua y viento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                    ],
                ],
                [
                    'id' => 'interior',
                    'label' => 'Interior',
                    'image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 43.5,
                            'x_mobile' => 32,
                            'y_mobile' => 19,
                            'title' => 'Detalle 1',
                            'description' => 'Herrajes de alta seguridad con hasta tres puntos de cierre y bisagras reforzadas, pensados para ofrecer un alto nivel de protección desde la propia estructura de la puerta.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 50.5,
                            'y' => 44.7,
                            'x_mobile' => 52,
                            'y_mobile' => 21,
                            'title' => 'Detalle 2',
                            'description' => 'Cerraduras de seguridad con pletina continua y ganchos de acero endurecido, combinadas con bisagras de doble gancho anti-palanca para una resistencia superior frente a intentos de intrusión.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 56,
                            'y' => 51,
                            'x_mobile' => 61,
                            'y_mobile' => 33,
                            'title' => 'Detalle 3',
                            'description' => 'Posibilidad de incorporar sistemas de control de acceso como huella dactilar, teclado numérico o portero eléctrico, integrados de forma discreta en la puerta.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 4,
                            'x' => 48,
                            'y' => 56,
                            'x_mobile' => 46,
                            'y_mobile' => 35,
                            'title' => 'Detalle 4',
                            'description' => 'Opciones de accionamiento manual, automático o electromecánico, junto a manillas ergonómicas de diseño exclusivo que refuerzan la experiencia de uso y el carácter de la puerta.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 5,
                            'x' => 40,
                            'y' => 65,
                            'x_mobile' => 33,
                            'y_mobile' => 56,
                            'title' => 'Detalle 5',
                            'description' => 'Solera de estanqueidad reducida de 15 mm, que facilita el paso sin obstáculos y garantiza una protección eficaz frente a la entrada de aire y agua.
',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 6,
                            'x' => 60,
                            'y' => 65,
                            'x_mobile' => 67,
                            'y_mobile' => 48,
                            'title' => 'Detalle 6',
                            'description' => 'Amplia gama de tiradores exteriores para personalizar la puerta según el estilo del proyecto.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro-aluminio-zoom.png',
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
                'description' => 'Un sistema base ya completo que puede ampliarse con tres opciones PLUS orientadas a seguridad, silencio y gestión domótica del espacio.',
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
                'text' => 'Conoce al detalle la puerta de entrada de aluminio <strong>WPEA Pro</strong>',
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
            <style>
                .custom-panel-showcase-intro .panels-showcase__intro {
                    max-width: 692px;
                }

                @media (max-width: 1194px) {
                    .custom-panel-showcase-intro .panels-showcase__intro {
                        max-width: 539px;
                    }
                }
            </style>
            <div class="custom-panel-showcase-intro">
                <?php
                get_template_part('template-parts/components/COM26-panel-showcase', null, [
                    'title' => 'Elige tu panel',
                    'intro' => 'Cada diseño define el carácter de la puerta. Una amplia gama de paneles lisos, con vidrio o con detalles en acero que combinan estética, resistencia y funcionalidad para adaptarse a cada proyecto.',
                    'intro_max_width' => '692px',
                    'intro_max_width_tablet' => '546px',
                    'categories' => [
                        'lisas' => 'Lisas',
                        'vidrio' => 'Con vidrio',
                        'acero' => 'Con acero'
                    ],
                    'panels' => [
                        [
                            'name' => 'WDP-1',
                            'category_slug' => 'vidrio',
                            'category_name' => 'PANEL CON VIDRIO',
                            'img' => get_template_directory_uri() . '/assets/images/paneles/panel-vidrio-wdp1.png',
                            'is_standard' => true
                        ],
                        [
                            'name' => 'WDP-2',
                            'category_slug' => 'vidrio',
                            'category_name' => 'PANEL CON VIDRIO',
                            'img' => get_template_directory_uri() . '/assets/images/paneles/panel-vidrio-wdp1.png',
                        ],
                        [
                            'name' => 'WDP-3',
                            'category_slug' => 'acero',
                            'category_name' => 'PANEL CON ACERO',
                            'img' => get_template_directory_uri() . '/assets/images/paneles/panel-vidrio-wdp1.png',
                        ],
                        [
                            'name' => 'WDP-4',
                            'category_slug' => 'lisas',
                            'category_name' => 'PANEL LISA',
                            'img' => get_template_directory_uri() . '/assets/images/paneles/panel-vidrio-wdp1.png',
                        ],
                        [
                            'name' => 'WDP-5',
                            'category_slug' => 'lisas',
                            'category_name' => 'PANEL LISA',
                            'img' => get_template_directory_uri() . '/assets/images/paneles/panel-vidrio-wdp1.png',
                        ],
                        [
                            'name' => 'WDP-6',
                            'category_slug' => 'lisas',
                            'category_name' => 'PANEL LISA',
                            'img' => get_template_directory_uri() . '/assets/images/paneles/panel-vidrio-wdp1.png',

                        ],
                        [
                            'name' => 'WDP-7',
                            'category_slug' => 'acero',
                            'category_name' => 'PANEL CON ACERO',
                            'img' => get_template_directory_uri() . '/assets/images/paneles/panel-vidrio-wdp1.png',
                        ]
                    ]
                ]);
                ?>
            </div>

            <?php
            get_template_part('template-parts/components/COM10-color-showcase', null, [
                'color' => '#C1F945',
                'title' => 'Asómate a una amplia gama de colores',
                'intro' => 'Disponible en hasta 50 colores, con acabados lacados texturados, mates, anodizados y efecto madera. Opción bicolor para una integración más precisa en cada proyecto.',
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
                'intro' => 'Diseñamos manillas que no solo son bellas, sino cómodas y funcionales, en armonía con tu espacio.',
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
                        'term' => 'Monopanel',
                        'definition' => 'Una puerta monopanel se construye a partir de una hoja maciza, sin divisiones visibles.
Este sistema refuerza la sensación de solidez, aporta una imagen rotunda y permite trabajar con diseños de líneas puras y continuas.',
                    ],
                    [
                        'term' => 'Núcleo aislante de alta densidad',
                        'definition' => 'En el interior del panel se incorpora un núcleo aislante que mejora el comportamiento térmico y acústico.
Este elemento es clave para mantener el confort interior y reforzar la protección frente al exterior.',
                    ],
                    [
                        'term' => 'Rotura de puente térmico',
                        'definition' => 'La rotura de puente térmico separa el aluminio interior del exterior mediante un material aislante.
En una puerta de entrada, este sistema evita pérdidas de temperatura y contribuye a una sensación de estabilidad térmica desde el primer contacto.',
                    ],
                    [
                        'term' => 'Solera de estanqueidad',
                        'definition' => 'La solera inferior protege el punto más expuesto de la puerta.
Una solera de estanqueidad reducida permite un acceso cómodo y limpio, manteniendo una alta protección frente a aire, lluvia y humedad.
',
                    ],
                ],
            ]);
            ?>
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'aluminio-puerta-pro',
                'display_origen' => 'Aluminio Puerta Pro',
                'producto' => 'Aluminio Puerta Pro',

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
                'subtitle' => 'Las preguntas que suelen aparecer cuando se busca una puerta contundente.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué diferencia hay entre una puerta monopanel y una puerta convencional?',
                        'a' => 'La diferencia está en la construcción. El monopanel integra hoja, aislamiento y estructura en un solo conjunto de gran espesor, lo que se traduce en mayor rigidez, seguridad y estabilidad.'
                    ],
                    [
                        'q' => '¿Es una puerta pensada solo para viviendas unifamiliares?',
                        'a' => 'No. Funciona igual de bien en proyectos residenciales de alto nivel y en accesos comerciales donde la imagen y la seguridad son prioritarias.'
                    ],
                    [
                        'q' => '¿Se nota el peso y la solidez al usarla?',
                        'a' => 'Sí. Y es intencionado. La sensación de cierre firme forma parte de la experiencia y transmite seguridad desde el primer uso.'
                    ],
                    [
                        'q' => '¿Requiere mantenimiento especial?',
                        'a' => 'No. El aluminio y los acabados están pensados para mantenerse estables durante años sin tratamientos periódicos.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <div class="producto-especial">
                <?php
                get_template_part('template-parts/components/COM09-faq', null, [
                    'title' => 'Sobre esta puerta',
                    'subtitle' => 'Lo que conviene saber de la puerta de entrada de aluminio WPEA Pro.',
                    'open_first' => true,
                    'items' => [
                        [
                            'q' => '¿Qué aporta el panel de 80 mm de espesor?',
                            'a' => 'Aporta aislamiento, rigidez estructural y una sensación de bloque sólido difícil de igualar en otros sistemas.'
                        ],
                        [
                            'q' => '¿Qué tipo de seguridad incorpora de serie?',
                            'a' => 'Puede configurarse con herrajes de alta seguridad, cerraduras multipunto y sistemas anti-palanca integrados en la propia hoja.
'
                        ],
                        [
                            'q' => '¿Es compatible con sistemas de control de acceso?',
                            'a' => 'Sí. Admite huella dactilar, teclado numérico, portero eléctrico y accionamientos electromecánicos.'
                        ],
                        [
                            'q' => '¿Qué estética ofrece frente a una puerta acristalada?',
                            'a' => 'Una estética más rotunda y limpia, con hojas alineadas al marco en el exterior y líneas puras sin interrupciones.'
                        ],
                        [
                            'q' => '¿Qué papel juega la solera de estanqueidad reducida?',
                            'a' => 'Permite un acceso cómodo y continuo sin renunciar a protección frente a aire y lluvia.'
                        ]
                    ],
                ]); ?>
            </div>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Información técnica',
                'subtitle' => 'Datos clave para perfiles técnicos.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué significa que incorpore sistema multicámara?',
                        'a' => 'Que el perfil interior está diseñado con cámaras que mejoran el aislamiento térmico y la estabilidad del conjunto.'
                    ],
                    [
                        'q' => '¿Qué aporta la rotura de puente térmico en poliamida HiTech?',
                        'a' => 'Reduce la transmisión térmica entre exterior e interior, mejorando el confort y evitando condensaciones.'
                    ],
                    [
                        'q' => '¿Qué tipo de herrajes y bisagras admite?',
                        'a' => 'Herrajes reforzados, bisagras de alta resistencia y configuraciones de cierre de hasta tres puntos.'
                    ],
                    [
                        'q' => '¿Qué durabilidad tienen los acabados anodizados o lacados?',
                        'a' => 'Están preparados para resistir uso intensivo, intemperie y cambios climáticos sin perder prestaciones ni aspecto.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>