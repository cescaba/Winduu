<?php
$hero_bg = get_template_directory_uri() . '/assets/images/sostenibilidad/bosqueverde.webp';
/**
 * Template para la página Sostenibilidad
 * Template Name: Sostenibilidad
 * @package winduu
 */

get_header(); ?>

<div class="site-content" data-header-theme="dark">

    <main class="sost-main container">
        <!-- Content Area -->
        <section class="sost-intro container contenedor-paddings">
            <div class="intro-head">
                <h2>Sostenibilidad</h2>
                <p>La sostenibilidad de tu casa empieza en tus ventanas.</p>
            </div>
            <div class="sost-video js-video-container">
                <video class="sost-video__player js-video-player" playsinline loop muted
                    poster="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/video-cover.png">
                    <source src="<?php echo get_template_directory_uri(); ?>/assets/video/sostenibilidad.mp4"
                        type="video/mp4">
                    Your browser does not support the video tag.
                </video>
                <div class="sost-video__overlay js-video-overlay">
                    <h2>Asómate al futuro</h2>
                </div>
                <button class="sost-video__control js-video-control" aria-label="Reproducir video">
                    <div class="sost-video__control-ring">
                        <svg viewBox="0 0 100 100">
                            <circle class="base" cx="50" cy="50" r="45"></circle>
                            <circle class="progress js-video-progress" cx="50" cy="50" r="45"></circle>
                        </svg>
                    </div>
                    <div class="sost-video__control-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor">
                            <path d="M8 5v14l11-7z" />
                        </svg>
                    </div>
                </button>
            </div>
        </section>
        <section class="sost-intro container contenedor-paddings" data-header-theme="dark">
            <div class="intro-head">
                <h2>Respetamos el medio ambiente</h2>
                <p>En Winduu trabajamos la sostenibilidad desde el propio sistema: mejor aislamiento, menor consumo y
                    una gestión responsable de los recursos desde el diseño hasta la fabricación.
                    Para ello utilizamos aluminio Hydro REDUX de baja emisión de carbono, producido con energías
                    renovables, y PVC con alto contenido de material reciclado procedente de ventanas antiguas.
                </p>
            </div>
            <div class="sost-grid">
                <div class="sost-grid__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/Wgreen.svg"
                        alt="icono">
                    <h3>Control del proceso</h3>
                    <p>Trabajamos con procesos definidos y producción controlada para asegurar que cada ventana responde
                        como debe desde el primer momento.</p>
                </div>
                <div class="sost-grid__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/shopgreen.svg"
                        alt="icono">
                    <h3>Reciclaje</h3>
                    <p>Muchas partes de las ventanas se recuperan y se reutilizan dentro del propio proceso productivo.
                        Parte de cada ventana vuelve al sistema para seguir aportando valor.</p>
                </div>
                <div class="sost-grid__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/certgreen.svg"
                        alt="icono">
                    <h3>Aislamiento eficiente</h3>
                    <p>Una ventana bien aislada reduce la necesidad de calefacción y aire acondicionado, disminuyendo el
                        consumo energético desde el primer día.</p>
                </div>
                <div class="sost-grid__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/Wgreen.svg"
                        alt="icono">
                    <h3>Durabilidad real</h3>
                    <p>Materiales estables y procesos controlados alargan la vida útil de la ventana y evitan
                        sustituciones innecesarias.</p>
                </div>
                <div class="sost-grid__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/shopgreen.svg"
                        alt="icono">
                    <h3>Producción optimizada</h3>
                    <p>Procesos automatizados y controlados permiten reducir desperdicios y ajustar el uso de energía en
                        cada fase de fabricación.</p>
                </div>
                <div class="sost-grid__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/certgreen.svg"
                        alt="icono">
                    <h3>Materiales reciclables</h3>
                    <p>El aluminio y el PVC pueden recuperarse y reutilizarse, manteniendo su valor más allá de su
                        primer uso.</p>
                </div>
            </div>
            <div class="sost-foot container">
                <p>Reciclamos una parte de tu ventana para conservar los recursos más valiosos de nuestro planeta.</p>
                <a href="<?php echo esc_url(get_permalink(get_option('page_for_posts'))); ?>"
                    class="btn btn--negro">Descubrir <img
                        src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/arrowgreen.svg"
                        alt="flecha"> </a>
            </div>
        </section>
        <section class="sost-hero" data-header-theme="light" style=" background-image: url('<?php echo $hero_bg; ?>');">
            <div class="sost-hero-container">
                <h2>Winduu, todo al verde</h2>
                <p>Utilizamos aluminio y PVC con menor huella de carbono, producidos con energía renovable.
                    Desarrollamos
                    nuestros sistemas teniendo en cuenta el origen de los materiales y cómo se fabrican, para reducir el
                    impacto sin comprometer el rendimiento ni la durabilidad de la ventana. La sostenibilidad forma
                    parte de todo el proceso, desde la selección de materiales hasta el comportamiento de la ventana una
                    vez instalada. Así es como lo llevamos todo al verde.</p>
            </div>
            <button type="button" class="sost-hero__view-toggle js-sost-hero-toggle"
                aria-label="Mostrar vista de imagen" aria-pressed="false">
                <span class="sost-hero__toggle-icon" aria-hidden="true">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                        alt="">
                </span>
                <span class="sost-hero__toggle-text" aria-hidden="true">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                        alt="">
                </span>
            </button>
        </section>
        <section class="page-aluminio container contenedor-paddings">
            <div class="btns">
                <button class="btn btn--blanco is-active" type="button" data-target="aluminio">Aluminio</button>
                <button class="btn btn--blanco" type="button" data-target="pvc">PVC</button>
            </div>
            <div class="alum-wrapper" data-panel="aluminio">
                <div class="alum-container">
                    <div class="img-content">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/aluminio_sostenibilidad.webp"
                            alt="ventana de aluminio">
                        <div class="over-txt">
                            <h3>La prueba está en nuestros productos</h3>
                            <p>El perfil de nuestras ventanas de aluminio proviene de material reciclado infinitas veces
                            </p>
                            <img class="icon"
                                src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/arrowcurve.svg"
                                alt="icono">
                        </div>
                    </div>
                    <div class="txt-content">
                        <h3>Aluminio bajo en carbono</h3>
                        <p>Cuando eliges aluminio Winduu, eliges un material que está pensado para durar y seguir
                            teniendo
                            valor con el tiempo. Es resistente, ligero y puede reciclarse una y otra vez. Por eso es
                            importante cómo se produce. Aunque el aluminio es fácil de reciclar, su producción requiere
                            mucha energía. Ahí es donde cambia el enfoque. Nuestros perfiles provienen de Hydro
                            REDUXA, aluminio bajo en carbono producido con energías renovables como la hidráulica y la
                            eólica. Esto permite reducir la huella hasta aproximadamente 4,0 kg de CO₂ por kg de
                            aluminio, cerca de una cuarta parte del promedio mundial.</p>
                    </div>
                </div>
                <div class="cert-container">
                    <h2 class="cert-title">Certificaciones</h2>
                    <p class="cert-text">Las soluciones Winduu cumplen con las certificaciones más exigentes del sector
                        en aislamiento térmico, estanqueidad, seguridad y durabilidad.</p>
                </div>
                <div class="cert-container-logos">
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                </div>
            </div>
            <div class="pvc-wrapper" data-panel="pvc">
                <div class="pvc-container">
                    <div class="txt-content">
                        <h3>El reciclaje ahorra materias primas y CO₂</h3>
                        <p>
                            El PVC se puede recuperar y volver a utilizar. En Winduu lo integramos dentro de un ciclo
                            cerrado. Los residuos propios, los generados en fabricación y las ventanas retiradas se
                            transforman en nuevos perfiles, manteniendo el valor del material.
                            Por eso nuestros sistemas de PVC incorporan ya una alta proporción de material reciclado en
                            su
                            núcleo interno. Este proceso permite ahorrar alrededor de 50.000 toneladas de CO₂ al año.
                            Como referencia, se necesitarían unos 4 millones de árboles para compensar esa cantidad.
                        </p>
                    </div>
                    <div class="pvc-img-content">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/pvc_sostenibilidad2.webp"
                            alt="ventana de aluminio">

                        <div class="pvc-over-txt">
                            <h3>Sistemas sostenibles</h3>
                            <p>Las ventanas de PVC incorporan en el núcleo interno de sus perfiles material reciclado
                                procedente de ventanas antiguas.</p>
                            <img class="pvc-icon"
                                src="<?php echo get_template_directory_uri(); ?>/assets/images/sostenibilidad/arrowcurve.svg"
                                alt="icono">
                        </div>
                    </div>
                </div>
                <div class="cert-container">
                    <h2 class="cert-title">Certificaciones</h2>
                    <p class="cert-text">Las soluciones Winduu cumplen con las certificaciones más exigentes del sector
                        en aislamiento térmico, estanqueidad, seguridad y durabilidad.</p>
                </div>
                <div class="cert-container-logos">
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                    <p class="cert-logo">LOGO CERITIFICACIÓN</p>
                </div>
            </div>
        </section>
        <section class="blog-container">
            <div class="container">
                <?php
                get_template_part('template-parts/components/COM12-blog-cards', null, [
                    'count' => 3,
                    'title' => 'Winduu y el medioambiente',
                ]); ?>
            </div>
        </section>
        <?php
        get_template_part('template-parts/components/COM02-cartas-transparentes', null, [
            'title' => 'Asómate a un mundo ',
            'subtitle' => '',
            'columns' => 3,
            'cards' => [
                [
                    'title' => 'Sostenible',
                    'description' => 'Ventanas de aluminio o PVC que mejoran la eficiencia de tu hogar. Consigues más confort y menos consumo energético',
                    'image' => get_template_directory_uri() . '/assets/images/sostenibilidad/sostenible.webp',
                ],
                [
                    'title' => 'Seguro',
                    'description' => 'Ventanas que refuerzan tu casa con cierres precisos y opciones premium de blindaje. Protección real sin alterar el diseño.',
                    'image' => get_template_directory_uri() . '/assets/images/sostenibilidad/seguro.webp',
                ],
                [
                    'title' => 'Tranquilo',
                    'description' => 'Ventanas que reducen el ruido urbano con aislamiento acústico avanzado. Opciones premium que devuelven la calma incluso en entornos exigentes',
                    'image' => get_template_directory_uri() . '/assets/images/sostenibilidad/tranquilo.webp',
                ],
            ]
        ]);
        ?>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main>
</div><!-- .site-content -->

<script src="<?php echo get_template_directory_uri(); ?>/js/aluminio-tabs.js"></script>

<?php get_footer(); ?>