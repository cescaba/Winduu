<?php
/**
 * COM09 - FAQ
 * Uso:
 * get_template_part('template-parts/components/COM09-faq', null, [
 *   'title' => 'Preguntas frecuentes',
 *   'subtitle' => 'Texto de apoyo opcional',
 *   'items' => [
 *     ['q' => 'Pregunta frecuente 1', 'a' => 'Respuesta...'],
 *     ['q' => 'Pregunta frecuente 2', 'a' => 'Respuesta...'],
 *   ],
 *   'open_first' => true,
 * ]);
 */

$title = $args['title'] ?? 'Preguntas frecuentes';
$subtitle = $args['subtitle'] ?? '';
$title_max_width = $args['title_max_width'] ?? '';
$title_max_width_tablet = $args['title_max_width_tablet'] ?? '';
$title_max_width_mobile = $args['title_max_width_mobile'] ?? '';
$subtitle_max_width = $args['subtitle_max_width'] ?? '';
$subtitle_max_width_tablet = $args['subtitle_max_width_tablet'] ?? '';
$subtitle_max_width_mobile = $args['subtitle_max_width_mobile'] ?? '';
$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];
$open_first = !empty($args['open_first']);

if (empty($items))
  return;
?>

<section class="com-faq" data-header-theme="dark">
  <div class="container">
    <?php
    get_template_part('template-parts/elementos/encabezado-seccion', null, [
      'title' => $title,
      'subtitle' => $subtitle,
      'title_max_width' => $title_max_width,
      'title_max_width_tablet' => $title_max_width_tablet,
      'title_max_width_mobile' => $title_max_width_mobile,
      'subtitle_max_width' => $subtitle_max_width,
      'subtitle_max_width_tablet' => $subtitle_max_width_tablet,
      'subtitle_max_width_mobile' => $subtitle_max_width_mobile,
      'class_name' => $subtitle !== '' ? 'com-faq__header' : 'com-faq__header com-faq__header--title-only',
    ]);
    ?>

    <div class="com-faq__list" data-faq>
      <?php foreach ($items as $i => $item):
        $q = $item['q'] ?? '';
        $a = $item['a'] ?? '';
        if ($q === '' || $a === '')
          continue;
        $is_open = $open_first && $i === 0;
        $item_id = 'faq-' . get_the_ID() . '-' . $i;
        ?>
        <div class="com-faq__item<?php echo $is_open ? ' is-open' : ''; ?>">
          <button class="com-faq__question" type="button" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"
            aria-controls="<?php echo esc_attr($item_id); ?>">
            <span class="com-faq__question-text"><?php echo esc_html($q); ?></span>
            <span class="com-faq__icon" aria-hidden="true">
              <svg class="icon-chevron" width="17" height="9" viewBox="0 0 17 9" fill="none"
                xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                <path d="M16.0781 0.75L8.41312 7.7904L0.748125 0.749999" stroke="currentColor" stroke-width="1.5"
                  stroke-linecap="round" stroke-linejoin="round" />
              </svg>

            </span>
          </button>
          <div id="<?php echo esc_attr($item_id); ?>" class="com-faq__answer">
            <p><?php echo esc_html($a); ?></p>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
