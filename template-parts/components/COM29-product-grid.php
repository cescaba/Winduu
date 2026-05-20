<?php
// COM29 - Product Cards Grid
$main_title  = $args['title'] ?? '';
$main_intro  = $args['intro'] ?? '';
$items       = $args['items'] ?? []; 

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

// Colores Custom Globales (vía $args)
$card_bg_color      = $args['card_bg'] ?? '#1D1C1B';
$card_title_color   = $args['card_title_color'] ?? '#FFFFFF';
$card_desc_color    = $args['card_desc_color'] ?? '#FFFFFF';
$btn_bg_color       = $args['btn_bg'] ?? '#C1F945';
$btn_text_color     = $args['btn_text_color'] ?? '#1D1C1B';
$btn_hover_bg_color = $args['btn_hover_bg'] ?? '';

$title_max_width_default = $normalize_width($args['title_max_width'] ?? '', '500px');
$intro_max_width_default = $normalize_width($args['intro_max_width'] ?? ($args['header_max_width'] ?? ''), '692px');

$title_max_width_desktop = $normalize_width($args['title_max_width_desktop'] ?? '', $title_max_width_default);
$title_max_width_tablet = $normalize_width($args['title_max_width_tablet'] ?? '', $title_max_width_default);
$title_max_width_mobile = $normalize_width($args['title_max_width_mobile'] ?? '', $title_max_width_default);

$intro_max_width_desktop = $normalize_width($args['intro_max_width_desktop'] ?? ($args['header_max_width_desktop'] ?? ''), $intro_max_width_default);
$intro_max_width_tablet = $normalize_width($args['intro_max_width_tablet'] ?? ($args['header_max_width_tablet'] ?? ''), $intro_max_width_default);
$intro_max_width_mobile = $normalize_width($args['intro_max_width_mobile'] ?? ($args['header_max_width_mobile'] ?? ''), $intro_max_width_default);

// Variables de estilo para la sección
$resolve_link = static function (array $item): string {
    if (isset($item['page_template']) && $item['page_template'] !== '') {
        $pages = get_posts([
            'post_type'      => 'page',
            'posts_per_page' => 1,
            'meta_key'       => '_wp_page_template',
            'meta_value'     => $item['page_template'],
        ]);
        if (!empty($pages)) {
            return get_permalink($pages[0]->ID);
        }
    }
    return isset($item['link']) ? (string) $item['link'] : '#';
};

$section_style_vars = [
    '--card-bg: ' . $card_bg_color,
    '--card-title-color: ' . $card_title_color,
    '--card-desc-color: ' . $card_desc_color,
    '--btn-bg: ' . $btn_bg_color,
    '--btn-text: ' . $btn_text_color,
    ...($btn_hover_bg_color !== '' ? ['--btn-hover-bg: ' . $btn_hover_bg_color] : []),
    '--com29-title-max-width-desktop: ' . $title_max_width_desktop,
    '--com29-title-max-width-tablet: ' . $title_max_width_tablet,
    '--com29-title-max-width-mobile: ' . $title_max_width_mobile,
    '--com29-intro-max-width-desktop: ' . $intro_max_width_desktop,
    '--com29-intro-max-width-tablet: ' . $intro_max_width_tablet,
    '--com29-intro-max-width-mobile: ' . $intro_max_width_mobile,
];
?>

<section data-header-theme="dark" class="com29-product-grid" style="<?php echo esc_attr(implode('; ', $section_style_vars)); ?>;">
    <div class="container">
        <?php if ($main_title || $main_intro) : ?>
            <header class="com29-product-grid__header">
                <?php if ($main_title) : ?>
                    <h2 class="com29-product-grid__main-title">
                        <?php echo esc_html($main_title); ?>
                    </h2>
                <?php endif; ?>
                <?php if ($main_intro) : ?>
                    <p class="com29-product-grid__main-intro">
                        <?php echo esc_html($main_intro); ?>
                    </p>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <?php if (!empty($items)) : ?>
            <div class="com29-product-grid__grid" data-header-theme="light">
                <?php foreach ($items as $item) : ?>
                    <article class="com29-card">
                        <div class="com29-card__body">
                            <h3 class="com29-card__title">
                                <?php echo esc_html($item['title'] ?? ''); ?>
                            </h3>
                            
                            <?php if (!empty($item['image'])) : ?>
                                <div class="com29-card__image-container">
                                    <img src="<?php echo esc_url($item['image']); ?>" 
                                         alt="<?php echo esc_attr($item['title'] ?? 'Imagen de producto'); ?>" 
                                         class="com29-card__img">
                                </div>
                            <?php endif; ?>

                            <p class="com29-card__description">
                                <?php echo esc_html($item['description'] ?? ''); ?>
                            </p>
                            
                            <div class="com29-card__footer">
                                <?php 
                                    $btn_args = [
                                        'primary_text'     => 'Descubrir',
                                        'primary_href'     => $resolve_link($item),
                                        'show_arrow'       => false,
                                        'background_color' => 'var(--btn-bg)',
                                        'text_color'       => 'var(--btn-text)',
                                    ];
                                    if ($btn_hover_bg_color !== '') {
                                        $btn_args['hover_bg_color'] = 'var(--btn-hover-bg)';
                                    }
                                    get_template_part('template-parts/elementos/principal-button', null, $btn_args);
                                ?>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
