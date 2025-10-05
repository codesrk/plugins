<?php
/**
 * Temporary Debug: Add this to your theme's functions.php or as a plugin
 * to debug the BOGO exclusion issue
 */

// Add debug logging to the BOGO exclusion function
add_filter('wc_bogof_cart_item_match_skip', function($skip, $cart_rule, $cart_item) {
    // Only log if WP_DEBUG is enabled
    if (defined('WP_DEBUG') && WP_DEBUG) {
        $exclude_bumps_setting = get_option('wc_bogof_exclude_order_bumps', 'yes');
        $has_bump_id = !empty($cart_item['_cfw_order_bump_id']);
        $has_bundle_id = !empty($cart_item['woosb_parent_id']);
        
        error_log('BOGO Debug - Skip: ' . ($skip ? 'YES' : 'NO') . 
                 ', Setting: ' . $exclude_bumps_setting . 
                 ', Has Bump ID: ' . ($has_bump_id ? 'YES' : 'NO') . 
                 ', Has Bundle ID: ' . ($has_bundle_id ? 'YES' : 'NO') . 
                 ', Product ID: ' . ($cart_item['product_id'] ?? 'N/A'));
    }
    
    return $skip;
}, 10, 3);

// Add debug info to admin notices
add_action('admin_notices', function() {
    if (current_user_can('manage_woocommerce')) {
        $exclude_bumps_setting = get_option('wc_bogof_exclude_order_bumps', 'yes');
        echo '<div class="notice notice-info"><p>';
        echo '<strong>BOGO Debug Info:</strong> wc_bogof_exclude_order_bumps = "' . esc_html($exclude_bumps_setting) . '"';
        echo '</p></div>';
    }
});
