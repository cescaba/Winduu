<?php
/**
 * Elemento: Principal Button
 *
 * Uso:
 * get_template_part('template-parts/elementos/principal-button', null, [
 *   'slide' => $slide, // opcional: aplica logica button_primary_*
 * ]);
 *
 * o
 *
 * get_template_part('template-parts/elementos/principal-button', null, [
 *   'primary_text'  => 'Descargar catalogo',
 *   'primary_href'  => '#',
 *   'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
 *   'background_color' => '#C1F945', // opcional: solo color base (no hover)
 *   'text_color' => '#1A1A1A', // opcional: solo color de texto (no hover)
 *   'show_arrow' => true, // opcional (default true)
 * ]);
 * 
 */

$primary_text = isset($args['primary_text'])
    ? (string) $args['primary_text']
    : (isset($slide['button_primary_text']) ? (string) $slide['button_primary_text'] : '');

$primary_href = isset($args['primary_href'])
    ? (string) $args['primary_href']
    : (!empty($slide['button_primary_link']) ? (string) $slide['button_primary_link'] : '#');
$primary_attrs = [];
$background_color = isset($args['background_color']) ? trim((string) $args['background_color']) : '';
$text_color = isset($args['text_color']) ? trim((string) $args['text_color']) : '#1a1a1a';
$border_color = isset($args['border_color']) ? trim((string) $args['border_color']) : '';
$hover_bg_color = isset($args['hover_bg_color']) ? trim((string) $args['hover_bg_color']) : '';
$hover_text_color = isset($args['hover_text_color']) ? trim((string) $args['hover_text_color']) : '';
$show_arrow = true;

if ($text_color === '') {
    $text_color = '#1a1a1a';
}

if (array_key_exists('show_arrow', $args)) {
    $parsed_show_arrow = filter_var($args['show_arrow'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    $show_arrow = $parsed_show_arrow === null ? (bool) $args['show_arrow'] : $parsed_show_arrow;
}

if ($primary_text === '') {
    return;
}
if (!empty($args['button_primary_modal_target'])) {
    $primary_attrs[] = 'data-com14-open data-com14-target="' . esc_attr($args['button_primary_modal_target']) . '"';
}
$style_vars = [];

if ($background_color !== '') {
    $style_vars[] = '--btn-custom-bg: ' . sanitize_text_field($background_color);
    $style_vars[] = '--btn-custom-border: ' . sanitize_text_field($border_color !== '' ? $border_color : $background_color);
    $style_vars[] = '--btn-custom-text: ' . sanitize_text_field($text_color);
    if ($hover_bg_color !== '') {
        $style_vars[] = '--btn-custom-hover-bg: ' . sanitize_text_field($hover_bg_color);
        $style_vars[] = '--btn-custom-hover-border: ' . sanitize_text_field($hover_bg_color);
    }
    if ($hover_text_color !== '') {
        $style_vars[] = '--btn-custom-hover-text: ' . sanitize_text_field($hover_text_color);
    }
} elseif ($text_color !== '') {
    $style_vars[] = 'color: ' . sanitize_text_field($text_color);
}

if (!empty($style_vars)) {
    $primary_attrs[] = 'style="' . esc_attr(implode('; ', $style_vars) . ';') . '"';
}
$primary_attrs_string = implode(' ', $primary_attrs);
$primary_classes = ['botones-estandar'];

if ($background_color === '') {
    $primary_classes[] = 'btn--lima';
} else {
    $primary_classes[] = 'btn--custom-color';
}

$primary_class_string = implode(' ', $primary_classes);
?>

<a href="<?php echo esc_url($primary_href); ?>" class="<?php echo esc_attr($primary_class_string); ?>" <?php echo $primary_attrs_string; ?>>
    <div class="contenedor-texto-button">
<?php echo esc_html($primary_text); ?></div>
    <?php if ($show_arrow) : ?>
    <div class="contenedor-texto-button">
        <svg width="17" height="12" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>
    <?php endif; ?>
</a>
