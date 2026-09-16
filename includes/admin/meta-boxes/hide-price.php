<?php
/**
 * Hide price and add to cart options meta box.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

global $post;

$wmhp_rule_id = $post->ID;

$wmhp_hide_price         = (string) get_post_meta( $wmhp_rule_id, 'wmhp_hide_price', true );
$wmhp_replace_price_text = (string) get_post_meta( $wmhp_rule_id, 'wmhp_replace_price_text', true );
$wmhp_hide_atc           = (string) get_post_meta( $wmhp_rule_id, 'wmhp_hide_atc', true );
$wmhp_replace_atc_text   = (string) get_post_meta( $wmhp_rule_id, 'wmhp_replace_atc_text', true );
$wmhp_hide_atc_options   = (string) get_post_meta( $wmhp_rule_id, 'wmhp_hide_atc_options', true );
$wmhp_replace_atc_link   = (string) get_post_meta( $wmhp_rule_id, 'wmhp_replace_atc_link', true );

// Custom link button styling options.
$wmhp_atc_btn_no_default = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_no_default', true );
$wmhp_atc_btn_class      = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_class', true );
$wmhp_atc_btn_bg         = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_bg', true );
$wmhp_atc_btn_color      = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_color', true );
$wmhp_atc_btn_width      = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_width', true );
$wmhp_atc_btn_height     = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_height', true );
$wmhp_atc_btn_padding    = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_padding', true );
$wmhp_atc_btn_margin     = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_margin', true );
$wmhp_atc_btn_radius     = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_radius', true );
$wmhp_atc_btn_font_size  = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_font_size', true );
$wmhp_atc_btn_custom_css = (string) get_post_meta( $wmhp_rule_id, 'wmhp_atc_btn_custom_css', true );

$wmhp_style_fields = array(
	'wmhp_atc_btn_width'     => array( __( 'Width', 'hide-price-and-add-to-cart-for-woocommerce' ), $wmhp_atc_btn_width, 'e.g. 200px or 100%', __( 'CSS width value. ex. "200px" or "100%".', 'hide-price-and-add-to-cart-for-woocommerce' ) ),
	'wmhp_atc_btn_height'    => array( __( 'Height', 'hide-price-and-add-to-cart-for-woocommerce' ), $wmhp_atc_btn_height, 'e.g. 48px', __( 'CSS height value. ex. "48px".', 'hide-price-and-add-to-cart-for-woocommerce' ) ),
	'wmhp_atc_btn_padding'   => array( __( 'Padding', 'hide-price-and-add-to-cart-for-woocommerce' ), $wmhp_atc_btn_padding, 'e.g. 10px 20px', __( 'CSS padding value. ex. "10px 20px".', 'hide-price-and-add-to-cart-for-woocommerce' ) ),
	'wmhp_atc_btn_margin'    => array( __( 'Margin', 'hide-price-and-add-to-cart-for-woocommerce' ), $wmhp_atc_btn_margin, 'e.g. 10px 0', __( 'CSS margin value. ex. "10px 0".', 'hide-price-and-add-to-cart-for-woocommerce' ) ),
	'wmhp_atc_btn_radius'    => array( __( 'Border radius', 'hide-price-and-add-to-cart-for-woocommerce' ), $wmhp_atc_btn_radius, 'e.g. 4px', __( 'CSS border-radius value. ex. "4px".', 'hide-price-and-add-to-cart-for-woocommerce' ) ),
	'wmhp_atc_btn_font_size' => array( __( 'Font size', 'hide-price-and-add-to-cart-for-woocommerce' ), $wmhp_atc_btn_font_size, 'e.g. 16px', __( 'CSS font-size value. ex. "16px".', 'hide-price-and-add-to-cart-for-woocommerce' ) ),
);
?>

<div class="wp-metabox metabox wmhp_metabox">
	<?php wp_nonce_field( 'woomangers_save_data', 'woomangers_meta_nonce' ); ?>
	<table class="wmhp_metabox_table">
		<tr>
			<th>
				<label for="wmhp_hide_price_field"><?php esc_html_e( 'Hide Price?', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="checkbox" name="wmhp_hide_price" id="wmhp_hide_price_field" value="yes" <?php checked( 'yes', $wmhp_hide_price ); ?>>
				<?php echo wc_help_tip( __( 'For selected users and roles, hide prices of selected products and taxonomies.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_help_tip() returns escaped markup. ?>
			</td>
		</tr>
		<tr>
			<th>
				<label for="wmhp_replace_price_text"><?php esc_html_e( 'Replace text with price', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="text" name="wmhp_replace_price_text" id="wmhp_replace_price_text" value="<?php echo esc_attr( $wmhp_replace_price_text ); ?>">
				<?php echo wc_help_tip( __( 'Text to replace the prices. ex. "Ask for Price".', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
		<tr>
			<th>
				<label for="wmhp_hide_atc_field"><?php esc_html_e( 'Hide Add to cart?', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="checkbox" name="wmhp_hide_atc" id="wmhp_hide_atc_field" value="yes" <?php checked( 'yes', $wmhp_hide_atc ); ?>>
				<?php echo wc_help_tip( __( 'For selected users and roles, hide the Add to Cart button of selected products and taxonomies.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
		<tr>
			<th>
				<?php esc_html_e( 'Replace add to cart options', 'hide-price-and-add-to-cart-for-woocommerce' ); ?>
			</th>
			<td>
				<label for="wmhp_hide_atc_options_1">
					<input type="radio" name="wmhp_hide_atc_options" id="wmhp_hide_atc_options_1" value="text" <?php checked( 'text', $wmhp_hide_atc_options ); ?>>
					<?php esc_html_e( 'Replace with Text', 'hide-price-and-add-to-cart-for-woocommerce' ); ?>
				</label>
				<br/>
				<label for="wmhp_hide_atc_options_2">
					<input type="radio" name="wmhp_hide_atc_options" id="wmhp_hide_atc_options_2" value="link" <?php checked( 'link', $wmhp_hide_atc_options ); ?>>
					<?php esc_html_e( 'Replace with custom link button', 'hide-price-and-add-to-cart-for-woocommerce' ); ?>
				</label>
				<br/>
			</td>
		</tr>
		<tr class="wmhp_atc_replace_text">
			<th>
				<label for="wmhp_replace_atc_text"><?php esc_html_e( 'Text/Button Text', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="text" name="wmhp_replace_atc_text" id="wmhp_replace_atc_text" value="<?php echo esc_attr( $wmhp_replace_atc_text ); ?>" >
				<?php echo wc_help_tip( __( 'Text to replace the add to cart. ex. "Request a Quote".', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<label for="wmhp_replace_atc_link"><?php esc_html_e( 'Custom link', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="url" name="wmhp_replace_atc_link" id="wmhp_replace_atc_link" value="<?php echo esc_attr( $wmhp_replace_atc_link ); ?>" >
				<?php echo wc_help_tip( __( 'Custom url of button.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link wmhp_atc_style_heading">
			<th colspan="2">
				<h4 class="wmhp_style_heading"><?php esc_html_e( 'Button Styling', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></h4>
			</th>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<label for="wmhp_atc_btn_class"><?php esc_html_e( 'Button CSS classes', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_class" id="wmhp_atc_btn_class" value="<?php echo esc_attr( $wmhp_atc_btn_class ); ?>" placeholder="e.g. btn btn-primary">
				<?php echo wc_help_tip( __( 'Space-separated CSS classes to add to the button. ex. "btn btn-primary".', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<label for="wmhp_atc_btn_no_default"><?php esc_html_e( 'Remove default button style', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="checkbox" name="wmhp_atc_btn_no_default" id="wmhp_atc_btn_no_default" value="yes" <?php checked( 'yes', $wmhp_atc_btn_no_default ); ?>>
				<?php echo wc_help_tip( __( 'Remove the theme default "button" class so only your own classes and styles apply.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<label for="wmhp_atc_btn_bg"><?php esc_html_e( 'Background color', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="text" class="wmhp-color-field" name="wmhp_atc_btn_bg" id="wmhp_atc_btn_bg" value="<?php echo esc_attr( $wmhp_atc_btn_bg ); ?>" data-default-color="">
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<label for="wmhp_atc_btn_color"><?php esc_html_e( 'Text color', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="text" class="wmhp-color-field" name="wmhp_atc_btn_color" id="wmhp_atc_btn_color" value="<?php echo esc_attr( $wmhp_atc_btn_color ); ?>" data-default-color="">
			</td>
		</tr>
		<?php foreach ( $wmhp_style_fields as $wmhp_field_key => $wmhp_field ) : ?>
			<tr class="wmhp_atc_custom_link">
				<th>
					<label for="<?php echo esc_attr( $wmhp_field_key ); ?>"><?php echo esc_html( $wmhp_field[0] ); ?></label>
				</th>
				<td>
					<input type="text" name="<?php echo esc_attr( $wmhp_field_key ); ?>" id="<?php echo esc_attr( $wmhp_field_key ); ?>" value="<?php echo esc_attr( $wmhp_field[1] ); ?>" placeholder="<?php echo esc_attr( $wmhp_field[2] ); ?>">
					<?php echo wc_help_tip( $wmhp_field[3] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</td>
			</tr>
		<?php endforeach; ?>
		<tr class="wmhp_atc_custom_link">
			<th>
				<label for="wmhp_atc_btn_custom_css"><?php esc_html_e( 'Additional CSS', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<textarea name="wmhp_atc_btn_custom_css" id="wmhp_atc_btn_custom_css" rows="3" placeholder="e.g. text-transform: uppercase; letter-spacing: 1px;"><?php echo esc_textarea( $wmhp_atc_btn_custom_css ); ?></textarea>
				<?php echo wc_help_tip( __( 'Extra CSS declarations applied to the button. Unsupported or unsafe properties are removed automatically.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
	</table>
</div>
