<?php
/**
 * Componente: Modal Prestaciones
 *
 * @param string       $args['id']                       ID del modal (requerido para abrir desde COM17)
 * @param string       $args['title']                    Título del modal
 * @param string       $args['description']              Descripción del modal
 * @param string       $args['modal_width']              Ancho del modal (opcional, ej: 1448px)
 * @param string       $args['modal_height']             Alto del modal (opcional, ej: 885px)
 * @param array        $args['columns']                  Columnas de tabla: [{title, subtitle}]
 * @param array|string $args['table_columns_desktop']    Template desktop de columnas (opcional)
 * @param array|string $args['table_columns_compact']    Template tablet/mobile de columnas (opcional)
 * @param string       $args['table_min_width_compact']  Min-width tablet/mobile de tabla (opcional)
 * @param bool         $args['table_scroll_body']        Compatibilidad legacy. El scroll vertical ahora es del contenido del modal (opcional)
 * @param bool         $args['table_flush_right']        Modo tabla full-width tipo carrusel con alineación inicial al header (opcional)
 * @param bool         $args['table_desktop_carousel_1500'] Activa modo carrusel desktop a <=1500px (opcional)
 * @param bool         $args['table_fill_height']        Si es true, la tabla ocupa el alto disponible del modal (opcional, default true)
 * @param bool         $args['row_interactive']          Permite cambiar fila activa al hacer click (opcional)
 * @param int          $args['active_column']             Columna a resaltar en fila activa (1-based, opcional, default 2)
 * @param array        $args['rows']                     Filas de tabla:
 *                                                       - `cells` (opcional) arreglo por celda:
 *                                                         [{type: text|note|pill|empty, text}]
 *                                                       - `active` (opcional, bool)
 *                                                       Compatibilidad anterior:
 *                                                       - note
 *                                                       - class_value
 *                                                       - pressure
 *                                                       - flow
 */

$modal_id = isset($args['id']) ? trim((string) $args['id']) : '';
$title = isset($args['title']) ? (string) $args['title'] : '';
$description = isset($args['description']) ? (string) $args['description'] : '';
$modal_width = isset($args['modal_width']) ? trim((string) $args['modal_width']) : '';
$modal_height = isset($args['modal_height']) ? trim((string) $args['modal_height']) : '';
$columns = isset($args['columns']) && is_array($args['columns']) ? $args['columns'] : [];
$rows = isset($args['rows']) && is_array($args['rows']) ? $args['rows'] : [];
$table_scroll_body = !empty($args['table_scroll_body']);
$table_flush_right = !empty($args['table_flush_right']);
$table_desktop_carousel_1500 = !empty($args['table_desktop_carousel_1500']);
$table_fill_height = array_key_exists('table_fill_height', $args) ? !empty($args['table_fill_height']) : true;
$row_interactive = !empty($args['row_interactive']);
$active_column = isset($args['active_column']) ? (int) $args['active_column'] : 2;
$active_column = $active_column > 0 ? $active_column : 0;
$columns_count = !empty($columns) ? count($columns) : 4;

$column_template_resolver = static function ($value, $fallback) {
    if (is_array($value) && !empty($value)) {
        return trim(implode(' ', array_map(static function ($item) {
            return trim((string) $item);
        }, $value)));
    }

    if (is_string($value) && trim($value) !== '') {
        return trim($value);
    }

    return $fallback;
};

$default_table_columns_desktop = $columns_count === 4
    ? '139px 97px 142px 328px'
    : 'repeat(' . $columns_count . ', minmax(0, 1fr))';
$default_table_columns_compact = $columns_count === 4
    ? '143px 65px 114px 312px'
    : 'repeat(' . $columns_count . ', minmax(0, 1fr))';
$default_table_min_width_compact = $columns_count === 4 ? '734px' : '100%';

