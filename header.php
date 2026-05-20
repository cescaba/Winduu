<?php
/**
 * The header for our theme
 *
 * @package winduu
 */

// ---------------------------------------------------------------------------
// Cargar datos del megamenu
// ---------------------------------------------------------------------------

$mm_general      = get_option( 'winduu_megamenu_general', [] );
$mm_practicables = get_option( 'winduu_megamenu_practicables', [] );
$mm_correderas   = get_option( 'winduu_megamenu_correderas', [] );
$mm_puertas      = get_option( 'winduu_megamenu_puertas', [] );
$mm_complementos = get_option( 'winduu_megamenu_complementos', [] );
$mm_nosotros     = get_option( 'winduu_megamenu_nosotros', [] );

// Helper: devuelve permalink por ID, o '#' si no hay ID guardado
function winduu_mm_url( $id ) {
	$id = intval( $id );
	return $id ? esc_url( get_permalink( $id ) ) : '#';
}

// Helper: devuelve URL de un item de columna — custom_url tiene prioridad sobre page_id
function winduu_mm_item_url( $item ) {
	if ( ! empty( $item['custom_url'] ) ) {
		return esc_url( $item['custom_url'] );
	}
	return winduu_mm_url( $item['page_id'] ?? 0 );
}

// Helper: devuelve URL de imagen por attachment ID, o imagen de fallback
function winduu_mm_img( $image_id, $fallback = '' ) {
	$image_id = intval( $image_id );
	if ( $image_id ) {
		$src = wp_get_attachment_image_url( $image_id, 'full' );
		if ( $src ) {
			return esc_url( $src );
		}
	}
	return $fallback ? esc_url( $fallback ) : '';
}

// URLs de botones generales
$url_profesionales = winduu_mm_url( $mm_general['profesionales_id'] ?? 0 );
$url_contacto      = winduu_mm_url( $mm_general['contacto_id'] ?? 0 );
$chrome_theme      = function_exists( 'winduu_get_header_theme' ) ? winduu_get_header_theme() : '';
$header_theme_cls  = $chrome_theme ? ' site-header--' . $chrome_theme : '';

?>
<!doctype html>
<html <?php language_attributes(); ?>>

