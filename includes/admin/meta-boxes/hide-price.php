<?php
/**
 * WooManager Hide price and add to cart options.
 *
 * @package woo-managers-hide-price-lite
 */

defined( 'ABSPATH' ) || exit;

global $post;

$rule_id = $post->ID;

$wmhp_hide_price         = (string) get_post_meta( $rule_id, 'wmhp_hide_price', true );
$wmhp_replace_price_text = (string) get_post_meta( $rule_id, 'wmhp_replace_price_text', true );
$wmhp_hide_atc           = (string) get_post_meta( $rule_id, 'wmhp_hide_atc', true );
$wmhp_replace_atc_text   = (string) get_post_meta( $rule_id, 'wmhp_replace_atc_text', true );
$wmhp_hide_atc_options   = (string) get_post_meta( $rule_id, 'wmhp_hide_atc_options', true );
$wmhp_replace_atc_link   = (string) get_post_meta( $rule_id, 'wmhp_replace_atc_link', true );

// Custom link button styling options.
$wmhp_atc_btn_no_default = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_no_default', true );
$wmhp_atc_btn_class      = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_class', true );
$wmhp_atc_btn_bg         = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_bg', true );
$wmhp_atc_btn_color      = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_color', true );
$wmhp_atc_btn_width      = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_width', true );
$wmhp_atc_btn_height     = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_height', true );
$wmhp_atc_btn_padding    = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_padding', true );
$wmhp_atc_btn_margin     = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_margin', true );
$wmhp_atc_btn_radius     = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_radius', true );
$wmhp_atc_btn_font_size  = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_font_size', true );
$wmhp_atc_btn_custom_css = (string) get_post_meta( $rule_id, 'wmhp_atc_btn_custom_css', true );
?>

