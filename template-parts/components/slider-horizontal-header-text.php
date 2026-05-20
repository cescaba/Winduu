<?php
/**
 * Componente: Horizontal Header Slider Text
 * @param array $args['slides_data'] Datos de los slides
 * @param string $args['slider_id'] ID único por si tienes varios en una página
 * @param string $args['theme'] Tema visual del componente: dark|light
 *
 * Estructura de cada slide:
 * - title (required): Título del slide
 * - image (required): URL de la imagen de fondo
 * - description (optional): Descripción del slide
 */

$slides = $args['slides_data'] ?? [];
$slider_id = $args['slider_id'] ?? 'header-slider-text';
$theme = $args['theme'] ?? 'dark';
$theme = in_array($theme, ['dark', 'light'], true) ? $theme : 'dark';

if (empty($slides)) return;
?>

<section
    id="<?php echo esc_attr($slider_id); ?>"
    class="h-slider-header-text h-slider-header-text--theme-<?php echo esc_attr($theme); ?>"
>
    <div class="swiper h-slider-header-text__main-container js-h-slider-header-text">
        <div class="swiper-wrapper">
            <?php foreach ($slides as $slide) :
                $image = $slide['image'] ?? '';
                $image_url = '';

                if (is_array($image)) {
                    $image_url = $image['primary'] ?? ($image[0] ?? ($image['secondary'] ?? ($image[1] ?? '')));
                } elseif (is_string($image)) {
                    $image_url = $image;
                }
            ?>
                <div class="swiper-slide h-slider-header-text__slide" style="--hsht-bg: url('<?php echo esc_url($image_url); ?>'); background-image: var(--hsht-bg);">
                    <div class="h-slider-header-text__content container">
                        <div class="h-slider-header-text__text-wrapper">
                            <h2 class="h-slider-header-text__title"><?php echo wp_kses_post($slide['title']); ?></h2>

                            <?php if (!empty($slide['description'])) : ?>
                                <p class="h-slider-header-text__description"><?php echo esc_html($slide['description']); ?></p>
                            <?php endif; ?>
                        </div>
                    </div>
                    <div class="h-slider-header-text__nav-mobile" aria-hidden="true">
                        <button type="button" class="h-slider-header-text__nav-button h-slider-header-text__nav-button--mobile-prev" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
                        <button type="button" class="h-slider-header-text__nav-button h-slider-header-text__nav-button--mobile-next" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="h-slider-header-text__nav-button h-slider-header-text__nav-button--prev"></div>
        <div class="h-slider-header-text__nav-button h-slider-header-text__nav-button--next"></div>

        <div class="h-slider-header-text__pagination"></div>
    </div>
</section>
