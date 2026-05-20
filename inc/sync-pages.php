<?php
/**
 * Sincronización automática de páginas desde archivos page-*.php del tema.
 *
 * Escanea la raíz del tema buscando archivos page-*.php y crea las páginas
 * correspondientes en WordPress si no existen.
 *
 * @package winduu
 */

if (!defined('ABSPATH')) {
	exit;
}

/**
 * Añade submenú en Herramientas > Sincronizar Páginas
 */
function winduu_sync_pages_menu() {
	add_management_page(
		'Sincronizar Páginas del Tema',
		'Sincronizar Páginas',
		'manage_options',
		'winduu-sync-pages',
		'winduu_sync_pages_render'
	);
}
add_action('admin_menu', 'winduu_sync_pages_menu');

/**
 * Obtiene los slugs de los archivos page-*.php del tema.
 *
 * @return array Lista de slugs extraídos de los nombres de archivo.
 */
function winduu_get_page_template_slugs() {
	$theme_dir = get_template_directory();
	$files = glob($theme_dir . '/page-*.php');
	$slugs = array();

	foreach ($files as $file) {
		$filename = basename($file, '.php');
		// Quitar prefijo "page-"
		$slug = substr($filename, 5);
		if (!empty($slug)) {
			$slugs[] = $slug;
		}
	}

	return $slugs;
}

/**
 * Procesa la sincronización: crea páginas que no existan.
 *
 * @return array Resultado con páginas creadas, existentes y errores.
 */
function winduu_sync_pages_process() {
	$slugs = winduu_get_page_template_slugs();
	$result = array(
		'created'  => array(),
		'existing' => array(),
		'errors'   => array(),
	);

	foreach ($slugs as $slug) {
		// Buscar si ya existe una página con este slug (publicada o borrador)
		$existing = get_page_by_path($slug, OBJECT, 'page');

		if ($existing) {
			$result['existing'][] = $slug;
			continue;
		}

		// Crear título legible desde el slug
		$title = ucwords(str_replace('-', ' ', $slug));

		$page_id = wp_insert_post(array(
			'post_title'  => $title,
			'post_name'   => $slug,
			'post_status' => 'publish',
			'post_type'   => 'page',
			'post_content' => '',
		), true);

		if (is_wp_error($page_id)) {
			$result['errors'][] = $slug . ': ' . $page_id->get_error_message();
		} else {
			$result['created'][] = $slug;
		}
	}

	return $result;
}

/**
 * Renderiza la página de administración.
 */
function winduu_sync_pages_render() {
	if (!current_user_can('manage_options')) {
		return;
	}

	$result = null;

	// Procesar sincronización si se envió el formulario
	if (isset($_POST['winduu_sync_pages_nonce']) && wp_verify_nonce($_POST['winduu_sync_pages_nonce'], 'winduu_sync_pages')) {
		$result = winduu_sync_pages_process();
	}

	// Obtener estado actual para la tabla de preview
	$slugs = winduu_get_page_template_slugs();

	?>
	<div class="wrap">
		<h1>Sincronizar Páginas del Tema</h1>
		<p>Escanea los archivos <code>page-*.php</code> del tema y crea automáticamente las páginas en WordPress con el slug correspondiente.</p>

		<?php if ($result): ?>
			<div class="notice notice-success is-dismissible">
				<p><strong>Sincronización completada.</strong></p>
			</div>

			<?php if (!empty($result['created'])): ?>
				<div class="notice notice-info">
					<p><strong>Páginas creadas (<?php echo count($result['created']); ?>):</strong>
					<?php echo esc_html(implode(', ', $result['created'])); ?></p>
				</div>
			<?php endif; ?>

			<?php if (!empty($result['existing'])): ?>
				<div class="notice notice-warning">
					<p><strong>Ya existían (<?php echo count($result['existing']); ?>):</strong>
					<?php echo esc_html(implode(', ', $result['existing'])); ?></p>
				</div>
			<?php endif; ?>

			<?php if (!empty($result['errors'])): ?>
				<div class="notice notice-error">
					<p><strong>Errores:</strong>
					<?php echo esc_html(implode(', ', $result['errors'])); ?></p>
				</div>
			<?php endif; ?>
		<?php endif; ?>

		<h2>Archivos detectados (<?php echo count($slugs); ?>)</h2>
		<table class="widefat fixed striped">
			<thead>
				<tr>
					<th>Archivo</th>
					<th>Slug</th>
					<th>Estado</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ($slugs as $slug):
					$existing = get_page_by_path($slug, OBJECT, 'page');
				?>
					<tr>
						<td><code>page-<?php echo esc_html($slug); ?>.php</code></td>
						<td><code>/<?php echo esc_html($slug); ?>/</code></td>
						<td>
							<?php if ($existing): ?>
								<span style="color: green;">&#10003; Existe</span>
								(<a href="<?php echo get_edit_post_link($existing->ID); ?>">editar</a> |
								<a href="<?php echo get_permalink($existing->ID); ?>" target="_blank">ver</a>)
							<?php else: ?>
								<span style="color: red;">&#10007; No existe</span>
							<?php endif; ?>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>

		<form method="post" style="margin-top: 20px;">
			<?php wp_nonce_field('winduu_sync_pages', 'winduu_sync_pages_nonce'); ?>
			<p>
				<input type="submit" class="button button-primary button-hero" value="Sincronizar Páginas">
			</p>
			<p class="description">Solo se crearán las páginas que no existan. Las páginas existentes no se modificarán.</p>
		</form>
	</div>
	<?php
}
