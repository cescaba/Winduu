<?php
$img1 = get_template_directory_uri() . '/assets/images/profesionales/hero1.webp';
$img2 = get_template_directory_uri() . '/assets/images/profesionales/hero2.webp';
$arrow_left = get_template_directory_uri() . '/assets/images/profesionales/blackarrowleft.svg';
$arrow_right = get_template_directory_uri() . '/assets/images/profesionales/blackarrowright.svg';

/**
 * Template para la página Profesionales
 * Template Name: Profesionales
 * @package winduu
 */
set_query_var('winduu_header_theme', 'dark');
set_query_var('winduu_footer_theme', 'light');
get_header(); ?>
<div class="site-content">
    <main id="primary" class="prof-main" data-header-theme="dark">
        <section class="prof-unete" >
            <div class="container">
                <div class="unete-txt">
                    <h2>Únete a la red profesional de distribuidores e instaladores de ventanas Winduu</h2>
                    <p>Si trabajas en el sector de la ventana y quieres vender mejor, Winduu nace para que la venta vuelva a centrarse en el valor. Puedes hacerlo de tres formas.</p>
                </div>
                <div class="content-unete-img">
                    <article class="unete-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/image1.webp"
                            alt="Interior de una tienda Winduu">
                        <div class="unete-img-txt">
                            <h3>Tienda Winduu</h3>
                            <p>Abre tu tienda Winduu y forma parte de la marca que está cambiando cómo se perciben y se venden las ventanas en este país. Respaldada por una fábrica altamente automatizada y un modelo que está elevando el estándar del sector.</p>
                        </div>
                    </article>
                    <article class="unete-img">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/image2.webp"
                            alt="Interior de una tienda Winduu">
                        <div class="unete-img-txt">
                            <h3>Distribuidor oficial</h3>
                            <p>Integra Winduu en tu showroom y amplía tu oferta con ventanas de altas prestaciones en aluminio y PVC. Incorpora un estándar claro en tu oferta y una referencia sólida que puedes defender con argumentos, no solo con precio.</p>
                        </div>
                    </article>
                    <article class="unete-img">
                        <img data-header-theme="light" src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/image3.webp"
                            alt="Interior de una tienda Winduu">
                        <div class="unete-img-txt">
                            <h3>Distribuidor autorizado</h3>
                            <p>Amplía tu catálogo con las ventanas Winduu y trabaja con un producto desarrollado bajo un concepto claro de marca y posicionamiento. Tendrás formación técnica desde el inicio para integrarlo en tu día a día.</p>
                        </div>
                    </article>
                </div>
            </div>
        </section>
        <section class="prof-sumate container">
            <div class="prof-sumate-txt">
                <h2>Abre una tienda de ventanas que definen un nuevo estándar</h2>
                <p>Con una tienda Winduu no empiezas con una estructura pensada para vender con claridad y trabajar con orden desde el primer día.</p>
            </div>
            <div class="sumate-grid">
                <article class="sumate-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon1.svg"
                        alt="icono">
                    <h3>Productos de altas prestaciones</h3>
                    <p>Ventanas, puertas y complementos en aluminio y PVC desarrollados bajo estándares exigentes de calidad, eficiencia y diseño. Una gama pensada para vender con margen desde el primer presupuesto.</p>
                </article>
                <article class="sumate-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon2.svg"
                        alt="icono">
                    <h3>Apoyo en marketing y marca</h3>
                    <p>Invertimos en visibilidad y generación de demanda. Activamos campañas, acciones digitales y herramientas comerciales para atraer clientes a tu tienda.</p>
                </article>
                <article class="sumate-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon3.svg"
                        alt="icono">
                    <h3>Modelo de tienda Winduu</h3>
                    <p>Un concepto de espacio diseñado para para facilitar la venta. El cliente entra, entiende la diferencia y toma decisiones con más seguridad.
                    </p>
                </article>
                <article class="sumate-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon4.svg"
                        alt="icono">
                    <h3>Formación y asesoramiento técnico</h3>
                    <p>Formamos a tu equipo de manera continua para que hable el mismo idioma que la marca y tenga claros los argumentos clave en cada proyecto. El objetivo es reducir dudas del cliente y evitar que el precio se diluya en cada presupuesto.</p>
                </article>
                <article class="sumate-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon5.svg"
                        alt="icono">
                    <h3>Material comercial y soporte</h3>
                    <p>Catálogos, muestras, herramientas de exposición y recursos de venta alineados con la marca. Todo lo necesario para trabajar con una imagen clara y un mensaje consistente.</p>
                </article>
                <article class="sumate-item">
                    <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon6.svg"
                        alt="icono">
                    <h3>Operas con tu identidad</h3>
                    <p>Mantienes el control de tu tienda y de tu gestión, mientras trabajas con el soporte por una marca con estructura real detrás. Tomas tus decisiones, pero ahora compites acompañado.</p>
                </article>
            </div>
        </section>

        <div class="prof-interaccion container">
            <h2>
                <span class="word word--sabes">Sabes </span><span class="word word--vender">vender</span><span class="word word--ventanas"> ventanas.</span>
            </h2>
            <h2>
                <span class="word word--cuestion">La cuestión </span><span class="word word--estructura">es con que estructura quieres hacerlo.</span>
            </h2>
            <h2>
                <span class="word word--con">Con </span><span class="word word--winduu">Winduu</span><span class="word word--oficio"> no cambias de oficio.</span>
            </h2>
            <h2>
                <span class="word word--cambias-nivel">Cambias de nivel.</span>
            </h2>
        </div>
                <section class="prof-competir">
            <div class="container">
                <div class="competir-txt">
                    <h2>Deja de operar en solitario</h2>
                    
                    <p>Integrarte en nuestra estructura no significa perder identidad.</p>
                    <p>Sino reforzar tu negocio con una marca detrás y una forma clara de trabajar.</p>
                </div>
                <div class="competir-content">
                    <div class="competir-title">
                        <h4>Operar solo</h4>
                        <h4>Operar con Winduu</h4>
                    </div>
                    <div class="compare">
                        <div class="compare__row">
                            <p class="compare__left">La captación depende exclusivamente de tu inversión y gestión</p>
                            <p class="compare__right">Recibes demanda cualificada en tu zona</p>
                        </div>
                        <div class="compare__row">
                            <p class="compare__left">Asumes íntegramente los costes de marketing y visibilidad</p>
                            <p class="compare__right">Participas en campañas y acciones de marketing coordinadas</p>
                        </div>
                        <div class="compare__row">
                            <p class="compare__left">Negocias condiciones sin fuerza de marca detrás</p>
                            <p class="compare__right">Accedes a producto con condiciones profesionales definidas</p>
                        </div>
                        <div class="compare__row">
                            <p class="compare__left">El crecimiento se apoya solo en tus recursos internos</p>
                            <p class="compare__right">Dispones de soporte técnico, comercial y formativo continuo</p>
                        </div>
                        <div class="compare__row">
                            <p class="compare__left">Diferenciarte exige más esfuerzo y margen</p>
                            <p class="compare__right">Refuerzas tu posicionamiento con el sello Winduu</p>
                        </div>
                        <div class="compare__row">
                            <p class="compare__left">La estabilidad depende de la demanda que generes por tu cuenta</p>
                            <p class="compare__right">Operas bajo una marca con visibilidad nacional</p>
                        </div>
                    </div>
                </div>
                <div class="competir-foot">
                    <p>Una marca que te da margen para liderar</p>
                    <button class="btn btn--lima">Únete a nuestra red
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/blackarrow.svg"
                            alt="icono">
                    </button>
                </div>
            </div>
        </section>

        <section class="prof-noticias">
            <div class="container">
            <div class="noticias-txt">
                <h2>Estos profesionales ya han dado el paso</h2>
                <p>Profesionales del sector que han decidido incorporar Winduu a su estructura de negocio.</p>
                <p>Tiendas, distribuidores e instaladores que hoy trabajan con una marca sólida y una forma distinta de vender.</p>
            </div>
            <div class="prof-noticias-content">
                <div class="prof-noticias-content">
    <?php
    $noticias = [
        [
            'categoria'  => 'Tienda Oficial',
            'titulo'     => 'Nueva tienda oficial Winduu',
            'extracto'   => 'En Calle Balmes...',
            'texto'      => 'El rendimiento de la carpintería depende tanto del fabricante como del instalador, por ello, Winduu opta desde sus orígenes por trabajar en colaboración exclusiva con instaladores profesionales.',
            'link'       => '#',
            'link_txt'   => 'Descubre el testimonio de Juan',
            'img'        => get_template_directory_uri() . '/assets/images/profesionales/noticia1.webp',
            'img_alt'    => 'Tienda oficial Winduu',
            'modal'      => [
                'label'          => 'TIENDA OFICIAL',
                'title'          => 'Nueva tienda oficial Winduu',
                'description'    => 'Caso real de apertura de punto de venta con estructura comercial, acompañamiento técnico y activación desde el inicio.',
                'image'          => get_template_directory_uri() . '/assets/images/profesionales/noticia1.webp',
                'highlight_text' => 'Una forma clara de vender mejor, con procesos y soporte continuo.',
                'features'       => [
                    'Implantación guiada del modelo Winduu.',
                    'Acompañamiento comercial y técnico en arranque.',
                    'Material de exposición y argumentario de venta.',
                ],
                'bottom_image'   => get_template_directory_uri() . '/assets/images/profesionales/image1.webp',
            ],
        ],
        [
            'categoria'  => 'Distribuidor Oficial',
            'titulo'     => 'He aumentado mis ventas en un 35%',
            'extracto'   => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores...',
            'texto'      => 'El rendimiento de la carpintería depende tanto del fabricante como del instalador, por ello, Winduu opta desde sus orígenes por trabajar en colaboración exclusiva con instaladores profesionales.',
            'link'       => '#',
            'link_txt'   => 'Descubre el testimonio de Pedro',
            'img'        => get_template_directory_uri() . '/assets/images/profesionales/noticia2.webp',
            'img_alt'    => 'Distribuidor oficial Winduu',
            'modal'      => [
                'label'          => 'DISTRIBUIDOR OFICIAL',
                'title'          => 'He aumentado mis ventas en un 35%',
                'description'    => 'Evolución del negocio tras incorporar Winduu al showroom y trabajar con una propuesta de valor más clara.',
                'image'          => get_template_directory_uri() . '/assets/images/profesionales/noticia2.webp',
                'highlight_text' => 'Más oportunidades cualificadas y mayor conversión en cada presupuesto.',
                'features'       => [
                    'Captación más estable en su zona de influencia.',
                    'Mejora del cierre en oportunidades de mayor valor.',
                    'Soporte continuo para el equipo comercial.',
                ],
                'bottom_image'   => get_template_directory_uri() . '/assets/images/profesionales/image2.webp',
            ],
        ],
        [
            'categoria'  => 'Distribuidor Autorizado',
            'titulo'     => 'Con Winduu, no nos falta el trabajo',
            'extracto'   => 'En Winduu fabricamos e instalamos ventanas de PVC en Barcelona y alrededores...',
            'texto'      => 'El rendimiento de la carpintería depende tanto del fabricante como del instalador, por ello, Winduu opta desde sus orígenes por trabajar en colaboración exclusiva con instaladores profesionales.',
            'link'       => '#',
            'link_txt'   => 'Descubre el testimonio de Luis',
            'img'        => get_template_directory_uri() . '/assets/images/profesionales/noticia3.webp',
            'img_alt'    => 'Distribuidor autorizado Winduu',
            'modal'      => [
                'label'          => 'DISTRIBUIDOR AUTORIZADO',
                'title'          => 'Con Winduu, no nos falta el trabajo',
                'description'    => 'Cómo una estructura de marca y producto bien definida ayudó a sostener la demanda y mejorar la operativa diaria.',
                'image'          => get_template_directory_uri() . '/assets/images/profesionales/noticia3.webp',
                'highlight_text' => 'Cuando el cliente entiende el valor, la conversación deja de ser solo precio.',
                'features'       => [
                    'Mayor claridad comercial frente al cliente final.',
                    'Catálogo alineado con un posicionamiento premium.',
                    'Procesos más ágiles en venta y seguimiento.',
                ],
                'bottom_image'   => get_template_directory_uri() . '/assets/images/profesionales/image3.webp',
            ],
        ],
    ];
    ?>

    <div class="noticias-grid">
        <?php foreach ($noticias as $i => $n) : ?>
        <article class="noticia-card" data-index="<?php echo $i; ?>">
            <div class="noticia-card__img-wrap">
                <img src="<?php echo esc_url($n['img']); ?>" alt="<?php echo esc_attr($n['img_alt']); ?>">
            </div>
            <div class="noticia-card__info">
                <span class="noticia-card__cat"><?php echo esc_html($n['categoria']); ?></span>
                <h3 class="noticia-card__title"><?php echo esc_html($n['titulo']); ?></h3>
                <p class="noticia-card__extracto"><?php echo esc_html($n['extracto']); ?></p>
                <a class="noticia-card__link" href="<?php echo esc_url($n['link']); ?>" data-news-modal-open="<?php echo esc_attr($i); ?>">
                    <?php echo esc_html(strtoupper($n['link_txt'])); ?>
                    <span class="noticia-card__arrow">→</span>
                </a>
            </div>
            <div class="noticia-card__panel">
                <button class="noticia-card__close" aria-label="Cerrar">✕</button>
                <span class="noticia-card__panel-cat"><?php echo esc_html($n['categoria']); ?></span>
                <h3 class="noticia-card__panel-title"><?php echo esc_html($n['titulo']); ?></h3>
                <p class="noticia-card__panel-texto"><?php echo esc_html($n['texto']); ?></p>
                <a class="noticia-card__panel-link" href="<?php echo esc_url($n['link']); ?>" data-news-modal-open="<?php echo esc_attr($i); ?>">
                    VER NOTICIA <span>→</span>
                </a>
            </div>
        </article>
        <?php endforeach; ?>
    </div>

    <div class="prof-noticias-modal" data-news-modal aria-hidden="true">
        <button class="prof-noticias-modal__overlay" type="button" aria-label="Cerrar" data-news-modal-close></button>
        <div class="prof-noticias-modal__dialog" role="dialog" aria-modal="true" aria-label="Detalle de noticia">
            <button class="prof-noticias-modal__close" type="button" aria-label="Cerrar" data-news-modal-close>✕</button>
            <div class="prof-noticias-modal__body">
                <?php foreach ($noticias as $i => $n) : ?>
                    <div class="prof-noticias-modal__panel" data-news-modal-panel="<?php echo esc_attr($i); ?>">
                        <?php get_template_part('template-parts/components/popup/modal-plus-content', null, $n['modal'] ?? []); ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</div>
            </div>
            </div>
        </section>

        <div class="montar-tienda">
            <div class="container">
                <div class="montar-tienda-cont">
                    <h2>Montar tu tienda Winduu es más sencillo de lo que parece</h2>

                    <div class="montar-tienda-grid">
                        <article class="montar-item">
                            <div class="icon-txt">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon3.svg"
                                    alt="icono">
                                <p>Paso 1</p>
                            </div>
                            <h4>Estudiamos tu situación, tu zona y tu capacidad real para ver si encaja</h4>
                        </article>

                        <article class="montar-item">
                            <div class="icon-txt">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon3.svg"
                                    alt="icono">
                                <p>Paso 2</p>
                            </div>
                            <h4>Definimos contigo inversión y previsión de ingresos con cifras claras</h4>
                        </article>

                        <article class="montar-item">
                            <div class="icon-txt">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon3.svg"
                                    alt="icono">
                                <p>Paso 3</p>
                            </div>
                            <h4>Desarrollamos la implementación: imagen de espacio, catálogo, argumentario comercial y activación de captación</h4>
                        </article>

                        <article class="montar-item">
                            <div class="icon-txt">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/images/profesionales/icon3.svg"
                                    alt="icono">
                                <p>Paso 4</p>
                            </div>
                            <h4>Te acompañamos en la apertura y consolidación, con soporte técnico y comercial continuo</h4>
                        </article>
                    </div>
                </div>
            </div>
        </div>
        <section class="hero-slider js-hero ">
            <div class="hero-track">
                <div class="hero-slide is-active">
                    <img src="<?php echo esc_url($img1); ?>" alt="">
                </div>

                <div class="hero-slide">
                    <img src="<?php echo esc_url($img2); ?>" alt="">
                </div>
            </div>

            <div class="hero-slider__progress" aria-hidden="true">
                <button class="hero-slider__segment" type="button" data-index="0">
                    <span class="hero-slider__segment-fill"></span>
                </button>
                <button class="hero-slider__segment" type="button" data-index="1">
                    <span class="hero-slider__segment-fill"></span>
                </button>
            </div>

            <button class="hero-nav hero-nav--left" type="button" aria-label="Imagen anterior">
                <img src="<?php echo esc_url($arrow_left); ?>" alt="icono flecha izquierda">
            </button>

            <button class="hero-nav hero-nav--right" type="button" aria-label="Imagen siguiente">
                <img src="<?php echo esc_url($arrow_right); ?>" alt="">
            </button>
        </section>
        <div class="container">
                <div class="prof-oportunidad">
                    
            <div class="oportunidad-txt">
                <h2>¿Encaja Winduu contigo?</h2>
                <p>Este modelo está pensado para profesionales del sector de las ventanas que quieren abrir su propia tienda o fortalecer su negocio con una marca que ya tiene una forma clara de trabajar.</p>
            </div>
            <div class="oportunidad-grid">
                <article class="oportunidad-item">
                    <p>Para</p>
                    <h3>profesionales</h3>
                    <p>Con experiencia en el sector que quieren mejorar margen y posicionamiento apoyándose en una marca sólida.</p>
                </article>
                <article class="oportunidad-item">
                    <p>Para</p>
                    <h3>instaladores</h3>
                    <p>Que quieren dar un paso más y abrir su propio punto de venta con un modelo ya trabajado.</p>
                </article>
                <article class="oportunidad-item">
                    <p>Para</p>
                    <h3>talleres</h3>
                    <p>Que fabrican o venden ventanas y buscan reforzar su cartera con un catálogo bien definido y apoyo detrás.</p>
                </article>
            </div>
            </div>
        </div>

        <section class="prof-video-slider">
            <div class="container">
            <h2>Mira cómo estas tiendas </h2>
            <h2> aumentaron sus ventas al unirse a Winduu</h2>
            
            <?php
    $videos = [
        [
            'num'       => '01',
            'categoria' => 'Tienda Winduu',
            'titulo'    => 'Frase llamativa que resuma el vídeo',
            'desc'      => 'Descripción del video',
            'src'       => 'https://www.w3schools.com/html/mov_bbb.mp4',
        ],
        [
            'num'       => '02',
            'categoria' => 'Distribuidor Oficial',
            'titulo'    => 'Frase llamativa que resuma el vídeo',
            'desc'      => 'Descripción del video',
            'src'       => 'https://www.w3schools.com/html/movie.mp4',
        ],
        [
            'num'       => '03',
            'categoria' => 'Distribuidor Autorizado',
            'titulo'    => 'Frase llamativa que resuma el vídeo',
            'desc'      => 'Descripción del video',
            'src'       => 'https://www.w3schools.com/html/mov_bbb.mp4',
        ],
    ];
    ?>

    <div class="prof-video-content">
        <div class="btns-video">
            <?php foreach ($videos as $i => $v) : ?>
            <button class="btn-video <?php echo $i === 0 ? 'is-active' : ''; ?>"
                    type="button"
                    data-index="<?php echo $i; ?>">
                <?php echo esc_html($v['num']); ?>
            </button>
            <?php endforeach; ?>
        </div>

        <div class="video-stage">
            <button class="video-nav video-nav--left" type="button" aria-label="Anterior">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M12 4L6 10L12 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>

            <div class="video-track-wrap">
                <div class="video-track">
                    <?php foreach ($videos as $i => $v) : ?>
                    <div class="video-item <?php echo $i === 0 ? 'is-active' : ''; ?>" data-index="<?php echo $i; ?>">
                        <video src="<?php echo esc_url($v['src']); ?>"
                               playsinline
                               <?php echo $i === 0 ? 'controls' : ''; ?>></video>
                        <div class="video-item__info">
                            <span class="video-item__cat"><?php echo esc_html(strtoupper($v['categoria'])); ?></span>
                            <h3 class="video-item__title"><?php echo esc_html($v['titulo']); ?></h3>
                            <p class="video-item__desc"><?php echo esc_html($v['desc']); ?></p>
                            <span class="video-item__dots">...</span>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <button class="video-nav video-nav--right" type="button" aria-label="Siguiente">
                <svg width="20" height="20" viewBox="0 0 20 20" fill="none">
                    <path d="M8 4L14 10L8 16" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </button>
        </div>
    </div>
    </div>
