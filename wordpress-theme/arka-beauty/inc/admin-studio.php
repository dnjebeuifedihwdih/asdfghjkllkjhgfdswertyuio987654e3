<?php
/**
 * Arka Studio WordPress Admin Dashboard (One-Click Demo Importer, DB Isolation Inspector & Demo Switcher).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'admin_menu', function (): void {
	add_menu_page(
		__( 'آرکا استودیو', 'arka-beauty' ),
		__( 'آرکا استودیو', 'arka-beauty' ),
		'manage_options',
		'arka-studio',
		'arka_render_admin_studio_page',
		'dashicons-art',
		58
	);
} );

add_action( 'admin_post_arka_import_demo', function (): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'دسترسی غیرمجاز', 'arka-beauty' ) );
	}
	check_admin_referer( 'arka_studio_action' );

	$demo = isset( $_POST['demo_slug'] ) ? sanitize_key( wp_unslash( $_POST['demo_slug'] ) ) : 'modern';
	$res  = arka_import_isolated_demo( $demo, true );

	$redirect = add_query_arg(
		[
			'page'        => 'arka-studio',
			'arka_notice' => ! empty( $res['success'] ) ? 'imported' : 'error',
			'demo'        => $demo,
		],
		admin_url( 'admin.php' )
	);
	wp_safe_redirect( $redirect );
	exit;
} );

add_action( 'admin_post_arka_activate_demo', function (): void {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'دسترسی غیرمجاز', 'arka-beauty' ) );
	}
	check_admin_referer( 'arka_studio_action' );

	$demo = isset( $_POST['demo_slug'] ) ? sanitize_key( wp_unslash( $_POST['demo_slug'] ) ) : 'modern';
	if ( in_array( $demo, arka_get_valid_demos(), true ) ) {
		$pages = get_option( 'arka_demo_' . $demo . '_pages', [] );
		if ( empty( $pages ) ) {
			arka_import_isolated_demo( $demo, true );
		} else {
			arka_activate_demo_environment( $demo );
			if ( class_exists( '\Elementor\Plugin' ) ) {
				\Elementor\Plugin::$instance->files_manager->clear_cache();
			}
		}
	}

	wp_safe_redirect( add_query_arg( [ 'page' => 'arka-studio', 'arka_notice' => 'activated', 'demo' => $demo ], admin_url( 'admin.php' ) ) );
	exit;
} );

function arka_render_admin_studio_page(): void {
	$active_demo = get_option( 'arka_active_demo', 'modern' );
	$active_info = arka_get_demo_defaults( $active_demo );
	$notice      = isset( $_GET['arka_notice'] ) ? sanitize_key( wp_unslash( $_GET['arka_notice'] ) ) : '';
	?>
	<div class="wrap" dir="rtl" style="font-family: Vazirmatn, Tahoma, sans-serif; max-width: 1180px; margin-top: 24px;">
		<div style="display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 10px;">
			<h1 style="font-weight: 800; font-size: 26px; margin: 0;">آرکا استودیو — مدیریت دموهای ایزوله و المنتور</h1>
			<span style="background: <?php echo esc_attr( $active_info['accent'] ); ?>; color: #fff; padding: 6px 14px; border-radius: 999px; font-size: 12px; font-weight: 700;">
				دموی فعال فروشگاه: <?php echo esc_html( $active_info['title'] ); ?>
			</span>
		</div>
		<p style="color: #555; margin-bottom: 24px; line-height: 1.8;">
			تغییر، نصب و اعمال دمو <strong>فقط از همین بخش پیشخوان وردپرس</strong> انجام می‌شود و هیچ نوار تغییر دمویی در ظاهر فروشگاه به مشتریان نمایش داده نمی‌شود.
			هر دمو دارای دیتابیس تنظیمات مجزا، منوی اختصاصی، برگه‌های استاندارد و برگه‌های ووکامرس با پیشوند مستقل است تا بدون تداخل آماده استفاده و فروش باشد.
		</p>

		<?php if ( 'imported' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p>دمو با موفقیت نصب و به‌عنوان ظاهر رسمی فروشگاه روی سایت فعال شد.</p></div>
		<?php elseif ( 'activated' === $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p>دموی انتخاب‌شده با موفقیت روی کل فروشگاه اعمال و فعال شد.</p></div>
		<?php endif; ?>

		<div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(340px, 1fr)); gap: 20px;">
			<?php
			$page_labels = [
				'shop'      => 'فروشگاه',
				'cart'      => 'سبد خرید',
				'checkout'  => 'تسویه حساب',
				'myaccount' => 'حساب کاربری',
				'about'     => 'درباره ما',
				'contact'   => 'تماس با ما',
				'quiz'      => 'کشف رنگ',
				'faq'       => 'سوالات متداول',
			];

			foreach ( arka_get_valid_demos() as $slug ) :
				$info          = arka_get_demo_defaults( $slug );
				$pages         = get_option( 'arka_demo_' . $slug . '_pages', [] );
				$header_id     = function_exists( 'arka_get_demo_template_id' ) ? arka_get_demo_template_id( 'header', $slug ) : 0;
				$footer_id     = function_exists( 'arka_get_demo_template_id' ) ? arka_get_demo_template_id( 'footer', $slug ) : 0;
				$product_count = function_exists( 'arka_count_isolated_products' ) ? arka_count_isolated_products( $slug ) : 0;
				$is_active     = ( $active_demo === $slug );
				?>
				<div style="background: #fff; border: <?php echo $is_active ? '2px solid ' . esc_attr( $info['accent'] ) : '1px solid #ddd'; ?>; border-radius: 20px; padding: 22px; box-shadow: 0 10px 25px rgba(0,0,0,0.05); display: flex; flex-direction: column;">
					<div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 10px;">
						<strong style="font-size: 17px; color: #111;"><?php echo esc_html( $info['title'] ); ?></strong>
						<?php if ( $is_active ) : ?>
							<span style="background: <?php echo esc_attr( $info['accent'] ); ?>; color: #fff; padding: 4px 12px; border-radius: 999px; font-size: 11px; font-weight: 700;">فعال</span>
						<?php endif; ?>
					</div>
					<p style="font-size: 13px; color: #666; line-height: 1.7; margin-top: 0;"><?php echo esc_html( $info['tagline'] ); ?></p>

					<div style="background: #f8f9fa; border: 1px solid #eceef0; border-radius: 14px; padding: 12px 14px; margin: 12px 0; font-size: 12px; line-height: 1.8;">
						<div><strong>برگه‌های المنتوری ساخته‌شده:</strong> <?php echo esc_html( count( $pages ) ); ?> برگه مجزا</div>
						<div><strong>محصولات اختصاصی ووکامرس:</strong> <?php echo esc_html( $product_count ); ?> محصول ایزوله</div>
						<div><strong>هدر و فوتر المنتور:</strong> <?php echo ( $header_id && $footer_id ) ? 'ساخته‌شده و قابل ویرایش ✓' : 'با نصب دمو ایجاد می‌شود'; ?></div>
						<div><strong>پیشوند ایزولاسیون دیتابیس:</strong> <code>arka_demo_<?php echo esc_html( $slug ); ?>_*</code></div>

						<?php if ( ! empty( $pages['home'] ) || $header_id || $footer_id ) : ?>
							<div style="margin-top: 10px; padding-top: 10px; border-top: 1px dashed #dcdfe4; display: flex; flex-wrap: wrap; gap: 6px;">
								<?php if ( $is_active ) : ?>
									<a class="button button-small" href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" style="border-radius: 6px; font-weight: 700;">مشاهده زنده</a>
								<?php endif; ?>
								<?php if ( ! empty( $pages['home'] ) ) : ?>
									<a class="button button-small" href="<?php echo esc_url( admin_url( 'post.php?post=' . (int) $pages['home'] . '&action=elementor' ) ); ?>" target="_blank" style="border-radius: 6px;">ویرایش خانه</a>
								<?php endif; ?>
								<?php if ( $header_id ) : ?>
									<a class="button button-small" href="<?php echo esc_url( admin_url( 'post.php?post=' . $header_id . '&action=elementor' ) ); ?>" target="_blank" style="border-radius: 6px;">ویرایش هدر</a>
								<?php endif; ?>
								<?php if ( $footer_id ) : ?>
									<a class="button button-small" href="<?php echo esc_url( admin_url( 'post.php?post=' . $footer_id . '&action=elementor' ) ); ?>" target="_blank" style="border-radius: 6px;">ویرایش فوتر</a>
								<?php endif; ?>
							</div>
						<?php endif; ?>

						<?php if ( ! empty( $pages ) ) : ?>
							<div style="margin-top: 10px; display: flex; flex-wrap: wrap; gap: 5px;">
								<?php
								foreach ( $page_labels as $pkey => $plabel ) :
									if ( empty( $pages[ $pkey ] ) ) {
										continue;
									}
									?>
									<a href="<?php echo esc_url( admin_url( 'post.php?post=' . (int) $pages[ $pkey ] . '&action=elementor' ) ); ?>" target="_blank" style="background: #fff; border: 1px solid #d5d9df; border-radius: 6px; padding: 2px 8px; font-size: 11px; color: #222; text-decoration: none;">
										المنتور · <?php echo esc_html( $plabel ); ?>
									</a>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>

					<div style="display: flex; gap: 8px; flex-wrap: wrap; margin-top: auto;">
						<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
							<?php wp_nonce_field( 'arka_studio_action' ); ?>
							<input type="hidden" name="action" value="arka_import_demo" />
							<input type="hidden" name="demo_slug" value="<?php echo esc_attr( $slug ); ?>" />
							<button type="submit" class="button button-primary" style="background: <?php echo esc_attr( $info['accent'] ); ?>; border-color: <?php echo esc_attr( $info['accent'] ); ?>; border-radius: 8px;">
								<?php echo empty( $pages ) ? 'نصب کامل دمو + هدر/فوتر + محصولات' : 'بروزرسانی / بازسازی برگه‌ها و محصولات'; ?>
							</button>
						</form>

						<?php if ( ! empty( $pages ) && ! $is_active ) : ?>
							<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
								<?php wp_nonce_field( 'arka_studio_action' ); ?>
								<input type="hidden" name="action" value="arka_activate_demo" />
								<input type="hidden" name="demo_slug" value="<?php echo esc_attr( $slug ); ?>" />
								<button type="submit" class="button" style="border-radius: 8px;">فعال‌سازی این دمو</button>
							</form>
						<?php endif; ?>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
	<?php
}
