<?php
/**
 * COM07 - Store Slider
 * Simple slider with image, heading and segmented progress line.
 * Expects $args['slides_data'] = array of slides with keys: title, subtitle, image
 */

$slides = isset($args['slides_data']) && is_array($args['slides_data']) ? $args['slides_data'] : [
    [
        'title' => 'Asómate a tu tienda Winduu',
        'subtitle' => 'Espacios pensados para que experimentes en persona qué hace diferente a una ventana Winduu. Verás cómo trabajamos el aislamiento, la luz y la solidez',
        'image' => get_template_directory_uri() . '/assets/images/slide-tienda-1.png',
    ],
    [
        'title' => 'Explora nuestra gama completa',
        'subtitle' => 'Puedes tocar, abrir y comparar cada sistema con calma. Con explicaciones claras y el tiempo necesario para entender qué opción encaja mejor en tu casa.',
        'image' => get_template_directory_uri() . '/assets/images/slide-tienda-2.png',
    ],
    [
        'title' => 'Soluciones para cada proyecto',
        'subtitle' => 'El silencio, el peso, el cierre, el tacto. En tienda puedes comprobarlo todo por tu cuenta; no buscamos convencerte, buscamos que aprecies la diferencia de nuestras ventanas.',
        'image' => get_template_directory_uri() . '/assets/images/slide-tienda-1.png',
    ],
    [
        'title' => 'Complementos y protección solar',
        'subtitle' => 'Lorem ipsum dolor sit amet consectetur adipisicing elit. Quisquam, quod.',
        'image' => get_template_directory_uri() . '/assets/images/slide-tienda-2.png',
    ],
];

$slider_id = isset($args['slider_id']) ? (string) $args['slider_id'] : 'store-slider';

$data_slides = wp_json_encode($slides);
?>

<section class="store-slider-section" data-header-theme="dark">
    <div class="container contenedor-paddings">
        <div class="store-slider__layout">
            <div class="store-slider__panel">
                <div class="store-slider__heading">
                    <h2 class="store-slider__title"><?php echo esc_html($slides[0]['title']); ?></h2>

                    <div class="store-slider__progress" aria-hidden="true">
                        <?php foreach ($slides as $j => $s2): ?>
                            <button class="store-slider__segment" type="button" data-index="<?php echo $j; ?>">
                                <span class="store-slider__segment-fill"></span>
                            </button>
                        <?php endforeach; ?>
                    </div>

                    <div class="store-slider__subtitle-swiper swiper">
                        <div class="swiper-wrapper">
                            <?php foreach ($slides as $s): ?>
                                <div class="swiper-slide">
                                    <p class="store-slider__subtitle"><?php echo wp_kses_post($s['subtitle']); ?></p>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="store-slider__heading-buttons">
                        <button class="store-slider__btn-lima">Descubrir</button>
                        <button class="store-slider__btn-black">
                            Tiendas
                            <svg class="store-slider__btn-arrow" width="17" height="13" viewBox="0 0 17 13" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M16.2262 6.01172L0.75 6.01172" stroke="currentColor" stroke-width="1.5"
                                    stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M10.9639 0.75L16.2258 6.01191L10.9639 11.2738" stroke="currentColor"
                                    stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div class="store-slider-wrapper-relative">
                <div class="store-slider-img swiper">
                    <div class="swiper-wrapper">
                        <?php foreach ($slides as $s): ?>
                            <div class="swiper-slide">
                                <div class="store-slider__image-box">
                                    <img class="store-slider__image" src="<?php echo esc_url($s['image']); ?>" alt="">
                                    <div class="store-slider__progress store-slider__progress--image" aria-hidden="true">
                                        <?php foreach ($slides as $j => $s2): ?>
                                            <button class="store-slider__segment" type="button"
                                                data-index="<?php echo esc_attr($j); ?>">
                                                <span class="store-slider__segment-fill"></span>
                                            </button>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="store-slider__arrows">
                    <button class="store-slider__prev" type="button"><svg width="19" height="13" viewBox="0 0 19 13"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M0.750327 6.41797L17.417 6.41797" stroke="#1A1A1A" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M6.41699 12.084L0.750326 6.41732L6.41699 0.750652" stroke="#1A1A1A"
                                stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                        </svg> </button>
                    <button class="store-slider__next" type="button"> <svg width="17" height="13" viewBox="0 0 17 13"
                            fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M16.2262 6.01172L0.75 6.01172" stroke="#1A1A1A" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                            <path d="M10.9639 0.75L16.2258 6.01191L10.9639 11.2738" stroke="#1A1A1A" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round" />
                        </svg></button>
                </div>
            </div>

        </div>
    </div>
</section>