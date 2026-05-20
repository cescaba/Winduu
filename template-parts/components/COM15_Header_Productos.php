<?php
/**
 * Componente: COM15_Header_Productos
 * @param array $args['title'] Título de la franja superior
 * @param array $args['top_buttons'] Botones superiores [{label, url, template, variant, modal, modal_target, file_target}]
 * @param array $args['discover'] Prefijo breadcrumb [{label, url, template}]
 * @param array $args['nav_links'] Enlaces de navegación [{label, url, template}]
 * @param string $args['header_theme'] Valor para data-header-theme
 *
 * En top_buttons, discover y nav_links se puede usar 'template' (ej: 'page-presupuesto.php')
 * para resolver la URL automáticamente desde el template de página de WordPress.
 * Si se pasa 'url', tiene prioridad sobre 'template'.
 */

$title = isset($args['title']) ? (string) $args['title'] : '';
$top_buttons = isset($args['top_buttons']) && is_array($args['top_buttons']) ? $args['top_buttons'] : [];
$discover = isset($args['discover']) && is_array($args['discover']) ? $args['discover'] : [];
$nav_links = isset($args['nav_links']) && is_array($args['nav_links']) ? $args['nav_links'] : [];
$header_theme = isset($args['header_theme']) ? (string) $args['header_theme'] : 'dark';

if ($title === '') {
    return;
}

$template_url_cache = [];
$resolve_template_url = static function (string $template) use (&$template_url_cache): string {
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
    $url = $query->have_posts() ? (string) get_permalink($query->posts[0]->ID) : '#';
    wp_reset_postdata();
    $template_url_cache[$template] = $url;
    return $url;
};

$resolve_url = static function (array $item) use ($resolve_template_url): string {
    $url = isset($item['url']) && (string) $item['url'] !== '' ? (string) $item['url'] : '';
    if ($url !== '') {
        return $url;
    }
    if (isset($item['template']) && (string) $item['template'] !== '') {
        return $resolve_template_url((string) $item['template']);
    }
    return '#';
};

$discover_label = isset($discover['label']) && $discover['label'] !== '' ? (string) $discover['label'] : 'Descubrir';
$discover_url = $resolve_url($discover);
?>

<div class="COM15_Header_Productos js-inline-sticky-menu" data-header-theme="<?php echo esc_attr($header_theme); ?>">
    <div class="COM15_Header_Productos__top">
        <div class="container">
            <div class="COM15_Header_Productos__top-inner">
                <p class="COM15_Header_Productos__title"><?php echo esc_html($title); ?></p>

                <?php if (!empty($top_buttons)) : ?>
                    <div class="COM15_Header_Productos__actions">
                        <?php foreach ($top_buttons as $button) :
                            $button_label = isset($button['label']) ? (string) $button['label'] : '';
                            $button_url = $resolve_url($button);
                            $button_variant = isset($button['variant']) ? (string) $button['variant'] : 'dark';
                            $button_is_modal = !empty($button['modal']);
                            $button_modal_target = isset($button['modal_target']) ? trim((string) $button['modal_target']) : '';
                            $button_file_target = isset($button['file_target']) ? trim((string) $button['file_target']) : '';
                            $button_attrs = '';
                            if (!in_array($button_variant, ['dark', 'lima', 'gray'], true)) {
                                $button_variant = 'dark';
                            }

                            if ($button_label === '') {
                                continue;
                            }

                            if ($button_is_modal) {
                                $button_url = '#';
                                $button_attrs .= ' data-com14-open';

                                if ($button_modal_target !== '') {
                                    $button_attrs .= ' data-com14-target="' . esc_attr($button_modal_target) . '"';
                                }

                                if ($button_file_target !== '') {
                                    $button_attrs .= ' data-com14-file-target="' . esc_attr($button_file_target) . '"';
                                }
                            }
                            ?>
                            <a href="<?php echo esc_url($button_url); ?>"
                                class="COM15_Header_Productos__pill COM15_Header_Productos__pill--<?php echo esc_attr($button_variant); ?>"<?php echo $button_attrs; ?>>
                                <?php echo esc_html($button_label); ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <div class="COM15_Header_Productos__bottom">
        <div class="container">
            <div class="COM15_Header_Productos__crumbs-wrap js-pro-crumbs-wrap">
                <div class="COM15_Header_Productos__crumbs-prefix">
                    <a href="<?php echo esc_url($discover_url); ?>"
                        class="COM15_Header_Productos__crumb COM15_Header_Productos__crumb--discover"><?php echo esc_html($discover_label); ?></a>
                    <span class="COM15_Header_Productos__crumb-separator" aria-hidden="true">
                        <svg width="17" height="12" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </span>
                </div>

                <div class="COM15_Header_Productos__crumbs-scroll">
                    <button type="button"
                        class="COM15_Header_Productos__scroll-arrow COM15_Header_Productos__scroll-arrow--left js-pro-crumbs-arrow"
                        data-dir="left" aria-label="Desplazar a la izquierda">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M10.0004 2.5999L11.4004 3.9999L7.40039 7.9999L11.4004 11.9999L10.0004 13.3999L4.60039 7.9999L10.0004 2.5999Z"
                                fill="#1A1A1A" />
                        </svg>
                    </button>

                    <nav class="COM15_Header_Productos__crumbs js-pro-crumbs" aria-label="Navegación de producto">
                        <?php foreach ($nav_links as $item) :
                            $item_label = isset($item['label']) ? (string) $item['label'] : '';
                            $item_url = $resolve_url($item);

                            if ($item_label === '') {
                                continue;
                            }
                            ?>
                            <a href="<?php echo esc_url($item_url); ?>" class="COM15_Header_Productos__crumb"><?php echo esc_html($item_label); ?></a>
                        <?php endforeach; ?>
                    </nav>

                    <button type="button"
                        class="COM15_Header_Productos__scroll-arrow COM15_Header_Productos__scroll-arrow--right js-pro-crumbs-arrow"
                        data-dir="right" aria-label="Desplazar a la derecha">
                        <svg width="16" height="16" viewBox="0 0 16 16" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M5.99961 13.4001L4.59961 12.0001L8.59961 8.0001L4.59961 4.0001L5.99961 2.6001L11.3996 8.0001L5.99961 13.4001Z"
                                fill="#1A1A1A" />
                        </svg>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
