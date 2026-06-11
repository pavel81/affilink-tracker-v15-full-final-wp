<?php
add_action('admin_menu', function () {
    add_submenu_page('affilink_stats', 'Notifikace', 'Notifikace', 'manage_options', 'affilink_notifications', 'affilink_render_notifications_settings');
});

function affilink_render_notifications_settings() {
    if (isset($_POST['submit'])) {
        update_option('affilink_notify_email', sanitize_email($_POST['notify_email']));
        update_option('affilink_notify_mode', sanitize_text_field($_POST['notify_mode']));
        echo '<div class="updated"><p>Nastavení uloženo.</p></div>';
    }

    $email = get_option('affilink_notify_email', get_option('admin_email'));
    $mode = get_option('affilink_notify_mode', 'immediate');

    echo '<div class="wrap"><h1>Nastavení notifikací</h1>';
    echo '<form method="post">';
    echo '<table class="form-table"><tbody>';
    echo '<tr><th scope="row"><label for="notify_email">E-mail pro notifikace:</label></th>';
    echo '<td><input type="email" name="notify_email" id="notify_email" value="' . esc_attr($email) . '" class="regular-text"></td></tr>';
    echo '<tr><th scope="row">Režim notifikace:</th><td>
        <label><input type="radio" name="notify_mode" value="immediate" ' . checked($mode, 'immediate', false) . '> Ihned po detekci</label><br>
        <label><input type="radio" name="notify_mode" value="summary" ' . checked($mode, 'summary', false) . '> Souhrn za období</label>
    </td></tr>';
    echo '</tbody></table>';
    echo '<p class="submit"><input type="submit" name="submit" class="button-primary" value="Uložit nastavení"></p>';
    echo '</form></div>';
}
