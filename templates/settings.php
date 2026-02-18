<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php echo esc_html__('Ghost Crawler Detector Settings', 'ghost-crawler-detector'); ?></h1>
    
    <?php settings_errors('gcd_messages'); ?>
    
    <form method="post" action="">
        <?php wp_nonce_field('gcd_save_settings', 'gcd_settings_nonce'); ?>
        
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="gcd_enabled"><?php esc_html_e('Enable Detection', 'ghost-crawler-detector'); ?></label>
                </th>
                <td>
                    <input type="checkbox" 
                           id="gcd_enabled" 
                           name="gcd_enabled" 
                           value="1" 
                           <?php checked(!empty($settings['enabled'])); ?>>
                    <p class="description">
                        <?php esc_html_e('Enable or disable crawler detection.', 'ghost-crawler-detector'); ?>
                    </p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="gcd_log_retention_days"><?php esc_html_e('Log Retention (Days)', 'ghost-crawler-detector'); ?></label>
                </th>
                <td>
                    <input type="number" 
                           id="gcd_log_retention_days" 
                           name="gcd_log_retention_days" 
                           value="<?php echo esc_attr($settings['log_retention_days'] ?? 90); ?>" 
                           min="1" 
                           max="365" 
                           class="small-text">
                    <p class="description">
                        <?php esc_html_e('Number of days to keep crawler logs.', 'ghost-crawler-detector'); ?>
                    </p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="gcd_crawlers"><?php esc_html_e('Crawler User Agents', 'ghost-crawler-detector'); ?></label>
                </th>
                <td>
                    <textarea id="gcd_crawlers" 
                              name="gcd_crawlers" 
                              rows="10" 
                              cols="50" 
                              class="large-text code"><?php 
                        echo esc_textarea(implode("\n", $settings['crawlers'] ?? [])); 
                    ?></textarea>
                    <p class="description">
                        <?php esc_html_e('One crawler user agent per line. These will be matched against incoming requests.', 'ghost-crawler-detector'); ?>
                    </p>
                </td>
            </tr>
        </table>
        
        <?php submit_button(); ?>
    </form>
</div>
