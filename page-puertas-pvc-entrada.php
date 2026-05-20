<?php
/**
 * Template Name: Puerta de Entrada PVC
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title' => 'Puerta de entrada<br>de PVC WPEP',
            'description' => 'Puerta de entrada a medida, en versiones acristalada o paneleada. Hoja y marco enrasados y un diseño de líneas rectilíneas y cantos a 90º muy contemporáneo.',
            'image' => get_template_directory_uri() . '/assets/images/bg-ventanas-pvc-slide_1.webp',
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
            'content_theme' => 'white',
            'scroll_down_theme' => 'white',
        ],
        [
            'title' => 'Puerta de entrada<br>de PVC WPEP',
            'description' => 'Permite configuraciones con vidrios fijos laterales o superiores, adaptándose a diferentes estilos arquitectónicos y tamaños de acceso.',
            'image' => get_template_directory_uri() . '/assets/images/bg-ventanas-pvc-slide_2.webp',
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
            'title' => 'Puerta de entrada<br>de PVC WPEP',
            'description' => 'Ideal para proyectos residenciales o comerciales que requieren una imagen de alto nivel, segura, de grandes prestaciones técnicas y sin mantenimiento.',
            'image' => get_template_directory_uri() . '/assets/images/bg-ventanas-pvc-slide_3.webp',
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
            'content_theme' => 'white',
            'scroll_down_theme' => 'white',
        ],
        [
            'title' => 'Puerta de entrada<br>de PVC WPEP',
            'description' => 'Fabricada con perfil PVC de base biológica, de 74 mm de profundidad y reforzada con acero galvanizado. Combina tecnología multicámara y núcleo reciclado con opción Balance, para un mayor aislamiento y sostenibilidad.',
            'image' => get_template_directory_uri() . '/assets/images/bg-ventanas-pvc-slide_4.webp',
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
            'scroll_down_theme' => 'white',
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
                'title' => 'Puerta de PVC',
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
                        'variant' => 'lima',
                    ],
                ],
                'discover' => [
                    'label' => 'Descubrir',
                    'url' => home_url('puertas-de-aluminio'),
                    'template' => 'page-puertas-de-aluminio.php',
                ],
                'nav_links' => [
                    [
                        'label' => 'Puerta Pro de Aluminio',
                        'template' => 'page-puertas-aluminio-entrada-pro.php',

                    ],
                    [
                        'label' => 'Puerta de Aluminio',
                        'template' => 'page-puertas-aluminio-entrada.php',
                    ]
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
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 60,
                            'y' => 56,
                            'title' => 'Juntas de estanqueidad',
                            'description' => 'Sistema perimetral diseñado para maximizar estanqueidad frente a agua y viento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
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
                            'description' => 'Herrajes de alta seguridad hasta en tres puntos y bisagras reforzadas para un mayor nivel de protección.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 50.5,
                            'y' => 44.7,
                            'x_mobile' => 52,
                            'y_mobile' => 21,
                            'title' => 'Detalle 2',
                            'description' => 'Cerraduras con pletina continua y ganchos de acero endurecido, junto con bisagras con doble gancho anti-palanca.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 56,
                            'y' => 51,
                            'x_mobile' => 61,
                            'y_mobile' => 33,
                            'title' => 'Detalle 3',
                            'description' => 'Posibilidad de integrar control de acceso mediante huella, teclado numérico o portero eléctrico.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 4,
                            'x' => 48,
                            'y' => 56,
                            'x_mobile' => 46,
                            'y_mobile' => 35,
                            'title' => 'Detalle 4',
                            'description' => 'Opciones de accionamiento manual, automático o electromecánico y manilla ergonómica de diseño exclusivo.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 5,
                            'x' => 40,
                            'y' => 65,
                            'x_mobile' => 33,
                            'y_mobile' => 56,
                            'title' => 'Detalle 5',
                            'description' => 'Solera de estanqueidad reducida de 15 mm, que facilita el paso y protege frente a lluvia y filtraciones de aire.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 6,
                            'x' => 60,
                            'y' => 65,
                            'x_mobile' => 67,
                            'y_mobile' => 48,
                            'title' => 'Detalle 6',
                            'description' => 'Compatible con vidrios dobles o triples de hasta 48 mm, incluyendo opciones laminadas de seguridad, decorativas o mateadas según nivel de privacidad.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
                        ],
                        [
                            'number' => 7,
                            'x' => 40,
                            'y' => 56,
                            'x_mobile' => 75,
                            'y_mobile' => 48,
                            'title' => 'Detalle 7',
                            'description' => 'Amplia gama de tiradores exteriores para ajustar la puerta al carácter del proyecto.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/puerta-entrada-aluminio-zoom.webp',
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
                'description' => 'Sobre una base técnica ya completa, las opciones PLUS para la puerta de PVC amplían el nivel de seguridad, aislamiento acústico y control domótico según las exigencias del proyecto. ',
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
            <?php
            get_template_part('template-parts/components/COM26-panel-showcase', null, [
                'title' => 'Elige tu panel',
                'intro' => 'Cada diseño define el carácter de la puerta. Una amplia gama de paneles lisos, con vidrio o con detalles en acero que combinan estética, resistencia y funcionalidad para adaptarse a cada proyecto.',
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

            <?php
            get_template_part('template-parts/components/COM10-color-showcase', null, [
                'color' => '#C1F945',
                'title' => 'Asómate a una amplia gama de colores',
                'intro' => 'Amplia gama Acrylcolor® con colores sólidos y metálicos. También en efecto madera RealWood® y acabados mate. Configuración bicolor con interior siempre blanco.',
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
                        'term' => 'Perfil multicámara',
                        'definition' => 'El interior del perfil está dividido en varias cámaras que mejoran el aislamiento térmico y acústico. Este diseño ayuda a mantener la temperatura interior estable y refuerza el confort en la zona de entrada.',
                    ],
                    [
                        'term' => 'Junta central',
                        'definition' => 'Sistema de sellado adicional situado entre hoja y marco. Mejora la estanqueidad frente al aire y la lluvia y refuerza la sensación de cierre firme y protegido.',
                    ],
                    [
                        'term' => 'Refuerzo de acero galvanizado',
                        'definition' => 'Integrado en el interior del perfil para aportar rigidez estructural. Es lo que permite que la puerta mantenga estabilidad, ajuste preciso y resistencia frente al uso intensivo.',
                    ],
                    [
                        'term' => 'Solera de estanqueidad',
                        'definition' => 'Elemento situado en la parte inferior de la puerta que mejora la protección frente a filtraciones de agua y aire. En versión reducida, facilita el paso sin renunciar al sellado.',
                    ],
                ],
            ]);
            ?>
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'pvc-puerta',
                'display_origen' => 'PVC Puerta',
                'producto' => 'PVC Puerta',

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
                'subtitle' => 'Las preguntas que suelen aparecer cuando se busca una puerta de entrada segura y eficiente.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Es una buena opción como puerta principal?',
                        'a' => 'Sí. Está diseñada para funcionar como puerta de acceso, con estructura reforzada y múltiples opciones de seguridad.'
                    ],
                    [
                        'q' => '¿Aísla bien frente al frío y el ruido?',
                        'a' => 'Sí. El sistema multicámara y la junta central ayudan a mantener la temperatura estable y reducir el ruido exterior.'
                    ],
                    [
                        'q' => '¿Requiere mantenimiento frecuente?',
                        'a' => 'No. El PVC no necesita barnices ni tratamientos periódicos. Con una limpieza habitual es suficiente.'
                    ],
                    [
                        'q' => '¿Es adecuada para zonas de clima exigente?',
                        'a' => 'Sí. Su diseño está pensado para ofrecer estanqueidad frente al aire y la lluvia en condiciones habituales de exposición.
'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <div class="producto-especial">
                <?php
                get_template_part('template-parts/components/COM09-faq', null, [
                    'title' => 'Lo que conviene saber de la puerta de entrada de PVC WPEP',
                    'open_first' => true,
                    'items' => [
                        [
                            'q' => '¿Qué aporta la junta central en este modelo?',
                            'a' => 'Refuerza el sellado entre hoja y marco, mejorando aislamiento y sensación de cierre sólido.'
                        ],
                        [
                            'q' => '¿Es segura frente a intentos de intrusión?',
                            'a' => 'Puede configurarse con herrajes de seguridad en varios puntos, cerraduras reforzadas y sistemas anti-palanca.'
                        ],
                        [
                            'q' => '¿Se puede incorporar control de acceso?',
                            'a' => 'Sí. Puede integrar apertura mediante huella, teclado numérico o conexión a portero eléctrico.'
                        ],
                        [
                            'q' => '¿Está disponible en versión acristalada?',
                            'a' => 'Sí. Puede configurarse con diferentes opciones de vidrio según nivel de privacidad y estilo.'
                        ],
                        
                    ],

                ]); ?>
            </div>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Información técnica',
                'subtitle' => 'Datos clave para perfiles técnicos y decisiones constructivas.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué significa perfil multicámara?',
                        'a' => 'Que el interior del perfil está dividido en cámaras que mejoran el aislamiento térmico y acústico.'
                    ],
                    [
                        'q' => '¿Qué refuerzo incorpora?',
                        'a' => 'Refuerzo interior de acero galvanizado que aporta rigidez estructural y estabilidad en el uso.'
                    ],
                    [
                        'q' => '¿Qué espesor de vidrio admite?',
                        'a' => 'Hasta 48 mm en doble o triple acristalamiento según configuración.'
                    ],
                    [
                        'q' => '¿Qué es la solera de estanqueidad?',
                        'a' => 'Elemento inferior que mejora la protección frente a filtraciones de agua y aire, facilitando al mismo tiempo el paso cuando es de perfil reducido.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>