<?php
/**
 * Custom My Account Dashboard (Orders summary, Saved Skin Type, Quick Actions).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$uid        = get_current_user_id();
$skin_type  = get_user_meta( $uid, '_arka_skin_type', true ) ?: 'تعیین‌نشده';
$undertone  = get_user_meta( $uid, '_arka_undertone', true ) ?: 'خنثی';
$wishlist   = get_user_meta( $uid, '_arka_wishlist', true );
$wish_count = is_array( $wishlist ) ? count( $wishlist ) : 0;
$orders     = wc_get_orders( [ 'customer' => $uid, 'limit' => 5 ] );
?>
<div class="arka-account-stats-3">
	<div class="arka-acc-stat">
		<small>تعداد سفارش‌ها</small>
		<strong><?php echo esc_html( count( $orders ) ); ?></strong>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>">مشاهده تاریخچه ←</a>
	</div>
	<div class="arka-acc-stat">
		<small>پروفایل پوست و آندرتون</small>
		<strong><?php echo esc_html( $skin_type . ' · ' . $undertone ); ?></strong>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'shade-profile' ) ); ?>">ویرایش مشخصات ←</a>
	</div>
	<div class="arka-acc-stat">
		<small>علاقه‌مندی‌های ذخیره شده</small>
		<strong><?php echo esc_html( $wish_count ); ?> محصول</strong>
		<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'wishlist' ) ); ?>">مشاهده لیست ←</a>
	</div>
</div>

<div class="arka-acc-welcome-panel">
	<h3>پیشخوان اختصاصی آرکا بیوتی</h3>
	<p>از منوی کناری می‌توانید سفارش‌های فعال خود را پیگیری کنید، کد رنگ و نوع پوست خود را ثبت کنید تا پیشنهادات دقیق‌تری دریافت کنید، و آدرس‌های ارسال خود را مدیریت نمایید.</p>
	<?php
	do_action( 'woocommerce_account_dashboard' );
	?>
</div>
