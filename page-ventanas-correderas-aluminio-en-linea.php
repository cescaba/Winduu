<?php
/**
 * Template Name: Ventana Correderas en Linea de Aluminio
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title' => 'Ventana corredera en línea<br>de aluminio WCLA',
            'description' => 'Una corredera pensada para cuando la arquitectura pide orden, proporción y continuidad. Líneas rectas, equilibrio visual y una presencia que acompaña espacios modernos y contemporáneos sin robar protagonismo a la luz ni al exterior.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-aluminio-linea-slide_1.png',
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
            'title' => 'Ventana corredera en línea<br>de aluminio WCLA',
            'description' => 'Más vidrio, menos interferencias. El marco de 75 mm y el cruce central reducido permiten ampliar la superficie acristalada y mejorar el comportamiento térmico, incluso en una tipología deslizante.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-aluminio-linea-slide_2.png',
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
            'title' => 'Ventana corredera en línea<br>de aluminio WCLA',
            'description' => 'La seguridad se nota en el gesto. El cierre multipunto de gancho refuerza la protección y la estabilidad del sistema. La manilla exclusiva, ergonómica y con apertura a 25º, está pensada para un uso diario cómodo y preciso.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-aluminio-linea-slide_3.png',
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
            'title' => 'Ventana corredera en línea<br>de aluminio WCLA',
            'description' => 'Ingeniería pensada para deslizar bien y aislar mejor. Los perfiles de aluminio incorporan núcleos de PVC con cámaras interiores que mejoran la eficiencia térmica y el confort, incluso en grandes superficies correderas.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-aluminio-linea-slide_4.png',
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
                'title' => 'Corredera en Línea de Aluminio',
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
                    'template' => 'page-ventanas-correderas-de-aluminio.php',
                ],
                'nav_links' => [
                    [
                        'label' => 'Corredera Elevable Aluminio',
                        'template' => 'page-ventanas-correderas-aluminio-elevable.php',

                    ],
                    [
                        'label' => 'Corredera Minimalista de Aluminio',
                        'template' => 'page-ventanas-correderas-aluminio-minimalista.php',
                    ],
                    [
                        'label' => 'Corredera en Línea de PVC',
                        'template' => 'page-ventanas-correderas-pvc-en-linea.php',
                    ],
                     [
                        'label' => 'Corredera Elevable de PVC',
                        'template' => 'page-ventanas-correderas-pvc-elevable.php',
                    ],
                    [
                        'label' => 'Corredera Fix&Move de PVC',
                        'template' => 'page-ventanas-correderas-pvc-fixmove.php',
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
                    'image' => get_template_directory_uri() . '/assets/images/corredera-en-linea.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/corredera-en-linea.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 45,
                            'title' => 'Aislamiento exterior',
                            'description' => 'Perfil optimizado para reducir pérdidas energéticas y mejorar el confort en fachada.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 52,
                            'y' => 49,
                            'title' => 'Herraje de seguridad',
                            'description' => 'Cierre multipunto de alto rendimiento para una apertura precisa y mayor protección.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 60,
                            'y' => 56,
                            'title' => 'Juntas de estanqueidad',
                            'description' => 'Sistema perimetral diseñado para maximizar estanqueidad frente a agua y viento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                    ],
                ],
                [
                    'id' => 'interior',
                    'label' => 'Interior',
                    'image' => get_template_directory_uri() . '/assets/images/corredera-en-linea.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/corredera-en-linea.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 43.5,
                            'x_mobile' => 32,
                            'y_mobile' => 19,
                            'title' => 'Titulo Detalle 1',
                            'description' => 'Carril inferior de aluminio clipado e intercambiable, pensado para soportar el uso diario, facilitar el mantenimiento y alargar la vida útil del sistema.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 50.5,
                            'y' => 44.7,
                            'x_mobile' => 52,
                            'y_mobile' => 21,
                            'title' => 'Titulo Detalle 2',
                            'description' => 'Carril inferior de aluminio clipado e intercambiable, pensado para soportar el uso diario, facilitar el mantenimiento y alargar la vida útil del sistema.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 56,
                            'y' => 51,
                            'x_mobile' => 61,
                            'y_mobile' => 33,
                            'title' => 'Titulo Detalle 3',
                            'description' => 'Perfilería de aluminio de alta calidad con rotura de puente térmico HiTech ABS, diseño multicámara y espesores de 1,5 mm, pensada para aportar mayor rigidez estructural y un aislamiento eficaz',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                        [
                            'number' => 4,
                            'x' => 48,
                            'y' => 56,
                            'x_mobile' => 46,
                            'y_mobile' => 35,
                            'title' => 'Titulo Detalle 4',
                            'description' => 'Perfilería de aluminio de alta calidad con rotura de puente térmico HiTech ABS, diseño multicámara y espesores de 1,5 mm, pensada para aportar mayor rigidez estructural y un aislamiento eficaz',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                        [
                            'number' => 5,
                            'x' => 40,
                            'y' => 65,
                            'x_mobile' => 33,
                            'y_mobile' => 56,
                            'title' => 'Titulo Detalle 5',
                            'description' => 'Perfilería de aluminio de alta calidad con rotura de puente térmico HiTech ABS, diseño multicámara y espesores de 1,5 mm, pensada para aportar mayor rigidez estructural y un aislamiento eficaz',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
                        ],
                        [
                            'number' => 6,
                            'x' => 60,
                            'y' => 65,
                            'x_mobile' => 67,
                            'y_mobile' => 48,
                            'title' => 'Titulo Detalle 6',
                            'description' => 'Perfilería de aluminio de alta calidad con rotura de puente térmico HiTech ABS, diseño multicámara y espesores de 1,5 mm, pensada para aportar mayor rigidez estructural y un aislamiento eficaz',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/corredera-en-linea-zoom.webp',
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
                'title' => 'Prestaciones Standard de nuestra corredera en línea de aluminio WCLA',
                'intro' => 'Ofrece un alto nivel de aislamiento térmico y acústico, con valores certificados según el Código Técnico de la Edificación. Su estanqueidad frente al aire y al agua garantiza un funcionamiento estable y fiable en el uso diario.',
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
                'description' => 'La ventana parte de un estándar muy alto. Las tres opciones PLUS permiten reforzar seguridad, silencio y control domótico cuando el proyecto lo exige. Personalízalo a tu gusto.',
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
                'text' => 'Conoce al detalle la practicable de aluminio <strong>WVPA Pro</strong>',
                'primary_text' => 'Descargar catálogo',
                'primary_modal_id' => 'ventanaspracticablesdealuminio',
                'primary_modal_system' => 'com14',
                'primary_file_target' => 'catalogo-wvpa-pro',
                'secondary_text' => 'Solicitar presupuesto',
                'secondary_template' => 'page-presupuesto.php',
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>

            <?php
            get_template_part('template-parts/components/COM10-color-showcase', null, [
                'color' => '#C1F945',
                'title' => 'Asómate a una amplia gama de colores',
                'intro' => 'Disponible en hasta 50 colores, agrupados en 5 tipos de acabados: lacados texturados, mates, anodizados y efecto madera. También en versión bicolor, para combinar libremente el color interior y exterior y adaptarse al estilo de cada proyecto.',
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
                        'name' => 'Manilla acodada',
                        'images' => [
                            'blanco' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-acodada.png',
                                'badge_dark' => false
                            ],
                            'negro' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-acodada.png',
                                'badge_dark' => false
                            ],
                            'plata' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-acodada.png',
                                'badge_dark' => true
                            ],
                        ]
                    ],[
                        'name' => 'Manilla delta flap',
                        'images' => [
                            'blanco' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-delta.png',
                                'badge_dark' => false
                            ],
                            'negro' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-delta.png',
                                'badge_dark' => false
                            ],
                            'plata' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-delta.png',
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
                    ],
                    [
                        'title' => '3 hojas',
                        'image' => get_template_directory_uri() . '/assets/images/3-hojas-corredera.webp',
                        'image_alt' => 'Apertura oscilo-batiente',
                    ],
                    [
                        'title' => '3 hojas',
                        'image' => get_template_directory_uri() . '/assets/images/3-hojas-corredera.webp',
                        'image_alt' => 'Apertura corredera',
                    ],
                    [
                        'title' => '3 hojas',
                        'image' => get_template_directory_uri() . '/assets/images/1-hoja-corredera.webp',
                        'image_alt' => 'Apertura pivotante',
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
                        'term' => 'Perfil de cruce reducido',
                        'definition' => 'El cruce es la zona donde se encuentran las hojas correderas. Al reducir su anchura, se incrementa la entrada de luz y se consigue una visión más limpia del exterior, sin renunciar a estabilidad ni estanqueidad.',
                    ],
                    [
                        'term' => 'Sistema multicámara',
                        'definition' => 'El perfil incorpora varias cámaras interiores que mejoran el comportamiento térmico y acústico. Este diseño aporta un equilibrio clave entre ligereza, rigidez estructural y aislamiento en el uso diario.',
                    ],
                    [
                        'term' => 'Cierre multipunto',
                        'definition' => 'El cierre multipunto reparte la presión de cierre en varios puntos del sistema. Esto mejora la estanqueidad, refuerza la seguridad y asegura un deslizamiento más estable y preciso con el paso del tiempo.',
                    ],
                    [
                        'term' => 'Rotura de puente térmico',
                        'definition' => 'En una corredera, el reto no es solo deslizar bien, sino aislar de verdad. La rotura de puente térmico separa el aluminio interior del exterior mediante un material aislante, reduciendo pérdidas de temperatura y mejorando el confort, incluso en sistemas deslizantes.',
                    ],
                ],
            ]);
            ?>
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'aluminio-corredera-en-linea',
                'display_origen' => 'Aluminio Corredera en Línea',
                'producto' => 'Aluminio Corredera en Línea',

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
                'subtitle' => 'Las dudas habituales antes de elegir una corredera como esta.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué diferencia hay entre esta corredera y una corredera básica?',
                        'a' => 'Parte de una solución mejor resuelta a nivel constructivo. Se nota en el deslizamiento, en la estabilidad del conjunto y en el nivel de aislamiento que ofrece frente a sistemas correderos más simples.'
                    ],
                    [
                        'q' => '¿Una corredera puede aislar bien del frío y del ruido?',
                        'a' => 'Respuesta de la pregunta 2.'
                    ],
                    [
                        'q' => '¿En qué tipo de espacios tiene más sentido una corredera como esta?',
                        'a' => 'Respuesta de la pregunta 3.'
                    ],
                    [
                        'q' => '¿Requiere mucho mantenimiento una corredera de aluminio?',
                        'a' => 'Respuesta de la pregunta 3.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <div class="producto-especial">
                            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Sobre esta ventana',
                'subtitle' => 'Lo que conviene saber de la ventana corredera en línea de aluminio WCLA.',
                'title_max_width' => '692px',
                'title_max_width_tablet' => '438px',
                'title_max_width_mobile' => '100%',
                'subtitle_max_width' => '692px',
                'subtitle_max_width_tablet' => '438px',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué aporta el perfil de cruce reducido?',
                        'a' => 'Permite aumentar la superficie de vidrio y mejorar la entrada de luz, ofreciendo una visión más limpia del exterior sin comprometer la estabilidad del sistema.'                    ],
                    [
                        'q' => '¿Cómo es el deslizamiento en el uso diario?',
                        'a' => 'Respuesta de la pregunta 2.'
                    ],
                    [
                        'q' => '¿Es adecuada para huecos amplios?',
                        'a' => 'Respuesta de la pregunta 3.'
                    ],
                    [
                        'q' => '¿Puedo personalizar el tipo de vidrio?',
                        'a' => 'Respuesta de la pregunta 3.'
                    ],
                     [
                        'q' => '¿Es una buena opción para viviendas habituales, no solo para proyectos singulares?',
                        'a' => 'Respuesta de la pregunta 3.'
                    ],
                ],
            ]); ?>
            </div>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
                        <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Información técnica',
                'subtitle' => 'Para perfiles técnios y profesionales.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué papel juega la rotura de puente térmico en una corredera?',
                        'a' => 'Reduce la transmisión térmica entre interior y exterior del perfil, mejorando el confort interior y evitando condensaciones.'
                    ],
                    [
                        'q' => '¿Qué ventaja ofrece el sistema multicámara?',
                        'a' => 'Respuesta de la pregunta 2.'
                    ],
                    [
                        'q' => '¿Para qué sirve el cierre multipunto en una corredera?',
                        'a' => 'Respuesta de la pregunta 3.'
                    ],
                    [
                        'q' => '¿Cumple con las exigencias normativas actuales?',
                        'a' => 'Respuesta de la pregunta 3.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>
