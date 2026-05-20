<?php
/**
 * Componente: Plus Control (Expandable Feature Card)
 *
 * @param string $args['title']        Título del control (requerido)
 * @param string $args['description']  Descripción del feature (requerido)
 * @param string $args['link_text']    Texto del link "LEER MÁS" (opcional, default: "LEER MÁS")
 * @param string $args['link_url']     URL del link (opcional)
 * @param string $args['modal_target'] ID del modal a abrir (opcional, default: "modalPlusControl")
 * @param string $args['modal_tab']    Tab inicial del modal (opcional: control|urban|secure)
 * @param bool   $args['open_on_card_click'] Si toda la tarjeta abre el modal (opcional, default: false)
 * @param bool   $args['is_expanded']  Si el card empieza expandido (opcional, default: false)
 */

$title = $args['title'] ?? '';
$description = $args['description'] ?? '';
$link_text = $args['link_text'] ?? 'LEER MÁS';
$link_url = $args['link_url'] ?? '';
$modal_target = isset($args['modal_target']) ? trim((string) $args['modal_target']) : 'modalPlusControl';
$modal_tab = isset($args['modal_tab']) ? trim((string) $args['modal_tab']) : '';
$open_on_card_click = !empty($args['open_on_card_click']);
$is_expanded = $args['is_expanded'] ?? false;
$is_disabled = $args['is_disabled'] ?? false;


if (empty($title) || empty($description)) return;
?>


<article
    class="COM03-plus-control <?php echo $is_disabled ? 'is-disabled' : ''; ?>"
    <?php if ($open_on_card_click && !$is_disabled) : ?>
        data-open-on-card-click="true"
        data-modal-target="<?php echo esc_attr($modal_target !== '' ? $modal_target : 'modalPlusControl'); ?>"
        <?php if ($modal_tab !== '') : ?>
            data-modal-tab="<?php echo esc_attr($modal_tab); ?>"
        <?php endif; ?>
    <?php endif; ?>>
    <?php if ($is_disabled) : ?>
        <div class="COM03-plus-control__overlay"></div>
    <?php endif; ?>
    <div class="COM03-plus-control__header">
        <h3 class="COM03-plus-control__title"><?php echo esc_html($title); ?></h3>
        <button
            class="COM03-plus-control__button"
            type="button"
            aria-label="Abrir modal"
            data-modal-target="<?php echo esc_attr($modal_target !== '' ? $modal_target : 'modalPlusControl'); ?>"
            <?php if ($modal_tab !== '') : ?>
                data-modal-tab="<?php echo esc_attr($modal_tab); ?>"
            <?php endif; ?>
            <?php echo $is_disabled ? 'disabled' : ''; ?>>
            <svg class="COM03-plus-control__icon" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path class="COM03-plus-control__icon-horizontal" d="M12 5L12 19" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
                <path class="COM03-plus-control__icon-vertical" d="M5 12L19 12" stroke="currentColor" stroke-width="1.5" stroke-linecap="round"/>
            </svg>
        </button>
    </div>

    <div class="COM03-plus-control__content">
        <p class="COM03-plus-control__description"><?php echo esc_html($description); ?></p>
        
        <?php if (!empty($link_url)) : ?>
            <a href="<?php echo esc_url($link_url); ?>" class="COM03-plus-control__link">
                <span><?php echo esc_html($link_text); ?></span>
                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M4.66602 12H19.3327" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                    <path d="M13.666 6.33398L19.3327 12.0007L13.666 17.6673" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </a>
        <?php endif; ?>
    </div>
</article>
