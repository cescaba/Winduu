<?php
/**
 * Componente: Horizontal Hero Slider
 * @param array $args['slides_data'] Datos de los slides
 * @param string $args['slider_id'] ID único por si tienes varios en una página
 *
 * Estructura de cada slide:
 * - title (required): Título del slide
 * - image (required): URL de la imagen de fondo
 * - description (optional): Descripción del slide
 * - button_primary_text (optional): Texto del botón primario
 * - button_primary_link (optional): URL del botón primario
 * - button_secondary_text (optional): Texto del botón secundario
 * - button_secondary_link (optional): URL del botón secundario
 * - scroll_down_text (optional): Texto del botón scroll down
 */

$slides = $args['slides_data'] ?? [];
$slider_id = $args['slider_id'] ?? 'hero-home';

if (empty($slides))
    return;
?>

<section id="<?php echo esc_attr($slider_id); ?>" class="h-slider" data-mode="hero" data-target=".js-main-content"
    data-theme-url="<?php echo esc_url(get_template_directory_uri()); ?>">
    <div class="swiper h-slider__main-container js-h-slider">
        <div class="swiper-wrapper">
            <?php foreach ($slides as $slide): ?>
                <div class="swiper-slide h-slider__slide"
                    style="background-image: url('<?php echo esc_url($slide['image']); ?>');">
                    <div class="h-slider__content container">
                        <div class="h-slider__text-wrapper">
                            <h2 class="h-slider__title"><?php echo wp_kses_post($slide['title']); ?></h2>

                            <?php if (!empty($slide['description'])): ?>
                                <p class="h-slider__description"><?php echo esc_html($slide['description']); ?></p>
                            <?php endif; ?>

                            <?php
                            $has_primary = !empty($slide['button_primary_text']) && !empty($slide['button_primary_link']);
                            $has_secondary = !empty($slide['button_secondary_text']) && !empty($slide['button_secondary_link']);
                            ?>

                            <?php if ($has_primary || $has_secondary): ?>
                                <div class="h-slider__buttons">
                                    <?php if ($has_primary): ?>
                                        <a href="<?php echo esc_url($slide['button_primary_link']); ?>"
                                            class="btn h-slider__button-primary btn--lima">
                                            <?php echo esc_html($slide['button_primary_text']); ?>
                                            <svg width="17" height="12" viewBox="0 0 19 13" fill="none"
                                                xmlns="http://www.w3.org/2000/svg">
                                                <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5"
                                                    stroke-linecap="round" stroke-linejoin="round" />
                                                <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor"
                                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                            </svg>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($has_secondary): ?>
                                        <a href="<?php echo esc_url($slide['button_secondary_link']); ?>"
                                            class="btn h-slider__button-secondary btn--blur">
                                            <?php echo esc_html($slide['button_secondary_text']); ?>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>
                        <div class="h-slider__scroll-down js-scroll-down">
                            <span
                                class="h-slider__scroll-down-text"><?php echo esc_html($slide['scroll_down_text'] ?? 'scroll down'); ?></span>
                            <span class="h-slider__scroll-down-icon">
                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M12 20.3327L12 3.66602" stroke="#F9F8F6" stroke-width="1.5"
                                        stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M17.667 14.666L12.0003 20.3327L6.33366 14.666" stroke="#F9F8F6"
                                        stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>

                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="h-slider__nav-button h-slider__nav-button--prev"></div>
        <div class="h-slider__nav-button h-slider__nav-button--next"></div>

        <div class="h-slider__pagination"></div>
    </div>
</section>