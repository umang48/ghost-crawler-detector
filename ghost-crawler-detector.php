<?php
/**
 * Plugin Name: Ghost Crawler Detector
 * Plugin URI: https://phptutorialpoints.in/ghost-crawler-detector
 * Description: Detects and logs AI crawler visits with a React-based analytics dashboard showing content risk scores.
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Umang Prajapati
 * Author URI: https://phptutorialpoints.in/
 * License: GPL v2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: ghost-crawler-detector
 * Domain Path: /languages
 */

// Prevent direct access
if (!defined('ABSPATH')) {
    exit;
}

// Define plugin constants
define('GCD_VERSION', '1.0.0');
define('GCD_PLUGIN_DIR', plugin_dir_path(__FILE__));
define('GCD_PLUGIN_URL', plugin_dir_url(__FILE__));
define('GCD_PLUGIN_BASENAME', plugin_basename(__FILE__));

// Autoloader
spl_autoload_register(function ($class) {
    $prefix = 'GhostCrawlerDetector\\';
    $base_dir = GCD_PLUGIN_DIR . 'includes/';
    
    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }
    
    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';
    
    if (file_exists($file)) {
        require $file;
    }
});

// Initialize plugin
function gcd_init() {
    GhostCrawlerDetector\Core\Plugin::get_instance();
}
add_action('plugins_loaded', 'gcd_init');

// Activation hook
register_activation_hook(__FILE__, ['GhostCrawlerDetector\\Core\\Activator', 'activate']);

// Deactivation hook
register_deactivation_hook(__FILE__, ['GhostCrawlerDetector\\Core\\Deactivator', 'deactivate']);
