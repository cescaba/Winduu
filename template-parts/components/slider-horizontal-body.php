<?php
/*
 * Slider body renderer.
 * - Recibe slides_data via $args.
 * - Usa un solo set de texto e imagen (desktop) para todos los breakpoints.
 * - Solo imprime markup; estilos y comportamiento viven en SCSS/JS.
 */

// Normaliza argumentos para evitar notices y clases invalidas.
$slides          = isset($args['slides_data']) && is_array($args['slides_data']) ? $args['slides_data'] : [];
$slider_id       = !empty($args['slider_id']) ? (string) $args['slider_id'] : 'hero-body';
$target_selector = !empty($args['target_selector']) ? (string) $args['target_selector'] : '#h-slider-body-no-transition';
$layout          = !empty($args['layout']) ? (string) $args['layout'] : '';
$mode            = !empty($args['mode']) ? (string) $args['mode'] : '';

$sanitize_css_size = static function ($value, string $fallback): string {
    $value = is_string($value) ? trim($value) : '';
    return preg_match('/^\d+(\.\d+)?(px|rem|em|%)$/', $value) ? $value : $fallback;
};

$text_min_height       = $sanitize_css_size($args['text_min_height'] ?? '', '0px');

$allowed_layouts = ['hero', 'compact', 'balanced', 'spacious'];

if (empty($slides)) {
    return;
}

$section_classes = ['h-slider', 'h-slider--body'];
if ($layout !== '') {
    $section_classes[] = 'h-slider--layout-' . $layout;
}

$section_style_vars = [
    // Variable consumida por SCSS para altura minima configurable del card.
    '--h-slider-body-text-min-height: ' . $text_min_height,
];
?>

<section
    id="<?php echo esc_attr($slider_id); ?>"
    class="<?php echo esc_attr(trim(implode(' ', $section_classes))); ?>"
    style="<?php echo esc_attr(implode('; ', $section_style_vars)); ?>"
    data-target="<?php echo esc_attr($target_selector); ?>"
    data-mode="<?php echo esc_attr($mode); ?>"
    data-theme-url="<?php echo esc_url(get_template_directory_uri()); ?>"
