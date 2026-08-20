<?php
/**
 * Style one to display custom link to replace add to cart button.
 *
 * - Container of custom link
 * - Button HTML
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/wm-hide-price/custom-link/style-one.php.
 *
 * @package woo-managers-hide-price-lite
 */

defined( 'ABSPATH' ) || exit;

$button_class = isset( $button_class ) ? $button_class : 'button';
$button_style = isset( $button_style ) ? $button_style : '';

?>
<div class="wm-hide-atc-text-container">
	<a href="<?php echo esc_url( $replace_link ); ?>"<?php echo ( '' !== $button_class ) ? ' class="' . esc_attr( $button_class ) . '"' : ''; ?><?php echo ( '' !== $button_style ) ? ' style="' . esc_attr( $button_style ) . '"' : ''; ?>>
		<?php echo esc_html( $replace_text ); ?>
	</a>
</div>
