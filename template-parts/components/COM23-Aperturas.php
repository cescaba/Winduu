<?php
/**
 * COM23 Aperturas
 *
 * @param string $args['title']  Titulo del bloque.
 * @param string $args['id']     ID opcional del carrusel.
 * @param array  $args['items']  Tarjetas:
 *                               - title (string)
 *                               - image (string)
 *                               - image_alt (string, opcional)
 *                               - link (string, opcional)
 */

$title = isset($args['title']) ? (string) $args['title'] : 'Aperturas';
$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];
$custom_id = isset($args['id']) ? trim((string) $args['id']) : '';

$component_id = $custom_id !== '' ? $custom_id : ('com23-aperturas-' . wp_unique_id());

$normalized_items = [];
foreach ($items as $item) {
    if (!is_array($item)) {
        continue;
    }

    $item_title = isset($item['title']) ? (string) $item['title'] : '';
    $item_image = isset($item['image']) ? (string) $item['image'] : '';
    $item_alt = isset($item['image_alt']) ? (string) $item['image_alt'] : '';
    $item_link = isset($item['link']) ? (string) $item['link'] : '';

    if ($item_title === '' && $item_image === '') {
        continue;
    }

    $normalized_items[] = [
        'title' => $item_title,
        'image' => $item_image,
        'image_alt' => $item_alt,
        'link' => $item_link,
    ];
}

$items_count = count($normalized_items);
if ($items_count === 0) {
    return;
}
?>

<section class="COM23-Aperturas" data-header-theme="dark">
    <div class="container">
        <div class="COM23-Aperturas__header">
            <h2 class="COM23-Aperturas__title"><?php echo esc_html($title); ?></h2>

            <?php if ($items_count > 1) : ?>
                <div class="COM23-Aperturas__dots js-com23-dots" aria-label="Indicador de tarjetas">
                    <!-- Los dots se calculan por páginas visibles en JS -->
                </div>
            <?php endif; ?>
        </div>

        <div id="<?php echo esc_attr($component_id); ?>" class="COM23-Aperturas__carousel js-com23-aperturas">
            <button type="button" class="COM23-Aperturas__arrow COM23-Aperturas__arrow--prev js-com23-prev" aria-label="Anterior">
                <svg width="18" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M0.75 6.41602L17.4167 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M6.41667 12.0833L0.75 6.41667L6.41667 0.75" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>

            <div class="COM23-Aperturas__track js-com23-track" tabindex="0" aria-label="<?php echo esc_attr($title); ?>">
                <?php foreach ($normalized_items as $item) : ?>
                    <?php
                    $is_link = $item['link'] !== '';
                    $tag_name = $is_link ? 'a' : 'article';
                    $card_attrs = $is_link ? ' href="' . esc_url($item['link']) . '"' : '';
                    ?>
                    <<?php echo $tag_name; ?> class="COM23-Aperturas__card js-com23-card"<?php echo $card_attrs; ?>>
                        <?php if ($item['title'] !== '') : ?>
                            <h3 class="COM23-Aperturas__card-title"><?php echo esc_html($item['title']); ?></h3>
                        <?php endif; ?>

                        <div class="COM23-Aperturas__media">
                            <?php if ($item['image'] !== '') : ?>
                                <img
                                    class="COM23-Aperturas__image"
                                    src="<?php echo esc_url($item['image']); ?>"
                                    alt="<?php echo esc_attr($item['image_alt']); ?>"
                                    loading="lazy">
                            <?php else : ?>
                                <span class="COM23-Aperturas__placeholder" aria-hidden="true"></span>
                            <?php endif; ?>
                        </div>
                    </<?php echo $tag_name; ?>>
                <?php endforeach; ?>
            </div>

            <button type="button" class="COM23-Aperturas__arrow COM23-Aperturas__arrow--next js-com23-next" aria-label="Siguiente">
                <svg width="18" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                    <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                    <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </button>
        </div>
    </div>
</section>
