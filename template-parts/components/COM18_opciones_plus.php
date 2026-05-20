<?php
/**
 * Componente: COM18 - Opciones Plus
 *
 * @param string $args['title']         Titulo principal
 * @param string $args['description']   Texto introductorio
 * @param array  $args['items']         Tarjetas [{title, excerpt, details, tech_values}]
 *                                      tech_values: [['label' => '', 'value' => ''], ...]
 * @param string $args['com19_title']   Título de la sección de detalles técnicos (opcional)
 * @param int    $args['active_index']  Tarjeta activa inicial (1-based, opcional)
 * @param string $args['header_theme']  Tema de header (opcional)
 */

$title = isset($args['title']) ? (string) $args['title'] : '';
$description = isset($args['description']) ? (string) $args['description'] : '';
$items = isset($args['items']) && is_array($args['items']) ? array_values($args['items']) : [];
$active_index = isset($args['active_index']) ? (int) $args['active_index'] : 0;
$header_theme = isset($args['header_theme']) ? (string) $args['header_theme'] : 'light';
$com19_title = isset($args['com19_title']) ? (string) $args['com19_title'] : '';
$items_count = count($items);

if ($items_count === 0) {
    return;
}

$active_zero_based = $active_index > 0 ? ($active_index - 1) : -1;
if ($active_zero_based >= $items_count) {
    $active_zero_based = -1;
}

// Detectar si algún item tiene tech_values
$has_tech_values = false;
foreach ($items as $item) {
    if (!empty($item['tech_values']) && is_array($item['tech_values'])) {
        $has_tech_values = true;
        break;
    }
}

// Clase modificadora del grid COM19 según número de items
$com19_section_class = 'COM19-modal-tipos-producto-section';
if ($items_count === 3) {
    $com19_section_class .= ' COM19-modal-tipos-producto-section--three-cols';
}
?>

<section class="COM18_opciones_plus" data-header-theme="<?php echo esc_attr($header_theme); ?>">
    <div class="container">
        <?php if ($title !== '' || $description !== ''): ?>
            <header class="COM18_opciones_plus__header">
                <?php if ($title !== ''): ?>
                    <h2 class="COM18_opciones_plus__title"><?php echo esc_html($title); ?></h2>
                <?php endif; ?>

                <?php if ($description !== ''): ?>
                    <p class="COM18_opciones_plus__description"><?php echo esc_html($description); ?></p>
                <?php endif; ?>
            </header>
        <?php endif; ?>

        <div class="COM18_opciones_plus__cards js-com18-opciones-plus"
            data-cards-count="<?php echo esc_attr((string) $items_count); ?>"
            data-active-index="<?php echo esc_attr((string) $active_zero_based); ?>">
            <?php foreach ($items as $index => $item):
                $item_title = isset($item['title']) ? (string) $item['title'] : '';
                $item_excerpt = isset($item['excerpt']) ? (string) $item['excerpt'] : '';
                $item_details = isset($item['details']) ? (string) $item['details'] : '';
                $is_active = $index === $active_zero_based;

                if ($item_title === '' && $item_excerpt === '' && $item_details === '') {
                    continue;
                }
                ?>
                <article
                    class="COM18_opciones_plus__item js-com18-opciones-item<?php echo $is_active ? ' is-active' : ''; ?>"
                    data-index="<?php echo esc_attr((string) $index); ?>">
                    <button class="COM18_opciones_plus__card js-com18-opciones-trigger" type="button"
                        aria-expanded="<?php echo $is_active ? 'true' : 'false'; ?>">
                        <div class="COM18_opciones_plus__top">
                            <?php if ($item_title !== ''): ?>
                                <h3 class="COM18_opciones_plus__item-title"><?php echo esc_html($item_title); ?></h3>
                            <?php endif; ?>

                            <span class="COM18_opciones_plus__icon" aria-hidden="true">
                                <svg class="icon-plus" width="19" height="19" viewBox="0 0 33 33"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path d="M16.084 0.75V31.4167" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="square" stroke-linejoin="round" />

                                    <path d="M0.75 16.083H31.4167" stroke="currentColor" stroke-width="1.5"
                                        stroke-linecap="square" stroke-linejoin="round" />
                                </svg>

                            </span>
                        </div>

                        <?php if ($item_excerpt !== ''): ?>
                            <p class="COM18_opciones_plus__excerpt"><?php echo esc_html($item_excerpt); ?></p>
                        <?php endif; ?>

                        <?php if ($item_details !== ''): ?>
                            <p class="COM18_opciones_plus__details"><?php echo esc_html($item_details); ?></p>
                        <?php endif; ?>
                    </button>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php if ($has_tech_values): ?>
<section class="<?php echo esc_attr($com19_section_class); ?>" data-header-theme="<?php echo esc_attr($header_theme); ?>">
    <div class="container">
        <?php if ($com19_title !== ''): ?>
            <h2 class="COM19-modal-tipos-producto-section__title"><?php echo esc_html($com19_title); ?></h2>
        <?php endif; ?>

        <div class="COM19-modal-tipos-producto-section__grid">
            <?php foreach ($items as $index => $item):
                $tech_values = isset($item['tech_values']) && is_array($item['tech_values']) ? $item['tech_values'] : [];
                $item_title = isset($item['title']) ? (string) $item['title'] : '';
                $is_active = $index === $active_zero_based;
            ?>
                <?php
                get_template_part('template-parts/components/COM19-modal-tipos-producto', null, [
                    'title'      => $item_title,
                    'items'      => $tech_values,
                    'class_name' => 'js-com18-com19-card' . ($is_active ? ' is-active' : ''),
                    'data_index' => $index,
                ]);
                ?>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<?php endif; ?>