<div class="wp-metabox metabox wmhp_metabox">
	<?php wp_nonce_field( 'woomangers_save_data', 'woomangers_meta_nonce' ); ?>
	<table class="wmhp_metabox_table">
		<tr>
			<th>
				<?php esc_html_e( 'Hide Price?', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="checkbox" name="wmhp_hide_price" id="wmhp_hide_price" value="yes" <?php echo checked( 'yes', $wmhp_hide_price ); ?>>
				<?php wc_help_tip( 'For selected users and roles, hide prices of selected products and taxonomies.', true ); ?>
			</td>
		</tr>
		<tr>
			<th>
				<?php esc_html_e( 'Replace text with price', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_replace_price_text" id="wmhp_replace_price_text" value="<?php echo esc_attr( $wmhp_replace_price_text ); ?>">
				<?php wc_help_tip( 'Text to replace the prices. ex. "Ask for Price".', true ); ?>
			</td>
		</tr>
		<tr>
			<th>
				<?php esc_html_e( 'Hide Add to cart?', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="checkbox" name="wmhp_hide_atc" id="wmhp_hide_atc" value="yes" <?php echo checked( 'yes', $wmhp_hide_atc ); ?>>
				<?php wc_help_tip( 'For selected users and roles, hide prices of selected products and taxonomies.', true ); ?>
			</td>
		</tr>
		<tr>
			<th>
				<?php esc_html_e( 'Replace add to cart options', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="radio" name="wmhp_hide_atc_options" id="wmhp_hide_atc_options_1" value="text" <?php echo checked( 'text', $wmhp_hide_atc_options ); ?>>
				<?php esc_html_e( 'Replace with Text', 'wmhp_hide_price' ); ?>
				<br/>
				<input type="radio" name="wmhp_hide_atc_options" id="wmhp_hide_atc_options_2" value="link" <?php echo checked( 'link', $wmhp_hide_atc_options ); ?>>
				<?php esc_html_e( 'Replace with custom link button', 'wmhp_hide_price' ); ?>
				<br/>
			</td>
		</tr>
		<tr class="wmhp_atc_replace_text">
			<th>
				<?php esc_html_e( 'Text/Button Text', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_replace_atc_text" id="wmhp_replace_atc_text" value="<?php echo esc_attr( $wmhp_replace_atc_text ); ?>" >
				<?php wc_help_tip( 'Text to replace the add to cart. ex. "Request a Quote".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Custom link', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="url" name="wmhp_replace_atc_link" id="wmhp_replace_atc_link" value="<?php echo esc_attr( $wmhp_replace_atc_link ); ?>" >
				<?php wc_help_tip( 'Custom url of button.', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link wmhp_atc_style_heading">
			<th colspan="2">
				<h4 class="wmhp_style_heading"><?php esc_html_e( 'Button Styling', 'wmhp_hide_price' ); ?></h4>
			</th>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Button CSS classes', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_class" id="wmhp_atc_btn_class" value="<?php echo esc_attr( $wmhp_atc_btn_class ); ?>" placeholder="e.g. btn btn-primary">
				<?php wc_help_tip( 'Space-separated CSS classes to add to the button. ex. "btn btn-primary".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Remove default button style', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="checkbox" name="wmhp_atc_btn_no_default" id="wmhp_atc_btn_no_default" value="yes" <?php echo checked( 'yes', $wmhp_atc_btn_no_default ); ?>>
				<?php wc_help_tip( 'Remove the theme default "button" class so only your own classes and styles apply.', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Background color', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" class="wmhp-color-field" name="wmhp_atc_btn_bg" id="wmhp_atc_btn_bg" value="<?php echo esc_attr( $wmhp_atc_btn_bg ); ?>" data-default-color="">
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Text color', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" class="wmhp-color-field" name="wmhp_atc_btn_color" id="wmhp_atc_btn_color" value="<?php echo esc_attr( $wmhp_atc_btn_color ); ?>" data-default-color="">
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Width', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_width" id="wmhp_atc_btn_width" value="<?php echo esc_attr( $wmhp_atc_btn_width ); ?>" placeholder="e.g. 200px or 100%">
				<?php wc_help_tip( 'CSS width value. ex. "200px" or "100%".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Height', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_height" id="wmhp_atc_btn_height" value="<?php echo esc_attr( $wmhp_atc_btn_height ); ?>" placeholder="e.g. 48px">
				<?php wc_help_tip( 'CSS height value. ex. "48px".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Padding', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_padding" id="wmhp_atc_btn_padding" value="<?php echo esc_attr( $wmhp_atc_btn_padding ); ?>" placeholder="e.g. 10px 20px">
				<?php wc_help_tip( 'CSS padding value. ex. "10px 20px".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Margin', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_margin" id="wmhp_atc_btn_margin" value="<?php echo esc_attr( $wmhp_atc_btn_margin ); ?>" placeholder="e.g. 10px 0">
				<?php wc_help_tip( 'CSS margin value. ex. "10px 0".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Border radius', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_radius" id="wmhp_atc_btn_radius" value="<?php echo esc_attr( $wmhp_atc_btn_radius ); ?>" placeholder="e.g. 4px">
				<?php wc_help_tip( 'CSS border-radius value. ex. "4px".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Font size', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<input type="text" name="wmhp_atc_btn_font_size" id="wmhp_atc_btn_font_size" value="<?php echo esc_attr( $wmhp_atc_btn_font_size ); ?>" placeholder="e.g. 16px">
				<?php wc_help_tip( 'CSS font-size value. ex. "16px".', true ); ?>
			</td>
		</tr>
		<tr class="wmhp_atc_custom_link">
			<th>
				<?php esc_html_e( 'Additional CSS', 'wmhp_hide_price' ); ?>
			</th>
			<td>
				<textarea name="wmhp_atc_btn_custom_css" id="wmhp_atc_btn_custom_css" rows="3" placeholder="e.g. text-transform: uppercase; letter-spacing: 1px;"><?php echo esc_textarea( $wmhp_atc_btn_custom_css ); ?></textarea>
				<?php wc_help_tip( 'Extra CSS declarations applied to the button. Unsupported or unsafe properties are removed automatically.', true ); ?>
			</td>
		</tr>
	</table>
</div>
