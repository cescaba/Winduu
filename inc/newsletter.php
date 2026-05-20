<?php
/**
 * Newsletter - Backend
 * Archivo: inc/newsletter.php
 *
 * Añadir en functions.php:
 *   require get_template_directory() . '/inc/newsletter.php';
 *
 * Sigue el mismo patrón que COM11 (Winduu Form):
 *   - AJAX con admin-ajax.php
 *   - wp_localize_script para pasar ajax_url al JS
 *   - wp_send_json_success / wp_send_json_error
 *   - Nonce para seguridad
 */

//if (!defined('ABSPATH'))
// exit;


// ═══════════════════════════════════════════════════════════════
// 1. TABLA EN BASE DE DATOS
// ═══════════════════════════════════════════════════════════════

function newsletter_create_table()
{
    global $wpdb;

    $table = $wpdb->prefix . 'newsletter_subscribers';
    $charset_collate = $wpdb->get_charset_collate();

    $sql = "CREATE TABLE IF NOT EXISTS {$table} (
        id            BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
        email         VARCHAR(255)        NOT NULL,
        type          VARCHAR(50)         NOT NULL DEFAULT 'particular',
        subscribed_at DATETIME            NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY  (id),
        UNIQUE KEY   email (email)
    ) {$charset_collate};";

    require_once ABSPATH . 'wp-admin/includes/upgrade.php';
    dbDelta($sql);
}

add_action('after_switch_theme', 'newsletter_create_table');
add_action('admin_init', 'newsletter_create_table');


// ═══════════════════════════════════════════════════════════════
// 2. AJAX HANDLER  (mismo patrón que winduu_form_submit_ajax)
// ═══════════════════════════════════════════════════════════════

