<?php
/**
 * Template Name: Ventana Correderas Fix&Move de PVC 
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    $slides_data = [
        [
            'title' => 'Ventana corredera hermética<br>de PVC WCHP',
            'description' => 'Una ventana corredera revolucionaria en su planteamiento técnico, capaz de cerrar con la estanqueidad de una practicable. Ofrece un nivel de protección frente a lluvia intensa y viento poco habitual en sistemas deslizantes, manteniendo la lógica de uso y espacio de una corredera.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-pvc-hermetica-slide_1.png',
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
            'title' => 'Ventana corredera hermética<br>de PVC WCHP',
            'description' => 'Aprovecha al máximo la entrada de luz y la superficie acristalada sin renunciar al rendimiento térmico y acústico. La junta perimetral de goma refuerza el sellado del conjunto, mejorando la estabilidad interior y la sensación de cierre firme.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-pvc-hermetica-slide_2.png',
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
            'title' => 'Ventana corredera hermética<br>de PVC WCHP',
            'description' => 'El sistema incorpora ruedas ocultas de accionamiento inteligente que permiten un deslizamiento suave y preciso. Una vez cerrada, la hoja ajusta de forma hermética, reforzando la estanqueidad del sistema sin comprometer la comodidad de uso.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-pvc-hermetica-slide_3.png',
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
            'title' => 'Ventana corredera hermética<br>de PVC WCHP',
            'description' => 'Fabricada con perfiles de PVC multicámara, con 5 cámaras en marco y hoja, e integrada con refuerzo interior de acero galvanizado para aportar rigidez estructural. La combinación de estructura reforzada y diseño técnico permite trabajar con un alto nivel de aislamiento térmico y acústico, manteniendo estabilidad y precisión en el tiempo.',
            'image' => get_template_directory_uri() . '/assets/images/backgrounds/corredera/bg-correderas-pvc-hermetica-slide_4.png',
            'button_primary_text' => 'Descargar catálogo',
            'button_primary_modal' => true,
            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
            'button_primary_file_target' => 'catalogo-wvpa-pro',
            'button_secondary_text' => 'Solicitar presupuesto',
            'button_secondary_template' => 'page-presupuesto.php',
            'button_secondary_text_color_hover' => '#C1F945',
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
                'title' => 'Corredera Fix&Move de PVC',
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
                        'label' => 'Corredera en Línea de Aluminio',
                        'template' => 'page-ventanas-correderas-aluminio-en-linea.php',
                    ],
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
                    'image' => get_template_directory_uri() . '/assets/images/correderas-fixmove.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/correderas-fixmove.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 45,
                            'title' => 'Aislamiento exterior',
                            'description' => 'Perfil optimizado para reducir pérdidas energéticas y mejorar el confort en fachada.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 52,
                            'y' => 49,
                            'title' => 'Herraje de seguridad',
                            'description' => 'Cierre multipunto de alto rendimiento para una apertura precisa y mayor protección.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 60,
                            'y' => 56,
                            'title' => 'Juntas de estanqueidad',
                            'description' => 'Sistema perimetral diseñado para maximizar estanqueidad frente a agua y viento.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                    ],
                ],
                [
                    'id' => 'interior',
                    'label' => 'Interior',
                    'image' => get_template_directory_uri() . '/assets/images/correderas-fixmove.webp',
                    'image_mobile' => get_template_directory_uri() . '/assets/images/correderas-fixmove.webp',
                    'points' => [
                        [
                            'number' => 1,
                            'x' => 40,
                            'y' => 43.5,
                            'x_mobile' => 32,
                            'y_mobile' => 19,
                            'title' => 'Titulo Detalle 1',
                            'description' => 'Profundidad de marco de 150 mm para dos carriles, una dimensión poco habitual en sistemas correderos de PVC. Esta configuración permite trabajar con mayor estabilidad estructural sin incrementar el impacto visual del conjunto.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                        [
                            'number' => 2,
                            'x' => 50.5,
                            'y' => 44.7,
                            'x_mobile' => 52,
                            'y_mobile' => 21,
                            'title' => 'Titulo Detalle 2',
                            'description' => 'Geometría de perfiles desarrollada para optimizar proporciones y superficie acristalada. Diseño enrasado, hoja más estilizada y mayor presencia de vidrio para una lectura arquitectónica más limpia.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                        [
                            'number' => 3,
                            'x' => 56,
                            'y' => 51,
                            'x_mobile' => 61,
                            'y_mobile' => 33,
                            'title' => 'Titulo Detalle 3',
                            'description' => 'Nivel de estanqueidad superior al habitual en correderas, con un comportamiento equiparable al de una ventana practicable en términos de sellado frente a aire y agua.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                        [
                            'number' => 4,
                            'x' => 48,
                            'y' => 56,
                            'x_mobile' => 46,
                            'y_mobile' => 35,
                            'title' => 'Titulo Detalle 4',
                            'description' => 'Altura visible reducida, especialmente en el fijo lateral, donde puede disminuir hasta un 50% el perfil visto, aumentando la entrada de luz natural.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                        [
                            'number' => 5,
                            'x' => 40,
                            'y' => 65,
                            'x_mobile' => 33,
                            'y_mobile' => 56,
                            'title' => 'Titulo Detalle 5',
                            'description' => 'Admite acristalamientos de hasta 52 mm, compatibles con configuraciones de doble o triple vidrio. Permite integrar soluciones de control solar, bajo emisivas, laminadas de seguridad o de privacidad según las exigencias técnicas del proyecto.',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove-zoom.webp',
                        ],
                        [
                            'number' => 6,
                            'x' => 60,
                            'y' => 65,
                            'x_mobile' => 67,
                            'y_mobile' => 48,
                            'title' => 'Titulo Detalle 6',
                            'description' => 'Perfilería de aluminio de alta calidad con rotura de puente térmico HiTech ABS, diseño multicámara y espesores de 1,5 mm, pensada para aportar mayor rigidez estructural y un aislamiento eficaz',
                            'zoom_image' => get_template_directory_uri() . '/assets/images/correderas-fixmove.webp'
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
                'title' => 'Prestaciones Standard de nuestra corredera hermética de PVC WCHP',
                'intro' => 'Ofrece de serie un nivel de aislamiento térmico y acústico superior al habitual en sistemas correderos, junto con una protección destacada frente a lluvia intensa y viento. Cumple con las exigencias del CTE según configuración y se posiciona como una de las soluciones técnicamente más avanzadas dentro de la carpintería de PVC.',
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
                'description' => 'Una ventana excelente de serie, con tres opciones PLUS que elevan sus prestaciones en seguridad, aislamiento acústico y domótica. Personalízala con las combinaciones que mejor se adapten a tus necesidades.',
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
                'text' => 'Conoce al detalle la corredora de PVC <strong>WCHP</strong>',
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
                'intro' => 'Colección Acrylcolor® con más de 60 tonalidades, incluidos metálicos exclusivos y acabados RealWood®. Disponible en versión bicolor (interior blanco, exterior personalizable).',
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
                        'term' => 'Sistema Hermético',
                        'definition' => 'Sistema corredero que combina el deslizamiento de una ventana corredera con un cierre de alta estanqueidad. Permite mover la hoja con suavidad y asegurar un sellado perimetral eficaz cuando está cerrada.',
                    ],
                    [
                        'term' => 'Junta perimetral de goma',
                        'definition' => 'Elemento de sellado continuo situado en el perímetro de la hoja. Mejora la estanqueidad frente al aire y la lluvia, reforzando el aislamiento térmico y acústico respecto a una corredera convencional.',
                    ],
                    [
                        'term' => 'Perfil multicámara',
                        'definition' => 'El interior del perfil está dividido en varias cámaras que reducen la transmisión de temperatura y ruido. Este diseño contribuye a mantener una mayor estabilidad térmica en el interior de la vivienda.',
                    ],
                    [
                        'term' => 'Refuerzo de acero galvanizado',
                        'definition' => 'Integrado en el interior del perfil para aportar rigidez estructural. Es clave para garantizar estabilidad, precisión en el deslizamiento y durabilidad en sistemas de grandes dimensiones.',
                    ],
                ],
            ]);
            ?>
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'pvc-corredera-fixmove',
                'display_origen' => 'PVC Corredera Fix&Move',
                'producto' => 'PVC Corredera Fix&Move',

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
                            <p class="com-metrics__label">Ventanas correderas instaladas cada año</p>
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
                'subtitle' => 'Las preguntas que suelen aparecer cuando se busca una corredera de PVC.',
                'title_max_width' => '692px',
                'title_max_width_tablet' => '438px',
                'title_max_width_mobile' => '100%',
                'subtitle_max_width' => '692px',
                'subtitle_max_width_tablet' => '438px',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿En qué se diferencia esta corredera de una corredera convencional?',
                        'a' => 'Incorpora un sistema de sellado perimetral que mejora notablemente la estanqueidad frente a aire y lluvia, acercando su comportamiento al de una ventana practicable.'
                    ],
                    [
                        'q' => '¿Es adecuada para zonas con lluvia intensa o viento frecuente?',
                        'a' => 'Sí. Está diseñada para ofrecer un nivel de protección superior al habitual en sistemas correderos, siempre en función de la configuración instalada.'
                    ],
                    [
                        'q' => '¿Pierde suavidad de uso al reforzar la estanqueidad?',
                        'a' => 'No. El sistema de ruedas ocultas permite un deslizamiento estable y preciso, manteniendo comodidad en la apertura y el cierre.'
                    ],
                    [
                        'q' => '¿Permite configuraciones de alto aislamiento térmico y acústico?',
                        'a' => 'Sí. Puede incorporar acristalamientos de hasta 52 mm, lo que permite trabajar con dobles o triples vidrios de alto rendimiento según las exigencias del proyecto.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
            <div class="producto-especial">
                            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Sobre esta ventana',
                'subtitle' => 'Lo que conviene saber de la ventana corredera hermética de PVC WCHP.',
                'title_max_width' => '692px',
                'title_max_width_tablet' => '438px',
                'title_max_width_mobile' => '100%',
                'subtitle_max_width' => '692px',
                'subtitle_max_width_tablet' => '438px',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Qué aporta el sistema hermético en el día a día?',
                        'a' => 'Combina la comodidad de una corredera con un cierre más hermético, mejorando la estabilidad interior frente a aire y lluvia.'
                    ],
                    [
                        'q' => '¿La junta perimetral marca realmente la diferencia?',
                        'a' => 'Sí. Refuerza el sellado en todo el perímetro de la hoja, lo que mejora la estanqueidad respecto a una corredera convencional.'
                    ],
                    [
                        'q' => '¿Es adecuada para grandes dimensiones?',
                        'a' => 'Sí. Su estructura reforzada con acero galvanizado permite trabajar con hojas de mayor tamaño manteniendo estabilidad y precisión.'
                    ],
                    [
                        'q' => '¿Mantiene buena entrada de luz pese a su nivel técnico?',
                        'a' => 'Sí. La reducción de perfil visible, especialmente en el fijo lateral, favorece una mayor superficie acristalada.'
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
                        'q' => '¿Qué profundidad tiene el marco?',
                        'a' => '150 mm para dos carriles, una dimensión que aporta estabilidad estructural a los sistemas correderos.'
                    ],
                    [
                        'q' => '¿Qué tipo de refuerzo incorpora?',
                        'a' => 'Refuerzo interior de acero galvanizado integrado en el perfil para garantizar rigidez y durabilidad.'
                    ],
                    [
                        'q' => '¿Qué espesor de vidrio admite?',
                        'a' => 'Hasta 52 mm en configuraciones de doble o triple acristalamiento.'
                    ],
                    [
                        'q' => '¿Cumple con las exigencias del CTE?',
                        'a' => 'Sí, según la configuración seleccionada del conjunto y del acristalamiento.'
                    ],
                ],
            ]); ?>
            <div class="espacio-arriba-page" data-header-theme="dark"></div>
        </main>

        <?php get_template_part('template-parts/footer-content'); ?>
    </div>

</div>

<?php get_footer('minimal'); ?>
