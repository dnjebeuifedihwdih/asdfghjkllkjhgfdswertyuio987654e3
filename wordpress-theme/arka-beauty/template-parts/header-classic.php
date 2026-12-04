<?php
/**
 * Demo 2 Header: Crisp 2-Row Marketplace Classic Header (1:1 React Match).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$defaults   = $args['defaults'] ?? arka_get_demo_defaults( 'classic' );
$cart_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
$cart_total = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_subtotal() : 0;
$shop_url   = arka_get_demo_page_url( 'shop', 'classic' );
?>
<header class="sticky top-0 z-50 bg-white border-b border-black/[0.07]">
	<div class="max-w-[1440px] mx-auto px-4 lg:px-8 h-[72px] flex items-center justify-between gap-4 lg:gap-8">
		<a href="<?php echo esc_url( arka_get_demo_page_url( 'home', 'classic' ) ); ?>" class="flex items-center gap-2 whitespace-nowrap shrink-0">
			<span class="font-latin-sans text-2xl sm:text-[26px] font-black tracking-[0.14em] text-[#111113]">ARKA</span>
		</a>

		<form action="<?php echo esc_url( $shop_url ); ?>" method="get" class="hidden md:flex flex-1 max-w-xl items-center bg-[#F4F4F6] border border-black/[0.06] rounded-full p-1 pr-4 focus-within:border-black/25 focus-within:bg-white transition-colors">
			<span class="text-[#17171A]/45 shrink-0 ml-2.5"><?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			<input type="search" name="s" placeholder="دنبال چی هستی؟..." class="flex-1 bg-transparent text-xs sm:text-sm text-[#17171A] placeholder:text-[#17171A]/45 focus:outline-none border-0" />
			<button type="submit" class="h-9 px-6 rounded-full bg-[#111113] hover:bg-[#E12D67] text-white text-xs font-bold transition-colors shrink-0">جستجو</button>
		</form>

		<div class="flex items-center gap-3 sm:gap-5 shrink-0">
			<button type="button" class="js-arka-open-search md:hidden w-10 h-10 rounded-full bg-[#F4F4F6] flex items-center justify-center text-[#111113]" aria-label="جستجو">
				<?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<?php $wishlist_url = function_exists( 'wc_get_account_endpoint_url' ) ? ( wc_get_account_endpoint_url( 'wishlist' ) ?: arka_get_demo_page_url( 'myaccount', 'classic' ) ) : arka_get_demo_page_url( 'myaccount', 'classic' ); ?>
			<a href="<?php echo esc_url( $wishlist_url ); ?>" class="hidden sm:flex relative w-10 h-10 rounded-full hover:bg-[#F4F4F6] items-center justify-center transition-colors text-[#17171A]/75" aria-label="علاقه‌مندی‌ها">
				<?php echo arka_svg_icon( 'heart', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'classic' ) ); ?>" class="hidden sm:flex items-center gap-2 text-right hover:text-[#E12D67] transition-colors text-[#111113]">
				<?php echo arka_svg_icon( 'user', 'w-5 h-5 text-[#17171A]/75' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="leading-tight">
					<span class="block text-[10px] text-[#17171A]/50">ورود به</span>
					<span class="block text-xs font-bold">حساب کاربری</span>
				</div>
			</a>
			<button type="button" class="js-arka-open-cart flex items-center gap-2.5 pl-1 py-1 rounded-full hover:bg-[#F4F4F6] transition-colors text-[#111113]">
				<div class="relative w-10 h-10 rounded-full bg-[#F4F4F6] flex items-center justify-center">
					<?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4 text-[#111113]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					<span class="arka-cart-count-badge absolute -top-0.5 -right-0.5 w-4.5 h-4.5 rounded-full bg-[#E12D67] text-white text-[10px] font-bold flex items-center justify-center tabular-nums"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>
				</div>
				<div class="text-right leading-tight">
					<span class="block text-[10px] text-[#17171A]/50">مبلغ</span>
					<span class="block text-xs font-extrabold tabular-nums"><?php echo esc_html( arka_format_toman( $cart_total ) ); ?></span>
				</div>
			</button>
		</div>
	</div>

	<div class="hidden lg:block border-t border-black/[0.05] bg-white">
		<div class="max-w-[1440px] mx-auto px-8 h-12 flex items-center gap-8 text-xs font-medium text-[#17171A]/80">
			<a href="<?php echo esc_url( $shop_url ); ?>" class="h-9 px-4 rounded-xl bg-[#F4F4F6] hover:bg-[#EAEAEF] text-[#111113] font-bold flex items-center gap-2 transition-colors whitespace-nowrap shrink-0">
				<span class="text-[#E12D67]"><?php echo arka_svg_icon( 'layout-grid', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span>دسته‌بندی‌ها</span>
			</a>

			<nav class="flex items-center gap-7" aria-label="<?php esc_attr_e( 'منوی دموی مارکت', 'arka-beauty' ); ?>">
				<?php
				if ( has_nav_menu( 'arka_menu_classic' ) ) {
					wp_nav_menu( [
						'theme_location' => 'arka_menu_classic',
						'container'      => false,
						'menu_class'     => 'flex items-center gap-7 list-none m-0 p-0 hover:[&_a]:text-[#E12D67] [&_a]:whitespace-nowrap',
						'depth'          => 1,
					] );
				} else {
					?>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="hover:text-[#E12D67] transition-colors whitespace-nowrap">فروشگاه</a>
					<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'classic' ) ); ?>" class="hover:text-[#E12D67] transition-colors whitespace-nowrap">تست رنگ و آندرتون</a>
					<a href="<?php echo esc_url( arka_get_demo_page_url( 'about', 'classic' ) ); ?>" class="hover:text-[#E12D67] transition-colors whitespace-nowrap">درباره مارکت</a>
					<a href="<?php echo esc_url( arka_get_demo_page_url( 'contact', 'classic' ) ); ?>" class="hover:text-[#E12D67] transition-colors whitespace-nowrap">تماس و پشتیبانی</a>
					<a href="<?php echo esc_url( arka_get_demo_page_url( 'faq', 'classic' ) ); ?>" class="hover:text-[#E12D67] transition-colors whitespace-nowrap">سوالات متداول</a>
					<?php
				}
				?>
			</nav>
		</div>
	</div>
</header>
