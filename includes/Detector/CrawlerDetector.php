<?php
namespace GhostCrawlerDetector\Detector;

class CrawlerDetector {
    private $settings;
    
    public function __construct() {
        $this->settings = get_option('gcd_settings', []);
    }
    
    public function check_and_log() {
        if (empty($this->settings['enabled'])) {
            return;
        }
        
        $user_agent = $this->get_user_agent();
        if (empty($user_agent)) {
            return;
        }
        
        $crawler_type = $this->identify_crawler($user_agent);
        if ($crawler_type) {
            $this->log_visit($user_agent, $crawler_type);
        }
    }
    
    private function get_user_agent() {
        return isset($_SERVER['HTTP_USER_AGENT']) 
            ? sanitize_text_field(wp_unslash($_SERVER['HTTP_USER_AGENT'])) 
            : '';
    }
    
    private function identify_crawler($user_agent) {
        $crawlers = $this->settings['crawlers'] ?? [];
        
        foreach ($crawlers as $crawler) {
            if (stripos($user_agent, $crawler) !== false) {
                return sanitize_text_field($crawler);
            }
        }
        
        return false;
    }
    
    private function log_visit($user_agent, $crawler_type) {
        global $wpdb;
        
        $table_name = $wpdb->prefix . 'gcd_crawler_logs';
        
        $data = [
            'user_agent' => substr($user_agent, 0, 500),
            'crawler_type' => $crawler_type,
            'ip_address' => $this->get_ip_address(),
            'url' => $this->get_current_url(),
            'post_id' => get_queried_object_id(),
            'referer' => $this->get_referer(),
            'detected_at' => current_time('mysql')
        ];
        
        $wpdb->insert(
            $table_name,
            $data,
            ['%s', '%s', '%s', '%s', '%d', '%s', '%s']
        );
    }
    
    private function get_ip_address() {
        $ip = '';
        
        if (!empty($_SERVER['HTTP_CLIENT_IP'])) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif (!empty($_SERVER['HTTP_X_FORWARDED_FOR'])) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } elseif (!empty($_SERVER['REMOTE_ADDR'])) {
            $ip = $_SERVER['REMOTE_ADDR'];
        }
        
        return sanitize_text_field(wp_unslash($ip));
    }
    
    private function get_current_url() {
        $url = home_url(add_query_arg(null, null));
        return substr(esc_url_raw($url), 0, 500);
    }
    
    private function get_referer() {
        return isset($_SERVER['HTTP_REFERER']) 
            ? substr(esc_url_raw(wp_unslash($_SERVER['HTTP_REFERER'])), 0, 500)
            : null;
    }
}
