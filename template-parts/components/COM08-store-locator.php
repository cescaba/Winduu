<?php
/**
 * COM08 - Store Locator
 *
 * Uso:
 * get_template_part('template-parts/components/COM08-store-locator', null, [
 *   'title' => 'Encontrar una tienda',
 *   'subtitle' => 'Ciudad, calle, código postal',
 *   'stores' => [
 *     [
 *       'name' => 'Velazquez 37',
 *       'postal_code' => '28001',
 *       'city' => 'Madrid',
 *       'distribuidora' => 'oficiales', // opcional: oficiales|autorizados
 *       'address' => 'Velazquez 37, 28001 Madrid, España',
 *       'lat' => 40.4259445,
 *       'lon' => -3.6844717,
 *       'link' => 'https://winduu.es/tienda-madrid-velazquez-37/',
 *       'distance' => 5, // opcional
 *     ],
 *   ],
 * ]);
 */

$title = $args['title'] ?? 'Encontrar una tienda';
$subtitle = $args['subtitle'] ?? 'Ciudad, calle, código postal';
$legend_title = $args['legend_title'] ?? '';
$legend_text = $args['legend_text'] ?? '';
if (isset($args['stores']) && is_array($args['stores'])) {
    $stores = $args['stores'];
} else {
    $tienda_posts = get_posts([
        'post_type'      => 'tienda',
        'posts_per_page' => -1,
        'post_status'    => 'publish',
        'orderby'        => 'title',
        'order'          => 'ASC',
    ]);
    $stores = [];
    foreach ($tienda_posts as $tienda) {
        $tag = get_post_meta($tienda->ID, 'tienda_tag', true);
        $distribuidora = (stripos($tag, 'autorizado') !== false) ? 'autorizados' : 'oficiales';
        $stores[] = [
            'name'         => $tienda->post_title,
            'address'      => get_post_meta($tienda->ID, 'tienda_address', true),
            'postal_code'  => get_post_meta($tienda->ID, 'tienda_postal_code', true),
            'city'         => get_post_meta($tienda->ID, 'tienda_city', true),
            'lat'          => (float) get_post_meta($tienda->ID, 'tienda_lat', true),
            'lon'          => (float) get_post_meta($tienda->ID, 'tienda_lon', true),
            'distribuidora'=> $distribuidora,
            'link'         => get_permalink($tienda->ID),
        ];
    }
}

$normalize_width = static function ($value, $fallback) {
  $value = is_string($value) ? trim($value) : $value;

  if ($value === null || $value === '') {
    return $fallback;
  }

  if (is_numeric($value) || (is_string($value) && preg_match('/^\d+$/', $value))) {
    return $value . 'px';
  }

  return $value;
};

$title_max_width_default = $normalize_width($args['title_max_width'] ?? '', '265px');
$title_max_width_tablet = $normalize_width($args['title_max_width_tablet'] ?? '', '194px');
$title_max_width_mobile = $normalize_width($args['title_max_width_mobile'] ?? '', '100%');

if (empty($stores))
  return;

$map_id = 'com08-map-' . uniqid();
$compare_modal_id = 'com08-compare-modal-' . uniqid();
$stores_json = wp_json_encode($stores, JSON_UNESCAPED_UNICODE);
$official_icon = get_template_directory_uri() . '/assets/icons/dis-oficial.svg';
$authorized_icon = get_template_directory_uri() . '/assets/icons/wn-distribuidora.svg';
$section_style = sprintf(
  ' style="--com08-title-max-width: %s; --com08-title-max-width-tablet: %s; --com08-title-max-width-mobile: %s;"',
  esc_attr($title_max_width_default),
  esc_attr($title_max_width_tablet),
  esc_attr($title_max_width_mobile)
);
?>

