<?php
/**
 * Fix: Cart Item Separation for Order Bumps vs Regular Products
 * 
 * This solution ensures that order bump products and regular products
 * are displayed as separate items in the cart, even if they're the same product.
 */

// Add this to your theme's functions.php or create as a plugin

/**
 * Prevent WooCommerce from merging cart items with different metadata
 * This ensures order bump products stay separate from regular products
 */
add_filter('woocommerce_add_to_cart_validation', 'prevent_cart_item_merging_for_bumps', 10, 5);

function prevent_cart_item_merging_for_bumps($valid, $product_id, $quantity, $variation_id = 0, $cart_item_data = array()) {
    // If this is an order bump product, ensure it doesn't merge with regular products
    if (!empty($cart_item_data['_cfw_order_bump_id'])) {
        // Add a unique identifier to prevent merging
        $cart_item_data['_cfw_bump_unique_id'] = uniqid('bump_', true);
    }
    
    return $valid;
}

/**
 * Modify cart item display to show order bumps as separate items
 */
add_filter('woocommerce_cart_item_name', 'modify_cart_item_name_for_bumps', 10, 3);

function modify_cart_item_name_for_bumps($product_name, $cart_item, $cart_item_key) {
    // If this is an order bump product, add a label to distinguish it
    if (!empty($cart_item['_cfw_order_bump_id'])) {
        $bump_id = $cart_item['_cfw_order_bump_id'];
        $product_name .= ' <span class="cfw-bump-label" style="color: #0073aa; font-size: 0.9em;">(' . __('Order Bump', 'checkout-for-woocommerce') . ')</span>';
    }
    
    return $product_name;
}

/**
 * Add custom CSS to style the bump labels
 */
add_action('wp_head', 'add_bump_separation_styles');

function add_bump_separation_styles() {
    if (is_cart() || is_checkout()) {
        echo '<style>
        .cfw-bump-label {
            color: #0073aa !important;
            font-size: 0.9em !important;
            font-weight: normal !important;
            font-style: italic !important;
        }
        .cart_item.cfw-bump-item {
            border-left: 3px solid #0073aa;
            background-color: #f8f9fa;
        }
        </style>';
    }
}

/**
 * Add CSS class to bump cart items for styling
 */
add_filter('woocommerce_cart_item_class', 'add_bump_cart_item_class', 10, 3);

function add_bump_cart_item_class($class, $cart_item, $cart_item_key) {
    if (!empty($cart_item['_cfw_order_bump_id'])) {
        $class .= ' cfw-bump-item';
    }
    
    return $class;
}

/**
 * Debug function to show cart item details
 */
function debug_cart_items() {
    if (current_user_can('manage_woocommerce') && (is_cart() || is_checkout())) {
        echo '<div style="background: #f0f0f0; padding: 10px; margin: 10px 0; border: 1px solid #ccc;">';
        echo '<h4>Cart Items Debug:</h4>';
        
        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            echo '<div style="margin: 5px 0; padding: 5px; background: white; border: 1px solid #ddd;">';
            echo '<strong>Product:</strong> ' . $cart_item['data']->get_name() . '<br>';
            echo '<strong>Product ID:</strong> ' . $cart_item['product_id'] . '<br>';
            echo '<strong>Quantity:</strong> ' . $cart_item['quantity'] . '<br>';
            echo '<strong>Cart Item Key:</strong> ' . $cart_item_key . '<br>';
            
            if (!empty($cart_item['_cfw_order_bump_id'])) {
                echo '<strong>Order Bump ID:</strong> ' . $cart_item['_cfw_order_bump_id'] . '<br>';
                echo '<strong>Type:</strong> <span style="color: #0073aa;">Order Bump</span><br>';
            } else {
                echo '<strong>Type:</strong> <span style="color: #28a745;">Regular Product</span><br>';
            }
            
            if (!empty($cart_item['woosb_parent_id'])) {
                echo '<strong>Bundle Parent ID:</strong> ' . $cart_item['woosb_parent_id'] . '<br>';
                echo '<strong>Type:</strong> <span style="color: #ffc107;">Bundle Child</span><br>';
            }
            
            echo '</div>';
        }
        
        echo '</div>';
    }
}

// Uncomment the line below to show debug info (remove in production)
// add_action('woocommerce_before_cart', 'debug_cart_items');
// add_action('woocommerce_before_checkout_form', 'debug_cart_items');

/**
 * Alternative solution: Force separate cart items by modifying the cart ID generation
 */
add_filter('woocommerce_cart_item_data_hash', 'modify_cart_item_hash_for_bumps', 10, 2);

function modify_cart_item_hash_for_bumps($hash, $cart_item_data) {
    // If this is an order bump, add the bump ID to the hash to ensure separation
    if (!empty($cart_item_data['_cfw_order_bump_id'])) {
        $hash .= '_bump_' . $cart_item_data['_cfw_order_bump_id'];
    }
    
    return $hash;
}

/**
 * Ensure cart item keys are unique for bumps
 */
add_filter('woocommerce_cart_item_key', 'ensure_unique_cart_keys_for_bumps', 10, 3);

function ensure_unique_cart_keys_for_bumps($cart_item_key, $cart_item, $cart_item_data) {
    // If this is an order bump, modify the key to ensure uniqueness
    if (!empty($cart_item['_cfw_order_bump_id'])) {
        $bump_id = $cart_item['_cfw_order_bump_id'];
        $cart_item_key = $cart_item_key . '_bump_' . $bump_id;
    }
    
    return $cart_item_key;
}
