<?php
/**
 * Demo 1 Footer: Dark Rounded Bento Modern Footer + Mobile Tab Bar (1:1 React Match).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$defaults   = $args['defaults'] ?? arka_get_demo_defaults( 'modern' );
$cart_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
?>
<div class="px-3 sm:px-6 pb-20 lg:pb-6 mt-16">
	<footer class="max-w-[1440px] mx-auto rounded-[36px] sm:rounded-[48px] bg-[#17120F] text-[#FBF8F4] overflow-hidden relative shadow-[0_30px_80px_-28px_rgba(23,18,15,0.45)]">
		<div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full opacity-25 blur-3xl" style="background: radial-gradient(circle, #C82854 0%, transparent 70%);"></div>
		<div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -right-24 w-80 h-80 rounded-full opacity-20 blur-3xl" style="background: radial-gradient(circle, #E87358 0%, transparent 70%);"></div>

		<div class="relative z-10 p-6 sm:p-10 lg:p-14 space-y-10">
			<div class="flex flex-col lg:flex-row lg:items-center justify-between gap-8 pb-8 border-b border-white/10">
				<div class="space-y-3 max-w-xl">
					<div class="flex items-center gap-3">
						<span class="w-10 h-10 rounded-2xl bg-[#C82854] text-white font-black text-lg flex items-center justify-center -rotate-6">آ</span>
						<h3 class="text-3xl sm:text-4xl font-black tracking-tight text-white"><?php echo esc_html( $defaults['brand_name'] ); ?></h3>
					</div>
					<p class="text-sm text-white/75 leading-relaxed">
						آرایشی معاصر، فرمولاسیون وگان و رنگ‌هایی مهندسی‌شده برای تناژ واقعی پوست ایرانی — با ارسال اکسپرس و تضمین کتبی اصالت.
					</p>
				</div>

				<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'modern' ) ); ?>" class="group self-start lg:self-auto hover:-translate-y-0.5 transition-all duration-300 bg-white text-[#17120F] rounded-[28px] p-4 sm:px-6 flex items-center gap-4 shadow-xl">
					<div class="w-11 h-11 rounded-2xl bg-[#FDF1F4] text-[#C82854] flex items-center justify-center shrink-0">
						<?php echo arka_svg_icon( 'sparkles', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<div class="text-right">
						<span class="block text-[11px] font-semibold text-[#C82854]">آزمون ۶۰ ثانیه‌ای رنگ</span>
						<span class="block text-sm font-extrabold">پیدا کردن شید دقیق پوست شما</span>
					</div>
					<?php echo arka_svg_icon( 'arrow-up-left', 'w-4 h-4 opacity-70' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-12 gap-5">
				<div class="md:col-span-4 rounded-[30px] bg-white/[0.05] border border-white/10 p-6 space-y-4">
					<h4 class="font-bold text-sm text-white">ارتباط مستقیم با بوتیک</h4>
					<div class="space-y-3 text-xs text-white/75">
						<p class="flex items-center gap-2.5">
							<span class="text-[#E87358] shrink-0"><?php echo arka_svg_icon( 'phone', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="tabular-nums">مشاوره تلفنی: <?php echo esc_html( $defaults['phone'] ); ?></span>
						</p>
						<p class="flex items-center gap-2.5">
							<span class="text-[#C82854] shrink-0"><?php echo arka_svg_icon( 'instagram', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span class="font-latin-sans"><?php echo esc_html( $defaults['instagram'] ); ?></span>
						</p>
						<p class="flex items-start gap-2.5 leading-relaxed">
							<span class="text-[#3E9A95] shrink-0 mt-0.5"><?php echo arka_svg_icon( 'map-pin', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
							<span><?php echo esc_html( $defaults['address'] ); ?></span>
						</p>
					</div>
				</div>

				<div class="md:col-span-4 rounded-[30px] bg-white/[0.05] border border-white/10 p-6 grid grid-cols-2 gap-6">
					<div class="space-y-3">
						<h4 class="font-bold text-white text-xs">فروشگاه و راهنما</h4>
						<ul class="space-y-2.5 text-white/70 text-xs list-none m-0 p-0">
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'modern' ) ); ?>" class="hover:text-white transition-colors">همه محصولات</a></li>
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'modern' ) ); ?>" class="hover:text-white transition-colors">آزمون کشف رنگ</a></li>
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'about', 'modern' ) ); ?>" class="hover:text-white transition-colors">درباره ما</a></li>
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'contact', 'modern' ) ); ?>" class="hover:text-white transition-colors">تماس با ما</a></li>
						</ul>
					</div>
					<div class="space-y-3">
						<h4 class="font-bold text-white text-xs">خدمات مشتریان</h4>
						<ul class="space-y-2.5 text-white/70 text-xs list-none m-0 p-0">
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'faq', 'modern' ) ); ?>" class="hover:text-white transition-colors">پرسش‌های متداول</a></li>
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'cart', 'modern' ) ); ?>" class="hover:text-white transition-colors">سبد خرید</a></li>
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'modern' ) ); ?>" class="hover:text-white transition-colors">پیگیری سفارش و باشگاه</a></li>
							<li><a href="<?php echo esc_url( arka_get_demo_page_url( 'checkout', 'modern' ) ); ?>" class="hover:text-white transition-colors">تسویه سریع</a></li>
						</ul>
					</div>
				</div>

				<div class="md:col-span-4 rounded-[30px] bg-gradient-to-br from-white/[0.09] to-white/[0.03] border border-white/15 p-6 space-y-3.5">
					<h4 class="font-bold text-sm text-white">عضویت در باشگاه استودیو آرکا</h4>
					<p class="text-xs text-white/70 leading-relaxed">
						زودتر از همه از رنگ‌های فصلی و ست‌های محدود مطلع شوید و کد ۱۰٪ (ARKA10) هدیه بگیرید.
					</p>
					<form class="js-arka-newsletter flex gap-2 pt-1">
						<input type="email" required placeholder="نشانی ایمیل شما..." class="flex-1 min-w-0 h-11 px-4 rounded-full bg-white text-[#17120F] text-xs" />
						<button type="submit" class="h-11 px-5 rounded-full bg-[#C82854] hover:bg-[#E87358] text-white text-xs font-bold whitespace-nowrap transition-colors">عضویت</button>
					</form>
				</div>
			</div>

			<div class="rounded-full bg-white/[0.05] border border-white/10 px-6 py-3.5 flex flex-wrap items-center justify-between gap-3 text-[11px] text-white/60">
				<span>© ۱۴۰۳–۱۴۰۴ <?php echo esc_html( $defaults['brand_name'] ); ?> — تمامی حقوق محفوظ است.</span>
				<div class="flex items-center gap-4">
					<span>تضمین اصالت کالا</span>
					<span>·</span>
					<span>بدون تست حیوانی</span>
				</div>
			</div>
		</div>
	</footer>
</div>

<nav aria-label="ناوبری موبایل" class="lg:hidden fixed bottom-2.5 inset-x-3 z-50 h-14 rounded-full bg-[#FBF8F4]/95 backdrop-blur-xl border border-black/10 shadow-[0_14px_35px_-12px_rgba(23,18,15,0.3)] grid grid-cols-5 items-center text-[10px] font-semibold text-[#17120F]">
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'home', 'modern' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'home', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>خانه</span></a>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'modern' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'store', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>فروشگاه</span></a>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', 'modern' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1 text-[#C82854]"><?php echo arka_svg_icon( 'sparkles', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>کشف رنگ</span></a>
	<button type="button" class="js-arka-open-cart flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>سبد (<span class="arka-cart-count-badge-inline"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>)</span></button>
	<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', 'modern' ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'user', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>حساب</span></a>
</nav>
