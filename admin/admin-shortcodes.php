<?php
function affilink_shortcodes_admin_page() {
    global $wpdb;
    $table_name = $wpdb->prefix . 'affilink_links';
    $results = $wpdb->get_results("SELECT id, title, url, visibility FROM $table_name");

    echo '<div class="wrap"><h1>Shortcody afil. odkazů</h1><table class="widefat"><thead><tr>
        <th>Název</th><th>URL</th><th>Viditelnost</th><th>Shortcode</th><th>Akce</th>
    </tr></thead><tbody>';

    foreach ($results as $row) {
        $shortcode = '[affilink id="' . $row->id . '"]';
        echo '<tr>';
        echo '<td>' . esc_html($row->title) . '</td>';
        echo '<td>' . esc_url($row->url) . '</td>';
        echo '<td>' . esc_html($row->visibility) . '</td>';
        echo '<td><code>' . esc_html($shortcode) . '</code></td>';
        echo '<td><button data-shortcode="' . esc_attr($shortcode) . '" onclick="copyShortcode(this)">Kopírovat</button></td>';
        echo '</tr>';
    }

    echo '</tbody></table></div>';
    echo '<script>
    function copyShortcode(el) {
        navigator.clipboard.writeText(el.getAttribute("data-shortcode")).then(function() {
            alert("Shortcode zkopírován!");
        });
    }
    </script>';
}
?>
