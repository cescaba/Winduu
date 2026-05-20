<?php
/**
 * Componente: Premium Features Intro
 *
 * @param string $args['intro_title']       Titulo del bloque superior (opcional)
 * @param string $args['intro_description'] Descripcion del bloque superior (opcional)
 * @param string $args['intro_image']       Imagen del bloque superior (opcional)
 */

$intro_title = $args['intro_title'] ?? '';
$intro_description = $args['intro_description'] ?? '';
$intro_image = $args['intro_image'] ?? '';

$section_classes = 'premium-features';
$has_intro_text = !empty($intro_title) || !empty($intro_description);
$has_intro_media = !empty($intro_image);
$intro_classes = 'premium-features__intro';

if (!$has_intro_media) {
    $intro_classes .= ' premium-features__intro--no-media';
}
if (!$has_intro_text) {
    $intro_classes .= ' premium-features__intro--no-text';
}
?>

<section
    data-header-theme="dark"
    class="<?php echo esc_attr($section_classes); ?>"
>
    <!-- Contenedor principal del componente -->
    <div class="container">
        <?php if ($has_intro_text || $has_intro_media) : ?>
            <!-- Bloque superior: texto + imagen -->
            <div class="<?php echo esc_attr($intro_classes); ?>">
                <!-- Columna de texto intro -->
                <div class="premium-features__intro-text">
                    <?php if (!empty($intro_title)) : ?>
                        <h2 class="premium-features__intro-title"><?php echo esc_html($intro_title); ?></h2>
                    <?php endif; ?>
                    <?php if (!empty($intro_description)) : ?>
                        <p class="premium-features__intro-description"><?php echo esc_html($intro_description); ?></p>
                    <?php endif; ?>
                </div>

                <?php if (!empty($intro_image)) : ?>
                    <!-- Columna de imagen intro -->
                    <div class="premium-features__intro-media">
                        <img src="<?php echo esc_url($intro_image); ?>" alt="<?php echo esc_attr($intro_title ?: 'Feature image'); ?>">
                    </div>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>
</section>
