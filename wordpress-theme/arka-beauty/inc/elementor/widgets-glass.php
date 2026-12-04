<?php
/**
 * Demo 3: Liquid Glass Studio Widgets inside «آرکا استودیو · دموی ۳ (لیکویید گلس)»
 * Exact 1:1 visual parity with GlassHomePage.tsx + granular Repeaters & nested Hero widgets.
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

class Glass_Top_Stories_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_top_stories'; }
	public function get_title(): string { return esc_html__( 'تئاتر استوری لیکویید گلس بالای صفحه', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-play'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_story', [ 'label' => esc_html__( 'تنظیمات و آیتم‌های استوری شیشه‌ای', 'arka-beauty' ) ] );
		$this->add_control( 'title', [
			'label'   => 'تیتر بخش استوری',
			'type'    => Controls_Manager::TEXT,
			'default' => 'استوری‌های کریستال آکوا',
		] );
		$this->add_control( 'subtitle', [
			'label'   => 'توضیح زیرتیتر',
			'type'    => Controls_Manager::TEXT,
			'default' => 'برش‌های کوتاه و واقعی از بافت، شید و درخشش پوست شیشه‌ای',
		] );
		$this->add_control( 'cta_text', [
			'label'   => 'متن دکمه پخش بالای بخش',
			'type'    => Controls_Manager::TEXT,
			'default' => 'پخش استوری‌ها',
		] );

		$rep = new Repeater();
		$rep->add_control( 'title', [ 'label' => 'عنوان استوری', 'type' => Controls_Manager::TEXT, 'default' => 'رنگ‌های پاییزی' ] );
		$rep->add_control( 'subtitle', [ 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => 'آموزش میکاپ لب' ] );
		$rep->add_control( 'slides_count', [ 'label' => 'برچسب تعداد اسلاید', 'type' => Controls_Manager::TEXT, 'default' => '۲ اسلاید' ] );
		$rep->add_control( 'segments', [ 'label' => 'تعداد خطوط پیشرفت بالای کارت', 'type' => Controls_Manager::NUMBER, 'default' => 2, 'min' => 1, 'max' => 5 ] );
		$rep->add_control( 'caption', [ 'label' => 'متن توضیحات داخل مودال استوری', 'type' => Controls_Manager::TEXTAREA, 'default' => 'تست رنگ زرشکی درباری روی پوست گندمی روشن زیر نور طبیعی استودیو.' ] );
		$rep->add_control( 'ring_color', [ 'label' => 'رنگ حلقه نوری', 'type' => Controls_Manager::COLOR, 'default' => '#FF3D6E' ] );
		$rep->add_control( 'image', [
			'label'   => 'تصویر استوری',
			'type'    => Controls_Manager::MEDIA,
			'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
		] );

		$this->add_control( 'stories', [
			'label'       => esc_html__( 'لیست کپسول‌های استوری', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[
					'title'        => 'رنگ‌های پاییزی',
					'subtitle'     => 'آموزش میکاپ لب',
					'slides_count' => '۲ اسلاید',
					'segments'     => 2,
					'caption'      => 'تست رنگ زرشکی درباری روی پوست گندمی روشن زیر نور طبیعی روز.',
					'ring_color'   => '#FF3D6E',
					'image'        => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
				],
				[
					'title'        => 'پوست شیشه‌ای',
					'subtitle'     => 'روتین آبرسان',
					'slides_count' => '۲ اسلاید',
					'segments'     => 2,
					'caption'      => 'لایه‌سازی ۳ مرحله‌ای هیالورونیک اسید، کرم سرامید و ضدآفتاب فلوئید.',
					'ring_color'   => '#3FBAB4',
					'image'        => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ],
				],
				[
					'title'        => 'پشت صحنه عطر',
					'subtitle'     => 'از گل تا شیشه',
					'slides_count' => '۲ اسلاید',
					'segments'     => 2,
					'caption'      => 'عصاره‌گیری رز محمدی کاشان و زعفران برای کلکسیون امضای دِل‌کُور.',
					'ring_color'   => '#B8923F',
					'image'        => [ 'url' => arka_theme_img( 'classic_maison_hero_1796322817630.jpg' ) ],
				],
				[
					'title'        => 'رژگونه کرمی',
					'subtitle'     => 'ترند فصل',
					'slides_count' => '۱ اسلاید',
					'segments'     => 1,
					'caption'      => 'پخش یکنواخت هلویی شهد با گرمای انگشت بدون جابه‌جایی کرم‌پودر.',
					'ring_color'   => '#FFA478',
					'image'        => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ],
				],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$stories = ! empty( $s['stories'] ) && is_array( $s['stories'] ) ? $s['stories'] : [
			[ 'title' => 'رنگ‌های پاییزی', 'subtitle' => 'آموزش میکاپ لب', 'slides_count' => '۲ اسلاید', 'segments' => 2, 'caption' => 'تست رنگ زرشکی درباری روی پوست گندمی روشن.', 'ring_color' => '#FF3D6E', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
			[ 'title' => 'پوست شیشه‌ای', 'subtitle' => 'روتین آبرسان', 'slides_count' => '۲ اسلاید', 'segments' => 2, 'caption' => 'لایه‌سازی ۳ مرحله‌ای هیالورونیک و ضدآفتاب فلوئید.', 'ring_color' => '#3FBAB4', 'image' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
			[ 'title' => 'پشت صحنه عطر', 'subtitle' => 'از گل تا شیشه', 'slides_count' => '۲ اسلاید', 'segments' => 2, 'caption' => 'عصاره‌گیری رز محمدی کاشان و زعفران.', 'ring_color' => '#B8923F', 'image' => [ 'url' => arka_theme_img( 'classic_maison_hero_1796322817630.jpg' ) ] ],
			[ 'title' => 'رژگونه کرمی', 'subtitle' => 'ترند فصل', 'slides_count' => '۱ اسلاید', 'segments' => 1, 'caption' => 'پخش یکنواخت هلویی شهد روی گونه.', 'ring_color' => '#FFA478', 'image' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ],
		];
		$first     = $stories[0];
		$first_img = ! empty( $first['image']['url'] ) ? $first['image']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
		?>
		<section class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-5 pb-1 text-[#0B1218]">
			<div class="js-gls-story-stage relative rounded-[28px] p-3.5 sm:p-4 overflow-hidden bg-gradient-to-br from-[#E4F6F6] via-[#F5F9FC] to-[#EFE8FC] border border-white/95 shadow-[0_22px_55px_-26px_rgba(11,18,24,0.16)]">
				<div aria-hidden="true" class="js-gls-story-aura pointer-events-none absolute inset-0 transition-opacity duration-300" style="background: radial-gradient(520px circle at 50% 35%, rgba(255,255,255,0.9), rgba(140,224,220,0.22) 40%, transparent 72%);"></div>
				<div aria-hidden="true" class="pointer-events-none absolute -top-16 right-16 w-56 h-56 rounded-full opacity-50 blur-3xl" style="background: radial-gradient(circle, #8CE0DC 0%, transparent 70%);"></div>
				<div aria-hidden="true" class="pointer-events-none absolute -bottom-16 left-16 w-56 h-56 rounded-full opacity-40 blur-3xl" style="background: radial-gradient(circle, #C9A7FF 0%, transparent 70%);"></div>

				<div class="relative z-10 flex flex-wrap items-center justify-between gap-2.5 mb-3.5 px-1">
					<div class="flex items-center gap-2.5">
						<span class="w-8 h-8 rounded-xl aqua-glass flex items-center justify-center text-[#1D7E7A] shadow-sm">
							<?php echo arka_svg_icon( 'sparkles', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<div>
							<h2 class="text-xs sm:text-sm font-black text-[#0B1218]"><?php echo esc_html( $s['title'] ?: 'استوری‌های کریستال آکوا' ); ?></h2>
							<?php if ( ! empty( $s['subtitle'] ) ) : ?>
								<p class="text-[10.5px] text-[#0B1218]/65"><?php echo esc_html( $s['subtitle'] ); ?></p>
							<?php endif; ?>
						</div>
					</div>

					<button type="button" class="js-arka-open-story h-8 px-3.5 rounded-full bg-[#0B1218] hover:bg-[#1D7E7A] text-white text-[11px] font-bold transition-colors flex items-center gap-1.5 shadow-sm" data-story-title="<?php echo esc_attr( $first['title'] ); ?>" data-story-subtitle="<?php echo esc_attr( $first['caption'] ?: $first['subtitle'] ); ?>" data-story-img="<?php echo esc_url( $first_img ); ?>">
						<?php echo arka_svg_icon( 'play', 'w-3 h-3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $s['cta_text'] ?: 'پخش استوری‌ها' ); ?></span>
					</button>
				</div>

				<div class="relative z-10 w-fit max-w-full mx-auto flex items-center gap-3 overflow-x-auto no-scrollbar snap-x snap-mandatory pb-1">
					<?php foreach ( $stories as $idx => $st ) :
						$img      = ! empty( $st['image']['url'] ) ? $st['image']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
						$ring     = ! empty( $st['ring_color'] ) ? $st['ring_color'] : '#3FBAB4';
						$segments = max( 1, min( 5, (int) ( $st['segments'] ?? 2 ) ) );
						$num_fa   = str_pad( function_exists( 'arka_fa_num' ) ? arka_fa_num( (string) ( $idx + 1 ) ) : (string) ( $idx + 1 ), 2, '۰', STR_PAD_LEFT );
						?>
						<button
							type="button"
							class="js-arka-open-story group relative w-[168px] sm:w-[205px] shrink-0 snap-start rounded-[24px] p-[1.5px] bg-gradient-to-br from-white via-[#8CE0DC]/65 to-[#C9A7FF]/60 shadow-[0_14px_32px_-16px_rgba(11,18,24,0.26)] hover:shadow-[0_22px_45px_-16px_rgba(45,154,149,0.42)] hover:-translate-y-1 transition-all duration-500 text-right"
							data-story-title="<?php echo esc_attr( $st['title'] ); ?>"
							data-story-subtitle="<?php echo esc_attr( $st['caption'] ?: $st['subtitle'] ); ?>"
							data-story-img="<?php echo esc_url( $img ); ?>"
						>
							<div class="relative h-[190px] sm:h-[210px] w-full rounded-[22px] overflow-hidden bg-[#0B1218] p-2.5 flex flex-col justify-between">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $st['title'] ); ?>" class="absolute inset-0 w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-700" />
								<div aria-hidden="true" class="absolute inset-0 bg-gradient-to-t from-[#0B1218]/88 via-[#0B1218]/18 to-[#0B1218]/35"></div>
								<div aria-hidden="true" class="pointer-events-none absolute -top-10 -right-10 w-32 h-32 rounded-full opacity-40 group-hover:opacity-75 transition-opacity duration-500" style="background: radial-gradient(circle, rgba(255,255,255,0.72) 0%, transparent 70%);"></div>

								<div class="relative z-10 space-y-2 w-full">
									<div class="flex items-center gap-1">
										<?php for ( $seg = 0; $seg < $segments; $seg++ ) : ?>
											<span class="h-[3px] flex-1 rounded-full transition-all duration-300 <?php echo 0 === $seg ? 'bg-white shadow-[0_0_8px_rgba(255,255,255,0.85)]' : 'bg-white/35 group-hover:bg-white/65'; ?>"></span>
										<?php endfor; ?>
									</div>
									<div class="flex items-center justify-between gap-2">
										<span class="font-latin-sans text-[10px] font-bold tracking-widest text-white/85 tabular-nums"><?php echo esc_html( $num_fa ); ?></span>
										<span class="w-7 h-7 rounded-full aqua-glass flex items-center justify-center text-[#0B1218] group-hover:bg-[#8CE0DC] group-hover:scale-110 transition-all duration-300 shadow-sm">
											<?php echo arka_svg_icon( 'play', 'w-3 h-3' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
										</span>
									</div>
								</div>

								<div class="relative z-10 aqua-glass rounded-[16px] p-2 text-[#0B1218] flex items-center gap-2 group-hover:border-white transition-colors">
									<div class="w-8 h-8 rounded-full p-[2px] shrink-0 shadow-sm" style="background: conic-gradient(from 0deg, <?php echo esc_attr( $ring ); ?>, #8CE0DC, #C9A7FF, <?php echo esc_attr( $ring ); ?>);">
										<div class="w-full h-full rounded-full overflow-hidden border-[1.5px] border-white bg-white">
											<img src="<?php echo esc_url( $img ); ?>" alt="" class="w-full h-full object-cover" />
										</div>
									</div>
									<div class="min-w-0 flex-1">
										<h3 class="text-[11px] sm:text-xs font-black truncate group-hover:text-[#1D7E7A] transition-colors"><?php echo esc_html( $st['title'] ); ?></h3>
										<p class="text-[9.5px] text-[#0B1218]/70 truncate mt-0.5"><?php echo esc_html( $st['subtitle'] ); ?> · <?php echo esc_html( $st['slides_count'] ); ?></p>
									</div>
									<?php echo arka_svg_icon( 'arrow-left', 'w-3 h-3 shrink-0 opacity-60' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								</div>
							</div>
						</button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}

/**
 * Modular Widget 3A (Nested Column): Liquid Glass Hero Copy + Mood Buttons.
 */
