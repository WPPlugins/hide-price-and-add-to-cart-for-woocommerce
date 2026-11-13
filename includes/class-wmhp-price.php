<?php
/**
 * Hide price of products on single and archive pages.
 *
 * - Hide Price hooks and actions.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * WMHP_Price class.
 */
class WMHP_Price {

	/**
	 * Rules for hide price.
	 *
	 * @var WMHP_Rules
	 */
	public $rules;

	/**
	 * Constructor of class.
	 */
	public function __construct() {

		$this->rules = new WMHP_Rules();

		add_filter( 'woocommerce_get_price_html', array( $this, 'replace_price_html' ), 100, 2 );
	}

	/**
	 * Find the first hide-price rule that applies to a product for the current visitor.
	 *
	 * @param WC_Product $product Product object.
	 *
	 * @return int Rule ID or 0.
	 */
	public function get_active_rule( $product ) {

		if ( ! $product instanceof WC_Product || ! WMHP_GF::should_apply_rules() ) {
			return 0;
		}

		if ( $product->is_type( 'variation' ) ) {
			$parent = wc_get_product( $product->get_parent_id() );
			if ( $parent ) {
				$product = $parent;
			}
		}

		foreach ( $this->rules->get_price_rules() as $rule_id ) {

			if ( ! WMHP_GF::is_role_applicable( $rule_id ) ) {
				continue;
			}

			if ( ! WMHP_GF::is_rule_applicable( $rule_id, $product ) ) {
				continue;
			}

			return (int) $rule_id;
		}

		return 0;
	}

	/**
	 * Hide price for selected rules.
	 *
	 * @param string     $price_html  HTML of product price.
	 * @param WC_Product $product     Object of product.
	 *
	 * @return string price or text to replace to the price.
	 */
	public function replace_price_html( $price_html, $product ) {

		$rule_id = $this->get_active_rule( $product );

		if ( ! $rule_id ) {
			return $price_html;
		}

		return $this->get_rule_price_replace_text( $rule_id, $product );
	}

	/**
	 * Get text to replace the price of product.
	 *
	 * @param int        $rule_id  ID of rule.
	 * @param WC_Product $product  Object of product.
	 *
	 * @return string price or text to replace to the price.
	 */
	public function get_rule_price_replace_text( $rule_id, $product ) {

		$replace_text = (string) get_post_meta( $rule_id, 'wmhp_replace_price_text', true );

		/**
		 * Legacy name of the filter below, kept so existing customisations keep working.
		 *
		 * @since 1.0.0
		 * @deprecated 1.0.5 Use b2bmanagers_replace_price_text.
		 *
		 * @param string     $replace_text Replacement text.
		 * @param int        $rule_id      Rule ID.
		 * @param WC_Product $product      Product.
		 */
		$replace_text = apply_filters( 'woomanagers_replace_price_text', $replace_text, $rule_id, $product );

		/**
		 * Filter the text that replaces a hidden price.
		 *
		 * @since 1.0.5
		 *
		 * @param string     $replace_text Replacement text.
		 * @param int        $rule_id      Rule ID.
		 * @param WC_Product $product      Product.
		 */
		return apply_filters( 'b2bmanagers_replace_price_text', $replace_text, $rule_id, $product );
	}
}

new WMHP_Price();
