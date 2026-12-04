<?php
/**
 * Custom WooCommerce Product Loop Card (Delegates cleanly to skin-aware card renderer).
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

global $product;
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
}

$demo = arka_get_active_demo();
arka_render_product_card_html( $product, [], $demo );
