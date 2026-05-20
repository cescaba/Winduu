<?php
/**
 * Template Name: Ventanas Practicables de Aluminio Subcategoria
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <main id="primary">
        <?php
        get_template_part('template-parts/components/slider-horizontal-header', null, [
            'slider_id' => 'mi-header-slider',
            'slides_data' => [
                [
                    'title' => 'Ventanas practicables<br>de aluminio',
                    'description' => 'Combinan una estética moderna, con el excelente
rendimiento. Su perfil de aluminio exclusivo, con cámara múltiple, ofrecen un comportamiento térmico equivalente a las ventanas de PVC o madera, con la resistencia y belleza propias del aluminio. Aquí el diseño no compite con el rendimiento. Van de la mano.
',
                    'image' => get_template_directory_uri() . '/assets/images/ventanas-practicables-alu.png',
                    'button_primary_text' => 'Descargar catálogo',
                    'button_primary_modal' => true,
                    'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
                    'button_secondary_template' => 'page-presupuesto.php',  
                    'button_secondary_text' => 'Solicitar presupuesto',
                ],
                                [
                    'title' => 'Ventanas practicables<br>de aluminio',
                    'description' => 'Combinan una estética moderna, con el excelente
rendimiento. Su perfil de aluminio exclusivo, con cámara múltiple, ofrecen un comportamiento térmico equivalente a las ventanas de PVC o madera, pero con la belleza y resistencia de las ventanas de aluminio.',
                    'image' => get_template_directory_uri() . '/assets/images/ventanas-practicables-alu.png',
                    'button_primary_text' => 'Descargar catálogo',
                    'button_primary_modal' => true,
                    'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
                    'button_secondary_template' => 'page-presupuesto.php', 
                    'button_secondary_text' => 'Solicitar presupuesto',
                ],
                 [
                     'title' => 'Ventanas practicables de aluminio',
                     'description' => 'Combinan una estética moderna, con el excelente
 rendimiento. Su perfil de aluminio exclusivo, con cámara múltiple, ofrecen un comportamiento térmico equivalente a las ventanas de PVC o madera, pero con la belleza y resistencia de las ventanas de aluminio.',
                     'image' => get_template_directory_uri() . '/assets/images/ventanas-practicables-alu.png',
                     'button_primary_text' => 'Descargar catálogo',
                     'button_primary_modal' => true,
                     'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
                     'button_secondary_template' => 'page-presupuesto.php', 
                     'button_secondary_text' => 'Solicitar presupuesto',
                 ],
                 [
                    'title' => 'Ventanas practicables de aluminio',
                     'description' => 'Combinan una estética moderna, con el excelente
 rendimiento. Su perfil de aluminio exclusivo, con cámara múltiple, ofrecen un comportamiento térmico equivalente a las ventanas de PVC o madera, pero con la belleza y resistencia de las ventanas de aluminio.',
                     'image' => get_template_directory_uri() . '/assets/images/ventanas-practicables-alu.png',
                     'button_primary_text' => 'Descargar catálogo',
                     'button_primary_modal' => true,
                     'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
                     'button_secondary_template' => 'page-presupuesto.php', 
                     'button_secondary_text' => 'Solicitar presupuesto',
                 ],
            ],
        ]);
        ?>
<div class="espacio-arriba-page" data-header-theme="dark"></div>
        <?php
            $mis_items = [
                [
                    'title' => 'Practicable Pro',
                    'description' => 'Perfil de aluminio con rotura de puente térmico en ABS: Mayor aislamiento térmico y rigidez para grandes dimensiones.',
                    'images' => [
                        'interior' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-1.png',
                        'exterior' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-2.png',
                        'detalle'  => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-1.png',
                    ],
                    'page_template' => 'page-ventanas-practicables-aluminio-pro.php',
                    'pdf' => 'ventanaspracticablesdealuminio'
                ],
                [
                    'title' => 'Practicable',
                    'description' => 'Perfil de aluminio con rotura de puente térmico en poliamida High Tech y PVC. Ofrece un excelente aislamiento, resistencia y ligereza estructural.',
                    'images' => [
                        'interior' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-2.png',
                        'exterior' => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-1.png',
                        'detalle'  => get_template_directory_uri() . '/assets/images/ventana-practicable-aluminio-2.png',
                    ],
                    'page_template' => 'page-ventanas-practicables-aluminio.php',
                    'pdf' => 'ventanaspracticablesdealuminio'
                ],
            ];

            get_template_part('template-parts/components/COM06-solutions-showcase', null, [
                'color' => '#C1F945',
                'title' => 'Descubre nuestras practicables de aluminio',
                'intro' => 'Disponibles en versión estándar con puente térmico en poliamida y en versión Pro con mayor rigidez para grandes dimensiones. Ambas ofrecen alta durabilidad, diseño robusto y el excelente aislamiento de las ventanas de aluminio Winduu.',
                'modal_target' => 'ventanaspracticablesdealuminio',
                'items' => $mis_items,
            ]);
        ?>



       <!-- Bloque de especificaciones tecnicas del producto -->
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
                'template-parts/components/modal-detalle-tecnico',
                null,
                [
                    'title' => 'Practicable Pro',
                    'subtitle' => 'WINDUU WVPA PRO',
                    'items' => [
                        ['label' => 'PROFUNDIDAD DEL MARCO', 'value' => '1,2 W/m²K'],
                        ['label' => 'PROFUNDIDAD DE LA HOJA', 'value' => '4'],
                        ['label' => 'PESO MÁXIMO DE LA HOJA', 'value' => 'C5'],
                        ['label' => 'ACRISTALAMIENTO MÁXIMO', 'value' => 'E2100'],
                        ['label' => 'ESPESOR GENERAL', 'value' => '100 kg/hoja'],
                        ['label' => 'PESO MÁXIMO DE LA HOJA', 'value' => '10 kg'],
                    ]
                ]
            );

            // Tarjeta 2
            get_template_part(
                'template-parts/components/modal-detalle-tecnico',
                null,
                [
                    'title' => 'Practicable',
                    'subtitle' => 'WINDUU WVPA',
                    'items' => [
                        ['label' => 'PROFUNDIDAD DEL MARCO', 'value' => '1,2 W/m²K'],
                        ['label' => 'PROFUNDIDAD DE LA HOJA', 'value' => '4'],
                        ['label' => 'PESO MÁXIMO DE LA HOJA', 'value' => 'C5'],
                        ['label' => 'ACRISTALAMIENTO MÁXIMO', 'value' => 'E2100'],
                        ['label' => 'ESPESOR GENERAL', 'value' => '100 kg/hoja'],
                        ['label' => 'PESO MÁXIMO DE LA HOJA', 'value' => '10 kg'],
                    ]
                ]
            );
            ?>

        </div>

    </div>
</section>
        
        <!-- Sección COM03 - Plus Control -->
        <section class="plus-control-section" data-header-theme="dark">
            <div class="container">
                <div class="plus-control-section__header">
                    <h2 class="plus-control-section__title">En ambos modelos...</h2>
                    <p class="plus-control-section__subtitle">Lleva tu ventana un paso más allá, con
                        opciones exclusivas de control, silencio y seguridad.</p>
                </div>

                <div class="plus-control-section__grid">
                    <?php
                    get_template_part('template-parts/components/COM03-plus-control', null, [
                        'title' => 'Plus Control',
                        'description' => 'Solución domótica que te permite controlar ventilación, apertura o cierre de persianas desde la app o el mando. Incluye control horario, detección de lluvia y detección de obstáculos.',
                        'link_text' => 'LEER MÁS',
                        'link_url' => '#',
                        'modal_target' => 'modalPlusPracticablesAluminio',
                        'modal_tab' => 'control',
                        'is_expanded' => false
                    ]);

                    get_template_part('template-parts/components/COM03-plus-control', null, [
                        'title' => 'Plus Urban',
                        'description' => 'Urban convierte tu hogar en un oasis de silencio. Su sistema de persiana y acristalamiento optimizado reduce al máximo el ruido  exterior, creando un ambiente tranquilo y protegido. Ideal para vivir en la ciudad… sin el ruido de la ciudad. Silencio real, sin necesidad de mudarte.',
                        'link_text' => 'LEER MÁS',
                        'link_url' => '#',
                        'modal_target' => 'modalPlusPracticablesAluminio',
                        'modal_tab' => 'urban',
                        'is_expanded' => false
                    ]);

                    get_template_part('template-parts/components/COM03-plus-control', null, [
                        'title' => 'Plus Secure',
                        'description' => 'Secure blinda lo que más valoras con una protección que va más allá. Refuerza el vidrio, optimiza los cierres y transforma tu ventana en una barrera discreta, elegante e invisible. Seguridad de alto nivel que no se ve, pero se siente.',
                        'link_text' => 'LEER MÁS',
                        'link_url' => '#',
                        'modal_target' => 'modalPlusPracticablesAluminio',
                        'modal_tab' => 'secure',
                        'is_expanded' => false
                    ]);
                    ?>
                </div>
            </div>
        </section>
    
        <?php
        get_template_part('template-parts/components/COM05-beneficios', null, [
            'title' => '¿Por qué optar por ventanas practicables de aluminio?',
            'intro' => 'Optar por ventanas practicables es apostar por un cierre preciso, mayor aislamiento y un control más directo de la ventilación. Una solución especialmente adecuada cuando el confort y la estabilidad del sistema son prioritarios.',
            'icon_bg' => '#C1F945',
            'items' => [
                [
                    'title' => 'Herméticas',
                    'text' => 'Cierre perimetral que mejora el aislamiento térmico y acústico, reduciendo la entrada de aire y ruido.',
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
                    'title' => 'Estables',
                    'text' => 'La rigidez del aluminio permite un funcionamiento fiable incluso en ventanas de gran tamaño.',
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
                    'title' => 'Ventilación controlada',
                    'text' => 'Permiten regular la entrada de aire con distintas posiciones de apertura, adaptándose al uso diario.',
                    'icon_svg' => '<svg width="19" height="21"
                                        viewBox="0 0 19 21" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M16.84 3.77967L11.1733 0.493C10.0373 -0.164333 8.62933 -0.164333 7.49333 0.493L1.82667 3.77967C0.7 4.433 0 5.649 0 6.95033V13.545C0 14.8477 0.7 16.0623 1.82667 16.717L7.49333 20.0037C8.06133 20.333 8.69733 20.497 9.33333 20.497C9.96933 20.497 10.6053 20.3317 11.1733 20.0037L16.84 16.717C17.9667 16.0637 18.6667 14.8477 18.6667 13.5463V6.95167C18.6667 5.649 17.9667 4.43433 16.84 3.77967ZM9.33333 13.249C7.676 13.249 6.33333 11.9063 6.33333 10.249C6.33333 8.59167 7.676 7.249 9.33333 7.249C10.9907 7.249 12.3333 8.59167 12.3333 10.249C12.3333 11.9063 10.9907 13.249 9.33333 13.249Z"
                                            fill="currentColor" />
                                    </svg>',
                ],
                [
                    'title' => 'Funcionales',
                    'text' => 'Apertura total que facilita la limpieza y garantiza un uso cómodo y práctico.',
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

        <?php
        get_template_part('template-parts/components/COM09-faq', null, [
            'title' => 'Preguntas frecuentes',
            'open_first' => true,
            'items' => [
                [
                    'q' => '¿Una ventana practicable de aluminio aísla igual que una de PVC?',
                    'a' => 'Sí. Gracias a la rotura de puente térmico y al diseño multicámara, el aluminio actual puede ofrecer un nivel de aislamiento comparable, con la ventaja de una mayor estabilidad estructural.'
                ],
                [
                    'q' => '¿Qué aporta la versión Pro frente a la practicable estándar?',
                    'a' => 'Mayor rigidez y mejor comportamiento en grandes dimensiones. Está pensada para proyectos donde el tamaño de la ventana exige un sistema más robusto sin perder precisión..'
                ],
                [
                    'q' => '¿Se pueden hacer ventanas grandes sin perder rendimiento?',
                    'a' => 'Sí. El aluminio permite trabajar con superficies acristaladas amplias manteniendo estabilidad, seguridad y un funcionamiento preciso en el tiempo.'
                ],
                 [
                    'q' => '¿Por qué elegir aluminio en lugar de otros materiales en practicables?',
                    'a' => 'Por su equilibrio entre diseño y resistencia. Permite perfiles más finos, mayor entrada de luz y una respuesta muy estable frente al uso intensivo y las condiciones exteriores.'
                ],
            ],
        ]); ?>
        <div class="espacio-blanco" data-header-theme="dark"></div>
        <?php get_template_part('template-parts/components/popup/modal-plus-practicables-aluminio'); ?>
        <?php get_template_part('template-parts/components/COM14-modal-solicitar-catalogo', null, ['id' => 'ventanaspracticablesdealuminio']); ?>
    </main>
</div>

<?php get_footer(); ?>
