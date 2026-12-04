<?php
/**
 * Custom Empty WooCommerce Cart Template.
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;
$demo = arka_get_active_demo();
?>
<div class="arka-wc-empty-box arka-wc-surface--<?php echo esc_attr( $demo ); ?>">
	<span class="arka-kicker">سبد خرید آرکا بیوتی</span>
	<h2><?php esc_html_e( 'سبد خرید شما در حال حاضر خالی است', 'arka-beauty' ); ?></h2>
	<p><?php esc_html_e( 'برای کشف رنگ مناسب پوست یا انتخاب فرمول‌های محبوب، وارد فروشگاه شوید.', 'arka-beauty' ); ?></p>
	<div class="arka-wc-empty-actions">
		<a class="arka-btn-accent" href="<?php echo esc_url( arka_get_demo_page_url( 'shop', $demo ) ); ?>"><?php esc_html_e( 'بازگشت به فروشگاه ←', 'arka-beauty' ); ?></a>
		<a class="arka-btn-outline" href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', $demo ) ); ?>"><?php esc_html_e( 'آزمون کشف رنگ', 'arka-beauty' ); ?></a>
	</div>
</div>
