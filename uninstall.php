<?php
/**
 * Clean up on uninstall — only when the site owner asked for it.
 *
 * Clicking Delete on the Plugins screen asks whether to keep or delete the
 * Hide Price Rules (see includes/class-wmhp-uninstall-prompt.php). Without
 * a "delete" answer (bulk delete, WP-CLI, or "Keep my rules"), everything is
 * kept. Hide Price Pro and B2B Managers Suite read the same rules, so while
 * either is installed nothing is deleted whatever the answer.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'WP_UNINSTALL_PLUGIN' ) || exit;

$wmhp_delete = 'yes' === get_option( 'wmhp_uninstall_delete_data' );

delete_option( 'wmhp_uninstall_delete_data' );

if ( ! $wmhp_delete ) {
	return;
}

if ( ! function_exists( 'get_plugins' ) ) {
	require_once ABSPATH . 'wp-admin/includes/plugin.php';
}

foreach ( array_keys( get_plugins() ) as $wmhp_installed ) {
	if ( in_array( basename( $wmhp_installed ), array( 'hide-price-and-add-to-cart-pro.php', 'b2b-by-woomanagers.php' ), true ) ) {
		return;
	}
}

// Rules, with their meta.
foreach ( get_posts( array(
	'post_type'      => 'wmhp_hide_price',
	'post_status'    => 'any',
	'posts_per_page' => -1,
	'fields'         => 'ids',
) ) as $wmhp_rule_id ) {
	wp_delete_post( $wmhp_rule_id, true );
}

delete_option( 'wmhp_enable_products' );
delete_option( 'wmhp_enable_userroles' );
