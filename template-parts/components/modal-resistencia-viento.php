<?php
/**
 * Componente: Modal Resistencia Viento
 *
 * Mantiene el comportamiento base de modal-prestaciones (overlay, cierre, scrolles),
 * pero añade encabezados enriquecidos y celdas con estilos específicos.
 *
 * @param string       $args['id']                       ID del modal (requerido)
 * @param string       $args['title']                    Título del modal
 * @param string       $args['description']              Descripción del modal
 * @param string       $args['modal_width']              Ancho del modal (opcional)
 * @param string       $args['modal_height']             Alto del modal (opcional)
 * @param int          $args['active_column']            Columna activa (1-based)
 * @param array|string $args['table_columns_desktop']    Template columnas desktop
 * @param array|string $args['table_columns_compact']    Template columnas compact
 * @param string       $args['table_min_width_compact']  Min-width compact
 * @param bool         $args['table_fill_height']        Si es true, la tabla ocupa el alto disponible (opcional, default true)
 * @param bool         $args['row_interactive']          Permite cambiar fila activa al hacer click (opcional)
 * @param array        $args['columns']                  [{title, subtitle, chip}]
 * @param array        $args['rows']                     [{cells:[{type,text,class}], active}]
 */

$modal_id = isset($args['id']) ? trim((string) $args['id']) : '';
$title = isset($args['title']) ? (string) $args['title'] : '';
$description = isset($args['description']) ? (string) $args['description'] : '';
$modal_width = isset($args['modal_width']) ? trim((string) $args['modal_width']) : '1448px';
$modal_height = isset($args['modal_height']) ? trim((string) $args['modal_height']) : '885px';
$active_column = isset($args['active_column']) ? (int) $args['active_column'] : 6;
$active_column = $active_column > 0 ? $active_column : 0;
$columns = isset($args['columns']) && is_array($args['columns']) ? $args['columns'] : [];
$rows = isset($args['rows']) && is_array($args['rows']) ? $args['rows'] : [];
$table_fill_height = !array_key_exists('table_fill_height', $args) || !empty($args['table_fill_height']);
$row_interactive = !empty($args['row_interactive']);
$columns_count = !empty($columns) ? count($columns) : 8;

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

$default_cols_desktop = '112px 110px 170px 122px 122px 122px 174px 174px';
$default_cols_compact = '96px 88px 138px 100px 100px 100px 142px 142px';
$default_min_width_compact = '1074px';

$table_columns_desktop = $column_template_resolver(
    isset($args['table_columns_desktop']) ? $args['table_columns_desktop'] : null,
    $default_cols_desktop
);
$table_columns_compact = $column_template_resolver(
    isset($args['table_columns_compact']) ? $args['table_columns_compact'] : null,
    $default_cols_compact
);
$table_min_width_compact = isset($args['table_min_width_compact']) && trim((string) $args['table_min_width_compact']) !== ''
    ? trim((string) $args['table_min_width_compact'])
    : $default_min_width_compact;

$dialog_style_attr = ' style="' . esc_attr(implode('; ', [
    '--modal-prestaciones-width: ' . $modal_width,
    '--modal-prestaciones-height: ' . $modal_height,
])) . '"';

$table_style_attr = ' style="' . esc_attr(implode('; ', [
    '--modal-prestaciones-cols: ' . $table_columns_desktop,
    '--modal-prestaciones-cols-compact: ' . $table_columns_compact,
    '--modal-prestaciones-min-width-compact: ' . $table_min_width_compact,
])) . '"';

if ($modal_id === '') {
    return;
}

$modal_classes = [
    'modal-prestaciones',
    'modal-prestaciones--flush-right',
    'modal-prestaciones--desktop-carrusel',
    'modal-resistencia-viento',
];

if (!$table_fill_height) {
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
                                    $col_chip = isset($column['chip']) ? (string) $column['chip'] : '';
                                    ?>
                                    <th>
                                        <div class="modal-resistencia-viento__th-main">
                                            <?php if ($col_title !== '') : ?>
                                                <span class="modal-prestaciones__th-title"><?php echo esc_html($col_title); ?></span>
                                            <?php endif; ?>
                                            <?php if ($col_chip !== '') : ?>
                                                <span class="modal-resistencia-viento__chip"><?php echo esc_html($col_chip); ?></span>
                                            <?php endif; ?>
                                        </div>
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
                                $is_active = !empty($row['active']);
                                $row_cells = isset($row['cells']) && is_array($row['cells']) ? array_values($row['cells']) : [];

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
                                        $cell_extra_class = '';
                                        $is_active_column_cell = $active_column > 0 && ($cell_index + 1) === $active_column;

                                        if (is_array($cell)) {
                                            $cell_type = isset($cell['type']) ? trim((string) $cell['type']) : 'text';
                                            $cell_text = isset($cell['text']) ? (string) $cell['text'] : '';
                                            $cell_extra_class = isset($cell['class']) ? trim((string) $cell['class']) : '';
                                        } else {
                                            $cell_text = (string) $cell;
                                        }

                                        $cell_text = $cell_text !== '' ? $cell_text : '-';
                                        $td_classes = [];
                                        if ($is_active_column_cell) {
                                            $td_classes[] = 'is-active-column';
                                        }
                                        if ($cell_extra_class !== '') {
                                            $td_classes[] = $cell_extra_class;
                                        }
                                        $td_class_attr = !empty($td_classes) ? ' class="' . esc_attr(implode(' ', $td_classes)) . '"' : '';
                                        ?>
                                        <td<?php echo $td_class_attr; ?>>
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
            </div>
        </div>
    </div>
</div>
