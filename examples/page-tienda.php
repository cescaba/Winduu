<?php
/**
 * Template Name: Single Tienda
 * @package winduu
 */

get_header(); ?>

<div class="site-content" data-header-theme="dark">
    <main id="primary">

        <div class="espacio-arriba-sin-slider-page"></div>

        <section class="hero-tienda contenedor-paddings">
            <div class="container">
                <div class="hero-tienda__content">
                    <span class="tag">DISTRIBUIDOR OFICIAL</span>
                    <h1 class="hero-tienda__content__title">Winduu Balmes<br>Barcelona</h1>
                    <p class="hero-tienda__content__text">
                        En nuestra tienda situada en Calle Balmes 366, te ayudamos a
                        encontrar las mejores ventanas y puertas de aluminio y PVC para tu hogar.
                    </p>
                    <p class="hero-tienda__content__text">
                        Con más de 45 años de experiencia, ofrecemos asesoramiento
                        personalizado, instalación profesional y productos de máxima
                        calidad. Visitanos y descubre soluciones duraderas, eficientes y con diseño.
                <div class="hero-balmes__content">
                    <span class="tag">Distribuidor oficial · Winduu Balmes · Barcelona</span>
                    <h1 class="hero-balmes__content__title">Winduu Balmes<br>Barcelona</h1>
                    <p class="hero-balmes__content__text">
                        En las tiendas Winduu descubres ventanas de aluminio y PVC que cambian lo que esperas de una ventana. Detrás hay más de 45 años desarrollando sistemas que marcan la diferencia en cada proyecto. Ven a experimentarlas.
                    </p>
                </div>

                <div class="hero-tienda__slider">
                <button class="hero-tienda__nav-btn hero-tienda__nav-btn--prev">&#8592;</button>
                    <div class="hero-tienda__image">
                        <img src="<?php echo get_template_directory_uri(); ?>/assets/images/showroom-tienda.png" alt="Showroom Winduu">
                    </div>
                <button class="hero-tienda__nav-btn hero-tienda__nav-btn--next">&#8594;</button>
                </div>
            </div>

        </section>

        <section class="tienda-info contenedor-paddings">
    <div class="container">
        
        <div class="tienda-info__grid">

            <div class="tienda-info__col-izq">
                <div class="tienda-info__direccion">
                    <h3>Dirección</h3>
                    <p>Calle, 00<br>28000<br>España<br>1km</p>
                </div>

                <div class="tienda-info__contacto">
                    <h3>Contacto</h3>
                    <p>937 990 402</p>
                    <p>presupuestos@aluminiosvelasco.com</p>
                </div>
            </div>

            <div class="tienda-info__col-der">
                <div class="tienda-info__horarios">
                    <h3>Horarios</h3>
                    <div class="tienda-info__fila">
                        <span>Lunes - Viernes</span>
                        <span>10:00 - 19:00</span>
                    </div>
                    <div class="tienda-info__fila">
                        <span>Sábados</span>
                        <span>Cerrado</span>
                    </div>
                </div>

                <div class="tienda-info__mapa">
                    <h3>Ubicación</h3>
                    <div id="tienda-balmes-map"
                        data-lat="41.3986"
                        data-lon="2.1519"
                        data-icon="<?php echo esc_attr( get_template_directory_uri() ); ?>/assets/icons/wn-oficial.svg">
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>


        <?php
        get_template_part('template-parts/components/COM11-winduu-form', null, [
            'title'          => 'Formulario<br>de contacto',
            'subtitle'       => 'Contacta con tu tienda Winduu y cuéntanos tu proyecto. Te ayudamos a aterrizarlo y a elegir la ventana que realmente necesita.',
            'source_key'     => 'tienda-balmes',
            'display_origen' => 'Página Tienda Balmes',
        ]); ?>

        <div class="espacio-arriba-page"></div>

    </main>
</div>

<?php
add_action('wp_footer', function () {
    $icon_url = get_template_directory_uri() . '/assets/icons/wn-oficial.svg';
    ?>
    <script>
    (function () {
        var mapEl = document.getElementById('tienda-balmes-map');
        if (!mapEl || typeof L === 'undefined') return;

        var lat = parseFloat(mapEl.dataset.lat);
        var lon = parseFloat(mapEl.dataset.lon);

        var map = L.map(mapEl, { scrollWheelZoom: false, zoomControl: true });

        L.tileLayer(
            'https://cartodb-basemaps-a.global.ssl.fastly.net/light_all/{z}/{x}/{y}{r}.png',
            { subdomains: 'abcd', maxZoom: 19 }
        ).addTo(map);

        map.setView([lat, lon], 16);

        L.marker([lat, lon], {
            icon: L.icon({
                iconUrl: '<?php echo esc_js( $icon_url ); ?>',
                iconSize: [36, 36],
                iconAnchor: [18, 36],
            })
        }).addTo(map);
    })();
    </script>
    <?php
}, 30);

get_footer();
?>
