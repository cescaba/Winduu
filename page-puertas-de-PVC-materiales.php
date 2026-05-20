<?php
/**
 * Template Name: Puerta de PVC Materiales
 * @package winduu
 */

get_header(); ?>
<div class="site-content">
    <main id="primary">
        <?php
        get_template_part('template-parts/components/slider-horizontal-header-text', null, [
            'slider_id' => 'mi-header-slider',
            'theme' => 'light',
            'slides_data' => [
                [
                    'title' => 'Puertas de PVC',
                    'description' => 'Pensadas para rendir en obra desde el primer momento. Las puertas de PVC Winduu combinan aislamiento, ligereza y resistencia para facilitar la instalación y asegurar un resultado fiable a largo plazo.',
                    'image' => get_template_directory_uri() . '/assets/images/puertas-de-pvc-materiales.webp',

                ],
                [
                    'title' => 'Puertas de PVC.',
                    'description' => 'Sistemas que se adaptan a diferentes formas de trabajar y niveles de exigencia. Desde soluciones más funcionales hasta configuraciones con mayores prestaciones, siempre con foco en el aislamiento, la durabilidad y una ejecución ágil en obra.',
                    'image' => get_template_directory_uri() . '/assets/images/puertas-de-pvc-materiales.webp',

                ],
                [
                    'title' => 'Puertas <br> de PVC',
                    'description' => 'Texto Descriptivo.',
                    'image' => get_template_directory_uri() . '/assets/images/puertas-de-pvc-materiales.webp',

                ],
                [
                    'title' => 'Puertas <br> de PVC',
                    'description' => 'Texto Descriptivo.',
                    'image' => get_template_directory_uri() . '/assets/images/puertas-de-pvc-materiales.webp',

                ]
            ],
        ]);
        ?>

        <?php

        $com29_args = [
            'title' => 'Descubre nuestras puertas de PVC',
            'intro' => 'Sistemas que se adaptan a diferentes formas de trabajar y niveles de exigencia. Desde soluciones más funcionales hasta configuraciones con mayores prestaciones, siempre con foco en el aislamiento, la durabilidad y una ejecución ágil en obra.',
            'card_bg' => '#EAE5E0', 
            'card_title_color' => '#1A1A1A',
            'card_desc_color' => '#1A1A1A',
            'btn_bg' => '#6E7894',
            'btn_hover_bg' => '#38425C', 
            'btn_text_color' => '#FFFFFF',
            'items' => [
                [
                    'title' => 'Puerta de Entrada ',
                    'description' => 'Una solución versátil que se adapta a cada proyecto, combinando paneles, vidrio y acabados según el diseño de la vivienda. Ofrece un buen nivel de aislamiento térmico y acústico, con una estructura ligera que facilita la instalación y asegura un comportamiento fiable en el uso diario.',
                    'image' => get_template_directory_uri() . '/assets/images/puerta-pvc-entrada.webp',
                    'page_template' => 'page-puertas-pvc-entrada.php',  

                ]
            ],
        ];

        get_template_part('template-parts/components/COM29-product-grid', null, $com29_args);
        ?>

        <?php
        get_template_part('template-parts/components/COM05-beneficios', null, [
            'title' => '¿Por qué optar por puertas de PVC?',
            'intro' => 'Las puertas de PVC son una opción eficiente, duradera y muy versátil para todo tipo de viviendas. Destacan por un excelente aislamiento térmico y acústico, lo que se traduce en mayor confort y ahorro energético.',
            'title_max_width' => '500px',
            'title_max_width_tablet' => '389px',
            'card-bg' => '#EAE5E0',
            'card-text-color' => '#1A1A1A',
            'icon-box' => false,
            'icon-color' => '#6E7894',
            'items' => [
                [
                    'title' => 'Eficientes',
                    'text' => 'Máximo aislamiento frente al frío, al calor y al ruido, optimizando el consumo energético.',
                    'icon_svg' => '<svg width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M3 17.8547L4.812 19.6667L9.34133 13.7773" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M3 7.85468L4.812 9.66668L9.34133 3.77734" stroke="currentColor"
                                            stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13 7H21.6667" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                        <path d="M13 17H21.6667" stroke="currentColor" stroke-width="1.5"
                                            stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>',
                ],
                [
                    'title' => 'Resistentes',
                    'text' => 'Mantienen su forma y propiedades con el paso del tiempo, incluso en condiciones climáticas exigentes.',
                    'icon_svg' => '<svg width="24" height="24"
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
                                    </svg>',
                ],
                [
                    'title' => 'Seguras',
                    'text' => 'Posibilidad de incorporar refuerzos de acero galvanizado y cerraduras multipunto para aumentar la protección.',
                    'icon_svg' => '<svg width="19" height="21"
                                        viewBox="0 0 19 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M16.84 3.77967L11.1733 0.493C10.0373 -0.164333 8.62933 -0.164333 7.49333 0.493L1.82667 3.77967C0.7 4.433 0 5.649 0 6.95033V13.545C0 14.8477 0.7 16.0623 1.82667 16.717L7.49333 20.0037C8.06133 20.333 8.69733 20.497 9.33333 20.497C9.96933 20.497 10.6053 20.3317 11.1733 20.0037L16.84 16.717C17.9667 16.0637 18.6667 14.8477 18.6667 13.5463V6.95167C18.6667 5.649 17.9667 4.43433 16.84 3.77967ZM9.33333 13.249C7.676 13.249 6.33333 11.9063 6.33333 10.249C6.33333 8.59167 7.676 7.249 9.33333 7.249C10.9907 7.249 12.3333 8.59167 12.3333 10.249C12.3333 11.9063 10.9907 13.249 9.33333 13.249Z"
                                            fill="currentColor" />
                                    </svg>',
                ],
                [
                    'title' => 'Sostenibles',
                    'text' => 'Más eficientes energéticamente, lo que permite reducir el consumo y mejorar la rentabilidad de cada proyecto.',
                    'icon_svg' => '<svg width="24" height="24"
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
                                    </svg>',
                ],
            ],
        ]); ?>

        <!-- Zona de navegación por tipo de ventana -->
        <div class="ventanas-nav-zone">
            <div id="section-practicables">
                <?php
                $mis_items = [
                    
                    [
                        'title' => 'Puerta de Entrada',
                        'description' => 'Diseñadas para adaptarse a cualquier estilo, permiten combinar paneles de aluminio y vidrio, con múltiples opciones de color, acabado y herrajes.',
                        'images' => [
                            'interior' => get_template_directory_uri() . '/assets/images/puerta-entrada-ppp.webp',
                            'exterior' => get_template_directory_uri() . '/assets/images/puerta-entrada-ppp.webp',
                            'detalle' => get_template_directory_uri() . '/assets/images/puerta-entrada-ppp.webp',
                        ],
                        'page_template' => 'page-puertas-pvc-entrada.php',
                        'pdf' => 'ventanaspracticablesdealuminio'
                    ],
                ];

                get_template_part('template-parts/components/COM06-solutions-showcase', null, [
                    'color' => '#6E7894',
                    'text_color' => '#FFFFFF',
                    'title' => 'Puertas de PVC con tecnología de alto nivel',
                    'intro' => 'Nuestras puertas de PVC, están fabricadas con tecnología alemana de soldadura de huella cero, exclusiva en Catalunya. Garantiza un acabado premium, con juntas invisibles y una estética comparable al aluminio, pero con las ventajas de aislamiento del PVC. Además, permite alcanzar una resistencia estructural hasta un 70 % superior a las soluciones convencionales en PVC.',
                    'modal_target' => 'ventanaspracticablesdealuminio',
                    'items' => $mis_items,
                ]);
                ?>

                <section class="technical-details-section" data-header-theme="dark">
                    <div class="container">

                        <div class="technical-details-section__header">
                            <h2 class="technical-details-section__title">
                                Detalles técnicos
                            </h2>
                        </div>

                        <div class="technical-details-section__grid">
                    <?php
                    // Tarjeta 1
                    get_template_part(
                        'template-parts/components/modal-detalle-tecnico-split',
                        null,
                        [
                            'title' => 'Puerta de Entrada Pro',
                            'subtitle' => 'WINDUU WPEA PRO',
                            'items' => [
                                ['label' => 'APERTURA MÁXIMA', 'value' => '1,2 W/m²K'],
                                ['label' => 'NÚMERO DE HOJAS', 'value' => '4'],
                                ['label' => 'PROTECCIÓN TÉRMICA', 'value' => 'C5'],
                                ['label' => 'SEGURIDAD DE SERIE', 'value' => 'E2100'],
                                ['label' => 'PROTECCIÓN ACÚSTICA DE SERIE', 'value' => '100 kg/hoja'],
                                ['label' => 'PESO MÁXIMO DE LA HOJA', 'value' => '10 kg'],
                            ]
                        ]
                    );

                    ?>

                        </div>

                    </div>
                </section>

            </div><!-- /#section-practicables -->
        </div><!-- /.ventanas-nav-zone -->

        <!-- Sección COM03 - Plus Control -->
        <section class="plus-control-section" data-header-theme="dark">
            <div class="container">
                <?php
                get_template_part('template-parts/elementos/encabezado-seccion', null, [
                    'title' => 'Con opciones PLUS',
                    'subtitle' => 'Seguridad y control al máximo nivel: abre tu puerta a distancia o con huella o código, gracias a nuestras opciones domóticas.',
                    'title_max_width' => '550px',
                    'title_max_width_tablet' => '438px',
                    'subtitle_max_width' => '692px',
                    'subtitle_max_width_tablet' => '546px',
                ]);
                ?>
                <div class="plus-control-section__grid">
                    <?php
                    get_template_part('template-parts/components/COM03-plus-control', null, [
                        'title' => 'Plus Control',
                        'description' => 'Con opciones de domótica para abrir o cerrar la puerta a distancia, o mediante teclado numérico o huella dactilar.',
                        'link_text' => 'LEER MÁS',
                        'link_url' => '#',
                        'is_expanded' => false,
                        'modal_target' => 'modalPlusPuertasDeAluminioMateriales',
                        'modal_tab' => 'control',

                    ]);

                    get_template_part('template-parts/components/COM03-plus-control', null, [
                        'title' => 'Plus Urban',
                        'description' => 'No disponible.',
                        'link_text' => 'LEER MÁS',
                        'is_expanded' => false,
                        'is_disabled' => true,

                    ]);

                    get_template_part('template-parts/components/COM03-plus-control', null, [
                        'title' => 'Plus Secure',
                        'description' => 'Cerradura multipunto con hasta 3 puntos de cierre, manual o automática.Al cerrar la puerta, los pestillos se bloquean sin necesidad de usar la llave.',
                        'link_text' => 'LEER MÁS',
                        'link_url' => '#',
                        'is_expanded' => false,
                        'modal_target' => 'modalPlusPuertasDeAluminioMateriales',
                        'modal_tab' => 'secure',
                    ]);
                    ?>
                </div>
            </div>
        </section>
        <?php
        get_template_part('template-parts/components/COM08-store-locator', null, [
            'title' => 'Encuentra una tienda de nuestra red profesional',
            'subtitle' => 'Ciudad, calle, código postal',
                                   'title_max_width' => '407px',
            'title_max_width_tablet' => '100%',
            'stores' => winduu_get_store_locator_stores(),
        ]); ?>


            <?php
            get_template_part('template-parts/components/COM02-cartas-transparentes', null, [
                'title' => 'Asómate a un mundo ',
                'subtitle' => '',
                'columns' => 3,
                'cards' => [
                    [
                        'title' => 'Sostenible',
                        'description' => 'Puertas de PVC que mejoran la eficiencia de tu hogar. Consigues más confort y menos consumo energético.',
                        'image' => get_template_directory_uri() . '/assets/images/sostenibilidad/sostenible.webp',
                    ],
                    [
                        'title' => 'Seguro',
                        'description' => 'Puertas que refuerzan tu casa con cierres precisos y opciones premium de blindaje. Protección real sin alterar el diseño.',
                        'image' => get_template_directory_uri() . '/assets/images/sostenibilidad/seguro.webp',
                    ],
                    [
                        'title' => 'Tranquilo',
                        'description' => 'Puertas que reducen el ruido urbano con aislamiento acústico avanzado. Opciones premium que devuelven la calma incluso en entornos exigentes.',
                        'image' => get_template_directory_uri() . '/assets/images/sostenibilidad/tranquilo.webp',
                    ],
                ]
            ]);
            ?>

        <?php
        get_template_part('template-parts/components/COM09-faq', null, [
            'title' => 'Preguntas frecuentes',
            'open_first' => true,
            'items' => [
                [
                    'q' => '1. ¿Por qué el PVC ofrece mejor aislamiento que otros materiales?',
                    'a' => 'Por su estructura multicámara, que reduce la transmisión térmica y acústica. Esto ayuda a mantener una temperatura interior más estable'
                ],
                [
                    'q' => '2. ¿Qué papel tiene el refuerzo interior en las puertas de PVC?',
                    'a' => 'El refuerzo, normalmente de acero galvanizado, aporta estabilidad estructural y evita deformaciones, especialmente en puertas de mayor tamaño o uso frecuente.'
                ],
                [
                    'q' => '3. ¿El PVC es una buena opción para mejorar la eficiencia energética?',
                    'a' => 'Sí. Su capacidad de aislamiento contribuye directamente a reducir el consumo energético en la vivienda.'
                ],
                 [
                    'q' => '4. ¿Qué diferencia hay entre un PVC estándar y uno de alto nivel como Winduu?',
                    'a' => 'La diferencia está en el sistema: tecnología de fabricación, acabado y resistencia estructural. En este caso, permite mayor durabilidad, mejor ajuste y un rendimiento más estable en el tiempo.'
                ]
            ],
        ]); ?>
        <div class="espacio-blanco" data-header-theme="dark"></div>
        <?php get_template_part('template-parts/components/popup/modal-plus-puertas-de-aluminio-materiales'); ?>
    </main>
</div>
<?php get_footer(); ?>
