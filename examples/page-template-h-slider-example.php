<?php
/**
 * Template Name: [EJEMPLO] Página con H-Slider
 *
 * ============================================================================
 * PLANTILLA DE REFERENCIA - NO USAR EN PRODUCCIÓN
 * ============================================================================
 *
 * Este archivo sirve como documentación y ejemplo para desarrolladores
 * que necesiten crear páginas con el componente H-Slider.
 *
 * Para crear una nueva página con H-Slider:
 * 1. Copiar este archivo
 * 2. Renombrarlo a page-{nombre-pagina}.php
 * 3. Cambiar el "Template Name" en el header
 * 4. Eliminar los comentarios de documentación
 * 5. Personalizar el contenido
 *
 * ============================================================================
 * ESTRUCTURA REQUERIDA
 * ============================================================================
 *
 * 1. get_header()
 *
 * 2. <div class="site-content">
 *
 *      3. SLIDER (fuera del contenedor de transición)
 *         get_template_part('template-parts/components/slider-horizontal', null, [
 *             'slides_data' => $slides_data,
 *             'slider_id'   => 'id-unico'
 *         ]);
 *
 *      4. CONTENEDOR DE TRANSICIÓN (clase obligatoria en HTML, no agregar con JS)
 *         <div class="js-main-content h-slider__target-content">
 *             - Contenido de la página
 *             - get_template_part('template-parts/footer-content')
 *         </div>
 *
 *    </div>
 *
 * 5. get_footer('minimal')
 *
 * ============================================================================
 * CONFIGURACIÓN DE SLIDES
 * ============================================================================
 *
 * Cada slide acepta las siguientes propiedades:
 *
 * REQUERIDAS:
 * - title (string): Título del slide. Acepta HTML (<br>, <span>, etc.)
 * - image (string): URL completa de la imagen de fondo
 *
 * OPCIONALES:
 * - description (string): Texto descriptivo debajo del título
 * - button_primary_text (string): Texto del botón principal
 * - button_primary_link (string): URL del botón principal
 * - button_secondary_text (string): Texto del botón secundario
 * - button_secondary_link (string): URL del botón secundario
 * - scroll_down_text (string): Texto del indicador scroll (default: "scroll down")
 *
 * ============================================================================
 * COMPORTAMIENTO AUTOMÁTICO
 * ============================================================================
 *
 * El componente H-Slider maneja automáticamente:
 *
 * - Transición suave del slider al contenido (scroll wheel, swipe, click)
 * - Botón "Subir" para volver al slider (se genera vía JS)
 * - Header se oculta/muestra según dirección del scroll
 * - Bloqueo temporal del scroll durante la transición (700ms)
 * - Paginación con barra de progreso del autoplay
 * - Autoplay cada 6 segundos
 *
 * ============================================================================
 * ATRIBUTOS DATA PARA SECCIONES
 * ============================================================================
 *
 * Usar en las secciones para cambiar el tema del botón de contacto del header:
 *
 * - data-header-theme="dark"  → Sección con fondo claro (botón se adapta)
 * - data-header-theme="light" → Sección con fondo oscuro (botón se adapta)
 *
 * ============================================================================
 * NOTAS IMPORTANTES
 * ============================================================================
 *
 * 1. La clase "h-slider__target-content" DEBE estar en el HTML inicial
 *    para evitar el destello/flash de la animación al cargar la página.
 *
 * 2. El footer-content va DENTRO del contenedor de transición para que
 *    se desplace junto con el contenido.
 *
 * 3. Usar get_footer('minimal') para evitar duplicar el footer.
 *
 * 4. Cada página debe tener un slider_id único si hay múltiples páginas
 *    con slider en el sitio.
 *
 * @package winduu
 */

get_header(); ?>

<div class="site-content">
    <?php
    // =========================================================================
    // CONFIGURACIÓN DEL SLIDER
    // =========================================================================
    $slides_data = [
        // Slide 1: Ejemplo completo con todos los campos
        [
            'title'                 => 'Título del<br>Primer Slide',
            'description'           => 'Descripción opcional del slide. Puede ser un texto largo explicativo.',
            'image'                 => get_template_directory_uri() . '/assets/images/bg1-slide-home.webp',
            'button_primary_text'   => 'Botón Principal',
            'button_primary_link'   => '#seccion',
            'button_secondary_text' => 'Botón Secundario',
            'button_secondary_link' => '#contacto',
            'scroll_down_text'      => 'Explorar',
        ],
        // Slide 2: Ejemplo mínimo (solo campos requeridos)
        [
            'title' => 'Título Simple',
            'image' => get_template_directory_uri() . '/assets/images/bg1-slide-home.webp',
        ],
        // Slide 3: Ejemplo intermedio
        [
            'title'            => 'Título con<br>Descripción',
            'description'      => 'Solo título y descripción, sin botones.',
            'image'            => get_template_directory_uri() . '/assets/images/bg1-slide-home.webp',
            'scroll_down_text' => 'Descubrir',
        ],
    ];

    get_template_part('template-parts/components/slider-horizontal', null, [
        'slides_data' => $slides_data,
        'slider_id'   => 'example-slider'
    ]);
    ?>

    <!-- CONTENEDOR DE TRANSICIÓN -->
    <div class="js-main-content h-slider__target-content">

        <main class="page-main">

            <!-- Primera sección después del slider -->
            <section class="section" data-header-theme="dark">
                <div class="container">
                    <h1>Título de la Página</h1>
                    <p>Primera sección de contenido.</p>
                </div>
            </section>

            <!-- Más secciones... -->
            <section class="section" data-header-theme="dark">
                <div class="container">
                    <h2>Otra Sección</h2>
                    <p>Contenido adicional...</p>
                </div>
            </section>

        </main>

        <?php get_template_part('template-parts/footer-content'); ?>

    </div><!-- .js-main-content -->

</div><!-- .site-content -->

<?php get_footer('minimal'); ?>
