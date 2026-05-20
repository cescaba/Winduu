<?php
// modal-detalle-tecnico.php jerico
// Componente de ficha tecnica: normaliza entradas para render seguro.
$title    = $args['title'] ?? '';
$subtitle = $args['subtitle'] ?? '';
$items    = $args['items'] ?? [];

// Estado de render del bloque.
$section_classes = 'product-specs';
$has_header = !empty($title) || !empty($subtitle);

// Evita nodos de texto externos en contenedores CSS Grid.
ob_start();
?>
<section class="<?php echo esc_attr($section_classes); ?>">
    <div class="product-specs__card">
        <?php if ($has_header) : ?>
            <div class="product-specs__header">
                <?php if (!empty($title)) : ?>
                    <h2 class="product-specs__title">
                        <?php echo esc_html($title); ?>
                    </h2>
                <?php endif; ?>

                <?php if (!empty($subtitle)) : ?>
                    <p class="product-specs__subtitle">
                        <?php echo esc_html($subtitle); ?>
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>

        <!-- Render de filas tecnicas; se omiten entradas vacias -->
        <?php if (!empty($items) && is_array($items)) : ?>
            <div class="product-specs__body">
                <?php foreach ($items as $item) :
                    $label = $item['label'] ?? '';
                    $value = $item['value'] ?? '';
                    if (empty($label) && empty($value)) {
                        continue;
                    }
                ?>
                    <div class="product-specs__row">
                        <?php if (!empty($label)) : ?>
                            <span class="product-specs__label">
                                <?php echo esc_html($label); ?>
                            </span>
                        <?php endif; ?>

                        <?php if (!empty($value)) : ?>
                            <span class="product-specs__value">
                                <?php echo esc_html($value); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
<?php
echo trim(ob_get_clean());
