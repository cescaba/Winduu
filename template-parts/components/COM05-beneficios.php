<?php
/**
 * COM05 - Beneficios
 * Uso:
 * get_template_part('template-parts/components/COM05-beneficios', null, [
 *   'title' => '¿Por qué optar por<br>ventanas practicables?',
 *   'intro' => 'Optar por ventanas practicables es apostar por comodidad, aislamiento y una apertura total que facilita ventilación y limpieza.',
 *   'title_max_width' => '740px',
 *   'title_max_width_tablet' => '560px', // opcional
 *   'title_max_width_mobile' => '100%', // opcional
 *   'subtitle_max_width' => '620px',
 *   'subtitle_max_width_tablet' => '480px', // opcional
 *   'subtitle_max_width_mobile' => '100%', // opcional
 *   'class_name' => 'mi-clase-extra', // opcional
 *   'icon_bg' => '#EFEDEA',
 *   'icon_color' => '#1D1C1B', // opcional, default negro
 *   'icon_box' => true, // opcional, false para quitar caja circular del icono
 *   'card_bg' => '#FFFFFF', // opcional, fondo de tarjeta
 *   'card_text_color' => '#1D1C1B', // opcional, color de texto de tarjeta (título + texto)
 *   'items' => [
 *     [
 *       'title' => 'Herméticas',
 *       'text'  => 'Excelente aislamiento térmico y acústico',
 *       'icon_svg' => '<svg ...>...</svg>',
 *     ],
 *     [
 *       'title' => 'Versátiles',
 *       'text'  => 'Todas las opciones de apertura',
 *       'icon_url' => get_template_directory_uri() . '/assets/icons/icon-versatiles.svg',
 *     ],
 *   ],
 * ]);
 */

$title = $args['title'] ?? '';
$intro = $args['intro'] ?? '';
$title_max_width = isset($args['title_max_width']) ? trim((string) $args['title_max_width']) : '';
$title_max_width_tablet = isset($args['title_max_width_tablet']) ? trim((string) $args['title_max_width_tablet']) : '';
$title_max_width_mobile = isset($args['title_max_width_mobile']) ? trim((string) $args['title_max_width_mobile']) : '';
$subtitle_max_width = isset($args['subtitle_max_width']) ? trim((string) $args['subtitle_max_width']) : '';
$subtitle_max_width_tablet = isset($args['subtitle_max_width_tablet']) ? trim((string) $args['subtitle_max_width_tablet']) : '';
$subtitle_max_width_mobile = isset($args['subtitle_max_width_mobile']) ? trim((string) $args['subtitle_max_width_mobile']) : '';
$header_class_name = isset($args['class_name']) ? trim((string) $args['class_name']) : '';
$icon_bg = $args['icon_bg'] ?? '';
$icon_color = $args['icon_color'] ?? ($args['icon-color'] ?? '');
$icon_box_raw = $args['icon_box'] ?? ($args['icon-box'] ?? true);
$use_icon_box = filter_var($icon_box_raw, FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
$use_icon_box = $use_icon_box === null ? true : $use_icon_box;
$card_bg = $args['card_bg'] ?? ($args['card-bg'] ?? '');
$card_text_color = $args['card_text_color'] ?? ($args['card-text-color'] ?? '');
$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];

if (empty($items)) return;

$section_style_vars = [];
if ($icon_bg !== '') {
  $section_style_vars[] = '--com-beneficios-icon-bg: ' . $icon_bg;
}
if ($icon_color !== '') {
  $section_style_vars[] = '--com-beneficios-icon-color: ' . $icon_color;
}
if ($card_bg !== '') {
  $section_style_vars[] = '--com-beneficios-card-bg: ' . $card_bg;
  $section_style_vars[] = '--com-beneficios-card-border: ' . $card_bg;
}
if ($card_text_color !== '') {
  $section_style_vars[] = '--com-beneficios-card-title-color: ' . $card_text_color;
  $section_style_vars[] = '--com-beneficios-card-text-color: ' . $card_text_color;
}

$section_style_attr = '';
if (!$use_icon_box) {
  $section_style_vars[] = '--com-beneficios-icon-bg: transparent';
}

