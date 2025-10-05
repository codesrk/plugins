<?php
/**
 * CheckoutWC Cart Item Separation Fix
 * 
 * This file provides a fix to ensure order bump products are displayed
 * as separate items in the cart, distinct from regular products.
 * 
 * Add this code to your theme's functions.php or create as a plugin.
 */

// Prevent cart item merging for order bumps
add_filter('woocommerce_add_to_cart_validation', 'cfw_prevent_bump_merging', 10, 5);

function cfw_prevent_bump_merging($valid, $product_id, $quantity, $variation_id = 0, $cart_item_data = array()) {
    // If this is an order bump, add unique data to prevent merging
    if (!empty($cart_item_data['_cfw_order_bump_id'])) {
        // Add timestamp and random string to ensure uniqueness
        $cart_item_data['_cfw_bump_timestamp'] = time();
        $cart_item_data['_cfw_bump_unique'] = wp_generate_password(8, false);
    }
    
    return $valid;
}

// Modify cart item display to show bumps as separate items
add_filter('woocommerce_cart_item_name', 'cfw_modify_cart_item_display', 10, 3);

function cfw_modify_cart_item_display($product_name, $cart_item, $cart_item_key) {
    // Add visual distinction for order bump products
    if (!empty($cart_item['_cfw_order_bump_id'])) {
        $bump_id = $cart_item['_cfw_order_bump_id'];
        
        // Get bump title if available
        $bump_title = get_the_title($bump_id);
        if ($bump_title && $bump_title !== 'Auto Draft') {
            $label = $bump_title;
        } else {
            $label = __('Order Bump', 'checkout-for-woocommerce');
        }
        
        $product_name .= ' <span class="cfw-order-bump-label" style="color: #0073aa; font-size: 0.85em; font-weight: 500;">(' . esc_html($label) . ')</span>';
    }
    
    return $product_name;
}

// Add CSS styling for order bump items
add_action('wp_head', 'cfw_add_bump_styling');

function cfw_add_bump_styling() {
    if (is_cart() || is_checkout() || is_wc_endpoint_url('order-received')) {
        ?>
        <style>
        .cfw-order-bump-label {
            color: #0073aa !important;
            font-size: 0.85em !important;
            font-weight: 500 !important;
            font-style: italic !important;
            margin-left: 5px;
        }
        
        .cart_item.cfw-bump-item,
        .woocommerce-table__line-item.cfw-bump-item {
            border-left: 3px solid #0073aa !important;
            background-color: rgba(0, 115, 170, 0.05) !important;
        }
        
        .cfw-bump-item .product-name {
            position: relative;
        }
        
        .cfw-bump-item .product-name::before {
            content: "🎯";
            margin-right: 5px;
            font-size: 0.9em;
        }
        
        /* Mobile responsive */
        @media (max-width: 768px) {
            .cfw-order-bump-label {
                display: block;
                margin-left: 0;
                margin-top: 2px;
            }
        }
        </style>
        <?php
    }
}

// Add CSS class to bump items for styling
add_filter('woocommerce_cart_item_class', 'cfw_add_bump_item_class', 10, 3);

function cfw_add_bump_item_class($class, $cart_item, $cart_item_key) {
    if (!empty($cart_item['_cfw_order_bump_id'])) {
        $class .= ' cfw-bump-item';
    }
    
    return $class;
}

// Also add class to order items
add_filter('woocommerce_order_item_class', 'cfw_add_bump_order_item_class', 10, 3);

function cfw_add_bump_order_item_class($class, $item, $order) {
    if ($item->get_meta('_cfw_order_bump_id')) {
        $class .= ' cfw-bump-item';
    }
    
    return $class;
}

// Modify order item display
add_filter('woocommerce_order_item_name', 'cfw_modify_order_item_display', 10, 3);

