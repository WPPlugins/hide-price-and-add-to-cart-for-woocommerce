<?php
/**
 * Ajax Controller of plugin.
 *
 * - Search products.
 * - Search users.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * WMHP_Ajax class.
 */
class WMHP_Ajax {

	/**
	 * Constructor of class.
	 */
	public function __construct() {
		add_action( 'wp_ajax_wmhp_search_users', array( $this, 'search_users' ) );
		add_action( 'wp_ajax_wmhp_search_products', array( $this, 'search_products' ) );
	}

	/**
	 * Verify the nonce and capability shared by both search endpoints.
	 *
	 * @return string The search term.
	 */
	private function authorize() {

		$nonce = isset( $_POST['nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nonce'] ) ) : '';

		if ( ! wp_verify_nonce( $nonce, 'wmhp_ajax_search' ) || ! current_user_can( 'edit_posts' ) ) {
			wp_send_json_error( array( 'message' => __( 'Unauthorized access.', 'hide-price-and-add-to-cart-for-woocommerce' ) ), 403 );
		}

		return isset( $_POST['q'] ) ? sanitize_text_field( wp_unslash( $_POST['q'] ) ) : '';
	}

	/**
	 * Search products.
	 */
	public function search_products() {

		$search = $this->authorize();

		$products = get_posts(
			array(
				'post_type'   => 'product',
				'post_status' => 'publish',
				's'           => $search,
				'orderby'     => 'relevance',
				'order'       => 'ASC',
				'numberposts' => 25,
			)
		);

		$products_data = array();

		foreach ( $products as $product ) {
			$products_data[] = array( $product->ID, $product->post_title );
		}

		wp_send_json( $products_data );
	}

	/**
	 * Search users.
	 */
	public function search_users() {

		$search = $this->authorize();

		if ( ! current_user_can( 'list_users' ) ) {
			wp_send_json( array() );
		}

		$query = new WP_User_Query(
			array(
				'search'         => '*' . $search . '*',
				'search_columns' => array( 'user_login', 'user_nicename', 'user_email', 'display_name' ),
				'number'         => 25,
				'orderby'        => 'display_name',
				'order'          => 'ASC',
			)
		);

		$users = array();

		foreach ( $query->get_results() as $user ) {
			$users[] = array( $user->ID, $user->display_name . ' (' . $user->user_email . ')' );
		}

		wp_send_json( $users );
	}
}

new WMHP_Ajax();
