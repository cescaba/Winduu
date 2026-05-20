<?php
/**
 * COM11 - Winduu Form (MU Plugin)
 *
 * Uso:
 * get_template_part('template-parts/components/COM11-winduu-form', null, [
 *   'source_key' => 'home-hero',
 *   'producto' => 'Ventanas de Aluminio', // opcional, preselecciona producto
 *   'show_provincia' => true, // opcional, muestra el campo provincia
 *   'show_winduu_file' => true, // opcional, muestra el campo de archivo
 * ]);
 */

$source_key = $args['source_key'] ?? 'home-hero';
$title = $args['title'] ?? 'Solicita tu presupuesto técnico';
$subtitle = $args['subtitle'] ?? '';
$display_origen = $args['display_origen'] ?? '';
$form_id = $args['form_id'] ?? uniqid('winduu-form-');
$selected_producto_raw = isset($args['producto']) ? (string) $args['producto'] : '';
$selected_producto = trim($selected_producto_raw);
$show_producto = $args['show_producto'] ?? true;
$show_provincia = $args['show_provincia'] ?? true;
$show_winduu_file = $args['show_winduu_file'] ?? true;

$productos = class_exists('Winduu_Form_Core') ? Winduu_Form_Core::productos() : [];
$provincias = class_exists('Winduu_Form_Core') ? Winduu_Form_Core::provincias() : [];
$selected_producto_match = '';
if ($selected_producto !== '') {
  foreach ($productos as $producto) {
    if (strcasecmp(trim((string) $producto), $selected_producto) === 0) {
      $selected_producto_match = (string) $producto;
      break;
    }
  }
}
?>

<section class="com-winduu-form container" data-header-theme="dark" >
  <div class="com-winduu-form__header">
    <h2 class="com-winduu-form__title"><?php echo wp_kses_post($title); ?></h2>
    <?php if (!empty($subtitle)) : ?>
      <p class="com-winduu-form__subtitle"><?php echo esc_html($subtitle); ?></p>
    <?php endif; ?>
  </div>
  <div class="com-winduu-form__body">
    <form class="com-winduu-form__form" method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
      enctype="multipart/form-data">

      <input type="hidden" name="action" value="winduu_form_submit_ajax">
      <?php if (class_exists('Winduu_Form_Core'))
        Winduu_Form_Core::nonce_field(); ?>

      <?php if ($display_origen !== ''): ?>
        <input type="hidden" name="display_origen" value="<?php echo esc_attr($display_origen); ?>">
      <?php endif; ?>

      <?php
      $current_url = home_url(add_query_arg([], $_SERVER['REQUEST_URI']));
      ?>

      <input type="hidden" name="source_key" value="<?php echo esc_attr($source_key); ?>">

      <input type="hidden" name="display_origen" value="<?php echo esc_attr($display_origen ?: $title); ?>">

      <input type="hidden" name="redirect_to" value="<?php echo esc_url($current_url); ?>">
      <div class="winduu-field">
        <input id="<?php echo esc_attr($form_id . '-nombre'); ?>" name="nombre" type="text" placeholder="Nombre"
          required>
        <label class="winduu-field__label" for="<?php echo esc_attr($form_id . '-nombre'); ?>">Nombre</label>
        <button class="winduu-field__clear" type="button" aria-label="Borrar Nombre">×</button>
      </div>

      <div class="winduu-select">
        <select id="<?php echo esc_attr($form_id . '-tipo'); ?>" name="tipo" required>
          <option value="" selected disabled>Profesional o particular</option>
          <option value="Profesionales">Profesionales</option>
          <option value="Particular">Particular</option>
        </select>
      </div>

      <?php if ($show_provincia) : ?>
      <div class="winduu-select">
        <select name="provincia">
          <option value="">Provincia</option>
          <?php foreach ($provincias as $prov): ?>
            <option value="<?php echo esc_attr($prov); ?>"><?php echo esc_html($prov); ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <div class="winduu-field">
        <input id="<?php echo esc_attr($form_id . '-email'); ?>" name="email" type="email"
          placeholder="Correo electrónico" required>
        <label class="winduu-field__label" for="<?php echo esc_attr($form_id . '-email'); ?>">Correo electrónico</label>
        <button class="winduu-field__clear" type="button" aria-label="Borrar Correo electrónico">×</button>
      </div>

      <div class="winduu-field">
        <input id="<?php echo esc_attr($form_id . '-telefono'); ?>" name="telefono" type="text" placeholder="Teléfono">
        <label class="winduu-field__label" for="<?php echo esc_attr($form_id . '-telefono'); ?>">Teléfono</label>
        <button class="winduu-field__clear" type="button" aria-label="Borrar Teléfono">×</button>
      </div>

      <?php if ($show_producto) : ?>
      <div class="winduu-select">
        <select name="producto">
          <option value="">Producto</option>
          <?php foreach ($productos as $prod): ?>
            <option
              value="<?php echo esc_attr($prod); ?>"
              <?php selected($selected_producto_match, (string) $prod); ?>>
              <?php echo esc_html($prod); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
      <?php endif; ?>

      <div class="winduu-field">
        <textarea id="<?php echo esc_attr($form_id . '-mensaje'); ?>" name="mensaje" rows="1" placeholder="Mensaje"
          required></textarea>
        <label class="winduu-field__label" for="<?php echo esc_attr($form_id . '-mensaje'); ?>">Mensaje</label>
        <button class="winduu-field__clear" type="button" aria-label="Borrar Mensaje">×</button>
      </div>

      <?php if ($show_winduu_file) : ?>
      <div class="winduu-file">
        <input id="<?php echo esc_attr($form_id . '-archivo'); ?>" class="winduu-file__input" name="archivo" type="file"
          accept=".pdf,.png,.jpg,.jpeg,.webp,.doc,.docx">
        <label class="winduu-file__button" for="<?php echo esc_attr($form_id . '-archivo'); ?>">
          Seleccionar archivo
        </label>
        <span class="winduu-file__text">Ningún archivo seleccionado</span>
        <button class="winduu-file__clear" type="button" aria-label="Quitar archivo"></button>
      </div>
      <?php endif; ?>
      <button type="submit" class="btn-formulario">Enviar</button>
<div class="winduu-form-status" aria-live="polite"></div>

      <?php if (isset($_GET['sent']) && $_GET['sent'] === '1'): ?>
        <div class="tu-alerta-ok">Mensaje enviado</div>
      <?php endif; ?>
    </form>
  </div>
</section>
