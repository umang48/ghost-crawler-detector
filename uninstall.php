<?php
/**
 * Uninstall script
 */

if (!defined('WP_UNINSTALL_PLUGIN')) {
    exit;
}

global $wpdb;

// Delete options
delete_option('gcd_settings');
delete_option('gcd_version');

// Drop custom table
$table_name = $wpdb->prefix . 'gcd_crawler_logs';
$wpdb->query("DROP TABLE IF EXISTS $table_name");

// Clear scheduled events
wp_clear_scheduled_hook('gcd_cleanup_old_logs');
