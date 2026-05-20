<?php
// COM07 - Color Showcase
$accent_color = $args['color'] ?? '#C1F945';
$main_title   = $args['title'] ?? 'Título por defecto';
$main_intro   = $args['intro'] ?? '';
$categories   = $args['categories'] ?? []; // ['slug' => 'Nombre']
$colors       = $args['colors'] ?? [];     // [['name', 'category_slug', 'category_name', 'hex', 'img']]
$section_class = trim((string) ($args['class'] ?? ''));

$section_style_vars = ['--accent: ' . $accent_color];
$section_classes = 'color-showcase' . ($section_class ? ' ' . $section_class : '');
?>

<section class="<?php echo esc_attr($section_classes); ?>" data-header-theme="dark" style="<?php echo esc_attr(implode('; ', $section_style_vars)); ?>;">
    <div class="container">
        <header class="color-showcase__header">
            <h2 class="color-showcase__title"><?php echo esc_html($main_title); ?></h2>
            <?php if ($main_intro) : ?>
                <p class="color-showcase__intro"><?php echo esc_html($main_intro); ?></p>
            <?php endif; ?>
                    <div class="color-showcase__filter-wrapper">
            <span class="color-showcase__label">CATEGORÍAS</span>
            <div class="color-showcase__filters">
                <button class="btn-filter is-active" data-color-filter="all">TODAS</button>
                <?php foreach ($categories as $slug => $name) : ?>
                    <button class="btn-filter" data-color-filter="<?php echo esc_attr($slug); ?>">
                        <?php echo esc_html($name); ?>
                    </button>
                <?php endforeach; ?>
            </div>
        </div>
        </header>



        <div class="color-showcase__slider swiper">
            <div class="color-showcase__grid swiper-wrapper">
                <?php foreach ($colors as $color) : ?>
                    <?php 
                      $has_border_class = (!empty($color['has_border']) && $color['has_border'] === true) ? ' color-card__box--bordered' : '';
                      $bg_color = !empty($color['img']) ? '' : (!empty($color['hex']) ? $color['hex'] : '#fff');
                      $bg_img = !empty($color['img']) ? "background-image: url('".esc_url($color['img'])."');" : '';
                    ?>
                    <div class="color-card swiper-slide" data-category="<?php echo esc_attr($color['category_slug']); ?>">
                      <div class="color-card__box<?php echo $has_border_class; ?>" 
                        style="<?php echo $bg_color ? 'background-color: '.esc_attr($bg_color).';' : ''; ?><?php echo $bg_img; ?>">
                      </div>
                      <div class="color-card__info">
                        <span class="color-card__category"><?php echo esc_html($color['category_name']); ?></span>
                        <h4 class="color-card__name"><?php echo nl2br(esc_html($color['name'])); ?></h4>
                      </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>
