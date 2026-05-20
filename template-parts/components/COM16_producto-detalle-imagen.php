<?php
/**
 * Componente: COM16 - Producto Detalle Imagen
 *
 * @param string $args['title'] Título principal
 * @param array  $args['views'] Vistas en tabs:
 * [
 *   [
 *     'id' => 'exterior', // opcional
 *     'label' => 'Exterior',
 *     'image' => 'https://...',
 *     'image_mobile' => 'https://...', // opcional
 *     'points' => [
 *       [
 *         'number' => 1,
 *         'x' => 40, // porcentaje
 *         'y' => 55, // porcentaje
 *         'x_mobile' => 45, // porcentaje opcional
 *         'y_mobile' => 62, // porcentaje opcional
 *         'title' => 'Título detalle',
 *         'description' => 'Descripción...',
 *         'zoom_image' => 'https://...'
 *       ]
 *     ]
 *   ]
 * ]
 * @param string $args['default_view'] ID de vista inicial (opcional)
 * @param int    $args['mobile_breakpoint'] Breakpoint para imagen/puntos móvil (default 768)
 */

$title = isset($args['title']) ? (string) $args['title'] : '';
$views_raw = isset($args['views']) && is_array($args['views']) ? $args['views'] : [];
$default_view = isset($args['default_view']) ? (string) $args['default_view'] : '';
$mobile_breakpoint = isset($args['mobile_breakpoint']) ? (int) $args['mobile_breakpoint'] : 768;

if ($mobile_breakpoint <= 0) {
    $mobile_breakpoint = 768;
}

if (empty($views_raw)) {
    return;
}

$used_view_ids = [];
$views = [];

foreach ($views_raw as $view_index => $view_raw) {
    if (!is_array($view_raw)) {
        continue;
    }

    $label = isset($view_raw['label']) ? trim((string) $view_raw['label']) : '';
    $image = isset($view_raw['image']) ? trim((string) $view_raw['image']) : '';
    $image_mobile = isset($view_raw['image_mobile']) ? trim((string) $view_raw['image_mobile']) : '';

    if ($label === '' || $image === '') {
        continue;
    }

    if ($image_mobile === '') {
        $image_mobile = $image;
    }

    $source_id = isset($view_raw['id']) ? (string) $view_raw['id'] : $label;
    $view_id = sanitize_title($source_id);
    if ($view_id === '') {
        $view_id = 'vista-' . ($view_index + 1);
    }
    if (in_array($view_id, $used_view_ids, true)) {
        $view_id .= '-' . ($view_index + 1);
    }
    $used_view_ids[] = $view_id;

    $points_raw = isset($view_raw['points']) && is_array($view_raw['points']) ? $view_raw['points'] : [];
    $points = [];

    foreach ($points_raw as $point_index => $point_raw) {
        if (!is_array($point_raw)) {
            continue;
        }

        $point_number = isset($point_raw['number']) ? (string) $point_raw['number'] : (string) ($point_index + 1);
        $point_x = isset($point_raw['x']) ? (float) $point_raw['x'] : 50.0;
        $point_y = isset($point_raw['y']) ? (float) $point_raw['y'] : 50.0;
        $point_x_mobile = isset($point_raw['x_mobile']) ? (float) $point_raw['x_mobile'] : $point_x;
        $point_y_mobile = isset($point_raw['y_mobile']) ? (float) $point_raw['y_mobile'] : $point_y;
        $point_title = isset($point_raw['title']) ? trim((string) $point_raw['title']) : '';
        $point_description = isset($point_raw['description']) ? trim((string) $point_raw['description']) : '';
        $point_zoom = isset($point_raw['zoom_image']) ? trim((string) $point_raw['zoom_image']) : '';

        $point_x = max(0, min(100, $point_x));
        $point_y = max(0, min(100, $point_y));
        $point_x_mobile = max(0, min(100, $point_x_mobile));
        $point_y_mobile = max(0, min(100, $point_y_mobile));

        $points[] = [
            'key' => (string) $point_index,
            'number' => $point_number,
            'x' => $point_x,
            'y' => $point_y,
            'x_mobile' => $point_x_mobile,
            'y_mobile' => $point_y_mobile,
            'title' => $point_title,
            'description' => $point_description,
            'zoom_image' => $point_zoom,
        ];
    }

    $views[] = [
        'id' => $view_id,
        'label' => $label,
        'image' => $image,
        'image_mobile' => $image_mobile,
        'points' => $points,
    ];
}

if (empty($views)) {
    return;
}

$active_view_id = $views[0]['id'];
if ($default_view !== '') {
    foreach ($views as $view_item) {
        if ($view_item['id'] === $default_view) {
            $active_view_id = $view_item['id'];
            break;
        }
    }
}

$active_point = null;
foreach ($views as $view_item) {
    if ($view_item['id'] === $active_view_id && !empty($view_item['points'])) {
        $active_point = $view_item['points'][0];
        break;
    }
}

