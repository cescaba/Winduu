<?php
/**
 * winduu functions and definitions
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 *
 * @package winduu
 */

if (!defined('_S_VERSION')) {
	// Replace the version number of the theme on each release.
	define('_S_VERSION', '1.0.0');
}

/**
 * Sets up theme defaults and registers support for various WordPress features.
 *
 * Note that this function is hooked into the after_setup_theme hook, which
 * runs before the init hook. The init hook is too late for some features, such
 * as indicating support for post thumbnails.
 */
function winduu_setup()
{
	/*
	 * Make theme available for translation.
	 * Translations can be filed in the /languages/ directory.
	 * If you're building a theme based on winduu, use a find and replace
	 * to change 'winduu' to the name of your theme in all the template files.
	 */
	load_theme_textdomain('winduu', get_template_directory() . '/languages');

	// Add default posts and comments RSS feed links to head.
	add_theme_support('automatic-feed-links');

	/*
	 * Let WordPress manage the document title.
	 * By adding theme support, we declare that this theme does not use a
	 * hard-coded <title> tag in the document head, and expect WordPress to
	 * provide it for us.
	 */
	add_theme_support('title-tag');

	/*
	 * Enable support for Post Thumbnails on posts and pages.
	 *
	 * @link https://developer.wordpress.org/themes/functionality/featured-images-post-thumbnails/
	 */
	add_theme_support('post-thumbnails');

	// This theme uses wp_nav_menu() in one location.
	register_nav_menus(
		array(
			'menu-1' => esc_html__('Primary', 'winduu'),
		)
	);

	/*
	 * Switch default core markup for search form, comment form, and comments
	 * to output valid HTML5.
	 */
	add_theme_support(
		'html5',
		array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
			'style',
			'script',
		)
	);

	// Set up the WordPress core custom background feature.
	add_theme_support(
		'custom-background',
		apply_filters(
			'winduu_custom_background_args',
			array(
				'default-color' => 'ffffff',
				'default-image' => '',
			)
		)
	);

	// Add theme support for selective refresh for widgets.
	add_theme_support('customize-selective-refresh-widgets');

	/**
	 * Add support for core custom logo.
	 *
	 * @link https://codex.wordpress.org/Theme_Logo
	 */
	add_theme_support(
		'custom-logo',
		array(
			'height' => 250,
			'width' => 250,
			'flex-width' => true,
			'flex-height' => true,
		)
	);
}
add_action('after_setup_theme', 'winduu_setup');

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
 *
 * Priority 0 to make it available to lower priority callbacks.
 *
 * @global int $content_width
 */
function winduu_content_width()
{
	$GLOBALS['content_width'] = apply_filters('winduu_content_width', 640);
}
add_action('after_setup_theme', 'winduu_content_width', 0);

/**
 * Register widget area.
 *
 * @link https://developer.wordpress.org/themes/functionality/sidebars/#registering-a-sidebar
 */
function winduu_widgets_init()
{
	register_sidebar(
		array(
			'name' => esc_html__('Sidebar', 'winduu'),
			'id' => 'sidebar-1',
			'description' => esc_html__('Add widgets here.', 'winduu'),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget' => '</section>',
			'before_title' => '<h2 class="widget-title">',
			'after_title' => '</h2>',
		)
	);
}
add_action('widgets_init', 'winduu_widgets_init');

/**
 * Enqueue scripts and styles.
 */
function winduu_scripts()
{
	wp_enqueue_style('winduu-style', get_stylesheet_uri(), array(), _S_VERSION);
	wp_style_add_data('winduu-style', 'rtl', 'replace');

	wp_enqueue_script('winduu-navigation', get_template_directory_uri() . '/js/navigation.js', array(), _S_VERSION, true);

	if (is_singular() && comments_open() && get_option('thread_comments')) {
		wp_enqueue_script('comment-reply');
	}
}
add_action('wp_enqueue_scripts', 'winduu_scripts');

/**
 * Header theme helper.
 *
 * Usage in template (before get_header):
 * set_query_var('winduu_header_theme', 'dark');
 */
function winduu_get_header_theme()
{
	$theme = get_query_var('winduu_header_theme', '');

	if (!$theme && is_singular()) {
		$post_id = get_queried_object_id();
		if ($post_id) {
			$theme = get_post_meta($post_id, 'winduu_header_theme', true);
		}
	}

	$theme = sanitize_key((string) $theme);

	return $theme === 'dark' ? 'dark' : '';
}

/**
 * Footer theme helper.
 *
 * Usage in template (before get_header):
 * set_query_var('winduu_footer_theme', 'light');
 */
