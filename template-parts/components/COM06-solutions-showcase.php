<?php
// COM06 - Solutions Showcase
$accent_color = $args['color'] ?? '#C1F945';
$button_text_arg = $args['text_color'] ?? ($args['text-color'] ?? '');
$button_text_color = is_string($button_text_arg) ? trim($button_text_arg) : '';
$main_title   = $args['title'] ?? 'Título por defecto';
$main_intro   = $args['intro'] ?? '';
$items        = $args['items'] ?? [];
$modal_target = isset($args['modal_target']) ? (string) $args['modal_target'] : '';
$filters = ['Interior', 'Exterior', 'Detalle'];
$default_filter = 'Interior';

$build_catalog_button = static function (array $item, string $modal_target): array {
    $pdf_target = isset($item['pdf']) ? trim((string) $item['pdf']) : '';
    $href = $pdf_target !== '' ? $pdf_target : '#';
    $download = $pdf_target !== '';
    $attrs = '';

    if ($modal_target !== '' && $pdf_target !== '') {
        $href = '#';
        $download = false;
        $attrs .= ' data-com14-open';
        $attrs .= ' data-com14-target="' . esc_attr($modal_target) . '"';
        $attrs .= ' data-com14-file-target="' . esc_attr($pdf_target) . '"';
    }

    return [
        'href' => $href,
        'download' => $download,
        'attrs' => $attrs,
    ];
};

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
    '--accent: ' . $accent_color,
];
$button_background_color = is_string($accent_color) ? trim($accent_color) : '';
$button_hover_color = isset($args['hover_color']) ? trim((string) $args['hover_color']) : '';

if ($button_text_color !== '') {
    $section_style_vars[] = '--accent-button-text-color: ' . $button_text_color;
}
?>
<section  data-header-theme="dark" class="solutions-showcase" style="<?php echo esc_attr(implode('; ', $section_style_vars)); ?>;">
    <div class="container" >
        <div >
        <header class="solutions-showcase__header">
            <h2 class="solutions-showcase__title">
                <?php echo esc_html($main_title); ?>
            </h2>
            <?php if ($main_intro) : ?>
                <p class="solutions-showcase__intro">
                    <?php echo esc_html($main_intro); ?>
                </p>
            <?php endif; ?>
        </header>
        </div>
        <?php
        $items_count = count($items);
        if ($items_count === 1) {
            $grid_cols = 'solutions-showcase__grid--1';
        } elseif ($items_count === 2) {
            $grid_cols = 'solutions-showcase__grid--2';
        } else {
            $grid_cols = 'solutions-showcase__grid--3';
        }
        ?>
        <div class="solutions-showcase__desktop-box">
            <div class="solutions-showcase__grid <?php echo esc_attr($grid_cols); ?>">
                <?php foreach ($items as $item) : ?>
                    <?php $card_link = $resolve_link($item); ?>
                    <a class="solution-card" href="<?php echo esc_url($card_link); ?>">
                        <h3 class="solution-card__title"><?php echo esc_html($item['title']); ?></h3>
                        <p class="solution-card__text"><?php echo esc_html($item['description']); ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
            <div class="solutions-showcase__filters solutions-showcase__filters--main">
                <?php foreach ($filters as $filter) : ?>
                    <button class="solutions-showcase__btn-filter<?php echo ($filter === $default_filter) ? ' is-active' : ''; ?>" data-filter="<?php echo esc_attr(strtolower($filter)); ?>">
                        <div class="contenedor-texto-button"><?php echo esc_html($filter); ?></div> 
                    
                    </button>
                <?php endforeach; ?>
            </div>
            <div class="solutions-showcase__gallery <?php echo esc_attr($grid_cols); ?>" data-header-theme="light">
                <?php foreach ($items as $item) : ?>
                    <?php foreach ($filters as $filter) : ?>
                        <?php
                        $discover_link = $resolve_link($item);
                        $catalog_button = $build_catalog_button($item, $modal_target);
                        ?>
                        <div class="gallery-item" data-filter="<?php echo esc_attr(strtolower($filter)); ?>" style="<?php echo ($filter !== $default_filter) ? 'display:none;' : ''; ?>">
                            <div class="gallery-item__image" style="background-image: url('<?php echo esc_url($item['images'][strtolower($filter)]); ?>');"></div>
                            <div class="gallery-item__actions">
                                <?php
                                         $discover_button_args = [
                                            'primary_text'     => 'Descubrir',
                                            'primary_href'     => $discover_link,
                                            'show_arrow'       => false,
                                            'background_color' => $button_background_color,
                                         ];

                                         if ($button_text_color !== '') {
                                            $discover_button_args['text_color'] = $button_text_color;
                                         }

                                         if ($button_hover_color !== '') {
                                            $discover_button_args['hover_bg_color'] = $button_hover_color;
                                         }

                                         get_template_part('template-parts/elementos/principal-button', null, $discover_button_args);
                                         if (!empty($item['pdf'])) :
                                            get_template_part('template-parts/elementos/tercer-button', null, [
                                                'primary_text'               => 'Descargar catálogo',
                                                'primary_href'               => $catalog_button['href'],
                                                'button_primary_modal_target' => $modal_target,
                                            ]);
                                         endif;
                                            
                                            ?>

                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </div>
        </div>
        <div class="solution-blocks-mobile">
            <?php foreach ($items as $item) : ?>
                <?php $card_link = $resolve_link($item); ?>
                <div class="solution-block">
                    <a class="solution-card" href="<?php echo esc_url($card_link); ?>">
                        <h3 class="solution-card__title"><?php echo esc_html($item['title']); ?></h3>
                        <p class="solution-card__text"><?php echo esc_html($item['description']); ?></p>
                    </a>
                    <div class="solutions-showcase__filters">
                        <?php foreach ($filters as $filter) : ?>
                            <button class="solutions-showcase__btn-filter<?php echo ($filter === $default_filter) ? ' is-active' : ''; ?>" data-filter="<?php echo esc_attr(strtolower($filter)); ?>">
                               <div class="contenedor-texto-button"><?php echo esc_html($filter); ?></div> 
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <div class="solutions-showcase__gallery">
                        <?php foreach ($filters as $filter) : ?>
                            <?php
                            $discover_link = $resolve_link($item);
                            $catalog_button = $build_catalog_button($item, $modal_target);
                            ?>
                            <div class="gallery-item" data-filter="<?php echo esc_attr(strtolower($filter)); ?>" style="<?php echo ($filter !== $default_filter) ? 'display:none;' : ''; ?>">
                                <div class="gallery-item__image" style="background-image: url('<?php echo esc_url($item['images'][strtolower($filter)]); ?>');"></div>
                                <div class="gallery-item__actions">
                                          <?php
                                         $discover_button_args = [
                                            'primary_text'     => 'Descubrir',
                                            'primary_href'     => $discover_link,
                                            'show_arrow'       => false,
                                            'background_color' => $button_background_color,
                                         ];

                                         if ($button_text_color !== '') {
                                            $discover_button_args['text_color'] = $button_text_color;
                                         }

                                         if ($button_hover_color !== '') {
                                            $discover_button_args['hover_bg_color'] = $button_hover_color;
                                         }

                                         get_template_part('template-parts/elementos/principal-button', null, $discover_button_args);
                                         if (!empty($item['pdf'])) :
                                            get_template_part('template-parts/elementos/tercer-button', null, [
                                                'primary_text'               => 'Descargar catálogo',
                                                'primary_href'               => $catalog_button['href'],
                                                'button_primary_modal_target' => $modal_target,
                                            ]);
                                         endif;
                                            
                                            ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        
    </div>
</section>
