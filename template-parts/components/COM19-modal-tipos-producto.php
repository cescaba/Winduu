<?php
/**
 * Tarjeta de tipos de producto (misma base visual de detalle tecnico).
 *
 * @param string $args['title']      Titulo principal.
 * @param string $args['subtitle']   Subtitulo opcional.
 * @param array  $args['items']      Filas: ['label' => '', 'value' => ''].
 * @param string $args['class_name'] Clase extra opcional en el contenedor.
 */

$title = isset($args['title']) ? (string) $args['title'] : '';
$subtitle = isset($args['subtitle']) ? (string) $args['subtitle'] : '';
$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];
$class_name = isset($args['class_name']) ? trim((string) $args['class_name']) : '';
$data_index = isset($args['data_index']) ? (int) $args['data_index'] : null;

$component_class = 'COM19-modal-tipos-producto';
if ($class_name !== '') {
    $component_class .= ' ' . $class_name;
}

$normalized_items = [];
foreach ($items as $item) {
    if (!is_array($item)) {
        continue;
    }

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

$has_header = ($title !== '' || $subtitle !== '');
?>

<section class="<?php echo esc_attr($component_class); ?>"<?php if ($data_index !== null): ?> data-index="<?php echo esc_attr((string) $data_index); ?>"<?php endif; ?>>
    <div class="COM19-modal-tipos-producto__card">
        <?php if ($has_header) : ?>
            <header class="COM19-modal-tipos-producto__header">
                <?php if ($title !== '') : ?>
                    <h2 class="COM19-modal-tipos-producto__title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if ($subtitle !== '') : ?>
                    <p class="COM19-modal-tipos-producto__subtitle"><?php echo esc_html($subtitle); ?></p>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <?php if (!empty($normalized_items)) : ?>
            <div class="COM19-modal-tipos-producto__body">
                <?php foreach ($normalized_items as $item) : ?>
                    <div class="COM19-modal-tipos-producto__row">
                        <?php if ($item['label'] !== '') : ?>
                            <span class="COM19-modal-tipos-producto__label"><?php echo esc_html($item['label']); ?></span>
                        <?php endif; ?>

                        <?php if ($item['value'] !== '') : ?>
                            <span class="COM19-modal-tipos-producto__value"><?php echo esc_html($item['value']); ?></span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
