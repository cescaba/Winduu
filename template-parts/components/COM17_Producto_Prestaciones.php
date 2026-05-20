<?php
/**
 * Componente: COM17 - Producto Prestaciones
 *
 * Uso:
 * get_template_part('template-parts/components/COM17_Producto_Prestaciones', null, [
 *   'title' => 'Prestaciones Standard de nuestra practicable de aluminio WVPA Pro',
 *   'intro' => 'Texto introductorio...',
 *   'header_theme' => 'light', // opcional
 *   'items' => [
 *     [
 *       'label' => 'Aislamiento térmico',
 *       'value' => '1,3 W/m²K',
 *       'description' => 'Capacidad para reducir la transferencia...',
 *       'read_more_label' => 'Ver ensayo', // opcional
 *       'modal_id' => 'ensayo-termico', // opcional, para popup futuro
 *       'read_more_link' => '#', // opcional fallback si no hay modal_id
 *     ],
 *   ],
 * ]);
 */

$title = isset($args['title']) ? (string) $args['title'] : '';
$intro = isset($args['intro']) ? (string) $args['intro'] : '';
$header_theme = isset($args['header_theme']) ? (string) $args['header_theme'] : 'light';
$items = isset($args['items']) && is_array($args['items']) ? $args['items'] : [];

if ($title === '' && $intro === '' && empty($items)) {
    return;
}
?>

<section class="COM17_Producto_Prestaciones" data-header-theme="<?php echo esc_attr($header_theme); ?>">
    <div class="container">
        <?php if ($title !== '' || $intro !== '') : ?>
            <header class="COM17_Producto_Prestaciones__header">
                <?php if ($title !== '') : ?>
                    <h2 class="COM17_Producto_Prestaciones__title"><?php echo wp_kses_post($title); ?></h2>
                <?php endif; ?>
                <?php if ($intro !== '') : ?>
                    <p class="COM17_Producto_Prestaciones__intro"><?php echo esc_html($intro); ?></p>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <?php if (!empty($items)) : ?>
            <div class="COM17_Producto_Prestaciones__grid">
                <?php foreach ($items as $item) :
                    $label = isset($item['label']) ? (string) $item['label'] : '';
                    $value = isset($item['value']) ? (string) $item['value'] : '';
                    $description = isset($item['description']) ? (string) $item['description'] : '';
                    $read_more_label = isset($item['read_more_label']) && $item['read_more_label'] !== ''
                        ? (string) $item['read_more_label']
                        : 'Ver ensayo';
                    $modal_id = isset($item['modal_id']) ? trim((string) $item['modal_id']) : '';
                    $read_more_link = isset($item['read_more_link']) ? (string) $item['read_more_link'] : '';

                    if ($label === '' && $value === '' && $description === '') {
                        continue;
                    }
                    ?>
                    <article class="COM17_Producto_Prestaciones__item">
                        <div class="COM17_Producto_Prestaciones__metric-box">
                            <?php if ($label !== '') : ?>
                                <p class="COM17_Producto_Prestaciones__metric-label"><?php echo esc_html($label); ?></p>
                            <?php endif; ?>
                            <?php if ($value !== '') : ?>
                                <p class="COM17_Producto_Prestaciones__metric-value"><?php echo esc_html($value); ?></p>
                            <?php endif; ?>
                        </div>

                        <?php if ($description !== '') : ?>
                            <p class="COM17_Producto_Prestaciones__description"><?php echo esc_html($description); ?></p>
                        <?php endif; ?>

                        <?php if ($modal_id !== '') : ?>
                            <button
                                type="button"
                                class="COM17_Producto_Prestaciones__cta"
                                data-com17-open
                                data-com17-modal-id="<?php echo esc_attr($modal_id); ?>">
                                <span><?php echo esc_html($read_more_label); ?></span>
                                <svg width="17" height="12" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                        <?php elseif ($read_more_link !== '') : ?>
                            <a class="COM17_Producto_Prestaciones__cta" href="<?php echo esc_url($read_more_link); ?>">
                                <span><?php echo esc_html($read_more_label); ?></span>
                                <svg width="17" height="12" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                    <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                    <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </a>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
