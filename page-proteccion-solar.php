<?php

/**
 * Template Name: Protección solar
 * Template Post Type: page
 *
 * @package winduu
 */

$theme_uri = get_template_directory_uri();

// Imágenes (assets/images/proteccion-solar)
$hero_bg = $theme_uri . '/assets/images/proteccion-solar/hero.webp';

// Persianas
$img_persiana_1 = $theme_uri . '/assets/images/proteccion-solar/persiana-enrollable.webp';
$img_persiana_2 = $theme_uri . '/assets/images/proteccion-solar/persiana-orientable.webp';
$img_persiana_3 = $theme_uri . '/assets/images/proteccion-solar/persiana-autoblocante.webp';

// Mallorquinas
$img_mallorquina_1 = $theme_uri . '/assets/images/proteccion-solar/mallorquina-practicable.webp';
$img_mallorquina_2 = $theme_uri . '/assets/images/proteccion-solar/mallorquina-corredera.webp';
$img_mallorquina_3 = $theme_uri . '/assets/images/proteccion-solar/mallorquina-plegable.webp';

// Mosquiteras (showcase)
$img_mosq_default = $theme_uri . '/assets/images/proteccion-solar/mosquitera-plisada.webp';
$img_mosq_alt = $theme_uri . '/assets/images/proteccion-solar/mosquitera-placeholder-2.png';

get_header();
?>

