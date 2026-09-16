<?php
/**
 * Products and taxonomies meta box.
 *
 * @package hide-price-and-add-to-cart-for-woocommerce
 */

defined( 'ABSPATH' ) || exit;

global $post;

$wmhp_rule_id = $post->ID;

$wmhp_all_products = (string) get_post_meta( $wmhp_rule_id, 'wmhp_all_products', true );
$wmhp_products     = array_map( 'intval', (array) get_post_meta( $wmhp_rule_id, 'wmhp_products', true ) );
$wmhp_categories   = array_map( 'intval', (array) get_post_meta( $wmhp_rule_id, 'wmhp_categories', true ) );
$wmhp_tags         = array_map( 'intval', (array) get_post_meta( $wmhp_rule_id, 'wmhp_tags', true ) );
$wmhp_brands       = array_map( 'intval', (array) get_post_meta( $wmhp_rule_id, 'wmhp_brands', true ) );

$wmhp_taxonomies = array(
	'wmhp_categories' => array(
		'taxonomy' => 'product_cat',
		'label'    => __( 'Select Categories', 'hide-price-and-add-to-cart-for-woocommerce' ),
		'tip'      => __( 'Apply the rule to every product in these categories.', 'hide-price-and-add-to-cart-for-woocommerce' ),
		'row'      => 'wmhp_cats_tr',
		'selected' => $wmhp_categories,
	),
	'wmhp_tags'       => array(
		'taxonomy' => 'product_tag',
		'label'    => __( 'Select Tags', 'hide-price-and-add-to-cart-for-woocommerce' ),
		'tip'      => __( 'Apply the rule to every product with these tags.', 'hide-price-and-add-to-cart-for-woocommerce' ),
		'row'      => 'wmhp_tags_tr',
		'selected' => $wmhp_tags,
	),
	'wmhp_brands'     => array(
		'taxonomy' => 'product_brand',
		'label'    => __( 'Select Brands', 'hide-price-and-add-to-cart-for-woocommerce' ),
		'tip'      => __( 'Apply the rule to every product of these brands.', 'hide-price-and-add-to-cart-for-woocommerce' ),
		'row'      => 'wmhp_brands_tr',
		'selected' => $wmhp_brands,
	),
);
?>
<div class="wp-metabox metabox wmhp_metabox">
	<table class="wmhp_metabox_table">
		<tr>
			<th>
				<label for="wmhp_all_products"><?php esc_html_e( 'All products', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<input type="checkbox" name="wmhp_all_products" id="wmhp_all_products" value="yes" <?php checked( 'yes', $wmhp_all_products ); ?>>
				<?php echo wc_help_tip( __( 'Apply this rule on all products.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- wc_help_tip() returns escaped markup. ?>
			</td>
		</tr>
		<tr class="wmhp_products_tr">
			<th>
				<label for="wmhp_products"><?php esc_html_e( 'Select Products', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></label>
			</th>
			<td>
				<select class="wmhp_products" name="wmhp_products[]" id="wmhp_products" multiple data-placeholder="<?php esc_attr_e( 'Search products…', 'hide-price-and-add-to-cart-for-woocommerce' ); ?>">
					<?php
					foreach ( $wmhp_products as $wmhp_product_id ) :
						$wmhp_product = wc_get_product( $wmhp_product_id );
						if ( ! $wmhp_product ) {
							continue;
						}
						?>
						<option value="<?php echo (int) $wmhp_product->get_id(); ?>" selected><?php echo esc_html( $wmhp_product->get_name() ); ?></option>
					<?php endforeach; ?>
				</select>
				<?php echo wc_help_tip( __( 'Select individual products for the rule.', 'hide-price-and-add-to-cart-for-woocommerce' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</td>
		</tr>
		<?php foreach ( $wmhp_taxonomies as $wmhp_field => $wmhp_tax ) : ?>
			<tr class="<?php echo esc_attr( $wmhp_tax['row'] ); ?>">
				<th>
					<label for="<?php echo esc_attr( $wmhp_field ); ?>"><?php echo esc_html( $wmhp_tax['label'] ); ?></label>
				</th>
				<td>
					<?php if ( taxonomy_exists( $wmhp_tax['taxonomy'] ) ) : ?>
						<select class="wmhp_select2" name="<?php echo esc_attr( $wmhp_field ); ?>[]" id="<?php echo esc_attr( $wmhp_field ); ?>" multiple>
							<?php
							$wmhp_terms = get_terms(
								array(
									'taxonomy'   => $wmhp_tax['taxonomy'],
									'hide_empty' => false,
								)
							);
							if ( ! is_wp_error( $wmhp_terms ) ) :
								foreach ( $wmhp_terms as $wmhp_term ) :
									?>
									<option value="<?php echo (int) $wmhp_term->term_id; ?>" <?php selected( in_array( (int) $wmhp_term->term_id, $wmhp_tax['selected'], true ) ); ?>><?php echo esc_html( $wmhp_term->name ); ?></option>
									<?php
								endforeach;
							endif;
							?>
						</select>
						<?php echo wc_help_tip( $wmhp_tax['tip'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<?php else : ?>
						<p class="description"><?php esc_html_e( 'This taxonomy is not available on your store.', 'hide-price-and-add-to-cart-for-woocommerce' ); ?></p>
					<?php endif; ?>
				</td>
			</tr>
		<?php endforeach; ?>
	</table>
</div>
