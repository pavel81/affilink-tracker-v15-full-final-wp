<?php
// admin-link-manager.php

// Zobrazí správu affiliate odkazů (ručně přidané nebo detekované)
function affilink_tracker_render_link_manager() {
    ?>
    <div class="wrap">
        <h1>Správa affiliate odkazů</h1>
        <p>Zde můžete spravovat affiliate odkazy, které byly ručně přidány nebo detekovány ve WordPress obsahu.</p>

        <form method="post">
            <?php wp_nonce_field('affilink_tracker_link_manager', 'affilink_tracker_link_manager_nonce'); ?>

            <table class="widefat fixed striped">
                <thead>
                    <tr>
                        <th>URL</th>
                        <th>Stav</th>
                        <th>Přiřazená nabídka</th>
                        <th>Akce</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>https://example.com/affil?a=123</td>
                        <td>Aktivní</td>
                        <td>Demo Nabídka</td>
                        <td><button class="button">Upravit</button> <button class="button">Smazat</button></td>
                    </tr>
                    <!-- Další řádky zde -->
                </tbody>
            </table>
        </form>
    </div>
    <?php
}
