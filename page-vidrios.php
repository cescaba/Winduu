<?php
$hero_bg = get_template_directory_uri() . '/assets/images/vidrios/vidrios-hero.webp';
/**
 * Template para la página Sostenibilidad
 * Template Name: Vidrios
 * @package winduu
 */

get_header(); ?>
<div class="site-content">
    <main class="sost-main ">
        <section class="glass-hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
            <div class="glass-hero__content">
                <h2>Guardian Glass, líder mundial en fabricación de vidrio</h2>
                <p>El vidrio no se ve, pero lo cambia todo. En Winduu trabajamos con Guardian Glass, uno de los mayores
                    productores e innovadores de vidrio del mundo.</p>
            </div>
            <div class="glass-hero__media-duplicate" style="background-image: url('<?php echo esc_url($hero_bg); ?>');"
                aria-hidden="true"></div>
            <button type="button" class="glass-hero__view-toggle js-glass-hero-view-toggle"
                aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>" aria-pressed="false">
                <span class="glass-hero__view-toggle-icon" aria-hidden="true">
                    <img class="glass-hero__view-toggle-image glass-hero__view-toggle-image--media"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                        alt="">
                </span>
                <span class="glass-hero__view-toggle-text" aria-hidden="true">
                    <img class="glass-hero__view-toggle-image glass-hero__view-toggle-image--text"
                        src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                        alt="">
                </span>
            </button>
        </section>

        <section class="tipologia-vidrio container contenedor-paddings">
            <h2>¿Qué tipología de vidrio te ofrecemos?</h2>
            <div class="tipologia-vidrio__content">
                <div class="grid-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/termiconew.webp"
                        alt="casa en medio de la naturaleza nevada">
                    <div class="grid-item__txt">
                        <h3>Térmico</h3>
                        <p>CONFORT TÉRMICO Y<br>EFICIENCIA DURANTE TODO EL AÑO</p>
                    </div>
                    <div class="grid-item__text__hover">
                        <h3>Térmico</h3>
                        <p>CONFORT TÉRMICO Y<br>EFICIENCIA DURANTE TODO EL AÑO</p>
                        <p>ClimaGuard es un vidrio inteligente de última generación, diseñado para optimizar el
                            aislamiento térmico sin renunciar a la luz natural. Gracias a su fina capa metálica
                            invisible, actúa como una barrera selectiva que refleja el calor hacia el interior en
                            invierno y lo bloquea en verano. Mantiene una temperatura interior más estable, reduce el
                            uso de calefacción o aire acondicionado y mejora la eficiencia energética del hogar. Una
                            solución discreta y eficiente, pensada para aportar confort y sostenibilidad a tus
                            cerramientos.</p>
                    </div>
                </div>
                <div class="grid-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/controlnew.webp"
                        alt="paisaje soleado visto desde dentro de casa a traves de una ventana">
                    <div class="grid-item__txt">
                        <h3>Control solar</h3>
                        <p>ENTRADA DE LUZ NATURAL<br> SIN EXCESO DE CALOR</p>
                    </div>
                    <div class="grid-item__text__hover">
                        <h3>Control solar</h3>
                        <p>ENTRADA DE LUZ NATURAL<br> SIN EXCESO DE CALOR</p>
                        <p>Guardian Sun es un vidrio inteligente de control solar ideal para grandes superficies
                            acristaladas como fachadas, techos de vidrio o invernaderos. Gracias a su tecnología
                            selectiva, bloquea una alta proporción de la radiación solar y reduce el deslumbramiento,
                            sin sacrificar la entrada de luz natural. El resultado son espacios luminosos y más frescos,
                            incluso en climas cálidos, con menor necesidad de climatización. Una solución eficiente para
                            mantener el confort térmico sin renunciar a la transparencia.</p>
                    </div>
                </div>
                <div class="grid-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/acusticonew.webp"
                        alt="fachada acristalada de edificios altos">
                    <div class="grid-item__txt">
                        <h3>Acústico</h3>
                        <p>AISLAMIENTO ACÚSTICO<br>SIN RENUNCIAR A LA LUZ</p>
                    </div>
                    <div class="grid-item__text__hover">
                        <h3>Acústico</h3>
                        <p>AISLAMIENTO ACÚSTICO<br>SIN RENUNCIAR A LA LUZ</p>
                        <p>Lamiglass Acoustic es un vidrio laminado diseñado para reducir el ruido exterior y mejorar el
                            confort acústico en el interior. Incorpora una lámina intermedia especial que actúa como
                            barrera frente a las ondas sonoras, atenuando ruidos procedentes del tráfico, vecinos o
                            entornos urbanos. Todo ello sin comprometer la entrada de luz natural ni la estética del
                            cerramiento. Una solución pensada para viviendas en zonas ruidosas, centros urbanos u
                            oficinas, aportando tranquilidad y confort acústico, con la calidad y fiabilidad de Guardian
                            Glass.</p>
                    </div>
                </div>
                <div class="grid-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/seguridadnew.webp"
                        alt="Terraza de una casa con un perimetro acristalado">
                    <div class="grid-item__txt">
                        <h3>De seguridad</h3>
                        <p>SEGURIDAD Y PROTECCIÓN<br>SIN PERDER TRANSPARENCIA</p>
                    </div>
                    <div class="grid-item__text__hover">
                        <h3>De seguridad</h3>
                        <p>SEGURIDAD Y PROTECCIÓN<br>SIN PERDER TRANSPARENCIA</p>
                        <p>Vidrio laminado de seguridad que combina varias hojas de vidrio unidas por una o más láminas
                            intermedias altamente resistentes. En caso de rotura, los fragmentos quedan adheridos a la
                            lámina, reduciendo el riesgo de lesiones o intrusiones. Una solución adecuada para
                            viviendas, accesos, puertas acristaladas o zonas expuestas a impactos, que refuerza la
                            protección sin perder transparencia ni diseño. Aporta mayor resistencia frente a intentos de
                            robo, vandalismo o condiciones climáticas exigentes. Seguridad y confort visual en un mismo
                            vidrio, con la garantía de Guardian Glass.</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="soluciones container contenedor-paddings">
            <div class="soluciones-txt">
                <h2>En Winduu personalizamos el vidrio al máximo</h2>
                <p>Ofreciéndote distintas opciones a medida para combinar seguridad, control acústico y control solar en
                    un mismo cerramiento.
                </p>
            </div>
            <div class="grid-soluciones">
                <div class="grid-soluciones__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/prestaciones.webp"
                        alt="documentación">
                    <div class="grid-soluciones__item__txt">
                        <h3>Prestaciones a medida</h3>
                        <p>Cada vidrio se configura según las exigencias del espacio, ajustando sus prestaciones
                            térmicas, acústicas y de seguridad para que todo funcione como debe.</p>
                    </div>
                </div>
                <div class="grid-soluciones__item">

                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/intercalario.webp"
                        alt="acristalamiento con intercalario TPS">
                    <div class="grid-soluciones__item__txt">
                        <h3>Intercalario TPS</h3>
                        <p>El separador termoplástico TPS mejora el aislamiento térmico y acústico, reduce la pérdida de
                            energía y evita la condensación en los bordes.
                        </p>
                    </div>
                </div>
                <div class="grid-soluciones__item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/gasargon.webp"
                        alt="gotas de gas argón">
                    <div class="grid-soluciones__item__txt">
                        <h3>Gas argón de serie</h3>
                        <p>Incluido en todas nuestras cámaras, refuerza el aislamiento interior, aporta mayor confort y
                            mejora la eficiencia energética del conjunto.
                        </p>
                    </div>
                </div>
            </div>
        </section>
        <section class="casa-desierto container">
            <img src="<?php echo get_template_directory_uri(); ?>/assets/images/vidrios/cielo-estrellado.webp"
                alt="casa en medio del desierto con un cielo estrellado">
            <div class="casa-desierto__txt">
                <h2>La Casa del Desierto</h2>
                <p>Uno de los proyectos más exclusivos, creativos, arriesgados y exigentes de Guardian Glass,
                    desarrollado recientemente en España con un objetivo muy claro: poner a prueba, durante todo un año
                    y en condiciones reales, el papel del vidrio en nuestra vida diaria, incluso en un entorno tan
                    extremo como el desierto. </p>

                <p>Winduu facilita la elección del vidrio adecuado según las especificaciones de cada proyecto,
                    aportando asesoramiento durante todo el proceso. </p>
            </div>
        </section>
        <section class="certificaciones container contenedor-paddings">
            <div class="certificaciones-container">
                <h2>Certificaciones</h2>
                <p>Trabajamos con vidrios que cumplen con los estándares más exigentes del sector, para que tengas la
                    tranquilidad de que responden como deben en cada situación.</p>
            </div>
            <div class="certificaciones-grid">
                <p>LOGO CERTIFICACIÓN</p>
                <p>LOGO CERTIFICACIÓN</p>
                <p>LOGO CERTIFICACIÓN</p>
                <p>LOGO CERTIFICACIÓN</p>
            </div>

        </section>
        <div class="data-grid container contenedor-paddings">
            <div class="data-grid__item">
                <h3 class="com-metrics__value" data-count="160">0</h3>
                <p>Países distribuidos en los 5 continentes </p>
            </div>
            <div class="data-grid__item">
                <h3 class="com-metrics__value" data-count="500" data-suffix=" km">0</h3>
                <p>Vidrio flotado producido cada día</p>
            </div>
            <div class="data-grid__item">
                <h3 class="com-metrics__value" data-count="24">0</h3>
                <p>Líneas de vidrio float en todo el mundo</p>
            </div>
        </div>
        <section class="FAQ">
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Preguntas frecuentes',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '1. ¿Qué tipo de vidrio necesito según mi vivienda y la seguridad que quiero conseguir?',
                        'a' => 'Los sistemas Winduu están preparados para integrar cierres multipunto, vidrios de seguridad y configuraciones reforzadas según el nivel de exigencia del proyecto. La seguridad no depende de un único elemento, sino del conjunto: perfil, vidrio y sistema de cierre.'
                    ],
                    [
                        'q' => '2. ¿Se pueden combinar varias prestaciones en un mismo vidrio?',
                        'a' => 'Sí. El vidrio se configura a medida, combinando aislamiento térmico, control acústico y seguridad según las necesidades del proyecto.
'
                    ],
                    [
                        'q' => '3. ¿Qué diferencia hay entre un vidrio estándar y uno de alto rendimiento?',
                        'a' => 'Un vidrio de alto rendimiento incorpora capas selectivas, laminados o gas en cámara que mejoran el aislamiento, reducen el ruido y optimizan el confort interior.'
                    ],
                    [
                        'q' => '4. ¿El vidrio influye realmente en el consumo energético de la casa?',
                        'a' => 'Sí. Un vidrio bien configurado reduce pérdidas térmicas y la entrada de calor, lo que disminuye el uso de calefacción y aire acondicionado.'
                    ],
                ],
            ]); ?>
        </section>
        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main>
</div><!-- .site-content -->

<?php get_footer(); ?>
<script src="<?php echo get_template_directory_uri(); ?>/js/mobilehover.js"></script>