<?php
/**
 * Demo: CheckoutWC Order Bump Exclusion from BOGO Rules
 * 
 * This demonstrates how the modified BOGO plugin handles:
 * 1. Order bump products are EXCLUDED from BOGO offers
 * 2. Regular products (same product) are INCLUDED in BOGO offers
 */

// Simulate cart items for testing
$test_scenarios = array(
    'scenario_1' => array(
        'name' => 'Same Product: Regular vs Bump',
        'cart_items' => array(
            // Regular product added to cart normally
            array(
                'product_id' => 123,
                'variation_id' => 0,
                'quantity' => 1,
                'data' => 'Product A (Regular)',
                'description' => 'Added via normal add-to-cart'
            ),
            // Same product added as order bump
            array(
                'product_id' => 123,
                'variation_id' => 0,
                'quantity' => 1,
                '_cfw_order_bump_id' => 456,
                'data' => 'Product A (Bump)',
                'description' => 'Added via CheckoutWC order bump'
            )
        )
    ),
    
    'scenario_2' => array(
        'name' => 'Different Products: Regular vs Bump',
        'cart_items' => array(
            // Regular product
            array(
                'product_id' => 123,
                'variation_id' => 0,
                'quantity' => 1,
                'data' => 'Product A (Regular)',
                'description' => 'Added via normal add-to-cart'
            ),
            // Different product as bump
            array(
                'product_id' => 124,
                'variation_id' => 0,
                'quantity' => 1,
                '_cfw_order_bump_id' => 457,
                'data' => 'Product B (Bump)',
                'description' => 'Added via CheckoutWC order bump'
            )
        )
    ),
    
    'scenario_3' => array(
        'name' => 'Bundle Child vs Regular vs Bump',
        'cart_items' => array(
            // Bundle child item
            array(
                'product_id' => 125,
                'variation_id' => 0,
                'quantity' => 1,
                'woosb_parent_id' => 126,
                'data' => 'Bundle Child',
                'description' => 'Bundle child item'
            ),
            // Regular product
            array(
                'product_id' => 123,
                'variation_id' => 0,
                'quantity' => 1,
                'data' => 'Product A (Regular)',
                'description' => 'Added via normal add-to-cart'
            ),
            // Bump product
            array(
                'product_id' => 123,
                'variation_id' => 0,
                'quantity' => 1,
                '_cfw_order_bump_id' => 458,
                'data' => 'Product A (Bump)',
                'description' => 'Added via CheckoutWC order bump'
            )
        )
    )
);

// Mock function to simulate wc_bogof_cart_item_match_skip
function simulate_bogof_skip_check($cart_item) {
    // Skip bundle child items
    $skip_bundle = (class_exists('WC_Product_Woosb') && !empty($cart_item['woosb_parent_id']));
    
    // Skip CheckoutWC order bump products
    $skip_bump = !empty($cart_item['_cfw_order_bump_id']);
    
    return $skip_bundle || $skip_bump;
}

echo "=== CheckoutWC Order Bump Exclusion from BOGO Rules Demo ===\n\n";

foreach ($test_scenarios as $scenario_key => $scenario) {
    echo "SCENARIO: {$scenario['name']}\n";
    echo str_repeat("=", 50) . "\n";
    
    foreach ($scenario['cart_items'] as $index => $cart_item) {
        $should_skip = simulate_bogof_skip_check($cart_item);
        $bogo_status = $should_skip ? "EXCLUDED from BOGO" : "ELIGIBLE for BOGO";
        
        echo "Item " . ($index + 1) . ": {$cart_item['data']}\n";
        echo "  Product ID: {$cart_item['product_id']}\n";
        echo "  Description: {$cart_item['description']}\n";
        
        if (isset($cart_item['variation_id']) && $cart_item['variation_id']) {
            echo "  Variation ID: {$cart_item['variation_id']}\n";
        }
        
        if (isset($cart_item['woosb_parent_id'])) {
            echo "  Bundle Parent ID: {$cart_item['woosb_parent_id']}\n";
        }
        
        if (isset($cart_item['_cfw_order_bump_id'])) {
            echo "  Bump ID: {$cart_item['_cfw_order_bump_id']}\n";
        }
        
        echo "  BOGO Status: {$bogo_status}\n";
        echo "\n";
    }
    
    echo "\n";
}

echo "=== KEY BEHAVIORS ===\n";
echo "✅ Regular products are ELIGIBLE for BOGO offers\n";
echo "❌ Order bump products are EXCLUDED from BOGO offers\n";
echo "❌ Bundle child items are EXCLUDED from BOGO offers (existing functionality)\n";
echo "✅ Same product can be both regular (eligible) and bump (excluded)\n";
echo "✅ Different products work independently\n\n";

echo "=== PRACTICAL EXAMPLE ===\n";
echo "If you have a BOGO rule for Product A:\n";
echo "- Customer adds Product A normally → ELIGIBLE for BOGO\n";
echo "- Customer adds Product A via order bump → NOT eligible for BOGO\n";
echo "- Customer adds Product A normally + Product A via bump → Only regular one counts for BOGO\n";
echo "- Customer can still get BOGO offer on the regular Product A\n\n";

echo "This prevents customers from getting unintended double discounts while\n";
echo "maintaining the intended BOGO functionality for regular purchases.\n";
