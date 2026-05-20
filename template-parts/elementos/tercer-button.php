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
$primary_attrs = "";
$show_arrow = true;

if (array_key_exists('show_arrow', $args)) {
    $parsed_show_arrow = filter_var($args['show_arrow'], FILTER_VALIDATE_BOOLEAN, FILTER_NULL_ON_FAILURE);
    $show_arrow = $parsed_show_arrow === null ? (bool) $args['show_arrow'] : $parsed_show_arrow;
}

if ($primary_text === '') {
    return;
}
if (!empty($args['button_primary_modal_target'])) {

    $primary_attrs .= 'data-com14-open data-com14-target="' . esc_attr($args['button_primary_modal_target']) . '"';

}
?>

<a href="<?php echo esc_url($primary_href); ?>" class="botones-estandar btn--blackwhite" <?php echo $primary_attrs; ?>>
    <div class="contenedor-texto-button">
<?php echo esc_html($primary_text); ?></div>
    <?php if ($show_arrow) : ?>
    <div class="contenedor-icono-buton">
        <svg width="17" height="12" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"
                stroke-linejoin="round" />
            <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5"
                stroke-linecap="round" stroke-linejoin="round" />
        </svg>
    </div>
    <?php endif; ?>
</a>
