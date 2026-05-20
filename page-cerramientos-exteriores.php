<?php
// v2
/**
 * Template Name: Cerramientos Exteriores
 * Template Post Type: page
 *
 * @package winduu
 */

get_header(); ?>

<div class="site-content cerramientos-wrapper" data-header-theme="dark">
    <main id="cerramientos-page">



        <section class="hero-cerramientos" data-header-theme="light">
            <div class="hero-bg-image">
                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/heroprincipal.webp"
                    alt="Cerramientos Exteriores">
            </div>
            <div class="hero-content">
                <div class="hero-glass">
                    <h2>Cerramientos exteriores</h2>
                    <p>Vallas, cancelas y barandillas a medida pensadas para formar parte del proyecto. Fabricadas en
                        acero o aluminio, con un comportamiento fiable y una estética que se integra con naturalidad en
                        cualquier entorno.</p>
                    <?php get_template_part('template-parts/elementos/principal-button', null, [
                        'primary_text' => 'Descargar catálogo',
                        'primary_href' => '#catalogo',
                        'button_primary_modal_target' => ''
                    ]); ?>
                </div>
                <button id="hero-glass-toggle" class="hero-toggle-btn" aria-label="Mostrar vista de imagen"
                    aria-pressed="false">
                    <!-- Default: texto visible → muestra icono imagen → click para ver imagen -->
                    <span class="hero-toggle-btn__icon-media" aria-hidden="true">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                            alt="">
                    </span>
                    <!-- Activo: imagen visible → muestra icono texto → click para volver al texto -->
                    <span class="hero-toggle-btn__icon-text" aria-hidden="true">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                            alt="">
                    </span>
                </button>
            </div>
        </section>
        <div class="hero-mobile-only-image">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/cerramientoexteriores.png"
                alt="Detalle cerramiento">
        </div>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>

        <!-- ENVOLTORIO Y NAVEGACIÓN STICKY -->
        <div class="floating-nav-wrapper contenedor-paddings">
            <div class="floating-nav-sticky-container container">
                <nav class="floating-nav" aria-label="Secciones cerramientos">
                    <div class="floating-nav__inner">
                        <a class="floating-nav-pill is-active" href="#vallas" data-target="vallas">Vallas y cancelas</a>
                        <a class="floating-nav-pill" href="#barandillas" data-target="barandillas">Barandillas</a>
                    </div>
                </nav>
            </div>

            <section id="vallas" class="floating-nav-section section-vallas container">

                <div class="intro-block vallas">
                    <h2>Vallas y cancelas</h2>
                    <p>Winduu fabrica vallas y cancelas en acero o aluminio de alta calidad que aportan seguridad,
                        durabilidad y estética a cualquier propiedad. Disponibles en distintos estilos y acabados,
                        ofrecen alta resistencia a golpes y a la corrosión, con una larga vida útil incluso en
                        condiciones climáticas exigentes. Perfectas para aplicaciones residenciales, comerciales o
                        industriales.</p>
                </div>

                <?php get_template_part('template-parts/components/COM30-featured-slider', null, [
                    'images' => [
                        ['src' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/Rectangle-555.webp', 'alt' => 'Valla de seguridad'],
                        ['src' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/Rectangle-555.webp', 'alt' => 'Valla de seguridad'],
                    ],
                ]); ?>

                <div class="intro-block mt-large">
                    <h2>A medida, seguras y decorativas</h2>
                    <p>Vallas metálicas personalizadas en altura, anchura, material y color, pensadas para proteger,
                        delimitar y aportar privacidad. Disponibles en versiones decorativas o de alta seguridad, se
                        instalan sobre muros o pilares y se adaptan a cualquier estilo..</p>
                </div>

                <div class="products-grid">
                    <div class="product-card">
                        <h3>Cancelas practicables</h3>
                        <div class="card-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/image_3_3.png"
                                alt="Cancelas practicables">
                        </div>
                        <div class="card-footer">
                            <span class="label">Apertura abatible pensada para accesos donde se busca un uso directo y
                                un cierre firme. Permiten una instalación sencilla y un funcionamiento fiable en el día
                                a día, con opciones de una o dos hojas según el espacio disponible.</span>
                            <a href="#" class="link-arrow">FICHA TÉCNICA →</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <h3>Cancelas correderas</h3>
                        <div class="card-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/image_3_4.png"
                                alt="Cancelas correderas">
                        </div>

                        <div class="card-footer">
                            <span class="label">Sistema de apertura lateral que optimiza el espacio y facilita el acceso
                                en zonas donde no es posible abatir. Especialmente adecuadas para entradas de vehículos
                                o accesos amplios, con un deslizamiento estable y posibilidad de automatización.</span>
                            <a href="#" class="link-arrow">FICHA TÉCNICA →</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <h3>Vallas fijas</h3>
                        <div class="card-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/image_3_1.png"
                                alt="Vallas fijas">
                        </div>

                        <div class="card-footer">
                            <span class="label">Soluciones diseñadas para delimitar el espacio de forma permanente.
                                Aportan seguridad y privacidad sin necesidad de elementos móviles, integrándose en el
                                entorno con distintos diseños, alturas y acabados.</span>
                            <a href="#" class="link-arrow">FICHA TÉCNICA →</a>
                        </div>
                    </div>
                </div>
            </section>

            <section id="barandillas" class="floating-nav-section section-barandillas container">

                <div class="intro-block barandillas">
                    <h2>Barandillas</h2>
                    <p>Diseñamos y fabricamos barandillas seguras y duraderas, con acabados precisos y alta resistencia
                        a la corrosión. En acero o aluminio, con opción de integrar vidrio, se adaptan con coherencia a
                        cualquier estilo arquitectónico, tanto en interior como en exterior.</p>
                </div>

                <?php get_template_part('template-parts/components/COM30-featured-slider', null, [
                    'images' => [
                        ['src' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/Rectangle-558.webp', 'alt' => 'Barandillas de diseño'],
                        ['src' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/Rectangle-558.webp', 'alt' => 'Barandillas de diseño'],
                    ],
                ]); ?>

                <div class="intro-block mt-large barandillas">
                    <h2>Aportan diseño y creatividad a cada proyecto</h2>
                    <p>Barandillas personalizadas en diseño, material y acabado, pensadas para aportar seguridad y
                        funcionalidad en cualquier espacio. Fabricadas a medida en acero o aluminio, con opción de
                        vidrio, se adaptan a diferentes alturas, formas y necesidades. Disponibles en versiones
                        reforzadas.</p>
                </div>

                <div class="products-grid">
                    <div class="product-card">
                        <h3>De barrotes</h3>
                        <div class="card-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/Group_199.png"
                                alt="De barrotes">
                        </div>
                        <div class="card-footer">
                            <span class="label">Solución robusta y fiable, especialmente indicada cuando se prioriza
                                seguridad y resistencia en el uso.</span>
                            <a href="#" class="link-arrow">FICHA TÉCNICA →</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <h3>Combinadas</h3>
                        <div class="card-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/Group_200.png"
                                alt="Combinadas">
                        </div>
                        <div class="card-footer">
                            <span class="label">Integran perfiles de aluminio con vidrio para equilibrar protección y
                                ligereza visual.</span>
                            <a href="#" class="link-arrow">FICHA TÉCNICA →</a>
                        </div>
                    </div>
                    <div class="product-card">
                        <h3>Minimalistas</h3>
                        <div class="card-image">
                            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/cerramientos-exteriores/image_3_2.png"
                                alt="Minimalistas">
                        </div>
                        <div class="card-footer">
                            <span class="label">Acristalamiento continuo que reduce la presencia visual y maximiza la
                                transparencia, con distintas opciones de montaje y acabado.</span>
                            <a href="#" class="link-arrow">FICHA TÉCNICA →</a>
                        </div>
                    </div>
                </div>
            </section>
        </div> <!-- Fin de .floating-nav-wrapper -->

        <?php get_template_part('template-parts/components/COM05-beneficios', null, [
            'title' => '¿Por qué elegir nuestras vallas y barandillas?',
            'icon_box' => false,
            'items' => [
                [
                    'title' => 'A medida',
                    'text' => 'Fabricadas según necesidades de altura, ancho, material y acabado, para integrarse en cualquier entorno.',
                    'icon_url' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/amedida.svg',
                ],
                [
                    'title' => 'Seguras',
                    'text' => 'Soluciones robustas, con alta resistencia y pensadas para garantizar seguridad perimetral y de uso.',
                    'icon_url' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/seguras.svg',
                ],
                [
                    'title' => 'Duraderas',
                    'text' => 'Acero, aluminio o vidrio de alta calidad, preparados para resistir golpes, desgaste y condiciones climáticas exigentes. Mayor vida útil sin mantenimiento.',
                    'icon_url' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/duraderas.svg',
                ],
                [
                    'title' => 'Funcionales',
                    'text' => 'Preparadas para acceso peatonal o vehicular, con opción de cerraduras reforzadas y sistemas de apertura mecanizada.',
                    'icon_url' => get_template_directory_uri() . '/assets/images/cerramientos-exteriores/funcionales.svg',
                ],
            ],
        ]); ?>
        <?php
        get_template_part('template-parts/components/COM09-faq', null, [
            'title' => 'Preguntas frecuentes',
            'open_first' => true,
            'items' => [
                [
                    'q' => '1. ¿Qué tipo de cerramiento exterior necesito para mi vivienda?',
                    'a' => 'Depende del uso. Las vallas y cancelas están pensadas para delimitar y proteger, mientras que
                            las barandillas trabajan la seguridad en altura. Todas las soluciones se adaptan a medida
                            según el proyecto.Z
'
                ],
                [
                    'q' => '2. ¿Qué material es mejor para exteriores: acero o aluminio?
',
                    'a' => 'Ambos funcionan bien. El acero ofrece mayor robustez en aplicaciones de alta seguridad,
                            mientras que el aluminio aporta ligereza y resistencia a la corrosión con menor
                            mantenimiento.
'
                ],
                [
                    'q' => '3. ¿Se pueden personalizar las vallas y barandillas?',
                    'a' => 'Sí. Se fabrican a medida en altura, anchura, diseño, material y acabado, para integrarse con
                            coherencia en la arquitectura del proyecto.
'
                ],
                [
                    'q' => '4. ¿Requieren mantenimiento con el paso del tiempo?',
                    'a' => 'No. Están diseñadas para resistir el uso y las condiciones climáticas sin necesidad de
                            tratamientos constantes, manteniendo su funcionalidad y aspecto.

'
                ],
            ],
        ]);
        ?>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main><!-- #primary -->
</div><!-- .site-content -->

<script src="<?php echo esc_url(get_template_directory_uri()); ?>/js/floating-nav.js"></script>
<script src="<?php echo esc_url(get_template_directory_uri()); ?>/js/hero-toggle.js"></script>
<script src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/js/components/cerramientos-slider.js"></script>

<?php get_footer(); ?>