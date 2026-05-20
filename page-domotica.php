<?php
// v2
$hero_bg = get_template_directory_uri() . '/assets/images/domotica/domotica-hero.webp';
/**
 * Template Name: Domotica

 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package winduu
 */

get_header();
?>

<div class="site-content" data-header-theme="dark">
  <main id="primary" class="site-main">

    <!-- HERO (full width) -->
    <section class="hero-domotica" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
      <div class="container">
        <div class="hero-domotica__content">
          <h2>Domótica</h2>
          <p>
            Control inteligente pensado para hacerte la vida más fácil. Automatiza persianas, puertas y cancelas con
            nuestras soluciones domóticas de última tecnología. Gestiona todo desde tu mando, app, huella, teclado o
            asistentes de voz como Alexa, Siri o Google Home.
          </p>
        </div>
        <button id="hero-domotica-toggle" class="hero-toggle-btn" aria-label="Mostrar vista de imagen"
          aria-pressed="false">
          <span class="hero-toggle-btn__icon-media" aria-hidden="true">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>" alt="">
          </span>
          <span class="hero-toggle-btn__icon-text" aria-hidden="true">
            <img src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>" alt="">
          </span>
        </button>
      </div>
    </section>

    <!-- DESCUBRIR -->
    <section class="descubrir-container container contenedor-paddings">
      <div class="descubrir-container__content">
        <h2>La tecnología que conecta tu espacio hoy</h2>
        <p>Conecta y controla tu espacio de forma sencilla desde el mando, la app o la voz, gestionando todos los
          elementos desde un mismo sistema.</p>
      </div>

      <div class="descubrir-container__tec">
        <article class="tec-item">
          <div class="tec-txt">
            <h3>Mando a distancia</h3>
            <p>Te ofrecemos la última tecnología en sistemas de espacios motorizados de la mano de A-OK Motors.</p>
          </div>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/mando.webp"
            alt="mando a distancia">
        </article>

        <article class="tec-item">
          <div class="tec-txt">
            <h3>Aplicación móvil</h3>
            <p>
              Controla todos los dispositivos inteligentes de tu hogar a través de la App TUYA Smart, gratuita en App
              Store y Google Play.
            </p>
            <div class="store-btns">
              <a class="str-btn" href="#" aria-label="Descargar en App Store">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/appstore.svg"
                  alt="App Store">
              </a>
              <a class="str-btn" href="#" aria-label="Descargar en Google Play">
                <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/googleplay.svg"
                  alt="Google Play">
              </a>
            </div>
          </div>
          <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/movil.webp"
            alt="teléfono móvil">
        </article>

        <article class="tec-item">
          <div class="tec-txt">
            <h3>Asistencia por voz</h3>
            <p>
              Gestiona tu día a día usando solo la voz. Compatible con asistentes como Amazon Alexa, Siri o Google Home.
            </p>
          </div>

          <div class="icons-grid">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/icon-alexa.png"
              alt="icono Alexa">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/icon-siri.png"
              alt="icono Siri">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/icon-Ghome.png"
              alt="icono Google Home">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/alexa.png"
              alt="Alexa">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/siri.png" alt="Siri">
            <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/Ghome.png"
              alt="Google Home">
          </div>
        </article>
      </div>
    </section>

    <!-- 
      =========== SISTEMA STICKY NAV (SCROLLSPY) ===========
      INSTRUCCIONES PARA REUTILIZAR EN OTRA PÁGINA:
      1. Envuelve todo el conjunto de secciones por las que quieres navegar 
         en este div contenedor (ej. class="domotica-sections-wrapper").
         Esto le dice a la posición "sticky" dónde termina para dejar de flotar.
      2. Mueve tu menú de navegación (`<nav>`) e introdúcelo en un div como 
         `.domotica-nav-sticky-container` situado justo después de abrir el wrapper. 
      3. Añade la clase JS adecuada a las secciones y botones, y copia los estilos en SCSS.
      ======================================================
    -->
    <div class="domotica-sections-wrapper">

      <!-- Un único Nav sticky que flotará sobre las secciones listadas abajo -->
      <!-- IMPORTANTE: No usar 'contenedor-paddings' aquí para evitar heredar márgenes o paddings gigantes -->
      <div id="domotica-nav-sticky" class="domotica-nav-sticky-container container">
        <nav class="solar-nav domotica-nav" aria-label="Secciones domótica">
          <div class="solar-nav__inner">
            <a class="solar-pill is-active" href="#section-puertas" data-target="section-puertas">Puertas</a>
            <a class="solar-pill" href="#section-persianas" data-target="section-persianas">Persianas</a>
            <a class="solar-pill" href="#section-cancelas" data-target="section-cancelas">Cancelas</a>
          </div>
        </nav>
      </div>

      <!-- SECCIÓN PUERTAS -->
      <section id="section-puertas" class="domotica-section puertas-section container contenedor-paddings">

        <div class="puertas-container">
          <h2 class="puertas-title" data-nav-anchor="section-puertas">
            <span class="puertas-span-1">3 opciones seguras</span>
            <span class="puertas-span-2">para abrir tu puerta</span>
          </h2>

          <div class="cards-container">
            <article class="card-item">
              <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/appmovil.webp"
                alt="Aplicación móvil">
              <h3>Aplicación móvil</h3>
              <p>
                Controla la apertura y el cierre a distancia desde la app TUYA Smart, sin necesidad de llaves físicas y
                con la posibilidad de compartir accesos cuando lo necesites.
              </p>
            </article>

            <article class="card-item">
              <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/huelladig.webp"
                alt="Huella digital">
              <h3>Huella digital</h3>
              <p>
                Desbloquea la puerta con tu huella dactilar de forma rápida y segura, con un sistema de identificación
                único.
              </p>
            </article>

            <article class="card-item">
              <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/teccodig.webp"
                alt="Teclado de código numérico">
              <h3>Teclado de código numérico</h3>
              <p>
                Accede mediante un código PIN, una solución práctica que sustituye o complementa las llaves
                tradicionales.
              </p>
            </article>
          </div>
        </div>
      </section>

      <!-- SECCIÓN PERSIANAS -->
      <section id="section-persianas" class="domotica-section persianas-section container contenedor-paddings">

        <div class="persianas-container">
          <h2 data-nav-anchor="section-persianas">Motoriza tus persianas</h2>
          <p>
            Automatiza la apertura y cierre de persianas para gestionar la luz y la privacidad con mayor precisión.
            Control directo desde app, mando o voz, adaptado al uso diario de la vivienda.
          </p>

          <div class="cards-container">
            <article class="card-item">
              <img
                src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/aperturaycierre.webp"
                alt="Apertura y cierre">
              <h3 class="persianas-span-1">Apertura y cierre por app, por voz o por mando</h3>
              <p>Controla la subida y bajada de tus persianas desde el mando, la app o mediante asistentes de voz. Tres
                formas de gestionar la luz y la privacidad de forma cómoda y directa.</p>
            </article>

            <article class="card-item">
              <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/controlhorario.webp"
                alt="Control horario">
              <h3 class="persianas-span-2">Control horario</h3>
              <p>
                Permite programar la apertura y cierre de las persianas según el momento del día.
                Ajusta la entrada de luz de forma automática y adapta el espacio a tu ritmo diario.

              </p>
            </article>

            <article class="card-item">
              <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/detcobstaculos.webp"
                alt="Detección de obstáculos">
              <h3 class="persianas-span-3">Detección de obstáculos</h3>
              <p>
                Sistema de seguridad que detiene la persiana si detecta un obstáculo durante el recorrido. Protege el
                mecanismo y evita incidencias en el uso diario.
              </p>
            </article>
          </div>
        </div>
      </section>

      <!-- SECCIÓN CANCELAS -->
      <section id="section-cancelas" class="domotica-section cancelas-section container contenedor-paddings">

        <div class="cancelas-container">
          <h2 data-nav-anchor="section-cancelas"><span class="cancelas-span-1">2 opciones cómodas</span> de abrir y cerrar tu cancela</h2>

          <div class="cards-container">
            <article class="card-item">
              <img
                src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/aperturacancela.webp"
                alt="Apertura y cierre cancela">
              <h3 class="cancelas-span-2">Apertura y cierre por app o por mando</h3>
              <p>Gestiona el acceso a tu propiedad de forma sencilla y sin llaves físicas.</p>
            </article>

            <article class="card-item">
              <img src="<?php echo esc_url(get_template_directory_uri()); ?>/assets/images/domotica/tecnumcancela.webp"
                alt="Teclado numérico cancela">
              <h3>Teclado de código numérico</h3>
              <p>
                Abre tu cancela practicable o corredera introduciendo un código PIN. Una solución práctica que sustituye
                o complementa las llaves físicas.

              </p>
            </article>
          </div>
        </div>
      </section>
    </div> <!-- .domotica-sections-wrapper -->

    <!-- FAQ -->
    <!-- FAQ -->
    <?php
    get_template_part('template-parts/components/COM09-faq', null, [
      'title' => 'Preguntas frecuentes',
      'open_first' => true,
      'items' => [
        [
          'q' => '1. ¿Qué puedo controlar con la domótica en mi casa?',
          'a' => 'Puedes gestionar persianas, puertas y cancelas desde un único sistema. Controlas apertura, cierre y programación desde app, mando o asistentes de voz.
'
        ],
        [
          'q' => '2. ¿Es necesario tener conocimientos técnicos para usarla?
',
          'a' => 'No. Está pensada para un uso sencillo e intuitivo. Puedes gestionar todo desde el móvil, con mando o incluso mediante voz.
'
        ],
        [
          'q' => '3. ¿Qué opciones hay para abrir la puerta sin llave?',
          'a' => 'Puedes acceder mediante app, huella digital o código numérico. Son sistemas pensados para sustituir o complementar el uso de llaves físicas.
'
        ],
        [
          'q' => '4. ¿La domótica mejora realmente el día a día?',
          'a' => 'Sí. Automatizar tareas como subir persianas o abrir accesos reduce esfuerzo, aporta comodidad y permite gestionar la vivienda de forma más eficiente.

'
        ],
      ],
    ]);
    ?>

    <!-- Espaciador inferior obligatorio -->
    <div class="espacio-arriba-page" data-header-theme="dark"></div>

  </main><!-- #primary -->

</div><!-- .site-content -->

<script src="<?php echo esc_url(get_template_directory_uri()); ?>/js/domotica.js"></script>
<script src="<?php echo esc_url(get_template_directory_uri()); ?>/js/hero-toggle.js"></script>

<?php get_footer(); ?>