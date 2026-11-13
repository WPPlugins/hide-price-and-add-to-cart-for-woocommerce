<?php
/**
 * Functionality to remove and replace add to cart button.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * WMHP_Atc_Btn class.
 */
class WMHP_Atc_Btn {

	/**
	 * Active rule ID that can be used to trace which rule is applied on product.
	 *
	 * @var int
	 */
	public $active_rule_id = 0;

	/**
	 * All rules to replace add to cart button.
	 *
	 * @var WMHP_Rules
	 */
	public $rules;

	/**
	 * Constructor of class.
	 */
	public function __construct() {

		$this->rules = new WMHP_Rules();

		add_filter( 'woocommerce_loop_add_to_cart_link', array( $this, 'replace_loop_add_to_cart' ), 100, 2 );

		add_action( 'woocommerce_init', array( $this, 'add_hooks' ) );
	}

	/**
	 * Add hooks to add actions for each type of product.
	 */
	public function add_hooks() {

		foreach ( wc_get_product_types() as $product_type => $type_name ) {
			add_action( 'woocommerce_' . $product_type . '_add_to_cart', array( $this, 'replace_single_add_to_cart' ), 5 );
		}
	}

	/**
	 * Find the first hide-add-to-cart rule that applies to a product for the current visitor.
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

		foreach ( $this->rules->get_atc_rules() as $rule_id ) {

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
	 * Remove and add hooks to replace the add to cart button
	 */
	public function replace_single_add_to_cart() {

		global $product;

		if ( ! $product instanceof WC_Product ) {
			return;
		}

		$rule_id = $this->get_active_rule( $product );

		if ( ! $rule_id ) {
			return;
		}

		$hook     = 'woocommerce_' . $product->get_type() . '_add_to_cart';
		$action   = 'woocommerce_' . $product->get_type() . '_add_to_cart';
		$priority = 30;

		if ( $product->is_type( 'variable' ) ) {
			$hook     = 'woocommerce_single_variation';
			$action   = 'woocommerce_single_variation_add_to_cart_button';
			$priority = 20;
		}

		if ( $product->is_type( 'subscription' ) ) {
			$action = 'WC_Subscriptions::subscription_add_to_cart';
		}

		remove_action( $hook, $action, $priority );

		$this->active_rule_id = $rule_id;

		add_action( $hook, array( $this, 'hp_single_add_to_cart' ) );
	}

	/**
	 * Hide single add to cart button and print text.
	 */
	public function hp_single_add_to_cart() {

		global $product;

		$rule_id = $this->active_rule_id;

		if ( ! $rule_id || 'wmhp_hide_price' !== get_post_type( $rule_id ) ) {
			return;
		}

		$atc_options = (string) get_post_meta( $rule_id, 'wmhp_hide_atc_options', true );

		if ( 'text' === $atc_options ) {

			WMHP_GF::show_text( $this->get_rule_atc_replace_text( $rule_id, $product ) );

		} elseif ( 'link' === $atc_options ) {

			$replace_text = $this->get_rule_atc_replace_text( $rule_id, $product );
			$replace_link = (string) get_post_meta( $rule_id, 'wmhp_replace_atc_link', true );
			$button_atts  = WMHP_GF::get_custom_button_atts( $rule_id );
			WMHP_GF::show_custom_link( $replace_text, $replace_link, $button_atts );

		} elseif ( '' !== $atc_options && ! class_exists( 'WMHP_Pro_Forms' ) ) {

			// A form option saved while Pro was active. Without Pro nothing
			// renders it, so show the replacement text, as shop listings do,
			// rather than leaving the product with no button at all.
			WMHP_GF::show_text( $this->get_rule_atc_replace_text( $rule_id, $product ) );
		}

		/**
		 * Fires after the add-to-cart replacement for a rule has been printed (or when the
		 * rule uses an option this plugin does not render itself).
		 *
		 * @since 1.0.3
		 *
		 * @param int        $rule_id     Active rule ID.
		 * @param string     $atc_options Selected replacement option.
		 * @param WC_Product $product     Product.
		 */
		do_action( 'wmhp_after_single_add_to_cart_replacement', $rule_id, $atc_options, $product );
	}

	/**
	 * Replace loop add to cart button.
	 *
	 * @param string     $link    Link of add to cart button.
	 * @param WC_Product $product Object of WC_Product class.
	 *
	 * @return string
	 */
	public function replace_loop_add_to_cart( $link, $product ) {

		$rule_id = $this->get_active_rule( $product );

		if ( ! $rule_id ) {
			return $link;
		}

		$atc_options  = (string) get_post_meta( $rule_id, 'wmhp_hide_atc_options', true );
		$replace_text = $this->get_rule_atc_replace_text( $rule_id, $product );

		if ( 'link' === $atc_options ) {

			$replace_link = (string) get_post_meta( $rule_id, 'wmhp_replace_atc_link', true );
			$button_atts  = WMHP_GF::get_custom_button_atts( $rule_id );

			ob_start();
			WMHP_GF::show_custom_link( $replace_text, $replace_link, $button_atts );
			return (string) ob_get_clean();
		}

		return wp_kses_post( $replace_text );
	}

	/**
	 * Get text to replace the add to cart button.
	 *
	 * @param int        $rule_id ID of rule.
	 * @param WC_Product $product Object of product.
	 *
	 * @return string Text to replace the add to cart button.
	 */
	public function get_rule_atc_replace_text( $rule_id, $product ) {

		$replace_text = (string) get_post_meta( $rule_id, 'wmhp_replace_atc_text', true );

		/**
		 * Legacy name of the filter below, kept so existing customisations keep working.
		 *
		 * @since 1.0.0
		 * @deprecated 1.0.5 Use b2bmanagers_replace_add_to_cart_text.
		 *
		 * @param string     $replace_text Replacement text.
		 * @param int        $rule_id      Rule ID.
		 * @param WC_Product $product      Product.
		 */
		$replace_text = apply_filters( 'woomanagers_replace_add_to_cart_text', $replace_text, $rule_id, $product );

		/**
		 * Filter the text (or button label) that replaces the Add to Cart button.
		 *
		 * @since 1.0.5
		 *
		 * @param string     $replace_text Replacement text.
		 * @param int        $rule_id      Rule ID.
		 * @param WC_Product $product      Product.
		 */
		return apply_filters( 'b2bmanagers_replace_add_to_cart_text', $replace_text, $rule_id, $product );
	}
}

new WMHP_Atc_Btn();
