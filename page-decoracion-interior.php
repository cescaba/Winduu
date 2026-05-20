<?php
/**
 * Template Name: Decoración Interior
 * @package winduu
 */

get_header();

if (!function_exists('get_field')) {
    function get_field($field)
    {
        return false;
    }
}

$img_path = get_template_directory_uri() . '/assets/images/';
?>

<div class="site-content" data-header-theme="dark">
    <main id="primary" class="decoracion-interior">

        <section class="decoracion-interior__hero"
            style="background-image: url('<?php echo esc_url($img_path . 'decoracion_interiores_1.png'); ?>');">
            <div class="decoracion-interior__glass-card">
                <h1>Decoración interior</h1>
                <p>Diseñamos y fabricamos puertas practicables, correderas, biombos y separaciones interiores a medida, 
                    pensadas para integrarse en el espacio y acompañar la propuesta estética de cada proyecto.</p>

                <div class="decoracion-interior__hero-cta" style="clear: both;">
                    <?php
                    get_template_part('template-parts/elementos/principal-button', null, [
                        'primary_text' => 'Descargar catálogo',
                        'primary_href' => '#',
                    ]);
                    ?>
                </div>
            </div>
            <button type="button" class="decoracion-interior__hero-view-toggle js-decoracion-hero-toggle"
                aria-label="Mostrar vista de imagen" aria-pressed="false">
                <span class="decoracion-interior__hero-toggle-icon" aria-hidden="true">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                        alt="">
                </span>
                <span class="decoracion-interior__hero-toggle-text" aria-hidden="true">
                    <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                        alt="">
                </span>
            </button>
        </section>

        <div class="espacio-arriba-page"></div>

        <section class="decoracion-interior__sistemas contenedor-paddings">
            <div class="container">
                <div class="decoracion-interior__sistemas-intro">
                    <h2 class="decoracion-interior__section-title">Descubre nuestros<br>sistemas de interior</h2>
                    <p class="decoracion-interior__section-subtitle">
                        Elige entre puertas practicables, correderas, biombos o separaciones fijas para organizar y definir espacios con coherencia. 
                        Soluciones a medida, con alta calidad constructiva y acabados que se adaptan a las especificaciones de cada proyecto en materiales, 
                        colores y configuración.
                    </p>
                </div>

                <div class="decoracion-interior__systems-grid">
                    <div class="decoracion-interior__accordion">
                        <div class="decoracion-interior__accordion-item decoracion-interior__accordion-item--active js-accordion-item"
                            data-image="<?php echo esc_url($img_path . 'decoracion_interiores_2.png'); ?>">
                            <div class="decoracion-interior__item-header">
                                <h3>Puertas practicables</h3>
                                <span class="icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2V22M2 12H22" stroke="currentColor" stroke-width="1"
                                            stroke-linecap="round" />
                                    </svg></span>
                            </div>
                            <p>Diseñadas a medida para integrarse en el espacio, combinando funcionalidad y variedad de materiales, acabados y herrajes.</p>
                        </div>
                        <div class="decoracion-interior__accordion-item js-accordion-item"
                            data-image="<?php echo esc_url($img_path . 'decoracion_interiores_correderas.png'); ?>">
                            <div class="decoracion-interior__item-header">
                                <h3>Puertas correderas</h3><span class="icon" aria-hidden="true"><svg width="24"
                                        height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2V22M2 12H22" stroke="currentColor" stroke-width="1"
                                            stroke-linecap="round" />
                                    </svg></span>
                            </div>
                            <p>Aportan continuidad visual y optimizan el espacio, con diseños a medida y acabados que se integran en cualquier interior.</p>
                        </div>
                        <div class="decoracion-interior__accordion-item js-accordion-item"
                            data-image="<?php echo esc_url($img_path . 'decoracion_interiores_revestimientos.png'); ?>">
                            <div class="decoracion-interior__item-header">
                                <h3>Revestimientos</h3><span class="icon" aria-hidden="true"><svg width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2V22M2 12H22" stroke="currentColor" stroke-width="1"
                                            stroke-linecap="round" />
                                    </svg></span>
                            </div>
                            <p>Revestimientos de aluminio para paredes y techos. Soluciones ligeras y resistentes, con impacto estético, pensadas para renovar interiores con coherencia y funcionalidad.</p>
                        </div>
                        <div class="decoracion-interior__accordion-item js-accordion-item"
                            data-image="<?php echo esc_url($img_path . 'decoracion_interiores_divisores.png'); ?>">
                            <div class="decoracion-interior__item-header">
                                <h3>Divisores</h3><span class="icon" aria-hidden="true"><svg width="24" height="24"
                                        viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M12 2V22M2 12H22" stroke="currentColor" stroke-width="1"
                                            stroke-linecap="round" />
                                    </svg></span>
                            </div>
                            <p>Separaciones que definen espacios sin perder amplitud ni entrada de luz. Fabricados a medida, con materiales de alta calidad.</p>
                        </div>
                    </div>
                    <div class="decoracion-interior__systems-image">
                        <img class="js-accordion-img js-accordion-img--front"
                            src="<?php echo esc_url($img_path . 'decoracion_interiores_2.png'); ?>"
                            alt="Sistemas interior">
                        <img class="js-accordion-img js-accordion-img--back"
                            src="<?php echo esc_url($img_path . 'decoracion_interiores_2.png'); ?>" alt=""
                            aria-hidden="true">
                    </div>
                </div>
            </div>
        </section>

        <div class="contenedor-paddings">
            <section class="decoracion-interior__soluciones"
                style="background-image: url('<?php echo esc_url($img_path . 'decoracion_interiores_3.png'); ?>');">
                <div class="decoracion-interior__glass-card decoracion-interior__glass-card--soluciones">
                    <h2>Soluciones interiores a medida</h2>
                    <p class="decoracion-interior__soluciones-text">Estructuras interiores que organizan el espacio con precisión. 
                        Desde puertas practicables o correderas hasta biombos y divisores, cada solución se adapta al entorno con 
                        coherencia constructiva y libertad de configuración. Fabricación precisa y materiales como vidrio, acero o aluminio, 
                        pensados para un uso continuo y exigente.</p>
                </div>
                <button type="button"
                    class="decoracion-interior__soluciones-view-toggle js-decoracion-soluciones-toggle"
                    aria-label="Mostrar vista de imagen" aria-pressed="false">
                    <span class="decoracion-interior__soluciones-toggle-icon" aria-hidden="true">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                            alt="">
                    </span>
                    <span class="decoracion-interior__soluciones-toggle-text" aria-hidden="true">
                        <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                            alt="">
                    </span>
                </button>
            </section>
        </div>

        <?php get_template_part('template-parts/components/COM05-beneficios', null, [
            'title'   => '¿Por qué elegir nuestras divisiones interiores?',
            'icon_bg' => '#807477',
            'icon_color' => '#ffffff',
            'card_bg' => '#F9F9F9',
            'items'   => [
                [
                    'title'    => 'A medida',
                    'text'     => 'Se adaptan a cada espacio en dimensiones, configuración y materiales, manteniendo coherencia con el proyecto.',
                    'icon_url' => $img_path . 'icon-medida.svg',
                ],
                [
                    'title'    => 'Seguras',
                    'text'     => 'Incorporan vidrio templado o laminado para garantizar un uso seguro en el día a día. Duraderas Fabricadas en aluminio y vidrio, ofrecen estabilidad y un funcionamiento fiable con el paso del tiempo.',
                    'icon_url' => $img_path . 'icon-seguras.svg',
                ],
                [
                    'title'    => 'Duraderas',
                    'text'     => 'Fabricadas en acero, vidrio o aluminio de alta calidad. Son más resistentes a golpes, el desgaste y las inclemencias del tiempo. Mayor vida útil sin mantenimiento.',
                    'icon_url' => $img_path . 'icon-duraderas.svg',
                ],
                [
                    'title'    => 'Funcionales',
                    'text'     => 'Permiten organizar el espacio sin perder luz ni continuidad visual, adaptándose a distintas formas de uso.',
                    'icon_url' => $img_path . 'icon-funcionales.svg',
                ],
            ],
        ]); ?>

        <?php
        get_template_part('template-parts/components/COM09-faq', null, [
            'title' => 'Preguntas frecuentes',
            'open_first' => true,
            'items' => [
                [
                    'q' => '1. ¿Cómo dividir espacios sin perder luz?',
                    'a' => 'Las puertas correderas, biombos y divisores son las opciones más utilizadas. Permiten organizar el espacio manteniendo continuidad visual y entrada de luz.',
                ],
                [
                    'q' => '2. ¿Se pueden adaptar a cualquier estilo de interiorismo?',
                    'a' => 'Sí. Los sistemas se fabrican a medida en materiales, acabados y configuraciones, lo que permite integrarlos en proyectos muy distintos.',
                ],
                [
                    'q' => '3. ¿Qué diferencia hay entre una puerta practicable y una corredera en interior?',
                    'a' => 'La practicable prioriza cierre y privacidad. La corredera optimiza el espacio y facilita la continuidad entre estancias.',
                ],
                [
                    'q' => '4. ¿Son soluciones pensadas para uso intensivo?',
                    'a' => 'Sí. Están diseñadas con materiales como aluminio, acero o vidrio para garantizar durabilidad, estabilidad y buen funcionamiento en el uso diario.',
                ],
            ],
        ]); ?>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main>