$table_columns_desktop = $column_template_resolver(
    isset($args['table_columns_desktop']) ? $args['table_columns_desktop'] : null,
    $default_table_columns_desktop
);
$table_columns_compact = $column_template_resolver(
    isset($args['table_columns_compact']) ? $args['table_columns_compact'] : null,
    $default_table_columns_compact
);
$table_min_width_compact = isset($args['table_min_width_compact']) && trim((string) $args['table_min_width_compact']) !== ''
    ? trim((string) $args['table_min_width_compact'])
    : $default_table_min_width_compact;

$dialog_styles = [];
if ($modal_width !== '') {
    $dialog_styles[] = '--modal-prestaciones-width: ' . $modal_width;
}
if ($modal_height !== '') {
    $dialog_styles[] = '--modal-prestaciones-height: ' . $modal_height;
}
$dialog_style_attr = !empty($dialog_styles) ? ' style="' . esc_attr(implode('; ', $dialog_styles)) . '"' : '';

$table_styles = [
    '--modal-prestaciones-cols: ' . $table_columns_desktop,
    '--modal-prestaciones-cols-compact: ' . $table_columns_compact,
    '--modal-prestaciones-min-width-compact: ' . $table_min_width_compact,
];
$table_style_attr = ' style="' . esc_attr(implode('; ', $table_styles)) . '"';

if ($modal_id === '') {
    return;
}

$modal_classes = ['modal-prestaciones'];
if ($table_scroll_body) {
    $modal_classes[] = 'modal-prestaciones--scroll-body';
}
if ($table_flush_right) {
    $modal_classes[] = 'modal-prestaciones--flush-right';
}
if ($table_desktop_carousel_1500) {
    $modal_classes[] = 'modal-prestaciones--desktop-carrusel-1500';
}
$force_auto_height = isset($args['force_table_auto_height']) && $args['force_table_auto_height'];
if (!$table_fill_height || $force_auto_height) {
    $modal_classes[] = 'modal-prestaciones--table-auto-height';
}
$modal_class_attr = implode(' ', $modal_classes);
?>

