<?php
namespace GhostCrawlerDetector\Core;

class Plugin {
    private static $instance = null;
    
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }
    
    private function __construct() {
        $this->init_hooks();
    }
    
    private function init_hooks() {
        add_action('init', [$this, 'load_textdomain']);
        add_action('init', [$this, 'detect_crawler']);
        
        if (is_admin()) {
            new \GhostCrawlerDetector\Admin\AdminMenu();
            new \GhostCrawlerDetector\Admin\Assets();
        }
        
        new \GhostCrawlerDetector\API\RestAPI();
    }
    
    public function load_textdomain() {
        load_plugin_textdomain(
            'ghost-crawler-detector',
            false,
            dirname(GCD_PLUGIN_BASENAME) . '/languages'
        );
    }
    
    public function detect_crawler() {
        $detector = new \GhostCrawlerDetector\Detector\CrawlerDetector();
        $detector->check_and_log();
    }
}
