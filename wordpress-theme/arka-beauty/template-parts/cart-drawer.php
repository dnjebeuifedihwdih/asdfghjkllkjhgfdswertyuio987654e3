<?php
/**
 * Slide-Over Mini Cart Drawer (Matches Active Demo Theme).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo = $args['demo'] ?? arka_get_active_demo();
?>
<div id="arka-cart-drawer-backdrop" class="arka-drawer-backdrop" hidden></div>
<aside id="arka-cart-drawer" class="arka-cart-drawer arka-cart-drawer--<?php echo esc_attr( $demo ); ?>" aria-hidden="true">
	<div class="arka-cart-drawer__head">
		<strong><?php esc_html_e( 'سبد خرید شما', 'arka-beauty' ); ?></strong>
		<button type="button" class="arka-drawer-close js-arka-close-cart" aria-label="<?php esc_attr_e( 'بستن', 'arka-beauty' ); ?>">✕</button>
	</div>
	<div id="arka-cart-drawer-body" class="arka-cart-drawer__body">
		<?php get_template_part( 'template-parts/cart-drawer-items' ); ?>
	</div>
</aside>