</div>

<script>
    function initDecoracionSolucionesToggle() {
        const section = document.querySelector('.decoracion-interior__soluciones');
        if (!section) return;

        const toggleBtn = section.querySelector('.js-decoracion-soluciones-toggle');
        if (!toggleBtn) return;

        let isMediaMode = false;

        function syncMode() {
            section.classList.toggle('is-media-mode', isMediaMode);
            toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen');
        }

        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            isMediaMode = !isMediaMode;
            syncMode();
        });

        syncMode();
    }

    function initDecoracionHeroToggle() {
        const hero = document.querySelector('.decoracion-interior__hero');
        if (!hero) return;

        const toggleBtn = hero.querySelector('.js-decoracion-hero-toggle');
        if (!toggleBtn) return;

        let isMediaMode = false;

        function syncMode() {
            hero.classList.toggle('is-media-mode', isMediaMode);
            toggleBtn.setAttribute('aria-pressed', isMediaMode ? 'true' : 'false');
            toggleBtn.setAttribute('aria-label', isMediaMode ? 'Mostrar texto' : 'Mostrar vista de imagen');
        }

        toggleBtn.addEventListener('click', function (e) {
            e.preventDefault();
            isMediaMode = !isMediaMode;
            syncMode();
        });

        syncMode();
    }

    document.addEventListener('DOMContentLoaded', function () {
        initDecoracionHeroToggle();
        initDecoracionSolucionesToggle();

        const accordion = document.querySelector('.decoracion-interior__accordion');
        const sysItems = accordion ? accordion.querySelectorAll('.js-accordion-item') : [];
        const sysImage = document.querySelector('.decoracion-interior__systems-image');
        const front = document.querySelector('.js-accordion-img--front');
        const back = document.querySelector('.js-accordion-img--back');
        const BP_TABLET = 1194;
        const BP_MOBILE = 768;

        // Posición original de la imagen (dentro de systems-grid, tras el accordion)
        const imageOrigParent = sysImage ? sysImage.parentElement : null;
        const imageOrigNext = sysImage ? sysImage.nextElementSibling : null;

        function isMobile() { return window.innerWidth <= BP_MOBILE; }

        function getConfig() {
            return window.innerWidth <= BP_TABLET
                ? { activeH: 182, gap: 16 }
                : { activeH: 212, gap: 26 };
        }

        function distributeHeights(activeItem) {
            const { activeH, gap } = getConfig();
            const total = accordion.offsetHeight;
            const inactive = (total - activeH - gap * (sysItems.length - 1)) / (sysItems.length - 1);
            sysItems.forEach(item => {
                item.style.height = (item === activeItem ? activeH : inactive) + 'px';
            });
        }

        function restoreImage() {
            if (!sysImage || !imageOrigParent) return;
            sysImage.classList.remove('is-inline');
            sysItems.forEach(i => i.classList.remove('is-connected-to-image'));
            if (imageOrigNext) {
                imageOrigParent.insertBefore(sysImage, imageOrigNext);
            } else {
                imageOrigParent.appendChild(sysImage);
            }
        }

        function insertImageAfter(item) {
            if (!sysImage) return;
            sysItems.forEach(i => i.classList.remove('is-connected-to-image'));
            item.classList.add('is-connected-to-image');
            // Quitar clase para reiniciar animación, insertar, luego re-añadir
            sysImage.classList.remove('is-inline');
            item.insertAdjacentElement('afterend', sysImage);
            requestAnimationFrame(() => {
                sysImage.classList.add('is-inline');
            });
        }

        function swapImage(newSrc) {
            if (!front || !back || front.src === newSrc) return;
            back.src = newSrc;
            back.onload = function () {
                front.style.opacity = '0';
                setTimeout(function () {
                    front.src = newSrc;
                    front.style.opacity = '1';
                }, 600);
            };
        }

        // Estado inicial
        if (isMobile()) {
            const activeInit = accordion ? accordion.querySelector('.decoracion-interior__accordion-item--active') : null;
            if (activeInit) insertImageAfter(activeInit);
        } else {
            sysItems.forEach(item => { item.style.transition = 'none'; });
            distributeHeights(accordion.querySelector('.decoracion-interior__accordion-item--active'));
            requestAnimationFrame(() => {
                sysItems.forEach(item => { item.style.transition = ''; });
            });
        }

        sysItems.forEach(item => {
            item.addEventListener('click', () => {
                if (item.classList.contains('decoracion-interior__accordion-item--active')) return;
                sysItems.forEach(i => i.classList.remove('decoracion-interior__accordion-item--active'));
                item.classList.add('decoracion-interior__accordion-item--active');
                if (isMobile()) {
                    insertImageAfter(item);
                } else {
                    distributeHeights(item);
                }
                swapImage(item.dataset.image);
            });
        });

        window.addEventListener('resize', () => {
            const active = accordion ? accordion.querySelector('.decoracion-interior__accordion-item--active') : null;
            if (!active) return;
            if (isMobile()) {
                insertImageAfter(active);
            } else {
                restoreImage();
                distributeHeights(active);
            }
        });
    });
</script>

<?php get_footer(); ?>