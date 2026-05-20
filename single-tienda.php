<?php
/**
 * Single: Tienda
 * @package winduu
 */

get_header();

$post_id = get_the_ID();
$nombre = get_the_title();
$descripcion = get_the_content();
$tag = get_post_meta($post_id, 'tienda_tag', true) ?: 'DISTRIBUIDOR OFICIAL';
$address = get_post_meta($post_id, 'tienda_address', true);
$postal_code = get_post_meta($post_id, 'tienda_postal_code', true);
$city = get_post_meta($post_id, 'tienda_city', true);
$telefono = get_post_meta($post_id, 'tienda_telefono', true);
$email = get_post_meta($post_id, 'tienda_email', true);
$horario_semana = get_post_meta($post_id, 'tienda_horario_semana', true);
$horario_sabado = get_post_meta($post_id, 'tienda_horario_sabado', true);
$lat = get_post_meta($post_id, 'tienda_lat', true);
$lon = get_post_meta($post_id, 'tienda_lon', true);
$imagenes_ids_raw = get_post_meta($post_id, 'tienda_imagenes_ids', true);
$imagenes_ids = array_filter(array_map('trim', explode(',', $imagenes_ids_raw)));
$imagenes = array_filter(array_map(function ($id) {
    return wp_get_attachment_image_url((int) $id, 'large') ?: '';
}, $imagenes_ids));
?>

<div class="site-content" data-header-theme="dark">
    <main id="primary">

        <div class="espacio-arriba-sin-slider-page"></div>

        <section class="hero-tienda contenedor-paddings">
            <div class="container">
                <div class="hero-tienda__content">
                    <?php if ($tag): ?>
                        <span class="tag"><?php echo esc_html($tag); ?></span>
                    <?php endif; ?>
                    <h1 class="hero-tienda__content__title"><?php echo esc_html($nombre); ?></h1>
                    <?php if ($descripcion): ?>
                        <div class="hero-tienda__content__text">
                            <?php echo wp_kses_post($descripcion); ?>
                        </div>
                    <?php endif; ?>
                </div>

                <?php if (!empty($imagenes)): ?>
                    <div class="hero-tienda__slider" data-tienda-slider>
                        <div class="hero-tienda__swiper swiper">
                            <div class="swiper-wrapper">
                                <?php foreach ($imagenes as $imagen): ?>
                                    <div class="swiper-slide hero-tienda__image">
                                        <img src="<?php echo esc_url($imagen); ?>" alt="<?php echo esc_attr($nombre); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <div class="hero-tienda__progress">
                            <?php foreach ($imagenes as $i => $imagen): ?>
                                <button class="hero-tienda__segment" type="button" data-index="<?php echo esc_attr($i); ?>">
                                    <span class="hero-tienda__segment-fill"></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                        <button class="hero-tienda__nav-btn hero-tienda__nav-btn--prev" type="button" aria-label="Anterior">
                            <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M0.747397 6.41797L17.4141 6.41797" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M6.41406 12.084L0.747397 6.41732L6.41406 0.750652" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                        <button class="hero-tienda__nav-btn hero-tienda__nav-btn--next" type="button"
                            aria-label="Siguiente">
                            <svg width="17" height="13" viewBox="0 0 17 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M16.2262 6.01172L0.75 6.01172" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10.9639 0.75L16.2258 6.01191L10.9639 11.2738" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </section>

        <section class="tienda-info contenedor-paddings">
            <div class="container">
                <div class="tienda-info__grid">

                    <div class="tienda-info__col-izq">
                        <?php if ($address): ?>
                            <div class="tienda-info__direccion">
                                <h3>Dirección</h3>
                                <p>
                                    <?php echo esc_html($address); ?><br>
                                    <?php echo esc_html($postal_code); ?><br>
                                    <?php echo esc_html($city); ?>
                                </p>
                                <?php if ($lat && $lon): ?>
                                    <div class="tienda-info__distancia" data-lat="<?php echo esc_attr($lat); ?>"
                                        data-lon="<?php echo esc_attr($lon); ?>" style="display:none;">
                                        <span class="tienda-info__distancia-valor"></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($telefono || $email): ?>
                            <div class="tienda-info__contacto">
                                <h3>Contacto</h3>
                                <?php if ($telefono): ?>
                                    <p><?php echo esc_html($telefono); ?></p>
                                <?php endif; ?>
                                <?php if ($email): ?>
                                    <p><?php echo esc_html($email); ?></p>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>
                    </div>

                    <div class="tienda-info__col-der">
                        <?php if ($horario_semana || $horario_sabado): ?>
                            <div class="tienda-info__horarios">
                                <h3>Horarios</h3>
                                <?php if ($horario_semana): ?>
                                    <div class="tienda-info__fila">
                                        <span>Lunes - Viernes</span>
                                        <span><?php echo esc_html($horario_semana); ?></span>
                                    </div>
                                <?php endif; ?>
                                <?php if ($horario_sabado): ?>
                                    <div class="tienda-info__fila">
                                        <span>Sábados</span>
                                        <span><?php echo esc_html($horario_sabado); ?></span>
                                    </div>
                                <?php endif; ?>
                            </div>
                        <?php endif; ?>

                        <?php if ($lat && $lon): ?>
                            <div class="tienda-info__mapa">
                                <h3>Ubicación</h3>
                                <div id="tienda-map" data-lat="<?php echo esc_attr($lat); ?>"
                                    data-lon="<?php echo esc_attr($lon); ?>"
                                    data-icon="<?php echo esc_attr(get_template_directory_uri()); ?>/assets/icons/wn-oficial.svg">
                                </div>
                            </div>
                        <?php endif; ?>
                    </div>

                </div>
            </div>
        </section>

        <?php
        get_template_part('template-parts/components/COM11-winduu-form', null, [
            'title' => 'Formulario<br>de contacto',
            'subtitle' => 'Contacta con tu tienda Winduu y cuéntanos tu proyecto. Te ayudamos a aterrizarlo y a elegir la ventana que realmente necesita.',
            'source_key' => 'tienda-' . $post_id,
            'display_origen' => 'Página Tienda ' . $nombre,
            'show_provincia' => false,
            'show_winduu_file' => false,
            'show_producto' => false,
        ]); ?>

        <div class="espacio-arriba-page"></div>

    </main>
