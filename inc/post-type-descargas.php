<?php
/**
 * Custom Post Type: Descargas
 * Registra el CPT, la taxonomía y el meta de archivo descargable.
 */

// 1. Registrar el CPT
add_action('init', 'winduu_register_cpt_descargas');
function winduu_register_cpt_descargas() {
    $labels = [
        'name'               => 'Descargas',
        'singular_name'      => 'Descarga',
        'add_new'            => 'Añadir nueva',
        'add_new_item'       => 'Añadir nueva descarga',
        'edit_item'          => 'Editar descarga',
        'new_item'           => 'Nueva descarga',
        'view_item'          => 'Ver descarga',
        'search_items'       => 'Buscar descargas',
        'not_found'          => 'No se encontraron descargas',
        'not_found_in_trash' => 'No hay descargas en la papelera',
        'menu_name'          => 'Descargas',
    ];

    register_post_type('descarga', [
        'labels'        => $labels,
        'public'        => true,
        'show_ui'       => true,
        'show_in_menu'  => true,
        'menu_icon'     => 'dashicons-download',
        'supports'      => ['title', 'editor', 'thumbnail'],
        'has_archive'   => true,
        'rewrite'       => ['slug' => 'descargas'],
        'show_in_rest'  => true,
    ]);
}

// 2. Registrar la taxonomía (categorías jerárquicas)
add_action('init', 'winduu_register_tax_descarga_categoria');
function winduu_register_tax_descarga_categoria() {
    $labels = [
        'name'              => 'Subcategorías de descargas',
        'singular_name'     => 'Subcategoría de descarga',
        'search_items'      => 'Buscar subcategorías',
        'all_items'         => 'Todas las subcategorías',
        'parent_item'       => 'Subcategoría padre',
        'parent_item_colon' => 'Subcategoría padre:',
        'edit_item'         => 'Editar subcategoría',
        'update_item'       => 'Actualizar subcategoría',
        'add_new_item'      => 'Añadir nueva subcategoría',
        'new_item_name'     => 'Nueva subcategoría',
        'menu_name'         => 'Subcategorías',
    ];

    register_taxonomy('descarga_categoria', 'descarga', [
        'labels'       => $labels,
        'hierarchical' => true,
        'public'       => true,
        'show_ui'      => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'descargas/categoria'],
    ]);
}

// 3. Registrar etiquetas propias del CPT
add_action('init', 'winduu_register_tax_descarga_etiqueta');
function winduu_register_tax_descarga_etiqueta() {
    $labels = [
        'name'                       => 'Categorías de descargas',
        'singular_name'              => 'Categoría de descarga',
        'search_items'               => 'Buscar categorías',
        'all_items'                  => 'Todas las categorías',
        'edit_item'                  => 'Editar categoría',
        'update_item'                => 'Actualizar categoría',
        'add_new_item'               => 'Añadir nueva categoría',
        'new_item_name'              => 'Nueva categoría',
        'separate_items_with_commas' => 'Separar categorías con comas',
        'add_or_remove_items'        => 'Añadir o quitar categorías',
        'choose_from_most_used'      => 'Elegir entre las más usadas',
        'menu_name'                  => 'Categorías',
    ];

    register_taxonomy('descarga_etiqueta', 'descarga', [
        'labels'       => $labels,
        'hierarchical' => false,
        'public'       => true,
        'show_ui'      => true,
        'show_in_rest' => true,
        'rewrite'      => ['slug' => 'descargas/etiqueta'],
    ]);
}

// 4. Meta box: archivo de descarga
add_action('add_meta_boxes', 'winduu_descargas_meta_box');
function winduu_descargas_meta_box() {
    add_meta_box(
        'winduu_descarga_archivo',
        'Archivo de descarga',
        'winduu_descargas_meta_box_html',
        'descarga',
        'normal',
        'high'
    );
}

function winduu_descargas_meta_box_html($post) {
    wp_nonce_field('winduu_descarga_archivo_nonce', 'winduu_descarga_archivo_nonce');
    $archivo_id  = get_post_meta($post->ID, '_descarga_archivo_id', true);
    $archivo_url = $archivo_id ? wp_get_attachment_url($archivo_id) : '';
    $archivo_name = $archivo_id ? get_the_title($archivo_id) : '';
    ?>
    <div style="display:flex;align-items:center;gap:12px;flex-wrap:wrap;">
        <input type="hidden" name="descarga_archivo_id" id="descarga_archivo_id"
               value="<?php echo esc_attr($archivo_id); ?>">

        <?php if ($archivo_url): ?>
            <a href="<?php echo esc_url($archivo_url); ?>" target="_blank">
                <?php echo esc_html($archivo_name ?: $archivo_url); ?>
            </a>
        <?php else: ?>
            <span id="descarga_archivo_label" style="color:#999;">Sin archivo seleccionado</span>
        <?php endif; ?>

        <button type="button" class="button" id="descarga_archivo_btn">
            <?php echo $archivo_id ? 'Cambiar archivo' : 'Seleccionar archivo'; ?>
        </button>

        <?php if ($archivo_id): ?>
            <button type="button" class="button" id="descarga_archivo_remove">Quitar</button>
        <?php endif; ?>
    </div>

    <script>
    jQuery(function($) {
        var frame;
        $('#descarga_archivo_btn').on('click', function(e) {
            e.preventDefault();
            if (frame) { frame.open(); return; }
            frame = wp.media({
                title: 'Seleccionar archivo de descarga',
                button: { text: 'Usar este archivo' },
                multiple: false
            });
            frame.on('select', function() {
                var att = frame.state().get('selection').first().toJSON();
                $('#descarga_archivo_id').val(att.id);
                $('#descarga_archivo_label').text(att.filename || att.url);
                $('#descarga_archivo_btn').text('Cambiar archivo');
            });
            frame.open();
        });

        $('#descarga_archivo_remove').on('click', function() {
            $('#descarga_archivo_id').val('');
            $('#descarga_archivo_label').text('Sin archivo seleccionado');
            $(this).hide();
            $('#descarga_archivo_btn').text('Seleccionar archivo');
        });
    });
    </script>
    <?php
}

// 4. Guardar el meta
add_action('save_post_descarga', 'winduu_descargas_save_meta');
function winduu_descargas_save_meta($post_id) {
    if (!isset($_POST['winduu_descarga_archivo_nonce'])) return;
    if (!wp_verify_nonce($_POST['winduu_descarga_archivo_nonce'], 'winduu_descarga_archivo_nonce')) return;
    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
    if (!current_user_can('edit_post', $post_id)) return;

    $archivo_id = isset($_POST['descarga_archivo_id']) ? absint($_POST['descarga_archivo_id']) : 0;

    if ($archivo_id) {
        update_post_meta($post_id, '_descarga_archivo_id', $archivo_id);
        update_post_meta($post_id, '_descarga_archivo_url', wp_get_attachment_url($archivo_id));
    } else {
        delete_post_meta($post_id, '_descarga_archivo_id');
        delete_post_meta($post_id, '_descarga_archivo_url');
    }
}