<div class="site-content">
	<main id="primary" class="site-main proteccion-solar">

		<!-- HERO -->
		<section class="solar-hero" style="background-image: url('<?php echo esc_url($hero_bg); ?>');">
			<div class="solar-hero__container container">
				<div class="solar-hero__box">
					<h1 class="solar-hero__title">Protección solar</h1>
					<p class="solar-hero__text">
						Persianas, mallorquinas y mosquiteras diseñadas para integrarse de forma natural con nuestras ventanas de aluminio y PVC. Aportan confort, seguridad y control solar, con soluciones que encajan fácilmente en obra y se adaptan a distintos tipos de proyecto. Disponibles en múltiples sistemas, acabados y opciones de automatización.
					</p>
					<a class="btn btn--lima solar-hero__cta" href="#persianas">
						Descargar catálogo
						<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/arrow.svg'); ?>" alt=""
							loading="lazy" decoding="async">
					</a>
				</div>
			</div>
			<div class="solar-hero__media-duplicate"
				style="background-image: url('<?php echo esc_url($hero_bg); ?>');"
				aria-hidden="true"></div>
			<button type="button"
				class="solar-hero__view-toggle js-solar-hero-view-toggle"
				aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>"
				aria-pressed="false">
				<span class="solar-hero__view-toggle-icon" aria-hidden="true">
					<img class="solar-hero__view-toggle-image solar-hero__view-toggle-image--media"
						src="<?php echo esc_url($theme_uri . '/assets/icons/image-icon.svg'); ?>" alt="">
				</span>
				<span class="solar-hero__view-toggle-text" aria-hidden="true">
					<img class="solar-hero__view-toggle-image solar-hero__view-toggle-image--text"
						src="<?php echo esc_url($theme_uri . '/assets/icons/text-icon.svg'); ?>" alt="">
				</span>
			</button>
		</section>
		<div class="espacio-arriba-page" data-header-theme="dark"></div>

		<!--
			=========== SISTEMA STICKY NAV (SCROLLSPY) COMO EN DOMÓTICA ===========
		-->
		<div class="solar-sections-wrapper" data-header-theme="dark">

			<!-- Un único Nav sticky que flotará sobre las secciones listadas abajo -->
			<div id="domotica-nav-sticky" class="solar-nav-sticky-container container">
				<nav class="solar-nav" aria-label="Secciones protección solar">
					<div class="solar-nav__inner">
						<a class="solar-pill is-active" href="#persianas" data-target="persianas">Persianas</a>
						<a class="solar-pill" href="#mallorquinas" data-target="mallorquinas">Mallorquinas</a>
						<a class="solar-pill" href="#mosquiteras" data-target="mosquiteras">Mosquiteras</a>
					</div>
				</nav>
			</div>
			<!-- PERSIANAS -->
			<section id="persianas"  class="solar-section solar-section--persianas container" data-section="persianas">
				<header class="solar-section__header">
					<h2>Persianas de aluminio</h2>
					<p>
						En Winduu te ofrecemos una completa gama de persianas de aluminio, diseñadas para adaptarse a cualquier necesidad. 
						Desde modelos enrollables hasta soluciones orientables o autoblocantes, cada sistema permite controlar la luz, 
						mejorar el aislamiento y aumentar la seguridad, manteniendo siempre una instalación sencilla y un funcionamiento fiable.
					</p>
				</header>
				<div class="solar-cards solar-cards--3">
					<article class="solar-card">
						<img class="solar-card__img" src="<?php echo esc_url($img_persiana_1); ?>"
							alt="Persiana enrollable" loading="lazy" decoding="async" />
						<div class="solar-card__body">
							<h3>Enrollables</h3>
							<p>Lamas de aluminio inyectadas en poliuretano para un máximo aislamiento. Disponibles en distintas densidades, 
								permiten ventilación natural y un control equilibrado de la entrada de luz.

							</p>
							<button class="solar-card__btn" type="button" aria-label="Ficha técnica Enrollables">
								<span>FICHA TÉCNICA</span>
								<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/arrow-rosa.svg'); ?>"
									alt="" loading="lazy" decoding="async">
							</button>
						</div>
					</article>
					<article class="solar-card">
						<img class="solar-card__img" src="<?php echo esc_url($img_persiana_2); ?>"
							alt="Persiana orientable" loading="lazy" decoding="async" />
						<div class="solar-card__body">
							<h3>Orientables</h3>
							<p>Permiten girar las lamas para regular la entrada de luz como una persiana veneciana. 
								Persiana y estor en un solo sistema. Facilitan el control de luz y ventilación de forma precisa.
							</p>
							<button class="solar-card__btn" type="button" aria-label="Ficha técnica Orientables">
								<span>FICHA TÉCNICA</span>
								<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/arrow-rosa.svg'); ?>"
									alt="" loading="lazy" decoding="async">
							</button>
						</div>
					</article>
					<article class="solar-card">
						<img class="solar-card__img" src="<?php echo esc_url($img_persiana_3); ?>"
							alt="Persiana autoblocante" loading="lazy" decoding="async" data-header-theme="light"/>
						<div class="solar-card__body">
							<h3>Autoblocantes</h3>
							<p>Persianas de seguridad con sistema de bloqueo automático ante intentos de levantamiento desde el exterior. 
								Recomendadas para plantas bajas, segundas residencias o locales que requieren un plus de protección.</p>
							<button class="solar-card__btn" type="button" aria-label="Ficha técnica Autoblocantes">
								<span>FICHA TÉCNICA</span>
								<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/arrow-rosa.svg'); ?>"
									alt="" loading="lazy" decoding="async">
							</button>
						</div>
					</article>
				</div>
			</section>
			<!-- "Una solución a cada necesidad" -->
			<section class="solar-solution container contenedor-paddings" aria-label="Una solución a cada necesidad">
				<div class="solar-solution__left">
					<h2>Una solución a cada necesidad</h2>
					<p>
						De diseño elegante y robusto, con altas prestaciones de aislamiento térmico y acústico, y opciones domóticas. 
						Las persianas Winduu aportan eficiencia energética, confort diario y un buen nivel de seguridad en el hogar.
					</p>
				</div>
				<div class="solar-features">
					<article class="solar-feature">
						<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/seguras.svg'); ?>"
							alt="" loading="lazy" decoding="async">
						<h3>Seguras</h3>
						<p>De aluminio robusto, ofrecen alta seguridad desde su diseño, con opción autoblocante para reforzar la protección.</p>
					</article>
					<article class="solar-feature">
						<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/inteligentes.svg'); ?>"
							alt="" loading="lazy" decoding="async">
						<h3>Inteligentes</h3>
						<p>Con domótica integrada, permiten programación horaria y control desde la app o el mando. Integran sensores de lluvia y obstáculos.</p>
					</article>
					<article class="solar-feature">
						<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/eficientes.svg'); ?>"
							alt="" loading="lazy" decoding="async">
						<h3>Eficientes</h3>
						<p>Lamas fabricadas con poliuretano inyectado, mejoran el aislamiento y contribuyen al confort térmico.</p>
					</article>
					<article class="solar-feature">
						<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/duraderas.svg'); ?>"
							alt="" loading="lazy" decoding="async">
						<h3>Duraderas</h3>
						<p>Fabricadas en aluminio de alta calidad, resisten el uso y las condiciones climáticas, garantizando una larga vida útil y bajo mantenimiento.</p>
					</article>
				</div>
			</section>
			<!-- MALLORQUINAS -->
			<section id="mallorquinas" class="solar-section solar-section--mallorquinas container"
				data-section="mallorquinas">

				<header class="solar-section__header">
					<h2>Mallorquinas</h2>
					<p>
						Nuestras mallorquinas combinan la estética tradicional con diseño actual y la resistencia del aluminio. 
						Aportan protección solar, ventilación regulable, privacidad y seguridad, con acabados duraderos y sin mantenimiento. 
						Pensadas para integrarse en todo tipo de fachadas con un carácter claramente mediterráneo.
					</p>
				</header>

				<div class="solar-cards solar-cards--3">
					<article class="solar-card">
						<img class="solar-card__img" src="<?php echo esc_url($img_mallorquina_1); ?>"
							alt="Mallorquina practicable" loading="lazy" decoding="async" />
						<div class="solar-card__body">
							<h3>Control solar</h3>
							<p>Permiten regular la entrada de luz de forma natural, adaptándose a cada momento del día.
								Ajusta el nivel de exposición sin necesidad de sistemas adicionales y mejora el confort en el interior.
							</p>
							<button class="solar-card__btn" type="button" aria-label="Ficha técnica Practicables">
								<span>FICHA TÉCNICA</span>
								<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/arrow-rosa.svg'); ?>"
									alt="" loading="lazy" decoding="async">
							</button>
						</div>
					</article>

					<article class="solar-card">
						<img class="solar-card__img" src="<?php echo esc_url($img_mallorquina_2); ?>"
							alt="Mallorquina corredera" loading="lazy" decoding="async" />
						<div class="solar-card__body">
							<h3>Ventilación constante</h3>
							<p>Facilitan la ventilación sin perder privacidad ni seguridad.
								Una solución que permite renovar el aire de forma continua, manteniendo el espacio protegido.
							</p>
							<button class="solar-card__btn" type="button" aria-label="Ficha técnica Correderas">
								<span>FICHA TÉCNICA</span>
								<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/arrow-rosa.svg'); ?>"
									alt="" loading="lazy" decoding="async">
							</button>
						</div>
					</article>

					<article class="solar-card">
						<img class="solar-card__img" src="<?php echo esc_url($img_mallorquina_3); ?>"
							alt="Mallorquina plegable" loading="lazy" decoding="async"  data-header-theme="light"/>
						<div class="solar-card__body">
							<h3>Integración en fachada</h3>
							<p>Se adaptan al diseño arquitectónico, tanto en obra nueva como en rehabilitación.
								Aportan coherencia estética y un acabado duradero que forma parte del conjunto de la fachada.</p>
							<button class="solar-card__btn" type="button" aria-label="Ficha técnica Plegables">
								<span>FICHA TÉCNICA</span>
								<img src="<?php echo esc_url($theme_uri . '/assets/images/proteccion-solar/arrow-rosa.svg'); ?>"
									alt="" loading="lazy" decoding="async" >
							</button>
						</div>
					</article>
				</div>
			</section>
			<!-- MOSQUITERAS -->
			<section id="mosquiteras" class="solar-section solar-section--mosquiteras container"
				data-section="mosquiteras">
				<header class="solar-section__header">
					<h2>Mosquiteras</h2>
					<p>
						Diseñadas para integrarse con discreción, nuestras mosquiteras de aluminio protegen frente a insectos 
						sin comprometer la ventilación ni la entrada de luz. Disponibles en versiones correderas, plisadas o enrollables, 
						con opción de motorización. Se adaptan a cualquier tipo de ventana o puerta.
					</p>
				</header>
				<div class="solar-showcase" role="region" aria-label="Modelos de mosquiteras">
					<div class="solar-showcase__frame">
						<img class="solar-showcase__img" src="<?php echo esc_url($img_mosq_default); ?>"
							alt="Mosquitera" loading="lazy" decoding="async" data-mosq-image />
						<div class="solar-tabs" role="tablist" aria-label="Tipos de mosquiteras">
							<button class="solar-tab" type="button" role="tab" aria-selected="false" data-mosq-tab
								data-img="<?php echo esc_url($img_mosq_default); ?>">Fijas</button>
							<button class="solar-tab" type="button" role="tab" aria-selected="false" data-mosq-tab
								data-img="<?php echo esc_url($img_mosq_alt); ?>">Enrollables</button>
							<button class="solar-tab" type="button" role="tab" aria-selected="false" data-mosq-tab
								data-img="<?php echo esc_url($img_mosq_alt); ?>">Practicables</button>
							<button class="solar-tab" type="button" role="tab" aria-selected="false" data-mosq-tab
								data-img="<?php echo esc_url($img_mosq_alt); ?>">Correderas</button>
							<button class="solar-tab is-active" type="button" role="tab" aria-selected="true"
								data-mosq-tab data-img="<?php echo esc_url($img_mosq_default); ?>">Plisadas</button>
							<button class="solar-tab" type="button" role="tab" aria-selected="false" data-mosq-tab
								data-img="<?php echo esc_url($img_mosq_alt); ?>">Plisadas dobles</button>
						</div>
					</div>
				</div>
			</section>
		</div> <!-- .domotica-sections-wrapper -->

		<!-- FAQ (COM09) -->
		<section class="solar-faq">
			<?php
			get_template_part('template-parts/components/COM09-faq', null, [
				'title' => 'FAQS',
				'open_first' => true,
				'items' => [
					['q' => '1. ¿Qué sistema de protección solar es más adecuado para mi casa?', 'a' => 'Depende de lo que necesites: las persianas controlan luz y aislamiento, las mallorquinas aportan ventilación y estética, y las mosquiteras protegen sin perder aire ni luz.'],
					['q' => '2. ¿Las persianas mejoran el aislamiento de la vivienda?', 'a' => 'Sí. Especialmente las de aluminio con poliuretano inyectado, que ayudan a reducir la entrada de calor o frío y mejoran el confort interior.'],
					['q' => '3. ¿Se pueden automatizar los sistemas de protección solar?', 'a' => 'Sí. Incorporan opciones domóticas que permiten controlar apertura, cierre o programación desde app o mando.'],
					['q' => '4. ¿Qué opción es mejor si busco seguridad adicional?', 'a' => 'Las persianas autoblocantes están diseñadas para dificultar intentos de apertura desde el exterior, siendo especialmente útiles en plantas bajas o segundas residencias.'],
				],
			]);
			?>
		</section>
		<div class="espacio-arriba-page" data-header-theme="dark"></div>

	</main>
</div>

<?php get_footer(); ?>
<script src="<?php echo esc_url($theme_uri . '/js/proteccion-solar.js'); ?>"></script>
