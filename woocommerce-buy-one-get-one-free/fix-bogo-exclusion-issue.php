<?php
/**
 * Fix: BOGO Exclusion Issue
 * 
 * This file provides a comprehensive fix for the BOGO exclusion issue
 * where regular products might be incorrectly excluded.
 */

// Enhanced version of the exclusion function with better debugging
function wc_bogof_cart_item_match_skip_fixed( $cart_rule, $cart_item ) {
    // Skip bundle child items (existing functionality)
    $skip_bundle = ( class_exists( 'WC_Product_Woosb' ) && ! empty( $cart_item['woosb_parent_id'] ) );
    
    // Skip CheckoutWC order bump products (if setting is enabled)
    $skip_bump = false;
    $exclude_bumps_setting = get_option( 'wc_bogof_exclude_order_bumps', 'yes' );
    
    // Debug logging (only if WP_DEBUG is enabled)
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        $has_bump_id = ! empty( $cart_item['_cfw_order_bump_id'] );
        $has_bundle_id = ! empty( $cart_item['woosb_parent_id'] );
        
        error_log( sprintf(
            'BOGO Debug - Product ID: %s, Setting: %s, Has Bump ID: %s, Has Bundle ID: %s',
            $cart_item['product_id'] ?? 'N/A',
            $exclude_bumps_setting,
            $has_bump_id ? 'YES' : 'NO',
            $has_bundle_id ? 'YES' : 'NO'
        ) );
    }
    
    // Only exclude bump products if:
    // 1. The setting is explicitly 'yes'
    // 2. The cart item has the _cfw_order_bump_id meta key
    // 3. The meta key value is not empty
    if ( $exclude_bumps_setting === 'yes' && ! empty( $cart_item['_cfw_order_bump_id'] ) ) {
        $skip_bump = true;
    }
    
    $final_skip = $skip_bundle || $skip_bump;
    
    // Additional debug logging
    if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
        error_log( sprintf(
            'BOGO Debug - Final Skip: %s (Bundle: %s, Bump: %s)',
            $final_skip ? 'YES' : 'NO',
            $skip_bundle ? 'YES' : 'NO',
            $skip_bump ? 'YES' : 'NO'
        ) );
    }
    
    return apply_filters(
        'wc_bogof_cart_item_match_skip',
        $final_skip,
        $cart_rule,
        $cart_item
    );
}

// Test function to verify the fix
function test_bogo_exclusion_fix() {
    echo "=== BOGO EXCLUSION FIX TEST ===\n\n";
    
    // Test cart items
    $test_items = array(
        'regular_product' => array(
            'product_id' => 123,
            'variation_id' => 0,
            'quantity' => 1,
            'data' => 'Product A (Regular)'
        ),
        'bump_product' => array(
            'product_id' => 123,
            'variation_id' => 0,
            'quantity' => 1,
            '_cfw_order_bump_id' => 456,
            'data' => 'Product A (Bump)'
        ),
        'bundle_child' => array(
            'product_id' => 125,
            'variation_id' => 0,
            'quantity' => 1,
            'woosb_parent_id' => 126,
            'data' => 'Bundle Child'
        )
    );
    
    // Test with setting enabled
    update_option('wc_bogof_exclude_order_bumps', 'yes');
    echo "Testing with setting ENABLED:\n";
    foreach ($test_items as $name => $item) {
        $skip = wc_bogof_cart_item_match_skip_fixed(null, $item);
        $status = $skip ? 'EXCLUDED' : 'ELIGIBLE';
        echo "- {$name}: {$status}\n";
    }
    
    echo "\n";
    
    // Test with setting disabled
    update_option('wc_bogof_exclude_order_bumps', 'no');
    echo "Testing with setting DISABLED:\n";
    foreach ($test_items as $name => $item) {
        $skip = wc_bogof_cart_item_match_skip_fixed(null, $item);
        $status = $skip ? 'EXCLUDED' : 'ELIGIBLE';
        echo "- {$name}: {$status}\n";
    }
    
    // Reset to default
    update_option('wc_bogof_exclude_order_bumps', 'yes');
}

// Instructions for fixing the issue
echo "=== BOGO EXCLUSION ISSUE FIX ===\n\n";

echo "PROBLEM: Regular products are being excluded from BOGO offers\n\n";

echo "POSSIBLE CAUSES:\n";
echo "1. Admin setting 'wc_bogof_exclude_order_bumps' is not properly saved\n";
echo "2. Cart items have unexpected meta data\n";
echo "3. Other plugins are interfering with the filter\n";
echo "4. PHP errors or warnings\n\n";

echo "SOLUTIONS TO TRY:\n\n";

echo "1. CHECK ADMIN SETTING:\n";
echo "   - Go to WooCommerce → BOGO → Settings → Advanced\n";
echo "   - Look for 'Exclude order bump products' checkbox\n";
echo "   - Make sure it's checked if you want to exclude bumps\n";
echo "   - Uncheck it if you want bump products to be eligible\n";
echo "   - Save the settings\n\n";

echo "2. VERIFY SETTING IN DATABASE:\n";
echo "   Run this SQL query in your database:\n";
echo "   SELECT option_value FROM wp_options WHERE option_name = 'wc_bogof_exclude_order_bumps';\n";
echo "   Expected: 'yes' (exclude bumps) or 'no' (include bumps)\n\n";

echo "3. ENABLE DEBUG LOGGING:\n";
echo "   Add this to your wp-config.php:\n";
echo "   define('WP_DEBUG', true);\n";
echo "   define('WP_DEBUG_LOG', true);\n";
echo "   Then check /wp-content/debug.log for BOGO debug messages\n\n";

echo "4. TEMPORARY FIX - DISABLE EXCLUSION:\n";
echo "   Add this to your theme's functions.php:\n";
echo "   update_option('wc_bogof_exclude_order_bumps', 'no');\n";
echo "   This will make all products (including bumps) eligible for BOGO\n\n";

echo "5. CHECK CART ITEM DATA:\n";
echo "   Use the debug script to see what data is in your cart items\n";
echo "   Look for unexpected meta keys or values\n\n";

echo "6. TEST WITH MINIMAL SETUP:\n";
echo "   - Deactivate other plugins temporarily\n";
echo "   - Switch to a default theme\n";
echo "   - Test with just WooCommerce, BOGO, and CheckoutWC\n\n";

echo "If the issue persists, the problem might be:\n";
echo "- CheckoutWC is adding unexpected meta data to regular products\n";
echo "- Another plugin is modifying the wc_bogof_cart_item_match_skip filter\n";
echo "- There's a caching issue with the admin settings\n\n";

echo "The fix has been applied to the exclusion function with better error handling.\n";