</section>

        <section class="stats-slider">
            <div class="container">
                <div class="stats-slider-txt">
                    <h2>Los resultados se miden</h2>
                    <p>Un modelo se demuestra con cifras. Estos datos muestran cómo cambia el negocio cuando trabajas bajo la red Winduu.</p>
                </div>
                <div class="stats-mock">
                    <div class="stats-pagination" aria-hidden="true">
                        <span class="is-active" data-tip="Tasa media de conversión sobre oportunidades generadas" data-solo="39" data-winduu="72"></span>
                        <span data-tip="Tasa media de cierre sobre presupuesto emitido" data-solo="31" data-winduu="58"></span>
                        <span data-tip="Porcentaje de oportunidades cualificadas sobre total de leads" data-solo="44" data-winduu="76"></span>
                        <span data-tip="Tasa de repetición o recomendación de clientes" data-solo="28" data-winduu="61"></span>
                    </div>

                    <div class="stats-cards">
                        <article class="stat-card stat-card--light">
                            <p class="stat-kicker">Operar solo</p>
                            <div class="stat-head">
                                <h3>Tasa media de conversión sobre oportunidades generadas</h3>
                                <div class="stat-value">39%</div>
                            </div>
                            <div class="stat-bar">
                                <div class="stat-bar__track"></div>
                                <div class="stat-bar__fill" style="width:39%"></div>
                                <div class="stat-bar__dot" style="left:39%"></div>
                            </div>
                            <div class="stat-scale">
                                <span>Bajo</span><span>Alto</span>
                            </div>
                        </article>

                        <article class="stat-card stat-card--dark">
                            <p class="stat-kicker">Operar con Winduu</p>
                            <div class="stat-head">
                                <h3>Tasa media de conversión sobre oportunidades generadas</h3>
                                <div class="stat-value stat-value--lima">72%</div>
                            </div>
                            <div class="stat-bar stat-bar--lima">
                                <div class="stat-bar__track"></div>
                                <div class="stat-bar__fill" style="width:72%"></div>
                                <div class="stat-bar__dot" style="left:72%"></div>
                            </div>
                            <div class="stat-scale">
                                <span>Bajo</span><span>Alto</span>
                            </div>
                        </article>
                    </div>
                </div>

                <div class="stats-arrows">
                    <button class="stats-arrow stats-arrow--left" type="button" aria-label="Anterior"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23" fill="none">
