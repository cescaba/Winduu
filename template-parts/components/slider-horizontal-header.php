<?php
/**
 * Componente: Horizontal Header Slider (sin transición de scroll)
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
 */

$slides = $args['slides_data'] ?? [];
$slider_id = $args['slider_id'] ?? 'header-slider';

if (empty($slides)) return;

$resolve_secondary_link = static function (array $slide): string {
    if (isset($slide['button_secondary_template']) && $slide['button_secondary_template'] !== '') {
        $pages = get_posts([
            'post_type'      => 'page',
            'posts_per_page' => 1,
            'meta_key'       => '_wp_page_template',
            'meta_value'     => $slide['button_secondary_template'],
        ]);
        if (!empty($pages)) {
            return get_permalink($pages[0]->ID);
        }
    }
    return isset($slide['button_secondary_link']) ? (string) $slide['button_secondary_link'] : '';
};
?>

<section
    id="<?php echo esc_attr($slider_id); ?>"
    class="h-slider-header"
>
    <div class="swiper h-slider-header__main-container js-h-slider-header">
        <div class="swiper-wrapper">
            <?php foreach ($slides as $slide) : ?>
                <div class="swiper-slide h-slider-header__slide" style="--hsh-bg: url('<?php echo esc_url($slide['image']); ?>'); background-image: var(--hsh-bg);">
                    <div class="h-slider-header__overlay">
                        <div class="h-slider-header__content container">
                            <div class="h-slider-header__text-wrapper">
                                <h2 class="h-slider-header__title"><?php echo wp_kses_post($slide['title']); ?></h2>

                                <?php if (!empty($slide['description'])) : ?>
                                    <p class="h-slider-header__description"><?php echo esc_html($slide['description']); ?></p>
                                <?php endif; ?>

                                <?php
                            $has_primary = !empty($slide['button_primary_text']) && (!empty($slide['button_primary_link']) || !empty($slide['button_primary_modal']));
                            $has_secondary = !empty($slide['button_secondary_text']) && (!empty($slide['button_secondary_link']) || !empty($slide['button_secondary_template']));
                                ?>

                                <?php if ($has_primary || $has_secondary) : ?>
                                    <div class="h-slider-header__buttons">
                                    <?php if ($has_primary) : 

                                         get_template_part('template-parts/elementos/principal-button', null, [
                                            'primary_text'  => esc_html($slide['button_primary_text']),
                                            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
                                            ]);?>
                                        
                                        <?php endif; ?>

                                        <?php if ($has_secondary) :
                                            get_template_part('template-parts/elementos/secundary-button', null, [
                                                'primary_text' => esc_html($slide['button_secondary_text']),
                                                'primary_href' => $resolve_secondary_link($slide),
                                            ]);
                                        endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="h-slider-header__nav-mobile h-slider-header__nav-mobile--top" aria-hidden="true">
                            <button type="button" class="h-slider-header__nav-button h-slider-header__nav-button--mobile-prev h-slider-header__nav-button--mobile-prev-top" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
                            <button type="button" class="h-slider-header__nav-button h-slider-header__nav-button--mobile-next h-slider-header__nav-button--mobile-next-top" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>
                        </div>
                    </div>
                    <div class="h-slider-header__media" aria-hidden="true">
                        <div class="h-slider-header__nav-mobile h-slider-header__nav-mobile--bottom">
                            <button type="button" class="h-slider-header__nav-button h-slider-header__nav-button--mobile-prev" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
                            <button type="button" class="h-slider-header__nav-button h-slider-header__nav-button--mobile-next" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="h-slider-header__view-toggle js-hsh-view-toggle"
                        aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>"
                        aria-pressed="false">
                        <span class="h-slider-header__view-toggle-icon" aria-hidden="true">
                            <img
                                class="h-slider-header__view-toggle-image h-slider-header__view-toggle-image--media"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                                alt="">
                        </span>
                        <span class="h-slider-header__view-toggle-text" aria-hidden="true">
                            <img
                                class="h-slider-header__view-toggle-image h-slider-header__view-toggle-image--text"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                                alt="">
                        </span>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="h-slider-header__nav-button h-slider-header__nav-button--prev"></div>
        <div class="h-slider-header__nav-button h-slider-header__nav-button--next"></div>

        <div class="h-slider-header__pagination"></div>
    </div>
</section>
