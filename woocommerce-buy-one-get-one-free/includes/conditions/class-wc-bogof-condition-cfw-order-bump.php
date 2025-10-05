<?php
/**
 * Condition CFW Order Bump class.
 *
 * @since 3.0.0
 * @package WC_BOGOF
 */

defined( 'ABSPATH' ) || exit;

/**
 * WC_BOGOF_Condition_CFW_Order_Bump Class
 */
class WC_BOGOF_Condition_CFW_Order_Bump extends WC_BOGOF_Abstract_Condition {

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->id    = 'cfw_order_bump';
		$this->title = __( 'CFW Order Bump', 'wc-buy-one-get-one-free' );
	}

	/**
	 * Evaluate a condition field.
	 *
	 * @param array $data   Condition field data.
	 * @param mixed $value  Value to check.
	 * @return boolean
	 */
	public function check_condition( $data, $value = null ) {
		// Empty conditions always return false (not evaluated).
		if ( empty( $data['value'] ) ) {
			return false;
		}

		$is_order_bump = $this->is_cfw_order_bump( $value );

		if ( $this->modifier_is( $data, 'no' ) ) {
			// "No" means exclude order bump products
			// Return true if it's NOT an order bump (should be included in BOGOF)
			return ! $is_order_bump;
		} else {
			// "Yes" means only allow order bump products
			// Return true if it IS an order bump (should be included in BOGOF)
			return $is_order_bump;
		}
	}

	/**
	 * Check if a cart item is a CFW order bump.
	 *
	 * @param mixed $cart_item Cart item to check.
	 * @return bool
	 */
	protected function is_cfw_order_bump( $cart_item ) {
		if ( ! is_array( $cart_item ) ) {
			return false;
		}

		// Check for CFW order bump specific metadata
		$cfw_indicators = array(
			'cfw_order_bump',
			'cfw_bump',
			'order_bump',
			'cfw_upsell',
			'cfw_addon',
			'_cfw_order_bump',
			'_cfw_bump',
			'_order_bump',
			'_cfw_upsell',
			'_cfw_addon',
		);

		// Check cart item data for CFW indicators
		foreach ( $cfw_indicators as $indicator ) {
			if ( isset( $cart_item[ $indicator ] ) && ! empty( $cart_item[ $indicator ] ) ) {
				return true;
			}
		}

		// Check if product has CFW order bump meta
		if ( isset( $cart_item['data'] ) && is_callable( array( $cart_item['data'], 'get_id' ) ) ) {
			$product_id = $cart_item['data']->get_id();
			
			foreach ( $cfw_indicators as $indicator ) {
				if ( get_post_meta( $product_id, $indicator, true ) ) {
					return true;
				}
			}
		}

		// Check for CFW-specific cart item keys or patterns
		if ( isset( $cart_item['key'] ) ) {
			$cart_key = $cart_item['key'];
			if ( strpos( $cart_key, 'cfw' ) !== false || 
				 strpos( $cart_key, 'bump' ) !== false || 
				 strpos( $cart_key, 'upsell' ) !== false ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Returns a key => title array of modifiers.
	 *
	 * @return array
	 */
	public function get_modifiers() {
		return array(
			'yes' => __( 'Yes', 'wc-buy-one-get-one-free' ),
			'no'  => __( 'No', 'wc-buy-one-get-one-free' ),
		);
	}

	/**
	 * Returns an array with the properties of the metabox field.
	 *
	 * @return array
	 */
	public function get_value_metabox_field() {
		return array(
			'type'        => 'select',
			'options'     => array(
				'yes' => __( 'Yes - Only apply to order bump products', 'wc-buy-one-get-one-free' ),
				'no'  => __( 'No - Exclude order bump products', 'wc-buy-one-get-one-free' ),
			),
			'placeholder' => __( 'Choose', 'wc-buy-one-get-one-free' ) . '&hellip;',
		);
	}

	/**
	 * Returns the condition as string.
	 *
	 * @param array $data Condition field data.
	 * @return string
	 */
	public function to_string( $data ) {
		$modifier = isset( $data['modifier'] ) ? $data['modifier'] : '';
		$value    = isset( $data['value'] ) ? $data['value'] : '';

		$modifier_text = 'yes' === $modifier ? 
			__( 'Yes - Only apply to order bump products', 'wc-buy-one-get-one-free' ) : 
			__( 'No - Exclude order bump products', 'wc-buy-one-get-one-free' );

		return $this->title . ' ' . $modifier_text;
	}
}

