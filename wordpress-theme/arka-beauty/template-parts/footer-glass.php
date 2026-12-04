<?php
/**
 * Demo 3 Footer: Matte Slate High-Contrast Footer + Floating Glass Mobile Dock (1:1 React Match).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$defaults   = $args['defaults'] ?? arka_get_demo_defaults( 'glass' );
$cart_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>
<footer class="mt-16 bg-[#0B1218] text-[#F2F6F8] border-t border-white/10">
	<div class="max-w-[1400px] mx-auto px-6 lg:px-10 py-14 grid grid-cols-1 md:grid-cols-12 gap-8">
		<div class="md:col-span-4 space-y-3">
			<h3 class="text-2xl font-light text-white">آرکا <span class="font-bold text-[#8CE0DC]">آکوا گلس</span></h3>
			<p class="text-xs text-white/65 leading-relaxed">
				تلاقی شفافیت اپتیکال، فرمولاسیون سبک بر پایه آب و سطح‌سازی مینیمال برای پوست‌های زنده و تنفس‌پذیر.
			</p>
			<div class="text-xs text-white/60 space-y-1">
				<p>تماس: <?php echo esc_html( $defaults['phone'] ); ?></p>
				<p>اینستاگرام: <?php echo esc_html( $defaults['instagram'] ); ?></p>
				<p><?php echo esc_html( $defaults['address'] ); ?></p>
			</div>
		</div>

		<div class="md:col-span-4 grid grid-cols-2 gap-4 text-xs">
			<div class="space-y-2">
				<h4 class="font-bold text-[#8CE0DC]">مسیرها</h4>
				<ul class="space-y-1.5 text-white/70 list-none m-0 p-0">
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'glass' ) ); ?>" class="hover:text-white">فروشگاه</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'glass' ) ); ?>" class="hover:text-white">رنگ‌یاب قطره‌ای</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'about', 'glass' ) ); ?>" class="hover:text-white">درباره آکوا</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'contact', 'glass' ) ); ?>" class="hover:text-white">تماس با ما</a></li>
				</ul>
			</div>
			<div class="space-y-2">
				<h4 class="font-bold text-[#8CE0DC]">پشتیبانی</h4>
				<ul class="space-y-1.5 text-white/70 list-none m-0 p-0">
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'faq', 'glass' ) ); ?>" class="hover:text-white">سوالات متداول و مرجوعی</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'cart', 'glass' ) ); ?>" class="hover:text-white">سبد آکوا</a></li>
					<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'glass' ) ); ?>" class="hover:text-white">باشگاه آرکا</a></li>
				</ul>
			</div>
		</div>

		<div class="md:col-span-4 bg-white/[0.05] border border-white/10 rounded-2xl p-5 space-y-3">
			<h4 class="text-sm font-bold text-white">خبرنامه شفافیت</h4>
			<p class="text-xs text-white/65">اطلاع از فرمول‌های آبرسان و محصولات تازه آکوا.</p>
			<form class="js-arka-newsletter flex gap-2">
				<input type="email" required placeholder="ایمیل..." class="flex-1 h-10 px-3 rounded-xl bg-white text-[#0B1218] text-xs" />
				<button type="submit" class="h-10 px-4 rounded-xl bg-[#8CE0DC] text-[#0B1218] font-bold text-xs">ثبت</button>
			</form>
		</div>
	</div>
	<div class="border-t border-white/10 py-4 text-center text-[11px] text-white/45">
		© ۱۴۰۳–۱۴۰۴ آرکا آکوا — طراحی ترکیبی شفاف و مینیمال
	</div>
</footer>

<nav class="lg:hidden fixed bottom-2 inset-x-3 z-50 h-14 aqua-glass rounded-full grid grid-cols-5 items-center text-[10px] font-medium px-2 text-[#0B1218]">
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'home', 'glass' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full bg-white font-bold shadow-sm"><?php echo arka_svg_icon( 'home', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>خانه</span></a>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'glass' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full opacity-75"><?php echo arka_svg_icon( 'store', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>فروشگاه</span></a>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'glass' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full opacity-75"><?php echo arka_svg_icon( 'sparkles', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>قطره رنگ</span></a>
	<button type="button" class="js-arka-open-cart flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full opacity-85"><?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>سبد (<?php echo esc_html( number_format_i18n( $cart_count ) ); ?>)</span></button>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'glass' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1.5 rounded-full opacity-75"><?php echo arka_svg_icon( 'user', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>حساب</span></a>
</nav>