<path d="M3.40662 11.1436L18.8828 11.1436" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M8.67188 16.4053L3.40997 11.1434L8.67188 5.88146" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg></button>
                    <button class="stats-arrow stats-arrow--right" type="button" aria-label="Siguiente"><svg xmlns="http://www.w3.org/2000/svg" width="23" height="23" viewBox="0 0 23 23" fill="none">
<path d="M18.8824 11.1426L3.40625 11.1426" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
<path d="M13.6172 5.88086L18.8791 11.1428L13.6172 16.4047" stroke="white" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
</svg></button>
                </div>
            </div>
        </section>

        <section class="prof-que-saber">
            <?php
            get_template_part('template-parts/components/COM09-faq', null, [
                'title' => 'Respuestas claras para decidir con seguridad',
                'subtitle' => 'Estas son las preguntas habituales cuando un profesional valora integrarse en el modelo Winduu.',
                'open_first' => true,
                'items' => [
                    [
                        'q' => '¿Cuánto cuesta unirme?',
                        'a' => 'La inversión depende del formato elegido. Tras analizar tu situación y tu zona, te presentamos una propuesta con cifras detalladas y sin costes ocultos.'
                    ],
                    [
                        'q' => '¿Qué inversión necesito para una tienda oficial?',
                        'a' => 'La inversión varía según el local y el nivel de implantación requerido. Incluye adecuación del espacio, imagen y material expositivo. Trabajamos siempre con números realistas.'
                    ],
                    [
                        'q' => '¿Hay royalties o cuotas periódicas?',
                        'a' => 'Las condiciones se definen desde el inicio con total claridad según el formato elegido.'
                    ],
                    [
                        'q' => '¿Cómo me ayudan con marketing y captación de clientes?',
                        'a' => 'Activamos campañas digitales y acciones coordinadas de marca que generan demanda en tu zona. Además, te proporcionamos herramientas comerciales y soporte para mejorar la calidad de cada oportunidad.'
                    ],
                    [
                        'q' => '¿Qué tipo de soporte técnico recibiré?',
                        'a' => 'Dispondrás de acompañamiento en producto y configuración técnica, además de formación continua para tu equipo.'
                    ],
                    [
                        'q' => '¿Puedo convertir mi tienda actual o necesito abrir una nueva?',
                        'a' => 'En muchos casos es posible adaptar tu espacio actual al modelo Winduu. Evaluamos su viabilidad y potencial de mercado antes de avanzar.'
                    ],
                    [
                        'q' => '¿Cuánto tiempo se tarda en implantar el modelo?',
                        'a' => 'Depende del punto de partida. En una conversión los plazos son más ágiles. En una nueva apertura, el calendario incluye análisis, diseño y activación comercial.'
                    ],
                    [
                        'q' => '¿Tendré exclusividad de zona?',
                        'a' => 'La exclusividad se estudia según territorio y formato para asegurar equilibrio en cada área.'
                    ],
                    [
                        'q' => '¿Qué ocurre si el modelo no encaja con mi negocio?',
                        'a' => 'Antes de formalizar cualquier acuerdo analizamos tu caso. Si no vemos encaje real, no avanzamos.'
                    ],
                ],
            ]); ?>
        </section>
        <section class="form-profesionales">
            <?php get_template_part('template-parts/components/COM11-winduu-form', null, [
                'source_key' => 'home-hero',
                'display_origen' => 'Home',
                 'title' => 'Formulario de contacto'
            ]); ?>
            </section>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main>
</div><!-- .site-content -->
<script src="<?php echo get_template_directory_uri(); ?>/js/slide-hero.js"></script>
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/components/profesionales.js"></script> 
<script src="<?php echo get_template_directory_uri(); ?>/assets/js/components/video-slider.js"></script>
<?php get_footer(); ?>