<section class="com08-store-locator"<?php echo $section_style; ?> data-header-theme="dark" data-stores="<?php echo esc_attr($stores_json); ?>"
  data-map-id="<?php echo esc_attr($map_id); ?>"
  data-icon-oficial="<?php echo esc_url($official_icon); ?>"
  data-icon-autorizado="<?php echo esc_url($authorized_icon); ?>">
  <div class="container">
    <div class="com08-store-locator__grid">
      <div class="com08-store-locator__left">
        <div class="com08-store-locator__results-header" aria-live="polite">
          <button class="com08-store-locator__back" type="button"><svg class="icon-arrow" width="19" height="13"
              viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
              <path d="M0.747397 6.41797L17.4141 6.41797" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
              <path d="M6.41406 12.084L0.747397 6.41732L6.41406 0.750652" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
            </svg>
            Encontrar otra tienda</button>
          <button class="com08-store-locator__use-location" type="button">UTILIZAR MI UBICACIÓN</button>
          <h3 class="com08-store-locator__results-title"></h3>
          <p class="com08-store-locator__results-count"></p>
          <div class="com08-store-locator__results-distributors">
            <p class="com08-store-locator__results-distributors-title">DISTRIBUIDORES</p>
            <div class="com08-store-locator__results-distributors-tags" aria-hidden="true">
              <span class="com08-store-locator__results-tag com08-store-locator__results-tag--official">OFICIALES</span>
              <span class="com08-store-locator__results-tag com08-store-locator__results-tag--authorized">AUTORIZADOS</span>
            </div>
            <button class="com08-store-locator__results-compare" type="button" data-compare-modal-target="<?php echo esc_attr($compare_modal_id); ?>">
              <span>VER COMPARATIVA</span>
              <svg width="16.67" height="11.33" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M1.58594 6.41797H18.2526" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M12.5859 0.750652L18.2526 6.41732L12.5859 12.084" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
              </svg>
            </button>
          </div>
        </div>

        <div class="com08-store-locator__search">
          <h3 class="com08-store-locator__title"><?php echo esc_html($title); ?></h3>
          <p class="com08-store-locator__subtitle"><?php echo esc_html($subtitle); ?></p>
          <div class="com08-store-locator__input-wrap">
            <input class="com08-store-locator__input" type="text" placeholder="Ciudad..." />
            <button class="com08-store-locator__clear" type="button" aria-label="Limpiar">
              <span aria-hidden="true">×</span>
            </button>
          </div>
          <button class="com08-store-locator__use-location" type="button">UTILIZAR MI UBICACIÓN</button>
        </div>

        <div class="com08-store-locator__results"></div>
        <?php if ($legend_title || $legend_text): ?>
          <div class="com08-store-locator__legend ocultar-mobile">
            <?php if ($legend_title): ?>
              <h4 class="com08-store-locator__legend-title"><?php echo esc_html($legend_title); ?></h4>
            <?php endif; ?>
            <?php if ($legend_text): ?>
              <p class="com08-store-locator__legend-text"><?php echo esc_html($legend_text); ?></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>
      </div>

      <div class="com08-store-locator__right">
        <div id="<?php echo esc_attr($map_id); ?>" class="com08-store-locator__map"></div>
      </div>
    </div>
              <?php if ($legend_title || $legend_text): ?>
          <div class="com08-store-locator__legend ocultar-desktop">
            <?php if ($legend_title): ?>
              <h4 class="com08-store-locator__legend-title"><?php echo esc_html($legend_title); ?></h4>
            <?php endif; ?>
            <?php if ($legend_text): ?>
              <p class="com08-store-locator__legend-text"><?php echo esc_html($legend_text); ?></p>
            <?php endif; ?>
          </div>
        <?php endif; ?>
  </div>

</section>