if ($active_point === null) {
    foreach ($views as $view_item) {
        if (!empty($view_item['points'])) {
            $active_point = $view_item['points'][0];
            $active_view_id = $view_item['id'];
            break;
        }
    }
}

$component_id = wp_unique_id('com16-');
$active_point_key = $active_point['key'] ?? '';
?>

<section data-header-theme="dark"
    class="COM16-producto-detalle-imagen js-com16"
    id="<?php echo esc_attr($component_id); ?>"
    data-mobile-breakpoint="<?php echo esc_attr((string) $mobile_breakpoint); ?>">
    <div class="container">
        <?php if ($title !== '') : ?>
            <header class="COM16-producto-detalle-imagen__header">
                <h2 class="COM16-producto-detalle-imagen__title"><?php echo esc_html($title); ?></h2>
            </header>
        <?php endif; ?>

        <div class="COM16-producto-detalle-imagen__layout">
            <div class="COM16-producto-detalle-imagen__visual">
                <?php foreach ($views as $view) :
                    $is_active_view = $view['id'] === $active_view_id;
                    ?>
                    <div class="COM16-producto-detalle-imagen__scene js-com16-scene<?php echo $is_active_view ? ' is-active' : ''; ?>"
                        data-tab-id="<?php echo esc_attr($view['id']); ?>">
                        <picture>
                            <source media="(max-width: <?php echo esc_attr((string) $mobile_breakpoint); ?>px)" srcset="<?php echo esc_url($view['image_mobile']); ?>">
                            <img class="COM16-producto-detalle-imagen__image" src="<?php echo esc_url($view['image']); ?>"
                                alt="<?php echo esc_attr($view['label']); ?>">
                        </picture>

                        <div class="COM16-producto-detalle-imagen__points-layer">
                            <?php foreach ($view['points'] as $point) :
                                $is_active_point = $is_active_view && $point['key'] === $active_point_key;
                                ?>
                                <button type="button"
                                    class="COM16-producto-detalle-imagen__point js-com16-point<?php echo $is_active_point ? ' is-active' : ''; ?>"
                                    style="left: <?php echo esc_attr($point['x']); ?>%; top: <?php echo esc_attr($point['y']); ?>%;"
                                    data-tab-id="<?php echo esc_attr($view['id']); ?>"
                                    data-point-key="<?php echo esc_attr($point['key']); ?>"
                                    data-point-x="<?php echo esc_attr($point['x']); ?>"
                                    data-point-y="<?php echo esc_attr($point['y']); ?>"
                                    data-point-mobile-x="<?php echo esc_attr($point['x_mobile']); ?>"
                                    data-point-mobile-y="<?php echo esc_attr($point['y_mobile']); ?>"
                                    data-detail-number="<?php echo esc_attr($point['number']); ?>"
                                    data-detail-title="<?php echo esc_attr($point['title']); ?>"
                                    data-detail-description="<?php echo esc_attr($point['description']); ?>"
                                    data-detail-zoom="<?php echo esc_url($point['zoom_image']); ?>"
                                    aria-label="<?php echo esc_attr($point['title'] !== '' ? $point['title'] : 'Detalle ' . $point['number']); ?>">
                                    <span><?php echo esc_html($point['number']); ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                <?php endforeach; ?>

                <div class="COM16-producto-detalle-imagen__tabs" role="tablist" aria-label="Vista del producto">
                    <?php foreach ($views as $view) :
                        $is_active_view = $view['id'] === $active_view_id;
                        ?>
                        <button type="button" role="tab"
                            class="COM16-producto-detalle-imagen__tab js-com16-tab<?php echo $is_active_view ? ' is-active' : ''; ?>"
                            data-tab-id="<?php echo esc_attr($view['id']); ?>"
                            aria-selected="<?php echo $is_active_view ? 'true' : 'false'; ?>">
                            <?php echo esc_html($view['label']); ?>
                        </button>
                    <?php endforeach; ?>
                </div>
            </div>

            <aside class="COM16-producto-detalle-imagen__details">
                <article class="COM16-producto-detalle-imagen__detail-card">
                    <div class="COM16-producto-detalle-imagen__detail-head">
                        <span class="COM16-producto-detalle-imagen__detail-number js-com16-detail-number">
                            <?php echo esc_html($active_point['number'] ?? ''); ?>
                        </span>
                        <p class="COM16-producto-detalle-imagen__detail-title js-com16-detail-title">
                            <?php echo esc_html($active_point['title'] ?? ''); ?>
                        </p>
                    </div>

                    <p class="COM16-producto-detalle-imagen__detail-description js-com16-detail-description">
                        <?php echo esc_html($active_point['description'] ?? ''); ?>
                    </p>
                </article>

                <div class="COM16-producto-detalle-imagen__zoom">
                    <img class="COM16-producto-detalle-imagen__zoom-image js-com16-detail-zoom"
                        src="<?php echo esc_url($active_point['zoom_image'] ?? ''); ?>"
                        alt="<?php echo esc_attr($active_point['title'] ?? 'Detalle ampliado'); ?>">
                </div>
            </aside>
        </div>
    </div>
</section>
