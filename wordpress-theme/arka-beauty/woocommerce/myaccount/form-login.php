<?php
/**
 * Custom Skin-Matched WooCommerce Login & Register Portal.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo     = arka_get_active_demo();
$defaults = arka_get_demo_defaults( $demo );
do_action( 'woocommerce_before_customer_login_form' );
?>
<div class="arka-auth-shell arka-auth-shell--<?php echo esc_attr( $demo ); ?>">
	<div class="arka-auth-header">
		<span class="arka-kicker"><?php echo esc_html( $defaults['club_name'] ); ?></span>
		<h1>ورود یا عضویت در <?php echo esc_html( $defaults['brand_name'] ); ?></h1>
	</div>

	<div class="arka-auth-grid" id="customer_login">
		<div class="arka-auth-card">
			<h2><?php esc_html_e( 'ورود به حساب کاربری', 'arka-beauty' ); ?></h2>
			<form class="woocommerce-form woocommerce-form-login login" method="post">
				<?php do_action( 'woocommerce_login_form_start' ); ?>
				<p>
					<label for="username"><?php esc_html_e( 'نام کاربری یا ایمیل *', 'arka-beauty' ); ?></label>
					<input type="text" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required />
				</p>
				<p>
					<label for="password"><?php esc_html_e( 'رمز عبور *', 'arka-beauty' ); ?></label>
					<input type="password" name="password" id="password" autocomplete="current-password" required />
				</p>
				<?php do_action( 'woocommerce_login_form' ); ?>
				<p class="arka-auth-remember">
					<label><input name="rememberme" type="checkbox" id="rememberme" value="forever" /> <span><?php esc_html_e( 'مرا به خاطر بسپار', 'arka-beauty' ); ?></span></label>
					<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>"><?php esc_html_e( 'فراموشی رمز عبور؟', 'arka-beauty' ); ?></a>
				</p>
				<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
				<button type="submit" class="arka-btn-accent" name="login" value="<?php esc_attr_e( 'ورود به حساب', 'arka-beauty' ); ?>"><?php esc_html_e( 'ورود به حساب ←', 'arka-beauty' ); ?></button>
				<?php do_action( 'woocommerce_login_form_end' ); ?>
			</form>
		</div>

		<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>
			<div class="arka-auth-card">
				<h2><?php esc_html_e( 'عضویت سریع مشتری جدید', 'arka-beauty' ); ?></h2>
				<form method="post" class="woocommerce-form woocommerce-form-register register" <?php do_action( 'woocommerce_register_form_tag' ); ?>>
					<?php do_action( 'woocommerce_register_form_start' ); ?>
					<p>
						<label for="reg_email"><?php esc_html_e( 'نشانی ایمیل *', 'arka-beauty' ); ?></label>
						<input type="email" name="email" id="reg_email" autocomplete="email" required />
					</p>
					<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>
						<p>
							<label for="reg_password"><?php esc_html_e( 'رمز عبور *', 'arka-beauty' ); ?></label>
							<input type="password" name="password" id="reg_password" autocomplete="new-password" required />
						</p>
					<?php endif; ?>
					<?php do_action( 'woocommerce_register_form' ); ?>
					<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
					<button type="submit" class="arka-btn-dark" name="register" value="<?php esc_attr_e( 'ساخت حساب کاربری', 'arka-beauty' ); ?>"><?php esc_html_e( 'ساخت حساب کاربری ←', 'arka-beauty' ); ?></button>
					<?php do_action( 'woocommerce_register_form_end' ); ?>
				</form>
			</div>
		<?php endif; ?>
	</div>
</div>
<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
