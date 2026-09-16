<?php
/**
 * Handle admin configurations, meta-boxes and save post meta of CPTs.
 *
 * - Enqueue admin scripts.
 * - Add meta boxes.
 * - Save meta of custom post type meta-boxes.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * WMHP_Admin class.
 */
class WMHP_Admin {

	/**
	 * Meta keys to save data.
	 *
	 * @var array
	 */
	private $meta_keys = array();

	/**
	 * Constructor of class.
	 */
	public function __construct() {

		$this->init();

		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_scripts' ) );
		add_action( 'add_meta_boxes_wmhp_hide_price', array( $this, 'add_meta_boxes' ) );
		add_action( 'save_post_wmhp_hide_price', array( $this, 'save_meta' ), 100, 2 );

		// Keep the cached rule lists in step with every status change (trash, restore, delete).
		add_action( 'save_post_wmhp_hide_price', array( 'WMHP_Rules', 'flush_cache' ), 1 );
		add_action( 'deleted_post', array( 'WMHP_Rules', 'flush_cache' ) );
		add_action( 'trashed_post', array( 'WMHP_Rules', 'flush_cache' ) );
		add_action( 'untrashed_post', array( 'WMHP_Rules', 'flush_cache' ) );
	}

	/**
	 * Enqueue admin scripts on the rule screens only.
	 *
	 * @param string $hook_suffix Current admin page.
	 */
	public function enqueue_scripts( $hook_suffix ) {

		if ( ! in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) ) {
			return;
		}

		$screen = get_current_screen();

		if ( ! $screen || 'wmhp_hide_price' !== $screen->post_type ) {
			return;
		}

		wp_enqueue_style( 'wp-color-picker' );

		if ( defined( 'WC_PLUGIN_FILE' ) ) {
			wp_enqueue_style( 'select2', plugins_url( 'assets/css/select2.css', WC_PLUGIN_FILE ), array(), WMHP_PLUGIN_VERSION );
			wp_enqueue_script( 'select2', plugins_url( 'assets/js/select2/select2.min.js', WC_PLUGIN_FILE ), array( 'jquery' ), '4.0.3', true );
		}

		wp_enqueue_style( 'wmhp_admin_style', WMHP_PLUGIN_URL . 'assets/css/admin.css', array(), WMHP_PLUGIN_VERSION );
		wp_enqueue_script( 'wmhp_admin_script', WMHP_PLUGIN_URL . 'assets/js/admin.js', array( 'jquery', 'wp-color-picker', 'select2' ), WMHP_PLUGIN_VERSION, true );