<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="profile" href="https://gmpg.org/xfn/11">
    <?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>
    <?php wp_body_open(); ?>
    <div id="page" class="site">

        <header class="site-header js-header<?php echo esc_attr( $header_theme_cls ); ?>">
            <div class="site-header__overlay js-header-overlay"></div>
            <div class="site-header__container">
                <div class="site-header__inner js-header-inner">
                    <div class="site-header__top">

                        <!-- Logo -->
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo js-header-logo">
                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-header-winduu.svg"
                                data-default-src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-header-winduu.svg"
                                data-open-src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/images/logo-menu-open.svg"
                                alt="Winduu Logo">
                        </a>

                        <!-- Nav principal -->
                        <nav class="site-header__nav">
                            <div class="site-header__links">
                                <a
                                    class="js-menu-trigger"
                                    data-menu="practicables">
                                    <?php echo esc_html( $mm_practicables['trigger_label'] ?? 'Practicables' ); ?>
                                </a>
                                <a
                                    class="js-menu-trigger"
                                    data-menu="correderas">
                                    <?php echo esc_html( $mm_correderas['trigger_label'] ?? 'Correderas' ); ?>
                                </a>
                                <a
                                    class="js-menu-trigger"
                                    data-menu="puertas">
                                    <?php echo esc_html( $mm_puertas['trigger_label'] ?? 'Puertas' ); ?>
                                </a>
                                <button class="site-header__menu-toggle js-menu-trigger" data-menu="complementos">
                                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/hamburguer-header-desktop.svg" alt="Menú">
                                </button>
                                <a class="js-menu-trigger" data-menu="nosotros">
                                    <?php echo esc_html( $mm_nosotros['trigger_label'] ?? 'Nosotros' ); ?>
                                </a>
                            </div>
                            <a href="<?php echo $url_profesionales; ?>" class="site-header__btn-profesionales js-no-expand">Profesionales</a>
                        </nav>

                        <!-- Contacto inner -->
                        <div class="site-header__contact-inner js-contact-inner">
                            <a href="<?php echo $url_contacto; ?>" class="site-header__btn-contacto-inner">
                                Contacto
                                <div class="site-header__contact-svg">
                                    <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    </svg>
                                </div>
                            </a>
                        </div>

                    </div><!-- /.site-header__top -->

                    <!-- Dropdown megamenus -->
                    <div class="site-header__dropdown js-header-dropdown">

                        <?php
                        // ---------------------------------------------------
                        // Función para renderizar el panel de una sección
                        // tipo producto (practicables / correderas / puertas)
                        // ---------------------------------------------------
                        function winduu_mm_render_panel( $data, $menu_key, $panel_class ) {
                            $groups = $data['groups'] ?? [];

                            $cat_url         = winduu_mm_url( $data['cat_page_id'] ?? 0 );
                            $cat_label       = esc_html( $data['cat_label'] ?? '' );
                            $cat_detail      = esc_attr( $data['cat_detail_title'] ?? '' );
                            $cat_prod_desc   = esc_attr( $data['cat_product_description'] ?? '' );
                            $cat_img         = winduu_mm_img( $data['cat_image_id'] ?? 0 );

                            $def_detail      = esc_attr( $data['default_detail_title'] ?? '' );
                            $def_prod_desc   = esc_attr( $data['default_product_description'] ?? '' );
                            ?>
                            <div class="site-header__dropdown-content js-dropdown-content" data-menu="<?php echo esc_attr( $menu_key ); ?>">
                                <div class="<?php echo esc_attr( $panel_class ); ?>">
                                    <!-- Columna imagen / tag categoría -->
                                    <div class="<?php echo esc_attr( $panel_class ); ?>__col <?php echo esc_attr( $panel_class ); ?>__col--imagen">
                                        <div>
                                            <a href="<?php echo $cat_url; ?>"
                                                class="tag tag--gris js-<?php echo esc_attr( $menu_key ); ?>-preview"
                                                data-detail-title="<?php echo $cat_detail; ?>"
                                                data-product-description="<?php echo $cat_prod_desc; ?>">
                                                <?php echo $cat_label; ?>
                                            </a>
                                        </div>
                                        <?php if ( $cat_img ) : ?>
                                            <div class="<?php echo esc_attr( $panel_class ); ?>__imagen">
                                                <img src="<?php echo $cat_img; ?>" alt="<?php echo $cat_label; ?>">
                                            </div>
                                        <?php endif; ?>
                                    </div>

                                    <!-- Columna links / grupos -->
                                    <div class="<?php echo esc_attr( $panel_class ); ?>__col <?php echo esc_attr( $panel_class ); ?>__col--links">
                                        <?php foreach ( $groups as $group ) :
                                            $g_url        = winduu_mm_url( $group['page_id'] ?? 0 );
                                            $g_label      = esc_html( $group['label'] ?? '' );
                                            $g_detail     = esc_attr( $group['detail_title'] ?? '' );
                                            $g_prod_desc  = esc_attr( $group['product_description'] ?? '' );
                                            $products     = $group['products'] ?? [];
                                        ?>
                                            <div class="<?php echo esc_attr( $panel_class ); ?>__grupo">
                                                <div>
                                                    <a href="<?php echo $g_url; ?>"
                                                        class="tag tag--gris js-<?php echo esc_attr( $menu_key ); ?>-preview"
                                                        data-detail-title="<?php echo $g_detail; ?>"
                                                        data-product-description="<?php echo $g_prod_desc; ?>">
                                                        <?php echo $g_label; ?>
                                                    </a>
                                                </div>
                                                <?php if ( $products ) : ?>
                                                    <ul class="<?php echo esc_attr( $panel_class ); ?>__lista">
                                                        <?php foreach ( $products as $product ) :
                                                            $p_url         = winduu_mm_url( $product['page_id'] ?? 0 );
                                                            $p_label       = esc_html( $product['label'] ?? '' );
                                                            $p_detail      = esc_attr( $product['detail_title'] ?? '' );
                                                            $p_description = esc_attr( $product['product_description'] ?? '' );
                                                            $p_img_url     = winduu_mm_img( $product['image_id'] ?? 0 );
                                                        ?>
                                                            <li>
                                                                <a href="<?php echo $p_url; ?>"
                                                                    class="js-<?php echo esc_attr( $menu_key ); ?>-preview"
                                                                    data-detail-title="<?php echo $p_detail; ?>"
                                                                    data-product-description="<?php echo $p_description; ?>"
                                                                    <?php if ( $p_img_url ) : ?>data-image="<?php echo $p_img_url; ?>"<?php endif; ?>>
                                                                    <?php echo $p_label; ?>
                                                                </a>
                                                            </li>
                                                        <?php endforeach; ?>
                                                    </ul>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>

                                    <!-- Columna detalle (panel hover) -->
                                    <div class="<?php echo esc_attr( $panel_class ); ?>__col <?php echo esc_attr( $panel_class ); ?>__col--detalle">
                                        <div class="<?php echo esc_attr( $panel_class ); ?>__producto-content"
                                            data-default-detail-title="<?php echo $def_detail; ?>"
                                            data-default-product-description="<?php echo $def_prod_desc; ?>">
                                            <h3 class="<?php echo esc_attr( $panel_class ); ?>__detalle-titulo">
                                                <?php echo esc_html( $data['default_detail_title'] ?? '' ); ?>
                                            </h3>
                                            <div class="<?php echo esc_attr( $panel_class ); ?>__producto">
                                                <p class="<?php echo esc_attr( $panel_class ); ?>__producto-descripcion">
                                                    <?php echo esc_html( $data['default_product_description'] ?? '' ); ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <?php
                        }

                        winduu_mm_render_panel( $mm_practicables, 'practicables', 'megamenu' );
                        winduu_mm_render_panel( $mm_correderas,   'correderas',   'megamenu-correderas' );
                        winduu_mm_render_panel( $mm_puertas,      'puertas',      'megamenu-puertas' );
                        ?>

                        <!-- Complementos -->
                        <div class="site-header__dropdown-content js-dropdown-content" data-menu="complementos">
                            <div class="megamenu-complementos">
                                <?php
                                $columns = $mm_complementos['columns'] ?? [];
                                foreach ( $columns as $col ) :
                                    $items = $col['items'] ?? [];
                                ?>
                                    <div class="megamenu-complementos__col">
                                        <h4 class="megamenu-complementos__titulo">
                                            <?php echo esc_html( $col['title'] ?? '' ); ?>
                                        </h4>
                                        <ul class="megamenu-complementos__lista">
                                            <?php foreach ( $items as $item ) : ?>
                                                <li>
                                                    <a href="<?php echo winduu_mm_item_url( $item ); ?>">
                                                        <?php echo esc_html( $item['label'] ?? '' ); ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <!-- Nosotros -->
                        <div class="site-header__dropdown-content js-dropdown-content" data-menu="nosotros">
                            <div class="megamenu-nosotros">
                                <div class="megamenu-nosotros__col">
                                    <ul class="megamenu-nosotros__lista">
                                        <?php
                                        $nos_items = $mm_nosotros['items'] ?? [];
                                        foreach ( $nos_items as $item ) :
                                        ?>
                                            <li>
                                                <a href="<?php echo winduu_mm_url( $item['page_id'] ?? 0 ); ?>">
                                                    <?php echo esc_html( $item['label'] ?? '' ); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            </div>
                        </div>

                    </div><!-- /.site-header__dropdown -->
                </div><!-- /.site-header__inner -->

                <!-- Botón contacto exterior -->
                <div class="site-header__contact-wrapper js-contact-wrapper">
                    <a href="<?php echo $url_contacto; ?>" class="site-header__btn-contacto js-contact-btn">
                        <span class="site-header__btn-contacto-content">
                            Contacto
                            <div class="site-header__contact-svg">
                                <svg width="19" height="13" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true" focusable="false">
                                    <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </div>
                        </span>
                    </a>
                </div>

            </div><!-- /.site-header__container -->

            <!-- MÓVIL: header superior -->
            <div class="site-header__containermovil">
                <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-header__logo js-header-logo">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-header-winduu.svg" alt="Winduu Logo">
                </a>
                <button class="btn-movil-menu">
                    <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/hamburger-header-movil.svg" alt="Menú">
                </button>
            </div>

            <!-- MÓVIL: menú principal -->
            <div class="site-header__containermovilmenu">
                <div class="site-header__firstcontainer">
                    <div class="movil-menu-header">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-movil.svg" alt="Winduu Logo">
                        </a>
                        <button class="btn-movil-menu-exit">
                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/exit_button.svg" alt="Menú">
                        </button>
                    </div>
                    <div class="movil-menu-options">
                        <a href="#" class="js-menu-movil-trigger" data-menu="practicables">
                            <?php echo esc_html( $mm_practicables['trigger_label'] ?? 'Practicables' ); ?>
                        </a>
                        <a href="#" class="js-menu-movil-trigger" data-menu="correderas">
                            <?php echo esc_html( $mm_correderas['trigger_label'] ?? 'Correderas' ); ?>
                        </a>
                        <a href="#" class="js-menu-movil-trigger" data-menu="puertas">
                            <?php echo esc_html( $mm_puertas['trigger_label'] ?? 'Puertas' ); ?>
                        </a>
                        <a href="#" class="js-menu-movil-trigger" data-menu="complementos">
                            <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/hamburguer-header-desktop.svg" alt="Menú">
                        </a>
                        <a href="#" class="js-menu-movil-trigger" data-menu="nosotros">
                            <?php echo esc_html( $mm_nosotros['trigger_label'] ?? 'Nosotros' ); ?>
                        </a>
                    </div>
                </div>
                <div class="site-header__secondcontainer">
                    <a href="<?php echo $url_profesionales; ?>" class="btn x-small btn--lima">Profesionales</a>
                    <a href="<?php echo $url_contacto; ?>" class="btn x-small btn--negro">Contacto</a>
                </div>
            </div>

            <!-- MÓVIL: submenú -->
            <div class="site-header__containermovilsubmenu">
                <div class="movil-submenu-header">
                    <button class="btn-movil-menu-back">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/chevron-left.svg" alt="Volver">
                    </button>
                    <div class="submenu-movil-titulo"
                        data-icon="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/hamburguer-header-desktop.svg">
                    </div>
                    <button class="btn-movil-menu-exit2">
                        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/exit_button.svg" alt="Cerrar">
                    </button>
                </div>

                <div class="movil-menu-options">

                    <?php
                    // ---------------------------------------------------
                    // Función para renderizar el submenú móvil de tipo
                    // producto (practicables / correderas / puertas)
                    // ---------------------------------------------------
                    function winduu_mm_render_movil_panel( $data, $menu_key, $tpl_dir ) {
                        $groups = $data['groups'] ?? [];
                        ?>
                        <div data-menu="<?php echo esc_attr( $menu_key ); ?>" class="<?php echo esc_attr( $menu_key ); ?>-submenu submenu-div">
                            <?php foreach ( $groups as $gi => $group ) :
                                $g_url    = winduu_mm_url( $group['page_id'] ?? 0 );
                                $g_label  = esc_html( $group['label'] ?? '' );
                                $products = $group['products'] ?? [];
                            ?>
                                <?php if ( $gi > 0 ) : ?>
                                    <hr class="espacio-submenu">
                                <?php endif; ?>

                                <a href="<?php echo $g_url; ?>" class="other-small tag tag--gris">
                                    <?php echo $g_label; ?>
                                </a>

                                <?php if ( $products ) : ?>
                                    <div class="submenu-doble">
                                        <?php foreach ( $products as $product ) :
                                            $p_url   = winduu_mm_url( $product['page_id'] ?? 0 );
                                            $p_label = esc_html( $product['label'] ?? '' );
                                            $p_img   = winduu_mm_img( $product['image_id'] ?? 0 );
                                        ?>
                                            <div class="submenu-celda">
                                                <a href="<?php echo $p_url; ?>">
                                                    <?php if ( $p_img ) : ?>
                                                        <img src="<?php echo $p_img; ?>" alt="<?php echo $p_label; ?>">
                                                    <?php endif; ?>
                                                    <?php echo $p_label; ?>
                                                </a>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                <?php endif; ?>

                            <?php endforeach; ?>
                        </div>
                        <?php
                    }

                    winduu_mm_render_movil_panel( $mm_practicables, 'practicables', get_template_directory_uri() );
                    winduu_mm_render_movil_panel( $mm_correderas,   'correderas',   get_template_directory_uri() );
                    winduu_mm_render_movil_panel( $mm_puertas,      'puertas',      get_template_directory_uri() );
                    ?>

                    <!-- Complementos móvil -->
                    <div data-menu="complementos" class="complementos-submenu submenu-div">
                        <div class="megamenu-complementos-movil">
                            <?php
                            $columns = $mm_complementos['columns'] ?? [];
                            foreach ( $columns as $col ) :
                                $items = $col['items'] ?? [];
                            ?>
                                <div class="megamenu-complementos__col">
                                    <h4 class="megamenu-complementos__titulo">
                                        <?php echo esc_html( $col['title'] ?? '' ); ?>
                                    </h4>
                                    <ul class="megamenu-complementos__lista">
                                        <?php foreach ( $items as $item ) : ?>
                                            <li>
                                                <a href="<?php echo winduu_mm_item_url( $item ); ?>">
                                                    <?php echo esc_html( $item['label'] ?? '' ); ?>
                                                </a>
                                            </li>
                                        <?php endforeach; ?>
                                    </ul>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <!-- Nosotros móvil -->
                    <div data-menu="nosotros" class="nosotros-submenu submenu-div">
                        <div class="megamenu-complementos-movil">
                            <ul class="megamenu-complementos__lista">
                                <?php
                                $nos_items = $mm_nosotros['items'] ?? [];
                                foreach ( $nos_items as $item ) :
                                ?>
                                    <li>
                                        <a href="<?php echo winduu_mm_url( $item['page_id'] ?? 0 ); ?>">
                                            <?php echo esc_html( $item['label'] ?? '' ); ?>
                                        </a>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>

                </div><!-- /.movil-menu-options -->
            </div><!-- /.site-header__containermovilsubmenu -->

        </header>

        <?php include(get_template_directory() . '/template-parts/components/popup/modal-newsletter.php'); ?>

