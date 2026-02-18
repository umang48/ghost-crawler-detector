<?php
namespace GhostCrawlerDetector\Core;

class Activator {
    public static function activate() {
        global $wpdb;
        
        $charset_collate = $wpdb->get_charset_collate();
        $table_name = $wpdb->prefix . 'gcd_crawler_logs';
        
        $sql = "CREATE TABLE IF NOT EXISTS $table_name (
            id bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
            user_agent varchar(500) NOT NULL,
            crawler_type varchar(100) NOT NULL,
            ip_address varchar(45) NOT NULL,
            url varchar(500) NOT NULL,
            post_id bigint(20) UNSIGNED DEFAULT NULL,
            referer varchar(500) DEFAULT NULL,
            detected_at datetime NOT NULL,
            PRIMARY KEY  (id),
            KEY crawler_type (crawler_type),
            KEY post_id (post_id),
            KEY detected_at (detected_at)
        ) $charset_collate;";
        
        require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
        dbDelta($sql);
        
        // Set default options
        if (!get_option('gcd_settings')) {
            add_option('gcd_settings', [
                'enabled' => true,
                'log_retention_days' => 90,
                'crawlers' => self::get_default_crawlers()
            ]);
        }
        
        add_option('gcd_version', GCD_VERSION);
    }
    
    private static function get_default_crawlers() {
        return [
            'GPTBot',
            'ChatGPT-User',
            'CCBot',
            'Claude-Web',
            'ClaudeBot',
            'Google-Extended',
            'anthropic-ai',
            'Applebot-Extended',
            'cohere-ai',
            'Omgilibot',
            'FacebookBot',
            'Diffbot',
            'PerplexityBot'
        ];
    }
}