function winduu_get_footer_theme()
{
	$theme = get_query_var('winduu_footer_theme', '');

	if (!$theme && is_singular()) {
		$post_id = get_queried_object_id();
		if ($post_id) {
			$theme = get_post_meta($post_id, 'winduu_footer_theme', true);
		}
	}

	$theme = sanitize_key((string) $theme);

	return $theme === 'light' ? 'light' : '';
}

function marmen_enqueue_scripts()
{
	// 1. CSS de Swiper (via CDN)
	wp_enqueue_style('swiper-css', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css', array(), '11.0.0');

	// 2. JS de Swiper (via CDN)
	wp_enqueue_script('swiper-js', 'https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js', array(), '11.0.0', true);

	// 3. Sliders
	// h-slider-body depende de h-slider para mantener inicializacion base primero
	wp_enqueue_script('h-slider-script', get_template_directory_uri() . '/assets/js/components/h-slider.js', array('swiper-js'), '1.0.0', true);
	wp_enqueue_script('h-slider-header-script', get_template_directory_uri() . '/assets/js/components/h-slider-header.js', array('swiper-js'), '1.0.0', true);
	wp_enqueue_script('h-slider-header-text-script', get_template_directory_uri() . '/assets/js/components/h-slider-header-text.js', array('swiper-js'), '1.0.0', true);
	wp_enqueue_script('h-slider-body-script', get_template_directory_uri() . '/assets/js/components/h-slider-body.js', array('h-slider-script'), filemtime(get_template_directory() . '/assets/js/components/h-slider-body.js'), true);
	wp_enqueue_script('v-slider-script', get_template_directory_uri() . '/assets/js/components/v-slider.js', array('swiper-js'), '1.0.0', true);
	wp_enqueue_script('testimonial-slider-script', get_template_directory_uri() . '/assets/js/components/testimonial-slider.js', array('swiper-js'), '1.0.0', true);
	wp_enqueue_script('com12-blog-cards-script', get_template_directory_uri() . '/assets/js/components/com12-blog-cards.js', array('swiper-js'), '1.0.0', true);
if (is_singular('tienda')) {
		wp_enqueue_script(
			'tienda-slider-script',
			get_template_directory_uri() . '/assets/js/components/tienda-slider.js',
			array('swiper-js'),
			filemtime(get_template_directory() . '/assets/js/components/tienda-slider.js'),
			true
		);
	}

	// Enlace del botón "Contacto" del menú móvil
	wp_enqueue_script('contacto-link', get_template_directory_uri() . '/assets/js/components/contacto-link.js', array(), '1.0.0', true);
	wp_enqueue_script('ventanas-aluminio-nav', get_template_directory_uri() . '/assets/js/components/ventanas-aluminio-nav.js', array(), '1.0.0', true);
}
add_action('wp_enqueue_scripts', 'marmen_enqueue_scripts');

function winduu_theme_scripts()
{

	wp_enqueue_script(
		'winduu-header-logic',
		get_template_directory_uri() . '/assets/js/components/header-logic.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-header-menu',
		get_template_directory_uri() . '/assets/js/components/header-menu.js',
		array(),
		'1.0.0',
		true
	);
	wp_enqueue_script(
		'winduu-generales',
		get_template_directory_uri() . '/assets/js/components/generales.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/components/generales.js'),
		true
	);

	wp_enqueue_script(
		'winduu-legal-pages',
		get_template_directory_uri() . '/assets/js/components/legal-pages.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-footer-logic',
		get_template_directory_uri() . '/assets/js/components/footer-logic.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-plus-control',
		get_template_directory_uri() . '/assets/js/components/plus-control.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-modal-plus-control',
		get_template_directory_uri() . '/assets/js/components/modal-plus-control.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-modal-video',
		get_template_directory_uri() . '/assets/js/components/modal-video.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-solutions-showcase',
		get_template_directory_uri() . '/assets/js/components/solutions-showcase.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-com10-color-showcase',
		get_template_directory_uri() . '/assets/js/components/color-showcase.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/components/color-showcase.js'),
		true
	);

	wp_enqueue_script(
		'winduu-product-showcase',
		get_template_directory_uri() . '/assets/js/components/product-showcase.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-panels-showcase',
		get_template_directory_uri() . '/assets/js/components/panels-showcase.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_style(
		'leaflet-css',
		'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css',
		array(),
		'1.9.4'
	);

	wp_enqueue_script(
		'leaflet-js',
		'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js',
		array(),
		'1.9.4',
		true
	);

	wp_enqueue_script(
		'winduu-com08-store-locator',
		get_template_directory_uri() . '/assets/js/components/com08-store-locator.js',
		array('leaflet-js'),
		filemtime(get_template_directory() . '/assets/js/components/com08-store-locator.js'),
		true
	);

	wp_enqueue_script(
		'winduu-modal-testimonial',
		get_template_directory_uri() . '/assets/js/components/modal-testimonial.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-store-slider',
		get_template_directory_uri() . '/assets/js/components/store-slider.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-com09-faq',
		get_template_directory_uri() . '/assets/js/components/com09-faq.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-home',
		get_template_directory_uri() . '/assets/js/components/home.js',
		array(),
		'1.0.0',
		true
	);

	wp_enqueue_script(
		'winduu-com11-winduu-form',
		get_template_directory_uri() . '/assets/js/components/com11-winduu-form.js',
		array(),
		'1.0.0',
		true
	);
	wp_enqueue_script(
		'winduu-com14-modal-solicitar-catalogo',
		get_template_directory_uri() . '/assets/js/components/com14-modal-solicitar-catalogo.js',
		array(),
		'1.0.0',
		true
	);
	wp_enqueue_script(
		'winduu-com16-producto-detalle-imagen',
		get_template_directory_uri() . '/assets/js/components/com16-producto-detalle-imagen.js',
		array(),
		'1.0.0',
		true
	);
	wp_enqueue_script(
		'winduu-modal-prestaciones',
		get_template_directory_uri() . '/assets/js/components/modal-prestaciones.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/components/modal-prestaciones.js'),
		true
	);
	wp_enqueue_script(
		'winduu-com18-opciones-plus',
		get_template_directory_uri() . '/assets/js/components/com18-opciones-plus.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/components/com18-opciones-plus.js'),
		true
	);
	wp_enqueue_script(
		'winduu-com23-aperturas',
		get_template_directory_uri() . '/assets/js/components/com23-aperturas.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/components/com23-aperturas.js'),
		true
	);
	wp_enqueue_script(
		'winduu-com24-glosario',
		get_template_directory_uri() . '/assets/js/components/com24-glosario.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/components/com24-glosario.js'),
		true
	);
	wp_enqueue_script(
		'winduu-modal-newsletter',
		get_template_directory_uri() . '/assets/js/components/modal-newsletter.js',
		array(),
		filemtime(get_template_directory() . '/assets/js/components/modal-newsletter.js'),
		true
	);
	wp_localize_script('winduu-modal-newsletter', 'modalNewsletterData', [
		'ajax_url' => admin_url('admin-ajax.php'),
	]);
	wp_localize_script('winduu-com11-winduu-form', 'winduuFormData', [
		'ajax_url' => admin_url('admin-ajax.php'),
	]);
	if (is_page('sostenibilidad')) {
		wp_enqueue_script(
			'winduu-aluminio-tabs',
			get_template_directory_uri() . '/assets/js/components/aluminio-tabs.js',
			array(),
			'1.0.0',
			true
		);
		wp_enqueue_script(
			'winduu-sostenibilidad-video',
			get_template_directory_uri() . '/js/sostenibilidad-video.js',
			array(),
			'1.0.0',
			true
		);
	}
	if (is_home()) {
		wp_enqueue_script(
			'winduu-archive-blog',
			get_template_directory_uri() . '/assets/js/components/archive-blog.js',
			array(),
			filemtime(get_template_directory() . '/assets/js/components/archive-blog.js'),
			true
		);
	}
	if (is_page('acabados-de-aluminio') || is_page('acabados-pvc')) {
		wp_enqueue_script(
			'winduu-acabados-aluminio',
			get_template_directory_uri() . '/assets/js/components/acabados-aluminio.js',
			array(),
			'1.0.0',
			true
		);
	}
	if (is_page('domotica')) {
		wp_enqueue_script(
			'winduu-domotica',
			get_template_directory_uri() . '/js/domotica.js',
			array(),
			'1.0.0',
			true
		);
	}
}
add_action('wp_enqueue_scripts', 'winduu_theme_scripts');

