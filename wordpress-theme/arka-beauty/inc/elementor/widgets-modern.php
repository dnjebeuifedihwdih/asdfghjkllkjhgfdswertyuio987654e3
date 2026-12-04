<?php
/**
 * Demo 1: Modern Editorial Widgets inside «آرکا استودیو · دموی ۱ (مدرن)»
 * Exact 1:1 visual parity with ModernHomePage.tsx + granular Repeaters & nested Hero widgets.
 *
 * @package ArkaBeauty
 */

namespace ArkaBeauty\Elementor;

use Elementor\Controls_Manager;
use Elementor\Repeater;
use Elementor\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Modular Widget 1A (Nested Column): Hero Editorial Copy, Mood Pills & Proof Metrics.
 */
class Modern_Hero_Copy_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_hero_copy'; }
	public function get_title(): string { return esc_html__( 'هیرو مدرن — ستون متن و شیدها (تودرتو)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-heading'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'hero_copy_sec', [
			'label' => esc_html__( 'متن، دکمه‌ها و مودهای رنگی', 'arka-beauty' ),
			'tab'   => Controls_Manager::TAB_CONTENT,
		] );
		$this->add_control( 'badge_prefix', [ 'label' => 'برچسب فارسی کپسول', 'type' => Controls_Manager::TEXT, 'default' => 'کالکشن استودیو آرکا' ] );
		$this->add_control( 'badge_latin', [ 'label' => 'برچسب لاتین', 'type' => Controls_Manager::TEXT, 'default' => '04 Baie Velours' ] );
		$this->add_control( 'headline', [ 'label' => 'تیتر اصلی', 'type' => Controls_Manager::TEXTAREA, 'default' => 'پوستِ زنده، رنگِ خالص و بی‌تکلف' ] );
		$this->add_control( 'subheadline', [ 'label' => 'توضیح زیرتیتر', 'type' => Controls_Manager::TEXTAREA, 'default' => 'فرمولاسیون سبک و تنفس‌پذیر بر پایه سرم‌های گیاهی و پیگمنت‌های خالص؛ ساخته‌شده برای درخشش طبیعی و ماندگار در تمام روز.' ] );
		$this->add_control( 'cta_text', [ 'label' => 'دکمه اصلی', 'type' => Controls_Manager::TEXT, 'default' => 'خرید آرایش لب ستاره' ] );
		$this->add_control( 'quiz_btn_text', [ 'label' => 'دکمه آزمون رنگ', 'type' => Controls_Manager::TEXT, 'default' => 'آزمون کشف رنگ' ] );

		$mood_rep = new Repeater();
		$mood_rep->add_control( 'name', [ 'label' => 'نام مود', 'type' => Controls_Manager::TEXT, 'default' => 'تمشک مخملی' ] );
		$mood_rep->add_control( 'latin', [ 'label' => 'نام لاتین', 'type' => Controls_Manager::TEXT, 'default' => '04 Baie Velours' ] );
		$mood_rep->add_control( 'hex', [ 'label' => 'رنگ دکمه و نقطه', 'type' => Controls_Manager::COLOR, 'default' => '#D92E5F' ] );
		$mood_rep->add_control( 'surface', [ 'label' => 'رنگ پس‌زمینه کل هیرو', 'type' => Controls_Manager::COLOR, 'default' => '#FBF3F5' ] );
		$mood_rep->add_control( 'accent', [ 'label' => 'رنگ تاکیدی متن', 'type' => Controls_Manager::COLOR, 'default' => '#B81D4B' ] );
		$mood_rep->add_control( 'title', [ 'label' => 'تیتر این مود', 'type' => Controls_Manager::TEXT, 'default' => 'پوستِ زنده، رنگِ خالص و بی‌تکلف' ] );
		$mood_rep->add_control( 'desc', [ 'label' => 'توضیح این مود', 'type' => Controls_Manager::TEXTAREA, 'default' => 'فرمولاسیون سبک و تنفس‌پذیر بر پایه سرم‌های گیاهی و پیگمنت‌های خالص.' ] );
		$mood_rep->add_control( 'cta', [ 'label' => 'متن دکمه', 'type' => Controls_Manager::TEXT, 'default' => 'خرید آرایش لب ستاره' ] );
		$mood_rep->add_control( 'prod', [ 'label' => 'نام محصول کارت شناور', 'type' => Controls_Manager::TEXT, 'default' => 'رژلب مخملی ابریشمی «رُز شب»' ] );
		$mood_rep->add_control( 'price', [ 'label' => 'قیمت محصول کارت شناور', 'type' => Controls_Manager::TEXT, 'default' => '۷۹۰٬۰۰۰ تومان' ] );
		$mood_rep->add_control( 'img1', [ 'label' => 'تصویر اصلی کلاژ', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ] );
		$mood_rep->add_control( 'img2', [ 'label' => 'تصویر دوم و کارت شناور', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );

		$this->add_control( 'moods', [
			'label'       => esc_html__( 'مودها و تغییر رنگ زنده هیرو', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $mood_rep->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => [
				[
					'name' => 'تمشک مخملی', 'latin' => '04 Baie Velours', 'hex' => '#D92E5F', 'surface' => '#FBF3F5', 'accent' => '#B81D4B',
					'title' => 'پوستِ زنده، رنگِ خالص و بی‌تکلف', 'desc' => 'فرمولاسیون سبک و تنفس‌پذیر بر پایه سرم‌های گیاهی و پیگمنت‌های خالص؛ ساخته‌شده برای درخشش طبیعی و ماندگار در تمام روز.',
					'cta' => 'خرید آرایش لب ستاره', 'prod' => 'رژلب مخملی ابریشمی «رُز شب»', 'price' => '۷۹۰٬۰۰۰ تومان',
					'img1' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
				],
				[
					'name' => 'مرجان و هلو', 'latin' => '02 Nectarine', 'hex' => '#E87358', 'surface' => '#FCF5F0', 'accent' => '#C64F34',
					'title' => 'گرمای آفتاب روی گونه و لب', 'desc' => 'رژگونه‌های کرمی ذوب‌شونده و لیپ‌گلاس پپتیدی که در ۳۰ ثانیه شادابی صبحگاهی را بدون سنگینی بازمی‌گردانند.',
					'cta' => 'خرید آرایش صورت ستاره', 'prod' => 'رژگونه کرمی ذوب‌شونده «مخملی»', 'price' => '۶۹۵٬۰۰۰ تومان',
					'img1' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ],
				],
				[
					'name' => 'شبنم شفاف', 'latin' => '3D Hydra Dew', 'hex' => '#3E9A95', 'surface' => '#F3F8F8', 'accent' => '#236F6B',
					'title' => 'مراقبت پیش از رنگ، لطافتِ ماندگار', 'desc' => 'سرم‌های سه‌وزنی هیالورونیک و ضدآفتاب فلوئید نامرئی برای آماده‌سازی پوستی یکدست، مرطوب و بدون رد سفید.',
					'cta' => 'خرید سرم آبرسان ستاره', 'prod' => 'سرم آبرسان سه‌وزنی هیالورونیک', 'price' => '۱٬۲۴۰٬۰۰۰ تومان',
					'img1' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ],
				],
			],
		] );

		$metric_rep = new Repeater();
		$metric_rep->add_control( 'value', [ 'label' => 'عدد/تیتر کارت', 'type' => Controls_Manager::TEXT, 'default' => '٪۱۰۰ وگان' ] );
		$metric_rep->add_control( 'label', [ 'label' => 'توضیح کوتاه', 'type' => Controls_Manager::TEXT, 'default' => 'بدون تست حیوانی' ] );
		$this->add_control( 'metrics', [
			'label'       => esc_html__( 'کارت‌های ۳ گانه اعتماد پایین', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $metric_rep->get_controls(),
			'title_field' => '{{{ value }}}',
			'default'     => [
				[ 'value' => '٪۱۰۰ وگان', 'label' => 'بدون تست حیوانی' ],
				[ 'value' => '۴.۹ ★', 'label' => 'رضایت خریداران' ],
				[ 'value' => 'همان روز', 'label' => 'اکسپرس تهران' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$shop_url  = arka_get_demo_page_url( 'shop', 'modern' );
		$quiz_url  = arka_get_demo_page_url( 'quiz', 'modern' );
		$raw_moods = ! empty( $s['moods'] ) && is_array( $s['moods'] ) ? $s['moods'] : [];
		$moods     = [];
		foreach ( $raw_moods as $idx => $rm ) {
			$moods[] = [
				'name'    => $rm['name'] ?? '',
				'latin'   => 0 === $idx && ! empty( $s['badge_latin'] ) ? $s['badge_latin'] : ( $rm['latin'] ?? '' ),
				'hex'     => $rm['hex'] ?? '#D92E5F',
				'surface' => $rm['surface'] ?? '#FBF3F5',
				'accent'  => $rm['accent'] ?? '#B81D4B',
				'title'   => 0 === $idx && ! empty( $s['headline'] ) ? $s['headline'] : ( $rm['title'] ?? '' ),
				'desc'    => 0 === $idx && ! empty( $s['subheadline'] ) ? $s['subheadline'] : ( $rm['desc'] ?? '' ),
				'cta'     => 0 === $idx && ! empty( $s['cta_text'] ) ? $s['cta_text'] : ( $rm['cta'] ?? '' ),
				'img1'    => ! empty( $rm['img1']['url'] ) ? $rm['img1']['url'] : arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ),
				'img2'    => ! empty( $rm['img2']['url'] ) ? $rm['img2']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ),
				'prod'    => $rm['prod'] ?? '',
				'price'   => $rm['price'] ?? '',
			];
		}
		if ( empty( $moods ) ) {
			$moods = [
				[
					'name' => 'تمشک مخملی', 'latin' => $s['badge_latin'] ?: '04 Baie Velours', 'hex' => '#D92E5F', 'surface' => '#FBF3F5', 'accent' => '#B81D4B',
					'title' => $s['headline'] ?: 'پوستِ زنده، رنگِ خالص و بی‌تکلف',
					'desc'  => $s['subheadline'] ?: 'فرمولاسیون سبک و تنفس‌پذیر بر پایه سرم‌های گیاهی و پیگمنت‌های خالص؛ ساخته‌شده برای درخشش طبیعی و ماندگار در تمام روز.',
					'cta'   => $s['cta_text'] ?: 'خرید آرایش لب ستاره',
					'img1'  => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ),
					'img2'  => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ),
					'prod'  => 'رژلب مخملی ابریشمی «رُز شب»',
					'price' => '۷۹۰٬۰۰۰ تومان',
				],
			];
		}
		$metrics = ! empty( $s['metrics'] ) && is_array( $s['metrics'] ) ? $s['metrics'] : [];
		?>
		<div class="space-y-6 text-right text-[#17120F]">
			<div class="inline-flex items-center gap-3 px-4 py-1.5 rounded-full bg-white/85 border border-black/[0.07] text-xs text-[#17120F]/75 shadow-sm">
				<span class="font-bold js-mod-hero-accent" style="color: <?php echo esc_attr( $moods[0]['accent'] ); ?>;"><?php echo esc_html( $s['badge_prefix'] ?: 'کالکشن استودیو آرکا' ); ?></span>
				<span aria-hidden="true">·</span>
				<span class="font-latin-sans js-mod-hero-latin"><?php echo esc_html( $moods[0]['latin'] ); ?></span>
			</div>

			<h1 class="js-mod-hero-title text-4xl sm:text-5xl lg:text-[3.7rem] font-black leading-[1.12] tracking-tight text-balance">
				<?php echo esc_html( $moods[0]['title'] ); ?>
			</h1>

			<p class="js-mod-hero-desc text-sm sm:text-base text-[#17120F]/75 leading-relaxed max-w-xl">
				<?php echo esc_html( $moods[0]['desc'] ); ?>
			</p>

			<div class="space-y-2.5 pt-1">
				<p class="text-xs font-semibold text-[#17120F]/60">انتخاب حال‌وهوا و رنگ شاخص:</p>
				<div class="flex flex-wrap gap-2.5">
					<?php foreach ( $moods as $idx => $m ) : ?>
						<button type="button" class="js-arka-mod-mood h-11 px-4 rounded-full border flex items-center gap-2.5 text-xs font-bold transition-all <?php echo 0 === $idx ? 'bg-[#17120F] text-white border-[#17120F] shadow-md' : 'bg-white/90 text-[#17120F] border-black/10 hover:border-black/30'; ?>" data-mood='<?php echo esc_attr( wp_json_encode( $m, JSON_UNESCAPED_UNICODE ) ); ?>'>
							<span class="w-4 h-4 rounded-full border border-white/60 shrink-0" style="background-color: <?php echo esc_attr( $m['hex'] ); ?>;"></span>
							<span><?php echo esc_html( $m['name'] ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="flex flex-wrap items-center gap-3 pt-2">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="js-mod-hero-cta h-12 px-7 rounded-full text-white font-bold text-sm transition-transform hover:-translate-y-0.5 flex items-center gap-2 shadow-lg" style="background-color: <?php echo esc_attr( $moods[0]['hex'] ); ?>;">
					<span class="js-mod-hero-cta-txt"><?php echo esc_html( $moods[0]['cta'] ); ?></span>
					<?php echo arka_svg_icon( 'arrow-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a href="<?php echo esc_url( $quiz_url ); ?>" class="h-12 px-6 rounded-full bg-white border border-black/10 text-sm font-bold hover:border-black/30 transition-colors flex items-center gap-2 text-[#17120F]">
					<span style="color: #D92E5F;"><?php echo arka_svg_icon( 'sparkles', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( $s['quiz_btn_text'] ?: 'آزمون کشف رنگ' ); ?></span>
				</a>
			</div>

			<div class="pt-4 grid grid-cols-3 gap-3 max-w-lg text-xs">
				<?php foreach ( $metrics as $mt ) : ?>
					<div class="bg-white/85 rounded-2xl p-3 border border-black/[0.06] shadow-sm">
						<p class="font-black text-base tabular-nums"><?php echo esc_html( $mt['value'] ); ?></p>
						<p class="text-[11px] opacity-65 mt-0.5"><?php echo esc_html( $mt['label'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
		<?php
	}
}

/**
 * Modular Widget 1B (Nested Column): Tilted Hero Photo Collage + Rotating Seal + Floating Card.
 */
class Modern_Hero_Visual_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_hero_visual'; }
	public function get_title(): string { return esc_html__( 'هیرو مدرن — ستون کلاژ تصاویر کج (تودرتو)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-image-before-after'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'hero_vis_sec', [ 'label' => esc_html__( 'تصاویر کلاژ و کارت شناور', 'arka-beauty' ) ] );
		$this->add_control( 'main_image', [ 'label' => 'تصویر اصلی کلاژ', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ] );
		$this->add_control( 'secondary_image', [ 'label' => 'تصویر کج دوم', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'seal_top', [ 'label' => 'متن بالای مهر گرد', 'type' => Controls_Manager::TEXT, 'default' => 'FORMULA' ] );
		$this->add_control( 'seal_mid', [ 'label' => 'متن وسط مهر گرد', 'type' => Controls_Manager::TEXT, 'default' => 'پوستِ زنده' ] );
		$this->add_control( 'seal_year', [ 'label' => 'سال مهر گرد', 'type' => Controls_Manager::TEXT, 'default' => '۱۴۰۳' ] );
		$this->add_control( 'spot_mood', [ 'label' => 'برچسب مود کارت شناور', 'type' => Controls_Manager::TEXT, 'default' => 'تمشک مخملی' ] );
		$this->add_control( 'spot_title', [ 'label' => 'نام محصول کارت شناور', 'type' => Controls_Manager::TEXT, 'default' => 'رژلب مخملی ابریشمی «رُز شب»' ] );
		$this->add_control( 'spot_price', [ 'label' => 'قیمت کارت شناور', 'type' => Controls_Manager::TEXT, 'default' => '۷۹۰٬۰۰۰ تومان' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$main_img = ! empty( $s['main_image']['url'] ) ? $s['main_image']['url'] : arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' );
		$sec_img  = ! empty( $s['secondary_image']['url'] ) ? $s['secondary_image']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
		$wc_first = arka_query_wc_products( 1, '', false, 'modern' );
		$pid      = ! empty( $wc_first ) ? $wc_first[0]->get_id() : 0;
		$shop_url = arka_get_demo_page_url( 'shop', 'modern' );
		?>
		<div class="relative py-4 text-[#17120F]">
			<div class="relative max-w-[540px] mx-auto">
				<div class="hidden sm:block absolute -top-5 -left-4 w-48 h-60 rounded-[32px] overflow-hidden border-4 border-white shadow-xl rotate-6 bg-white z-0">
					<img src="<?php echo esc_url( $sec_img ); ?>" alt="" class="js-mod-hero-img2 w-full h-full object-cover" />
				</div>

				<div aria-hidden="true" class="hidden sm:flex absolute -top-8 -right-6 z-20 w-24 h-24 rounded-full bg-white border border-black/10 shadow-lg items-center justify-center -rotate-12">
					<div class="text-center leading-tight">
						<span class="block text-[10px] font-black js-mod-hero-accent" style="color: #B81D4B;"><?php echo esc_html( $s['seal_top'] ); ?></span>
						<span class="block text-xs font-black text-[#17120F]"><?php echo esc_html( $s['seal_mid'] ); ?></span>
						<span class="block text-[10px] opacity-55 tabular-nums"><?php echo esc_html( $s['seal_year'] ); ?></span>
					</div>
				</div>

				<div class="relative z-10 aspect-[4/3.7] rounded-[38px] overflow-hidden border-[5px] border-white shadow-[0_34px_75px_-24px_rgba(23,18,15,0.28)] bg-white -rotate-2 hover:rotate-0 transition-transform duration-500">
					<img src="<?php echo esc_url( $main_img ); ?>" alt="" class="js-mod-hero-img1 w-full h-full object-cover transition-all duration-700" />
					<div class="absolute inset-0 bg-gradient-to-t from-black/25 via-transparent to-transparent pointer-events-none"></div>
				</div>

				<div class="relative sm:absolute -bottom-6 right-2 sm:right-6 z-20 mt-4 sm:mt-0 bg-white/95 backdrop-blur-xl border border-black/[0.08] rounded-[28px] p-3.5 shadow-[0_22px_50px_-15px_rgba(23,18,15,0.24)] flex items-center gap-3.5 max-w-[320px] rotate-2 hover:rotate-0 transition-transform duration-300">
					<div class="w-16 h-16 rounded-2xl bg-[#F7F3EE] shrink-0 overflow-hidden">
						<img src="<?php echo esc_url( $sec_img ); ?>" alt="" class="js-mod-hero-spot-img w-full h-full object-cover" />
					</div>
					<div class="min-w-0 flex-1 text-right">
						<p class="js-mod-hero-spot-mood text-[11px] font-bold" style="color: #B81D4B;"><?php echo esc_html( $s['spot_mood'] ); ?></p>
						<p class="js-mod-hero-spot-title text-xs font-extrabold truncate mt-0.5"><?php echo esc_html( $s['spot_title'] ); ?></p>
						<div class="flex items-center justify-between gap-2 mt-1.5">
							<span class="js-mod-hero-spot-price text-xs font-black tabular-nums"><?php echo esc_html( $s['spot_price'] ); ?></span>
							<?php if ( $pid ) : ?>
								<a href="<?php echo esc_url( '?add-to-cart=' . $pid ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $pid ); ?>" class="add_to_cart_button ajax_add_to_cart h-7 px-3 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-[11px] font-bold inline-flex items-center transition-colors">+ سبد</a>
							<?php else : ?>
								<a href="<?php echo esc_url( $shop_url ); ?>" class="h-7 px-3 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-[11px] font-bold inline-flex items-center transition-colors">+ سبد</a>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * Combined Full Hero Section Widget (when dragged directly by users outside nested layout).
 */
class Modern_Hero_Collage_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_hero_collage'; }
	public function get_title(): string { return esc_html__( 'هیرو کامل کلاژ کج مدرن (دوتایی)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-banner'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'hero_content', [ 'label' => esc_html__( 'محتوای هیرو', 'arka-beauty' ) ] );
		$this->add_control( 'headline', [ 'label' => esc_html__( 'تیتر اصلی', 'arka-beauty' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'پوستِ زنده، رنگِ خالص و بی‌تکلف' ] );
		$this->add_control( 'subheadline', [ 'label' => esc_html__( 'توضیح', 'arka-beauty' ), 'type' => Controls_Manager::TEXTAREA, 'default' => 'فرمولاسیون سبک و تنفس‌پذیر بر پایه سرم‌های گیاهی و پیگمنت‌های خالص؛ ساخته‌شده برای درخشش طبیعی و ماندگار در تمام روز.' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$copy   = new Modern_Hero_Copy_Widget();
		$visual = new Modern_Hero_Visual_Widget();
		?>
		<section class="js-arka-hero-scope relative -mt-20 pt-24 pb-14 lg:pb-20 border-b border-black/[0.07] transition-colors duration-700" style="background-color: #FBF3F5;">
			<div class="relative z-10 max-w-[1440px] mx-auto px-4 lg:px-10 py-6 lg:py-10 grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
				<div class="lg:col-span-6"><?php $copy->render(); ?></div>
				<div class="lg:col-span-6"><?php $visual->render(); ?></div>
			</div>
		</section>
		<?php
	}
}

class Modern_Criss_Cross_Marquee_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_criss_cross_marquee'; }
	public function get_title(): string { return esc_html__( 'نوارهای متقاطع کج مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-slider-push'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'marquee_sec', [ 'label' => esc_html__( 'متن و رنگ نوارها', 'arka-beauty' ) ] );
		$this->add_control( 'top_text', [ 'label' => esc_html__( 'نوار زرشکی', 'arka-beauty' ), 'type' => Controls_Manager::TEXT, 'default' => 'رنگ‌های مهندسی‌شده برای تناژ پوست ایرانی ✦ تضمین کتبی اصالت با کد سری ساخت ✦ بسته‌بندی هدیه مومی و کارت اختصاصی ✦ مشاوره رایگان شید پیش از خرید' ] );
		$this->add_control( 'top_bg', [ 'label' => esc_html__( 'رنگ نوار اول', 'arka-beauty' ), 'type' => Controls_Manager::COLOR, 'default' => '#C82854' ] );
		$this->add_control( 'bottom_text', [ 'label' => esc_html__( 'نوار مشکی', 'arka-beauty' ), 'type' => Controls_Manager::TEXT, 'default' => 'فرمولاسیون وگان و بدون تست حیوانی · ارسال اکسپرس همان روز تهران · مرجوعی آسان تا ۷ روز · کد ۱۰٪ اولین خرید: ARKA10' ] );
		$this->add_control( 'bottom_bg', [ 'label' => esc_html__( 'رنگ نوار دوم', 'arka-beauty' ), 'type' => Controls_Manager::COLOR, 'default' => '#17120F' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section aria-label="تعهدات استودیو آرکا" class="relative py-8 my-2 overflow-hidden">
			<div class="text-white py-3 rotate-1 shadow-md" style="background-color: <?php echo esc_attr( $s['top_bg'] ?: '#C82854' ); ?>;">
				<div class="animate-marquee-rtl flex items-center gap-10 text-xs font-bold tracking-wide whitespace-nowrap">
					<div class="flex items-center gap-10 px-4"><span><?php echo esc_html( $s['top_text'] ); ?></span></div>
					<div class="flex items-center gap-10 px-4"><span><?php echo esc_html( $s['top_text'] ); ?></span></div>
				</div>
			</div>
			<div class="text-[#FBF8F4] py-3 -rotate-1 -mt-2 shadow-lg" style="background-color: <?php echo esc_attr( $s['bottom_bg'] ?: '#17120F' ); ?>;">
				<div class="animate-marquee-rtl flex items-center gap-10 text-xs font-medium tracking-wide whitespace-nowrap">
					<div class="flex items-center gap-10 px-4"><span><?php echo esc_html( $s['bottom_text'] ); ?></span></div>
					<div class="flex items-center gap-10 px-4"><span><?php echo esc_html( $s['bottom_text'] ); ?></span></div>
				</div>
			</div>
		</section>
		<?php
	}
}

class Modern_Stories_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_stories'; }
	public function get_title(): string { return esc_html__( 'استوری‌های تعاملی استودیو مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-gallery-justified'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'stories_sec', [ 'label' => esc_html__( 'تیتر و آیتم‌های استوری', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'داستان‌های تعاملی امروز' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر بخش', 'type' => Controls_Manager::TEXT, 'default' => 'آموزش سریع و پشت صحنه استودیو' ] );
		$this->add_control( 'hint_text', [ 'label' => 'متن راهنما', 'type' => Controls_Manager::TEXT, 'default' => 'روی هر کارت کلیک کنید' ] );

		$rep = new Repeater();
		$rep->add_control( 'title', [ 'label' => 'عنوان', 'type' => Controls_Manager::TEXT, 'default' => 'رنگ‌های پاییزی' ] );
		$rep->add_control( 'subtitle', [ 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => 'آموزش میکاپ لب' ] );
		$rep->add_control( 'ring_color', [ 'label' => 'رنگ حاشیه', 'type' => Controls_Manager::COLOR, 'default' => '#FF3D6E' ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'items', [
			'label'       => esc_html__( 'استوری‌ها', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'رنگ‌های پاییزی', 'subtitle' => 'آموزش میکاپ لب', 'ring_color' => '#FF3D6E', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'title' => 'پوست شیشه‌ای', 'subtitle' => 'روتین آبرسان', 'ring_color' => '#3FBAB4', 'image' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'title' => 'پشت صحنه عطر', 'subtitle' => 'از گل تا شیشه', 'ring_color' => '#B8923F', 'image' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
				[ 'title' => 'رژگونه کرمی', 'subtitle' => 'ترند فصل', 'ring_color' => '#FFA478', 'image' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s = $this->get_settings_for_display();
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 pt-6 pb-4">
			<div class="flex items-center justify-between mb-5">
				<div>
					<span class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></span>
					<h2 class="text-xl sm:text-2xl font-black tracking-tight mt-0.5 text-[#17120F]"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<span class="text-[11px] text-[#17120F]/55 hidden sm:inline"><?php echo esc_html( $s['hint_text'] ); ?></span>
			</div>
			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 py-2">
				<?php foreach ( (array) $s['items'] as $item ) :
					$img  = ! empty( $item['image']['url'] ) ? $item['image']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
					$ring = $item['ring_color'] ?? '#C82854';
					?>
					<button type="button" class="js-arka-open-story group flex items-center gap-3.5 p-3 rounded-[26px] bg-white border border-black/[0.08] hover:border-[#17120F] shadow-sm hover:shadow-md transition-all duration-300 text-right" data-story-title="<?php echo esc_attr( $item['title'] ); ?>" data-story-subtitle="<?php echo esc_attr( $item['subtitle'] ); ?>" data-story-img="<?php echo esc_url( $img ); ?>">
						<div class="w-16 h-16 rounded-2xl p-[2.5px] shrink-0 transition-transform group-hover:scale-105" style="background: linear-gradient(135deg, <?php echo esc_attr( $ring ); ?>, #E87358);">
							<div class="w-full h-full rounded-[14px] overflow-hidden border-2 border-white bg-white">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $item['title'] ); ?>" class="w-full h-full object-cover" />
							</div>
						</div>
						<div class="text-right min-w-0 flex-1">
							<span class="block text-sm font-extrabold truncate group-hover:text-[#C82854] transition-colors text-[#17120F]"><?php echo esc_html( $item['title'] ); ?></span>
							<span class="block text-xs opacity-60 truncate mt-0.5 text-[#17120F]"><?php echo esc_html( $item['subtitle'] ); ?></span>
						</div>
						<span class="opacity-40 group-hover:opacity-100 transition-opacity shrink-0"><?php echo arka_svg_icon( 'arrow-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					</button>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Modern_Product_Tabs_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_product_tabs'; }
	public function get_title(): string { return esc_html__( 'ویترین محصولات قابل فیلتر (ووکامرس)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-products'; }
	public function get_categories(): array { return [ 'arka-studio-modern', 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'prod_sec', [ 'label' => esc_html__( 'تنظیمات ویترین محصولات', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'زیرعنوان بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'ویترین پرفروش‌های آتلیه' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر بخش', 'type' => Controls_Manager::TEXT, 'default' => 'محبوب‌ترین فرمول‌های انتخاب‌شده' ] );
		$this->add_control( 'limit', [ 'label' => 'تعداد محصول', 'type' => Controls_Manager::NUMBER, 'default' => 8, 'min' => 4, 'max' => 16 ] );
		$this->add_control( 'only_sale', [ 'label' => 'فقط محصولات تخفیف‌دار', 'type' => Controls_Manager::SWITCHER, 'default' => '' ] );
		$this->add_control( 'show_tabs', [ 'label' => 'نمایش دکمه‌های فیلتر', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->add_control( 'cta_text', [ 'label' => 'متن دکمه پایین', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده همه محصولات در فروشگاه' ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'ظاهر کارت‌ها',
			'type'    => Controls_Manager::SELECT,
			'default' => 'modern',
			'options' => [ 'modern' => 'مدرن', 'classic' => 'مارکت کلاسیک', 'glass' => 'لیکویید گلس' ],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$skin      = $s['skin_mode'] ?: arka_get_active_demo();
		$limit     = (int) ( $s['limit'] ?: 8 );
		$only_sale = ( 'yes' === ( $s['only_sale'] ?? '' ) );
		$wc_prods  = arka_query_wc_products( max( 12, $limit ), '', $only_sale, $skin );
		$samples   = arka_get_sample_products( $skin );
		$uid       = 'arka-shelf-' . esc_attr( $this->get_id() );
		$kicker_cls = 'glass' === $skin ? 'text-xs text-[#2D9A95] font-semibold' : 'text-xs font-bold text-[#C82854]';
		$active_btn = 'glass' === $skin ? 'bg-[#0B1218] text-white border-[#0B1218]' : 'bg-[#17120F] text-white shadow-sm border-[#17120F]';
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 py-10" id="<?php echo esc_attr( $uid ); ?>">
			<div class="flex flex-wrap items-end justify-between gap-5 mb-8">
				<div>
					<p class="<?php echo esc_attr( $kicker_cls ); ?>"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<?php if ( 'yes' === ( $s['show_tabs'] ?? 'yes' ) ) : ?>
					<div class="flex flex-wrap items-center gap-2">
						<button type="button" class="js-arka-shelf-filter is-active h-10 px-4 rounded-full text-xs font-bold transition-all border <?php echo esc_attr( $active_btn ); ?>" data-target="#<?php echo esc_attr( $uid ); ?>" data-group="all">همه برگزیده‌ها</button>
						<button type="button" class="js-arka-shelf-filter h-10 px-4 rounded-full text-xs font-bold transition-all bg-white border border-black/10 hover:border-black/30" data-target="#<?php echo esc_attr( $uid ); ?>" data-group="lips_face">آرایش لب و صورت</button>
						<button type="button" class="js-arka-shelf-filter h-10 px-4 rounded-full text-xs font-bold transition-all bg-white border border-black/10 hover:border-black/30" data-target="#<?php echo esc_attr( $uid ); ?>" data-group="skincare">مراقبت از پوست و ست</button>
						<button type="button" class="js-arka-shelf-filter h-10 px-4 rounded-full text-xs font-bold transition-all bg-white border border-black/10 hover:border-black/30" data-target="#<?php echo esc_attr( $uid ); ?>" data-group="eyes_fragrance">چشم و عطر</button>
					</div>
				<?php endif; ?>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
				<?php
				if ( ! empty( $wc_prods ) ) {
					foreach ( array_slice( $wc_prods, 0, $limit ) as $wc_p ) {
						$grp = get_post_meta( $wc_p->get_id(), '_arka_cat_group', true ) ?: 'lips_face';
						echo '<div class="arka-shelf-slot" data-cat-group="' . esc_attr( $grp ) . '">';
						arka_render_product_card_html( $wc_p, [], $skin );
						echo '</div>';
					}
				} else {
					foreach ( array_slice( $samples, 0, $limit ) as $fb ) {
						echo '<div class="arka-shelf-slot" data-cat-group="' . esc_attr( $fb['cat_group'] ?? 'lips_face' ) . '">';
						arka_render_product_card_html( null, $fb, $skin );
						echo '</div>';
					}
				}
				?>
			</div>

			<div class="mt-8 flex justify-center">
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', $skin ) ); ?>" class="h-12 px-8 rounded-full bg-white border border-black/15 hover:bg-[#17120F] hover:text-white text-sm font-bold flex items-center gap-2 transition-colors shadow-sm text-[#17120F]">
					<span><?php echo esc_html( $s['cta_text'] ?: 'مشاهده همه محصولات در فروشگاه' ); ?></span>
					<?php echo arka_svg_icon( 'arrow-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</section>
		<?php
	}
}

class Modern_Combo_Studio_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_combo_studio'; }
	public function get_title(): string { return esc_html__( 'ست‌های ترکیبی یک‌کلیک کج مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-cart-medium'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'combo_sec', [ 'label' => esc_html__( 'تنظیمات و کارت‌های ست ترکیبی', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'ست‌های ترکیبی با صرفه‌جویی ویژه' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر بخش', 'type' => Controls_Manager::TEXT, 'default' => 'کالکشن‌های جفت‌شده آرایشگران آرکا' ] );
		$this->add_control( 'cta_text', [ 'label' => 'لینک سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'ساخت ست هدیه اختصاصی ←' ] );

		$rep = new Repeater();
		$rep->add_control( 'title', [ 'label' => 'عنوان ست', 'type' => Controls_Manager::TEXT, 'default' => 'ست ۱۰ دقیقه‌ای لب و گونه' ] );
		$rep->add_control( 'desc', [ 'label' => 'توضیح ست', 'type' => Controls_Manager::TEXTAREA, 'default' => 'رژلب مخملی + رژگونه کرمی ذوب‌شونده برای آرایش روزانه گرم' ] );
		$rep->add_control( 'badge', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'انتخاب میکاپ‌آرتیست‌ها' ] );
		$rep->add_control( 'off', [ 'label' => 'درصد تخفیف', 'type' => Controls_Manager::TEXT, 'default' => '٪۱۲' ] );
		$rep->add_control( 'accent', [ 'label' => 'رنگ برچسب', 'type' => Controls_Manager::COLOR, 'default' => '#C82854' ] );
		$rep->add_control( 'bg', [ 'label' => 'رنگ کارت', 'type' => Controls_Manager::COLOR, 'default' => '#FDF1F4' ] );
		$rep->add_control( 'img1', [ 'label' => 'تصویر ۱', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$rep->add_control( 'img2', [ 'label' => 'تصویر ۲', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ] ] );
		$rep->add_control( 'img3', [ 'label' => 'تصویر ۳ (اختیاری)', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => '' ] ] );
		$rep->add_control( 'item1_name', [ 'label' => 'آیتم اول', 'type' => Controls_Manager::TEXT, 'default' => 'رژلب مخملی «رُز شب»' ] );
		$rep->add_control( 'item1_cat', [ 'label' => 'دسته اول', 'type' => Controls_Manager::TEXT, 'default' => 'آرایش لب' ] );
		$rep->add_control( 'item2_name', [ 'label' => 'آیتم دوم', 'type' => Controls_Manager::TEXT, 'default' => 'رژگونه کرمی ذوب‌شونده' ] );
		$rep->add_control( 'item2_cat', [ 'label' => 'دسته دوم', 'type' => Controls_Manager::TEXT, 'default' => 'آرایش صورت' ] );
		$rep->add_control( 'item3_name', [ 'label' => 'آیتم سوم (اختیاری)', 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$rep->add_control( 'item3_cat', [ 'label' => 'دسته سوم', 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$rep->add_control( 'raw_price', [ 'label' => 'قیمت اصلی (تومان)', 'type' => Controls_Manager::NUMBER, 'default' => 1670000 ] );
		$rep->add_control( 'price', [ 'label' => 'قیمت با تخفیف (تومان)', 'type' => Controls_Manager::NUMBER, 'default' => 1485000 ] );

		$this->add_control( 'combos', [
			'label'       => esc_html__( 'کارت‌های ست‌های ترکیبی', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[
					'title' => 'ست ۱۰ دقیقه‌ای لب و گونه', 'desc' => 'رژلب مخملی + رژگونه کرمی ذوب‌شونده برای آرایش روزانه گرم', 'badge' => 'انتخاب میکاپ‌آرتیست‌ها', 'off' => '٪۱۲', 'accent' => '#C82854', 'bg' => '#FDF1F4',
					'img1' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ],
					'img3' => [ 'url' => '' ],
					'item1_name' => 'رژلب مخملی «رُز شب»', 'item1_cat' => 'آرایش لب',
					'item2_name' => 'رژگونه کرمی ذوب‌شونده', 'item2_cat' => 'آرایش صورت',
					'item3_name' => '', 'item3_cat' => '', 'raw_price' => 1670000, 'price' => 1485000,
				],
				[
					'title' => 'پکیج آماده‌سازی پوست شیشه‌ای', 'desc' => 'سرم هیالورونیک ۳بعدی + ضدآفتاب فلوئید نامرئی + پرایمر آبرسان', 'badge' => 'بیشترین محبوبیت', 'off' => '٪۱۵', 'accent' => '#2B8A85', 'bg' => '#EFF7F6',
					'img1' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ],
					'img3' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ],
					'item1_name' => 'سرم هیالورونیک ۳بعدی', 'item1_cat' => 'سرم آبرسان',
					'item2_name' => 'ضدآفتاب فلوئید نامرئی', 'item2_cat' => 'ضدآفتاب',
					'item3_name' => 'پرایمر هیدرا گریپ', 'item3_cat' => 'زیرساز', 'raw_price' => 2950000, 'price' => 2507000,
				],
				[
					'title' => 'ست نگاه مخملی و خط دقیق', 'desc' => 'پالت سایه ۹ رنگ طلوع کویر + ریمل لیفت آرکا + خط چشم کالیگرافی', 'badge' => 'مناسب مهمانی', 'off' => '٪۱۴', 'accent' => '#B55B3E', 'bg' => '#FAF2EC',
					'img1' => [ 'url' => arka_theme_img( 'classic_maison_hero_1796322817630.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'eye_mascara_palette_1796331967717.jpg' ) ],
					'img3' => [ 'url' => arka_theme_img( 'nail_tools_brushes_1796331970023.jpg' ) ],
					'item1_name' => 'پالت سایه طلوع کویر', 'item1_cat' => 'سایه چشم',
					'item2_name' => 'ریمل حجم‌دهنده آرکا', 'item2_cat' => 'ریمل',
					'item3_name' => 'خط چشم کالیگرافی', 'item3_cat' => 'خط چشم', 'raw_price' => 3400000, 'price' => 2920000,
				],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$wc_all  = arka_query_wc_products( 6, '', false, 'modern' );
		$ids_str = ! empty( $wc_all ) ? implode( ',', array_map( static fn( $p ) => $p->get_id(), array_slice( $wc_all, 0, 2 ) ) ) : '';
		$combos  = ! empty( $s['combos'] ) && is_array( $s['combos'] ) ? $s['combos'] : [];
		$fan_cls = [ '-rotate-6 -ml-4 z-10', 'rotate-3 z-20', '-rotate-3 -mr-4 z-10' ];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 py-10 text-[#17120F]">
			<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
				<div>
					<p class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'modern' ) ); ?>" class="text-xs font-bold underline underline-offset-4 hover:text-[#C82854]"><?php echo esc_html( $s['cta_text'] ); ?></a>
			</div>

			<div class="grid grid-cols-1 lg:grid-cols-3 gap-7">
				<?php foreach ( $combos as $c ) :
					$imgs = array_values( array_filter( [
						$c['img1']['url'] ?? '',
						$c['img2']['url'] ?? '',
						$c['img3']['url'] ?? '',
					] ) );
					$items = array_values( array_filter( [
						! empty( $c['item1_name'] ) ? [ $c['item1_name'], $c['item1_cat'] ?? '' ] : null,
						! empty( $c['item2_name'] ) ? [ $c['item2_name'], $c['item2_cat'] ?? '' ] : null,
						! empty( $c['item3_name'] ) ? [ $c['item3_name'], $c['item3_cat'] ?? '' ] : null,
					] ) );
					?>
					<article style="background-color: <?php echo esc_attr( $c['bg'] ?: '#FDF1F4' ); ?>;" class="rounded-[34px] border border-black/[0.08] p-6 flex flex-col justify-between gap-6 shadow-[0_22px_55px_-25px_rgba(23,18,15,0.18)] hover:-translate-y-1 transition-all duration-300">
						<div class="space-y-4">
							<div class="flex items-center justify-between gap-2">
								<span class="text-xs font-extrabold" style="color: <?php echo esc_attr( $c['accent'] ?: '#C82854' ); ?>;"><?php echo esc_html( $c['badge'] ); ?></span>
								<span class="px-3 py-1 rounded-full bg-white text-xs font-black tabular-nums shadow-sm"><?php echo esc_html( $c['off'] ); ?> تخفیف ست</span>
							</div>
							<div class="flex items-center justify-center py-4">
								<?php foreach ( $imgs as $idx => $img_url ) : ?>
									<div class="w-24 h-28 sm:w-28 sm:h-32 rounded-[22px] overflow-hidden border-4 border-white shadow-lg bg-white transition-transform hover:scale-105 hover:z-20 <?php echo esc_attr( $fan_cls[ $idx % 3 ] ); ?>">
										<img src="<?php echo esc_url( $img_url ); ?>" alt="" class="w-full h-full object-cover" />
									</div>
								<?php endforeach; ?>
							</div>
							<div class="space-y-1.5">
								<h3 class="text-xl font-black leading-snug"><?php echo esc_html( $c['title'] ); ?></h3>
								<p class="text-xs text-[#17120F]/75 leading-relaxed"><?php echo esc_html( $c['desc'] ); ?></p>
							</div>
							<ul class="space-y-1.5 pt-1 list-none m-0 p-0">
								<?php foreach ( $items as $li ) : ?>
									<li class="text-xs flex items-center justify-between gap-2 bg-white/75 rounded-xl px-3 py-1.5">
										<span class="truncate font-semibold"><?php echo esc_html( $li[0] ); ?></span>
										<span class="text-[11px] opacity-65 shrink-0"><?php echo esc_html( $li[1] ); ?></span>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
						<div class="flex items-center justify-between gap-3 pt-4 border-t border-black/[0.08]">
							<div>
								<span class="block text-[11px] line-through opacity-50 tabular-nums"><?php echo esc_html( arka_format_toman( (float) $c['raw_price'] ) ); ?></span>
								<span class="text-base font-black tabular-nums"><?php echo esc_html( arka_format_toman( (float) $c['price'] ) ); ?></span>
							</div>
							<button type="button" class="js-arka-add-bundle h-11 px-5 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-bold flex items-center gap-1.5 transition-colors whitespace-nowrap" data-product-ids="<?php echo esc_attr( $ids_str ); ?>">
								<?php echo arka_svg_icon( 'plus', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span>افزودن کل ست</span>
							</button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Modern_Category_Lookbook_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_category_lookbook'; }
	public function get_title(): string { return esc_html__( 'لوک‌بوک ۸ دسته‌بندی مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-gallery-grid'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'cat_sec', [ 'label' => esc_html__( 'لوک‌بوک دسته‌بندی‌ها', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'دنیای محصولات آرکا' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'انتخاب بر اساس دسته‌بندی و بافت' ] );
		$this->add_control( 'cta_text', [ 'label' => 'متن لینک بالا', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده کل کاتالوگ (۳۰ محصول)' ] );

		$big_rep = new Repeater();
		$big_rep->add_control( 'title', [ 'label' => 'عنوان فارسی', 'type' => Controls_Manager::TEXT, 'default' => 'لب' ] );
		$big_rep->add_control( 'latin', [ 'label' => 'عنوان لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'Lips' ] );
		$big_rep->add_control( 'count', [ 'label' => 'تعداد محصول', 'type' => Controls_Manager::TEXT, 'default' => '۵ محصول' ] );
		$big_rep->add_control( 'sub', [ 'label' => 'توضیح کوتاه', 'type' => Controls_Manager::TEXT, 'default' => 'رژلب مخملی، لیپ‌گلاس پپتیدی و مداد لب' ] );
		$big_rep->add_control( 'img', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'big_cats', [
			'label'       => esc_html__( '۴ کارت تصویربزرگ بالا', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $big_rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'لب', 'latin' => 'Lips', 'count' => '۵ محصول', 'sub' => 'رژلب مخملی، لیپ‌گلاس پپتیدی و مداد لب', 'img' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'title' => 'مراقبت از پوست', 'latin' => 'Skincare', 'count' => '۵ محصول', 'sub' => 'سرم هیالورونیک، سرامید و ضدآفتاب فلوئید', 'img' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'title' => 'صورت', 'latin' => 'Complexion', 'count' => '۶ محصول', 'sub' => 'کرم‌پودر سرمی، کانسیلر و رژگونه کرمی', 'img' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ] ],
				[ 'title' => 'عطر', 'latin' => 'Fragrance', 'count' => '۴ محصول', 'sub' => 'ادوپرفیوم‌های کلکسیونی رز و زعفران', 'img' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
			],
		] );

		$mini_rep = new Repeater();
		$mini_rep->add_control( 'title', [ 'label' => 'عنوان فارسی', 'type' => Controls_Manager::TEXT, 'default' => 'چشم' ] );
		$mini_rep->add_control( 'latin', [ 'label' => 'عنوان لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'Eyes' ] );
		$mini_rep->add_control( 'accent', [ 'label' => 'رنگ آیکون', 'type' => Controls_Manager::COLOR, 'default' => '#9E1A33' ] );
		$this->add_control( 'mini_cats', [
			'label'       => esc_html__( '۴ کارت سریع پایین', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $mini_rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'چشم', 'latin' => 'Eyes', 'accent' => '#9E1A33' ],
				[ 'title' => 'ناخن', 'latin' => 'Nails', 'accent' => '#D92E5F' ],
				[ 'title' => 'ابزار و براش', 'latin' => 'Brushes & Tools', 'accent' => '#B68452' ],
				[ 'title' => 'ست‌های هدیه', 'latin' => 'Curated Sets', 'accent' => '#2B8A85' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$shop_url  = arka_get_demo_page_url( 'shop', 'modern' );
		$big_cats  = ! empty( $s['big_cats'] ) && is_array( $s['big_cats'] ) ? $s['big_cats'] : [];
		$mini_cats = ! empty( $s['mini_cats'] ) && is_array( $s['mini_cats'] ) ? $s['mini_cats'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 py-12 text-[#17120F]">
			<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
				<div>
					<p class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $shop_url ); ?>" class="text-xs font-bold underline underline-offset-4 hover:text-[#C82854]"><?php echo esc_html( $s['cta_text'] ); ?></a>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
				<?php foreach ( $big_cats as $c ) :
					$img      = ! empty( $c['img']['url'] ) ? $c['img']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
					$cat_slug = ! empty( $c['latin'] ) ? sanitize_title( str_replace( 'Complexion', 'face', (string) $c['latin'] ) ) : ( $c['title'] ?? '' );
					$cat_url  = add_query_arg( 'cat', $cat_slug ?: ( $c['title'] ?? '' ), $shop_url );
					?>
					<a href="<?php echo esc_url( $cat_url ); ?>" class="group relative aspect-[4/4.5] rounded-[32px] overflow-hidden text-right bg-[#17120F] border-4 border-white shadow-lg hover:-translate-y-1 transition-all duration-300">
						<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-700" />
						<div class="absolute inset-0 bg-gradient-to-t from-black/85 via-black/25 to-transparent"></div>
						<div class="absolute bottom-5 inset-x-5 text-white space-y-1">
							<p class="font-classic-latin italic text-xs text-white/75"><?php echo esc_html( $c['latin'] ); ?></p>
							<div class="flex items-center justify-between">
								<h3 class="text-xl font-black text-white"><?php echo esc_html( $c['title'] ); ?></h3>
								<span class="text-xs text-white/85 tabular-nums"><?php echo esc_html( $c['count'] ); ?></span>
							</div>
							<p class="text-xs text-white/75 line-clamp-1"><?php echo esc_html( $c['sub'] ); ?></p>
						</div>
					</a>
				<?php endforeach; ?>
			</div>

			<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mt-7">
				<?php foreach ( $mini_cats as $mc ) :
					$mini_url = add_query_arg( 'cat', $mc['title'] ?? '', $shop_url );
					?>
					<a href="<?php echo esc_url( $mini_url ); ?>" class="p-5 rounded-[26px] bg-white border border-black/[0.08] hover:border-[#17120F] text-right flex items-center justify-between transition-all shadow-sm hover:-translate-y-0.5 text-[#17120F]">
						<div>
							<span class="block text-base font-extrabold"><?php echo esc_html( $mc['title'] ); ?></span>
							<span class="block text-[11px] opacity-60 font-latin-sans"><?php echo esc_html( $mc['latin'] ); ?></span>
						</div>
						<span class="w-10 h-10 rounded-2xl flex items-center justify-center text-white shrink-0" style="background-color: <?php echo esc_attr( $mc['accent'] ?: '#9E1A33' ); ?>;">
							<?php echo arka_svg_icon( 'arrow-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Modern_Brand_Spotlights_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_brand_spotlights'; }
	public function get_title(): string { return esc_html__( '۶ برند تخصصی آتلیه مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-posts-grid'; }
	public function get_categories(): array { return [ 'arka-studio-modern', 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'brand_sec', [ 'label' => esc_html__( 'برندهای آتلیه', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'خانه‌های فرمولاسیون و برندهای همکار' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => '۶ برند تخصصی آتلیه آرکا' ] );

		$rep = new Repeater();
		$rep->add_control( 'fa', [ 'label' => 'نام فارسی', 'type' => Controls_Manager::TEXT, 'default' => 'وِلوِت رُز' ] );
		$rep->add_control( 'en', [ 'label' => 'نام لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'Velvet Rose' ] );
		$rep->add_control( 'count', [ 'label' => 'تعداد محصول', 'type' => Controls_Manager::TEXT, 'default' => '۵ محصول' ] );
		$rep->add_control( 'accent', [ 'label' => 'رنگ برند', 'type' => Controls_Manager::COLOR, 'default' => '#C82854' ] );
		$rep->add_control( 'desc', [ 'label' => 'توضیح برند', 'type' => Controls_Manager::TEXTAREA, 'default' => 'پیگمنت‌های مخملی و رژلب‌های بدون خشکی' ] );
		$rep->add_control( 'img', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'brands', [
			'label'       => esc_html__( 'لیست برندها', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ fa }}}',
			'default'     => [
				[ 'fa' => 'وِلوِت رُز', 'en' => 'Velvet Rose', 'count' => '۵ محصول', 'accent' => '#C82854', 'desc' => 'پیگمنت‌های مخملی و رژلب‌های بدون خشکی', 'img' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'fa' => 'سولاریس', 'en' => 'Solaris Paris', 'count' => '۵ محصول', 'accent' => '#E87358', 'desc' => 'ضدآفتاب نامرئی، تینت ابری و رژگونه کرمی', 'img' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ] ],
				[ 'fa' => 'آکوا بوتانیکا', 'en' => 'Aqua Botanica', 'count' => '۵ محصول', 'accent' => '#2B8A85', 'desc' => 'سرم‌های هیالورونیک، سرامید و شوینده ملایم', 'img' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'fa' => 'نور آتلیه', 'en' => 'Nour Atelier', 'count' => '۶ محصول', 'accent' => '#B68452', 'desc' => 'کرم‌پودر سرمی و پالت‌های سایه حرفه‌ای', 'img' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ] ],
				[ 'fa' => 'مه‌رخ', 'en' => 'Mahrokh', 'count' => '۵ محصول', 'accent' => '#9E1A33', 'desc' => 'خط چشم دقیق، مداد لب و لاک تنفس‌پذیر', 'img' => [ 'url' => arka_theme_img( 'nail_tools_brushes_1796331970023.jpg' ) ] ],
				[ 'fa' => 'دِل‌کُور', 'en' => 'Maison Delcour', 'count' => '۴ محصول', 'accent' => '#B8923F', 'desc' => 'عطرسازی نیش ایرانی با زعفران و رز کاشان', 'img' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'modern' );
		$brands   = ! empty( $s['brands'] ) && is_array( $s['brands'] ) ? $s['brands'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 py-10 text-[#17120F]">
			<div class="mb-8">
				<p class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></p>
				<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
			</div>
			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
				<?php foreach ( $brands as $b ) :
					$img = ! empty( $b['img']['url'] ) ? $b['img']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
					?>
					<a href="<?php echo esc_url( add_query_arg( 'arka_brand', $b['fa'], $shop_url ) ); ?>" class="group bg-white border border-black/[0.08] rounded-[30px] p-4 flex items-center gap-4 text-right shadow-sm hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300">
						<div class="w-24 h-24 rounded-[22px] overflow-hidden bg-[#F7F3EE] shrink-0">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $b['fa'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
						</div>
						<div class="min-w-0 flex-1 space-y-1">
							<div class="flex items-center justify-between gap-2">
								<span class="font-classic-latin italic text-xs" style="color: <?php echo esc_attr( $b['accent'] ?: '#C82854' ); ?>;"><?php echo esc_html( $b['en'] ); ?></span>
								<span class="text-[11px] font-bold opacity-55 tabular-nums"><?php echo esc_html( $b['count'] ); ?></span>
							</div>
							<h3 class="text-lg font-black group-hover:text-[#C82854] transition-colors"><?php echo esc_html( $b['fa'] ); ?></h3>
							<p class="text-xs opacity-70 line-clamp-2 leading-relaxed"><?php echo esc_html( $b['desc'] ); ?></p>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Modern_Routine_Explorer_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_routine_explorer'; }
	public function get_title(): string { return esc_html__( 'روتین‌ساز دوحالته صبح و شب مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-tabs'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'routine_sec', [ 'label' => esc_html__( 'عناوین و مراحل روتین', 'arka-beauty' ) ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر صبحگاهی', 'type' => Controls_Manager::TEXT, 'default' => 'آماده‌سازی پوست شفاف پیش از آرایش' ] );
		$this->add_control( 'night_heading', [ 'label' => 'تیتر شبانه', 'type' => Controls_Manager::TEXT, 'default' => 'بازسازی و آبرسانی عمیق در طول شب' ] );
		$this->add_control( 'subheadline', [ 'label' => 'توضیح زیرتیتر', 'type' => Controls_Manager::TEXTAREA, 'default' => 'سه مرحله هماهنگ با فرمولاسیون سبک، بدون تداخل ترکیبات و مناسب پوست‌های خشک تا مختلط.' ] );

		$step_rep = new Repeater();
		$step_rep->add_control( 'step', [ 'label' => 'شماره و عنوان گام', 'type' => Controls_Manager::TEXT, 'default' => '۰۱ · پاک‌سازی ملایم' ] );
		$step_rep->add_control( 'name', [ 'label' => 'نام محصول', 'type' => Controls_Manager::TEXT, 'default' => 'ژل شستشوی آمینو با pH ۵.۵' ] );
		$step_rep->add_control( 'desc', [ 'label' => 'توضیح', 'type' => Controls_Manager::TEXTAREA, 'default' => 'پوست را بدون ایجاد احساس کشیدگی تمیز می‌کند.' ] );
		$step_rep->add_control( 'ing', [ 'label' => 'ترکیبات کلیدی', 'type' => Controls_Manager::TEXT, 'default' => 'سورفکتانت آمینو نارگیل + عصاره سنتلا' ] );
		$step_rep->add_control( 'price', [ 'label' => 'قیمت', 'type' => Controls_Manager::TEXT, 'default' => '۵۹۰٬۰۰۰ تومان' ] );
		$step_rep->add_control( 'bg', [ 'label' => 'رنگ کارت پیش‌نمایش', 'type' => Controls_Manager::COLOR, 'default' => '#EEF6F5' ] );
		$step_rep->add_control( 'img', [ 'label' => 'تصویر محصول', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ] );

		$this->add_control( 'morning_steps', [
			'label'       => esc_html__( 'گام‌های روتین صبحگاهی', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $step_rep->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => [
				[ 'step' => '۰۱ · پاک‌سازی ملایم', 'name' => 'ژل شستشوی آمینو با pH ۵.۵', 'desc' => 'پوست را بدون ایجاد احساس کشیدگی تمیز کرده و تعادل سد رطوبتی را برای جذب سرم آماده می‌کند.', 'ing' => 'سورفکتانت آمینو نارگیل + عصاره سنتلا', 'price' => '۵۹۰٬۰۰۰ تومان', 'bg' => '#EEF6F5', 'img' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'step' => '۰۲ · آبرسانی سه‌لایه', 'name' => 'سرم هیالورونیک و پپتید ۳ بعدی', 'desc' => 'سه وزن مولکولی هیالورونیک اسید به همراه ویتامین B5 رطوبت را در لایه‌های سطحی پوست قفل می‌کنند.', 'ing' => 'هیالورونیک ۲٪ + پانتنول ۳٪ + تری‌پپتید', 'price' => '۱٬۲۴۰٬۰۰۰ تومان', 'bg' => '#F4F1FA', 'img' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'step' => '۰۳ · محافظت نامرئی', 'name' => 'ضدآفتاب فلوئید آکوا SPF50', 'desc' => 'بافت فوق‌سبک بدون کوچک‌ترین رد سفیدی که در ۵ ثانیه جذب شده و پایه بی‌نقصی زیر آرایش می‌سازد.', 'ing' => 'فیلتر طیف وسیع + نیاسینامید', 'price' => '۸۹۰٬۰۰۰ تومان', 'bg' => '#FBF3EC', 'img' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ] ],
			],
		] );

		$this->add_control( 'night_steps', [
			'label'       => esc_html__( 'گام‌های روتین شبانه', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $step_rep->get_controls(),
			'title_field' => '{{{ name }}}',
			'default'     => [
				[ 'step' => '۰۱ · پاک‌سازی آرایش روز', 'name' => 'ژل شستشوی آمینو و بابونه', 'desc' => 'آلودگی‌ها و باقی‌مانده ضدآفتاب را به نرمی بدون آسیب به سد چربی طبیعی پاک می‌کند.', 'ing' => 'عصاره بابونه + سورفکتانت گیاهی', 'price' => '۵۹۰٬۰۰۰ تومان', 'bg' => '#EEF6F5', 'img' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'step' => '۰۲ · تغذیه سد رطوبتی', 'name' => 'کرم ابری سرامید و جو دوسر', 'desc' => 'با ۵ سرامید هم‌جنس پوست، رطوبت شبانه را حفظ کرده و التهاب و خشکی روز را آرام می‌سازد.', 'ing' => 'سرامید NP + عصاره جو دوسر', 'price' => '۹۴۰٬۰۰۰ تومان', 'bg' => '#F5EFE9', 'img' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ] ],
				[ 'step' => '۰۳ · درخشش صبحگاهی', 'name' => 'ماسک شب رز کاشان و نیاسینامید', 'desc' => 'بافت ژل-کرم خنک بدون لک روی بالش که پوست را تا صبح نرم، پرطراوت و روشن نگه می‌دارد.', 'ing' => 'نیاسینامید ۵٪ + عصاره رز محمدی', 'price' => '۱٬۲۹۰٬۰۰۰ تومان', 'bg' => '#FDF1F4', 'img' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'modern' );
		$wc_all   = arka_query_wc_products( 4, '', false, 'modern' );
		$ids_str  = ! empty( $wc_all ) ? implode( ',', array_map( static fn( $p ) => $p->get_id(), array_slice( $wc_all, 0, 3 ) ) ) : '';
		$m_steps  = ! empty( $s['morning_steps'] ) && is_array( $s['morning_steps'] ) ? $s['morning_steps'] : [];
		$n_steps  = ! empty( $s['night_steps'] ) && is_array( $s['night_steps'] ) ? $s['night_steps'] : [];
		$first    = ! empty( $m_steps[0] ) ? $m_steps[0] : [ 'step' => '۰۱', 'name' => 'ژل شستشو', 'desc' => '', 'ing' => '', 'price' => '۵۹۰٬۰۰۰ تومان', 'bg' => '#EEF6F5', 'img' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ];
		$f_img    = ! empty( $first['img']['url'] ) ? $first['img']['url'] : arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' );
		?>
		<section class="max-w-[1440px] mx-auto px-3 sm:px-6 my-8 text-[#17120F]">
			<div class="js-arka-routine-root bg-[#F3EDE4] border border-black/[0.07] rounded-[38px] sm:rounded-[48px] px-5 sm:px-10 py-12 lg:py-16 grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
				<div class="lg:col-span-5 space-y-5">
					<div class="inline-flex p-1 rounded-full bg-white border border-black/10 gap-1">
						<button type="button" class="js-arka-routine-tab h-9 px-4 rounded-full text-xs font-bold flex items-center gap-1.5 transition-colors bg-[#17120F] text-white" data-mode="morning" data-heading="<?php echo esc_attr( $s['heading'] ); ?>">
							<?php echo arka_svg_icon( 'sun', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>روتین صبحگاهی</span>
						</button>
						<button type="button" class="js-arka-routine-tab h-9 px-4 rounded-full text-xs font-bold flex items-center gap-1.5 transition-colors text-[#17120F]/70" data-mode="night" data-heading="<?php echo esc_attr( $s['night_heading'] ); ?>">
							<?php echo arka_svg_icon( 'moon', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>روتین شبانه</span>
						</button>
					</div>

					<h2 class="js-routine-heading text-3xl sm:text-4xl font-black tracking-tight leading-tight text-balance"><?php echo esc_html( $s['heading'] ); ?></h2>
					<p class="text-sm text-[#17120F]/70 leading-relaxed"><?php echo esc_html( $s['subheadline'] ); ?></p>

					<div class="arka-routine-panel space-y-3 pt-2" data-panel="morning">
						<?php foreach ( $m_steps as $idx => $st ) :
							$s_img = ! empty( $st['img']['url'] ) ? $st['img']['url'] : arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' );
							?>
							<button type="button" class="js-arka-routine-step w-full text-right p-4 rounded-2xl border transition-all <?php echo 0 === $idx ? 'bg-white border-[#17120F] shadow-md' : 'bg-white/60 border-black/[0.06] hover:bg-white'; ?>" data-kicker="<?php echo esc_attr( 'گام ' . $st['step'] ); ?>" data-name="<?php echo esc_attr( $st['name'] ); ?>" data-desc="<?php echo esc_attr( $st['desc'] ); ?>" data-ing="<?php echo esc_attr( $st['ing'] ); ?>" data-img="<?php echo esc_url( $s_img ); ?>" data-price="<?php echo esc_attr( $st['price'] ); ?>" data-bg="<?php echo esc_attr( $st['bg'] ?: '#EEF6F5' ); ?>">
								<div class="flex items-center justify-between">
									<span class="text-sm font-extrabold"><?php echo esc_html( $st['name'] ); ?></span>
									<span class="text-xs font-bold opacity-55 tabular-nums"><?php echo esc_html( $st['step'] ); ?></span>
								</div>
								<p class="text-xs opacity-75 mt-1.5 leading-relaxed"><?php echo esc_html( $st['desc'] ); ?></p>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="arka-routine-panel space-y-3 pt-2" data-panel="night" hidden>
						<?php foreach ( $n_steps as $idx => $st ) :
							$s_img = ! empty( $st['img']['url'] ) ? $st['img']['url'] : arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' );
							?>
							<button type="button" class="js-arka-routine-step w-full text-right p-4 rounded-2xl border transition-all <?php echo 0 === $idx ? 'bg-white border-[#17120F] shadow-md' : 'bg-white/60 border-black/[0.06] hover:bg-white'; ?>" data-kicker="<?php echo esc_attr( 'گام ' . $st['step'] ); ?>" data-name="<?php echo esc_attr( $st['name'] ); ?>" data-desc="<?php echo esc_attr( $st['desc'] ); ?>" data-ing="<?php echo esc_attr( $st['ing'] ); ?>" data-img="<?php echo esc_url( $s_img ); ?>" data-price="<?php echo esc_attr( $st['price'] ); ?>" data-bg="<?php echo esc_attr( $st['bg'] ?: '#EEF6F5' ); ?>">
								<div class="flex items-center justify-between">
									<span class="text-sm font-extrabold"><?php echo esc_html( $st['name'] ); ?></span>
									<span class="text-xs font-bold opacity-55 tabular-nums"><?php echo esc_html( $st['step'] ); ?></span>
								</div>
								<p class="text-xs opacity-75 mt-1.5 leading-relaxed"><?php echo esc_html( $st['desc'] ); ?></p>
							</button>
						<?php endforeach; ?>
					</div>

					<div class="flex flex-wrap gap-3 pt-2">
						<button type="button" class="js-arka-add-bundle h-11 px-6 rounded-full bg-[#17120F] text-white text-xs font-bold hover:bg-[#C82854] transition-colors" data-product-ids="<?php echo esc_attr( $ids_str ); ?>">افزودن کل روتین ۳ مرحله‌ای به سبد</button>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="h-11 px-5 rounded-full bg-white border border-black/10 text-xs font-bold inline-flex items-center">شخصی‌سازی روتین</a>
					</div>
				</div>

				<div class="lg:col-span-7">
					<div class="js-routine-preview rounded-[36px] p-6 sm:p-10 border-4 border-white grid grid-cols-1 sm:grid-cols-2 gap-6 items-center transition-all duration-500 shadow-xl" style="background-color: <?php echo esc_attr( $first['bg'] ?: '#EEF6F5' ); ?>;">
						<div class="aspect-square rounded-[28px] bg-white overflow-hidden shadow-md">
							<img src="<?php echo esc_url( $f_img ); ?>" alt="" class="js-routine-p-img w-full h-full object-cover" />
						</div>
						<div class="space-y-3 text-right">
							<span class="js-routine-p-kicker text-xs font-extrabold text-[#C82854]">گام <?php echo esc_html( $first['step'] ); ?></span>
							<h3 class="js-routine-p-name text-xl font-black leading-snug"><?php echo esc_html( $first['name'] ); ?></h3>
							<p class="js-routine-p-desc text-xs opacity-75 leading-relaxed"><?php echo esc_html( $first['desc'] ); ?></p>
							<p class="js-routine-p-ing text-[11px] bg-white/90 rounded-2xl px-3.5 py-2.5 border border-black/[0.06]">ترکیبات کلیدی: <?php echo esc_html( $first['ing'] ); ?></p>
							<div class="flex items-center justify-between pt-2">
								<span class="js-routine-p-price text-base font-black tabular-nums"><?php echo esc_html( $first['price'] ); ?></span>
								<a href="<?php echo esc_url( $shop_url ); ?>" class="h-10 px-4 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-bold flex items-center gap-1 transition-colors">
									<?php echo arka_svg_icon( 'plus', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span>افزودن</span>
								</a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}

class Modern_New_Arrivals_Rail_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_new_arrivals_rail'; }
	public function get_title(): string { return esc_html__( 'ریل افقی ۱۰ محصول جدید مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-posts-carousel'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'rail_sec', [ 'label' => esc_html__( 'ریل محصولات جدید', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'عرضه‌های تازه و شگفت‌انگیز' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => '۱۰ محصول برگزیده و جدید فصل' ] );
		$this->add_control( 'hint_text', [ 'label' => 'راهنما', 'type' => Controls_Manager::TEXT, 'default' => 'اسکرول افقی کنید ←' ] );
		$this->add_control( 'limit', [ 'label' => 'تعداد محصول', 'type' => Controls_Manager::NUMBER, 'default' => 10, 'min' => 4, 'max' => 16 ] );
		$this->add_control( 'only_sale', [ 'label' => 'فقط محصولات تخفیف‌دار', 'type' => Controls_Manager::SWITCHER, 'default' => '' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$limit     = (int) ( $s['limit'] ?: 10 );
		$only_sale = ( 'yes' === ( $s['only_sale'] ?? '' ) );
		$wc_prods  = arka_query_wc_products( $limit, '', $only_sale, 'modern' );
		$samples   = array_slice( arka_get_sample_products( 'modern' ), 0, $limit );
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 py-12 text-[#17120F]">
			<div class="flex items-end justify-between mb-6">
				<div>
					<p class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<span class="text-xs opacity-55 hidden sm:inline"><?php echo esc_html( $s['hint_text'] ); ?></span>
			</div>
			<div class="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory no-scrollbar">
				<?php
				if ( ! empty( $wc_prods ) ) {
					foreach ( $wc_prods as $wc_p ) {
						echo '<div class="w-[270px] sm:w-[300px] shrink-0 snap-start">';
						arka_render_product_card_html( $wc_p, [], 'modern' );
						echo '</div>';
					}
				} else {
					foreach ( $samples as $fb ) {
						echo '<div class="w-[270px] sm:w-[300px] shrink-0 snap-start">';
						arka_render_product_card_html( null, $fb, 'modern' );
						echo '</div>';
					}
				}
				?>
			</div>
		</section>
		<?php
	}
}

class Modern_Polaroid_Ugc_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_polaroid_ugc'; }
	public function get_title(): string { return esc_html__( 'گالری پلاروید کج «آرکا روی پوست شما»', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-image-rollover'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'ugc_sec', [ 'label' => esc_html__( 'گالری پلاروید کاربران', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'گالری پلاروید واقعی بدون رتوش' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'آرکا روی پوست شما' ] );

		$rep = new Repeater();
		$rep->add_control( 'name', [ 'label' => 'نام تب', 'type' => Controls_Manager::TEXT, 'default' => 'نیلوفر' ] );
		$rep->add_control( 'full', [ 'label' => 'مشخصات کامل پوست', 'type' => Controls_Manager::TEXT, 'default' => 'نیلوفر، ۲۵ ساله · گندمی روشن · آندرتون گرم' ] );
		$rep->add_control( 'handle', [ 'label' => 'آیدی', 'type' => Controls_Manager::TEXT, 'default' => '@niloofar.glow' ] );
		$rep->add_control( 'caption', [ 'label' => 'متن تجربه', 'type' => Controls_Manager::TEXTAREA, 'default' => 'ترکیب رژگونه هلویی شهد با لیپ‌گلاس شربت هلو برای میکاپ ۱۰ دقیقه‌ای صبح.' ] );
		$rep->add_control( 'shade', [ 'label' => 'ترکیب رنگ', 'type' => Controls_Manager::TEXT, 'default' => 'شربت هلو + هلویی شهد' ] );
		$rep->add_control( 'type', [ 'label' => 'نوع پوست', 'type' => Controls_Manager::TEXT, 'default' => 'مختلط' ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ] );

		$this->add_control( 'posts', [
			'label'       => esc_html__( 'کارت‌های پلاروید', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ name }}} ({{{ handle }}})',
			'default'     => [
				[ 'name' => 'نیلوفر', 'full' => 'نیلوفر، ۲۵ ساله · گندمی روشن · آندرتون گرم', 'handle' => '@niloofar.glow', 'caption' => 'ترکیب رژگونه هلویی شهد با لیپ‌گلاس شربت هلو برای میکاپ ۱۰ دقیقه‌ای صبح.', 'shade' => 'شربت هلو + هلویی شهد', 'type' => 'مختلط', 'image' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ],
				[ 'name' => 'پریسا', 'full' => 'پریسا، ۳۱ ساله · روشن · آندرتون سرد', 'handle' => '@parisa.atelier', 'caption' => 'رژلب زرشکی درباری و عطر زعفران و رز برای یک شب پاییزی در تهران.', 'shade' => 'زرشکی درباری', 'type' => 'خشک', 'image' => [ 'url' => arka_theme_img( 'classic_maison_hero_1796322817630.jpg' ) ] ],
				[ 'name' => 'سارا', 'full' => 'سارا، ۲۸ ساله · متوسط · آندرتون خنثی', 'handle' => '@sara.skindiary', 'caption' => 'روتین ۳ مرحله‌ای آبرسانی من قبل از کرم‌پودر ۲۰ خنثی نور آتلیه.', 'shade' => '۲۰ خنثی (وانیل طبیعی)', 'type' => 'حساس', 'image' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'name' => 'مهسا', 'full' => 'مهسا، ۲۴ ساله · گندمی · آندرتون گرم', 'handle' => '@mahsa.velvet', 'caption' => 'تست ماندگاری ۸ ساعته پالت طلوع کویر و خط چشم کالیگرافی.', 'shade' => 'تراکوتا و طلایی گرم', 'type' => 'چرب', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'modern' );
		$raw      = ! empty( $s['posts'] ) && is_array( $s['posts'] ) ? $s['posts'] : [];
		$posts    = [];
		foreach ( $raw as $rp ) {
			$posts[] = [
				'name'    => $rp['name'] ?? '',
				'full'    => $rp['full'] ?? '',
				'handle'  => $rp['handle'] ?? '',
				'caption' => $rp['caption'] ?? '',
				'shade'   => $rp['shade'] ?? '',
				'type'    => $rp['type'] ?? '',
				'img'     => ! empty( $rp['image']['url'] ) ? $rp['image']['url'] : arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ),
			];
		}
		if ( empty( $posts ) ) {
			return;
		}
		$tilts = [ '-rotate-2', 'rotate-2', '-rotate-1' ];
		?>
		<section class="js-arka-ugc-scope max-w-[1440px] mx-auto px-4 lg:px-10 py-10 text-[#17120F]">
			<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
				<div>
					<p class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<div class="flex flex-wrap gap-2">
					<?php foreach ( $posts as $idx => $p ) : ?>
						<button type="button" class="js-arka-ugc-tab px-3.5 py-1.5 rounded-full text-xs font-bold border transition-all <?php echo 0 === $idx ? 'bg-[#17120F] text-white border-[#17120F]' : 'bg-white border-black/10 hover:border-black/30'; ?>" data-ugc='<?php echo esc_attr( wp_json_encode( $p, JSON_UNESCAPED_UNICODE ) ); ?>'>
							<?php echo esc_html( $p['name'] ); ?>
						</button>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="grid grid-cols-1 lg:grid-cols-12 gap-7 items-center">
				<div class="lg:col-span-5 bg-white border-4 border-white rounded-[32px] overflow-hidden shadow-[0_24px_60px_-24px_rgba(23,18,15,0.22)] lg:-rotate-1 hover:rotate-0 transition-transform duration-300">
					<div class="aspect-[4/3.5] overflow-hidden relative rounded-[26px] m-2">
						<img src="<?php echo esc_url( $posts[0]['img'] ); ?>" alt="" class="js-ugc-spot-img w-full h-full object-cover" />
						<span class="js-ugc-spot-handle absolute top-3 right-3 px-3 py-1 rounded-full bg-white/95 backdrop-blur-md text-xs font-bold shadow-sm"><?php echo esc_html( $posts[0]['handle'] ); ?></span>
					</div>
					<div class="p-5 space-y-3">
						<p class="js-ugc-spot-full text-xs opacity-60 font-semibold"><?php echo esc_html( $posts[0]['full'] ); ?></p>
						<p class="js-ugc-spot-caption text-sm font-bold leading-relaxed"><?php echo esc_html( $posts[0]['caption'] ); ?></p>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="w-full h-11 px-4 rounded-2xl bg-[#F7F3EE] hover:bg-[#17120F] hover:text-white text-xs font-extrabold flex items-center justify-between transition-colors">
							<span class="js-ugc-spot-shade">خرید ترکیب: <?php echo esc_html( $posts[0]['shade'] ); ?></span>
							<?php echo arka_svg_icon( 'arrow-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</div>
				</div>

				<div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-3 gap-6">
					<?php foreach ( array_slice( $posts, 1 ) as $idx => $post ) : ?>
						<article class="bg-white border border-black/[0.06] rounded-[28px] p-2.5 shadow-[0_18px_45px_-20px_rgba(23,18,15,0.2)] flex flex-col justify-between transition-transform duration-300 <?php echo esc_attr( $tilts[ $idx % 3 ] ); ?> hover:rotate-0">
							<div class="aspect-[4/4.2] overflow-hidden rounded-[22px] bg-[#F7F3EE]">
								<img src="<?php echo esc_url( $post['img'] ); ?>" alt="<?php echo esc_attr( $post['name'] ); ?>" class="w-full h-full object-cover" />
							</div>
							<div class="p-3 space-y-1.5">
								<p class="text-xs font-black"><?php echo esc_html( $post['handle'] ); ?></p>
								<p class="text-[11px] opacity-60"><?php echo esc_html( $post['type'] . ' · ' . $post['shade'] ); ?></p>
								<p class="text-xs opacity-85 line-clamp-2 leading-relaxed"><?php echo esc_html( $post['caption'] ); ?></p>
								<a href="<?php echo esc_url( $shop_url ); ?>" class="inline-block text-xs font-extrabold text-[#C82854] underline pt-1">مشاهده محصول</a>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}

class Modern_Polaroid_Reviews_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_polaroid_reviews'; }
	public function get_title(): string { return esc_html__( 'نظرات کج خریداران مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-review'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'rev_sec', [ 'label' => esc_html__( 'نظرات کج مشتریان', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'نظرات تاییدشده خریداران' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر بخش نظرات', 'type' => Controls_Manager::TEXT, 'default' => 'تجربه واقعی بعد از استفاده' ] );
		$this->add_control( 'subnote', [ 'label' => 'یادداشت سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'ثبت‌شده توسط مشتریان با پوست و تناژ واقعی' ] );

		$rep = new Repeater();
		$rep->add_control( 'author', [ 'label' => 'نام خریدار', 'type' => Controls_Manager::TEXT, 'default' => 'سارا محمدی' ] );
		$rep->add_control( 'skin', [ 'label' => 'نوع و تناژ پوست', 'type' => Controls_Manager::TEXT, 'default' => 'خشک · گندمی روشن' ] );
		$rep->add_control( 'quote', [ 'label' => 'متن نظر', 'type' => Controls_Manager::TEXTAREA, 'default' => 'رنگ زرشکی درباری روی پوست گندمی فوق‌العاده می‌شینه.' ] );
		$rep->add_control( 'prod', [ 'label' => 'نام محصول', 'type' => Controls_Manager::TEXT, 'default' => 'رژلب مخملی رُز شب' ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر محصول', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$rep->add_control( 'tilt', [
			'label'   => 'زاویه کج بودن کارت',
			'type'    => Controls_Manager::SELECT,
			'default' => '-rotate-2 lg:-translate-y-2',
			'options' => [
				'-rotate-2 lg:-translate-y-2' => 'کج به راست و بالا (-۲ درجه)',
				'rotate-3 lg:translate-y-2'   => 'کج به چپ و پایین (+۳ درجه)',
				'-rotate-3 lg:-translate-y-1' => 'کج به راست (-۳ درجه)',
				'rotate-2 lg:translate-y-2'   => 'کج به چپ (+۲ درجه)',
				'rotate-0'                    => 'صاف (بدون چرخش)',
			],
		] );

		$this->add_control( 'reviews', [
			'label'       => esc_html__( 'کارت‌های نظرات', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ author }}}',
			'default'     => [
				[ 'author' => 'سارا محمدی', 'skin' => 'خشک · گندمی روشن', 'quote' => 'رنگ زرشکی درباری روی پوست گندمی فوق‌العاده می‌شینه و لب رو اصلاً خشک نمی‌کنه.', 'prod' => 'رژلب مخملی رُز شب', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ], 'tilt' => '-rotate-2 lg:-translate-y-2' ],
				[ 'author' => 'آزاده فرخ‌زاد', 'skin' => 'چرب · متوسط', 'quote' => 'جذب سرم هیالورونیک فوریه و زیر ضدآفتاب هیچ سنگینی یا برق اضافه‌ای نمی‌ذاره.', 'prod' => 'سرم هیالورونیک ۳بعدی', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ], 'tilt' => 'rotate-3 lg:translate-y-2' ],
				[ 'author' => 'باران توکلی', 'skin' => 'خشک · روشن', 'quote' => 'رژگونه هلویی شهد روی پوست حس طراوت میده و اصلاً پودری دیده نمیشه.', 'prod' => 'رژگونه کرمی مخملی', 'image' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ], 'tilt' => '-rotate-3 lg:-translate-y-1' ],
				[ 'author' => 'آناهیتا رفیعی', 'skin' => 'نرمال · روشن', 'quote' => 'شیشه عطر زعفران و رز مثل یک اثر هنریه و ماندگاریش تا چند روز می‌مونه.', 'prod' => 'ادو پرفیوم زعفران و رز', 'image' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ], 'tilt' => 'rotate-2 lg:translate-y-2' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'modern' );
		$reviews  = ! empty( $s['reviews'] ) && is_array( $s['reviews'] ) ? $s['reviews'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 py-10 text-[#17120F]">
			<div class="flex flex-wrap items-end justify-between gap-4 mb-8">
				<div>
					<p class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<span class="text-xs opacity-60"><?php echo esc_html( $s['subnote'] ); ?></span>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 py-3">
				<?php foreach ( $reviews as $rv ) :
					$img = ! empty( $rv['image']['url'] ) ? $rv['image']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
					?>
					<article class="bg-white border border-black/[0.08] rounded-[28px] p-5 flex flex-col justify-between gap-4 shadow-[0_18px_42px_-20px_rgba(23,18,15,0.2)] hover:shadow-xl transition-all duration-300 <?php echo esc_attr( $rv['tilt'] ?: '-rotate-2 lg:-translate-y-2' ); ?> hover:rotate-0 hover:translate-y-0">
						<div class="space-y-3">
							<div class="flex items-center justify-between">
								<span class="text-[#C82854]/60"><?php echo arka_svg_icon( 'quote', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
								<div class="flex items-center gap-0.5 text-[#E87358]">★★★★★</div>
							</div>
							<p class="text-xs sm:text-[13px] font-medium leading-relaxed text-[#17120F]/90">«<?php echo esc_html( $rv['quote'] ); ?>»</p>
						</div>
						<div class="space-y-3 pt-3 border-t border-black/[0.06]">
							<div class="text-[11px]">
								<span class="font-extrabold block"><?php echo esc_html( $rv['author'] ); ?></span>
								<span class="opacity-60">پوست <?php echo esc_html( $rv['skin'] ); ?></span>
							</div>
							<a href="<?php echo esc_url( $shop_url ); ?>" class="w-full flex items-center gap-2.5 p-2 rounded-2xl bg-[#F7F3EE] hover:bg-[#17120F] hover:text-white transition-colors text-right">
								<img src="<?php echo esc_url( $img ); ?>" alt="" class="w-10 h-10 rounded-xl object-cover shrink-0" />
								<div class="min-w-0 flex-1">
									<span class="block text-[11px] font-bold truncate"><?php echo esc_html( $rv['prod'] ); ?></span>
									<span class="block text-[10px] opacity-65">مشاهده محصول ←</span>
								</div>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Modern_Journal_Trust_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_modern_journal_trust'; }
	public function get_title(): string { return esc_html__( 'مجله زیبایی و نوار اعتماد مدرن', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-posts-ticker'; }
	public function get_categories(): array { return [ 'arka-studio-modern' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'j_sec', [ 'label' => esc_html__( 'مجله و نوار تضمین‌ها', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'مجله استودیو آرکا' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر مجله', 'type' => Controls_Manager::TEXT, 'default' => 'مجله و یادداشت‌های زیبایی' ] );
		$this->add_control( 'cta_text', [ 'label' => 'لینک سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'خواندن همه مقالات' ] );

		$art_rep = new Repeater();
		$art_rep->add_control( 'cat', [ 'label' => 'دسته و زمان مطالعه', 'type' => Controls_Manager::TEXT, 'default' => 'راهنمای رنگ و فاندیشن · ۴ دقیقه مطالعه' ] );
		$art_rep->add_control( 'title', [ 'label' => 'عنوان مقاله', 'type' => Controls_Manager::TEXT, 'default' => 'چطور آندرتون پوست را در ۶۰ ثانیه بدون خطا تشخیص دهیم؟' ] );
		$art_rep->add_control( 'desc', [ 'label' => 'چکیده', 'type' => Controls_Manager::TEXTAREA, 'default' => 'تفاوت رنگ سطح پوست و ته‌رنگ زیرین (سرد، خنثی، گرم).' ] );
		$art_rep->add_control( 'image', [ 'label' => 'تصویر کاور', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'articles', [
			'label'       => esc_html__( 'مقالات', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $art_rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'cat' => 'راهنمای رنگ و فاندیشن · ۴ دقیقه مطالعه', 'title' => 'چطور آندرتون پوست را در ۶۰ ثانیه بدون خطا تشخیص دهیم؟', 'desc' => 'تفاوت رنگ سطح پوست و ته‌رنگ زیرین (سرد، خنثی، گرم) و تاثیر آن در انتخاب کرم‌پودر و رژلب.', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'cat' => 'مراقبت از پوست · ۵ دقیقه مطالعه', 'title' => 'ترتیب طلایی لایه‌سازی مراقبت از پوست پیش از آرایش', 'desc' => 'چرا گاهی کرم‌پودر روی ضدآفتاب گلوله می‌شود و چطور با ۳ مرحله ساده ماندگاری آرایش را دو برابر کنیم.', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'cat' => 'دنیای عطر · ۶ دقیقه مطالعه', 'title' => 'از کاشان تا گرس: قصه زعفران، بهارنارنج و رز در عطرسازی مدرن', 'desc' => 'نگاهی به شیوه تقطیر سرد گلاب، عصاره‌گیری کلاله زعفران و ترکیب آن با کهربا و چوب صندل.', 'image' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
			],
		] );

		$tr_rep = new Repeater();
		$tr_rep->add_control( 'icon', [
			'label'   => 'آیکون',
			'type'    => Controls_Manager::SELECT,
			'default' => 'shield-check',
			'options' => [
				'shield-check' => 'سپر اصالت',
				'truck'        => 'ارسال سریع',
				'gift'         => 'بسته‌بندی هدیه',
				'rotate-ccw'   => 'مرجوعی آسان',
				'check-circle' => 'پرداخت مطمئن',
			],
		] );
		$tr_rep->add_control( 'title', [ 'label' => 'تیتر تضمین', 'type' => Controls_Manager::TEXT, 'default' => 'اصالت تضمین‌شده' ] );
		$tr_rep->add_control( 'sub', [ 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => 'بارکد و سری ساخت معتبر' ] );
		$this->add_control( 'trust_items', [
			'label'       => esc_html__( 'آیتم‌های تضمین پایین', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $tr_rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'icon' => 'shield-check', 'title' => 'اصالت تضمین‌شده', 'sub' => 'بارکد و سری ساخت معتبر' ],
				[ 'icon' => 'truck', 'title' => 'ارسال سریع', 'sub' => 'همان روز در تهران' ],
				[ 'icon' => 'gift', 'title' => 'بسته‌بندی هدیه', 'sub' => 'همراه کارت اختصاصی' ],
				[ 'icon' => 'rotate-ccw', 'title' => 'مرجوعی ۷ روزه', 'sub' => 'در صورت پلمب کالا' ],
				[ 'icon' => 'check-circle', 'title' => 'پرداخت درب منزل', 'sub' => 'تهران و کرج' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$about_url = arka_get_demo_page_url( 'about', 'modern' );
		$articles  = ! empty( $s['articles'] ) && is_array( $s['articles'] ) ? $s['articles'] : [];
		$trust     = ! empty( $s['trust_items'] ) && is_array( $s['trust_items'] ) ? $s['trust_items'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-10 py-10 space-y-14 text-[#17120F]">
			<div>
				<div class="flex items-end justify-between mb-7">
					<div>
						<p class="text-xs font-bold text-[#C82854]"><?php echo esc_html( $s['kicker'] ); ?></p>
						<h2 class="text-2xl sm:text-3xl font-black tracking-tight mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
					</div>
					<a href="<?php echo esc_url( $about_url ); ?>" class="text-xs font-bold underline underline-offset-4 hover:text-[#C82854]"><?php echo esc_html( $s['cta_text'] ); ?></a>
				</div>
				<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
					<?php foreach ( $articles as $idx => $art ) :
						$img = ! empty( $art['image']['url'] ) ? $art['image']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
						?>
						<article class="group bg-white border border-black/[0.08] rounded-[30px] overflow-hidden hover:shadow-xl transition-all duration-300 <?php echo 1 === $idx ? 'md:-translate-y-2' : ''; ?>">
							<div class="aspect-[16/10] overflow-hidden">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
							</div>
							<div class="p-5 space-y-2">
								<p class="text-[11px] opacity-55"><?php echo esc_html( $art['cat'] ); ?></p>
								<h3 class="text-base font-extrabold leading-snug group-hover:text-[#C82854] transition-colors"><?php echo esc_html( $art['title'] ); ?></h3>
								<p class="text-xs opacity-70 line-clamp-2"><?php echo esc_html( $art['desc'] ); ?></p>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>

			<div class="bg-white border border-black/[0.08] rounded-[36px] p-6 sm:p-8 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-5 text-center shadow-sm">
				<?php foreach ( $trust as $tr ) : ?>
					<div class="flex flex-col items-center gap-2">
						<div class="w-11 h-11 rounded-2xl bg-[#FDF1F4] flex items-center justify-center text-[#C82854]">
							<?php echo arka_svg_icon( $tr['icon'] ?: 'shield-check', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</div>
						<span class="text-xs font-extrabold"><?php echo esc_html( $tr['title'] ); ?></span>
						<span class="text-[11px] opacity-60"><?php echo esc_html( $tr['sub'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