</div>

<?php if ($lat && $lon):
    add_action('wp_footer', function () use ($lat, $lon) {
        $icon_url = get_template_directory_uri() . '/assets/icons/wn-oficial.svg';
        ?>
        <script>
            (function () {
                // Mapa
                var mapEl = document.getElementById('tienda-map');
                if (mapEl && typeof L !== 'undefined') {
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
                            iconUrl: '<?php echo esc_js($icon_url); ?>',
                            iconSize: [36, 36],
                            iconAnchor: [18, 36],
                        })
                    }).addTo(map);
                }

                // Distancia
                var distEl = document.querySelector('.tienda-info__distancia');
                if (distEl && navigator.geolocation) {
                    navigator.geolocation.getCurrentPosition(function (pos) {
                        var storeLat = parseFloat(distEl.dataset.lat);
                        var storeLon = parseFloat(distEl.dataset.lon);
                        var userLat = pos.coords.latitude;
                        var userLon = pos.coords.longitude;
                        var R = 6371;
                        var dLat = (storeLat - userLat) * Math.PI / 180;
                        var dLon = (storeLon - userLon) * Math.PI / 180;
                        var a = Math.sin(dLat / 2) * Math.sin(dLat / 2)
                            + Math.cos(userLat * Math.PI / 180) * Math.cos(storeLat * Math.PI / 180)
                            * Math.sin(dLon / 2) * Math.sin(dLon / 2);
                        var km = R * 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));
                        var label = Math.round(km * 10) / 10 + ' km';
                        distEl.querySelector('.tienda-info__distancia-valor').textContent = label;
                        distEl.style.display = '';
                    });
                }
            })();
        </script>
        <?php
    }, 30);
endif;

get_footer();
?>