<div id="<?php echo esc_attr($modal_id); ?>" class="<?php echo esc_attr($modal_class_attr); ?>" aria-hidden="true" data-row-interactive="<?php echo $row_interactive ? '1' : '0'; ?>">
    <div class="modal-prestaciones__overlay" data-modal-prestaciones-close></div>

    <div class="modal-prestaciones__dialog" role="dialog" aria-modal="true" aria-labelledby="<?php echo esc_attr($modal_id); ?>-title"<?php echo $dialog_style_attr; ?>>
        <button type="button" class="modal-prestaciones__close" aria-label="Cerrar" data-modal-prestaciones-close>
            <svg width="13" height="13" viewBox="0 0 19 19" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                <path d="M18 1L1 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
                <path d="M1 1L18 18" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round" />
            </svg>
        </button>

        <div class="modal-prestaciones__content">
            <?php if ($title !== '' || $description !== '') : ?>
                <header class="modal-prestaciones__header">
                    <?php if ($title !== '') : ?>
                        <h2 id="<?php echo esc_attr($modal_id); ?>-title" class="modal-prestaciones__title"><?php echo esc_html($title); ?></h2>
                    <?php endif; ?>
                    <?php if ($description !== '') : ?>
                        <p class="modal-prestaciones__description"><?php echo esc_html($description); ?></p>
                    <?php endif; ?>
                </header>
            <?php endif; ?>

            <div class="modal-prestaciones__table-wrap">
                <table class="modal-prestaciones__table"<?php echo $table_style_attr; ?>>
                    <?php if (!empty($columns)) : ?>
                        <thead>
                            <tr>
                                <?php foreach ($columns as $column) :
                                    $col_title = isset($column['title']) ? (string) $column['title'] : '';
                                    $col_subtitle = isset($column['subtitle']) ? (string) $column['subtitle'] : '';
                                    ?>
                                    <th>
                                        <?php if ($col_title !== '') : ?>
                                            <span class="modal-prestaciones__th-title"><?php echo esc_html($col_title); ?></span>
                                        <?php endif; ?>
                                        <?php if ($col_subtitle !== '') : ?>
                                            <span class="modal-prestaciones__th-subtitle"><?php echo esc_html($col_subtitle); ?></span>
                                        <?php endif; ?>
                                    </th>
                                <?php endforeach; ?>
                            </tr>
                        </thead>
                    <?php endif; ?>

                    <?php if (!empty($rows)) : ?>
                        <tbody>
                            <?php foreach ($rows as $index => $row) :
                                $note = isset($row['note']) ? (string) $row['note'] : '';
                                $class_value = isset($row['class_value']) ? (string) $row['class_value'] : '';
                                $pressure = isset($row['pressure']) ? (string) $row['pressure'] : '';
                                $flow = isset($row['flow']) ? (string) $row['flow'] : '';
                                $is_active = !empty($row['active']);
                                $row_cells = [];

                                if (isset($row['cells']) && is_array($row['cells']) && !empty($row['cells'])) {
                                    $row_cells = array_values($row['cells']);
                                } else {
                                    $row_cells = [
                                        [
                                            'type' => $note !== '' ? 'note' : 'empty',
                                            'text' => $note !== '' ? $note : '-',
                                        ],
                                        [
                                            'type' => 'pill',
                                            'text' => $class_value !== '' ? $class_value : '-',
                                        ],
                                        [
                                            'type' => 'text',
                                            'text' => $pressure !== '' ? $pressure : '-',
                                        ],
                                        [
                                            'type' => 'text',
                                            'text' => $flow !== '' ? $flow : '-',
                                        ],
                                    ];
                                }

                                if ($columns_count > 0) {
                                    if (count($row_cells) < $columns_count) {
                                        $row_cells = array_pad($row_cells, $columns_count, ['type' => 'empty', 'text' => '-']);
                                    } elseif (count($row_cells) > $columns_count) {
                                        $row_cells = array_slice($row_cells, 0, $columns_count);
                                    }
                                }
                                ?>
                                <tr class="modal-prestaciones__row js-modal-prestaciones-row<?php echo $is_active ? ' is-active' : ''; ?>"
                                    data-row-index="<?php echo esc_attr((string) $index); ?>"
                                    tabindex="0">
                                    <?php foreach ($row_cells as $cell_index => $cell) :
                                        $cell_type = 'text';
                                        $cell_text = '';
                                        $is_active_column_cell = $active_column > 0 && ($cell_index + 1) === $active_column;

                                        if (is_array($cell)) {
                                            $cell_type = isset($cell['type']) ? trim((string) $cell['type']) : 'text';
                                            $cell_text = isset($cell['text']) ? (string) $cell['text'] : '';
                                        } else {
                                            $cell_text = (string) $cell;
                                        }

                                        $cell_text = $cell_text !== '' ? $cell_text : '-';
                                        ?>
                                        <td<?php echo $is_active_column_cell ? ' class="is-active-column"' : ''; ?>>
                                            <?php if ($cell_type === 'note') : ?>
                                                <span class="modal-prestaciones__note"><?php echo esc_html($cell_text); ?></span>
                                            <?php elseif ($cell_type === 'pill') : ?>
                                                <span class="modal-prestaciones__class-value"><?php echo esc_html($cell_text); ?></span>
                                            <?php elseif ($cell_type === 'empty') : ?>
                                                <span class="modal-prestaciones__empty"><?php echo esc_html($cell_text); ?></span>
                                            <?php else : ?>
                                                <span class="modal-prestaciones__cell-text"><?php echo esc_html($cell_text); ?></span>
                                            <?php endif; ?>
                                        </td>
                                    <?php endforeach; ?>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    <?php endif; ?>
                                </table>
                                <?php if (!empty($args['extra_table_padding_bottom'])): ?>
                                    <div class="modal-prestaciones__table-spacer" style="height:<?php echo esc_attr($args['extra_table_padding_bottom']); ?>;"></div>
                                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
