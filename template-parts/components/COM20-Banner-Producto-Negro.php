<?php
/**
 * COM20-Banner-Producto-Negro
 *
 * Parametros:
 * - text (string) texto principal del banner
 * - primary_text (string) texto boton primario
 * - primary_link (string) link boton primario (fallback si no hay modal)
 * - primary_template (string) nombre del template PHP para resolver la URL automaticamente
 * - primary_bg_color (string) color fondo boton primario
 * - primary_modal_id (string) id del modal a abrir
 * - primary_modal_system (string) com14|com17 (default: com14)
 * - primary_file_target (string) valor opcional para input pdf en COM14
 * - secondary_text (string) texto boton secundario
 * - secondary_link (string) link boton secundario (fallback si no hay modal)
 * - secondary_template (string) nombre del template PHP para resolver la URL automaticamente
 * - secondary_modal_id (string) id del modal a abrir
 * - secondary_modal_system (string) com14|com17 (default: com14)
 */

$text = isset($args['text']) ? (string) $args['text'] : '';

$primary_text = isset($args['primary_text']) ? trim((string) $args['primary_text']) : '';
$primary_link = isset($args['primary_link']) ? trim((string) $args['primary_link']) : '#';
$primary_template = isset($args['primary_template']) ? trim((string) $args['primary_template']) : '';
$has_custom_primary_bg_color = array_key_exists('primary_bg_color', $args) && trim((string) $args['primary_bg_color']) !== '';
$primary_bg_color = $has_custom_primary_bg_color ? trim((string) $args['primary_bg_color']) : '#C1F945';
$primary_bg_color_hover = (isset($args['primary_bg_color_hover']) && trim((string) $args['primary_bg_color_hover']) !== '')
    ? trim((string) $args['primary_bg_color_hover'])
    : '';
$primary_modal_id = isset($args['primary_modal_id']) ? trim((string) $args['primary_modal_id']) : '';
$primary_modal_system = isset($args['primary_modal_system']) ? trim((string) $args['primary_modal_system']) : 'com14';
$primary_file_target = isset($args['primary_file_target']) ? trim((string) $args['primary_file_target']) : '';

$secondary_text = isset($args['secondary_text']) ? trim((string) $args['secondary_text']) : '';
$secondary_link = isset($args['secondary_link']) ? trim((string) $args['secondary_link']) : '';
$secondary_template = isset($args['secondary_template']) ? trim((string) $args['secondary_template']) : '';
$secondary_modal_id = isset($args['secondary_modal_id']) ? trim((string) $args['secondary_modal_id']) : '';
$secondary_modal_system = isset($args['secondary_modal_system']) ? trim((string) $args['secondary_modal_system']) : 'com14';

$template_url_cache = [];
$resolve_template_url = static function (string $template) use (&$template_url_cache): string {
    if ($template === '') {
        return '';
    }

    if (isset($template_url_cache[$template])) {
        return $template_url_cache[$template];
    }

    $query = new WP_Query([
        'post_type'              => 'page',
        'posts_per_page'         => 1,
        'post_status'            => 'publish',
        'no_found_rows'          => true,
        'update_post_meta_cache' => false,
        'update_post_term_cache' => false,
        'meta_query'             => [[
            'key'   => '_wp_page_template',
            'value' => $template,
        ]],
    ]);

    $url = $query->have_posts() ? (string) get_permalink($query->posts[0]->ID) : '';
    wp_reset_postdata();

    $template_url_cache[$template] = $url;

    return $url;
};

$build_button_attrs = static function (string $modal_id, string $modal_system, string $file_target = ''): string {
    if ($modal_id === '') {
        return '';
    }

    if ($modal_system === 'com17') {
        return ' data-com17-open data-com17-modal-id="' . esc_attr($modal_id) . '"';
    }

    $attrs = ' data-com14-open data-com14-target="' . esc_attr($modal_id) . '"';
    if ($file_target !== '') {
        $attrs .= ' data-com14-file-target="' . esc_attr($file_target) . '"';
    }

    return $attrs;
};

$primary_resolved_link = $primary_template !== '' ? $resolve_template_url($primary_template) : '';
$primary_uses_template = $primary_template !== '';
$primary_href = $primary_uses_template
    ? ($primary_resolved_link !== '' ? $primary_resolved_link : '#')
    : (($primary_modal_id !== '') ? '#' : $primary_link);
$secondary_resolved_link = $secondary_link !== '' ? $secondary_link : $resolve_template_url($secondary_template);
$secondary_href = ($secondary_modal_id !== '') ? '#' : ($secondary_resolved_link !== '' ? $secondary_resolved_link : '#');

$primary_attrs = $primary_uses_template ? '' : $build_button_attrs($primary_modal_id, $primary_modal_system, $primary_file_target);
$secondary_attrs = $build_button_attrs($secondary_modal_id, $secondary_modal_system);
$section_style_vars = [
    '--com20-primary-bg: ' . $primary_bg_color,
];

if ($has_custom_primary_bg_color) {
    $section_style_vars[] = '--com20-primary-text-color: #FFFFFF';
}

if ($primary_bg_color_hover !== '') {
    $section_style_vars[] = '--com20-primary-bg-hover: ' . $primary_bg_color_hover;
}

$section_style_attr = ' style="' . esc_attr(implode('; ', $section_style_vars) . ';') . '"';
?>

<section class="COM20-Banner-Producto-Negro"<?php echo $section_style_attr; ?>>
    <div class="container">
        <div class="COM20-Banner-Producto-Negro__inner">
            <?php if ($text !== '') : ?>
                <p class="COM20-Banner-Producto-Negro__text"><?php echo wp_kses_post($text); ?></p>
            <?php endif; ?>

            <div class="COM20-Banner-Producto-Negro__actions">
                <?php if ($primary_text !== '') : ?>
                    <a
                        href="<?php echo esc_url($primary_href); ?>"
                        class="COM20-Banner-Producto-Negro__btn COM20-Banner-Producto-Negro__btn--primary"
                        <?php echo $primary_attrs; ?>>
                        <span><?php echo esc_html($primary_text); ?></span>
                        <svg width="17" height="12" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                            <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </a>
                <?php endif; ?>

                <?php if ($secondary_text !== '') : ?>
                    <a
                        href="<?php echo esc_url($secondary_href); ?>"
                        class="COM20-Banner-Producto-Negro__btn COM20-Banner-Producto-Negro__btn--secondary"
                        <?php echo $secondary_attrs; ?>>
                        <span><?php echo esc_html($secondary_text); ?></span>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>
