<?php
/**
 * Custom Theme-Matched WooCommerce Cart Template (Synced with Active Demo).
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

$demo      = arka_get_active_demo();
$subtotal  = (float) WC()->cart->get_subtotal();
$threshold = 2500000;
$progress  = min( 100, (int) round( ( $subtotal / $threshold ) * 100 ) );
$remaining = max( 0, $threshold - $subtotal );

do_action( 'woocommerce_before_cart' );
?>

<div class="arka-wc-cart-shell arka-wc-surface--<?php echo esc_attr( $demo ); ?>">
	<div class="arka-wc-step-bar">
		<span class="is-active">۰۱ · سبد خرید</span>
		<span>←</span>
		<span>۰۲ · مشخصات ارسال و پرداخت</span>
		<span>←</span>
		<span>۰۳ · ثبت نهایی سفارش</span>
	</div>

	<div class="arka-free-ship-card">
		<div class="arka-free-ship-card__head">
			<strong>
				<?php
				if ( $remaining > 0 ) {
					echo esc_html( sprintf( 'تنها %s تا ارسال رایگان اکسپرس فاصله دارید', arka_format_toman( $remaining ) ) );
				} else {
					esc_html_e( 'سفارش شما مشمول ارسال رایگان اکسپرس + بسته‌بندی هدیه مومی شد!', 'arka-beauty' );
				}
				?>
			</strong>
			<span><?php echo esc_html( $progress ); ?>%</span>
		</div>
		<div class="arka-free-ship-bar__track"><span style="width: <?php echo esc_attr( $progress ); ?>%;"></span></div>
	</div>

	<form class="woocommerce-cart-form arka-wc-cart-grid" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
		<?php do_action( 'woocommerce_before_cart_table' ); ?>

		<div class="arka-wc-cart-items-col">
			<?php do_action( 'woocommerce_before_cart_contents' ); ?>

			<?php
			foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) :
				$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
				$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );

				if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) :
					$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
					$thumb_url         = wp_get_attachment_image_url( $_product->get_image_id(), 'medium' ) ?: arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
					?>
					<article class="arka-wc-cart-item woocommerce-cart-form__cart-item">
						<a class="arka-wc-cart-item__img" href="<?php echo esc_url( $product_permalink ); ?>">
							<img src="<?php echo esc_url( $thumb_url ); ?>" alt="<?php echo esc_attr( $_product->get_name() ); ?>" />
						</a>

						<div class="arka-wc-cart-item__meta">
							<small><?php echo esc_html( get_post_meta( $product_id, '_arka_brand', true ) ?: 'آرکا بیوتی' ); ?></small>
							<h3>
								<?php if ( $product_permalink ) : ?>
									<a href="<?php echo esc_url( $product_permalink ); ?>"><?php echo wp_kses_post( $_product->get_name() ); ?></a>
								<?php else : ?>
									<?php echo wp_kses_post( $_product->get_name() ); ?>
								<?php endif; ?>
							</h3>
							<?php echo wc_get_formatted_cart_item_data( $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<div class="arka-wc-cart-item__unit">قیمت واحد: <?php echo wp_kses_post( WC()->cart->get_product_price( $_product ) ); ?></div>
						</div>

						<div class="arka-wc-cart-item__qty">
							<?php
							if ( $_product->is_sold_individually() ) {
								$min_quantity = 1;
								$max_quantity = 1;
							} else {
								$min_quantity = 0;
								$max_quantity = $_product->get_max_purchase_quantity();
							}
							$product_quantity = woocommerce_quantity_input(
								[
									'input_name'   => "cart[{$cart_item_key}][qty]",
									'input_value'  => $cart_item['quantity'],
									'max_value'    => $max_quantity,
									'min_value'    => $min_quantity,
									'product_name' => $_product->get_name(),
								],
								$_product,
								false
							);
							echo apply_filters( 'woocommerce_cart_item_quantity', $product_quantity, $cart_item_key, $cart_item ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
							?>
						</div>

						<div class="arka-wc-cart-item__subtotal">
							<?php echo wp_kses_post( apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ) ); ?>
						</div>

						<div class="arka-wc-cart-item__remove">
							<?php
							echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
								'woocommerce_cart_item_remove_link',
								sprintf(
									'<a href="%s" class="remove" aria-label="%s" data-product_id="%s" data-product_sku="%s">✕</a>',
									esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
									esc_attr__( 'حذف این محصول', 'arka-beauty' ),
									esc_attr( $product_id ),
									esc_attr( $_product->get_sku() )
								),
								$cart_item_key
							);
							?>
						</div>
					</article>
				<?php endif; ?>
			<?php endforeach; ?>

			<?php do_action( 'woocommerce_cart_contents' ); ?>

			<div class="arka-wc-cart-toolbar">
				<?php if ( wc_coupons_enabled() ) : ?>
					<div class="arka-wc-coupon-box">
						<input type="text" name="coupon_code" class="input-text" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'کد تخفیف (مثلاً ARKA10)', 'arka-beauty' ); ?>" />
						<button type="submit" class="arka-btn-dark" name="apply_coupon" value="<?php esc_attr_e( 'اعمال کد', 'arka-beauty' ); ?>"><?php esc_html_e( 'اعمال کد تخفیف', 'arka-beauty' ); ?></button>
						<?php do_action( 'woocommerce_cart_coupon' ); ?>
					</div>
				<?php endif; ?>

				<button type="submit" class="arka-btn-outline" name="update_cart" value="<?php esc_attr_e( 'به‌روزرسانی سبد خرید', 'arka-beauty' ); ?>"><?php esc_html_e( 'به‌روزرسانی سبد خرید', 'arka-beauty' ); ?></button>
				<?php do_action( 'woocommerce_cart_actions' ); ?>
				<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
			</div>

			<?php do_action( 'woocommerce_after_cart_contents' ); ?>
		</div>

		<aside class="arka-wc-cart-summary-col">
			<div class="arka-wc-summary-card">
				<h2><?php esc_html_e( 'خلاصه صورت‌حساب', 'arka-beauty' ); ?></h2>
				<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
				<div class="cart-collaterals">
					<?php do_action( 'woocommerce_cart_collaterals' ); ?>
				</div>
				<div class="arka-wc-trust-badges">
					<span>✓ تضمین ۱۰۰٪ اصالت کالا</span>
					<span>✓ ارسال رایگان بالای ۲.۵ میلیون</span>
					<span>✓ بسته‌بندی هدیه اختصاصی</span>
				</div>
			</div>
		</aside>

		<?php do_action( 'woocommerce_after_cart_table' ); ?>
	</form>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>
