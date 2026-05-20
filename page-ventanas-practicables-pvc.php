<?php
/**
 * Template Name: Ventana Practicable de PVC 
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title' => 'Ventana practicable<br>de PVC WVPP',
            'description' => 'Una ventana de PVC pensada para ofrecer aislamiento real y estabilidad a largo plazo. Diseño rectilíneo, proporciones limpias y un comportamiento térmico y acústico que se nota en el día a día.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable-pvc/bg-practicable-pvc-slide_1.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
            'scroll_down_text' => 'Scroll Down',
            'content_theme' => 'white',
            'scroll_down_theme' => 'white',
        ],
        [
            'title' => 'Ventana practicable<br>de PVC WVPP',
            'description' => 'Fabricada en PVC con refuerzo interior de acero galvanizado y estructura multicámara. El perfil incorpora núcleo reciclado y soluciones orientadas a reducir el impacto ambiental sin comprometer rendimiento. La alineación entre hoja y marco genera una lectura visual limpia y contemporánea.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable-pvc/bg-practicable-pvc-slide_2.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
            'scroll_down_text' => 'Scroll Down',
            'content_theme' => 'white',
            'scroll_down_theme' => 'white',
        ],
        [
            'title' => 'Ventana practicable<br>de PVC WVPP',
            'description' => 'Disponible en versiones practicable, oscilobatiente o fija. La hoja reforzada permite trabajar con dimensiones generosas dentro de los límites óptimos del PVC, manteniendo estabilidad y precisión en el cierre.
',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable-pvc/bg-practicable-pvc-slide_3.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
            'scroll_down_text' => 'Scroll Down',
            'content_theme' => 'white',
            'scroll_down_theme' => 'white',
        ],
        [
            'title' => 'Ventana practicable<br>de PVC WVPP',
            'description' => 'El sistema integra 6 cámaras en el marco y 5 en la hoja, junto con una junta central que interrumpe el flujo térmico entre interior y exterior. El resultado es una ventana que mantiene la temperatura estable y reduce el ruido exterior sin depender únicamente del vidrio.
',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/practicable-pvc/bg-practicable-pvc-slide_4.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
            'scroll_down_text' => 'Scroll Down',
            'scroll_down_theme' => 'white',
            'content_theme' => 'white'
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
                'title' => 'Practicable de PVC',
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
                    'template' => 'page-ventanas-practicables-de-pvc.php',
                ],
                'nav_links' => [
                    [
                        'label' => 'Practicable Pro de Aluminio',
                        'template' => 'page-ventanas-practicables-aluminio-pro.php',
                    ],
                    [
                        'label' => 'Practicable de Aluminio',
                        'template' => 'page-ventanas-practicables-aluminio.php',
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
                    'image' => get_template_directory_uri() . '/assets/images/puerta-entrada-pro.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/ejem_practi_pro_descubrir_movil.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 45,
                            'title' => 'Aislamiento exterior',
                            'description' => 'Perfil optimizado para reducir pérdidas energéticas y mejorar el confort en fachada.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-1.png',
                        ],
                        [
                            'number' => 2,
                            'x' => 52,
                            'y' => 49,
                            'title' => 'Herraje de seguridad',
                            'description' => 'Cierre multipunto de alto rendimiento para una apertura precisa y mayor protección.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-2.png',
                        ],
                        [
                            'number' => 3,
                            'x' => 60,
                            'y' => 56,
                            'title' => 'Juntas de estanqueidad',
                            'description' => 'Sistema perimetral diseñado para maximizar estanqueidad frente a agua y viento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-1.png',
                        ],
                    ],
                ],
                [
                    'id' => 'interior',
                    'label' => 'Interior',
                    'image' => get_template_directory_uri() . '/assets/images/ejem_practicables_pro_descubrir.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/ejem_practi_pro_descubrir_movil.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 43.5,
                            'x_mobile' => 32,
                            'y_mobile' => 19,
                            'title' => 'Detalle 1',
                            'description' => 'El perfil incorpora núcleo reciclado y puede configurarse en versión BALANCE, con PVC de base biológica. Una forma real de reducir emisiones de CO₂ sin comprometer estabilidad ni rendimiento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ejem_practi_pro_detalle.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 50.5,
                            'y' => 44.7,
                            'x_mobile' => 52,
                            'y_mobile' => 21,
                            'title' => 'Detalle 2',
                            'description' => 'Líneas rectas, cantos a 90° y una alineación precisa entre hoja y marco. Para proyectos que buscan un perfil más ligero visualmente, existe una versión reducida con solo 102 mm visibles.
',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-1.png',
                        ],
                        [
                            'number' => 3,
                            'x' => 56,
                            'y' => 51,
                            'x_mobile' => 61,
                            'y_mobile' => 33,
                            'title' => 'Detalle 3',
                            'description' => 'Herraje de canal 16 con múltiples puntos de cierre que refuerzan la estanqueidad y la seguridad. Su profundidad de 74 mm facilita la instalación en rehabilitación sin alterar la estructura existente.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-2.png',
                        ],
                        [
                            'number' => 4,
                            'x' => 48,
                            'y' => 56,
                            'x_mobile' => 46,
                            'y_mobile' => 35,
                            'title' => 'Detalle 4',
                            'description' => 'La tecnología Acrylcolor® integra el color en la propia superficie del perfil. Resiste rayaduras, mantiene el tono con el paso del tiempo y requiere muy poco mantenimiento.
',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-2.png',
                        ],
                        [
                            'number' => 5,
                            'x' => 40,
                            'y' => 65,
                            'x_mobile' => 33,
                            'y_mobile' => 56,
                            'title' => 'Detalle 5',
                            'description' => 'Admite vidrios dobles o triples hasta 48 mm de espesor. Permite incorporar soluciones bajo emisivas, de control solar, laminadas de seguridad o acústicas según las exigencias del proyecto.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-2.png',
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
                'title' => 'Prestaciones Standard de nuestra practicable de PVC WVPP',
                'intro' => 'Ventana de PVC que aísla bien, cierra mejor y mantiene la temperatura estable. Ofrece buen rendimiento térmico y acústico, una estanqueidad fiable y un planteamiento sostenible a un precio coherente.',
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
                'description' => 'Una ventana excelente, con tres opciones PLUS, para llevar el sistema más allá del estándar, incorporando mejoras en seguridad, acústica y automatización.',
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
                'text' => 'Conoce al detalle la practicable de PVC <strong>WVPP</strong>',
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
                'intro' => 'Amplio catálogo de más de 60 tonos Acrylcolor®, incluyendo colores metálicos exclusivos. Disponible en versiones bicolor acabados RealWood® efecto madera o lacados mates y ultra mate.
',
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
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/7016.webp'
                    ],
                    [
                        'name' => '9010 Real Wood',
                        'category_slug' => 'acrycolor',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/9010.webp'
                    ],
                    [
                        'name' => 'Ginger Real Wood',
                        'category_slug' => 'mate',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/Ginger.webp'
                    ],
                    [
                        'name' => 'Honey Real Wood',
                        'category_slug' => 'mate',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/honey.webp'
                    ],
                    [
                        'name' => 'Weissbach Real Wood',
                        'category_slug' => 'mate',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/weissbah.webp'
                    ],
                    [
                        'name' => 'Woodec Sheffield Real Wood',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/woodec.webp'
                    ],
                    [
                        'name' => 'Woodec Turner Malt Real Wood',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/woodec_turner.webp'
                    ],
                    [
                        'name' => 'Woode Turner Tofee Real Wood',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/woodec-tuerner-tofee.webp'
                    ],
                    [
                        'name' => 'Abeto de Douglas Veteado',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/abeto.webp'
                    ],
                    [
                        'name' => 'AnTeak',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/anteak.webp'
                    ],
                    [
                        'name' => 'Meranti',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/meranti.webp'
                    ],
                    [
                        'name' => 'Nuez',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/nuez.webp',
                    ],
                    [
                        'name' => 'Oregón',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/oregon.webp',
                    ],
                    [
                        'name' => 'Pino Negro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/pino.webp',
                    ],
                    [
                        'name' => 'Roble Claro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble.webp',
                    ],
                    [
                        'name' => 'Roble Sheffield',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-sheffield.webp'
                    ],
                    [
                        'name' => 'Roble Negro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-negro.webp',
                    ],
                    [
                        'name' => 'Roble Oscuro',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-oscuro.webp',
                    ],
                    [
                        'name' => 'Roble Rústico',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-rustico.webp',
                    ],
                    [
                        'name' => 'Winchester',
                        'category_slug' => 'madera',
                        'category_name' => 'FOLLADO EFECTO MADERA',
                        'img' => get_template_directory_uri() . '/assets/images/pvc/roble-sheffield.webp',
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
                ],
                'products' => [
                    [
                        'name' => 'Manilla Recta',
                        'images' => [
                            'blanco' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-recta-pvc.png',
                                'badge_dark' => false
                            ],
                            'negro' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-recta-pvc.png',
                                'badge_dark' => false
                            ],
                            'plata' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-recta-pvc.png',
                                'badge_dark' => true
                            ],
                        ]
                    ],
                    [
                        'name' => 'Manilla Minimalista',
                        'images' => [
                            'blanco' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-minimalista-pvc.png',
                                'badge_dark' => false
                            ],
                            'negro' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-minimalista-pvc.png',
                                'badge_dark' => false
                            ],
                            'plata' => [
                                'url' => get_template_directory_uri() . '/assets/images/manilla-minimalista-pvc.png',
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
                        'title' => 'Corredera',
                        'image' => get_template_directory_uri() . '/assets/images/practicable-ejemplo.webp',
                        'image_alt' => 'Apertura corredera',
                    ],
                    [
                        'title' => 'Pivotante',
                        'image' => get_template_directory_uri() . '/assets/images/oscilo-ejemplo.webp',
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
                        'term' => 'Perfil multicámara',
                        'definition' => 'El interior del perfil no es macizo. Está dividido en varias cámaras que ayudan a frenar la transmisión del frío, el calor y el ruido. Este diseño mejora el aislamiento y contribuye a mantener la temperatura interior más estable.
',
                    ],
                    [
                        'term' => 'Refuerzo de acero galvanizado',
                        'definition' => 'En el interior del perfil se integra un refuerzo de acero que aporta rigidez estructural. Es lo que permite que la ventana mantenga su forma, funcione con precisión y trabaje con seguridad incluso en tamaños mayores.',
                    ],
                    [
                        'term' => 'Junta central',
                        'definition' => 'Es la barrera adicional situada entre hoja y marco que mejora el sellado. Ayuda a reducir filtraciones de aire y agua y refuerza la sensación de cierre sólido cuando la ventana está cerrada.',
                    ],
                    [
                        'term' => 'Acrylcolor®',
                        'definition' => 'Acabado de color integrado en el propio material, no aplicado como una simple capa superficial. Ofrece mayor resistencia al rayado, estabilidad frente al sol y un mantenimiento mínimo a lo largo del tiempo.',
                    ],
                ],
            ]);
            ?>
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'pvc-practicable',
                'display_origen' => 'PVC Practicable',
                'producto' => 'PVC Practicable',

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
                'subtitle' => 'Las preguntas que suelen aparecer cuando se busca una practicable contundente.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Voy a notar la diferencia frente a una ventana antigua de PVC?',
                        'a' => 'Sí. La mejora se nota en el cierre, en la estabilidad térmica y en la sensación de ajuste. Una ventana actual bien construida reduce filtraciones y mejora el confort interior.
'
                    ],
                    [
                        'q' => '¿Aísla bien aunque no sea aluminio?',
                        'a' => 'Sí. El aislamiento no depende del material visible, sino del sistema completo. El diseño multicámara, el refuerzo interior y el sellado influyen directamente en el resultado.'
                    ],
                    [
                        'q' => '¿Es una buena opción para dormitorios o despachos?',
                        'a' => 'Sí. Es una tipología especialmente adecuada para espacios donde el confort térmico y acústico importa.
'
                    ],
                    [
                        'q' => '¿Qué mantenimiento requiere?',
                        'a' => 'Muy poco. El PVC no necesita barnices ni tratamientos periódicos. Basta con una limpieza habitual y revisión del herraje.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <div class="producto-especial">
                <?php
                get_template_part('template-parts/components/COM09-faq', null, [
                    'title' => 'Sobre esta ventana',
                    'subtitle' => 'Lo que conviene saber de la ventana practicable de PVC WVPP',
                    'open_first' => true,
                    'items' => [
                        [
                            'q' => '¿Qué aporta el perfil multicámara en este modelo?',
                            'a' => 'Mejora el aislamiento térmico y acústico al dividir el interior del perfil en cámaras que reducen la transmisión de temperatura.'
                        ],
                        [
                            'q' => '¿El refuerzo de acero es realmente necesario?',
                            'a' => 'Sí. Aporta rigidez estructural y estabilidad, especialmente en tamaños mayores o con uso frecuente.
'
                        ],
                        [
                            'q' => '¿Se puede instalar en rehabilitación?',
                            'a' => 'Sí. Su profundidad de 74 mm la hace compatible con muchos proyectos de sustitución.
'
                        ],
                        [
                            'q' => '¿Puedo elegir el tipo de vidrio?',
                            'a' => 'Sí. Se puede configurar con dobles o triples acristalamientos, incluyendo opciones bajo emisivas, de control solar o de seguridad.
'
                        ],
                        [
                            'q' => '¿Está disponible en acabado bicolor?',
                            'a' => 'Sí, con interior blanco y exterior en el color elegido, según las opciones disponibles del sistema.'
                        ],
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
                        'q' => '¿Qué significa que tenga estanqueidad al aire y al agua?',
                        'a' => 'Que el sistema está diseñado para reducir filtraciones en condiciones de viento o lluvia, mejorando confort y durabilidad.'
                    ],
                    [
                        'q' => '¿Qué espesor máximo de vidrio admite?',
                        'a' => 'Hasta 48 mm, lo que permite configuraciones de alto rendimiento térmico y acústico.'
                    ],
                    [
                        'q' => '¿Qué es el herraje de canal 16?',
                        'a' => 'Es un sistema estándar europeo que permite múltiples puntos de cierre y un ajuste más preciso.'
                    ],
                    [
                        'q' => '¿Es compatible con viviendas de alta eficiencia energética?',
                        'a' => 'Sí, dependiendo de la configuración del vidrio y del conjunto instalado.
'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>