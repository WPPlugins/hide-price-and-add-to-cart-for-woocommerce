<?php
/**
 * Ask whether to keep or delete the rules when the plugin is deleted.
 *
 * Clicking Delete on the Plugins screen opens a small dialog first. The
 * answer is stored, and uninstall.php acts on it. Deleting any other way
 * (bulk delete, WP-CLI) asks nothing and keeps the data.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

/**
 * Keep-or-delete prompt on the Plugins screen.
 */
class WMHP_Uninstall_Prompt {

	const OPTION = 'wmhp_uninstall_delete_data';

	/**
	 * Hook in.
	 */
	public static function init() {
		add_action( 'admin_footer-plugins.php', array( __CLASS__, 'print_dialog' ) );
		add_action( 'wp_ajax_wmhp_uninstall_choice', array( __CLASS__, 'save_choice' ) );
	}

	/**
	 * Is Hide Price Pro or B2B Managers Suite installed? Both read these rules.
	 *
	 * @return bool
	 */
	public static function shared_plugin_installed() {

		if ( ! function_exists( 'get_plugins' ) ) {
			require_once ABSPATH . 'wp-admin/includes/plugin.php';
		}

		foreach ( array_keys( get_plugins() ) as $plugin ) {
			if ( in_array( basename( $plugin ), array( 'hide-price-and-add-to-cart-pro.php', 'b2b-by-woomanagers.php' ), true ) ) {
				return true;
			}
		}

		return false;
	}

	/**
	 * Save the answer from the dialog.
	 */
	public static function save_choice() {

		check_ajax_referer( 'wmhp_uninstall_choice' );

		if ( ! current_user_can( 'delete_plugins' ) ) {
			wp_send_json_error( null, 403 );
		}

		$choice = isset( $_POST['choice'] ) ? sanitize_key( wp_unslash( $_POST['choice'] ) ) : '';

		update_option( self::OPTION, 'delete' === $choice ? 'yes' : 'no', false );

		wp_send_json_success();
	}

	/**
	 * The dialog and the script that opens it before WordPress's own Delete step.
	 */
	public static function print_dialog() {

		if ( ! current_user_can( 'delete_plugins' ) ) {
			return;
		}

		$shared = self::shared_plugin_installed();
		?>
		<dialog id="wmhp-uninstall-dialog" style="max-width:520px;padding:20px 24px;border:1px solid #c3c4c7;border-radius:4px;">
			<form method="dialog">
				<h2 style="margin-top:0;"><?php esc_html_e( 'Delete Hide Price and Add to Cart', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></h2>
				<?php if ( $shared ) : ?>
					<p><?php esc_html_e( 'Hide Price Pro or the B2B Managers Suite is installed and uses your Hide Price Rules, so the rules and settings will be kept.', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></p>
					<p style="text-align:right;margin-bottom:0;">
						<button type="submit" class="button" value="cancel"><?php esc_html_e( 'Cancel', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></button>
						<button type="submit" class="button button-primary" value="keep"><?php esc_html_e( 'Continue', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></button>
					</p>
				<?php else : ?>
					<p><?php esc_html_e( 'Do you also want to delete your Hide Price Rules and the plugin settings? Kept data comes back if you install the plugin again.', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></p>
					<p style="text-align:right;margin-bottom:0;">
						<button type="submit" class="button" value="cancel"><?php esc_html_e( 'Cancel', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></button>
						<button type="submit" class="button" value="keep"><?php esc_html_e( 'Keep my rules', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></button>
						<button type="submit" class="button button-primary" value="delete" style="background:#b32d2e;border-color:#b32d2e;"><?php esc_html_e( 'Delete rules too', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></button>
					</p>
				<?php endif; ?>
			</form>
		</dialog>
		<?php
		ob_start();
		?>
		( function () {
			var dialog   = document.getElementById( 'wmhp-uninstall-dialog' );
			var basename = <?php echo wp_json_encode( plugin_basename( WMHP_PLUGIN_FILE ) ); ?>;
			var nonce    = <?php echo wp_json_encode( wp_create_nonce( 'wmhp_uninstall_choice' ) ); ?>;
			var failed   = <?php echo wp_json_encode( __( 'Your choice could not be saved. Please try again.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); ?>;
			var answered = false;
			var pending  = null;

			if ( ! dialog || typeof dialog.showModal !== 'function' || ! window.fetch ) {
				return; // Very old browser: WordPress's own confirm runs and the data is kept.
			}

			// Capture phase, so this runs before WordPress's own Delete handler.
			document.addEventListener( 'click', function ( e ) {
				var link = e.target && e.target.closest ? e.target.closest( 'tr[data-plugin] a.delete' ) : null;
				var row  = link ? link.closest( 'tr[data-plugin]' ) : null;

				if ( ! row || row.getAttribute( 'data-plugin' ) !== basename ) {
					return;
				}

				if ( answered ) {
					answered = false; // Let WordPress carry on with its own confirmation.
					return;
				}

				e.preventDefault();
				e.stopImmediatePropagation();
				pending = link;
				dialog.returnValue = '';
				dialog.showModal();
			}, true );

			dialog.addEventListener( 'close', function () {
				var choice = dialog.returnValue;
				var link   = pending;

				pending = null;

				if ( ! link || ( 'delete' !== choice && 'keep' !== choice ) ) {
					return;
				}

				var body = new FormData();
				body.append( 'action', 'wmhp_uninstall_choice' );
				body.append( 'choice', choice );
				body.append( '_ajax_nonce', nonce );

				window.fetch( window.ajaxurl, { method: 'POST', credentials: 'same-origin', body: body } )
					.then( function ( response ) { return response.json(); } )
					.then( function ( result ) {
						if ( ! result || ! result.success ) {
							throw new Error( 'not saved' );
						}
						answered = true;
						link.click();
					} )
					.catch( function () {
						window.alert( failed );
					} );
			} );
		} )();
		<?php
		wp_print_inline_script_tag( ob_get_clean() );
	}
}

WMHP_Uninstall_Prompt::init();
