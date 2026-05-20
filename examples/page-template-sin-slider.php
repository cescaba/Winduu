<?php
/**
 * Template Name: [Nombre de Página]
 *
 * Plantilla base para páginas SIN slider/hero.
 * El contenido empieza directamente bajo el header fijo.
 *
 * Separador superior: espacio-arriba-sin-slider-page
 *   Escritorio: 70px + contenedor-paddings 90px = 160px total
 *   Tablet:     72px + contenedor-paddings 64px = 136px total
 *   Móvil:      64px + contenedor-paddings 48px = 112px total
 *
 * Separador inferior: espacio-arriba-page (igual en todas las páginas)
 *
 * Instrucciones:
 *   1. Duplicar este archivo y renombrar a page-[slug].php
 *   2. Actualizar "Template Name" con el nombre real de la página
 *   3. Reemplazar "nombre-pagina" por el slug BEM de la página
 *   4. Crear assets/scss/pages/_nombre-pagina.scss e importarlo en style.scss
 *   5. Sincronizar en WP Admin → Herramientas → Sincronizar Páginas
 *
 * @package winduu
 */

get_header();
?>

<div class="site-content" data-header-theme="dark">
    <main class="nombre-pagina">

        <!-- Separador superior SIN slider (compensa altura del header fijo) -->
        <div class="espacio-arriba-sin-slider-page" data-header-theme="dark"></div>

        <!-- SECCIÓN PRINCIPAL -->
        <section class="nombre-pagina__seccion-principal contenedor-paddings">
            <div class="nombre-pagina__layout container">

                <h1 class="nombre-pagina__title">Título de la página</h1>

                <!-- Contenido de la sección -->

            </div>
        </section>

        <!-- SECCIÓN ADICIONAL (duplicar o eliminar según necesidad) -->
        <section class="nombre-pagina__seccion-dos contenedor-paddings">
            <div class="container">

                <h2 class="nombre-pagina__subtitle">Subtítulo de sección</h2>

                <!-- Contenido de la sección -->

            </div>
        </section>

        <!-- Separador inferior — igual en todas las páginas -->
        <div class="espacio-arriba-page" data-header-theme="dark"></div>

    </main>
</div>

<?php get_footer(); ?>
