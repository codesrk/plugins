<?php
/**
 * Test: Order Bump Exclusion Toggle Functionality
 * 
 * This demonstrates how the admin toggle setting controls
 * whether order bump products are excluded from BOGO rules.
 */

// Simulate the wc_bogof_cart_item_match_skip function with toggle support
function simulate_bogof_skip_with_toggle($cart_item, $exclude_bumps_enabled = true) {
    // Skip bundle child items
    $skip_bundle = (class_exists('WC_Product_Woosb') && !empty($cart_item['woosb_parent_id']));
    
    // Skip CheckoutWC order bump products (if setting is enabled)
    $skip_bump = false;
    if ($exclude_bumps_enabled) {
        $skip_bump = !empty($cart_item['_cfw_order_bump_id']);
    }
    
    return $skip_bundle || $skip_bump;
}

// Test cart items
$test_cart_items = array(
    'regular_product' => array(
        'product_id' => 123,
        'variation_id' => 0,
        'quantity' => 1,
        'data' => 'Product A (Regular)',
        'description' => 'Added via normal add-to-cart'
    ),
    'bump_product' => array(
        'product_id' => 123,
        'variation_id' => 0,
        'quantity' => 1,
        '_cfw_order_bump_id' => 456,
        'data' => 'Product A (Bump)',
        'description' => 'Added via CheckoutWC order bump'
    ),
    'bundle_child' => array(
        'product_id' => 124,
        'variation_id' => 0,
        'quantity' => 1,
        'woosb_parent_id' => 125,
        'data' => 'Bundle Child',
        'description' => 'Bundle child item'
    )
);

echo "=== Order Bump Exclusion Toggle Test ===\n\n";

// Test with toggle ENABLED (default behavior)
echo "SCENARIO 1: Toggle ENABLED (wc_bogof_exclude_order_bumps = 'yes')\n";
echo str_repeat("=", 60) . "\n";

foreach ($test_cart_items as $item_name => $cart_item) {
    $should_skip = simulate_bogof_skip_with_toggle($cart_item, true);
    $bogo_status = $should_skip ? "EXCLUDED from BOGO" : "ELIGIBLE for BOGO";
    
    echo "Item: {$cart_item['data']}\n";
    echo "  Description: {$cart_item['description']}\n";
    echo "  BOGO Status: {$bogo_status}\n";
    echo "\n";
}

echo "\n";

// Test with toggle DISABLED
echo "SCENARIO 2: Toggle DISABLED (wc_bogof_exclude_order_bumps = 'no')\n";
echo str_repeat("=", 60) . "\n";

foreach ($test_cart_items as $item_name => $cart_item) {
    $should_skip = simulate_bogof_skip_with_toggle($cart_item, false);
    $bogo_status = $should_skip ? "EXCLUDED from BOGO" : "ELIGIBLE for BOGO";
    
    echo "Item: {$cart_item['data']}\n";
    echo "  Description: {$cart_item['description']}\n";
    echo "  BOGO Status: {$bogo_status}\n";
    echo "\n";
}

echo "\n=== SUMMARY ===\n";
echo "Toggle ENABLED (default):\n";
echo "  ✅ Regular products: ELIGIBLE for BOGO\n";
echo "  ❌ Order bump products: EXCLUDED from BOGO\n";
echo "  ❌ Bundle child items: EXCLUDED from BOGO (always)\n\n";

echo "Toggle DISABLED:\n";
echo "  ✅ Regular products: ELIGIBLE for BOGO\n";
echo "  ✅ Order bump products: ELIGIBLE for BOGO\n";
echo "  ❌ Bundle child items: EXCLUDED from BOGO (always)\n\n";

echo "=== ADMIN INTERFACE ===\n";
echo "The toggle can be found in:\n";
echo "WooCommerce → BOGO → Settings → Advanced → 'Exclude order bump products'\n\n";

echo "When enabled (default):\n";
echo "- Prevents customers from getting BOGO benefits on bump products\n";
echo "- Maintains separation between regular and bump purchases\n";
echo "- Prevents unintended double discounts\n\n";

echo "When disabled:\n";
echo "- Order bump products become eligible for BOGO offers\n";
echo "- Same product can trigger BOGO whether added regularly or as bump\n";
echo "- May result in unintended double discounts\n\n";

echo "=== RECOMMENDATION ===\n";
echo "Keep the toggle ENABLED (default) to prevent customers from\n";
echo "getting unintended BOGO benefits on order bump products.\n";
