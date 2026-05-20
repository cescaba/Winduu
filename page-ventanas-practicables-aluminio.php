<?php
/**
 * Template Name: Ventana Practicable de Aluminio
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title' => 'Ventana practicable<br>de aluminio WVPA',
            'description' => 'Una ventana bien resuelta en todos los frentes: aislamiento alto, acabados cuidados, diseño actual y una durabilidad pensada para para que dure muchos años.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable/bg-practicable-slide_1.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
            'scroll_down_text' => 'Scroll Down',
        ],
        [
            'title' => 'Ventana practicable<br>de aluminio WVPA',
            'description' => 'El sistema de hoja oculta y el drenaje integrado ofrecen una estética limpia y precisa, donde aluminio y vidrio dialogan sin interferencias.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable/bg-practicable-slide_2.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
            'scroll_down_text' => 'Scroll Down',
        ],
        [
            'title' => 'Ventana practicable<br>de aluminio WVPA',
            'description' => 'Disponible en versiones practicable, oscilobatiente o fija. La hoja reforzada permite trabajar con grandes dimensiones sin perder estabilidad ni suavidad en el uso.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable/bg-practicable-slide_3.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
            'scroll_down_text' => 'Scroll Down',
        ],
        [
            'title' => 'Ventana practicable<br>de aluminio WVPA',
            'description' => 'Perfil de aluminio con rotura de puente térmico en poliamida HiTech. Fabricado con aleación de alta calidad y acabados anodizados o lacados de máxima durabilidad.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable/bg-practicable-slide_4.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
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
                'title' => 'Practicable de Aluminio',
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
                    'template' => 'page-ventanas-practicables-de-aluminio.php',
                ],
                'nav_links' => [
                    [
                        'label' => 'Practicable Pro de Aluminio',
                        'template' => 'page-ventanas-practicables-aluminio-pro.php',
                    ],
                    [
                        'label' => 'Practicable Pro de PVC',
                        'template' => 'page-ventanas-practicables-pvc-pro.php',
                    ],
                    [
                        'label' => 'Practicable de PVC',
                        'template' => 'page-ventanas-practicables-pvc.php',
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
                    'image' => get_template_directory_uri() . '/assets/images/practicable-alumminio-producto-interior.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/practicable-alumminio-producto-interior.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 45,
                            'title' => 'Aislamiento exterior',
                            'description' => 'Perfil optimizado para reducir pérdidas energéticas y mejorar el confort en fachada.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 52,
                            'y' => 49,
                            'title' => 'Herraje de seguridad',
                            'description' => 'Cierre multipunto de alto rendimiento para una apertura precisa y mayor protección.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 60,
                            'y' => 56,
                            'title' => 'Juntas de estanqueidad',
                            'description' => 'Sistema perimetral diseñado para maximizar estanqueidad frente a agua y viento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                    ],
                ],
                [
                    'id' => 'interior',
                    'label' => 'Interior',
                    'image' => get_template_directory_uri() . '/assets/images/practicable-alumminio-producto-interior.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/practicable-alumminio-producto-interior.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 43.5,
                            'x_mobile' => 32,
                            'y_mobile' => 19,
                            'title' => 'Detalle 1',
                            'description' => 'Marco de 67 mm con sistema de hoja oculta, que aumenta la superficie acristalada y permite una entrada de luz hasta un 20 % superior frente a ventanas convencionales.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 50.5,
                            'y' => 44.7,
                            'x_mobile' => 52,
                            'y_mobile' => 21,
                            'title' => 'Detalle 2',
                            'description' => 'Perfilería de aluminio de alta calidad con rotura de puente térmico HiTech, diseño multicámara y espesores de 1,5 mm. Una base sólida que aporta rigidez estructural y buen aislamiento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 56,
                            'y' => 51,
                            'x_mobile' => 61,
                            'y_mobile' => 33,
                            'title' => 'Detalle 3',
                            'description' => 'Herraje de canal 16 con múltiples puntos de cierre, pensado para mejorar la estanqueidad y reforzar la seguridad en el uso diario.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                        [
                            'number' => 4,
                            'x' => 48,
                            'y' => 56,
                            'x_mobile' => 46,
                            'y_mobile' => 35,
                            'title' => 'Detalle 4',
                            'description' => 'Acabados anodizados o lacados en distintos colores, aplicados sobre un perfil tratado con gratado anticorrosión para una mayor durabilidad.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                        [
                            'number' => 5,
                            'x' => 40,
                            'y' => 65,
                            'x_mobile' => 33,
                            'y_mobile' => 56,
                            'title' => 'Detalle 5',
                            'description' => 'Juntas de alta tecnología que aseguran una estanqueidad constante y un aislamiento fiable con el paso del tiempo.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                        [
                            'number' => 6,
                            'x' => 60,
                            'y' => 65,
                            'x_mobile' => 67,
                            'y_mobile' => 48,
                            'title' => 'Detalle 6',
                            'description' => 'Disponible con doble acristalamiento, configurable según necesidades térmicas, acústicas o de seguridad. Opciones de vidrio con control solar, bajo emisivo, de seguridad o privacidad.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/practicable-producto-interior-zoom.webp',
                        ],
                    ],
                ],
            ];

            get_template_part('template-parts/components/COM16_producto-detalle-imagen', null, [
                'title' => 'Descubre nuestra ventana',
                'views' => $com16_views,
                'default_view' => 'interior',
                'mobile_breakpoint' => 768,
            ]);
            ?>

            <?php
            $com17_items = [
                [
                    'label' => 'Aislamiento térmico',
                    'value' => '1,3 W/m²K',
                    'description' => 'Capacidad para reducir la transferencia de calor del exterior al interior.',
                    'read_more_label' => 'Ver ensayo',
                ],
                [
                    'label' => 'Aislamiento acústico',
                    'value' => '38 dB',
                    'description' => 'Capacidad para reducir la transferencia de ruido del exterior al interior.',
                    'read_more_label' => 'Ver ensayo',
                ],
                [
                    'label' => 'Permeabilidad al aire',
                    'value' => 'Clase 3',
                    'description' => 'Capacidad para reducir la transferencia de aire del exterior al interior.',
                    'read_more_label' => 'Ver ensayo',
                    'modal_id' => 'ensayo-permeabilidad-aire',
                ],
                [
                    'label' => 'Estanqueidad al agua',
                    'value' => 'Clase E2100',
                    'description' => 'Capacidad para reducir la transferencia de agua del exterior al interior.',
                    'read_more_label' => 'Ver ensayo',
                    'modal_id' => 'ensayo-estanqueidad-agua',
                ],
                [
                    'label' => 'Resistencia al viento',
                    'value' => 'Clase C5',
                    'description' => 'Capacidad para reducir la transferencia de viento del exterior al interior.',
                    'read_more_label' => 'Ver ensayo',
                    'modal_id' => 'ensayo-resistencia-viento',
                ],
            ];

            get_template_part('template-parts/components/COM17_Producto_Prestaciones', null, [
                'title' => 'Prestaciones Standard de nuestra practicable de aluminio WVPA',
                'intro' => 'Aísla del ruido, del frío y del calor con la solidez propia del aluminio bien resuelto. Su estanqueidad frente al aire y al agua garantiza un comportamiento estable y fiable, incluso en condiciones exigentes. Una de las soluciones más completas en aluminio con rotura de puente térmico.',
                'header_theme' => 'dark',
                'items' => $com17_items,
            ]);
            ?>

            <?php
            get_template_part('template-parts/components/modal-prestaciones', null, [
                'id' => 'ensayo-permeabilidad-aire',
                'title' => 'Permeabilidad al aire',
                'description' => 'La permeabilidad al aire define la cantidad de aire que pasa (por causa de la presión) a través de una ventana cerrada.',
                'active_column' => 2,
                'columns' => [
                    [
                        'title' => 'Norma',
                        'subtitle' => 'UNE-EN12207:2000',
                    ],
                    [
                        'title' => 'Clasificación',
                        'subtitle' => 'Clase',
                    ],
                    [
                        'title' => 'Presión de ensayo',
                        'subtitle' => 'Pmax en pascal',
                    ],
                    [
                        'title' => 'Caudal que se filtra con la ventana cerrada',
                        'subtitle' => 'Permeabilidad al aire a 100 pascal (46 km/h)',
                    ],
                ],
                'rows' => [
                    [
                        'note' => 'Mínima clasificación',
                        'class_value' => '0',
                        'pressure' => '-',
                        'flow' => '-',
                    ],
                    [
                        'class_value' => '1',
                        'pressure' => '150 Pa',
                        'flow' => '≤ 50 m³/h·m²',
                    ],
                    [
                        'class_value' => '2',
                        'pressure' => '300 Pa',
                        'flow' => '≤ 27 m³/h·m²',
                    ],
                    [
                        'class_value' => '3',
                        'pressure' => '600 Pa',
                        'flow' => '≤ 9 m³/h·m²',
                        'active' => true,
                    ],
                    [
                        'note' => 'Máxima clasificación',
                        'class_value' => '4',
                        'pressure' => '600 Pa',
                        'flow' => '≤ 3 m³/h·m²',
                    ],
                ],
            ]);
            ?>

            <?php
            get_template_part('template-parts/components/modal-prestaciones', null, [
                'id' => 'ensayo-estanqueidad-agua',
                'title' => 'Estanqueidad al agua',
                'description' => 'La estanqueidad al agua en ventanas es la capacidad de resistir la infiltración de agua.',
                'modal_width' => '1448px',
                'modal_height' => '885px',
                'table_scroll_body' => true,
                'table_flush_right' => true,
                'table_desktop_carousel_1500' => true,
                'active_column' => 2,
                'table_columns_desktop' => '139px 158px 178px 176px 371px',
                'table_columns_compact' => '143px 159px 174px 174px 288px',
                'table_min_width_compact' => '786px',
                'columns' => [
                    [
                        'title' => 'Norma',
                        'subtitle' => 'UNE-EN12208:2000',
                    ],
                    [
                        'title' => 'Clasificación A',
                        'subtitle' => 'Totalmente expuesta',
                    ],
                    [
                        'title' => 'Clasificación B',
                        'subtitle' => 'Parcialmente protegida',
                    ],
                    [
                        'title' => 'Presión de ensayo',
                        'subtitle' => 'Pmax en pascal',
                    ],
                    [
                        'title' => 'Especificaciones',
                        'subtitle' => 'Requisito',
                    ],
                ],
                'rows' => [
                    [
                        'cells' => [
                            ['type' => 'note', 'text' => 'Mínima clasificación'],
                            ['type' => 'text', 'text' => '0'],
                            ['type' => 'text', 'text' => '0'],
                            ['type' => 'text', 'text' => '-'],
                            ['type' => 'text', 'text' => 'Sin requisito'],
                        ],
                    ],
                    [
                        'cells' => ['', '1A', '1B', '0 Pa', 'Rociado de agua durante 15 minutos'],
                    ],
                    [
                        'cells' => ['', '2A', '2B', '50 Pa', 'Como clase 1 + 5 minutos'],
                    ],
                    [
                        'cells' => ['', '3A', '3B', '100 Pa', 'Como clase 2 + 5 minutos'],
                    ],
                    [
                        'cells' => ['', '4A', '4B', '150 Pa', 'Como clase 3 + 5 minutos'],
                    ],
                    [
                        'cells' => ['', '5A', '5B', '200 Pa', 'Como clase 4 + 5 minutos'],
                    ],
                    [
                        'cells' => ['', '6A', '6B', '250 Pa', 'Como clase 5 + 5 minutos'],
                    ],
                    [
                        'cells' => ['', '7A', '7B', '300 Pa', 'Como clase 6 + 5 minutos'],
                    ],
                    [
                        'cells' => ['', '8A', '-', '450 Pa', 'Como clase 7 + 5 minutos'],
                    ],
                    [
                        'cells' => ['', '9A', '-', '3600 Pa', 'Como clase 8 + 5 minutos'],
                    ],
                    [
                        'active' => true,
                        'cells' => [
                            ['type' => 'note', 'text' => 'Máxima clasificación'],
                            ['type' => 'text', 'text' => 'E2100'],
                            ['type' => 'text', 'text' => '-'],
                            ['type' => 'text', 'text' => '> 600 Pa'],
                            ['type' => 'text', 'text' => 'Por encima de 600 Pa, en escalones de 150 Pa, la duración de cada escalón será de 5 minutos'],
                        ],
                    ],
                ],
            ]);
            ?>

            <?php
            get_template_part('template-parts/components/modal-resistencia-viento', null, [
                'id' => 'ensayo-resistencia-viento',
                'title' => 'Resistencia a la carga de viento',
                'description' => 'La resistencia a la carga de viento es su capacidad para soportar las presiones del viento sin deformarse excesivamente, filtrar agua o aire, o romperse.',
                'modal_width' => '1448px',
                'modal_height' => '885px',
                'active_column' => 6,
                'table_columns_desktop' => '143px 98px 176px 192px 190px 190px 176px 170px',
                'table_columns_compact' => '143px 65px 174px 163px 161px 162px 174px 148px',
                'columns' => [
                    [
                        'title' => 'Norma',
                        'subtitle' => 'UNE-EN12210:2000',
                    ],
                    [
                        'title' => 'Clasificación',
                        'subtitle' => 'Clase',
                    ],
                    [
                        'title' => 'Presión de ensayo P1',
                        'subtitle' => 'Prueba de deformación',
                    ],
                    [
                        'title' => 'P1 (A)',
                        'chip' => 'Clasificación menor',
                        'subtitle' => '<L/150',
                    ],
                    [
                        'title' => 'P1 (B)',
                        'chip' => 'Clasificación media',
                        'subtitle' => '<L/200',
                    ],
                    [
                        'title' => 'P1 (C)',
                        'chip' => 'Clasificación mayor',
                        'subtitle' => '<L/300',
                    ],
                    [
                        'title' => 'Presión de ensayo P2',
                        'subtitle' => 'Resistencia a la presión',
                    ],
                    [
                        'title' => 'Presión de ensayo P3',
                        'subtitle' => 'Prueba de seguridad',
                    ],
                ],
                'rows' => [
                    [
                        'cells' => [
                            ['type' => 'note', 'text' => 'Mínima clasificación'],
                            ['type' => 'text', 'text' => '1'],
                            ['type' => 'text', 'text' => '400 Pa'],
                            ['type' => 'text', 'text' => 'A1'],
                            ['type' => 'text', 'text' => 'B1'],
                            ['type' => 'text', 'text' => 'C1'],
                            ['type' => 'text', 'text' => '200 Pa'],
                            ['type' => 'text', 'text' => '600 Pa'],
                        ],
                    ],
                    [
                        'cells' => ['', '2', '800 Pa', 'A2', 'B2', 'C2', '400 Pa', '1200 Pa'],
                    ],
                    [
                        'cells' => ['', '3', '1200 Pa', 'A3', 'B3', 'C3', '600 Pa', '1800 Pa'],
                    ],
                    [
                        'active' => true,
                        'cells' => [
                            '',
                            '4',
                            '1600 Pa',
                            ['type' => 'text', 'text' => 'A4', 'class' => 'modal-resistencia-viento__cell--alert'],
                            ['type' => 'text', 'text' => 'B4', 'class' => 'modal-resistencia-viento__cell--alert'],
                            ['type' => 'pill', 'text' => 'C4'],
                            '800 Pa',
                            '2400 Pa',
                        ],
                    ],
                    [
                        'cells' => [
                            ['type' => 'note', 'text' => 'Máxima clasificación'],
                            '5',
                            '2000 Pa',
                            'A5',
                            'B5',
                            'C5',
                            '1000 Pa',
                            '3000 Pa',
                        ],
                    ],
                ],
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
                'description' => 'Sobre una base ya completa, las tres opciones PLUS amplían las prestaciones en seguridad, aislamiento acústico y control domótico. Pensadas para adaptar la ventana a las exigencias reales de cada espacio.',
                'active_index' => 0, // 0 o vacío: ninguna activa al inicio
                'com19_title' => 'Detalles técnicos',
                'items' => [
                    [
                        'title' => 'Standard',
                        'excerpt' => 'Opción estándar de altísima calidad de serie',
                        'details' => 'Detalle adicional de Standard',
                        'tech_values' => $com19_items,
                    ],
                    [
                        'title' => 'Plus Control',
                        'excerpt' => 'Opción premium en estanqueidad y confort térmico',
                        'details' => 'Equivalente en eficiencia térmica a las ventanas de madera y PVC',
                        'tech_values' => $com19_items,
                    ],
                    [
                        'title' => 'Plus Urban',
                        'excerpt' => 'Opción premium en protección contra el ruido',
                        'details' => 'Detalle adicional de Plus Urban',
                        'tech_values' => $com19_items,
                    ],
                    [
                        'title' => 'Plus Secure',
                        'excerpt' => 'Opción premium en seguridad / sistema anti intrusión',
                        'details' => 'Detalle adicional de Plus Secure',
                        'tech_values' => $com19_items,
                    ],
                ],
            ]);
            ?>

            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <?php
            get_template_part('template-parts/components/COM20-Banner-Producto-Negro', null, [
                'text' => 'Conoce al detalle la practicable de aluminio <strong>WVPA</strong>',
                'primary_text' => 'Descargar catálogo',
                'primary_modal_id' => 'ventanaspracticablesdealuminio',
                'primary_modal_system' => 'com14',
                'primary_file_target' => 'catalogo-wvpa-pro',
                'secondary_text' => 'Solicitar presupuesto',
                'secondary_template' => 'page-presupuesto.php',
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            
            <section class="ventanas-aluminio-personaliza" data-header-theme="dark">
                <div class="container">
                    <?php
                    get_template_part('template-parts/elementos/encabezado-seccion', null, [
                        'title' => 'Personaliza tu ventana',
                        'subtitle' => 'Disponible con hoja oculta u hoja vista. La composición se adapta a las necesidades estéticas de cada proyecto.',
                    ]);
                    ?>

                    <div class="ventanas-aluminio-personaliza__grid">
                        <article class="ventanas-aluminio-personaliza__card">
                            <span class="ventanas-aluminio-personaliza__tag">HOJA OCULTA</span>
                            <img
                                class="ventanas-aluminio-personaliza__image"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hoja_oculta.png'); ?>"
                                alt="Hoja oculta">
                        </article>

                        <article class="ventanas-aluminio-personaliza__card">
                            <span class="ventanas-aluminio-personaliza__tag">HOJA VISTA</span>
                            <img
                                class="ventanas-aluminio-personaliza__image"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/hoja_vista.png'); ?>"
                                alt="Hoja vista">
                        </article>
                    </div>
                </div>
            </section>

            <?php
            get_template_part('template-parts/components/COM10-color-showcase', null, [
                'color' => '#C1F945',
                'title' => 'Asómate a una amplia gama de colores',
                'intro' => 'Hasta 50 colores disponibles, organizados en distintos tipos de acabado: lacados texturados, mate, efecto madera y anodizados. También en versión bicolor, para combinar interior y exterior y ajustar la ventana al estilo de cada proyecto.',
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
                'intro' => 'Diseñamos manillas que no solo son bellas, sino cómodas y funcionales, en armonía con tu espacio.',
                'color_tags' => [
                    ['name' => 'Blanco', 'slug' => 'blanco', 'hex' => '#FFFFFF', 'text_black' => true, 'has_border' => true],
                    ['name' => 'Negro', 'slug' => 'negro', 'hex' => '#000000', 'text_black' => false],
                    ['name' => 'Plata', 'slug' => 'plata', 'hex' => '#C0C0C0', 'text_black' => false],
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
                    ],
                    [
                        'name' => 'Manilla Minimalista',
                        'images' => [
                            'blanco' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-minimalista.png',
                                'badge_dark' => false
                            ],
                            'negro' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-minimalista.png',
                                'badge_dark' => false
                            ],
                            'plata' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-minimalista.png',
                                'badge_dark' => true
                            ],
                        ]
                    ],

                ]
            ]);
            ?>

            <?php
            get_template_part('template-parts/components/COM23-Aperturas', null, [
                'title' => 'Aperturas',
                'items' => [
                    [
                        'title' => 'Fijo',
                        'image' => get_template_directory_uri() . '/assets/images/fijo-ejemplo.webp',
                        'image_alt' => 'Apertura fija',
                    ],
                    [
                        'title' => 'Practicable',
                        'image' => get_template_directory_uri() . '/assets/images/practicable-ejemplo.webp',
                        'image_alt' => 'Apertura practicable',
                    ],
                    [
                        'title' => 'Oscilo-batiente',
                        'image' => get_template_directory_uri() . '/assets/images/oscilo-ejemplo.webp',
                        'image_alt' => 'Apertura oscilo-batiente',
                    ],
                    [
                        'title' => 'Abatible',
                        'image' => get_template_directory_uri() . '/assets/images/abatible-ejemplo.png',
                        'image_alt' => 'Apertura abatible',
                    ],
                    [
                        'title' => 'Proyectante',
                        'image' => get_template_directory_uri() . '/assets/images/proyectante-ejemplo.png',
                        'image_alt' => 'Apertura proyectante',
                    ],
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
                        'term' => 'Rotura de puente termico',
                        'definition' => 'El aluminio, por sí solo, conduce el frío y el calor. La rotura de puente térmico introduce una barrera aislante entre el interior y el exterior del perfil. El resultado es una ventana que mantiene mejor la temperatura interior, reduce pérdidas de energía y evita condensaciones innecesarias.',
                    ],
                    [
                        'term' => 'Hoja oculta',
                        'definition' => 'En un sistema de hoja oculta, la parte móvil queda integrada en el marco desde el exterior. Se reduce el aluminio visible, el vidrio gana protagonismo y la entrada de luz aumenta, sin comprometer estabilidad ni aislamiento.',
                    ],
                    [
                        'term' => 'Herraje de canal 16',
                        'definition' => 'El herraje es el conjunto de piezas que permite abrir, cerrar y ajustar la ventana. El canal 16 admite más puntos de cierre y un ajuste más preciso, lo que se traduce en mejor estanqueidad, mayor seguridad y un funcionamiento sólido a lo largo del tiempo.',
                    ],
                    [
                        'term' => 'Estanqueidad aire y agua',
                        'definition' => 'La estanqueidad mide la capacidad de la ventana para impedir la entrada de aire y agua. Un buen nivel de estanqueidad es clave para el confort interior, el aislamiento real y la durabilidad del sistema en condiciones exigentes.',
                    ],
                ],
            ]);
            ?>
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'aluminio-practicable',
                'display_origen' => 'Aluminio Practicable',
                'producto' => 'Aluminio Practicable',

            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>

            <?php
            get_template_part('template-parts/components/COM20-Banner-Producto-Negro', null, [
                'text' => '<strong>¿Tienes dudas?</strong> Acércate a una de nuestras tiendas Winduu y déjate asesorar por nuestros expertos.',
                'primary_text' => 'Tiendas',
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
                'subtitle' => 'Las preguntas que suelen aparecer.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué diferencia hay entre esta ventana y una practicable convencional?',
                        'a' => 'Esta ventana parte de un nivel técnico y constructivo más alto. Se nota en el aislamiento, en la estanqueidad y en cómo responde con el uso diario y con el paso del tiempo.'
                    ],
                    [
                        'q' => '¿Voy a notar el cambio en confort y silencio?',
                        'a' => 'Sí. Es una ventana pensada para reducir ruido exterior, mantener mejor la temperatura interior y generar una sensación de cierre sólido y estable.'
                    ],
                    [
                        'q' => '¿Para qué estancias es más adecuada una ventana practicable como esta?',
                        'a' => 'Funciona especialmente bien en dormitorios, despachos y espacios donde el confort acústico y térmico es prioritario.'
                    ],
                    [
                        'q' => '¿Qué mantenimiento requiere una ventana de aluminio como esta?',
                        'a' => 'Muy poco. El aluminio no se deforma ni se degrada con el uso habitual, y los acabados están pensados para mantenerse estables durante años.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <div class="producto-especial">
                            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Sobre esta ventana',
                'subtitle' => 'Lo que conviene saber de la ventana practicable de aluminio WVPA.',
                'title_max_width' => '692px',
                'title_max_width_tablet' => '438px',
                'title_max_width_mobile' => '100%',
                'subtitle_max_width' => '692px',
                'subtitle_max_width_tablet' => '546px',
                'subtitle_max_width_mobile' => '100%',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Esta ventana aísla bien aunque sea de aluminio?',
                        'a' => 'Sí. Incorpora rotura de puente térmico y un sistema de cierre que permite un sellado eficaz frente al frío, el calor y el ruido.'
                        ],
                    [
                        'q' => '¿Qué aporta la hoja oculta en este modelo?',
                        'a' => 'Permite aumentar la superficie acristalada y la entrada de luz sin comprometer la estanqueidad ni el rendimiento de la ventana.'
                    ],
                    [
                        'q' => '¿Es adecuada para ventanas de gran tamaño?',
                        'a' => 'Sí. La rigidez del perfil y la configuración del sistema permiten trabajar con dimensiones amplias manteniendo estabilidad y buen funcionamiento.'
                    ],
                    [
                        'q' => '¿Qué tipos de aperturas están disponibles?',
                        'a' => 'Practicable, oscilobatiente o fija, según las necesidades de cada estancia.'
                    ],
                     [
                        'q' => '¿Puedo elegir el tipo de vidrio?',
                        'a' => 'Sí. El acristalamiento se puede configurar en función de necesidades térmicas, acústicas, de seguridad o privacidad.'
                    ],
                    [
                        'q' => '¿Es una buena opción para viviendas en zonas de clima exigente?',
                        'a' => 'Sí. Está diseñada para responder bien en situaciones de viento, lluvia o cambios térmicos acusados.'
                    ],
                ],
            ]); ?>
            </div>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
                        <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Información técnica',
                'subtitle' => 'Detalles prácticos y constructivos',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué significa que tenga rotura de puente térmico en poliamida HiTech?',
                        'a' => 'Que el perfil incorpora un material aislante entre el interior y el exterior del aluminio, reduciendo la transmisión térmica.'
                    ],
                    [
                        'q' => '¿Qué ventaja tiene el herraje de canal 16?',
                        'a' => 'Permite integrar más puntos de cierre y un ajuste más preciso, mejorando la estanqueidad y la seguridad.'
                    ],
                    [
                        'q' => '¿Influye el marco y la hoja oculta en la entrada de luz?',
                        'a' => 'Sí. La hoja oculta permite una mayor superficie de vidrio, aumentando la entrada de luz natural.'
                    ],
                    [
                        'q' => '¿Qué durabilidad tienen los acabados lacados o anodizados?',
                        'a' => 'Están pensados para resistir el uso y la exposición exterior sin perder aspecto ni protección.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>
