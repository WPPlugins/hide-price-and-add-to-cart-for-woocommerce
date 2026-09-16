<?php
/**
 * Get rules to hide price and add to cart.
 *
 * - Get all rules.
 * - Get hide price rules.
 * - Get Hide add to cart rules.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * WMHP_Rules class.
 */
class WMHP_Rules {

	/**
	 * Slug for cache keys used in class.
	 *
	 * @var string
	 */
	private static $cache_slug = 'wmhp_cache_';

	/**
	 * Group name to store cache.
	 *
	 * @var string
	 */
	private static $cache_group = 'wmhp_cache_group_rules';

	/**
	 * Constructor of class.
	 */
	public function __construct() {
		$this->init();
	}

	/**
	 * Init function to set initial values of data members.
	 */
	public function init() {
		self::$cache_slug  = 'wmhp_cache_';
		self::$cache_group = 'wmhp_cache_group_rules';

		// Rule lists may be narrowed per visitor by add-ons, so never share them between
		// requests through a persistent object cache.
		wp_cache_add_non_persistent_groups( array( self::$cache_group ) );
	}

	/**
	 * Remove every cached rule list. Called after a rule is saved, trashed or deleted.
	 */
	public static function flush_cache() {
		wp_cache_delete( self::$cache_slug . 'rules', self::$cache_group );
		wp_cache_delete( self::$cache_slug . 'price_rules', self::$cache_group );
		wp_cache_delete( self::$cache_slug . 'atc_rules', self::$cache_group );
	}

	/**
	 * Get all rules of hide price and add to cart.
	 *
	 * The filter runs on every call — including cache hits — so add-ons can narrow the
	 * list for the current visitor consistently.
	 *
	 * @return array
	 */
	public function get_rules() {

		$cache_key = self::$cache_slug . 'rules';
		$data      = wp_cache_get( $cache_key, self::$cache_group );

		if ( ! is_array( $data ) ) {
			$data = get_posts(
				array(
					'post_type'   => 'wmhp_hide_price',
					'post_status' => 'publish',
					'numberposts' => -1,
					'fields'      => 'ids',
					'orderby'     => 'date',
					'order'       => 'DESC',
				)
			);

			wp_cache_set( $cache_key, $data, self::$cache_group );
		}

		/**
		 * Filter the IDs of all published rules.
		 *
		 * @since 1.0.0
		 *
		 * @param int[] $data Rule IDs.
		 */
		return (array) apply_filters( 'wmhp_hide_price_get_rules', $data );
	}

	/**
	 * Filter products hide price rules.
	 *
	 * @return array
	 */
	public function get_price_rules() {
		/**
		 * Filter the IDs of rules that hide the price. Runs on every call so add-ons can
		 * narrow the list for the current visitor.
		 *
		 * @since 1.0.0
		 *
		 * @param int[] $rule_ids Rule IDs.
		 */
		return (array) apply_filters( 'wmhp_hide_price_get_price_rules', $this->get_flagged_rules( 'price_rules', 'wmhp_hide_price' ) );
	}

	/**
	 * Filter replace add to cart button rules.
	 *
	 * @return array
	 */
	public function get_atc_rules() {
		/**
		 * Filter the IDs of rules that hide the Add to Cart button. Runs on every call so
		 * add-ons can narrow the list for the current visitor.
		 *
		 * @since 1.0.0
		 *
		 * @param int[] $rule_ids Rule IDs.
		 */
		return (array) apply_filters( 'wmhp_hide_price_get_atc_rules', $this->get_flagged_rules( 'atc_rules', 'wmhp_hide_atc' ) );
	}

	/**
	 * Get the IDs of published rules that have a given "yes" flag, cached per request.
	 *
	 * @param string $cache_suffix Cache key suffix.
	 * @param string $meta_key     Flag meta key.
	 *
	 * @return array
	 */
	private function get_flagged_rules( $cache_suffix, $meta_key ) {

		$cache_key = self::$cache_slug . $cache_suffix;
		$data      = wp_cache_get( $cache_key, self::$cache_group );

		if ( is_array( $data ) ) {
			return $data;
		}

		$data = array();

		foreach ( $this->get_rules() as $rule_id ) {
			if ( 'yes' === get_post_meta( $rule_id, $meta_key, true ) ) {
				$data[] = (int) $rule_id;
			}
		}

		wp_cache_set( $cache_key, $data, self::$cache_group );

		return $data;
	}
}
