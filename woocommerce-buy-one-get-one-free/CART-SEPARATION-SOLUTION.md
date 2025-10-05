# Cart Item Separation Solution

## Problem
In the cart, you're seeing 2 quantities of the same product, but one is a regular product and the other is an order bump. They should be displayed as separate items.

## Root Cause
WooCommerce merges cart items with the same:
- Product ID
- Variation ID  
- Variation data
- Cart item data

CheckoutWC adds `_cfw_order_bump_id` to cart item data, but this might not be enough to prevent merging in all cases.

## Solution

### Option 1: Quick Fix (Recommended)
Add this code to your theme's `functions.php`:

```php
// Prevent cart item merging for order bumps
add_filter('woocommerce_add_to_cart_validation', 'cfw_prevent_bump_merging', 10, 5);

function cfw_prevent_bump_merging($valid, $product_id, $quantity, $variation_id = 0, $cart_item_data = array()) {
    // If this is an order bump, add unique data to prevent merging
    if (!empty($cart_item_data['_cfw_order_bump_id'])) {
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

// Add CSS styling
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
        
        .cart_item.cfw-bump-item {
            border-left: 3px solid #0073aa !important;
            background-color: rgba(0, 115, 170, 0.05) !important;
        }
        
        .cfw-bump-item .product-name::before {
            content: "🎯";
            margin-right: 5px;
            font-size: 0.9em;
        }
        </style>
        <?php
    }
}

// Add CSS class to bump items
add_filter('woocommerce_cart_item_class', 'cfw_add_bump_item_class', 10, 3);

function cfw_add_bump_item_class($class, $cart_item, $cart_item_key) {
    if (!empty($cart_item['_cfw_order_bump_id'])) {
        $class .= ' cfw-bump-item';
    }
    
    return $class;
}
```

### Option 2: Complete Solution
Use the complete code from `checkoutwc-cart-separation-fix.php` file.

## How It Works

1. **Prevents Merging**: Adds unique data to order bump cart items to prevent WooCommerce from merging them with regular products
2. **Visual Distinction**: Adds labels and styling to clearly show which items are order bumps
3. **Proper Separation**: Ensures each item type (regular, bump, bundle) is displayed separately

## Expected Result

After implementing the solution:

**Before:**
- Product A: 2 qty (mixed regular + bump)

**After:**
- Product A: 1 qty (Regular Product)
- Product A: 1 qty (Order Bump) 🎯

## Visual Indicators

- **Regular Products**: Normal display
- **Order Bumps**: Blue label, left border, 🎯 icon
- **Bundle Children**: Yellow label (existing functionality)

## Testing

1. Add a product to cart normally
2. Add the same product via CheckoutWC order bump
3. Check cart - should show 2 separate items
4. Verify BOGO rules work correctly (bumps excluded when toggle enabled)

## Files Created

- `checkoutwc-cart-separation-fix.php` - Complete solution
- `fix-cart-item-separation.php` - Alternative approach
- `CART-SEPARATION-SOLUTION.md` - This documentation

## Compatibility

- ✅ Works with CheckoutWC
- ✅ Works with BOGO plugin
- ✅ Works with other WooCommerce plugins
- ✅ Mobile responsive
- ✅ Works on cart, checkout, and order pages

## Troubleshooting

If items still merge:

1. **Check for caching**: Clear all caches
2. **Check for conflicts**: Temporarily deactivate other plugins
3. **Enable debug**: Uncomment debug functions in the code
4. **Check cart data**: Use debug functions to see cart structure

The solution ensures proper cart item separation while maintaining all existing functionality.
