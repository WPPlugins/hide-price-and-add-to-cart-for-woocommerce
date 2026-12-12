<?php
/**
 * Main class of plugin to initiate the plugin.
 *
 * - Includes files.
 * - Define constants.
 * - Register post types.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * WMHP_Hide_Price class.
 */
class WMHP_Hide_Price {

	/**
	 * Constructor of class.
	 */
	public function __construct() {

		$this->init();

		add_action( 'plugins_loaded', array( $this, 'load_plugin' ), 10 );
	}

	/**
	 * Load the plugin once all plugins are available, so the WooCommerce check is reliable
	 * for network-activated and must-use installations too.
	 */
	public function load_plugin() {

		if ( ! class_exists( 'WooCommerce' ) ) {
			add_action( 'admin_notices', array( $this, 'woocommerce_missing_notice' ) );
			return;
		}

		$this->include_files();

		add_action( 'init', array( $this, 'load_text_domain' ), 0 );
		add_action( 'init', array( $this, 'register_post_types' ) );
	}

	/**
	 * Register Text domain.
	 */
	public function load_text_domain() {
		load_plugin_textdomain( 'hide-price-and-add-to-cart-for-woocommerce', false, dirname( plugin_basename( WMHP_PLUGIN_FILE ) ) . '/languages' );
	}

	/**
	 * Notice shown when WooCommerce is not active.
	 */
	public function woocommerce_missing_notice() {

		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}
		?>
		<div class="notice notice-error">
			<p>
				<strong><?php esc_html_e( 'Hide Price and Add to Cart for WooCommerce', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></strong>
				<?php esc_html_e( 'requires WooCommerce to be installed and active. The plugin does nothing until WooCommerce is activated.', 'hide-price-and-add-to-cart-for-woocommerce' ); ?>
			</p>
		</div>
		<?php
	}

	/**
	 * Define constant of plugin.
	 */
	public function init() {

		if ( ! defined( 'WMHP_PLUGIN_PATH' ) ) {
			define( 'WMHP_PLUGIN_PATH', plugin_dir_path( WMHP_PLUGIN_FILE ) );
		}

		if ( ! defined( 'WMHP_PLUGIN_URL' ) ) {
			define( 'WMHP_PLUGIN_URL', plugin_dir_url( WMHP_PLUGIN_FILE ) );
		}

		if ( ! defined( 'WMHP_PLUGIN_VERSION' ) ) {
			define( 'WMHP_PLUGIN_VERSION', '1.0.6' );
		}
	}

	/**
	 * Include files of plugin.
	 */
	private function include_files() {

		include_once WMHP_PLUGIN_PATH . 'includes/class-wmhp-gf.php';
		include_once WMHP_PLUGIN_PATH . 'includes/class-wmhp-rules.php';
		include_once WMHP_PLUGIN_PATH . 'includes/class-wmhp-ajax.php';

		if ( is_admin() ) {
			include_once WMHP_PLUGIN_PATH . 'includes/class-wmhp-admin.php';

			// Standalone plugin only: inside B2B Managers Suite there is no uninstall step to ask about.
			if ( file_exists( WMHP_PLUGIN_PATH . 'includes/class-wmhp-uninstall-prompt.php' ) ) {
				include_once WMHP_PLUGIN_PATH . 'includes/class-wmhp-uninstall-prompt.php';
			}
		}

		include_once WMHP_PLUGIN_PATH . 'includes/class-wmhp-price.php';
		include_once WMHP_PLUGIN_PATH . 'includes/class-wmhp-atc-btn.php';
	}

	/**
	 * Register post types of plugin.
	 */
	public function register_post_types() {

		/**
		 * Filter the arguments used to register the Hide Price Rule post type.
		 *
		 * @since 1.0.0
		 *
		 * @param array $args register_post_type() arguments.
		 */
		$args = apply_filters(
			'wmhp_hide_price_register_post_type',
			array(
				'labels'              => array(
					'name'                  => __( 'Hide Price Rules', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'singular_name'         => __( 'Hide Price Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'all_items'             => __( 'Hide Price Rules', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'menu_name'             => _x( 'Hide Price Rules', 'Admin menu name', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'add_new'               => __( 'Add New', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'add_new_item'          => __( 'Add new Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'edit'                  => __( 'Edit', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'edit_item'             => __( 'Edit Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'new_item'              => __( 'New Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'view_item'             => __( 'View Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'view_items'            => __( 'View Rules', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'search_items'          => __( 'Search Rules', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'not_found'             => __( 'No Rules found', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'not_found_in_trash'    => __( 'No Rules found in trash', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'parent'                => __( 'Parent Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'featured_image'        => __( 'Rule image', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'set_featured_image'    => __( 'Set Rule image', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'remove_featured_image' => __( 'Remove Rule image', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'use_featured_image'    => __( 'Use as Rule image', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'insert_into_item'      => __( 'Insert into Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'uploaded_to_this_item' => __( 'Uploaded to this Rule', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'filter_items_list'     => __( 'Filter Rules', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'items_list_navigation' => __( 'Rules navigation', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'items_list'            => __( 'Rules list', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'item_link'             => __( 'Rule Link', 'hide-price-and-add-to-cart-for-woocommerce' ),
					'item_link_description' => __( 'A link to a Rule.', 'hide-price-and-add-to-cart-for-woocommerce' ),
				),
				'description'         => __( 'This is where you can add hide price rules in this store.', 'hide-price-and-add-to-cart-for-woocommerce' ),
				'public'              => false,
				'show_ui'             => true,
				'show_in_menu'        => 'woocommerce',
				'menu_icon'           => 'dashicons-archive',
				'capability_type'     => 'post',
				'map_meta_cap'        => true,
				'publicly_queryable'  => false,
				'exclude_from_search' => true,
				'hierarchical'        => false,
				'rewrite'             => false,
				'query_var'           => false,
				'supports'            => array( 'title', 'excerpt', 'thumbnail' ),
				'has_archive'         => false,
				'show_in_nav_menus'   => false,
				'show_in_rest'        => false,
			)
		);

		register_post_type( 'wmhp_hide_price', $args );
	}
}

new WMHP_Hide_Price();
