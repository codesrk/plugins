<?php
/**
 * Debug: BOGO Order Bump Exclusion Issue
 * 
 * This debug script helps identify why regular products might be excluded
 * from BOGO offers when they shouldn't be.
 */

// Debug function to check what's happening
function debug_bogof_exclusion($cart_item, $cart_rule = null) {
    echo "=== DEBUG: BOGO Cart Item Match Skip ===\n";
    echo "Cart Item Data:\n";
    print_r($cart_item);
    echo "\n";
    
    // Check admin setting
    $exclude_bumps_setting = get_option('wc_bogof_exclude_order_bumps', 'yes');
    echo "Admin Setting (wc_bogof_exclude_order_bumps): '{$exclude_bumps_setting}'\n";
    
    // Check bundle exclusion
    $skip_bundle = (class_exists('WC_Product_Woosb') && !empty($cart_item['woosb_parent_id']));
    echo "Skip Bundle: " . ($skip_bundle ? 'YES' : 'NO') . "\n";
    if (!empty($cart_item['woosb_parent_id'])) {
        echo "Bundle Parent ID: " . $cart_item['woosb_parent_id'] . "\n";
    }
    
    // Check bump exclusion
    $skip_bump = false;
    if ($exclude_bumps_setting === 'yes') {
        $skip_bump = !empty($cart_item['_cfw_order_bump_id']);
    }
    echo "Skip Bump: " . ($skip_bump ? 'YES' : 'NO') . "\n";
    if (!empty($cart_item['_cfw_order_bump_id'])) {
        echo "Bump ID: " . $cart_item['_cfw_order_bump_id'] . "\n";
    }
    
    // Final result
    $final_skip = $skip_bundle || $skip_bump;
    echo "Final Skip Result: " . ($final_skip ? 'YES (EXCLUDED)' : 'NO (ELIGIBLE)') . "\n";
    echo "=====================================\n\n";
    
    return $final_skip;
}

// Test different cart item scenarios
$test_cart_items = array(
    'regular_product' => array(
        'product_id' => 123,
        'variation_id' => 0,
        'quantity' => 1,
        'data' => 'Product A (Regular)'
    ),
    'regular_product_with_meta' => array(
        'product_id' => 124,
        'variation_id' => 0,
        'quantity' => 1,
        'data' => 'Product B (Regular)',
        'some_other_meta' => 'value'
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

echo "=== BOGO EXCLUSION DEBUG ===\n\n";

foreach ($test_cart_items as $item_name => $cart_item) {
    echo "Testing: {$item_name}\n";
    debug_bogof_exclusion($cart_item);
}

echo "=== POTENTIAL ISSUES TO CHECK ===\n";
echo "1. Is the admin setting 'wc_bogof_exclude_order_bumps' properly saved?\n";
echo "2. Are there any other plugins modifying the wc_bogof_cart_item_match_skip filter?\n";
echo "3. Is the cart item data structure different than expected?\n";
echo "4. Are there any PHP errors or warnings?\n\n";

echo "=== QUICK FIX SUGGESTIONS ===\n";
echo "1. Check WooCommerce → BOGO → Settings → Advanced\n";
echo "2. Make sure 'Exclude order bump products' is checked if you want to exclude bumps\n";
echo "3. Uncheck it if you want bump products to be eligible for BOGO\n";
echo "4. Save the settings\n\n";

echo "=== MANUAL SETTING CHECK ===\n";
echo "You can manually check the setting with this SQL query:\n";
echo "SELECT option_value FROM wp_options WHERE option_name = 'wc_bogof_exclude_order_bumps';\n";
echo "Expected values: 'yes' (exclude bumps) or 'no' (include bumps)\n";
