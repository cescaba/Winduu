<?php
/**
 * Componente: COM28 - Slider Horizontal de Materiales
 * @param array $args['slides_data'] Datos de los slides
 * @param string $args['slider_id'] ID único por si tienes varios en una página
 *
 * Estructura de cada slide:
 * - title (required): Título del slide
 * - image (required): URL de imagen o array con dos imágenes (primary/secondary o [0]/[1])
 * - description (optional): Descripción del slide
 * - button_primary_text (optional): Texto del botón primario
 * - button_primary_link (optional): URL del botón primario
 * - button_secondary_text (optional): Texto del botón secundario
 * - button_secondary_link (optional): URL del botón secundario
 */

$slides = $args['slides_data'] ?? [];
$slider_id = $args['slider_id'] ?? 'slider-materiales';

if (empty($slides)) return;
?>

<section
    id="<?php echo esc_attr($slider_id); ?>"
    class="com28-slider-materiales"
>
    <div class="swiper com28-slider-materiales__main-container js-com28-slider-materiales">
        <div class="swiper-wrapper">
            <?php foreach ($slides as $slide) :
                $image = $slide['image'] ?? '';
                $is_split_image = is_array($image);
                $image_primary = '';
                $image_secondary = '';

                if ($is_split_image) {
                    $image_primary = $image['primary'] ?? ($image[0] ?? '');
                    $image_secondary = $image['secondary'] ?? ($image[1] ?? '');
                    $is_split_image = !empty($image_primary) && !empty($image_secondary);
                } else {
                    $image_primary = is_string($image) ? $image : '';
                }

                $slide_classes = 'swiper-slide com28-slider-materiales__slide' . ($is_split_image ? ' com28-slider-materiales__slide--split' : '');
                $slide_style = $is_split_image
                    ? "--com28-bg-primary: url('" . esc_url($image_primary) . "'); --com28-bg-secondary: url('" . esc_url($image_secondary) . "');"
                    : "--com28-bg: url('" . esc_url($image_primary) . "'); background-image: var(--com28-bg);";
            ?>
                <div class="<?php echo esc_attr($slide_classes); ?>" style="<?php echo esc_attr($slide_style); ?>">
                    <div class="com28-slider-materiales__overlay">
                        <div class="com28-slider-materiales__content container">
                            <div class="com28-slider-materiales__text-wrapper">
                                <h2 class="com28-slider-materiales__title"><?php echo wp_kses_post($slide['title']); ?></h2>

                                <?php if (!empty($slide['description'])) : ?>
                                    <p class="com28-slider-materiales__description"><?php echo esc_html($slide['description']); ?></p>
                                <?php endif; ?>

                                <?php
                            $has_primary = !empty($slide['button_primary_text']) && (!empty($slide['button_primary_link']) || !empty($slide['button_primary_modal']));
                            $has_secondary = !empty($slide['button_secondary_text']) && !empty($slide['button_secondary_link']);
                                ?>

                                <?php if ($has_primary || $has_secondary) : ?>
                                    <div class="com28-slider-materiales__buttons">
                                    <?php if ($has_primary) : 

                                         get_template_part('template-parts/elementos/principal-button', null, [
                                            'primary_text'  => esc_html($slide['button_primary_text']),
                                            'button_primary_modal_target' => 'ventanaspracticablesdealuminio',
                                            ]);?>
                                        
                                        <?php endif; ?>

                                        <?php if ($has_secondary) : 
                                                                                     get_template_part('template-parts/elementos/secundary-button', null, [
                                            'primary_text'  => esc_html($slide['button_secondary_text']),
                                            'primary_href' => esc_url($slide['button_secondary_link']),
                                            ]);
                                            endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="com28-slider-materiales__nav-mobile com28-slider-materiales__nav-mobile--top" aria-hidden="true">
                            <button type="button" class="com28-slider-materiales__nav-button com28-slider-materiales__nav-button--mobile-prev com28-slider-materiales__nav-button--mobile-prev-top" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
                            <button type="button" class="com28-slider-materiales__nav-button com28-slider-materiales__nav-button--mobile-next com28-slider-materiales__nav-button--mobile-next-top" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>
                        </div>
                    </div>
                    <div class="com28-slider-materiales__media" aria-hidden="true">
                        <div class="com28-slider-materiales__nav-mobile com28-slider-materiales__nav-mobile--bottom">
                            <button type="button" class="com28-slider-materiales__nav-button com28-slider-materiales__nav-button--mobile-prev" aria-label="<?php echo esc_attr__('Slide anterior', 'winduu-theme'); ?>"></button>
                            <button type="button" class="com28-slider-materiales__nav-button com28-slider-materiales__nav-button--mobile-next" aria-label="<?php echo esc_attr__('Slide siguiente', 'winduu-theme'); ?>"></button>
                        </div>
                    </div>
                    <button
                        type="button"
                        class="com28-slider-materiales__view-toggle js-com28-view-toggle"
                        aria-label="<?php echo esc_attr__('Mostrar vista de imagen', 'winduu-theme'); ?>"
                        aria-pressed="false">
                        <span class="com28-slider-materiales__view-toggle-icon" aria-hidden="true">
                            <img
                                class="com28-slider-materiales__view-toggle-image com28-slider-materiales__view-toggle-image--media"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/image-icon.svg'); ?>"
                                alt="">
                        </span>
                        <span class="com28-slider-materiales__view-toggle-text" aria-hidden="true">
                            <img
                                class="com28-slider-materiales__view-toggle-image com28-slider-materiales__view-toggle-image--text"
                                src="<?php echo esc_url(get_template_directory_uri() . '/assets/icons/text-icon.svg'); ?>"
                                alt="">
                        </span>
                    </button>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="com28-slider-materiales__nav-button com28-slider-materiales__nav-button--prev"></div>
        <div class="com28-slider-materiales__nav-button com28-slider-materiales__nav-button--next"></div>

        <div class="com28-slider-materiales__pagination"></div>
    </div>
</section>