if (!empty($section_style_vars)) {
  $section_style_attr = ' style="' . esc_attr(implode('; ', $section_style_vars)) . ';"';
}

$header_args = [
  'title' => $title,
  'subtitle' => $intro,
];

if ($title_max_width !== '') {
  $header_args['title_max_width'] = $title_max_width;
}
if ($title_max_width_tablet !== '') {
  $header_args['title_max_width_tablet'] = $title_max_width_tablet;
}
if ($title_max_width_mobile !== '') {
  $header_args['title_max_width_mobile'] = $title_max_width_mobile;
}
if ($subtitle_max_width !== '') {
  $header_args['subtitle_max_width'] = $subtitle_max_width;
}
if ($subtitle_max_width_tablet !== '') {
  $header_args['subtitle_max_width_tablet'] = $subtitle_max_width_tablet;
}
if ($subtitle_max_width_mobile !== '') {
  $header_args['subtitle_max_width_mobile'] = $subtitle_max_width_mobile;
}
if ($header_class_name !== '') {
  $header_args['class_name'] = $header_class_name;
}
?>

<section data-header-theme="dark" class="com-beneficios"<?php echo $section_style_attr; ?>>
  <div class="container">
    <?php if ($title || $intro) : ?>
      <?php get_template_part('template-parts/elementos/encabezado-seccion', null, $header_args); ?>
    <?php endif; ?>

    <div class="com-beneficios__grid">
      <?php foreach ($items as $item) :
        $item_title = $item['title'] ?? '';
        $item_text = $item['text'] ?? '';
        $icon_svg = $item['icon_svg'] ?? '';
        $icon_url = $item['icon_url'] ?? '';
        $icon_class = 'com-beneficios__icon' . (!$use_icon_box ? ' com-beneficios__icon--plain' : '');
        if ($item_title === '' || $item_text === '') continue;
        $allowed_svg = [
          'svg' => [
            'xmlns' => true,
            'width' => true,
            'height' => true,
            'viewbox' => true,
            'viewBox' => true,
            'fill' => true,
            'stroke' => true,
            'class' => true,
            'aria-hidden' => true,
            'role' => true,
          ],
          'defs' => [],
          'clipPath' => [
            'id' => true,
            'clipPathUnits' => true,
          ],
          'path' => [
            'd' => true,
            'fill' => true,
            'stroke' => true,
            'stroke-width' => true,
            'stroke-linecap' => true,
            'stroke-linejoin' => true,
            'fill-rule' => true,
            'clip-rule' => true,
          ],
          'circle' => [
            'cx' => true,
            'cy' => true,
            'r' => true,
            'fill' => true,
            'stroke' => true,
            'stroke-width' => true,
          ],
          'rect' => [
            'x' => true,
            'y' => true,
            'width' => true,
            'height' => true,
            'rx' => true,
            'ry' => true,
            'fill' => true,
            'stroke' => true,
            'stroke-width' => true,
            'id' => true,
          ],
          'line' => [
            'x1' => true,
            'y1' => true,
            'x2' => true,
            'y2' => true,
            'stroke' => true,
            'stroke-width' => true,
            'stroke-linecap' => true,
          ],
          'g' => [
            'fill' => true,
            'stroke' => true,
            'stroke-width' => true,
            'clip-path' => true,
          ],
        ];
      ?>
        <article class="com-beneficios__card">
          <div class="<?php echo esc_attr($icon_class); ?>">
            <?php if (!empty($icon_svg)) : ?>
              <?php echo wp_kses($icon_svg, $allowed_svg); ?>
            <?php elseif (!empty($icon_url)) : ?>
              <img src="<?php echo esc_url($icon_url); ?>" alt="" loading="lazy">
            <?php elseif ($use_icon_box) : ?>
              <span class="com-beneficios__icon-placeholder" aria-hidden="true"></span>
            <?php endif; ?>
          </div>
          <h3 class="com-beneficios__card-title"><?php echo esc_html($item_title); ?></h3>
          <p class="com-beneficios__card-text"><?php echo esc_html($item_text); ?></p>
        </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
