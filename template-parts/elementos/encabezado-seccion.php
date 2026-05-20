<?php
/**
 * Elemento: Encabezado Seccion
 *
 * Uso:
 * get_template_part('template-parts/elementos/encabezado-seccion', null, [
 *   'title' => 'Titulo de la seccion',
 *   'subtitle' => 'Texto de apoyo de la seccion.',
 *   'title_max_width' => '740px',
 *   'title_max_width_tablet' => '560px', // opcional
 *   'title_max_width_mobile' => '100%', // opcional
 *   'subtitle_max_width' => '620px',
 *   'subtitle_max_width_tablet' => '480px', // opcional
 *   'subtitle_max_width_mobile' => '100%', // opcional
 *   'class_name' => 'mi-clase-extra', // opcional
 * ]);
 */

$title = isset($args['title']) ? (string) $args['title'] : '';
$subtitle = isset($args['subtitle']) ? (string) $args['subtitle'] : '';
$title_max_width = isset($args['title_max_width']) ? trim((string) $args['title_max_width']) : '';
$title_max_width_tablet = isset($args['title_max_width_tablet']) ? trim((string) $args['title_max_width_tablet']) : '';
$title_max_width_mobile = isset($args['title_max_width_mobile']) ? trim((string) $args['title_max_width_mobile']) : '';
$subtitle_max_width = isset($args['subtitle_max_width']) ? trim((string) $args['subtitle_max_width']) : '';
$subtitle_max_width_tablet = isset($args['subtitle_max_width_tablet']) ? trim((string) $args['subtitle_max_width_tablet']) : '';
$subtitle_max_width_mobile = isset($args['subtitle_max_width_mobile']) ? trim((string) $args['subtitle_max_width_mobile']) : '';
$class_name = isset($args['class_name']) ? (string) $args['class_name'] : '';

if ($title === '' && $subtitle === '') {
    return;
}

$classes = ['encabezado-seccion'];
if ($class_name !== '') {
    $extra_classes = preg_split('/\s+/', $class_name);
    if (is_array($extra_classes)) {
        foreach ($extra_classes as $extra_class) {
            $extra_class = sanitize_html_class($extra_class);
            if ($extra_class !== '') {
                $classes[] = $extra_class;
            }
        }
    }
}

$style_vars = [];

$resolved_title_max_width = $title_max_width !== '' ? $title_max_width : '702px';
$resolved_title_max_width_tablet = $title_max_width_tablet !== '' ? $title_max_width_tablet : '537px';
$resolved_title_max_width_mobile = $title_max_width_mobile !== '' ? $title_max_width_mobile : '100%';

$resolved_subtitle_max_width = $subtitle_max_width !== '' ? $subtitle_max_width : '702px';
$resolved_subtitle_max_width_tablet = $subtitle_max_width_tablet !== '' ? $subtitle_max_width_tablet : '537px';
$resolved_subtitle_max_width_mobile = $subtitle_max_width_mobile !== '' ? $subtitle_max_width_mobile : '100%';

$style_vars[] = '--titulo-seccion-max-width: ' . $resolved_title_max_width;
$style_vars[] = '--titulo-seccion-max-width-tablet: ' . $resolved_title_max_width_tablet;
$style_vars[] = '--titulo-seccion-max-width-mobile: ' . $resolved_title_max_width_mobile;

$style_vars[] = '--encabezado-seccion-subtitle-max-width: ' . $resolved_subtitle_max_width;
$style_vars[] = '--encabezado-seccion-subtitle-max-width-tablet: ' . $resolved_subtitle_max_width_tablet;
$style_vars[] = '--encabezado-seccion-subtitle-max-width-mobile: ' . $resolved_subtitle_max_width_mobile;

$style_attr = '';
if (!empty($style_vars)) {
    $style_attr = ' style="' . esc_attr(implode('; ', $style_vars) . ';') . '"';
}
?>

<div class="<?php echo esc_attr(implode(' ', $classes)); ?>"<?php echo $style_attr; ?>>
    <?php if ($title !== '') : ?>
        <h2 class="titulo-seccion"><?php echo wp_kses_post($title); ?></h2>
    <?php endif; ?>

    <?php if ($subtitle !== '') : ?>
        <p class="subtitulo-seccion"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
</div>