function cfw_modify_order_item_display($product_name, $item, $is_visible) {
    $bump_id = $item->get_meta('_cfw_order_bump_id');
    
    if ($bump_id) {
        $bump_title = get_the_title($bump_id);
        if ($bump_title && $bump_title !== 'Auto Draft') {
            $label = $bump_title;
        } else {
            $label = __('Order Bump', 'checkout-for-woocommerce');
        }
        
        $product_name .= ' <span class="cfw-order-bump-label">(' . esc_html($label) . ')</span>';
    }
    
    return $product_name;
}

// Debug function to show cart structure (remove in production)
function cfw_debug_cart_structure() {
    if (current_user_can('manage_woocommerce') && (is_cart() || is_checkout())) {
        echo '<div style="background: #f0f0f0; padding: 15px; margin: 15px 0; border: 2px solid #0073aa; border-radius: 5px;">';
        echo '<h4 style="color: #0073aa; margin-top: 0;">🔍 Cart Items Debug (CheckoutWC)</h4>';
        
        $regular_count = 0;
        $bump_count = 0;
        $bundle_count = 0;
        
        foreach (WC()->cart->get_cart() as $cart_item_key => $cart_item) {
            $product_name = $cart_item['data']->get_name();
            $product_id = $cart_item['product_id'];
            $quantity = $cart_item['quantity'];
            
            echo '<div style="margin: 8px 0; padding: 8px; background: white; border: 1px solid #ddd; border-radius: 3px;">';
            echo '<strong>📦 ' . esc_html($product_name) . '</strong><br>';
            echo 'Product ID: ' . $product_id . ' | Quantity: ' . $quantity . '<br>';
            echo 'Cart Key: ' . substr($cart_item_key, 0, 20) . '...<br>';
            
            if (!empty($cart_item['_cfw_order_bump_id'])) {
                echo '<span style="color: #0073aa; font-weight: bold;">🎯 Order Bump ID: ' . $cart_item['_cfw_order_bump_id'] . '</span><br>';
                $bump_count++;
            } elseif (!empty($cart_item['woosb_parent_id'])) {
                echo '<span style="color: #ffc107; font-weight: bold;">📦 Bundle Child (Parent: ' . $cart_item['woosb_parent_id'] . ')</span><br>';
                $bundle_count++;
            } else {
                echo '<span style="color: #28a745; font-weight: bold;">✅ Regular Product</span><br>';
                $regular_count++;
            }
            
            echo '</div>';
        }
        
        echo '<div style="background: #e9ecef; padding: 10px; border-radius: 3px; margin-top: 10px;">';
        echo '<strong>Summary:</strong> ';
        echo $regular_count . ' Regular, ';
        echo $bump_count . ' Order Bumps, ';
        echo $bundle_count . ' Bundle Children';
        echo '</div>';
        
        echo '</div>';
    }
}

// Uncomment to enable debug (remove in production)
// add_action('woocommerce_before_cart', 'cfw_debug_cart_structure');
// add_action('woocommerce_before_checkout_form', 'cfw_debug_cart_structure');

/**
 * Ensure proper cart item separation by modifying the cart ID generation
 */
add_filter('woocommerce_cart_item_data_hash', 'cfw_modify_cart_hash_for_bumps', 10, 2);

function cfw_modify_cart_hash_for_bumps($hash, $cart_item_data) {
    // Add bump ID to hash to ensure separation
    if (!empty($cart_item_data['_cfw_order_bump_id'])) {
        $hash .= '_cfw_bump_' . $cart_item_data['_cfw_order_bump_id'];
    }
    
    return $hash;
}

/**
 * Add admin notice with instructions
 */
add_action('admin_notices', 'cfw_cart_separation_admin_notice');

function cfw_cart_separation_admin_notice() {
    if (current_user_can('manage_woocommerce') && isset($_GET['page']) && $_GET['page'] === 'wc-settings') {
        echo '<div class="notice notice-info is-dismissible">';
        echo '<p><strong>CheckoutWC Cart Separation:</strong> Order bump products will now display as separate items in the cart, distinguished from regular products with visual labels.</p>';
        echo '</div>';
    }
}