class Glass_Hero_Copy_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_hero_copy'; }
	public function get_title(): string { return esc_html__( 'هیرو آکوا — ستون متن و مودها (تودرتو)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-heading'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_hero_copy', [ 'label' => esc_html__( 'محتوای ستون متن هیرو', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'تلاقی شفافیت آب و طراحی مینیمال' ] );
		$this->add_control( 'headline_light', [ 'label' => 'بخش سبک تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'شفافیتِ هوشمند،' ] );
		$this->add_control( 'headline_bold', [ 'label' => 'بخش بولد تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'درخششِ پوستِ زنده' ] );
		$this->add_control( 'subheadline', [
			'label'   => 'توضیح زیرتیتر',
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'سرم‌های سبک هیالورونیک و رنگ‌های شفاف که جای سنگینی آرایش، رطوبت و لطافت طبیعی پوست را برجسته می‌کنند.',
		] );
		$this->add_control( 'cta_primary', [ 'label' => 'دکمه اصلی', 'type' => Controls_Manager::TEXT, 'default' => 'کاوش محصولات' ] );
		$this->add_control( 'cta_secondary', [ 'label' => 'دکمه دوم', 'type' => Controls_Manager::TEXT, 'default' => 'قطره رنگ‌یاب' ] );

		$rep = new Repeater();
		$rep->add_control( 'label', [ 'label' => 'نام مود', 'type' => Controls_Manager::TEXT, 'default' => 'آکوا نعنایی' ] );
		$rep->add_control( 'accent', [ 'label' => 'رنگ شاخص', 'type' => Controls_Manager::COLOR, 'default' => '#2D9A95' ] );
		$rep->add_control( 'scene', [ 'label' => 'تصویر پس‌زمینه', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ] );
		$this->add_control( 'moods', [
			'label'       => esc_html__( 'دکمه‌های مود نوری', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ label }}}',
			'default'     => [
				[ 'label' => 'آکوا نعنایی', 'accent' => '#2D9A95', 'scene' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'label' => 'هلویی مرجانی', 'accent' => '#E06E4B', 'scene' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ],
				[ 'label' => 'ارکیده شفاف', 'accent' => '#7D54C7', 'scene' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'label' => 'شامپاین مرواریدی', 'accent' => '#B08944', 'scene' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'glass' );
		$quiz_url = arka_get_demo_page_url( 'quiz', 'glass' );
		$moods    = ! empty( $s['moods'] ) && is_array( $s['moods'] ) ? $s['moods'] : [
			[ 'label' => 'آکوا نعنایی', 'accent' => '#2D9A95', 'scene' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
			[ 'label' => 'هلویی مرجانی', 'accent' => '#E06E4B', 'scene' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ],
			[ 'label' => 'ارکیده شفاف', 'accent' => '#7D54C7', 'scene' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
			[ 'label' => 'شامپاین مرواریدی', 'accent' => '#B08944', 'scene' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
		];
		?>
		<div class="space-y-5 text-right text-white">
			<div class="flex flex-wrap items-center gap-2 text-xs font-medium text-white/80">
				<span class="text-[#8CE0DC]"><?php echo arka_svg_icon( 'droplets', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span><?php echo esc_html( $s['kicker'] ); ?></span>
				<span>·</span>
				<span class="js-gls-mood-label" style="color: <?php echo esc_attr( $moods[0]['accent'] ?? '#2D9A95' ); ?>;"><?php echo esc_html( $moods[0]['label'] ); ?></span>
			</div>

			<h1 class="text-3xl sm:text-5xl lg:text-[3.4rem] font-extralight leading-[1.18] text-balance text-white">
				<?php echo esc_html( $s['headline_light'] ); ?> <span class="font-extrabold"><?php echo esc_html( $s['headline_bold'] ); ?></span>
			</h1>

			<p class="text-sm sm:text-base text-white/80 leading-relaxed max-w-lg"><?php echo esc_html( $s['subheadline'] ); ?></p>

			<div class="flex flex-wrap items-center gap-2 pt-1">
				<?php foreach ( $moods as $idx => $m ) :
					$scene = ! empty( $m['scene']['url'] ) ? $m['scene']['url'] : arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' );
					?>
					<button type="button" class="js-arka-gls-mood h-9 px-3.5 rounded-full text-xs font-semibold transition-all border <?php echo 0 === $idx ? 'bg-white text-[#0B1218] border-white' : 'bg-white/10 text-white border-white/25 hover:bg-white/20'; ?>" data-label="<?php echo esc_attr( $m['label'] ); ?>" data-accent="<?php echo esc_attr( $m['accent'] ); ?>" data-scene="<?php echo esc_url( $scene ); ?>">
						<?php echo esc_html( $m['label'] ); ?>
					</button>
				<?php endforeach; ?>
			</div>

			<div class="flex flex-wrap gap-3 pt-2">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="h-12 px-7 rounded-full bg-white text-[#0B1218] hover:bg-[#8CE0DC] text-sm font-bold flex items-center gap-2 transition-colors">
					<span><?php echo esc_html( $s['cta_primary'] ); ?></span>
					<?php echo arka_svg_icon( 'arrow-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
				<a href="<?php echo esc_url( $quiz_url ); ?>" class="h-12 px-6 rounded-full border border-white/35 hover:bg-white/15 text-white text-sm font-semibold flex items-center gap-2 transition-colors">
					<span class="text-[#8CE0DC]"><?php echo arka_svg_icon( 'sparkles', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span><?php echo esc_html( $s['cta_secondary'] ); ?></span>
				</a>
			</div>
		</div>
		<?php
	}
}

/**
 * Modular Widget 3B (Nested Column): Interactive Liquid Glass Refraction Lens Capsule Trio.
 */
class Glass_Hero_Capsule_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_hero_capsule'; }
	public function get_title(): string { return esc_html__( 'هیرو آکوا — ستون کپسول عدسی شیشه‌ای (تودرتو)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-inner-section'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_cap_sec', [ 'label' => esc_html__( 'کپسول عدسی سه‌گانه', 'arka-beauty' ) ] );
		$this->add_control( 'capsule_title', [ 'label' => 'عنوان بالایی کپسول', 'type' => Controls_Manager::TEXT, 'default' => 'عدسی سه‌گانه درخشش شیشه‌ای' ] );
		$this->add_control( 'blur_label', [ 'label' => 'برچسب اسلایدر', 'type' => Controls_Manager::TEXT, 'default' => 'وضوح عدسی' ] );
		$this->add_control( 'default_blur', [ 'label' => 'میزان محوی پیش‌فرض', 'type' => Controls_Manager::NUMBER, 'default' => 85, 'min' => 25, 'max' => 100 ] );
		$this->add_control( 'footer_label', [ 'label' => 'متن پایین کپسول', 'type' => Controls_Manager::TEXT, 'default' => 'ست روزانه پوست شیشه‌ای' ] );
		$this->add_control( 'footer_btn', [ 'label' => 'متن دکمه افزودن', 'type' => Controls_Manager::TEXT, 'default' => '+ افزودن هر سه' ] );

		$rep = new Repeater();
		$rep->add_control( 'title', [ 'label' => 'نام محصول', 'type' => Controls_Manager::TEXT, 'default' => 'سرم آبرسان' ] );
		$rep->add_control( 'elevated', [ 'label' => 'برآمده در مرکز', 'type' => Controls_Manager::SWITCHER, 'default' => '' ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ] );
		$this->add_control( 'trio_items', [
			'label'       => esc_html__( 'آیتم‌های داخل عدسی', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'سرم آبرسان', 'elevated' => '', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'title' => 'هایلایتر مرواریدی', 'elevated' => 'yes', 'image' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'title' => 'لیپ‌گلاس پپتیدی', 'elevated' => '', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'glass' );
		$wc_all   = arka_query_wc_products( 3, '', false, 'glass' );
		$ids_str  = ! empty( $wc_all ) ? implode( ',', array_map( static fn( $p ) => $p->get_id(), $wc_all ) ) : '';
		$trio     = ! empty( $s['trio_items'] ) && is_array( $s['trio_items'] ) ? $s['trio_items'] : [
			[ 'title' => 'سرم آبرسان', 'elevated' => '', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
			[ 'title' => 'هایلایتر مرواریدی', 'elevated' => 'yes', 'image' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
			[ 'title' => 'لیپ‌گلاس پپتیدی', 'elevated' => '', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
		];
		$blur_val = (int) ( $s['default_blur'] ?? 85 );
		$px_blur  = round( ( $blur_val / 100 ) * 24 );
		?>
		<div class="flex items-center justify-center">
			<div class="aqua-glass js-arka-glass-capsule rounded-[38px] p-6 sm:p-7 w-full max-w-lg relative overflow-hidden text-[#0B1218]" style="backdrop-filter: blur(<?php echo esc_attr( (string) $px_blur ); ?>px) saturate(165%);">
				<div class="pointer-events-none absolute inset-1 rounded-[34px] border border-white/65 aqua-glass-refract"></div>
				<div class="js-gls-spot-glow pointer-events-none absolute inset-0" style="background: radial-gradient(280px circle at 50% 40%, rgba(255,255,255,0.62), transparent 70%);"></div>

				<div class="relative z-10 flex items-center justify-between text-[11px] font-semibold mb-4">
					<span><?php echo esc_html( $s['capsule_title'] ); ?></span>
					<div class="flex items-center gap-2">
						<span class="opacity-70"><?php echo esc_html( $s['blur_label'] ); ?></span>
						<input type="range" min="25" max="100" value="<?php echo esc_attr( (string) $blur_val ); ?>" class="js-arka-blur-range w-20 accent-[#0B1218]" aria-label="تنظیم شفافیت عدسی شیشه‌ای" />
					</div>
				</div>

				<div class="relative z-10 grid grid-cols-3 gap-3 items-end">
					<?php foreach ( $trio as $t ) :
						$img  = ! empty( $t['image']['url'] ) ? $t['image']['url'] : arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' );
						$elev = ( 'yes' === ( $t['elevated'] ?? '' ) ) ? '-translate-y-2.5' : '';
						?>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="group text-center space-y-2 p-3 rounded-2xl bg-white/85 hover:bg-white transition-all shadow-sm <?php echo esc_attr( $elev ); ?>">
							<div class="aspect-square rounded-xl overflow-hidden bg-[#F6F8FA]">
								<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $t['title'] ); ?>" class="w-full h-full object-cover" />
							</div>
							<span class="block text-[11px] font-bold truncate"><?php echo esc_html( $t['title'] ); ?></span>
						</a>
					<?php endforeach; ?>
				</div>

				<div class="relative z-10 mt-4 pt-3 border-t border-white/70 flex items-center justify-between text-xs">
					<span class="font-semibold"><?php echo esc_html( $s['footer_label'] ); ?></span>
					<button type="button" class="js-arka-add-bundle h-8 px-3.5 rounded-full bg-[#0B1218] text-white text-[11px] font-bold hover:bg-[#2D9A95] transition-colors" data-product-ids="<?php echo esc_attr( $ids_str ); ?>"><?php echo esc_html( $s['footer_btn'] ); ?></button>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * Combined Full Glass Hero Widget (also keeps Repeaters editable if dragged standalone).
 */
class Glass_Hero_Lens_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_hero_lens'; }
	public function get_title(): string { return esc_html__( 'هیرو کامل عدسی شکست نور لیکویید گلس (دوتایی)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-banner'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_hero', [ 'label' => esc_html__( 'محتوای هیرو شیشه‌ای', 'arka-beauty' ) ] );
		$this->add_control( 'headline', [ 'label' => 'تیتر اصلی', 'type' => Controls_Manager::TEXTAREA, 'default' => 'شفافیتِ هوشمند، درخششِ پوستِ زنده' ] );
		$this->add_control( 'subheadline', [ 'label' => 'توضیح', 'type' => Controls_Manager::TEXTAREA, 'default' => 'سرم‌های سبک هیالورونیک و رنگ‌های شفاف که جای سنگینی آرایش، رطوبت و لطافت طبیعی پوست را برجسته می‌کنند.' ] );
		$this->add_control( 'bg_image', [ 'label' => 'تصویر پس‌زمینه', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s      = $this->get_settings_for_display();
		$bg_img = ! empty( $s['bg_image']['url'] ) ? $s['bg_image']['url'] : arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' );
		$copy   = new Glass_Hero_Copy_Widget();
		$cap    = new Glass_Hero_Capsule_Widget();
		?>
		<section class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 pt-4 pb-10">
			<div class="js-arka-glass-stage relative rounded-[36px] overflow-hidden min-h-[560px] flex items-center bg-[#0B1218] text-white shadow-2xl">
				<img src="<?php echo esc_url( $bg_img ); ?>" alt="" class="js-gls-hero-bg absolute inset-0 w-full h-full object-cover opacity-80 transition-all duration-700" />
				<div class="absolute inset-0" style="background: linear-gradient(90deg, rgba(11,18,24,0.35) 0%, rgba(11,18,24,0.84) 100%);"></div>
				<div class="relative z-10 w-full p-6 sm:p-10 lg:p-14 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
					<div class="lg:col-span-6"><?php $copy->render(); ?></div>
					<div class="lg:col-span-6"><?php $cap->render(); ?></div>
				</div>
			</div>
		</section>
		<?php
	}
}

class Glass_Category_Tiles_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_category_tiles'; }
	public function get_title(): string { return esc_html__( 'لوک‌بوک دسته‌بندی شیشه‌ای و تگ‌ها', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-gallery-grid'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_cat', [ 'label' => esc_html__( 'کارت‌ها و تگ‌های دسته‌بندی', 'arka-beauty' ) ] );
		$rep = new Repeater();
		$rep->add_control( 'title', [ 'label' => 'نام دسته‌بندی', 'type' => Controls_Manager::TEXT, 'default' => 'مراقبت از پوست' ] );
		$rep->add_control( 'count', [ 'label' => 'تعداد محصول', 'type' => Controls_Manager::TEXT, 'default' => '۵ محصول' ] );
		$rep->add_control( 'sub', [ 'label' => 'زیرتوضیح', 'type' => Controls_Manager::TEXT, 'default' => 'سرم، سرامید و ضدآفتاب' ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ] );
		$rep->add_control( 'url', [ 'label' => 'لینک دلخواه', 'type' => Controls_Manager::URL, 'default' => [ 'url' => '' ] ] );
		$this->add_control( 'cards', [
			'label'       => esc_html__( 'کارت‌های دسته‌بندی', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'مراقبت از پوست', 'count' => '۵ محصول', 'sub' => 'سرم، سرامید و ضدآفتاب', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'title' => 'لب', 'count' => '۵ محصول', 'sub' => 'لیپ‌گلاس و رژلب مخملی', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'title' => 'صورت', 'count' => '۶ محصول', 'sub' => 'کرم‌پودر سرمی و رژگونه', 'image' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ] ],
				[ 'title' => 'عطر', 'count' => '۴ محصول', 'sub' => 'ادوپرفیوم‌های گیاهی', 'image' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
			],
		] );

		$this->add_control( 'show_pills', [ 'label' => 'نمایش ردیف تگ‌های پایین', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$pills_rep = new Repeater();
		$pills_rep->add_control( 'label', [ 'label' => 'عنوان تگ', 'type' => Controls_Manager::TEXT, 'default' => 'لب' ] );
		$this->add_control( 'pills', [
			'label'       => esc_html__( 'تگ‌های سریع دسته‌بندی', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $pills_rep->get_controls(),
			'title_field' => '{{{ label }}}',
			'default'     => [
				[ 'label' => 'لب' ], [ 'label' => 'چشم' ], [ 'label' => 'صورت' ], [ 'label' => 'مراقبت از پوست' ],
				[ 'label' => 'عطر' ], [ 'label' => 'ناخن' ], [ 'label' => 'ابزار و براش' ], [ 'label' => 'ست‌های هدیه' ],
			],
			'condition'   => [ 'show_pills' => 'yes' ],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'glass' );
		$cats     = ! empty( $s['cards'] ) && is_array( $s['cards'] ) ? $s['cards'] : [
			[ 'title' => 'مراقبت از پوست', 'count' => '۵ محصول', 'sub' => 'سرم، سرامید و ضدآفتاب', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
			[ 'title' => 'لب', 'count' => '۵ محصول', 'sub' => 'لیپ‌گلاس و رژلب مخملی', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
			[ 'title' => 'صورت', 'count' => '۶ محصول', 'sub' => 'کرم‌پودر سرمی و رژگونه', 'image' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ] ],
			[ 'title' => 'عطر', 'count' => '۴ محصول', 'sub' => 'ادوپرفیوم‌های گیاهی', 'image' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
		];
		$pills = ! empty( $s['pills'] ) && is_array( $s['pills'] ) ? $s['pills'] : [
			[ 'label' => 'لب' ], [ 'label' => 'چشم' ], [ 'label' => 'صورت' ], [ 'label' => 'مراقبت از پوست' ],
			[ 'label' => 'عطر' ], [ 'label' => 'ناخن' ], [ 'label' => 'ابزار و براش' ], [ 'label' => 'ست‌های هدیه' ],
		];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-6 space-y-8">
			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
				<?php foreach ( $cats as $c ) :
					$img  = ! empty( $c['image']['url'] ) ? $c['image']['url'] : arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' );
					$href = ! empty( $c['url']['url'] ) ? $c['url']['url'] : add_query_arg( 'cat', $c['title'] ?? '', $shop_url );
					?>
					<a href="<?php echo esc_url( $href ); ?>" class="group relative aspect-[4/3.8] rounded-[28px] overflow-hidden text-right bg-[#0B1218] shadow-sm hover:-translate-y-1 transition-all duration-300">
						<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $c['title'] ); ?>" class="w-full h-full object-cover opacity-85 group-hover:scale-105 transition-transform duration-700" />
						<div class="absolute inset-0 bg-gradient-to-t from-[#0B1218]/70 via-transparent to-transparent"></div>
						<div class="aqua-glass absolute bottom-3 inset-x-3 rounded-2xl p-3.5 text-[#0B1218]">
							<div class="flex items-center justify-between">
								<h3 class="text-base font-extrabold"><?php echo esc_html( $c['title'] ); ?></h3>
								<span class="text-[11px] font-bold opacity-75 tabular-nums"><?php echo esc_html( $c['count'] ); ?></span>
							</div>
							<p class="text-[11px] opacity-75 line-clamp-1 mt-0.5"><?php echo esc_html( $c['sub'] ); ?></p>
						</div>
					</a>
				<?php endforeach; ?>
			</div>

			<?php if ( 'yes' === ( $s['show_pills'] ?? 'yes' ) ) : ?>
				<div class="flex flex-wrap gap-2 justify-center">
					<?php foreach ( $pills as $pill ) :
						$pill_label = is_array( $pill ) ? ( $pill['label'] ?? '' ) : (string) $pill;
						$pill_url   = add_query_arg( 'cat', $pill_label, $shop_url );
						?>
						<a href="<?php echo esc_url( $pill_url ); ?>" class="bg-white border border-[#0B1218]/[0.08] hover:border-[#0B1218] hover:bg-[#0B1218] hover:text-white rounded-full px-5 py-2 text-xs font-semibold transition-colors text-[#0B1218]"><?php echo esc_html( $pill_label ); ?></a>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</section>
		<?php
	}
}

class Glass_Hydration_Kits_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_hydration_kits'; }
	public function get_title(): string { return esc_html__( 'ست‌های ۳ عددی پوست شیشه‌ای آکوا', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-gift'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_kits', [ 'label' => esc_html__( 'ست‌های آبرسانی', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => 'پکیج‌های هماهنگ با تخفیف ویژه' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر بخش', 'type' => Controls_Manager::TEXT, 'default' => 'ست‌های پوست شیشه‌ای و آبرسانی' ] );
		$this->add_control( 'cta_text', [ 'label' => 'لینک سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'روتین‌ساز اختصاصی آکوا ←' ] );

		$rep = new Repeater();
		$rep->add_control( 'title', [ 'label' => 'عنوان ست', 'type' => Controls_Manager::TEXT, 'default' => 'ست پایه پوست شیشه‌ای' ] );
		$rep->add_control( 'desc', [ 'label' => 'توضیح محصولات', 'type' => Controls_Manager::TEXTAREA, 'default' => 'سرم هیالورونیک ۳بعدی + کرم سرامید ابری + ضدآفتاب فلوئید نامرئی' ] );
		$rep->add_control( 'badge', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'پکیج رطوبت کامل' ] );
		$rep->add_control( 'off', [ 'label' => 'برچسب تخفیف', 'type' => Controls_Manager::TEXT, 'default' => '٪۱۵' ] );
		$rep->add_control( 'accent', [ 'label' => 'رنگ برچسب', 'type' => Controls_Manager::COLOR, 'default' => '#2D9A95' ] );
		$rep->add_control( 'raw_price', [ 'label' => 'قیمت قبل تخفیف (تومان)', 'type' => Controls_Manager::NUMBER, 'default' => 3300000 ] );
		$rep->add_control( 'price', [ 'label' => 'قیمت ست (تومان)', 'type' => Controls_Manager::NUMBER, 'default' => 2805000 ] );
		$rep->add_control( 'img1', [ 'label' => 'تصویر ۱', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ] );
		$rep->add_control( 'img2', [ 'label' => 'تصویر ۲', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ] ] );
		$rep->add_control( 'img3', [ 'label' => 'تصویر ۳', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ] );

		$this->add_control( 'kits', [
			'label'       => esc_html__( 'کارت‌های ست‌های ۳ عددی', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[
					'title' => 'ست پایه پوست شیشه‌ای', 'desc' => 'سرم هیالورونیک ۳بعدی + کرم سرامید ابری + ضدآفتاب فلوئید نامرئی', 'badge' => 'پکیج رطوبت کامل', 'accent' => '#2D9A95', 'off' => '٪۱۵', 'raw_price' => 3300000, 'price' => 2805000,
					'img1' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ],
					'img3' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ],
				],
				[
					'title' => 'ست درخشش شفاف و طبیعی', 'desc' => 'پرایمر آکوا + هایلایتر مایع مرواریدی + لیپ‌گلاس پپتیدی', 'badge' => 'فینیش خیس و لطیف', 'accent' => '#7D54C7', 'off' => '٪۱۲', 'raw_price' => 2560000, 'price' => 2252000,
					'img1' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ],
					'img3' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
				],
				[
					'title' => 'روتین پاکسازی و التیام شب', 'desc' => 'ژل شستشوی آمینو + ماسک شب رز کاشان + بالم لب سرامید', 'badge' => 'مناسب پوست حساس', 'accent' => '#E06E4B', 'off' => '٪۱۴', 'raw_price' => 2420000, 'price' => 2081000,
					'img1' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ],
					'img2' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ],
					'img3' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ],
				],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s       = $this->get_settings_for_display();
		$wc_all  = arka_query_wc_products( 4, '', false, 'glass' );
		$ids_str = ! empty( $wc_all ) ? implode( ',', array_map( static fn( $p ) => $p->get_id(), array_slice( $wc_all, 0, 3 ) ) ) : '';
		$kits    = ! empty( $s['kits'] ) && is_array( $s['kits'] ) ? $s['kits'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 text-[#0B1218]">
			<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
				<div>
					<p class="text-xs text-[#2D9A95] font-semibold"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-light mt-0.5"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', 'glass' ) ); ?>" class="text-xs font-bold underline"><?php echo esc_html( $s['cta_text'] ); ?></a>
			</div>

			<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
				<?php foreach ( $kits as $kit ) :
					$imgs = [
						! empty( $kit['img1']['url'] ) ? $kit['img1']['url'] : arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ),
						! empty( $kit['img2']['url'] ) ? $kit['img2']['url'] : arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ),
						! empty( $kit['img3']['url'] ) ? $kit['img3']['url'] : arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ),
					];
					?>
					<article class="bg-white border border-[#0B1218]/[0.08] rounded-[30px] p-6 flex flex-col justify-between gap-5 shadow-[0_18px_42px_-24px_rgba(11,18,24,0.16)] hover:-translate-y-1 transition-all duration-300">
						<div class="space-y-4">
							<div class="flex items-center justify-between">
								<span class="text-xs font-bold" style="color: <?php echo esc_attr( $kit['accent'] ?: '#2D9A95' ); ?>;"><?php echo esc_html( $kit['badge'] ); ?></span>
								<span class="px-3 py-1 rounded-full bg-[#EFF7F7] text-[#0B1218] text-[11px] font-bold tabular-nums"><?php echo esc_html( $kit['off'] ); ?> تخفیف ست</span>
							</div>
							<div class="grid grid-cols-3 gap-2.5 bg-[#F6F8FA] p-3 rounded-2xl">
								<?php foreach ( $imgs as $img_url ) : ?>
									<div class="aspect-square rounded-xl overflow-hidden bg-white border border-black/[0.06]">
										<img src="<?php echo esc_url( $img_url ); ?>" alt="" class="w-full h-full object-cover" />
									</div>
								<?php endforeach; ?>
							</div>
							<div>
								<h3 class="text-lg font-extrabold"><?php echo esc_html( $kit['title'] ); ?></h3>
								<p class="text-xs text-[#0B1218]/70 mt-1 leading-relaxed"><?php echo esc_html( $kit['desc'] ); ?></p>
							</div>
						</div>
						<div class="flex items-center justify-between pt-4 border-t border-[#0B1218]/[0.07]">
							<div>
								<span class="block text-[11px] line-through opacity-45 tabular-nums"><?php echo esc_html( arka_format_toman( (float) $kit['raw_price'] ) ); ?></span>
								<span class="text-base font-extrabold tabular-nums"><?php echo esc_html( arka_format_toman( (float) $kit['price'] ) ); ?></span>
							</div>
							<button type="button" class="js-arka-add-bundle h-10 px-4 rounded-full bg-[#0B1218] hover:bg-[#2D9A95] text-white text-xs font-bold flex items-center gap-1.5 transition-colors" data-product-ids="<?php echo esc_attr( $ids_str ); ?>">
								<?php echo arka_svg_icon( 'plus', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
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

class Glass_New_Arrivals_Rail_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_new_arrivals_rail'; }
	public function get_title(): string { return esc_html__( 'ریل افقی عرضه‌های جدید آکوا', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-posts-carousel'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_rail', [ 'label' => esc_html__( 'تنظیمات ریل محصولات', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'تازه‌ترین فرمول‌های آزمایشگاه آکوا' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'عرضه‌های جدید و محصولات پرفروش' ] );
		$this->add_control( 'hint_text', [ 'label' => 'متن راهنما', 'type' => Controls_Manager::TEXT, 'default' => 'اسکرول افقی کنید ←' ] );
		$this->add_control( 'limit', [ 'label' => 'تعداد محصول', 'type' => Controls_Manager::NUMBER, 'default' => 8, 'min' => 3, 'max' => 16 ] );
		$this->add_control( 'only_sale', [ 'label' => 'فقط محصولات تخفیف‌دار', 'type' => Controls_Manager::SWITCHER, 'default' => '' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$limit     = (int) ( $s['limit'] ?: 8 );
		$only_sale = ( 'yes' === ( $s['only_sale'] ?? '' ) );
		$wc_prods  = arka_query_wc_products( $limit, '', $only_sale, 'glass' );
		$samples   = array_slice( arka_get_sample_products( 'glass' ), 0, $limit );
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-8 text-[#0B1218]">
			<div class="flex items-end justify-between mb-6">
				<div>
					<p class="text-xs text-[#2D9A95] font-semibold"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-light mt-0.5"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<span class="text-xs opacity-55 hidden sm:inline"><?php echo esc_html( $s['hint_text'] ); ?></span>
			</div>
			<div class="flex gap-5 overflow-x-auto pb-4 snap-x snap-mandatory no-scrollbar">
				<?php
				if ( ! empty( $wc_prods ) ) {
					foreach ( $wc_prods as $wc_p ) {
						echo '<div class="w-[260px] sm:w-[290px] shrink-0 snap-start">';
						arka_render_product_card_html( $wc_p, [], 'glass' );
						echo '</div>';
					}
				} else {
					foreach ( $samples as $fb ) {
						echo '<div class="w-[260px] sm:w-[290px] shrink-0 snap-start">';
						arka_render_product_card_html( null, $fb, 'glass' );
						echo '</div>';
					}
				}
				?>
			</div>
		</section>
		<?php
	}
}

class Glass_Night_Chapter_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_night_chapter'; }
	public function get_title(): string { return esc_html__( 'فصل شیشه تیره روتین شب آکوا', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-moon'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_night', [ 'label' => esc_html__( 'محتوای فصل روتین شب', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'شیشه تیره تطبیقی · روتین بازسازی شبانه' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'مراقبت آرام در طول خواب' ] );
		$this->add_control( 'cta_text', [ 'label' => 'دکمه سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'ساخت روتین شب شخصی' ] );
		$this->add_control( 'bg_image', [ 'label' => 'تصویر پس‌زمینه', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ] );

		$rep = new Repeater();
		$rep->add_control( 'sub', [ 'label' => 'دسته محصول', 'type' => Controls_Manager::TEXT, 'default' => 'ماسک خواب' ] );
		$rep->add_control( 'title', [ 'label' => 'نام محصول', 'type' => Controls_Manager::TEXT, 'default' => 'ماسک شب رز کاشان و نیاسینامید' ] );
		$rep->add_control( 'price', [ 'label' => 'قیمت (تومان)', 'type' => Controls_Manager::NUMBER, 'default' => 1290000 ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ] ] );
		$this->add_control( 'items', [
			'label'       => esc_html__( 'آیتم‌های شیشه تیره شب', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'sub' => 'ماسک خواب', 'title' => 'ماسک شب رز کاشان و نیاسینامید', 'price' => 1290000, 'image' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ] ],
				[ 'sub' => 'مراقبت لب', 'title' => 'لیپ‌بالم ترمیم‌کننده سرامید و عسل', 'price' => 540000, 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'sub' => 'اکسیر ناخن', 'title' => 'اکسیر مغذی کوتیکول کاملیا', 'price' => 560000, 'image' => [ 'url' => arka_theme_img( 'nail_tools_brushes_1796331970023.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'glass' );
		$bg_img   = ! empty( $s['bg_image']['url'] ) ? $s['bg_image']['url'] : arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' );
		$items    = ! empty( $s['items'] ) && is_array( $s['items'] ) ? $s['items'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-3 sm:px-6 lg:px-8 py-8">
			<div class="relative rounded-[36px] overflow-hidden bg-[#0B1218] text-white p-7 sm:p-12">
				<img src="<?php echo esc_url( $bg_img ); ?>" alt="" class="absolute inset-0 w-full h-full object-cover opacity-30" />
				<div class="relative z-10 space-y-8">
					<div class="flex flex-wrap items-end justify-between gap-4">
						<div>
							<p class="text-xs text-[#8CE0DC] flex items-center gap-1.5">
								<?php echo arka_svg_icon( 'moon', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $s['kicker'] ); ?></span>
							</p>
							<h2 class="text-2xl sm:text-4xl font-light mt-1 text-white"><?php echo esc_html( $s['heading'] ); ?></h2>
						</div>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="h-10 px-5 rounded-full bg-white text-[#0B1218] hover:bg-[#8CE0DC] text-xs font-bold inline-flex items-center transition-colors"><?php echo esc_html( $s['cta_text'] ); ?></a>
					</div>

					<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
						<?php foreach ( $items as $it ) :
							$img = ! empty( $it['image']['url'] ) ? $it['image']['url'] : arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' );
							?>
							<div class="aqua-glass-dark rounded-3xl p-5 flex items-center gap-4">
								<a href="<?php echo esc_url( $shop_url ); ?>" class="w-20 h-20 rounded-2xl bg-white/10 overflow-hidden shrink-0">
									<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $it['title'] ); ?>" class="w-full h-full object-cover" />
								</a>
								<div class="flex-1 min-w-0 space-y-1.5 text-right">
									<p class="text-[11px] text-[#8CE0DC]"><?php echo esc_html( $it['sub'] ); ?></p>
									<h3 class="text-sm font-bold truncate text-white"><?php echo esc_html( $it['title'] ); ?></h3>
									<div class="flex items-center justify-between pt-1">
										<span class="text-xs tabular-nums"><?php echo esc_html( arka_format_toman( (float) $it['price'] ) ); ?></span>
										<a href="<?php echo esc_url( $shop_url ); ?>" class="h-8 px-3.5 rounded-full bg-white text-[#0B1218] hover:bg-[#8CE0DC] text-[11px] font-bold inline-flex items-center transition-colors">+ سبد</a>
									</div>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>
			</div>
		</section>
		<?php
	}
}

class Glass_Brand_Spotlights_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_brand_spotlights'; }
	public function get_title(): string { return esc_html__( '۶ برند کلکسیونی آکوا (گرید پرسلین)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-posts-grid'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_brands', [ 'label' => esc_html__( 'برندهای همکار آکوا', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'خانه‌های تخصصی همکار آرکا' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر بخش', 'type' => Controls_Manager::TEXT, 'default' => 'کاوش بر اساس ۶ برند کلکسیونی' ] );
		$this->add_control( 'cta_text', [ 'label' => 'لینک سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'همه محصولات' ] );

		$rep = new Repeater();
		$rep->add_control( 'fa', [ 'label' => 'نام فارسی برند', 'type' => Controls_Manager::TEXT, 'default' => 'آکوا بوتانیکا' ] );
		$rep->add_control( 'en', [ 'label' => 'نام لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'Aqua Botanica' ] );
		$rep->add_control( 'count', [ 'label' => 'تعداد محصول', 'type' => Controls_Manager::TEXT, 'default' => '۵ محصول' ] );
		$rep->add_control( 'accent', [ 'label' => 'رنگ اسم لاتین', 'type' => Controls_Manager::COLOR, 'default' => '#2D9A95' ] );
		$rep->add_control( 'spec', [ 'label' => 'تخصص برند', 'type' => Controls_Manager::TEXT, 'default' => 'سرم‌های آبرسان و سرامید' ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ] );

		$this->add_control( 'brands', [
			'label'       => esc_html__( 'لیست برندها', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ fa }}}',
			'default'     => [
				[ 'fa' => 'آکوا بوتانیکا', 'en' => 'Aqua Botanica', 'count' => '۵ محصول', 'accent' => '#2D9A95', 'spec' => 'سرم‌های آبرسان و سرامید', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'fa' => 'سولاریس', 'en' => 'Solaris Paris', 'count' => '۵ محصول', 'accent' => '#E06E4B', 'spec' => 'ضدآفتاب نامرئی و تینت', 'image' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ] ],
				[ 'fa' => 'وِلوِت رُز', 'en' => 'Velvet Rose', 'count' => '۵ محصول', 'accent' => '#C82854', 'spec' => 'رژلب مخملی و کانسیلر', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'fa' => 'نور آتلیه', 'en' => 'Nour Atelier', 'count' => '۶ محصول', 'accent' => '#8E6B48', 'spec' => 'کرم‌پودر سرمی و پودر فیکس', 'image' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ] ],
				[ 'fa' => 'مه‌رخ', 'en' => 'Mahrokh', 'count' => '۵ محصول', 'accent' => '#9E1A33', 'spec' => 'خط چشم و لاک تنفس‌پذیر', 'image' => [ 'url' => arka_theme_img( 'nail_tools_brushes_1796331970023.jpg' ) ] ],
				[ 'fa' => 'دِل‌کُور', 'en' => 'Maison Delcour', 'count' => '۴ محصول', 'accent' => '#B08944', 'spec' => 'ادوپرفیوم‌های گیاهی و زعفران', 'image' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'glass' );
		$brands   = ! empty( $s['brands'] ) && is_array( $s['brands'] ) ? $s['brands'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 text-[#0B1218]">
			<div class="flex flex-wrap items-end justify-between gap-4 mb-6">
				<div>
					<p class="text-xs text-[#2D9A95] font-semibold"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-light mt-0.5"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $shop_url ); ?>" class="text-xs font-bold underline"><?php echo esc_html( $s['cta_text'] ); ?></a>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
				<?php foreach ( $brands as $b ) :
					$img = ! empty( $b['image']['url'] ) ? $b['image']['url'] : arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' );
					?>
					<a href="<?php echo esc_url( add_query_arg( 'arka_brand', $b['fa'], $shop_url ) ); ?>" class="group bg-white border border-[#0B1218]/[0.07] hover:border-[#2D9A95] rounded-[26px] p-4 flex items-center gap-4 text-right shadow-[0_12px_30px_-22px_rgba(11,18,24,0.14)] hover:-translate-y-0.5 transition-all">
						<div class="w-20 h-20 rounded-2xl overflow-hidden bg-[#EFF4F6] shrink-0">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $b['fa'] ); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500" />
						</div>
						<div class="min-w-0 flex-1 space-y-1">
							<div class="flex items-center justify-between gap-2">
								<span class="text-[11px] font-latin-sans" style="color: <?php echo esc_attr( $b['accent'] ?: '#2D9A95' ); ?>;"><?php echo esc_html( $b['en'] ); ?></span>
								<span class="text-[11px] opacity-55 tabular-nums"><?php echo esc_html( $b['count'] ); ?></span>
							</div>
							<h3 class="text-base font-extrabold group-hover:text-[#2D9A95] transition-colors"><?php echo esc_html( $b['fa'] ); ?></h3>
							<p class="text-xs opacity-70 truncate"><?php echo esc_html( $b['spec'] ); ?></p>
						</div>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Glass_Skin_Reviews_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_skin_reviews'; }
	public function get_title(): string { return esc_html__( 'نظرات خریداران آکوا با فیلتر نوع پوست', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-testimonial'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_rev', [ 'label' => esc_html__( 'نظرات مشتریان آکوا', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'نظرات ثبت‌شده بر اساس نوع پوست' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'تجربه واقعی خریداران آکوا' ] );
		$this->add_control( 'summary', [ 'label' => 'خلاصه امتیاز', 'type' => Controls_Manager::TEXT, 'default' => 'میانگین امتیاز ۴.۹ ★ بر پایه بیش از ۱٬۸۰۰ نظر تاییدشده' ] );

		$rep = new Repeater();
		$rep->add_control( 'author', [ 'label' => 'نام خریدار', 'type' => Controls_Manager::TEXT, 'default' => 'سارا عباسی' ] );
		$rep->add_control( 'skin_type', [
			'label'   => 'نوع پوست (برای فیلتر)',
			'type'    => Controls_Manager::SELECT,
			'default' => 'خشک',
			'options' => [ 'خشک' => 'پوست خشک', 'چرب' => 'پوست چرب و مختلط', 'حساس' => 'پوست حساس' ],
		] );
		$rep->add_control( 'tone', [ 'label' => 'تناژ پوست', 'type' => Controls_Manager::TEXT, 'default' => 'روشن' ] );
		$rep->add_control( 'quote', [ 'label' => 'متن نظر', 'type' => Controls_Manager::TEXTAREA, 'default' => 'بعد از دو هفته پوستم کاملاً نرم‌تر و شاداب‌تر شده.' ] );
		$rep->add_control( 'prod', [ 'label' => 'محصول خریداری‌شده', 'type' => Controls_Manager::TEXT, 'default' => 'سرم هیالورونیک ۳بعدی' ] );
		$rep->add_control( 'image', [ 'label' => 'تصویر محصول', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ] );

		$this->add_control( 'reviews', [
			'label'       => esc_html__( 'کارت‌های نظرات', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ author }}} ({{{ skin_type }}})',
			'default'     => [
				[ 'author' => 'سارا عباسی', 'skin_type' => 'خشک', 'tone' => 'روشن', 'quote' => 'بعد از دو هفته پوستم کاملاً نرم‌تر و شاداب‌تر شده. زیر ضدآفتاب اصلاً پیل نمیشه.', 'prod' => 'سرم هیالورونیک ۳بعدی', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'author' => 'سوسن باقری', 'skin_type' => 'چرب', 'tone' => 'گندمی', 'quote' => 'تنها ضدآفتابیه که نه سفیدک می‌زنه و نه صورتم رو براق می‌کنه.', 'prod' => 'ضدآفتاب فلوئید آکوا', 'image' => [ 'url' => arka_theme_img( 'sunscreen_cream_jar_1796331970044.jpg' ) ] ],
				[ 'author' => 'نرگس توکلی', 'skin_type' => 'حساس', 'tone' => 'روشن', 'quote' => 'حساسیت پوستم رو خیلی آروم کرد و بافت کرم سرامید مثل ابره.', 'prod' => 'کرم ابری سرامید', 'image' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'author' => 'نسترن یوسفی', 'skin_type' => 'چرب', 'tone' => 'متوسط', 'quote' => 'هایلایتر مایع هیچ اکلیل درشتی نداره، فقط یه درخشش شیشه‌ای میده.', 'prod' => 'هایلایتر مرواریدی دِو', 'image' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'glass' );
		$reviews  = ! empty( $s['reviews'] ) && is_array( $s['reviews'] ) ? $s['reviews'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 text-[#0B1218]">
			<div class="bg-[#EAF2F4] border border-[#0B1218]/[0.06] rounded-[36px] p-6 sm:p-10 space-y-8">
				<div class="flex flex-wrap items-end justify-between gap-5">
					<div>
						<p class="text-xs text-[#2D9A95] font-bold"><?php echo esc_html( $s['kicker'] ); ?></p>
						<h2 class="text-2xl sm:text-3xl font-light mt-1"><?php echo esc_html( $s['heading'] ); ?></h2>
						<p class="text-xs text-[#0B1218]/65 mt-1.5 tabular-nums"><?php echo esc_html( $s['summary'] ); ?></p>
					</div>

					<div class="flex flex-wrap items-center gap-2">
						<button type="button" class="js-arka-rev-filter is-active h-9 px-4 rounded-full text-xs font-semibold transition-all border bg-[#0B1218] text-white border-[#0B1218]" data-skin="all">همه انواع پوست</button>
						<button type="button" class="js-arka-rev-filter h-9 px-4 rounded-full text-xs font-semibold transition-all border bg-white border-black/10 hover:border-[#2D9A95]" data-skin="خشک">پوست خشک</button>
						<button type="button" class="js-arka-rev-filter h-9 px-4 rounded-full text-xs font-semibold transition-all border bg-white border-black/10 hover:border-[#2D9A95]" data-skin="چرب">چرب و مختلط</button>
						<button type="button" class="js-arka-rev-filter h-9 px-4 rounded-full text-xs font-semibold transition-all border bg-white border-black/10 hover:border-[#2D9A95]" data-skin="حساس">پوست حساس</button>
					</div>
				</div>

				<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
					<?php foreach ( $reviews as $rv ) :
						$img = ! empty( $rv['image']['url'] ) ? $rv['image']['url'] : arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' );
						?>
						<article class="arka-gls-rev-card bg-white border border-[#0B1218]/[0.07] rounded-[28px] p-5 flex flex-col justify-between gap-4 shadow-[0_14px_34px_-22px_rgba(11,18,24,0.14)]" data-skin-type="<?php echo esc_attr( $rv['skin_type'] ); ?>">
							<div class="space-y-3">
								<div class="flex items-center justify-between">
									<span class="text-[#2D9A95]/65"><?php echo arka_svg_icon( 'quote', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
									<div class="flex items-center gap-0.5 text-[#E06E4B]">★★★★★</div>
								</div>
								<p class="text-xs sm:text-[13px] leading-relaxed text-[#0B1218]/90 font-medium">«<?php echo esc_html( $rv['quote'] ); ?>»</p>
							</div>
							<div class="space-y-3 pt-3 border-t border-[#0B1218]/[0.06]">
								<div class="space-y-0.5 text-[11px]">
									<div class="flex items-center justify-between gap-2">
										<span class="font-extrabold"><?php echo esc_html( $rv['author'] ); ?></span>
										<span class="text-[#2D9A95] font-semibold">خرید تاییدشده</span>
									</div>
									<p class="opacity-65">پوست <?php echo esc_html( $rv['skin_type'] . ' · ' . $rv['tone'] ); ?></p>
								</div>
								<a href="<?php echo esc_url( $shop_url ); ?>" class="w-full flex items-center gap-2.5 p-2 rounded-2xl bg-[#F6F8FA] hover:bg-[#0B1218] hover:text-white transition-colors text-right">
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
			</div>
		</section>
		<?php
	}
}

class Glass_Ugc_Gallery_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_ugc_gallery'; }
	public function get_title(): string { return esc_html__( 'گالری شفافیت آکوا «روی پوست شما»', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-gallery-grid'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_ugc', [ 'label' => esc_html__( 'گالری روی پوست شما', 'arka-beauty' ) ] );
		$this->add_control( 'kicker', [ 'label' => 'برچسب بالایی', 'type' => Controls_Manager::TEXT, 'default' => 'گالری شفافیت بدون فیلتر' ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'درخشش آکوا روی پوست شما' ] );
		$this->add_control( 'cta_text', [ 'label' => 'لینک سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'گالری کامل ←' ] );

		$rep = new Repeater();
		$rep->add_control( 'handle', [ 'label' => 'آیدی کاربر', 'type' => Controls_Manager::TEXT, 'default' => '@niloofar.glow' ] );
		$rep->add_control( 'author', [ 'label' => 'مشخصات پوست', 'type' => Controls_Manager::TEXT, 'default' => 'نیلوفر، ۲۵ ساله · پوست مختلط' ] );
		$rep->add_control( 'cap', [ 'label' => 'متن تجربه', 'type' => Controls_Manager::TEXTAREA, 'default' => 'ترکیب رژگونه هلویی شهد با لیپ‌گلاس شربت هلو برای میکاپ ۱۰ دقیقه‌ای صبح.' ] );
		$rep->add_control( 'shade', [ 'label' => 'شید استفاده‌شده', 'type' => Controls_Manager::TEXT, 'default' => 'شربت هلو + هلویی شهد' ] );
		$rep->add_control( 'image', [ 'label' => 'عکس', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ] );

		$this->add_control( 'cards', [
			'label'       => esc_html__( 'کارت‌های گالری', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ handle }}}',
			'default'     => [
				[ 'handle' => '@niloofar.glow', 'author' => 'نیلوفر، ۲۵ ساله · پوست مختلط', 'cap' => 'ترکیب رژگونه هلویی شهد با لیپ‌گلاس شربت هلو برای میکاپ ۱۰ دقیقه‌ای صبح.', 'shade' => 'شربت هلو + هلویی شهد', 'image' => [ 'url' => arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' ) ] ],
				[ 'handle' => '@parisa.atelier', 'author' => 'پریسا، ۳۱ ساله · پوست خشک', 'cap' => 'رژلب زرشکی درباری و عطر زعفران و رز برای یک شب پاییزی در تهران.', 'shade' => 'زرشکی درباری', 'image' => [ 'url' => arka_theme_img( 'classic_maison_hero_1796322817630.jpg' ) ] ],
				[ 'handle' => '@sara.skindiary', 'author' => 'سارا، ۲۸ ساله · پوست حساس', 'cap' => 'روتین ۳ مرحله‌ای آبرسانی من قبل از کرم‌پودر ۲۰ خنثی نور آتلیه.', 'shade' => '۲۰ خنثی (وانیل طبیعی)', 'image' => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ] ],
				[ 'handle' => '@mahsa.velvet', 'author' => 'مهسا، ۲۴ ساله · پوست چرب', 'cap' => 'تست ماندگاری ۸ ساعته پالت طلوع کویر و خط چشم کالیگرافی.', 'shade' => 'تراکوتا و طلایی گرم', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'glass' );
		$cards    = ! empty( $s['cards'] ) && is_array( $s['cards'] ) ? $s['cards'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-8 text-[#0B1218]">
			<div class="flex items-end justify-between mb-6">
				<div>
					<p class="text-xs text-[#2D9A95] font-semibold"><?php echo esc_html( $s['kicker'] ); ?></p>
					<h2 class="text-2xl sm:text-3xl font-light mt-0.5"><?php echo esc_html( $s['heading'] ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $shop_url ); ?>" class="text-xs font-bold underline"><?php echo esc_html( $s['cta_text'] ); ?></a>
			</div>

			<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
				<?php foreach ( $cards as $c ) :
					$img = ! empty( $c['image']['url'] ) ? $c['image']['url'] : arka_theme_img( 'modern_pop_beauty_hero_1796322817594.jpg' );
					?>
					<article class="bg-white border border-[#0B1218]/[0.07] rounded-[28px] overflow-hidden flex flex-col justify-between shadow-[0_14px_34px_-22px_rgba(11,18,24,0.14)]">
						<div class="aspect-[4/4.2] relative overflow-hidden">
							<img src="<?php echo esc_url( $img ); ?>" alt="" class="w-full h-full object-cover" />
							<span class="aqua-glass absolute top-3 right-3 px-3 py-1 rounded-full text-[11px] font-bold text-[#0B1218]"><?php echo esc_html( $c['handle'] ); ?></span>
						</div>
						<div class="p-4 space-y-2">
							<p class="text-[11px] opacity-60"><?php echo esc_html( $c['author'] ); ?></p>
							<p class="text-xs font-medium leading-relaxed line-clamp-2"><?php echo esc_html( $c['cap'] ); ?></p>
							<a href="<?php echo esc_url( $shop_url ); ?>" class="w-full h-9 rounded-xl bg-[#EFF4F6] hover:bg-[#0B1218] hover:text-white text-[11px] font-bold flex items-center justify-between px-3 transition-colors">
								<span class="truncate">خرید: <?php echo esc_html( $c['shade'] ); ?></span>
								<?php echo arka_svg_icon( 'arrow-left', 'w-3.5 h-3.5 shrink-0' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

class Glass_Journal_Trust_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_glass_journal_trust'; }
	public function get_title(): string { return esc_html__( 'مجله علم شفافیت و نوار اعتماد آکوا', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-posts-grid'; }
	public function get_categories(): array { return [ 'arka-studio-glass' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'gls_j', [ 'label' => esc_html__( 'مقالات مجله و تضمین‌ها', 'arka-beauty' ) ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر مجله', 'type' => Controls_Manager::TEXT, 'default' => 'مجله علم و شفافیت پوست' ] );
		$this->add_control( 'cta_text', [ 'label' => 'لینک سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'همه مقالات' ] );

		$art_rep = new Repeater();
		$art_rep->add_control( 'cat', [ 'label' => 'دسته و زمان مطالعه', 'type' => Controls_Manager::TEXT, 'default' => 'راهنمای رنگ و فاندیشن · ۴ دقیقه' ] );
		$art_rep->add_control( 'title', [ 'label' => 'عنوان مقاله', 'type' => Controls_Manager::TEXT, 'default' => 'چطور آندرتون پوست را در ۶۰ ثانیه بدون خطا تشخیص دهیم؟' ] );
		$art_rep->add_control( 'desc', [ 'label' => 'چکیده', 'type' => Controls_Manager::TEXTAREA, 'default' => 'تفاوت رنگ سطح پوست و ته‌رنگ زیرین.' ] );
		$art_rep->add_control( 'image', [ 'label' => 'تصویر کاور', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'articles', [
			'label'       => esc_html__( 'مقالات', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $art_rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'cat' => 'راهنمای رنگ و فاندیشن · ۴ دقیقه', 'title' => 'چطور آندرتون پوست را در ۶۰ ثانیه بدون خطا تشخیص دهیم؟', 'desc' => 'تفاوت رنگ سطح پوست و ته‌رنگ زیرین (سرد، خنثی، گرم) و تاثیر آن در انتخاب کرم‌پودر و رژلب.', 'image' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'cat' => 'مراقبت از پوست · ۵ دقیقه', 'title' => 'ترتیب طلایی لایه‌سازی مراقبت از پوست پیش از آرایش', 'desc' => 'چرا گاهی کرم‌پودر روی ضدآفتاب گلوله می‌شود و چطور با ۳ مرحله ساده ماندگاری آرایش را دو برابر کنیم.', 'image' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'cat' => 'دنیای عطر · ۶ دقیقه', 'title' => 'از کاشان تا گرس: قصه زعفران، بهارنارنج و رز در عطرسازی مدرن', 'desc' => 'نگاهی به شیوه تقطیر سرد گلاب، عصاره‌گیری کلاله زعفران و ترکیب آن با کهربا و چوب صندل.', 'image' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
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
		$tr_rep->add_control( 'sub', [ 'label' => 'زیرعنوان', 'type' => Controls_Manager::TEXT, 'default' => 'کد رهگیری و سری ساخت' ] );
		$this->add_control( 'trust_items', [
			'label'       => esc_html__( 'نوار اعتماد پایین', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $tr_rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'icon' => 'shield-check', 'title' => 'اصالت تضمین‌شده', 'sub' => 'کد رهگیری و سری ساخت' ],
				[ 'icon' => 'truck', 'title' => 'ارسال سریع', 'sub' => 'تهران همان روز' ],
				[ 'icon' => 'gift', 'title' => 'بسته‌بندی هدیه', 'sub' => 'جعبه شفاف و کارت' ],
				[ 'icon' => 'rotate-ccw', 'title' => 'مرجوعی ۷ روزه', 'sub' => 'در شرایط پلمب' ],
				[ 'icon' => 'check-circle', 'title' => 'پرداخت درب منزل', 'sub' => 'تهران و کرج' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$about_url = arka_get_demo_page_url( 'about', 'glass' );
		$articles  = ! empty( $s['articles'] ) && is_array( $s['articles'] ) ? $s['articles'] : [];
		$trust     = ! empty( $s['trust_items'] ) && is_array( $s['trust_items'] ) ? $s['trust_items'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-10 space-y-10 text-[#0B1218]">
			<div class="flex items-end justify-between">
				<h2 class="text-2xl sm:text-3xl font-light"><?php echo esc_html( $s['heading'] ); ?></h2>
				<a href="<?php echo esc_url( $about_url ); ?>" class="text-xs font-bold underline"><?php echo esc_html( $s['cta_text'] ); ?></a>
			</div>

			<div class="grid grid-cols-1 md:grid-cols-3 gap-5">
				<?php foreach ( $articles as $art ) :
					$img = ! empty( $art['image']['url'] ) ? $art['image']['url'] : arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
					?>
					<article class="bg-white border border-[#0B1218]/[0.07] rounded-3xl overflow-hidden hover:-translate-y-1 transition-all shadow-[0_14px_34px_-22px_rgba(11,18,24,0.12)]">
						<div class="aspect-[16/10] overflow-hidden">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $art['title'] ); ?>" class="w-full h-full object-cover" />
						</div>
						<div class="p-5 space-y-1.5">
							<p class="text-[11px] text-[#0B1218]/55"><?php echo esc_html( $art['cat'] ); ?></p>
							<h3 class="text-sm sm:text-base font-bold leading-snug"><?php echo esc_html( $art['title'] ); ?></h3>
							<p class="text-xs text-[#0B1218]/70 line-clamp-2"><?php echo esc_html( $art['desc'] ); ?></p>
						</div>
					</article>
				<?php endforeach; ?>
			</div>

			<div class="bg-white border border-[#0B1218]/[0.07] rounded-3xl p-6 grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 text-center">
				<?php foreach ( $trust as $tr ) : ?>
					<div class="flex flex-col items-center gap-1.5">
						<span class="text-[#2D9A95]"><?php echo arka_svg_icon( $tr['icon'] ?: 'shield-check', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="text-xs font-bold"><?php echo esc_html( $tr['title'] ); ?></span>
						<span class="text-[11px] opacity-65"><?php echo esc_html( $tr['sub'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}