function newsletter_handle_subscribe()
{

    // Verificar nonce
    if (
        !isset($_POST['nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['nonce'])),
            'modal_newsletter_action'
        )
    ) {
        wp_send_json_error(['message' => 'Solicitud no válida.'], 403);
    }

    // Recoger y sanear datos
    $email = isset($_POST['email']) ? sanitize_email(wp_unslash($_POST['email'])) : '';
    $type = isset($_POST['type']) ? sanitize_text_field(wp_unslash($_POST['type'])) : 'particular';

    // Validar email
    if (empty($email) || !is_email($email)) {
        wp_send_json_error(['message' => 'El correo electrónico no es válido.']);
    }

    // Validar tipo
    $allowed = ['particular', 'arquitecto', 'instalador'];
    if (!in_array($type, $allowed, true)) {
        $type = 'particular';
    }

    global $wpdb;
    $table = $wpdb->prefix . 'newsletter_subscribers';

    // Comprobar duplicado
    $exists = $wpdb->get_var(
        $wpdb->prepare("SELECT COUNT(*) FROM {$table} WHERE email = %s", $email)
    );

    if ($exists > 0) {
        wp_send_json_error(['message' => 'Este correo ya está suscrito.']);
    }

    // Insertar
    $result = $wpdb->insert(
        $table,
        ['email' => $email, 'type' => $type],
        ['%s', '%s']
    );

    if (false === $result) {
        wp_send_json_error(['message' => 'Error al guardar. Inténtalo de nuevo.']);
    }

    wp_send_json_success(['message' => '¡Suscripción realizada con éxito!']);
}

// Igual que COM11: registrar para usuarios con y sin sesión
add_action('wp_ajax_modal_newsletter_subscribe', 'newsletter_handle_subscribe');
add_action('wp_ajax_nopriv_modal_newsletter_subscribe', 'newsletter_handle_subscribe');




// ═══════════════════════════════════════════════════════════════
// 4. PANEL DE ADMINISTRACIÓN
// ═══════════════════════════════════════════════════════════════

function newsletter_admin_menu()
{
    add_menu_page(
        'Newsletter — Suscriptores',
        'Newsletter',
        'manage_options',
        'newsletter-subscribers',
        'newsletter_admin_page',
        'dashicons-email-alt',
        30
    );
}
add_action('admin_menu', 'newsletter_admin_menu');


function newsletter_admin_page()
{
    if (!current_user_can('manage_options')) {
        wp_die('Sin permisos.');
    }

    global $wpdb;
    $table = $wpdb->prefix . 'newsletter_subscribers';

    // Exportar CSV
    if (isset($_GET['export']) && $_GET['export'] === 'csv') {
        newsletter_export_csv();
        exit;
    }

    // Eliminar suscriptor
    if (
        isset($_GET['delete_id'], $_GET['_wpnonce']) &&
        wp_verify_nonce(sanitize_text_field(wp_unslash($_GET['_wpnonce'])), 'nl_delete')
    ) {
        $wpdb->delete($table, ['id' => absint($_GET['delete_id'])], ['%d']);
        echo '<div class="notice notice-success is-dismissible"><p>Suscriptor eliminado.</p></div>';
    }

    // Filtro por tipo
    $filter = isset($_GET['filter_type']) ? sanitize_text_field(wp_unslash($_GET['filter_type'])) : '';
    $allowed = ['', 'particular', 'arquitecto', 'instalador'];
    if (!in_array($filter, $allowed, true))
        $filter = '';

    $subscribers = $filter
        ? $wpdb->get_results($wpdb->prepare("SELECT * FROM {$table} WHERE type = %s ORDER BY subscribed_at DESC", $filter))
        : $wpdb->get_results("SELECT * FROM {$table} ORDER BY subscribed_at DESC");

    $total = count($subscribers);
    ?>
    <div class="wrap">
        <h1 class="wp-heading-inline">Newsletter — Suscriptores</h1>
        <span class="title-count" style="margin-left:.5rem;font-size:.9rem;color:#666;">(
            <?php echo esc_html($total); ?>)
        </span>

        <a href="<?php echo esc_url(admin_url('admin.php?page=newsletter-subscribers&export=csv')); ?>"
            class="page-title-action">Exportar CSV</a>

        <hr class="wp-header-end">

        <form method="get" style="margin:1rem 0 1.5rem;">
            <input type="hidden" name="page" value="newsletter-subscribers">
            <select name="filter_type">
                <option value="">Todos</option>
                <option value="particular" <?php selected($filter, 'particular'); ?>>Particular</option>
                <option value="arquitecto" <?php selected($filter, 'arquitecto'); ?>>Arquitecto</option>
                <option value="instalador" <?php selected($filter, 'instalador'); ?>>Instalador</option>
            </select>
            <button type="submit" class="button">Filtrar</button>
        </form>

        <?php if (empty($subscribers)): ?>
            <p>No hay suscriptores
                <?php echo $filter ? ' de tipo <strong>' . esc_html($filter) . '</strong>' : ''; ?>.
            </p>
        <?php else: ?>
            <table class="wp-list-table widefat fixed striped">
                <thead>
                    <tr>
                        <th style="width:50px">ID</th>
                        <th>Email</th>
                        <th style="width:130px">Tipo</th>
                        <th style="width:170px">Fecha suscripción</th>
                        <th style="width:80px">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($subscribers as $row): ?>
                        <tr>
                            <td>
                                <?php echo esc_html($row->id); ?>
                            </td>
                            <td>
                                <?php echo esc_html($row->email); ?>
                            </td>
                            <td>
                                <?php echo esc_html(ucfirst($row->type)); ?>
                            </td>
                            <td>
                                <?php echo esc_html(date_i18n('d/m/Y H:i', strtotime($row->subscribed_at))); ?>
                            </td>
                            <td>
                                <a href="<?php echo esc_url(wp_nonce_url(
                                    admin_url('admin.php?page=newsletter-subscribers&delete_id=' . $row->id),
                                    'nl_delete'
                                )); ?>" onclick="return confirm('¿Eliminar este suscriptor?');"
                                    style="color:#b32d2e;">Eliminar</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
    <?php
}


function newsletter_export_csv()
{
    if (!current_user_can('manage_options'))
        wp_die('Sin permisos.');

    global $wpdb;
    $subscribers = $wpdb->get_results("SELECT * FROM {$wpdb->prefix}newsletter_subscribers ORDER BY subscribed_at DESC");

    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="newsletter-' . date('Y-m-d') . '.csv"');
    header('Pragma: no-cache');
    echo "\xEF\xBB\xBF"; // BOM para Excel

    $out = fopen('php://output', 'w');
    fputcsv($out, ['ID', 'Email', 'Tipo', 'Fecha de suscripción']);
    foreach ($subscribers as $row) {
        fputcsv($out, [$row->id, $row->email, $row->type, $row->subscribed_at]);
    }
    fclose($out);
}