add_action('pre_get_posts', function ($query) {
	if (is_admin() || !$query->is_main_query()) {
		return;
	}

	if ($query->is_home()) {
		$query->set('posts_per_page', 9);
	}
});

// CPT: Tienda
add_action('init', function () {
	register_post_type('tienda', [
		'labels' => [
			'name'               => 'Tiendas',
			'singular_name'      => 'Tienda',
			'add_new_item'       => 'Añadir nueva tienda',
			'edit_item'          => 'Editar tienda',
			'view_item'          => 'Ver tienda',
			'search_items'       => 'Buscar tiendas',
			'not_found'          => 'No se encontraron tiendas',
		],
		'public'       => true,
		'has_archive'  => false,
		'show_in_rest' => true,
		'supports'     => ['title', 'editor', 'thumbnail'],
		'menu_icon'    => 'dashicons-store',
		'rewrite'      => ['slug' => 'tienda'],
	]);
});

// Meta boxes: Tienda
add_action('add_meta_boxes', function () {
	add_meta_box('tienda_datos', 'Datos de la tienda', 'winduu_tienda_meta_box_html', 'tienda', 'normal', 'high');
});

function winduu_tienda_meta_box_html($post)
{
	wp_nonce_field('winduu_tienda_meta', 'winduu_tienda_nonce');

	echo '<p style="background:#f0f0f0;padding:8px 10px;border-left:3px solid #c1f945;margin-bottom:12px;">'
		. '<strong>Nombre de la tienda:</strong> se establece en el campo <em>Título</em> del post (parte superior de la página).'
		. '</p>';

	$tag_value = get_post_meta($post->ID, 'tienda_tag', true) ?: 'DISTRIBUIDOR OFICIAL';
	$tag_options = ['DISTRIBUIDOR OFICIAL', 'DISTRIBUIDOR AUTORIZADO'];
	echo '<p><label><strong>Etiqueta</strong><br>';
	echo '<select name="tienda_tag" style="width:100%">';
	foreach ($tag_options as $opt) {
		$selected = selected($tag_value, $opt, false);
		echo '<option value="' . esc_attr($opt) . '"' . $selected . '>' . esc_html($opt) . '</option>';
	}
	echo '</select></label></p>';

	$fields = [
		'tienda_address'       => 'Dirección',
		'tienda_postal_code'   => 'Código postal',
		'tienda_city'          => 'Ciudad',
		'tienda_lat'           => 'Latitud',
		'tienda_lon'           => 'Longitud',
		'tienda_telefono'      => 'Teléfono',
		'tienda_email'         => 'Email',
	];
	foreach ($fields as $key => $label) {
		$value = get_post_meta($post->ID, $key, true);
		echo '<p><label><strong>' . esc_html($label) . '</strong><br>';
		echo '<input type="text" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" style="width:100%">';
		echo '</label></p>';
	}

	// Galería de imágenes
	wp_enqueue_media();
	$imagenes_ids = get_post_meta($post->ID, 'tienda_imagenes_ids', true);
	$ids_array = array_filter(array_map('trim', explode(',', $imagenes_ids)));
	echo '<p style="border-top:1px solid #ddd;padding-top:10px;margin-top:4px;"><strong>Imágenes de la tienda</strong></p>';
	echo '<div id="tienda-gallery-preview" style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:8px;">';
	foreach ($ids_array as $img_id) {
		$thumb = wp_get_attachment_image_url((int) $img_id, 'thumbnail');
		if ($thumb) {
			echo '<div style="position:relative;">'
				. '<img src="' . esc_url($thumb) . '" style="width:80px;height:80px;object-fit:cover;border-radius:4px;">'
				. '<button type="button" class="tienda-gallery-remove" data-id="' . esc_attr($img_id) . '" style="position:absolute;top:-6px;right:-6px;background:#cc0000;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:12px;line-height:1;">×</button>'
				. '</div>';
		}
	}
	echo '</div>';
	echo '<input type="hidden" name="tienda_imagenes_ids" id="tienda-imagenes-ids" value="' . esc_attr($imagenes_ids) . '">';
	echo '<button type="button" id="tienda-gallery-btn" class="button">Añadir / editar imágenes</button>';
	echo '
	<script>
	(function($){
		var frame;
		$("#tienda-gallery-btn").on("click", function(e){
			e.preventDefault();
			if (frame) { frame.open(); return; }
			frame = wp.media({
				title: "Seleccionar imágenes de la tienda",
				button: { text: "Usar estas imágenes" },
				multiple: true,
				library: { type: "image" }
			});
			frame.on("open", function(){
				var selection = frame.state().get("selection");
				var ids = $("#tienda-imagenes-ids").val().split(",").filter(Boolean);
				ids.forEach(function(id){ var att = wp.media.attachment(id); att.fetch(); selection.add(att ? [att] : []); });
			});
			frame.on("select", function(){
				var attachments = frame.state().get("selection").toJSON();
				var ids = attachments.map(function(a){ return a.id; });
				$("#tienda-imagenes-ids").val(ids.join(","));
				var preview = $("#tienda-gallery-preview").empty();
				attachments.forEach(function(a){
					var thumb = a.sizes && a.sizes.thumbnail ? a.sizes.thumbnail.url : a.url;
					preview.append(\'<div style="position:relative;"><img src="\' + thumb + \'" style="width:80px;height:80px;object-fit:cover;border-radius:4px;"><button type="button" class="tienda-gallery-remove" data-id="\' + a.id + \'" style="position:absolute;top:-6px;right:-6px;background:#cc0000;color:#fff;border:none;border-radius:50%;width:20px;height:20px;cursor:pointer;font-size:12px;line-height:1;">×</button></div>\');
				});
			});
			frame.open();
		});
		$(document).on("click", ".tienda-gallery-remove", function(){
			var id = $(this).data("id").toString();
			var ids = $("#tienda-imagenes-ids").val().split(",").filter(function(i){ return i !== id; });
			$("#tienda-imagenes-ids").val(ids.join(","));
			$(this).closest("div").remove();
		});
	})(jQuery);
	</script>';

	// Horarios estructurados
	$horario_semana = get_post_meta($post->ID, 'tienda_horario_semana', true);
	$horario_sabado = get_post_meta($post->ID, 'tienda_horario_sabado', true);
	echo '<p style="border-top:1px solid #ddd;padding-top:10px;margin-top:4px;"><strong>Horarios</strong></p>';
	echo '<p><label><strong>Lunes - Viernes</strong><br>';
	echo '<input type="text" name="tienda_horario_semana" value="' . esc_attr($horario_semana) . '" placeholder="ej. 10:00 - 19:00" style="width:100%"></label></p>';
	echo '<p><label><strong>Sábados</strong><br>';
	echo '<input type="text" name="tienda_horario_sabado" value="' . esc_attr($horario_sabado) . '" placeholder="ej. 10:00 - 14:00 o Cerrado" style="width:100%"></label></p>';
}

add_action('save_post_tienda', function ($post_id) {
	if (!isset($_POST['winduu_tienda_nonce']) || !wp_verify_nonce($_POST['winduu_tienda_nonce'], 'winduu_tienda_meta')) return;
	if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
	if (!current_user_can('edit_post', $post_id)) return;

	$fields = ['tienda_tag', 'tienda_address', 'tienda_postal_code', 'tienda_city', 'tienda_lat', 'tienda_lon', 'tienda_telefono', 'tienda_email', 'tienda_horario_semana', 'tienda_horario_sabado', 'tienda_imagenes_ids'];
	foreach ($fields as $key) {
		if (isset($_POST[$key])) {
			update_post_meta($post_id, $key, sanitize_textarea_field($_POST[$key]));
		}
	}
});

function winduu_get_store_locator_stores()
{
	$tiendas = get_posts([
		'post_type'      => 'tienda',
		'posts_per_page' => -1,
		'post_status'    => 'publish',
	]);

	if (empty($tiendas)) return [];

	return array_map(function ($tienda) {
		$tag = get_post_meta($tienda->ID, 'tienda_tag', true);
		$distribuidora = (stripos($tag, 'autorizado') !== false) ? 'autorizados' : 'oficiales';
		return [
			'name'          => $tienda->post_title,
			'postal_code'   => get_post_meta($tienda->ID, 'tienda_postal_code', true),
			'city'          => get_post_meta($tienda->ID, 'tienda_city', true),
			'distribuidora' => $distribuidora,
			'address'       => get_post_meta($tienda->ID, 'tienda_address', true),
			'lat'           => (float) get_post_meta($tienda->ID, 'tienda_lat', true),
			'lon'           => (float) get_post_meta($tienda->ID, 'tienda_lon', true),
			'link'          => get_permalink($tienda->ID),
		];
	}, $tiendas);
}

/**
 * Implement the Custom Header feature.
 */
require get_template_directory() . '/inc/custom-header.php';

/**
 * Custom template tags for this theme.
 */
require get_template_directory() . '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require get_template_directory() . '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require get_template_directory() . '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if (defined('JETPACK__VERSION')) {
	require get_template_directory() . '/inc/jetpack.php';
}

// Load newsletter
require get_template_directory() . '/inc/newsletter.php';
/**
 * Sincronización de páginas desde archivos page-*.php del tema.
 */
require get_template_directory() . '/inc/sync-pages.php';
require get_template_directory() . '/inc/post-type-descargas.php';
require get_template_directory() . '/inc/megamenu-settings.php';
