<?php
/**
 * Componente: Vertical Product Slider
 * @param array $args['slides_data'] Datos de los slides
 * @param string $args['slider_id'] ID único por si tienes varios en una página
 *
 * Estructura de cada slide:
 * - title (required): Título del slide
 * - image (required): URL de la imagen de fondo
 * - image_tablet (optional): URL de la imagen para tablet
 * - image_mobile (optional): URL de la imagen para móvil
 * - description (optional): Descripción del slide
 * - button_primary_text (optional): Texto del botón primario
 * - button_primary_link (optional): URL del botón primario
 * - button_primary_modal (optional): Abrir COM14 en lugar de navegar
 * - button_primary_modal_target (optional): ID del modal COM14
 * - button_primary_file_target (optional): Identificador de archivo (se envía como pdf)
 * - button_primary_bg_color (optional): Color exclusivo del botón primario
 * - button_secondary_text (optional): Texto del botón secundario
 * - button_secondary_link (optional): URL del botón secundario
 * - button_secondary_template (optional): Nombre del template PHP (ej: page-presupuesto.php) para resolver la URL automáticamente
 * - scroll_down_text (optional): Texto del botón scroll down
 * - theme (optional): Tema legacy del slide. Valores soportados: dark | white
 * - content_theme (optional): Tema del contenido. Valores soportados: dark | white
 * - scroll_down_theme (optional): Tema del bloque scroll down. Valores soportados: dark | white
 */

$slides = $args['slides_data'] ?? [];
$slider_id = $args['slider_id'] ?? 'v-slider';

if (empty($slides)) return;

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
    $url = $query->have_posts() ? (string) get_permalink($query->posts[0]->ID) : '';
    wp_reset_postdata();
    $template_url_cache[$template] = $url;
    return $url;
};
?>

