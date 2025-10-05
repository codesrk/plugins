# CheckoutWC Order Bump Exclusion from BOGO Rules

## Overview

This modification to the WooCommerce Buy One Get One Free plugin adds an admin toggle to control whether CheckoutWC order bump products are excluded from BOGO (Buy One Get One) offers. When enabled, bump products are excluded while regular products remain eligible.

## Problem Solved

Without this modification, customers could potentially:
1. Add a product to cart normally (eligible for BOGO)
2. Add the same product via CheckoutWC order bump (also eligible for BOGO)
3. Get unintended double discounts or BOGO benefits

## Solution

The modification adds an admin toggle setting that allows you to control whether CheckoutWC order bump products are excluded from BOGO rule calculations. When enabled, it detects bump products using the `_cfw_order_bump_id` meta key and excludes them from BOGO offers.

## Implementation

### Modified Files
- `includes/wc-bogof-helper-functions.php` - Updated exclusion logic
- `includes/admin/class-wc-bogof-admin-settings.php` - Added admin toggle

### Modified Functions
- `wc_bogof_cart_item_match_skip()` - Updated to respect toggle setting
- `get_settings()` - Added new admin setting

### Code Changes

**Admin Settings (class-wc-bogof-admin-settings.php):**
```php
array(
    'title'   => __( 'Exclude order bump products', 'wc-buy-one-get-one-free' ),
    'desc'    => __( 'Exclude CheckoutWC order bump products from BOGO offers. When enabled, bump products will not trigger BOGO rules, but regular products will still be eligible.', 'wc-buy-one-get-one-free' ),
    'id'      => 'wc_bogof_exclude_order_bumps',
    'default' => 'yes',
    'type'    => 'checkbox',
),
```

**Exclusion Logic (wc-bogof-helper-functions.php):**
```php
function wc_bogof_cart_item_match_skip( $cart_rule, $cart_item ) {
    // Skip bundle child items.
    $skip_bundle = ( class_exists( 'WC_Product_Woosb' ) && ! empty( $cart_item['woosb_parent_id'] ) );
    
    // Skip CheckoutWC order bump products (if setting is enabled).
    $skip_bump = false;
    if ( get_option( 'wc_bogof_exclude_order_bumps', 'yes' ) === 'yes' ) {
        $skip_bump = ! empty( $cart_item['_cfw_order_bump_id'] );
    }
    
    return apply_filters(
        'wc_bogof_cart_item_match_skip',
        $skip_bundle || $skip_bump,
        $cart_rule,
        $cart_item
    );
}
```

## How It Works

1. **Admin Control**: Store administrators can toggle the exclusion on/off via the BOGO settings page
2. **Detection**: When enabled, the function checks for the presence of `_cfw_order_bump_id` in cart item data
3. **Exclusion**: If found and the setting is enabled, the cart item is marked to be skipped from BOGO rule calculations
4. **Preservation**: Regular products (without the bump ID) remain eligible for BOGO offers regardless of the setting

## Behavior Examples

### Scenario 1: Toggle ENABLED (Default)
- **Product A (Regular)**: Added via normal add-to-cart → ✅ ELIGIBLE for BOGO
- **Product A (Bump)**: Added via CheckoutWC order bump → ❌ EXCLUDED from BOGO
- **Bundle Child**: Always excluded (existing functionality)

### Scenario 2: Toggle DISABLED
- **Product A (Regular)**: Added via normal add-to-cart → ✅ ELIGIBLE for BOGO
- **Product A (Bump)**: Added via CheckoutWC order bump → ✅ ELIGIBLE for BOGO
- **Bundle Child**: Always excluded (existing functionality)

### Scenario 3: Mixed Cart (Toggle Enabled)
- **Bundle Child**: Always excluded (existing functionality)
- **Regular Product**: Eligible for BOGO
- **Bump Product**: Excluded from BOGO

## Benefits

1. **Admin Control**: Store administrators can easily toggle the feature on/off
2. **Prevents Double Discounts**: When enabled, customers can't get BOGO benefits on bump products
3. **Maintains BOGO Logic**: Regular products continue to work with BOGO rules regardless of setting
4. **Clean Separation**: Clear distinction between regular and bump products when enabled
5. **Backward Compatible**: Existing BOGO functionality remains unchanged
6. **Flexible**: Can be disabled if you want bump products to be eligible for BOGO offers

## Testing

To test this implementation:

1. **Setup**: Create a BOGO rule for a specific product
2. **Test Toggle Enabled (Default)**:
   - Add the product normally to cart → Should trigger BOGO
   - Add the same product via CheckoutWC order bump → Should NOT trigger BOGO
   - Add both regular and bump versions → Only regular should count for BOGO
3. **Test Toggle Disabled**:
   - Go to WooCommerce → BOGO → Settings → Advanced
   - Uncheck "Exclude order bump products"
   - Save settings
   - Add the product normally to cart → Should trigger BOGO
   - Add the same product via CheckoutWC order bump → Should ALSO trigger BOGO
   - Both regular and bump versions should count for BOGO

## Compatibility

- ✅ Compatible with CheckoutWC plugin
- ✅ Compatible with existing BOGO functionality
- ✅ Compatible with bundle products (existing exclusion maintained)
- ✅ Compatible with other plugins using the `wc_bogof_cart_item_match_skip` filter

## Technical Details

### Detection Method
- Uses `_cfw_order_bump_id` meta key that CheckoutWC adds to cart items
- This is the same method CheckoutWC uses internally to identify bump products

### Filter Integration
- Uses the existing `wc_bogof_cart_item_match_skip` filter
- Maintains compatibility with other plugins that might use this filter
- Follows WordPress/WooCommerce best practices

### Performance Impact
- Minimal performance impact
- Simple array key check
- No database queries or complex operations

## Maintenance Notes

- If CheckoutWC changes how they identify bump products, this modification would need to be updated
- The `_cfw_order_bump_id` meta key is the current standard used by CheckoutWC
- This modification is specifically designed for CheckoutWC integration

## Files Modified

1. `includes/wc-bogof-helper-functions.php` - Updated exclusion logic with toggle support
2. `includes/admin/class-wc-bogof-admin-settings.php` - Added admin toggle setting
3. `test-bump-exclusion-demo.php` - Demo and testing file
4. `test-toggle-functionality.php` - Toggle functionality test
5. `ORDER-BUMP-EXCLUSION.md` - This documentation

## Admin Interface Location

The toggle can be found in:
**WooCommerce → BOGO → Settings → Advanced → "Exclude order bump products"**

- **Default**: Enabled (checked)
- **Setting ID**: `wc_bogof_exclude_order_bumps`
- **Type**: Checkbox
- **Description**: "Exclude CheckoutWC order bump products from BOGO offers. When enabled, bump products will not trigger BOGO rules, but regular products will still be eligible."

## Version Information

- **Plugin**: WooCommerce Buy One Get One Free v5.5.5
- **Compatible with**: CheckoutWC plugin
- **WordPress**: 4.4+
- **WooCommerce**: 4.0+
