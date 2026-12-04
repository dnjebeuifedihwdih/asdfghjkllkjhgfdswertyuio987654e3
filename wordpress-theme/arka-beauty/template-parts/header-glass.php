<?php
/**
 * Demo 3 Header: Floating Aqua Liquid Glass Capsule Header + SVG Refraction Defs (1:1 React Match).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$defaults   = $args['defaults'] ?? arka_get_demo_defaults( 'glass' );
$cart_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>
<svg class="sr-only" aria-hidden="true">
	<defs>
		<filter id="liquid-refract" x="-10%" y="-10%" width="120%" height="120%">
			<feTurbulence type="fractalNoise" baseFrequency="0.012" numOctaves="2" result="noise" />
			<feDisplacementMap in="SourceGraphic" in2="noise" scale="6" xChannelSelector="R" yChannelSelector="G" />
		</filter>
	</defs>
</svg>

<header class="sticky top-3 z-50 mx-3 sm:mx-6 lg:mx-8 mt-3">
	<div class="max-w-[1400px] mx-auto aqua-glass rounded-full px-5 lg:px-7 h-15 flex items-center justify-between gap-8 text-[#0B1218]">
		<a href="<?php echo esc_url( arka_get_demo_page_url( 'home', 'glass' ) ); ?>" class="text-xl sm:text-2xl font-light tracking-tight whitespace-nowrap shrink-0">
			آرکا <span class="font-bold">آکوا</span>
		</a>

		<nav class="hidden lg:flex items-center gap-7 text-[13px] font-medium text-[#0B1218]/80" aria-label="<?php esc_attr_e( 'منوی دموی لیکویید گلس', 'arka-beauty' ); ?>">
			<?php
			if ( has_nav_menu( 'arka_menu_glass' ) ) {
				wp_nav_menu( [
					'theme_location' => 'arka_menu_glass',
					'container'      => false,
					'menu_class'     => 'flex items-center gap-7 list-none m-0 p-0 hover:[&_a]:text-[#0B1218] [&_a]:whitespace-nowrap',
					'depth'          => 1,
				] );
			} else {
				?>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'glass' ) ); ?>" class="hover:text-[#0B1218] py-2 whitespace-nowrap shrink-0">مجموعه محصولات</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'glass' ) ); ?>" class="hover:text-[#0B1218] whitespace-nowrap shrink-0">رنگ‌یاب قطره‌ای</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'about', 'glass' ) ); ?>" class="hover:text-[#0B1218] whitespace-nowrap shrink-0">درباره آکوا</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'contact', 'glass' ) ); ?>" class="hover:text-[#0B1218] whitespace-nowrap shrink-0">تماس با ما</a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'glass' ) ); ?>" class="hover:text-[#0B1218] whitespace-nowrap shrink-0">حساب من</a>
				<?php
			}
			?>
		</nav>

		<div class="flex items-center gap-2 shrink-0">
			<button type="button" class="js-arka-open-search w-10 h-10 rounded-full bg-white/75 hover:bg-white border border-black/[0.06] flex items-center justify-center transition-colors" aria-label="جستجو">
				<?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<?php $wishlist_url = function_exists( 'wc_get_account_endpoint_url' ) ? ( wc_get_account_endpoint_url( 'wishlist' ) ?: arka_get_demo_page_url( 'myaccount', 'glass' ) ) : arka_get_demo_page_url( 'myaccount', 'glass' ); ?>
			<a href="<?php echo esc_url( $wishlist_url ); ?>" class="relative w-10 h-10 rounded-full bg-white/75 hover:bg-white border border-black/[0.06] flex items-center justify-center transition-colors" aria-label="علاقه‌مندی‌ها">
				<?php echo arka_svg_icon( 'heart', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'glass' ) ); ?>" class="hidden sm:flex w-10 h-10 rounded-full bg-white/75 hover:bg-white border border-black/[0.06] items-center justify-center transition-colors" title="کلاب کریستال آکوا">
				<?php echo arka_svg_icon( 'user', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</a>
			<button type="button" class="js-arka-open-cart h-10 px-4 rounded-full bg-[#0B1218] text-white text-xs font-semibold flex items-center gap-1.5 transition-transform duration-300 whitespace-nowrap">
				<span class="text-[#8CE0DC]"><?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span>سبد</span>
				<span class="tabular-nums">(<span class="arka-cart-count-badge"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>)</span>
			</button>
		</div>
	</div>
</header>
