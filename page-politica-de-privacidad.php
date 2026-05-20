<?php
/**
 * Template para la página de Política de Privacidad
 * Template Name: Política de Privacidad
 * @package winduu
 */

get_header(); ?>

<div class="site-content" data-header-theme="dark">
    <main id="primary">
        <div class="espacio-arriba-sin-slider-page" data-header-theme="dark"></div>

        <section class="legal-page contenedor-paddings">
            <div class="legal-page__layout container">
                <!-- Mobile Navigation (visible only on mobile) -->
                <nav class="legal-page__mobile-nav">
                    <h3 class="legal-page__sidebar-title other-button">Ayuda</h3>
                    <div class="legal-page__mobile-list">
                        <a href="#privacidad" class="legal-page__mobile-item legal-page__mobile-item--active" data-tab="privacidad">
                            <div class="contenedor-texto-button"> <span>Política de privacidad</span></div>
                        </a>
                        <a href="#cookies" class="legal-page__mobile-item" data-tab="cookies">
                           <div class="contenedor-texto-button"> <span>Política de cookies</span></div>
                        </a>
                        <a href="#legal" class="legal-page__mobile-item" data-tab="legal">
                           <div class="contenedor-texto-button"> <span>Aviso legal</span></div>
                        </a>
                    </div>
                </nav>
                <!-- Spacer que compensa la altura del nav flotante + 112px de separación al contenido -->
                <div class="legal-page__mobile-nav-spacer"></div>

                <!-- Desktop Sidebar (hidden on mobile) -->
                <div class="legal-page__sidebar-wrapper legal-page__sidebar-wrapper--desktop">
                    <aside class="legal-page__sidebar">
                        <h3 class="legal-page__sidebar-title">Ayuda</h3>
                        <div class="legal-page__sidebar-list">
                            <a href="#privacidad" class="legal-page__sidebar-item legal-page__sidebar-item--active" data-tab="privacidad">
                                <span>Política de privacidad</span>
                            </a>
                            <a href="#cookies" class="legal-page__sidebar-item" data-tab="cookies">
                                <span>Política de cookies</span>
                            </a>
                            <a href="#legal" class="legal-page__sidebar-item" data-tab="legal">
                                <span>Aviso legal</span>
                            </a>
                        </div>
                    </aside>
                </div>

                <!-- Content Area -->
                <div class="legal-page__content">
                    <h1 class="legal-page__title">Política de privacidad</h1>

                    <div class="legal-page__text">
                        <?php
                        while (have_posts()):
                            the_post();
                            the_content();
                        endwhile;
                        ?>
                    </div>
                </div>
            </div>
        </section>

        <div class="espacio-arriba-page" data-header-theme="dark"></div>
    </main><!-- #primary -->
</div><!-- .site-content -->

<?php get_footer(); ?>