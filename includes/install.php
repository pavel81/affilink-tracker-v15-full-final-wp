<?php
function affilink_tracker_install() {
    global $wpdb;
    require_once(ABSPATH . 'wp-admin/includes/upgrade.php');

    $charset_collate = $wpdb->get_charset_collate();

    $table_click_log = $wpdb->prefix . 'affilink_click_log';
    $table_offers = $wpdb->prefix . 'affilink_offers';
    $table_status_log = $wpdb->prefix . 'affilink_status_log';
    $table_cron_log = $wpdb->prefix . 'affilink_cron_log';
    $table_aggregates = $wpdb->prefix . 'affilink_click_aggregates';

    $sql = "
    CREATE TABLE IF NOT EXISTS $table_click_log (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        offer_id BIGINT UNSIGNED NOT NULL,
        clicked_at DATETIME NOT NULL,
        ip_address VARCHAR(45),
        user_agent TEXT,
        referrer TEXT
    ) $charset_collate;

    CREATE TABLE IF NOT EXISTS $table_offers (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        title VARCHAR(255) NOT NULL,
        url TEXT NOT NULL,
        brand_id BIGINT UNSIGNED,
        bonus_type VARCHAR(100),
        expires_at DATETIME DEFAULT NULL,
        is_active TINYINT(1) DEFAULT 1,
        created_at DATETIME DEFAULT CURRENT_TIMESTAMP
    ) $charset_collate;

    CREATE TABLE IF NOT EXISTS $table_status_log (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        offer_id BIGINT UNSIGNED NOT NULL,
        status_code SMALLINT,
        response_time_ms INT,
        checked_at DATETIME NOT NULL,
        is_working TINYINT(1) DEFAULT 1
    ) $charset_collate;

    CREATE TABLE IF NOT EXISTS $table_cron_log (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        action VARCHAR(100) NOT NULL,
        executed_at DATETIME NOT NULL,
        result TEXT,
        is_success TINYINT(1) DEFAULT 1
    ) $charset_collate;

    CREATE TABLE IF NOT EXISTS $table_aggregates (
        id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        offer_id BIGINT UNSIGNED NOT NULL,
        date DATE NOT NULL,
        clicks INT DEFAULT 0,
        unique_ips INT DEFAULT 0
    ) $charset_collate;
    ";

    dbDelta($sql);
}
affilink_tracker_install();
