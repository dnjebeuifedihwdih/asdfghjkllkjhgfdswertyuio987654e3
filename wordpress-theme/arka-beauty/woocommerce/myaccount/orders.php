<?php
/**
 * Custom My Account Orders Cards View.
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_account_orders', $has_orders );

if ( $has_orders ) :
	?>
	<div class="arka-orders-list">
		<?php
		foreach ( $customer_orders->orders as $customer_order ) :
			$order = wc_get_order( $customer_order );
			?>
			<article class="arka-order-card">
				<div class="arka-order-card__top">
					<div>
						<strong>سفارش #<?php echo esc_html( $order->get_order_number() ); ?></strong>
						<small><?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?></small>
					</div>
					<span class="arka-order-status"><?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?></span>
				</div>
				<div class="arka-order-card__foot">
					<span>مبلغ کل: <strong><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></strong></span>
					<a class="arka-btn-outline" href="<?php echo esc_url( $order->get_view_order_url() ); ?>">جزئیات سفارش ←</a>
				</div>
			</article>
		<?php endforeach; ?>
	</div>
<?php else : ?>
	<div class="arka-acc-empty">
		<p><?php esc_html_e( 'هنوز هیچ سفارشی ثبت نکرده‌اید.', 'arka-beauty' ); ?></p>
		<a class="arka-btn-accent" href="<?php echo esc_url( arka_get_demo_page_url( 'shop' ) ); ?>"><?php esc_html_e( 'شروع خرید ←', 'arka-beauty' ); ?></a>
	</div>
<?php endif; ?>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
