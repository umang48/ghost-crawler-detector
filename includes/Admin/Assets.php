<?php
namespace GhostCrawlerDetector\Admin;

class Assets {
    public function __construct() {
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
    }
    
    public function enqueue_assets($hook) {
        if ('toplevel_page_ghost-crawler-detector' !== $hook) {
            return;
        }
        
        $asset_file = GCD_PLUGIN_DIR . 'build/index.asset.php';
        
        if (file_exists($asset_file)) {
            $asset = include $asset_file;
            
            wp_enqueue_script(
                'gcd-dashboard',
                GCD_PLUGIN_URL . 'build/index.js',
                $asset['dependencies'],
                $asset['version'],
                true
            );
            
            wp_enqueue_style(
                'gcd-dashboard',
                GCD_PLUGIN_URL . 'build/index.css',
                ['wp-components'],
                $asset['version']
            );
        }
        
        wp_localize_script('gcd-dashboard', 'gcdData', [
            'apiUrl' => rest_url('ghost-crawler/v1'),
            'nonce' => wp_create_nonce('wp_rest')
        ]);
    }
}
