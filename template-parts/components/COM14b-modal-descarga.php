<?php
/**
 * Componente: COM14b - Modal Descarga
 * Igual que COM14 pero vinculado al archivo de una descarga específica.
 *
 * @param string $args['modal_id']    ID único del modal
 * @param string $args['archivo_url'] URL del archivo a descargar
 * @param string $args['title']       Título del modal (opcional)
 * @param string $args['subtitle']    Subtítulo del modal (opcional)
 */

$modal_id    = $args['modal_id']    ?? 'com14b-modal-descarga';
$archivo_url = $args['archivo_url'] ?? '';
$title       = $args['title']       ?? 'Recibe el archivo en tu correo electrónico';
$subtitle    = $args['subtitle']    ?? 'Selecciona tu tipo de perfil y escribe una dirección de correo en la que recibirás el archivo.';
?>

<div id="<?php echo esc_attr($modal_id); ?>" class="com14-modal-solicitar-catalogo" aria-hidden="true">
  <div class="com14-modal-solicitar-catalogo__overlay" data-com14-close></div>
  <div class="com14-modal-solicitar-catalogo__dialog" role="dialog" aria-modal="true">
    <button class="com14-modal-solicitar-catalogo__close" type="button" aria-label="Cerrar" data-com14-close>
      <svg width="15" height="15" viewBox="0 0 15 15" fill="none" xmlns="http://www.w3.org/2000/svg">
        <path d="M14.0833 0.75L0.75 14.0833" stroke="#312F2D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
        <path d="M0.75 0.75L14.0833 14.0833" stroke="#312F2D" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"/>
      </svg>
    </button>
    <div class="com14-modal-solicitar-catalogo__content">
      <div class="com14-modal-solicitar-catalogo__header">
        <h2 class="com14-modal-solicitar-catalogo__title"><?php echo esc_html($title); ?></h2>
        <?php if (!empty($subtitle)) : ?>
          <p class="com14-modal-solicitar-catalogo__subtitle"><?php echo esc_html($subtitle); ?></p>
        <?php endif; ?>
      </div>
      <div class="com14-modal-solicitar-catalogo__success" aria-live="polite">
        <h3 class="com14-modal-solicitar-catalogo__success-title">¡Listo!</h3>
        <p class="com14-modal-solicitar-catalogo__success-text">Disfruta del archivo en la dirección de correo introducida</p>
      </div>
      <div class="com14-modal-solicitar-catalogo__body">
        <form class="winduu-tipo-form-ajax" data-ajax-url="<?php echo esc_url(admin_url('admin-ajax.php')); ?>">
          <?php Winduu_Form_Core::nonce_field(); ?>
          <input type="hidden" name="action"    value="winduu_tipo_submit_ajax">
          <input type="hidden" name="page_code" value="<?php echo esc_attr($modal_id); ?>" data-fixed="<?php echo esc_attr($modal_id); ?>">
          <input type="hidden" name="pdf"       value="<?php echo esc_url($archivo_url); ?>" data-fixed="<?php echo esc_url($archivo_url); ?>">

          <div class="winduu-field winduu-field--tipo">
            <div class="winduu-type-toggle" role="radiogroup" aria-label="Tipo de perfil">
              <label class="winduu-type-toggle__option">
                <input type="radio" name="tipo" value="Particular" checked required>
                <span>Particular</span>
              </label>
              <label class="winduu-type-toggle__option">
                <input type="radio" name="tipo" value="Profesional" required>
                <span>Profesional</span>
              </label>
            </div>
          </div>

          <div class="winduu-field">
            <input type="email" name="email" required placeholder="Correo electrónico">
            <span class="winduu-field__label">Correo electrónico</span>
            <button class="winduu-field__clear" type="button" aria-label="Limpiar campo"></button>
            <span class="winduu-field__sublabel">Al recibir el archivo en tu correo, aceptas los términos y condiciones</span>
          </div>

          <button type="submit" class="winduu-btn">
            <span class="winduu-btn-text">Enviar</span>
            <span class="winduu-btn-loading" style="display:none;">Enviando…</span>
          </button>

          <div class="winduu-status" aria-live="polite"></div>
        </form>
      </div>
    </div>
  </div>
</div>
