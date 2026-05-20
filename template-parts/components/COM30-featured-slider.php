<?php
/**
 * COM30 - Featured Image Slider
 *
 * Uso:
 * get_template_part('template-parts/components/COM30-featured-slider', null, [
 *     'images' => [
 *         ['src' => get_template_directory_uri() . '/assets/images/foto1.png', 'alt' => 'Descripción'],
 *         ['src' => get_template_directory_uri() . '/assets/images/foto2.png', 'alt' => 'Descripción'],
 *     ],
 * ]);
 */

$images = isset($args['images']) && is_array($args['images']) ? $args['images'] : [];

if (empty($images)) return;
?>

<div class="featured-image-wide">
    <div class="featured-slider swiper">
        <div class="swiper-wrapper">
            <?php foreach ($images as $image) : ?>
                <div class="swiper-slide">
                    <img src="<?php echo esc_url($image['src']); ?>"
                         alt="<?php echo esc_attr($image['alt'] ?? ''); ?>"
                         loading="lazy">
                </div>
            <?php endforeach; ?>
        </div>
    </div>
    <button class="featured-slider__prev" type="button" aria-label="Anterior">
        <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M0.750327 6.41797L17.417 6.41797" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M6.41699 12.084L0.750326 6.41732L6.41699 0.750652" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
    <button class="featured-slider__next" type="button" aria-label="Siguiente">
        <svg width="17" height="13" viewBox="0 0 17 13" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M16.2262 6.01172L0.75 6.01172" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
            <path d="M10.9639 0.75L16.2258 6.01191L10.9639 11.2738" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        </svg>
    </button>
</div>