<div id="<?php echo esc_attr($compare_modal_id); ?>" class="com08-store-locator__compare-modal" aria-hidden="true">
  <div class="com08-store-locator__compare-modal-overlay" data-compare-modal-close></div>
  <div class="com08-store-locator__compare-modal-dialog" role="dialog" aria-modal="true" aria-labelledby="<?php echo esc_attr($compare_modal_id); ?>-title">
    <button class="com08-store-locator__compare-modal-close modal-plus-control__close" type="button" aria-label="Cerrar modal" data-compare-modal-close>
      <svg width="15" height="15" viewBox="0 0 15 15" xmlns="http://www.w3.org/2000/svg" class="icon-close" aria-hidden="true" focusable="false">
        <path d="M14.0833 0.75L0.75 14.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M0.75 0.75L14.0833 14.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>

    <div class="com08-store-locator__compare-modal-content">
      <div class="com08-store-locator__compare-modal-intro">
        <h3 id="<?php echo esc_attr($compare_modal_id); ?>-title" class="com08-store-locator__compare-modal-title">Conoce nuestros modelos de distribución Winduu</h3>
        <p class="com08-store-locator__compare-modal-text">Para garantizaros una cobertura eficaz y una experiencia óptima, nuestra marca cuenta con dos modelos de distribución diferenciados.</p>
      </div>

      <div class="com08-store-locator__compare-modal-tabs" aria-label="Seleccionar modelo de distribucion">
        <button class="com08-store-locator__compare-modal-tab com08-store-locator__compare-modal-tab--official is-active" type="button" data-compare-card-tab="official" aria-pressed="true">Distribuidor oficial</button>
        <button class="com08-store-locator__compare-modal-tab com08-store-locator__compare-modal-tab--authorized" type="button" data-compare-card-tab="authorized" aria-pressed="false">Distribuidor autorizado</button>
      </div>

      <div class="com08-store-locator__compare-modal-grid">
        <article class="com08-store-locator__compare-card com08-store-locator__compare-card--official is-active" data-compare-card="official">
          <div class="com08-store-locator__compare-card-top">
            <h4 class="com08-store-locator__compare-card-title">Distribuidor oficial</h4>
            <img class="com08-store-locator__compare-card-icon" src="<?php echo esc_url($official_icon); ?>" alt="" aria-hidden="true">
          </div>

          <div class="com08-store-locator__compare-card-item">
            <h5 class="com08-store-locator__compare-card-label">ESPACIO COMERCIAL</h5>
            <p class="com08-store-locator__compare-card-description">Tienda exclusiva de la marca, con imagen corporativa integral y espacios de experiencias exclusivos</p>
          </div>

          <div class="com08-store-locator__compare-card-item">
            <h5 class="com08-store-locator__compare-card-label">ASESORAMIENTO Y FORMACIÓN PROFESIONAL</h5>
            <p class="com08-store-locator__compare-card-description">Especialización total en la marca, formación directa y alto nivel técnico en producto y soluciones</p>
          </div>

          <div class="com08-store-locator__compare-card-item">
            <h5 class="com08-store-locator__compare-card-label">GAMA Y RECURSOS DISPONIBLES</h5>
            <p class="com08-store-locator__compare-card-description">Exposición completa de productos, acabados y material publicitario exclusivo</p>
          </div>
        </article>

        <article class="com08-store-locator__compare-card com08-store-locator__compare-card--authorized" data-compare-card="authorized">
          <div class="com08-store-locator__compare-card-top">
            <h4 class="com08-store-locator__compare-card-title">Distribuidor autorizado</h4>
            <img class="com08-store-locator__compare-card-icon" src="<?php echo esc_url($authorized_icon); ?>" alt="" aria-hidden="true">
          </div>

          <div class="com08-store-locator__compare-card-item">
            <h5 class="com08-store-locator__compare-card-label">ESPACIO COMERCIAL</h5>
            <p class="com08-store-locator__compare-card-description">Tienda multimarca con un corner o espacio dedicado a Winduu</p>
          </div>

          <div class="com08-store-locator__compare-card-item">
            <h5 class="com08-store-locator__compare-card-label">ASESORAMIENTO Y FORMACIÓN PROFESIONAL</h5>
            <p class="com08-store-locator__compare-card-description">Asesoramiento profesional cualificado, con formación específica en la marca</p>
          </div>

          <div class="com08-store-locator__compare-card-item">
            <h5 class="com08-store-locator__compare-card-label">GAMA Y RECURSOS DISPONIBLES</h5>
            <p class="com08-store-locator__compare-card-description">Selección representativa de sistemas, acabados limitados y material corporativo básico</p>
          </div>
        </article>
      </div>
    </div>
  </div>
</div>
