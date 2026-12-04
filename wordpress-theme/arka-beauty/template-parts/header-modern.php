<?php
/**
 * Demo 1 Header: Modern Editorial Slim Ribbon + Floating Capsule Bar (1:1 React Match).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$defaults   = $args['defaults'] ?? arka_get_demo_defaults( 'modern' );
$cart_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>
<div class="bg-[#17120F] text-[#FBF8F4] text-[11px] py-2 px-4 text-center font-normal tracking-wide">
	<?php echo esc_html( $defaults['announcement'] ); ?>
</div>

<header class="sticky top-3 z-50 px-3 sm:px-6 pointer-events-none">
	<div class="pointer-events-auto max-w-[1400px] mx-auto h-16 px-4 sm:px-7 rounded-full bg-[#FBF8F4]/90 backdrop-blur-xl border border-black/[0.09] shadow-[0_16px_42px_-18px_rgba(23,18,15,0.24)] flex items-center justify-between gap-4 lg:gap-8">
		<a href="<?php echo esc_url( arka_get_demo_page_url( 'home', 'modern' ) ); ?>" class="flex items-center gap-2.5 text-lg sm:text-xl font-black tracking-tight text-[#17120F] whitespace-nowrap shrink-0 group">
			<span class="w-8 h-8 rounded-xl bg-[#17120F] group-hover:bg-[#C82854] text-white text-sm font-black flex items-center justify-center -rotate-6 group-hover:rotate-0 transition-all duration-300 shadow-sm">آ</span>
			<span><?php echo esc_html( $defaults['brand_name'] ); ?></span>
		</a>

		<nav class="hidden lg:flex items-center gap-1.5 text-[13px] font-semibold text-[#17120F]/80" aria-label="<?php esc_attr_e( 'منوی دموی مدرن', 'arka-beauty' ); ?>">
			<?php
			if ( has_nav_menu( 'arka_menu_modern' ) ) {
				wp_nav_menu( [
					'theme_location' => 'arka_menu_modern',
					'container'      => false,
					'menu_class'     => 'flex items-center gap-1.5 list-none m-0 p-0 [&_a]:px-4 [&_a]:py-2 [&_a]:rounded-full [&_a]:whitespace-nowrap hover:[&_a]:bg-black/[0.05] hover:[&_a]:text-[#17120F] [&_.current-menu-item_a]:bg-[#17120F] [&_.current-menu-item_a]:text-white',
					'depth'          => 1,
				] );
			} else {
				?>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'modern' ) ); ?>" class="px-4 py-2 rounded-full hover:bg-black/[0.05] hover:text-[#17120F] whitespace-nowrap shrink-0">فروشگاه</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'modern' ) ); ?>" class="px-4 py-2 rounded-full hover:bg-black/[0.05] hover:text-[#17120F] whitespace-nowrap shrink-0">آزمون کشف رنگ</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'about', 'modern' ) ); ?>" class="px-4 py-2 rounded-full hover:bg-black/[0.05] hover:text-[#17120F] whitespace-nowrap shrink-0">درباره ما</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'contact', 'modern' ) ); ?>" class="px-4 py-2 rounded-full hover:bg-black/[0.05] hover:text-[#17120F] whitespace-nowrap shrink-0">تماس با ما</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'modern' ) ); ?>" class="px-4 py-2 rounded-full hover:bg-black/[0.05] hover:text-[#17120F] whitespace-nowrap shrink-0">حساب و باشگاه</a>
				<?php
			}
			?>
		</nav>

		<div class="flex items-center gap-1.5 shrink-0">
			<button type="button" class="js-arka-open-search w-10 h-10 rounded-full bg-white border border-black/[0.07] hover:border-black/25 flex items-center justify-center transition-colors text-[#17120F]" aria-label="<?php esc_attr_e( 'جستجو', 'arka-beauty' ); ?>">
				<?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<?php $wishlist_url = function_exists( 'wc_get_account_endpoint_url' ) ? ( wc_get_account_endpoint_url( 'wishlist' ) ?: arka_get_demo_page_url( 'myaccount', 'modern' ) ) : arka_get_demo_page_url( 'myaccount', 'modern' ); ?>
			<a href="<?php echo esc_url( $wishlist_url ); ?>" class="relative w-10 h-10 rounded-full bg-white border border-black/[0.07] hover:border-black/25 flex items-center justify-center transition-colors text-[#17120F]" aria-label="<?php esc_attr_e( 'علاقه‌مندی‌ها', 'arka-beauty' ); ?>">
				<?php echo arka_svg_icon( 'heart', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'modern' ) ); ?>" class="hidden sm:flex w-10 h-10 rounded-full bg-white border border-black/[0.07] hover:border-black/25 items-center justify-center transition-colors text-[#17120F]" title="<?php esc_attr_e( 'حساب کاربری', 'arka-beauty' ); ?>">
				<?php echo arka_svg_icon( 'user', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<button type="button" class="js-arka-open-cart h-10 px-4 sm:px-5 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-bold flex items-center gap-2 transition-colors whitespace-nowrap shadow-sm">
				<?php echo arka_svg_icon( 'shopping-bag', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span>سبد خرید</span>
				<span class="arka-cart-count-badge px-1.5 py-0.5 rounded-full bg-white/15 tabular-nums text-[11px]"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>
			</button>
		</div>
	</div>
</header>
