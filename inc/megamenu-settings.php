<?php
/**
 * Megamenu Settings
 *
 * Página de administración bajo Apariencia > Megamenu.
 * Permite gestionar todas las URLs, labels, textos e imágenes
 * del header sin tocar código.
 */

// ---------------------------------------------------------------------------
// Admin menu
// ---------------------------------------------------------------------------

add_action( 'admin_menu', function () {
	add_theme_page(
		'Megamenu',
		'Megamenu',
		'manage_options',
		'winduu-megamenu',
		'winduu_megamenu_render_page'
	);
} );

// ---------------------------------------------------------------------------
// Enqueue scripts
// ---------------------------------------------------------------------------

add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( $hook !== 'appearance_page_winduu-megamenu' ) {
		return;
	}

	wp_enqueue_media();

	$js_path = get_template_directory() . '/assets/js/admin/megamenu-admin.js';

	wp_enqueue_script(
		'winduu-megamenu-admin',
		get_template_directory_uri() . '/assets/js/admin/megamenu-admin.js',
		[],
		file_exists( $js_path ) ? filemtime( $js_path ) : '1.0.0',
		true
	);

	$pages      = get_pages( [ 'sort_column' => 'post_title', 'sort_order' => 'ASC', 'hierarchical' => false ] );
	$pages_data = array_map( fn( $p ) => [ 'id' => $p->ID, 'title' => $p->post_title ], $pages );

	wp_localize_script( 'winduu-megamenu-admin', 'winduuMegamenu', [
		'pages' => $pages_data,
	] );
} );

// ---------------------------------------------------------------------------
// Save
// ---------------------------------------------------------------------------

add_action( 'admin_init', function () {
	if ( ! isset( $_POST['winduu_megamenu_nonce'] ) ) {
		return;
	}
	if ( ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['winduu_megamenu_nonce'] ) ), 'winduu_megamenu_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$sections = [ 'general', 'practicables', 'correderas', 'puertas', 'complementos', 'nosotros', 'footer' ];
	foreach ( $sections as $section ) {
		$key = 'winduu_megamenu_' . $section;
		if ( isset( $_POST[ $key ] ) ) {
			update_option( $key, winduu_megamenu_sanitize( wp_unslash( $_POST[ $key ] ) ) );
		}
	}

	wp_safe_redirect( admin_url( 'themes.php?page=winduu-megamenu&saved=1' ) );
	exit;
} );

// ---------------------------------------------------------------------------
// Sanitize (recursivo)
// ---------------------------------------------------------------------------

function winduu_megamenu_sanitize( $data ) {
	if ( ! is_array( $data ) ) {
		return sanitize_textarea_field( (string) $data );
	}
	$clean = [];
	foreach ( $data as $key => $value ) {
		$clean[ $key ] = winduu_megamenu_sanitize( $value );
	}
	return $clean;
}

// ---------------------------------------------------------------------------
// Helpers de render
// ---------------------------------------------------------------------------

function winduu_mm_page_select( $name, $selected_id = 0 ) {
	$pages = get_pages( [ 'sort_column' => 'post_title', 'sort_order' => 'ASC', 'hierarchical' => false ] );
	echo '<select name="' . esc_attr( $name ) . '">';
	echo '<option value="">— Seleccionar página —</option>';
	foreach ( $pages as $page ) {
		echo '<option value="' . esc_attr( $page->ID ) . '" ' . selected( $selected_id, $page->ID, false ) . '>'
			. esc_html( $page->post_title ) . '</option>';
	}
	echo '</select>';
}

function winduu_mm_image_picker( $name, $image_id = 0 ) {
	$url = $image_id ? wp_get_attachment_image_url( intval( $image_id ), 'thumbnail' ) : '';
	?>
	<div class="mm-img-field">
		<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $image_id ); ?>" class="mm-img-id">
		<img src="<?php echo esc_url( $url ?: '' ); ?>" class="mm-img-preview"
			style="max-width:80px;display:<?php echo $url ? 'block' : 'none'; ?>;margin-bottom:4px;">
		<button type="button" class="button mm-img-upload">Seleccionar</button>
		<button type="button" class="button mm-img-remove" <?php echo ! $url ? 'style="display:none"' : ''; ?>>Quitar</button>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: sección tipo producto (Practicables / Correderas / Puertas)
// ---------------------------------------------------------------------------

