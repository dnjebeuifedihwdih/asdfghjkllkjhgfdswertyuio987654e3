<?php
/**
 * Custom My Account Endpoint: Saved Wishlist Grid.
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

$uid  = get_current_user_id();
$demo = arka_get_active_demo();
$list = get_user_meta( $uid, '_arka_wishlist', true );
$list = is_array( $list ) ? array_filter( array_map( 'absint', $list ) ) : [];
?>
<div class="arka-acc-welcome-panel">
	<h3>محصولات ذخیره‌شده و علاقه‌مندی‌ها</h3>
	<?php if ( ! empty( $list ) && function_exists( 'wc_get_product' ) ) : ?>
		<div class="arka-products-grid-3">
			<?php
			foreach ( $list as $pid ) {
				$product = wc_get_product( $pid );
				if ( $product ) {
					arka_render_product_card_html( $product, [], $demo );
				}
			}
			?>
		</div>
	<?php else : ?>
		<p>هنوز محصولی به لیست علاقه‌مندی‌های خود اضافه نکرده‌اید. روی قلب کنار هر محصول کلیک کنید تا اینجا نمایش داده شود.</p>
		<a class="arka-btn-accent" href="<?php echo esc_url( arka_get_demo_page_url( 'shop', $demo ) ); ?>">مشاهده فروشگاه ←</a>
	<?php endif; ?>
</div>