		wp_localize_script(
			'wmhp_admin_script',
			'wmhp_vars',
			array(
				'ajax_url' => admin_url( 'admin-ajax.php' ),
				'nonce'    => wp_create_nonce( 'wmhp_ajax_search' ),
			)
		);
	}

	/**
	 * Save meta of hide price rules.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post Object of WP_Post class.
	 */
	public function save_meta( $post_id, $post = false ) {

		if ( empty( $post_id ) || ! $post instanceof WP_Post ) {
			return;
		}

		// Don't save meta boxes for revisions or autosaves.
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post ) || wp_is_post_autosave( $post ) ) {
			return;
		}

		// Check user has permission to edit.
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		// Check the nonce.
		if ( empty( $_POST['woomangers_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['woomangers_meta_nonce'] ) ), 'woomangers_save_data' ) ) {
			return;
		}

		// Check the post being saved == the $post_id to prevent triggering this call for other save_post events.
		if ( empty( $_POST['post_ID'] ) || absint( $_POST['post_ID'] ) !== (int) $post_id ) {
			return;
		}

		foreach ( $this->meta_keys as $meta_key => $type ) {

			// phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitised per type in sanitize_value().
			$raw = isset( $_POST[ $meta_key ] ) ? wp_unslash( $_POST[ $meta_key ] ) : null;

			update_post_meta( $post_id, $meta_key, self::sanitize_value( $raw, $type ) );
		}

		WMHP_Rules::flush_cache();
	}

	/**
	 * Sanitise a submitted value by its declared type.
	 *
	 * @param mixed  $raw  Raw (unslashed) value or null.
	 * @param string $type One of array|checkbox|textarea|url|string.
	 *
	 * @return mixed
	 */
	public static function sanitize_value( $raw, $type ) {

		switch ( $type ) {

			case 'array':
				if ( ! is_array( $raw ) ) {
					return array();
				}
				$clean = array_map( 'sanitize_text_field', array_map( 'strval', $raw ) );
				return array_values( array_filter( array_unique( $clean ), 'strlen' ) );

			case 'checkbox':
				return ( is_scalar( $raw ) && 'yes' === $raw ) ? 'yes' : '';

			case 'textarea':
				return is_scalar( $raw ) ? sanitize_textarea_field( $raw ) : '';

			case 'url':
				return is_scalar( $raw ) ? esc_url_raw( trim( $raw, " \n\r\t\v\x00" ) ) : '';

			case 'string':
			default:
				return is_scalar( $raw ) ? sanitize_text_field( $raw ) : '';
		}
	}

	/**
	 * Initiate the class data members.
	 */
	public function init() {

		$this->meta_keys = array(
			'wmhp_users'              => 'array',
			'wmhp_users_roles'        => 'array',
			'wmhp_all_products'       => 'checkbox',
			'wmhp_products'           => 'array',
			'wmhp_categories'         => 'array',
			'wmhp_tags'               => 'array',
			'wmhp_brands'             => 'array',
			'wmhp_hide_atc_options'   => 'string',
			'wmhp_replace_atc_link'   => 'url',
			'wmhp_hide_price'         => 'checkbox',
			'wmhp_replace_price_text' => 'string',
			'wmhp_hide_atc'           => 'checkbox',
			'wmhp_replace_atc_text'   => 'string',
			'wmhp_atc_btn_no_default' => 'checkbox',
			'wmhp_atc_btn_class'      => 'string',
			'wmhp_atc_btn_bg'         => 'string',
			'wmhp_atc_btn_color'      => 'string',
			'wmhp_atc_btn_width'      => 'string',
			'wmhp_atc_btn_height'     => 'string',
			'wmhp_atc_btn_padding'    => 'string',
			'wmhp_atc_btn_margin'     => 'string',
			'wmhp_atc_btn_radius'     => 'string',
			'wmhp_atc_btn_font_size'  => 'string',
			'wmhp_atc_btn_custom_css' => 'textarea',
		);
	}

	/**
	 * Add meta boxes.
	 */
	public function add_meta_boxes() {

		add_meta_box(
			'wmhp_hide_price_box',
			__( 'Hide price & Add to cart', 'hide-price-and-add-to-cart-for-woocommerce' ),
			array( $this, 'add_hide_price_metabox' ),
			'wmhp_hide_price',
			'advanced',
			'high'
		);

		if ( 'yes' === get_option( 'wmhp_enable_userroles', 'yes' ) ) {
			add_meta_box(
				'wmhp_user_roles_box',
				__( 'Users & Roles', 'hide-price-and-add-to-cart-for-woocommerce' ),
				array( $this, 'add_user_role_metabox' ),
				'wmhp_hide_price',
				'advanced',
				'high'
			);
		}

		if ( 'yes' === get_option( 'wmhp_enable_products', 'yes' ) ) {
			add_meta_box(
				'wmhp_products_box',
				__( 'Products & Taxonomies', 'hide-price-and-add-to-cart-for-woocommerce' ),
				array( $this, 'add_products_metabox' ),
				'wmhp_hide_price',
				'advanced',
				'high'
			);
		}
	}

	/**
	 * Add users and roles metabox html.
	 */
	public function add_user_role_metabox() {
		include WMHP_PLUGIN_PATH . 'includes/admin/meta-boxes/user-roles.php';
	}

	/**
	 * Add products, categories and brands metabox html.
	 */
	public function add_products_metabox() {
		include WMHP_PLUGIN_PATH . 'includes/admin/meta-boxes/products.php';
	}

	/**
	 * Add options for hide price and add to cart button.
	 */
	public function add_hide_price_metabox() {
		include WMHP_PLUGIN_PATH . 'includes/admin/meta-boxes/hide-price.php';
	}
}

new WMHP_Admin();