function winduu_mm_render_product_section( $key, $data, $default_label ) {
	$groups = $data['groups'] ?? [];
	?>

	<!-- Trigger -->
	<div class="mm-section">
		<h3>Trigger del menú</h3>
		<div class="mm-row">
			<div class="mm-field">
				<label>Label del botón</label>
				<input type="text"
					name="winduu_megamenu_<?php echo esc_attr( $key ); ?>[trigger_label]"
					value="<?php echo esc_attr( $data['trigger_label'] ?? $default_label ); ?>">
			</div>
		</div>
	</div>

	<!-- Tag categoría principal -->
	<div class="mm-section">
		<h3>Tag de categoría principal</h3>
		<div class="mm-row">
			<div class="mm-field">
				<label>Página</label>
				<?php winduu_mm_page_select( "winduu_megamenu_{$key}[cat_page_id]", $data['cat_page_id'] ?? 0 ); ?>
			</div>
			<div class="mm-field">
				<label>Label visible</label>
				<input type="text"
					name="winduu_megamenu_<?php echo esc_attr( $key ); ?>[cat_label]"
					value="<?php echo esc_attr( $data['cat_label'] ?? '' ); ?>">
			</div>
		</div>
		<div class="mm-row">
			<div class="mm-field">
				<label>Detail title (hover)</label>
				<input type="text"
					name="winduu_megamenu_<?php echo esc_attr( $key ); ?>[cat_detail_title]"
					value="<?php echo esc_attr( $data['cat_detail_title'] ?? '' ); ?>">
			</div>
			<div class="mm-field">
				<label>Descripción (hover)</label>
				<textarea name="winduu_megamenu_<?php echo esc_attr( $key ); ?>[cat_product_description]"><?php echo esc_textarea( $data['cat_product_description'] ?? '' ); ?></textarea>
			</div>
		</div>
		<div class="mm-row">
			<div class="mm-field">
				<label>Imagen panel izquierdo</label>
				<?php winduu_mm_image_picker( "winduu_megamenu_{$key}[cat_image_id]", $data['cat_image_id'] ?? 0 ); ?>
			</div>
		</div>
	</div>

	<!-- Panel por defecto -->
	<div class="mm-section">
		<h3>Panel derecho — estado por defecto (sin hover)</h3>
		<div class="mm-row">
			<div class="mm-field">
				<label>Detail title</label>
				<input type="text"
					name="winduu_megamenu_<?php echo esc_attr( $key ); ?>[default_detail_title]"
					value="<?php echo esc_attr( $data['default_detail_title'] ?? '' ); ?>">
			</div>
			<div class="mm-field">
				<label>Descripción</label>
				<textarea name="winduu_megamenu_<?php echo esc_attr( $key ); ?>[default_product_description]"><?php echo esc_textarea( $data['default_product_description'] ?? '' ); ?></textarea>
			</div>
		</div>
	</div>

	<!-- Grupos -->
	<div class="mm-section">
		<h3>Grupos (subcategorías)</h3>
		<div id="<?php echo esc_attr( $key ); ?>-groups">
			<?php foreach ( $groups as $gi => $group ) : ?>
				<?php winduu_mm_render_group( $key, $gi, $group ); ?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button mm-add-btn mm-add-group"
			data-section="<?php echo esc_attr( $key ); ?>">+ Añadir grupo</button>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: grupo
// ---------------------------------------------------------------------------

function winduu_mm_render_group( $section_key, $gi, $group ) {
	$products = $group['products'] ?? [];
	?>
	<div class="mm-group" data-group-index="<?php echo esc_attr( $gi ); ?>">
		<div class="mm-group-header">
			<strong>Grupo <?php echo intval( $gi ) + 1; ?></strong>
			<button type="button" class="button mm-remove-group">Eliminar grupo</button>
		</div>
		<div class="mm-row">
			<div class="mm-field">
				<label>Página del grupo</label>
				<?php winduu_mm_page_select( "winduu_megamenu_{$section_key}[groups][{$gi}][page_id]", $group['page_id'] ?? 0 ); ?>
			</div>
			<div class="mm-field">
				<label>Label visible</label>
				<input type="text"
					name="winduu_megamenu_<?php echo esc_attr( $section_key ); ?>[groups][<?php echo esc_attr( $gi ); ?>][label]"
					value="<?php echo esc_attr( $group['label'] ?? '' ); ?>">
			</div>
		</div>
		<div class="mm-row">
			<div class="mm-field">
				<label>Detail title (hover)</label>
				<input type="text"
					name="winduu_megamenu_<?php echo esc_attr( $section_key ); ?>[groups][<?php echo esc_attr( $gi ); ?>][detail_title]"
					value="<?php echo esc_attr( $group['detail_title'] ?? '' ); ?>">
			</div>
			<div class="mm-field">
				<label>Descripción (hover)</label>
				<textarea name="winduu_megamenu_<?php echo esc_attr( $section_key ); ?>[groups][<?php echo esc_attr( $gi ); ?>][product_description]"><?php echo esc_textarea( $group['product_description'] ?? '' ); ?></textarea>
			</div>
		</div>

		<div class="mm-products">
			<strong style="font-size:12px;text-transform:uppercase;color:#666;display:block;margin-bottom:8px;">Productos</strong>
			<div class="mm-products-list">
				<?php foreach ( $products as $pi => $product ) : ?>
					<?php winduu_mm_render_product( $section_key, $gi, $pi, $product ); ?>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button mm-add-btn mm-add-product"
				data-section="<?php echo esc_attr( $section_key ); ?>"
				data-group="<?php echo esc_attr( $gi ); ?>">+ Añadir producto</button>
		</div>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: producto
// ---------------------------------------------------------------------------

function winduu_mm_render_product( $section_key, $gi, $pi, $product ) {
	$prefix = "winduu_megamenu_{$section_key}[groups][{$gi}][products][{$pi}]";
	?>
	<div class="mm-product">
		<div class="mm-field">
			<label>Página</label>
			<?php winduu_mm_page_select( "{$prefix}[page_id]", $product['page_id'] ?? 0 ); ?>
		</div>
		<div class="mm-field">
			<label>Label</label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[label]"
				value="<?php echo esc_attr( $product['label'] ?? '' ); ?>">
		</div>
		<div class="mm-field mm-field--detail">
			<label>Detail title (hover)</label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[detail_title]"
				value="<?php echo esc_attr( $product['detail_title'] ?? '' ); ?>">
		</div>
		<div class="mm-field mm-field--desc">
			<label>Descripción (hover)</label>
			<textarea name="<?php echo esc_attr( $prefix ); ?>[product_description]"><?php echo esc_textarea( $product['product_description'] ?? '' ); ?></textarea>
		</div>
		<div class="mm-field">
			<label>Imagen</label>
			<?php winduu_mm_image_picker( "{$prefix}[image_id]", $product['image_id'] ?? 0 ); ?>
		</div>
		<div class="mm-field mm-field--center">
			<button type="button" class="button mm-remove-product">×</button>
		</div>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: Complementos
// ---------------------------------------------------------------------------

function winduu_mm_render_complementos( $data ) {
	$columns = $data['columns'] ?? [];
	?>
	<div class="mm-section">
		<h3>Trigger del menú</h3>
		<p style="color:#666;font-size:13px;margin:0;">
			El trigger de Complementos es el icono hamburguesa — no tiene label de texto.
		</p>
	</div>
	<div class="mm-section">
		<h3>Columnas</h3>
		<div id="complementos-columns">
			<?php foreach ( $columns as $ci => $column ) : ?>
				<?php winduu_mm_render_column( $ci, $column ); ?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button mm-add-btn mm-add-column"
			data-section="complementos">+ Añadir columna</button>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: columna (Complementos)
// ---------------------------------------------------------------------------

function winduu_mm_render_column( $ci, $column ) {
	$items = $column['items'] ?? [];
	?>
	<div class="mm-column" data-column-index="<?php echo esc_attr( $ci ); ?>">
		<div class="mm-group-header">
			<strong>Columna <?php echo intval( $ci ) + 1; ?></strong>
			<button type="button" class="button mm-remove-column">Eliminar columna</button>
		</div>
		<div class="mm-field" style="margin-bottom:12px;">
			<label>Título de columna</label>
			<input type="text"
				name="winduu_megamenu_complementos[columns][<?php echo esc_attr( $ci ); ?>][title]"
				value="<?php echo esc_attr( $column['title'] ?? '' ); ?>">
		</div>
		<div class="mm-items-list">
			<?php foreach ( $items as $ii => $item ) : ?>
				<?php winduu_mm_render_column_item( $ci, $ii, $item ); ?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button mm-add-btn mm-add-col-item"
			data-column="<?php echo esc_attr( $ci ); ?>">+ Añadir item</button>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: item de columna (Complementos)
// ---------------------------------------------------------------------------

function winduu_mm_render_column_item( $ci, $ii, $item ) {
	$prefix = "winduu_megamenu_complementos[columns][{$ci}][items][{$ii}]";
	?>
	<div class="mm-item">
		<div class="mm-field">
			<label>Página</label>
			<?php winduu_mm_page_select( "{$prefix}[page_id]", $item['page_id'] ?? 0 ); ?>
		</div>
		<div class="mm-field">
			<label>URL libre <span style="font-weight:400;color:#999;">(tiene prioridad)</span></label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[custom_url]"
				value="<?php echo esc_attr( $item['custom_url'] ?? '' ); ?>"
				placeholder="https://...">
		</div>
		<div class="mm-field">
			<label>Label</label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[label]"
				value="<?php echo esc_attr( $item['label'] ?? '' ); ?>">
		</div>
		<div class="mm-field mm-field--center">
			<button type="button" class="button mm-remove-item">×</button>
		</div>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: Nosotros
// ---------------------------------------------------------------------------

function winduu_mm_render_nosotros( $data ) {
	$items = $data['items'] ?? [];
	?>
	<div class="mm-section">
		<h3>Trigger del menú</h3>
		<div class="mm-row">
			<div class="mm-field">
				<label>Label del botón</label>
				<input type="text"
					name="winduu_megamenu_nosotros[trigger_label]"
					value="<?php echo esc_attr( $data['trigger_label'] ?? 'Nosotros' ); ?>">
			</div>
		</div>
	</div>
	<div class="mm-section">
		<h3>Links</h3>
		<div id="nosotros-items">
			<?php foreach ( $items as $ii => $item ) : ?>
				<div class="mm-item">
					<div class="mm-field">
						<label>Página</label>
						<?php winduu_mm_page_select( "winduu_megamenu_nosotros[items][{$ii}][page_id]", $item['page_id'] ?? 0 ); ?>
					</div>
					<div class="mm-field">
						<label>Label</label>
						<input type="text"
							name="winduu_megamenu_nosotros[items][<?php echo esc_attr( $ii ); ?>][label]"
							value="<?php echo esc_attr( $item['label'] ?? '' ); ?>">
					</div>
					<div class="mm-field mm-field--center">
						<button type="button" class="button mm-remove-nosotros-item">×</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button mm-add-btn mm-add-nosotros-item">+ Añadir link</button>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: Footer — item de grupo (página o URL libre)
// ---------------------------------------------------------------------------

function winduu_mm_render_footer_item( $col_index, $gi, $ii, $item ) {
	$prefix = "winduu_megamenu_footer[cols][{$col_index}][groups][{$gi}][items][{$ii}]";
	?>
	<div class="mm-item">
		<div class="mm-field">
			<label>Página</label>
			<?php winduu_mm_page_select( "{$prefix}[page_id]", $item['page_id'] ?? 0 ); ?>
		</div>
		<div class="mm-field">
			<label>URL libre <span style="font-weight:400;color:#999;">(tiene prioridad)</span></label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[custom_url]"
				value="<?php echo esc_attr( $item['custom_url'] ?? '' ); ?>"
				placeholder="https://...">
		</div>
		<div class="mm-field">
			<label>Label</label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[label]"
				value="<?php echo esc_attr( $item['label'] ?? '' ); ?>">
		</div>
		<div class="mm-field mm-field--center">
			<button type="button" class="button mm-remove-footer-item">×</button>
		</div>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: Footer — grupo de una columna
// ---------------------------------------------------------------------------

function winduu_mm_render_footer_group( $col_index, $gi, $group ) {
	$items = $group['items'] ?? [];
	?>
	<div class="mm-group mm-footer-group" data-group-index="<?php echo esc_attr( $gi ); ?>">
		<div class="mm-group-header">
			<strong>Grupo <?php echo intval( $gi ) + 1; ?></strong>
			<button type="button" class="button mm-remove-footer-group">Eliminar grupo</button>
		</div>
		<div class="mm-field" style="margin-bottom:12px;">
			<label>Título del grupo</label>
			<input type="text"
				name="winduu_megamenu_footer[cols][<?php echo esc_attr( $col_index ); ?>][groups][<?php echo esc_attr( $gi ); ?>][title]"
				value="<?php echo esc_attr( $group['title'] ?? '' ); ?>">
		</div>
		<div class="mm-items-list">
			<?php foreach ( $items as $ii => $item ) : ?>
				<?php winduu_mm_render_footer_item( $col_index, $gi, $ii, $item ); ?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button mm-add-btn mm-add-footer-item"
			data-col="<?php echo esc_attr( $col_index ); ?>"
			data-group="<?php echo esc_attr( $gi ); ?>">+ Añadir item</button>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: Footer — red social
// ---------------------------------------------------------------------------

function winduu_mm_render_social_item( $ii, $item ) {
	$prefix = "winduu_megamenu_footer[social][{$ii}]";
	?>
	<div class="mm-item">
		<div class="mm-field">
			<label>Nombre</label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[label]"
				value="<?php echo esc_attr( $item['label'] ?? '' ); ?>">
		</div>
		<div class="mm-field">
			<label>URL</label>
			<input type="text"
				name="<?php echo esc_attr( $prefix ); ?>[url]"
				value="<?php echo esc_attr( $item['url'] ?? '' ); ?>"
				placeholder="https://...">
		</div>
		<div class="mm-field mm-field--center">
			<button type="button" class="button mm-remove-social-item">×</button>
		</div>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: Footer — tab completa
// ---------------------------------------------------------------------------

function winduu_mm_render_footer( $data ) {
	$cols   = $data['cols'] ?? array_fill( 0, 5, [] );
	$social = $data['social'] ?? [];

	$col_labels = [ 'Columna 1', 'Columna 2', 'Columna 3', 'Columna 4', 'Columna 5' ];
	?>

	<!-- 5 columnas fijas -->
	<?php for ( $ci = 0; $ci < 5; $ci++ ) :
		$col    = $cols[ $ci ] ?? [];
		$groups = $col['groups'] ?? [];
	?>
		<div class="mm-section">
			<h3><?php echo esc_html( $col_labels[ $ci ] ); ?></h3>
			<div id="footer-col-<?php echo $ci; ?>-groups">
				<?php foreach ( $groups as $gi => $group ) : ?>
					<?php winduu_mm_render_footer_group( $ci, $gi, $group ); ?>
				<?php endforeach; ?>
			</div>
			<button type="button" class="button mm-add-btn mm-add-footer-group"
				data-col="<?php echo esc_attr( $ci ); ?>">+ Añadir grupo</button>
		</div>
	<?php endfor; ?>

	<!-- Redes sociales -->
	<div class="mm-section">
		<h3>Redes sociales</h3>
		<div id="footer-social">
			<?php foreach ( $social as $ii => $item ) : ?>
				<?php winduu_mm_render_social_item( $ii, $item ); ?>
			<?php endforeach; ?>
		</div>
		<button type="button" class="button mm-add-btn mm-add-social-item">+ Añadir red social</button>
	</div>
	<?php
}

// ---------------------------------------------------------------------------
// Render: página principal
// ---------------------------------------------------------------------------

function winduu_megamenu_render_page() {
	$general      = get_option( 'winduu_megamenu_general', [] );
	$practicables = get_option( 'winduu_megamenu_practicables', [] );
	$correderas   = get_option( 'winduu_megamenu_correderas', [] );
	$puertas      = get_option( 'winduu_megamenu_puertas', [] );
	$complementos = get_option( 'winduu_megamenu_complementos', [] );
	$nosotros     = get_option( 'winduu_megamenu_nosotros', [] );
	$footer       = get_option( 'winduu_megamenu_footer', [] );
	$saved        = isset( $_GET['saved'] );
	?>
	<div class="wrap" id="mm-wrap">
		<h1>Megamenu</h1>

		<?php if ( $saved ) : ?>
			<div class="notice notice-success is-dismissible"><p>Guardado correctamente.</p></div>
		<?php endif; ?>

		<style>
			#mm-wrap { max-width: 1040px; }
			.mm-tabs { display:flex; gap:4px; border-bottom:2px solid #ddd; margin-bottom:24px; }
			.mm-tab-btn { background:none; border:none; padding:10px 18px; cursor:pointer; font-size:13px; font-weight:600; color:#666; border-bottom:3px solid transparent; margin-bottom:-2px; }
			.mm-tab-btn:hover { color:#2271b1; }
			.mm-tab-btn.active { color:#2271b1; border-bottom-color:#2271b1; }
			.mm-tab { display:none; }
			.mm-tab.active { display:block; }
			.mm-section { background:#fff; border:1px solid #ddd; border-radius:4px; padding:20px 24px; margin-bottom:16px; }
			.mm-section h3 { margin:0 0 16px; font-size:14px; color:#1d2327; border-bottom:1px solid #f0f0f0; padding-bottom:10px; }
			.mm-row { display:grid; grid-template-columns:1fr 1fr; gap:16px; margin-bottom:12px; }
			.mm-row.single { grid-template-columns:1fr; }
			.mm-row.triple { grid-template-columns:1fr 1fr 1fr; }
			.mm-field label { display:block; font-size:11px; font-weight:700; color:#666; margin-bottom:5px; text-transform:uppercase; letter-spacing:.5px; }
			.mm-field input[type=text], .mm-field select, .mm-field textarea { width:100%; box-sizing:border-box; }
			.mm-field textarea { height:68px; resize:vertical; }
			.mm-field--center { display:flex; align-items:flex-end; }
			.mm-group { background:#f9f9f9; border:1px solid #e0e0e0; border-radius:4px; padding:16px; margin-bottom:12px; }
			.mm-group-header { display:flex; justify-content:space-between; align-items:center; margin-bottom:14px; }
			.mm-group-header strong { font-size:13px; color:#333; }
			.mm-products { margin-top:14px; padding-top:14px; border-top:1px solid #e0e0e0; }
			.mm-product { display:grid; grid-template-columns:1fr 1fr 120px 40px; gap:10px; align-items:start; background:#fff; border:1px solid #e8e8e8; border-radius:3px; padding:12px; margin-bottom:8px; }
			.mm-product .mm-field--detail { grid-column: 1 / 3; }
			.mm-product .mm-field--desc { grid-column: 1 / 3; }
			.mm-add-btn { margin-top:8px; }
			.mm-column { background:#f9f9f9; border:1px solid #e0e0e0; border-radius:4px; padding:16px; margin-bottom:12px; }
			.mm-item { display:grid; grid-template-columns:1fr 1fr 1fr 40px; gap:10px; align-items:end; margin-bottom:8px; }
			.mm-item .mm-field--url-hint { font-size:11px; color:#999; margin-top:3px; }
		</style>

		<form method="post" action="">
			<?php wp_nonce_field( 'winduu_megamenu_save', 'winduu_megamenu_nonce' ); ?>

			<div class="mm-tabs">
				<button type="button" class="mm-tab-btn active" data-tab="general">General</button>
				<button type="button" class="mm-tab-btn" data-tab="practicables">Practicables</button>
				<button type="button" class="mm-tab-btn" data-tab="correderas">Correderas</button>
				<button type="button" class="mm-tab-btn" data-tab="puertas">Puertas</button>
				<button type="button" class="mm-tab-btn" data-tab="complementos">Complementos</button>
				<button type="button" class="mm-tab-btn" data-tab="nosotros">Nosotros</button>
				<button type="button" class="mm-tab-btn" data-tab="footer">Footer</button>
			</div>

			<!-- GENERAL -->
			<div class="mm-tab active" id="tab-general">
				<div class="mm-section">
					<h3>Botones del header</h3>
					<div class="mm-row">
						<div class="mm-field">
							<label>Página "Profesionales"</label>
							<?php winduu_mm_page_select( 'winduu_megamenu_general[profesionales_id]', $general['profesionales_id'] ?? 0 ); ?>
						</div>
						<div class="mm-field">
							<label>Página "Contacto"</label>
							<?php winduu_mm_page_select( 'winduu_megamenu_general[contacto_id]', $general['contacto_id'] ?? 0 ); ?>
						</div>
					</div>
				</div>
			</div>

			<!-- PRACTICABLES -->
			<div class="mm-tab" id="tab-practicables">
				<?php winduu_mm_render_product_section( 'practicables', $practicables, 'Practicables' ); ?>
			</div>

			<!-- CORREDERAS -->
			<div class="mm-tab" id="tab-correderas">
				<?php winduu_mm_render_product_section( 'correderas', $correderas, 'Correderas' ); ?>
			</div>

			<!-- PUERTAS -->
			<div class="mm-tab" id="tab-puertas">
				<?php winduu_mm_render_product_section( 'puertas', $puertas, 'Puertas' ); ?>
			</div>

			<!-- COMPLEMENTOS -->
			<div class="mm-tab" id="tab-complementos">
				<?php winduu_mm_render_complementos( $complementos ); ?>
			</div>

			<!-- NOSOTROS -->
			<div class="mm-tab" id="tab-nosotros">
				<?php winduu_mm_render_nosotros( $nosotros ); ?>
			</div>

			<!-- FOOTER -->
			<div class="mm-tab" id="tab-footer">
				<?php winduu_mm_render_footer( $footer ); ?>
			</div>

			<p class="submit">
				<button type="submit" class="button button-primary button-large">Guardar cambios</button>
			</p>
		</form>
	</div>
	<?php
}
