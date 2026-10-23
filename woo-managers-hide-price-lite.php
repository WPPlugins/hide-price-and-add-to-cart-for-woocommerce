<?php
/**
 * Plugin Name: Hide Price and Add to Cart for WooCommerce
 * Plugin URI: https://woomanagers.com/extensions/hide-price-and-add-to-cart-for-woocommerce/
 * Description: Hide product prices and the Add to Cart button with rule-based control — by product, category, tag, brand, user or role. Replace them with text or a custom link button.
 * Version: 1.0.4
 * Author: WooManagers (WMGRs)
 * Author URI: https://woomanagers.com/
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: hide-price-and-add-to-cart-for-woocommerce
 * Domain Path: /languages/
 * Requires Plugins: woocommerce
 * Requires at least: 6.2
 * Requires PHP: 7.4
 * WC requires at least: 8.2
 * WC tested up to: 11.1
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

if ( ! defined( 'WMHP_PLUGIN_FILE' ) ) {
	define( 'WMHP_PLUGIN_FILE', __FILE__ );
}

/**
 * Declare compatibility with WooCommerce features (HPOS, block-based Cart & Checkout).
 *
 * The plugin never reads or writes order data, so it is compatible with custom order
 * tables by construction; the declaration is what WooCommerce and the Marketplace check.
 */
add_action(
	'before_woocommerce_init',
	static function () {
		if ( class_exists( \Automattic\WooCommerce\Utilities\FeaturesUtil::class ) ) {
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'custom_order_tables', __FILE__, true );
			\Automattic\WooCommerce\Utilities\FeaturesUtil::declare_compatibility( 'cart_checkout_blocks', __FILE__, true );
		}
	}
);

if ( ! class_exists( 'WMHP_Hide_Price' ) ) {
	include_once plugin_dir_path( WMHP_PLUGIN_FILE ) . 'includes/class-wmhp-hide-price.php';
}
