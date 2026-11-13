<?php
/**
 * General methods of plugin.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * WMHP_GF class.
 */
class WMHP_GF {

	/**
	 * Get template path.
	 *
	 * @return string
	 */
	public static function get_template_path() {
		/**
		 * Filter the theme folder (relative to the theme root) searched for template overrides.
		 *
		 * @since 1.0.0
		 *
		 * @param string $path Relative folder, default 'woocommerce/wm-hide-price/'.
		 */
		return apply_filters( 'wmhp_price_get_template_path', 'woocommerce/wm-hide-price/' );
	}

	/**
	 * Get default template path.
	 *
	 * @return string.
	 */
	public static function get_default_template_path() {
		/**
		 * Filter the plugin folder holding the default templates.
		 *
		 * @since 1.0.0
		 *
		 * @param string $path Absolute folder path.
		 */
		return apply_filters( 'wmhp_price_get_default_template_path', WMHP_PLUGIN_PATH . 'templates/' );
	}

	/**
	 * Whether the current request is a REST API request other than the Store API.
	 *
	 * Prices and buttons must only be hidden in what shoppers see: the storefront and the
	 * block-based Store API. The management API (wc/v3, wp/v2) has to keep returning real
	 * data, otherwise back-office integrations and automated tests receive replacement text
	 * instead of prices.
	 *
	 * @return bool
	 */
	public static function is_management_rest_request() {

		if ( ! defined( 'REST_REQUEST' ) || ! REST_REQUEST ) {
			return false;
		}

		$route = '';

		if ( isset( $GLOBALS['wp']->query_vars['rest_route'] ) ) {
			$route = (string) $GLOBALS['wp']->query_vars['rest_route'];
		} elseif ( isset( $_SERVER['REQUEST_URI'] ) ) {
			$route = esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) );
		}

		return false === strpos( $route, '/wc/store' );
	}

	/**
	 * Whether rules should be evaluated for the current request at all.
	 *
	 * @return bool
	 */
	public static function should_apply_rules() {

		$apply = ! self::is_management_rest_request();

		/**
		 * Filter whether hide-price rules run for the current request.
		 *
		 * @since 1.0.3
		 *
		 * @param bool $apply Whether rules apply.
		 */
		return (bool) apply_filters( 'wmhp_should_apply_rules', $apply );
	}

	/**
	 * Check whether a rule is applicable for product or not.
	 *
	 * @param int        $rule_id ID of rule.
	 * @param WC_Product $product Object of WC_Product class.
	 *
	 * @return bool Return true if rule is applicable otherwise false.
	 */
	public static function is_rule_applicable( $rule_id, $product ) {

		if ( ! $product instanceof WC_Product ) {
			return false;
		}

		$wmhp_enable_products = get_option( 'wmhp_enable_products', 'yes' );

		if ( 'yes' !== $wmhp_enable_products ) {
			return true;
		}

		$wmhp_all_products = get_post_meta( $rule_id, 'wmhp_all_products', true );

		if ( 'yes' === $wmhp_all_products ) {
			return true;
		}

		$product_id    = (int) $product->get_id();
		$rule_products = array_map( 'intval', (array) get_post_meta( $rule_id, 'wmhp_products', true ) );
		$rule_cat      = array_filter( array_map( 'intval', (array) get_post_meta( $rule_id, 'wmhp_categories', true ) ) );
		$rule_tags     = array_filter( array_map( 'intval', (array) get_post_meta( $rule_id, 'wmhp_tags', true ) ) );
		$rule_brands   = array_filter( array_map( 'intval', (array) get_post_meta( $rule_id, 'wmhp_brands', true ) ) );

		if ( in_array( $product_id, $rule_products, true ) ) {
			return true;
		}

		if ( ! empty( $rule_cat ) && has_term( $rule_cat, 'product_cat', $product_id ) ) {
			return true;
		}

		if ( ! empty( $rule_tags ) && has_term( $rule_tags, 'product_tag', $product_id ) ) {
			return true;
		}

		if ( ! empty( $rule_brands ) && taxonomy_exists( 'product_brand' ) && has_term( $rule_brands, 'product_brand', $product_id ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Check whether a rule is applicable for user and roles.
	 *
	 * @param int $rule_id ID of rule.
	 *
	 * @return bool true if the rule is valid for user/roles otherwise false.
	 */
	public static function is_role_applicable( $rule_id ) {

		$wmhp_enable_userroles = get_option( 'wmhp_enable_userroles', 'yes' );

		if ( 'yes' !== $wmhp_enable_userroles ) {
			return true;
		}

		$users = array_filter( array_map( 'intval', (array) get_post_meta( $rule_id, 'wmhp_users', true ) ) );
		$roles = array_filter( array_map( 'strval', (array) get_post_meta( $rule_id, 'wmhp_users_roles', true ) ) );

		if ( empty( $users ) && empty( $roles ) ) {
			return true;
		}

		$user_roles = is_user_logged_in() ? (array) wp_get_current_user()->roles : array( 'guest' );
		$user_id    = get_current_user_id();

		if ( $user_id && in_array( $user_id, $users, true ) ) {
			return true;
		}

		if ( ! empty( $roles ) && array_intersect( $user_roles, $roles ) ) {
			return true;
		}

		return false;
	}

	/**
	 * Get all product categories.
	 *
	 * @return array Array of categories ids.
	 */
	public static function get_all_product_categories() {
		return self::get_term_ids( 'product_cat' );
	}

	/**
	 * Get all product tags.
	 *
	 * @return array Array of tags ids.
	 */
	public static function get_all_product_tags() {
		return self::get_term_ids( 'product_tag' );
	}

	/**
	 * Get all product brands (WooCommerce core brands taxonomy).
	 *
	 * @return array Array of brand ids.
	 */
	public static function get_all_product_brands() {
		return self::get_term_ids( 'product_brand' );
	}

	/**
	 * Get all term IDs of a taxonomy.
	 *
	 * @param string $taxonomy Taxonomy name.
	 *
	 * @return int[]
	 */
	private static function get_term_ids( $taxonomy ) {

		if ( ! taxonomy_exists( $taxonomy ) ) {
			return array();
		}

		$terms = get_terms(
			array(
				'taxonomy'   => $taxonomy,
				'hide_empty' => false,
				'fields'     => 'ids',
			)
		);

		return is_wp_error( $terms ) ? array() : array_map( 'intval', (array) $terms );
	}

	/**
	 * Show text to replace add to cart button.
	 *
	 * @param string $replace_text Message to show.
	 */
	public static function show_text( $replace_text ) {

		$args = array(
			'replace_text' => $replace_text,
		);

		wc_get_template(
			'text/style-one.php',
			$args,
			self::get_template_path(),
			self::get_default_template_path()
		);
	}

	/**
	 * Show custom link to replace add to cart button.
	 *
	 * @param string $replace_text Message to show.
	 * @param string $replace_link Link to redirect.
	 * @param array  $button_atts  Optional. Button attributes ( 'class' and 'style' ).
	 */
	public static function show_custom_link( $replace_text, $replace_link, $button_atts = array() ) {

		$button_atts = wp_parse_args(
			$button_atts,
			array(
				'class' => 'button',
				'style' => '',
			)
		);

		$args = array(
			'replace_text' => $replace_text,
			'replace_link' => $replace_link,
			'button_class' => $button_atts['class'],
			'button_style' => $button_atts['style'],
		);

		wc_get_template(
			'custom-link/style-one.php',
			$args,
			self::get_template_path(),
			self::get_default_template_path()
		);
	}

	/**
	 * Build the sanitized class and inline-style attributes for the custom link button.
	 *
	 * @param int $rule_id ID of rule.
	 *
	 * @return array {
	 *     @type string $class Space-separated, sanitized CSS class list.
	 *     @type string $style Sanitized inline style declarations.
	 * }
	 */
	public static function get_custom_button_atts( $rule_id ) {

		// Build class list.
		$classes = array();

		if ( 'yes' !== (string) get_post_meta( $rule_id, 'wmhp_atc_btn_no_default', true ) ) {
			$classes[] = 'button';
		}

		$custom_classes = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_class', true );

		if ( '' !== trim( $custom_classes, " \n\r\t\v\x00" ) ) {
			foreach ( preg_split( '/\s+/', trim( $custom_classes, " \n\r\t\v\x00" ) ) as $class ) {
				$sanitized = sanitize_html_class( $class );
				if ( '' !== $sanitized ) {
					$classes[] = $sanitized;
				}
			}
		}

		$class_attr = implode( ' ', array_unique( array_filter( $classes ) ) );

		// Build inline style from individual fields.
		$style_map = array(
			'background-color' => 'wmhp_atc_btn_bg',
			'color'            => 'wmhp_atc_btn_color',
			'width'            => 'wmhp_atc_btn_width',
			'height'           => 'wmhp_atc_btn_height',
			'padding'          => 'wmhp_atc_btn_padding',
			'margin'           => 'wmhp_atc_btn_margin',
			'border-radius'    => 'wmhp_atc_btn_radius',
			'font-size'        => 'wmhp_atc_btn_font_size',
		);

		$declarations = array();

		foreach ( $style_map as $property => $meta_key ) {
			$value = trim( (string) get_post_meta( $rule_id, $meta_key, true ), " \n\r\t\v\x00" );
			if ( '' !== $value ) {
				$declarations[] = $property . ': ' . $value;
			}
		}

		$custom_css = trim( (string) get_post_meta( $rule_id, 'wmhp_atc_btn_custom_css', true ), " \n\r\t\v\x00" );

		if ( '' !== $custom_css ) {
			$declarations[] = rtrim( $custom_css, "; \t\n\r\0\x0B" );
		}

		$style_attr = implode( '; ', $declarations );

		// safecss_filter_attr strips unsupported/unsafe properties and values.
		if ( '' !== $style_attr ) {
			$style_attr = safecss_filter_attr( $style_attr );
		}

		$atts = array(
			'class' => $class_attr,
			'style' => $style_attr,
		);

		/**
		 * Legacy name of the filter below, kept so existing customisations keep working.
		 *
		 * @since 1.0.2
		 * @deprecated 1.0.5 Use b2bmanagers_custom_button_atts.
		 *
		 * @param array $atts    { 'class' => string, 'style' => string }.
		 * @param int   $rule_id Rule ID.
		 */
		$atts = apply_filters( 'woomanagers_custom_button_atts', $atts, $rule_id );

		/**
		 * Filter the class and style attributes of the custom link button.
		 *
		 * @since 1.0.5
		 *
		 * @param array $atts    { 'class' => string, 'style' => string }.
		 * @param int   $rule_id Rule ID.
		 */
		return apply_filters( 'b2bmanagers_custom_button_atts', $atts, $rule_id );
	}

	/**
	 * Get all countries.
	 *
	 * @return array Array of countries.
	 */
	public static function get_all_countries() {
		return WC()->countries->get_countries();
	}

	/**
	 * Get all states grouped by country.
	 *
	 * @return array
	 */
	public static function get_all_states() {

		$states_array = array();

		foreach ( self::get_all_countries() as $country_code => $country ) {

			$states = WC()->countries->get_states( $country_code );

			if ( empty( $states ) ) {
				continue;
			}

			$states_array[ $country_code ] = $states;
		}

		return $states_array;
	}
}
