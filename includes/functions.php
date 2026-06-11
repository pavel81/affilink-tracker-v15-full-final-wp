<?php

// Pomocná funkce pro výpis logů podle období
function affilink_get_click_logs($start_date = null, $end_date = null) {
    global $wpdb;
    $table = $wpdb->prefix . 'affilink_click_log';

    $where = '1=1';
    if ($start_date) {
        $where .= $wpdb->prepare(' AND clicked_at >= %s', $start_date);
    }
    if ($end_date) {
        $where .= $wpdb->prepare(' AND clicked_at <= %s', $end_date);
    }

    return $wpdb->get_results("SELECT * FROM $table WHERE $where ORDER BY clicked_at DESC");
}

// Funkce pro detekci nefunkčních odkazů
function affilink_get_broken_links() {
    global $wpdb;
    $table = $wpdb->prefix . 'affilink_status_log';
    return $wpdb->get_results("SELECT * FROM $table WHERE is_working = 0 ORDER BY checked_at DESC");
}

// Funkce pro reaktivaci odkazu (např. AJAX volání)
function affilink_reactivate_offer($offer_id) {
    global $wpdb;
    $table = $wpdb->prefix . 'affilink_offers';
    return $wpdb->update($table, ['is_active' => 1], ['id' => $offer_id]);
}

// Pomocná funkce pro formátování datumu
function affilink_format_date($datetime) {
    return date('d.m.Y H:i', strtotime($datetime));
}

// Pomocná funkce pro detekci neznámých nebo nových URL
function affilink_is_affil_url($url) {          
    $patterns = [
        'affilmaster.cz',
        'ref=', 'utm_campaign=', 'clickid=',
        'affiliate', 'partner='
    ];
    foreach ($patterns as $pattern) {
        if (stripos($url, $pattern) !== false) {
            return true;
        }
    }
    return false;
}
