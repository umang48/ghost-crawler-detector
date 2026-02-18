<?php
namespace GhostCrawlerDetector\Core;

class Deactivator {
    public static function deactivate() {
        // Clean up scheduled events if any
        wp_clear_scheduled_hook('gcd_cleanup_old_logs');
    }
}