<section id="<?php echo esc_attr($slider_id); ?>" class="v-slider" data-theme-url="<?php echo esc_url(get_template_directory_uri()); ?>">
    <div class="swiper v-slider__main-container js-v-slider">
        <div class="swiper-wrapper">
            <?php foreach ($slides as $index => $slide) :
                $image_desktop = $slide['image'];
                $image_tablet = $slide['image_tablet'] ?? $slide['image'];
                $image_mobile = $slide['image_mobile'] ?? $slide['image'];
                $legacy_theme = isset($slide['theme']) && $slide['theme'] === 'white' ? 'white' : 'dark';
                $content_theme = isset($slide['content_theme']) && $slide['content_theme'] === 'white' ? 'white' : $legacy_theme;
                $scroll_down_theme = isset($slide['scroll_down_theme']) && $slide['scroll_down_theme'] === 'white' ? 'white' : $legacy_theme;
            ?>
                <div class="swiper-slide v-slider__slide v-slider__slide--content-theme-<?php echo esc_attr($content_theme); ?> v-slider__slide--scroll-theme-<?php echo esc_attr($scroll_down_theme); ?>" data-content-theme="<?php echo esc_attr($content_theme); ?>" data-scroll-down-theme="<?php echo esc_attr($scroll_down_theme); ?>">
                    <div class="v-slider__bg-overlay"></div>

                    <picture>
                        <source media="(min-width: 1194px)" srcset="<?php echo esc_url($image_desktop); ?>">
                        <source media="(min-width: 768px)" srcset="<?php echo esc_url($image_tablet); ?>">
                        <source media="(max-width: 767px)" srcset="<?php echo esc_url($image_mobile); ?>">
                        <img class="v-slider__image" src="<?php echo esc_url($image_desktop); ?>" alt="<?php echo esc_attr($slide['title']); ?>">
                    </picture>

                    <div class="v-slider__content container">
                        <div class="v-slider__text-wrapper">
                            <div class="v-slider__pagination-slot"></div>
                            <h2 class="v-slider__title"><?php echo wp_kses_post($slide['title']); ?></h2>

                            <?php if (!empty($slide['description'])) : ?>
                                <p class="v-slider__description"><?php echo esc_html($slide['description']); ?></p>
                            <?php endif; ?>

                            <?php
                            $has_primary = !empty($slide['button_primary_text']) && (!empty($slide['button_primary_link']) || !empty($slide['button_primary_modal']));
                            $secondary_resolved_link = '';
                            if (!empty($slide['button_secondary_template'])) {
                                $secondary_resolved_link = $resolve_template_url((string) $slide['button_secondary_template']);
                            }
                            $secondary_final_link = !empty($slide['button_secondary_link']) ? $slide['button_secondary_link'] : $secondary_resolved_link;
                            $has_secondary = !empty($slide['button_secondary_text']) && $secondary_final_link !== '';
                            ?>

                            <?php if ($has_primary || $has_secondary) : ?>
                                <div class="v-slider__buttons swiper-no-swiping">
                                    <?php if ($has_primary) : ?>
                                        <?php
                                        $primary_attrs = '';
                                        $primary_style_attr = '';
                                        if (!empty($slide['button_primary_modal'])) {
                                            $primary_attrs .= ' data-com14-open';
                                            if (!empty($slide['button_primary_modal_target'])) {
                                                $primary_attrs .= ' data-com14-target="' . esc_attr($slide['button_primary_modal_target']) . '"';
                                            }

                                            $primary_file_target = '';
                                            if (!empty($slide['button_primary_file_target'])) {
                                                $primary_file_target = (string) $slide['button_primary_file_target'];
                                            } elseif (!empty($slide['button_primary_pdf'])) {
                                                $primary_file_target = (string) $slide['button_primary_pdf'];
                                            }

                                            if ($primary_file_target !== '') {
                                                $primary_attrs .= ' data-com14-file-target="' . esc_attr($primary_file_target) . '"';
                                            }
                                        }

                                        $primary_href = !empty($slide['button_primary_link']) ? $slide['button_primary_link'] : '#';
                                        $primary_bg_color = isset($slide['button_primary_bg_color']) ? trim((string) $slide['button_primary_bg_color']) : '';
                                        $primary_bg_color_hover = isset($slide['button_primary_bg_color_hover']) ? trim((string) $slide['button_primary_bg_color_hover']) : '';

                                        if ($primary_bg_color !== '') {
                                            $hover_val = $primary_bg_color_hover !== '' ? $primary_bg_color_hover : $primary_bg_color;
                                            $primary_style_attr = ' style="--v-slider-primary-btn-bg:' . esc_attr($primary_bg_color) . ';--v-slider-primary-btn-hover-bg:' . esc_attr($hover_val) . ';--v-slider-primary-btn-color:#FFFFFF;"';
                                        } elseif ($primary_bg_color_hover !== '') {
                                            $primary_style_attr = ' style="--v-slider-primary-btn-hover-bg:' . esc_attr($primary_bg_color_hover) . ';"';
                                        }
                                        ?>
                                        <a href="<?php echo esc_url($primary_href); ?>" class="btn v-slider__button-primary btn--lima swiper-no-swiping"<?php echo $primary_style_attr; ?><?php echo $primary_attrs; ?>>
                                            <?php echo esc_html($slide['button_primary_text']); ?>
                                        </a>
                                    <?php endif; ?>

                                    <?php if ($has_secondary) :
                                        $secondary_text_color_hover = isset($slide['button_secondary_text_color_hover']) ? trim((string) $slide['button_secondary_text_color_hover']) : '';
                                        $secondary_style_attr = $secondary_text_color_hover !== '' ? ' style="--v-slider-secondary-btn-hover-color:' . esc_attr($secondary_text_color_hover) . ';"' : '';
                                    ?>
                                        <a href="<?php echo esc_url($secondary_final_link); ?>" class="btn v-slider__button-secondary btn--blur swiper-no-swiping"<?php echo $secondary_style_attr; ?>>
                                            <?php echo esc_html($slide['button_secondary_text']); ?>
                                            <svg width="17" height="12" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                                <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            </svg>
                                        </a>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        </div>

                        <div class="v-slider__scroll-down js-scroll-down">
                            <span class="v-slider__scroll-down-text"><?php echo esc_html($slide['scroll_down_text'] ?? 'scroll down'); ?></span>
                            <span class="v-slider__scroll-down-icon">
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/icons/arrow-scroll-icon.svg" alt="Scroll down">
                            </span>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="v-slider__pagination"></div>
    </div>
</section>
