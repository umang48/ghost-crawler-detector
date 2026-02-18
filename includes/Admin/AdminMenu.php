<?php
namespace GhostCrawlerDetector\Admin;

class AdminMenu {
    public function __construct() {
        add_action('admin_menu', [$this, 'add_menu']);
    }
    
    public function add_menu() {
        add_menu_page(
            __('Ghost Crawler Detector', 'ghost-crawler-detector'),
            __('Ghost Crawler', 'ghost-crawler-detector'),
            'manage_options',
            'ghost-crawler-detector',
            [$this, 'render_dashboard'],
            'dashicons-shield-alt',
            30
        );
        
        add_submenu_page(
            'ghost-crawler-detector',
            __('Settings', 'ghost-crawler-detector'),
            __('Settings', 'ghost-crawler-detector'),
            'manage_options',
            'ghost-crawler-settings',
            [$this, 'render_settings']
        );
    }
    
    public function render_dashboard() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'ghost-crawler-detector'));
        }
        
        echo '<div class="wrap">';
        echo '<h1>' . esc_html__('Ghost Crawler Detector', 'ghost-crawler-detector') . '</h1>';
        echo '<div id="gcd-dashboard-root"></div>';
        echo '</div>';
    }
    
    public function render_settings() {
        if (!current_user_can('manage_options')) {
            wp_die(__('You do not have sufficient permissions to access this page.', 'ghost-crawler-detector'));
        }
        
        if (isset($_POST['gcd_settings_nonce']) && wp_verify_nonce($_POST['gcd_settings_nonce'], 'gcd_save_settings')) {
            $this->save_settings();
        }
        
        $settings = get_option('gcd_settings', []);
        include GCD_PLUGIN_DIR . 'templates/settings.php';
    }
    
    private function save_settings() {
        $settings = [
            'enabled' => isset($_POST['gcd_enabled']),
            'log_retention_days' => absint($_POST['gcd_log_retention_days'] ?? 90),
            'crawlers' => array_map('sanitize_text_field', 
                array_filter(explode("\n", $_POST['gcd_crawlers'] ?? ''))
            )
        ];
        
        update_option('gcd_settings', $settings);
        
        add_settings_error(
            'gcd_messages',
            'gcd_message',
            __('Settings saved successfully.', 'ghost-crawler-detector'),
            'updated'
        );
    }
}
