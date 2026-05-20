<?php
// Componente de ficha tecnica en dos columnas (split) con clases propias.
$title = isset($args['title']) ? (string) $args['title'] : '';
$subtitle = isset($args['subtitle']) ? (string) $args['subtitle'] : '';
$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];

$normalized_items = [];
foreach ($items as $item) {
    $label = isset($item['label']) ? (string) $item['label'] : '';
    $value = isset($item['value']) ? (string) $item['value'] : '';
    if ($label === '' && $value === '') {
        continue;
    }
    $normalized_items[] = [
        'label' => $label,
        'value' => $value,
    ];
}

$items_count = count($normalized_items);
$split_index = (int) ceil($items_count / 2);
$left_items = array_slice($normalized_items, 0, $split_index);
$right_items = array_slice($normalized_items, $split_index);
$has_header = ($title !== '' || $subtitle !== '');
?>

<section class="product-specs-split">
    <div class="product-specs-split__card">
        <?php if ($has_header) : ?>
            <div class="product-specs-split__header">
                <?php if ($title !== '') : ?>
                    <h2 class="product-specs-split__title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>
                <?php if ($subtitle !== '') : ?>
                    <p class="product-specs-split__subtitle"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <?php if ($items_count > 0) : ?>
            <div class="product-specs-split__body">
                <div class="product-specs-split__column">
                    <?php foreach ($left_items as $item) : ?>
                        <div class="product-specs-split__row">
                            <?php if ($item['label'] !== '') : ?>
                                <span class="product-specs-split__label"><?php echo esc_html($item['label']); ?></span>
                            <?php endif; ?>
                            <?php if ($item['value'] !== '') : ?>
                                <span class="product-specs-split__value"><?php echo esc_html($item['value']); ?></span>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>
                </div>

                <?php if (!empty($right_items)) : ?>
                    <div class="product-specs-split__column">
                        <?php foreach ($right_items as $item) : ?>
                            <div class="product-specs-split__row">
                                <?php if ($item['label'] !== '') : ?>
                                    <span class="product-specs-split__label"><?php echo esc_html($item['label']); ?></span>
                                <?php endif; ?>
                                <?php if ($item['value'] !== '') : ?>
                                    <span class="product-specs-split__value"><?php echo esc_html($item['value']); ?></span>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