>

    <div class="swiper js-h-slider h-slider__main-container">
        <div class="swiper-wrapper">

            <?php foreach ($slides as $slide) : ?>

                <?php
                $image                = isset($slide['image']) ? (string) $slide['image'] : '';
                $title                = isset($slide['title']) ? (string) $slide['title'] : '';
                $eyebrow              = isset($slide['eyebrow']) ? (string) $slide['eyebrow'] : '';
                $subtitle             = isset($slide['subtitle']) ? (string) $slide['subtitle'] : '';
                $description          = isset($slide['description']) ? (string) $slide['description'] : '';
                $button_primary_text  = isset($slide['button_primary_text']) ? (string) $slide['button_primary_text'] : '';
                $button_primary_link  = isset($slide['button_primary_link']) ? (string) $slide['button_primary_link'] : '';
                $button_secondary_text = isset($slide['button_secondary_text']) ? (string) $slide['button_secondary_text'] : '';
                $button_secondary_link = isset($slide['button_secondary_link']) ? (string) $slide['button_secondary_link'] : '';

                $has_primary   = $button_primary_text !== '' && $button_primary_link !== '';
                $has_secondary = $button_secondary_text !== '' && $button_secondary_link !== '';

                $slide_layout = isset($slide['layout']) ? (string) $slide['layout'] : '';
                $layout_class = in_array($slide_layout, $allowed_layouts, true)
                    ? 'h-slider__slide--layout-' . $slide_layout
                    : '';

                $slide_style_vars = [
                    '--h-slider-bg-desktop: ' . ($image !== '' ? "url('" . esc_url($image) . "')" : 'none'),
                    '--h-slider-bg-tablet: ' . ($image !== '' ? "url('" . esc_url($image) . "')" : 'none'),
                    '--h-slider-bg-mobile: ' . ($image !== '' ? "url('" . esc_url($image) . "')" : 'none'),
                ];
                ?>

                <div
                    class="swiper-slide h-slider__slide <?php echo esc_attr($layout_class); ?>"
                    style="<?php echo esc_attr(implode('; ', $slide_style_vars)); ?>"
                >

                    <div class="h-slider__content container">

                            <div class="h-slider__text-wrapper">
                                    <div class="h-slider__content-variant h-slider__content-variant--desktop">
                                        <div class="h-slider__content-title">
                                            <?php if ($title !== '') : ?>
                                                <h2 class="h-slider__title">
                                                    <?php echo wp_kses_post($title); ?>
                                                </h2>
                                            <?php endif; ?>
                                        </div>

                                        <div class="h-slider__content-details">
                                            <?php if ($eyebrow !== '') : ?>
                                                <span class="h-slider__eyebrow">
                                                    <?php echo esc_html($eyebrow); ?>
                                                </span>
                                                <div class="h-slider__progress-slot" aria-hidden="true"></div>
                                            <?php endif; ?>

                                            <?php if ($subtitle !== '') : ?>
                                                <h3 class="h-slider__subtitle">
                                                    <?php echo wp_kses_post($subtitle); ?>
                                                </h3>
                                            <?php endif; ?>

                                            <?php if ($description !== '') : ?>
                                                <p class="h-slider__description">
                                                    <?php echo wp_kses_post($description); ?>
                                                </p>
                                            <?php endif; ?>

                                            <?php if ($has_primary || $has_secondary) : ?>
                                                <div class="h-slider__buttons">

                                                    <?php if ($has_primary) : ?>
                                                        <a
                                                            href="<?php echo esc_url($button_primary_link); ?>"
                                                            class="btn h-slider__button-primary btn--lima"
                                                        >
                                                            <?php echo esc_html($button_primary_text); ?>
                                                        </a>
                                                    <?php endif; ?>

                                                    <?php if ($has_secondary) : ?>
                                                        <a
                                                            href="<?php echo esc_url($button_secondary_link); ?>"
                                                            class="btn h-slider__button-secondary btn--blur"
                                                        >
                                                            <?php echo esc_html($button_secondary_text); ?>
                                                        </a>
                                                    <?php endif; ?>

                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>

                            </div>

                    </div>

                    <?php if ($image !== '') : ?>
                        <div class="h-slider__media-mobile">
                            <img src="<?php echo esc_url($image); ?>" alt="">
                            <?php if ($eyebrow !== '') : ?>
                                <span class="h-slider__eyebrow h-slider__eyebrow--media">
                                    <?php echo esc_html($eyebrow); ?>
                                </span>
                            <?php endif; ?>
                            <div class="h-slider__nav-mobile h-slider__nav-mobile--bottom">
                                <button type="button" class="h-slider-body__nav-button h-slider-body__nav-button--mobile-prev" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
                                <button type="button" class="h-slider-body__nav-button h-slider-body__nav-button--mobile-next" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>
                            </div>
                        </div>
                        <button
                            type="button"
                            class="h-slider__view-toggle js-hsb-view-toggle"
                            aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>"
                            aria-pressed="false">
                            <span class="h-slider__view-toggle-icon" aria-hidden="true">
                                <img
                                    class="h-slider__view-toggle-image h-slider__view-toggle-image--media"
                                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                                    alt="">
                            </span>
                            <span class="h-slider__view-toggle-text" aria-hidden="true">
                                <img
                                    class="h-slider__view-toggle-image h-slider__view-toggle-image--text"
                                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                                    alt="">
                            </span>
                        </button>
                    <?php endif; ?>

                </div>

            <?php endforeach; ?>

        </div>

        <div class="h-slider__nav-mobile h-slider__nav-mobile--top" aria-hidden="true">
            <button type="button" class="h-slider-body__nav-button h-slider-body__nav-button--mobile-prev h-slider-body__nav-button--mobile-prev-top" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
            <button type="button" class="h-slider-body__nav-button h-slider-body__nav-button--mobile-next h-slider-body__nav-button--mobile-next-top" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>
        </div>

        <button type="button" class="h-slider-body__nav-button h-slider-body__nav-button--prev h-slider-body__nav-button--body-prev" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
        <button type="button" class="h-slider-body__nav-button h-slider-body__nav-button--next h-slider-body__nav-button--body-next" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>

        <div class="h-slider__pagination"></div>

    </div>
</section>
