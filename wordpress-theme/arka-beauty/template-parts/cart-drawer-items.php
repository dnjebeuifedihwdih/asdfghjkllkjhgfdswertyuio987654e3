<?php
/**
 * Mini Cart Drawer Body (Refreshed dynamically via WooCommerce Cart Fragments).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo = arka_get_active_demo();
if ( ! function_exists( 'WC' ) || ! WC()->cart || WC()->cart->is_empty() ) :
	?>
	<div class="arka-drawer-empty">
		<p><?php esc_html_e( 'سبد خرید شما در حال حاضر خالی است.', 'arka-beauty' ); ?></p>
		<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', $demo ) ); ?>" class="arka-btn-accent"><?php esc_html_e( 'مشاهده محصولات', 'arka-beauty' ); ?></a>
	</div>
	<?php
	return;
endif;

$subtotal  = (float) WC()->cart->get_subtotal();
$threshold = 2500000;
$progress  = min( 100, (int) round( ( $subtotal / $threshold ) * 100 ) );
$remaining = max( 0, $threshold - $subtotal );
?>
<div class="arka-free-ship-bar">
	<p>
		<?php
		if ( $remaining > 0 ) {
			echo esc_html( sprintf( 'فقط %s دیگر تا ارسال رایگان اکسپرس باقی است!', arka_format_toman( $remaining ) ) );
		} else {
			esc_html_e( '🎉 تبریک! سفارش شما مشمول ارسال اکسپرس رایگان شد.', 'arka-beauty' );
		}
		?>
	</p>
	<div class="arka-free-ship-bar__track"><span style="width: <?php echo esc_attr( $progress ); ?>%;"></span></div>
</div>

<ul class="arka-drawer-items">
	<?php
	foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
		$product = $cart_item['data'];
		if ( ! $product || ! $product->exists() ) {
			continue;
		}
		$thumb = wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) ?: arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
		?>
		<li class="arka-drawer-item">
			<img src="<?php echo esc_url( $thumb ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" />
			<div class="arka-drawer-item__info">
				<strong><?php echo esc_html( $product->get_name() ); ?></strong>
				<small><?php echo esc_html( $cart_item['quantity'] ); ?> × <?php echo esc_html( arka_format_toman( $product->get_price() ) ); ?></small>
			</div>
			<a href="<?php echo esc_url( wc_get_cart_remove_url( $cart_item_key ) ); ?>" class="arka-drawer-item__remove" aria-label="<?php esc_attr_e( 'حذف', 'arka-beauty' ); ?>">✕</a>
		</li>
	<?php endforeach; ?>
</ul>

<div class="arka-drawer-footer">
	<div class="arka-drawer-total">
		<span><?php esc_html_e( 'جمع کل سبد:', 'arka-beauty' ); ?></span>
		<strong><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></strong>
	</div>
	<div class="arka-drawer-actions">
		<a href="<?php echo esc_url( arka_get_demo_page_url( 'cart', $demo ) ); ?>" class="arka-btn-outline"><?php esc_html_e( 'مشاهده سبد خرید', 'arka-beauty' ); ?></a>
		<a href="<?php echo esc_url( arka_get_demo_page_url( 'checkout', $demo ) ); ?>" class="arka-btn-accent"><?php esc_html_e( 'تسویه حساب ←', 'arka-beauty' ); ?></a>
	</div>
</div>
