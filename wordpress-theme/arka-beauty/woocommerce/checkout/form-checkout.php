<?php
/**
 * Custom Theme-Matched WooCommerce Checkout Template (RTL 2-Column Adaptive).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo = arka_get_active_demo();
do_action( 'woocommerce_before_checkout_form', $checkout );

if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
	echo esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'برای تکمیل خرید باید وارد حساب کاربری خود شوید.', 'arka-beauty' ) ) );
	return;
}
?>

<div class="arka-wc-checkout-shell arka-wc-surface--<?php echo esc_attr( $demo ); ?>">
	<div class="arka-wc-step-bar">
		<a href="<?php echo esc_url( arka_get_demo_page_url( 'cart', $demo ) ); ?>">۰۱ · سبد خرید</a>
		<span>←</span>
		<span class="is-active">۰۲ · اطلاعات ارسال و پرداخت</span>
		<span>←</span>
		<span>۰۳ · تایید نهایی</span>
	</div>

	<form name="checkout" method="post" class="checkout woocommerce-checkout arka-wc-checkout-grid" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data">
		<div class="arka-wc-checkout-fields-col">
			<?php if ( $checkout->get_checkout_fields() ) : ?>
				<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>
				<div id="customer_details" class="arka-wc-checkout-card">
					<h2><?php esc_html_e( 'مشخصات گیرنده و نشانی تحویل', 'arka-beauty' ); ?></h2>
					<?php do_action( 'woocommerce_checkout_billing' ); ?>
					<?php do_action( 'woocommerce_checkout_shipping' ); ?>
				</div>
				<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>
			<?php endif; ?>
		</div>

		<aside class="arka-wc-checkout-review-col">
			<div class="arka-wc-checkout-card arka-wc-checkout-card--sticky">
				<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
				<h2 id="order_review_heading"><?php esc_html_e( 'بازبینی سفارش و درگاه پرداخت', 'arka-beauty' ); ?></h2>
				<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>
				<div id="order_review" class="woocommerce-checkout-review-order">
					<?php do_action( 'woocommerce_checkout_order_review' ); ?>
				</div>
				<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
				<div class="arka-wc-trust-badges">
					<span>🔒 پرداخت امن بانکی / پرداخت در محل تهران</span>
					<span>🎁 ارسال نمونه رایگان با هر سفارش</span>
				</div>
			</div>
		</aside>
	</form>
</div>

<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>
