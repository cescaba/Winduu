<?php
/**
 * Modal Plus Ventanas De Aluminio SEO - Popup para mostrar detalles de las gamas
 *
 * @package winduu
 */
?>

<div class="modal-plus-control" id="modalPlusVentanasDeAluminioSeo">
    <div class="modal-plus-control__overlay"></div>
    
    <div class="modal-plus-control__wrapper">
        <button class="modal-plus-control__close" aria-label="Cerrar modal">
<svg width="15" height="15" viewBox="0 0 15 15" xmlns="http://www.w3.org/2000/svg" class="icon-close" aria-hidden="true" focusable="false">
  <path d="M14.0833 0.75L0.75 14.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
  <path d="M0.75 0.75L14.0833 14.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg>
        </button>

        <div class="modal-plus-control__header">
            <h2 class="modal-plus-control__title">Gamas</h2>
            
            <div class="modal-plus-control__tabs">
                <button class="modal-plus-control__tab modal-plus-control__tab--active" data-tab="control">
                    <div class="contenedor-texto-button">Plus Control</div>
                </button>
                <button class="modal-plus-control__tab" data-tab="urban">
                    <div class="contenedor-texto-button">Plus Urban</div>
                </button>
                <button class="modal-plus-control__tab" data-tab="secure">
                    <div class="contenedor-texto-button">Plus Secure</div>
                </button>
            </div>
        </div>

        <div class="modal-plus-control__container">
                <div class="modal-plus-control__panel modal-plus-control__panel--active" data-panel="control">
                    <?php 
                    get_template_part('template-parts/components/popup/modal-plus-content', null, [
                        'label' => 'GAMA',
                        'title' => 'Plus Control',
                        'description' => 'La opción PLUS Control integra un sistema domótico avanzado que permite gestionar la apertura, cierre de todas las persianas del hogar, desde nuestra app móvil o mando centralizado. Gracias a su programación horaria, el sistema se adapta al ritmo de la vivienda, permitiendo, por ejemplo, abrir por la mañana para ventilar de forma natural y cerrar en las horas de más calor o frío.',
                        'image' => get_template_directory_uri() . '/assets/images/plus-control_1.png',
                        'highlight_text' => 'Esta funcionalidad permite regular la entrada de luz y la temperatura interior según la intensidad solar, reduciendo la necesidad de climatización artificial y mejorando la eficiencia energética del hogar. Además, incorpora sensores de detección de obstáculos que garantizan un funcionamiento seguro en todo momento.',
                        'content' => "",
                        'features' => [
                            'PLUS Control no solo aporta comodidad, sino también ahorro energético y mayor control del ambiente interior, combinando innovación, comodidad y sostenibilidad en una sola solución.',
                            'Larga duración. No necesitan un mantenimiento muy exhaustivo y son fáciles de limpiar, por lo que una vez instaladas tienen una gran durabilidad y se amortizan rápidamente, llegando incluso a durar hasta 35 años.',
                            'Respetuosas con el medio ambiente. El PVC es un material 100% reciclable, y su capacidad aislante permite reducir el uso de energía. Además, durante su fabricación se emiten bajos niveles de contaminación y se emplea menos energía que en la de otros componentes.',
                            'Ignífugas. Las ventanas de PVC resisten ante incendios agresivos sin deformarse, lo que aumenta en gran medida la seguridad de los integrantes de la propiedad y de su contenido.',
                            'Versatilidad. En la actualidad encontramos una gran variedad de acabados y diseños que se adaptan a todo tipo de estilos y decoraciones.'
                        ],
                        'bottom_image' => get_template_directory_uri() . '/assets/images/plus-control_2.png'
                    ]);
                    ?>
                </div>

                <div class="modal-plus-control__panel" data-panel="urban">
                    <?php 
                    get_template_part('template-parts/components/popup/modal-plus-content', null, [
                        'label' => 'GAMA',
                        'title' => 'Plus Urban',
                        'description' => 'Urban convierte tu hogar en un espacio mucho más silencioso con tecnología de aislamiento acústico de última generación.',
                        'image' => get_template_directory_uri() . '/assets/images/plus-control_1.png',
                        'highlight_text' => 'Reduce el ruido exterior hasta en un 80%, permitiendo vivir en la ciudad sin vivir con el ruido de la ciudad.',
                        'features' => [
                            'PLUS Urban está diseñado para quienes viven en entornos urbanos ruidosos y buscan paz y tranquilidad sin renunciar a la vida en la ciudad.',
                            'Vidrio laminado acústico. Configuraciones especiales de cristal que absorben y disipan las ondas sonoras, creando una barrera efectiva contra el ruido del tráfico, obras y actividad urbana.',
                            'Sellado hermético premium. Sistema de juntas múltiples que elimina cualquier punto de entrada de ruido, complementado con burletes de alta densidad.',
                            'Certificación acústica. Atenuación sonora de hasta 45 dB, validada por laboratorios independientes según normativa europea.',
                            'Confort acústico verificado. Permite mantener conversaciones, trabajar o descansar sin interferencias del ruido exterior, mejorando significativamente la calidad de vida urbana.'
                        ],
                        'bottom_image' => get_template_directory_uri() . '/assets/images/plus-control_2.png'
                    ]);
                    ?>
                </div>

                <div class="modal-plus-control__panel" data-panel="secure">
                    <?php 
                    get_template_part('template-parts/components/popup/modal-plus-content', null, [
                        'label' => 'GAMA',
                        'title' => 'Plus Secure',
                        'description' => 'Secure blinda lo que más valoras con una protección que va un paso más allá. Refuerza el vidrio, optimiza los cierres y convierte la ventana en una barrera discreta y elegante.',
                        'image' => get_template_directory_uri() . '/assets/images/plus-control_1.png',
                        'highlight_text' => 'Seguridad de alto nivel que no se ve, pero se siente. Protección invisible que funciona 24/7.',
                        'features' => [
                            'PLUS Secure ofrece tranquilidad absoluta con tecnología de seguridad certificada que protege tu hogar sin comprometer la estética ni la funcionalidad.',
                            'Vidrio de seguridad laminado. Múltiples capas de vidrio con láminas de butiral que impiden la rotura completa, dificultando el acceso incluso ante intentos de intrusión violentos.',
                            'Herrajes antirrobo reforzados. Puntos de cierre multipunto en acero templado distribuidos estratégicamente, con certificación RC2/RC3 contra efracción.',
                            'Cilindro de alta seguridad. Sistema de cerradura antibumping y antiganzúa incluido de serie, compatible con sistemas de llave maestra.',
                            'Testado y certificado. Resistencia a impacto, palanca y perforación según normativa europea EN 1627, proporcionando hasta 3 minutos de resistencia ante intento de robo, tiempo suficiente para activar sistemas de alarma.'
                        ],
                        'bottom_image' => get_template_directory_uri() . '/assets/images/plus-control_2.png'
                    ]);
                    ?>
                </div>
            </div>
        </div>
    </div>
</div>
