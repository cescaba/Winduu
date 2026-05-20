<?php
/**
 * Footer Content Template Part
 */

$mm_footer = get_option( 'winduu_megamenu_footer', [] );
$cols      = $mm_footer['cols'] ?? array_fill( 0, 5, [] );
$social    = $mm_footer['social'] ?? [];
$footer_theme = function_exists( 'winduu_get_footer_theme' ) ? winduu_get_footer_theme() : '';
$footer_theme_cls = $footer_theme ? ' site-footer--' . $footer_theme : '';

// Helper local: URL de item del footer (custom_url tiene prioridad)
function winduu_footer_item_url( $item ) {
	if ( ! empty( $item['custom_url'] ) ) {
		return esc_url( $item['custom_url'] );
	}
	$id = intval( $item['page_id'] ?? 0 );
	return $id ? esc_url( get_permalink( $id ) ) : '#';
}
?>
<footer class="site-footer<?php echo esc_attr( $footer_theme_cls ); ?>">
    <!-- Sección principal -->
    <div class="site-footer__main">
        <div class="container">
            <div class="site-footer__grid">

                <!-- Columna contacto y newsletter — fija -->
                <div class="site-footer__contact">
                    <div class="site-footer__contact_left">
                        <div class="site-footer__contact-block">
                            <span class="site-footer__label">Atención al cliente</span>
                            <a href="mailto:clientes@winduu.es" class="site-footer__email-btn">
                                clientes@winduu.es
                                <svg class="icon-arrow" width="17" height="11" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                        <div class="site-footer__contact-block">
                            <span class="site-footer__label">Prensa</span>
                            <a href="mailto:comunicacion@winduu.es" class="site-footer__email-btn">
                                comunicación@winduu.es
                                <svg class="icon-arrow" width="17" height="11" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="site-footer__contact-right">
                        <div class="site-footer__contact-block">
                            <span class="site-footer__label">Newsletter</span>
                            <div class="site-footer__newsletter">
                                <div class="site-footer__newsletter-input-wrapper">
                                    <input type="email" placeholder="Correo electrónico" required>
                                    <button type="submit">
                                        <svg class="icon-arrow" width="17" height="11" viewBox="0 0 19 13" fill="none" xmlns="http://www.w3.org/2000/svg">
                                            <path d="M17.4167 6.41602L0.75 6.41602" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                            <path d="M11.75 0.75L17.4167 6.41667L11.75 12.0833" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                                        </svg>
                                    </button>
                                </div>
                                <p class="site-footer__newsletter-terms">Al suscribirte, aceptas los términos y condiciones</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Columnas de navegación dinámicas -->
                <div class="site-footer__nav">
                    <?php for ( $ci = 0; $ci < 5; $ci++ ) :
                        $col    = $cols[ $ci ] ?? [];
                        $groups = $col['groups'] ?? [];
                        if ( empty( $groups ) ) { continue; }
                    ?>
                        <div class="site-footer__nav-col">
                            <?php foreach ( $groups as $group ) :
                                $title = $group['title'] ?? '';
                                $items = $group['items'] ?? [];
                                if ( empty( $items ) && empty( $title ) ) { continue; }
                            ?>
                                <div class="site-footer__nav-group">
                                    <?php if ( $title ) : ?>
                                        <span class="site-footer__label"><?php echo esc_html( $title ); ?></span>
                                    <?php endif; ?>
                                    <?php if ( $items ) : ?>
                                        <ul>
                                            <?php foreach ( $items as $item ) : ?>
                                                <li>
                                                    <a href="<?php echo winduu_footer_item_url( $item ); ?>">
                                                        <?php echo esc_html( $item['label'] ?? '' ); ?>
                                                    </a>
                                                </li>
                                            <?php endforeach; ?>
                                        </ul>
                                    <?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endfor; ?>
                </div>

            </div>
        </div>
    </div>

    <!-- Línea divisoria con copyright y redes -->
    <div class="site-footer__bottom">
        <div class="container">
            <div class="site-footer__bottom-inner">
                <p class="site-footer__copyright">© Winduu. Todos los derechos reservados.</p>
                <?php if ( $social ) : ?>
                    <div class="site-footer__social">
                        <?php foreach ( $social as $item ) :
                            $url   = ! empty( $item['url'] ) ? esc_url( $item['url'] ) : '#';
                            $label = esc_html( $item['label'] ?? '' );
                        ?>
                            <a href="<?php echo $url; ?>"><?php echo $label; ?></a>
                        <?php endforeach; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <!-- Logo grande -->
    <div class="site-footer__logo-section">
        <img src="<?php echo esc_url( get_template_directory_uri() ); ?>/assets/icons/logo-winduu-footer-desktop.svg"
            alt="Winduu" class="site-footer__logo">
    </div>
</footer>
