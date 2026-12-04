<?php
/**
 * Demo 2 Footer: Architectural Black Marketplace Footer + Trust Seal Card (1:1 React Match).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$defaults   = $args['defaults'] ?? arka_get_demo_defaults( 'classic' );
$cart_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>
<footer class="bg-[#0B0B0D] text-white mt-12">
	<div class="max-w-[1440px] mx-auto px-6 lg:px-10">
		<div class="py-5 border-b border-white/10 flex flex-wrap items-center justify-between gap-4 text-xs">
			<span class="text-white/80">ما از ساعت ۹:۰۰ تا ۱۷:۰۰ پاسخگوی شما هستیم.</span>
			<span class="inline-flex items-center gap-2 font-bold tabular-nums">
				<span><?php echo esc_html( $defaults['phone'] ); ?></span>
				<span class="text-[#E12D67]"><?php echo arka_svg_icon( 'headphones', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
			</span>
		</div>

		<div class="py-12 grid grid-cols-1 md:grid-cols-12 gap-10 items-start">
			<div class="md:col-span-4 space-y-3">
				<span class="font-latin-sans text-2xl font-black tracking-[0.14em] block">ARKA</span>
				<p class="text-xs text-white/65 leading-relaxed max-w-xs"><?php echo esc_html( $defaults['address'] ); ?></p>
				<p class="text-xs text-white/65">اینستاگرام: <?php echo esc_html( $defaults['instagram'] ); ?></p>
			</div>

			<div class="md:col-span-2 space-y-2.5 text-xs">
				<h4 class="font-bold text-white">دسترسی سریع</h4>
				<ul class="space-y-2 text-white/65 list-none m-0 p-0">
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'classic' ) ); ?>" class="hover:text-white">پنل کاربری</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'classic' ) ); ?>" class="hover:text-white">دسته‌بندی‌ها</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'faq', 'classic' ) ); ?>" class="hover:text-white">سوالات متداول</a></li>
				</ul>
			</div>

			<div class="md:col-span-2 space-y-2.5 text-xs">
				<h4 class="font-bold text-white">محبوب‌ها</h4>
				<ul class="space-y-2 text-white/65 list-none m-0 p-0">
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'classic' ) ); ?>" class="hover:text-white">کشف رنگ پوست</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'about', 'classic' ) ); ?>" class="hover:text-white">درباره مارکت</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'contact', 'classic' ) ); ?>" class="hover:text-white">تماس با پشتیبانی</a></li>
				</ul>
			</div>

			<div class="md:col-span-4 flex md:justify-end">
				<div class="bg-white text-[#111113] rounded-2xl px-6 py-4 flex items-center gap-4 shadow-lg">
					<svg viewBox="0 0 48 48" class="w-11 h-11 shrink-0" aria-hidden="true">
						<path d="M24 4 L40 10 V24 C40 34 32 41 24 44 C16 41 8 34 8 24 V10 Z" fill="#EEF4FF" stroke="#2563EB" stroke-width="2.5" />
						<path d="M17 24 L22 29 L31 19" fill="none" stroke="#E12D67" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
					<div class="text-right">
						<span class="block text-xs font-extrabold">ضمانت اصالت و امنیت آرکا</span>
						<span class="block text-[10px] text-black/55 mt-0.5">کد رهگیری و پرداخت ایمن شتاب</span>
					</div>
				</div>
			</div>
		</div>

		<div class="border-t border-white/10 py-4 flex flex-wrap items-center justify-between gap-3 text-[11px] text-white/45">
			<span>تمامی حقوق برای فروشگاه اینترنتی آرکا بیوتی محفوظ است.</span>
			<span>طراحی فروشگاه جامع زیبایی · نسخه ۲</span>
		</div>
	</div>
</footer>

<nav class="lg:hidden fixed bottom-0 inset-x-0 z-50 h-14 bg-white/95 backdrop-blur-md border-t border-black/10 grid grid-cols-5 items-center text-[10px] text-[#111113]">
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'home', 'classic' ) ); ?>" class="flex flex-col items-center gap-0.5"><?php echo arka_svg_icon( 'home', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>خانه</span></a>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'classic' ) ); ?>" class="flex flex-col items-center gap-0.5"><?php echo arka_svg_icon( 'store', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>فروشگاه</span></a>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'classic' ) ); ?>" class="flex flex-col items-center gap-0.5 text-[#E12D67]"><?php echo arka_svg_icon( 'sparkles', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>رنگ‌یاب</span></a>
	<button type="button" class="js-arka-open-cart flex flex-col items-center gap-0.5"><?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>سبد (<?php echo esc_html( number_format_i18n( $cart_count ) ); ?>)</span></button>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'classic' ) ); ?>" class="flex flex-col items-center gap-0.5"><?php echo arka_svg_icon( 'user', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>حساب</span></a>
</nav>
