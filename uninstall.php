<?php
if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

delete_option('affilink_tracker_db_version');
delete_option('affilink_cron_alert_email');
delete_option('affilink_cron_alert_mode');
delete_option('affilink_last_alert_cron');
delete_option('affilink_last_summary_cron');

global $wpdb;
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}affilink_click_log");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}affilink_offers");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}affilink_status_log");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}affilink_cron_log");
$wpdb->query("DROP TABLE IF EXISTS {$wpdb->prefix}affilink_click_aggregates");

$hooks = ['affilink_check_links_cron'];
foreach ($hooks as $hook) {
    $timestamp = wp_next_scheduled($hook);
    if ($timestamp) {
        wp_unschedule_event($timestamp, $hook);
    }
}
