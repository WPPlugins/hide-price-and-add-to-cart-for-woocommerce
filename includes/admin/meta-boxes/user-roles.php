<?php
/**
 * Users and roles meta box.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

global $wp_roles, $post;

$wmhp_rule_id = $post->ID;

$wmhp_role_names  = $wp_roles ? $wp_roles->get_names() : array();
$wmhp_users       = array_map( 'intval', (array) get_post_meta( $wmhp_rule_id, 'wmhp_users', true ) );
$wmhp_users_roles = array_map( 'strval', (array) get_post_meta( $wmhp_rule_id, 'wmhp_users_roles', true ) );
?>
<div class="wp-metabox metabox wmhp_metabox">
	<table class="wmhp_metabox_table">
		<tr>
			<th>
				<label for="wmhp_users"><?php esc_html_e( 'Select User(s)', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<select class="wmhp_users" name="wmhp_users[]" id="wmhp_users" multiple data-placeholder="<?php esc_attr_e( 'Search users…', 'hide-price-and-add-to-cart-for-woocommerce' ); ?>">
					<?php
					foreach ( $wmhp_users as $wmhp_user_id ) :
						$wmhp_user = get_user_by( 'id', $wmhp_user_id );
						if ( ! $wmhp_user instanceof WP_User ) {
							continue;
						}
						?>
						<option value="<?php echo (int) $wmhp_user_id; ?>" selected><?php echo esc_html( $wmhp_user->display_name . ' (' . $wmhp_user->user_email . ')' ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php echo wc_help_tip( __( 'Select individual users for the rule.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_help_tip() returns escaped markup. ?>
			</td>
		</tr>
		<tr>
			<th>
				<label for="wmhp_users_roles"><?php esc_html_e( 'Include user roles', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<select class="wmhp_select2" name="wmhp_users_roles[]" id="wmhp_users_roles" multiple>
					<?php foreach ( $wmhp_role_names as $wmhp_role_val => $wmhp_role_name ) : ?>
						<option value="<?php echo esc_attr( $wmhp_role_val ); ?>" <?php selected( in_array( (string) $wmhp_role_val, $wmhp_users_roles, true ) ); ?>><?php echo esc_html( $wmhp_role_name ); ?></option>
					<?php endforeach; ?>
					<option value="guest" <?php selected( in_array( 'guest', $wmhp_users_roles, true ) ); ?>><?php esc_html_e( 'Guest (not logged in)', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></option>
				</select>
				<?php echo wc_help_tip( __( 'Select the user roles that apply to this rule. Leave users and roles empty to apply the rule to everyone.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
	</table>
</div>
