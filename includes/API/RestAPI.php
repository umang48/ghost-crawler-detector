<?php
namespace GhostCrawlerDetector\API;

class RestAPI {
    public function __construct() {
        add_action('rest_api_init', [$this, 'register_routes']);
    }
    
    public function register_routes() {
        register_rest_route('ghost-crawler/v1', '/stats', [
            'methods' => 'GET',
            'callback' => [$this, 'get_stats'],
            'permission_callback' => [$this, 'check_permission']
        ]);
        
        register_rest_route('ghost-crawler/v1', '/logs', [
            'methods' => 'GET',
            'callback' => [$this, 'get_logs'],
            'permission_callback' => [$this, 'check_permission']
        ]);
        
        register_rest_route('ghost-crawler/v1', '/content-risk', [
            'methods' => 'GET',
            'callback' => [$this, 'get_content_risk'],
            'permission_callback' => [$this, 'check_permission']
        ]);
    }
    
    public function check_permission() {
        return current_user_can('manage_options');
    }
    
    public function get_stats($request) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'gcd_crawler_logs';
        
        $total_visits = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        
        $crawler_breakdown = $wpdb->get_results(
            "SELECT crawler_type, COUNT(*) as count 
             FROM $table_name 
             GROUP BY crawler_type 
             ORDER BY count DESC",
            ARRAY_A
        );
        
        $recent_activity = $wpdb->get_results(
            "SELECT DATE(detected_at) as date, COUNT(*) as count 
             FROM $table_name 
             WHERE detected_at >= DATE_SUB(NOW(), INTERVAL 30 DAY)
             GROUP BY DATE(detected_at) 
             ORDER BY date ASC",
            ARRAY_A
        );
        
        return rest_ensure_response([
            'total_visits' => (int) $total_visits,
            'crawler_breakdown' => $crawler_breakdown,
            'recent_activity' => $recent_activity
        ]);
    }
    
    public function get_logs($request) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'gcd_crawler_logs';
        
        $page = max(1, (int) $request->get_param('page'));
        $per_page = 20;
        $offset = ($page - 1) * $per_page;
        
        $logs = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name ORDER BY detected_at DESC LIMIT %d OFFSET %d",
                $per_page,
                $offset
            ),
            ARRAY_A
        );
        
        $total = $wpdb->get_var("SELECT COUNT(*) FROM $table_name");
        
        return rest_ensure_response([
            'logs' => $logs,
            'total' => (int) $total,
            'pages' => ceil($total / $per_page)
        ]);
    }
    
    public function get_content_risk($request) {
        global $wpdb;
        $table_name = $wpdb->prefix . 'gcd_crawler_logs';
        
        $results = $wpdb->get_results(
            "SELECT post_id, COUNT(*) as visit_count, 
                    COUNT(DISTINCT crawler_type) as crawler_count
             FROM $table_name 
             WHERE post_id IS NOT NULL AND post_id > 0
             GROUP BY post_id 
             ORDER BY visit_count DESC 
             LIMIT 50",
            ARRAY_A
        );
        
        $content_risk = [];
        foreach ($results as $row) {
            $post = get_post($row['post_id']);
            if ($post) {
                $risk_score = min(100, ($row['visit_count'] * 10) + ($row['crawler_count'] * 5));
                
                $content_risk[] = [
                    'post_id' => (int) $row['post_id'],
                    'title' => $post->post_title,
                    'url' => get_permalink($post->ID),
                    'visit_count' => (int) $row['visit_count'],
                    'crawler_count' => (int) $row['crawler_count'],
                    'risk_score' => $risk_score
                ];
            }
        }
        
        return rest_ensure_response($content_risk);
    }
}
