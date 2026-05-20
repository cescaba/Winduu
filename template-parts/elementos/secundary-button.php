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

if ($primary_text === '') {
    return;
}
if (!empty($args['button_primary_modal_target'])) {

    $primary_attrs .= 'data-com14-open data-com14-target="' . esc_attr($args['button_primary_modal_target']) . '"';

}
?>

<a href="<?php echo esc_url($primary_href); ?>" class="botones-estandar btn--blur" <?php echo $primary_attrs; ?>>
    <div class="contenedor-texto-button">
<?php echo esc_html($primary_text); ?></div>
</a>
