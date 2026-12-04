<?php
/**
 * Custom Theme-Matched WooCommerce My Account Portal Wrapper (Per Demo Skin).
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

$demo     = arka_get_active_demo();
$defaults = arka_get_demo_defaults( $demo );
$user     = wp_get_current_user();
?>
<div class="arka-account-portal arka-account-portal--<?php echo esc_attr( $demo ); ?>">
	<div class="arka-account-hero">
		<div>
			<span class="arka-kicker"><?php echo esc_html( $defaults['club_name'] ); ?></span>
			<h1>خوش آمدید، <?php echo esc_html( $user->display_name ?: $user->user_login ); ?> ✨</h1>
			<p>مدیریت سفارش‌ها، پروفایل پوست و رنگ اختصاصی و محصولات علاقه‌مندی شما در محیط ایزوله <?php echo esc_html( $defaults['title'] ); ?></p>
		</div>
		<div class="arka-loyalty-badge">
			<small>سطح عضویت کلاب</small>
			<strong>عضو طلایی استودیو</strong>
			<span>٪۱۰ هدیه خرید بعدی: ARKA10</span>
		</div>
	</div>

	<div class="arka-account-layout">
		<div class="arka-account-nav-col">
			<?php do_action( 'woocommerce_account_navigation' ); ?>
		</div>
		<div class="arka-account-content-col woocommerce-MyAccount-content">
			<?php do_action( 'woocommerce_account_content' ); ?>
		</div>
	</div>
</div>
