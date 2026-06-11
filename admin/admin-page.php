<?php
function affilink_admin_page() {
 echo '<div class="wrap"><h1>Affilink Admin Page</h1></div>'; }
add_action('admin_menu', function() { add_menu_page('Affilink', 'Affilink', 'manage_options', 'affilink-admin', 'affilink_admin_page'); });