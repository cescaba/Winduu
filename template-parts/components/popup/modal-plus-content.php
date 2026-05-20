<?php
/**
 * Componente: Contenido dinámico del Modal Plus Control
 *
 * @param string $args['label']            Label superior "GAMA" (opcional)
 * @param string $args['title']            Título principal (requerido)
 * @param string $args['description']      Descripción principal (requerido)
 * @param string $args['image']            URL de la primera imagen (opcional)
 * @param string $args['highlight_text']   Texto destacado grande (opcional)
 * @param array  $args['features']         Array de características para listar con bullets (opcional)
 * @param string $args['bottom_image']     URL de la imagen inferior (opcional)
 */

$label = $args['label'] ?? 'GAMA';
$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$image = $args['image'] ?? '';
$highlight_text = $args['highlight_text'] ?? '';
$features = $args['features'] ?? [];
$bottom_image = $args['bottom_image'] ?? '';

if (empty($title) || empty($description)) return;
?>

<div class="modal-plus-content">
    <div class="modal-plus-content__top">
        <div class="modal-plus-content__info">
            <?php if (!empty($label)) : ?>
                <span class="modal-plus-content__label"><?php echo esc_html($label); ?></span>
            <?php endif; ?>
            
            <h3 class="modal-plus-content__title"><?php echo esc_html($title); ?></h3>
            
            <p class="modal-plus-content__description"><?php echo esc_html($description); ?></p>
        </div>

        <div class="modal-plus-content__right-column">
            <?php if (!empty($image)) : ?>
                <div class="modal-plus-content__image">
                    <img src="<?php echo esc_url($image); ?>" alt="<?php echo esc_attr($title); ?>">
                </div>
            <?php endif; ?>

            <?php if (!empty($highlight_text)) : ?>
                <p class="modal-plus-content__highlight"><?php echo nl2br(esc_html($highlight_text)); ?></p>
            <?php endif; ?>

            <?php if (!empty($features) && is_array($features)) : ?>
                <ul class="modal-plus-content__features">
                    <?php foreach ($features as $feature) : ?>
                        <li><?php echo esc_html($feature); ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>

    <?php if (!empty($bottom_image)) : ?>
        <div class="modal-plus-content__bottom-image">
            <img src="<?php echo esc_url($bottom_image); ?>" alt="<?php echo esc_attr($title); ?>">
        </div>
    <?php endif; ?>
</div>
