<?php
/**
 * Demo 2: Classic Marketplace Widgets inside «آرکا استودیو · دموی ۲ (مارکت کلاسیک)»
 * Exact 1:1 visual parity with ClassicHomePage.tsx + granular Repeaters & Elementor controls.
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
 * Widget 1: Circular Brand Badges + Top Stories Rail.
 */
class Classic_Brand_Stories_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_brand_stories'; }
	public function get_title(): string { return esc_html__( 'ریل دایره‌ای برندها و استوری مارکت', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-carousel'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'brands_sec', [ 'label' => esc_html__( 'برندهای دایره‌ای', 'arka-beauty' ) ] );
		$brand_rep = new Repeater();
		$brand_rep->add_control( 'brand_fa', [ 'label' => 'نام برند (فارسی)', 'type' => Controls_Manager::TEXT, 'default' => 'وِلوِت رُز' ] );
		$brand_rep->add_control( 'brand_en', [ 'label' => 'نام انگلیسی', 'type' => Controls_Manager::TEXT, 'default' => 'VELVET' ] );
		$brand_rep->add_control( 'sub_tag', [ 'label' => 'برچسب زیرنام', 'type' => Controls_Manager::TEXT, 'default' => 'ARKA' ] );
		$brand_rep->add_control( 'ring_style', [
			'label'   => 'حالت حاشیه حلقه',
			'type'    => Controls_Manager::SELECT,
			'default' => 'rose',
			'options' => [
				'rose' => 'صورتی مارکت',
				'dark' => 'مشکی کلاسیک',
			],
		] );
		$this->add_control( 'brands', [
			'label'       => 'لیست برندها',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $brand_rep->get_controls(),
			'title_field' => '{{{ brand_fa }}}',
			'default'     => [
				[ 'brand_fa' => 'وِلوِت رُز', 'brand_en' => 'VELVET', 'sub_tag' => 'ARKA', 'ring_style' => 'rose' ],
				[ 'brand_fa' => 'نور آتلیه', 'brand_en' => 'NOUR', 'sub_tag' => 'ARKA', 'ring_style' => 'dark' ],
				[ 'brand_fa' => 'آکوا بوتانیکا', 'brand_en' => 'AQUA', 'sub_tag' => 'ARKA', 'ring_style' => 'rose' ],
				[ 'brand_fa' => 'دِل‌کُور', 'brand_en' => 'DELCOUR', 'sub_tag' => 'ARKA', 'ring_style' => 'dark' ],
				[ 'brand_fa' => 'سولاریس', 'brand_en' => 'SOLARIS', 'sub_tag' => 'ARKA', 'ring_style' => 'rose' ],
				[ 'brand_fa' => 'مه‌رخ', 'brand_en' => 'MAHROKH', 'sub_tag' => 'ARKA', 'ring_style' => 'dark' ],
			],
		] );
		$this->end_controls_section();

		$this->start_controls_section( 'stories_sec', [ 'label' => esc_html__( 'استوری‌های دایره‌ای', 'arka-beauty' ) ] );
		$story_rep = new Repeater();
		$story_rep->add_control( 'title', [ 'label' => 'عنوان استوری', 'type' => Controls_Manager::TEXT, 'default' => 'تست رژلب مخملی' ] );
		$story_rep->add_control( 'caption', [ 'label' => 'متن مودال استوری', 'type' => Controls_Manager::TEXTAREA, 'default' => 'اجرای زنده پوشش تک‌لایه و ماندگاری ۲۴ ساعته' ] );
		$story_rep->add_control( 'img', [ 'label' => 'تصویر کاور', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'stories', [
			'label'       => 'استوری‌های تصویری',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $story_rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'تست رژلب مخملی', 'caption' => 'رنگ‌دهی تک‌لایه رژلب وِلوِت رُز', 'img' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'title' => 'روتین آبرسانی', 'caption' => 'میکرو-قطرات هیالورونیک سه‌لایه', 'img' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'title' => 'آرایش چشم نود', 'caption' => 'ریمل حجم‌دهنده بدون ریزش سولاریس', 'img' => [ 'url' => arka_theme_img( 'eye_mascara_palette_1796331967717.jpg' ) ] ],
				[ 'title' => 'نُت‌های زعفران', 'caption' => 'عطر کلکسیونی دِل‌کُور در شیشه کریستال', 'img' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$brands   = ! empty( $s['brands'] ) ? $s['brands'] : [];
		$stories  = ! empty( $s['stories'] ) ? $s['stories'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 pt-5">
			<div class="relative flex items-center justify-center">
				<button type="button" class="js-arka-rail-scroll hidden md:flex w-8 h-8 rounded-full border border-black/10 bg-white shadow-xs items-center justify-center shrink-0 hover:border-[#E12D67]" data-dir="prev" aria-label="قبلی">
					<?php echo arka_svg_icon( 'chevron-right', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<div class="js-arka-rail-track flex items-center gap-4 sm:gap-6 overflow-x-auto no-scrollbar px-2 sm:px-5 py-1 mx-auto">
					<?php foreach ( $brands as $b ) : ?>
						<?php $grad = ( 'dark' === ( $b['ring_style'] ?? 'rose' ) ) ? 'from-[#111113] to-[#4A4A52]' : 'from-[#E12D67] to-[#FF9EB8]'; ?>
						<a href="<?php echo esc_url( add_query_arg( 'brand', $b['brand_fa'] ?? '', $shop_url ) ); ?>" class="group flex flex-col items-center gap-2 shrink-0 w-[72px]">
							<div class="w-16 h-16 rounded-full p-[2.5px] bg-gradient-to-tr <?php echo esc_attr( $grad ); ?> transition-transform duration-200 group-hover:-translate-y-0.5">
								<div class="w-full h-full rounded-full bg-[#111113] text-white flex flex-col items-center justify-center border-2 border-white">
									<span class="font-latin-sans text-[9px] font-bold tracking-wider uppercase leading-none text-center px-1"><?php echo esc_html( $b['brand_en'] ?? 'ARKA' ); ?></span>
									<span class="text-[8px] text-[#FF9EB8] mt-0.5"><?php echo esc_html( $b['sub_tag'] ?? 'ARKA' ); ?></span>
								</div>
							</div>
							<span class="text-[11px] font-semibold text-[#17171A]/85 group-hover:text-[#E12D67] truncate w-full text-center"><?php echo esc_html( $b['brand_fa'] ?? '' ); ?></span>
						</a>
					<?php endforeach; ?>
					<?php foreach ( $stories as $st ) : ?>
						<?php $img_url = $st['img']['url'] ?? arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ); ?>
						<button type="button" class="js-arka-open-story group flex flex-col items-center gap-2 shrink-0 w-[72px]" data-title="<?php echo esc_attr( $st['title'] ?? '' ); ?>" data-caption="<?php echo esc_attr( $st['caption'] ?? '' ); ?>" data-img="<?php echo esc_url( $img_url ); ?>">
							<div class="w-16 h-16 rounded-full p-[2.5px] bg-gradient-to-tr from-[#E12D67] via-[#FF7D9C] to-[#FFD2DD] transition-transform duration-200 group-hover:-translate-y-0.5">
								<div class="w-full h-full rounded-full overflow-hidden border-2 border-white bg-[#FAF6F7]">
									<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $st['title'] ?? '' ); ?>" class="w-full h-full object-cover" />
								</div>
							</div>
							<span class="text-[11px] font-semibold text-[#17171A]/75 group-hover:text-[#E12D67] truncate w-full text-center"><?php echo esc_html( $st['title'] ?? '' ); ?></span>
						</button>
					<?php endforeach; ?>
				</div>
				<button type="button" class="js-arka-rail-scroll hidden md:flex w-8 h-8 rounded-full border border-black/10 bg-white shadow-xs items-center justify-center shrink-0 hover:border-[#E12D67]" data-dir="next" aria-label="بعدی">
					<?php echo arka_svg_icon( 'chevron-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			</div>
		</section>
		<?php
	}
}

/**
 * Widget 2: Full-Width 3-Slide Interactive Campaign Hero Slider.
 */
class Classic_Hero_Slider_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_hero_slider'; }
	public function get_title(): string { return esc_html__( 'اسلایدر کمپین هیرو مارکت کلاسیک', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-slides'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'hero_slides_sec', [ 'label' => esc_html__( 'اسلایدهای کمپین', 'arka-beauty' ) ] );
		$this->add_control( 'cta_primary', [ 'label' => 'دکمه اول', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده و خرید محصول' ] );
		$this->add_control( 'cta_secondary', [ 'label' => 'دکمه دوم', 'type' => Controls_Manager::TEXT, 'default' => 'همه محصولات' ] );

		$rep = new Repeater();
		$rep->add_control( 'en', [ 'label' => 'عنوان بزرگ لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'SOLARIS BEAUTY' ] );
		$rep->add_control( 'subEn', [ 'label' => 'زیرتیتر لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'MASCARA & EYE STUDIO' ] );
		$rep->add_control( 'title', [ 'label' => 'عنوان فارسی', 'type' => Controls_Manager::TEXT, 'default' => 'ریمل حجم‌دهنده و بلندکننده سولاریس' ] );
		$rep->add_control( 'desc', [ 'label' => 'توضیح', 'type' => Controls_Manager::TEXTAREA, 'default' => 'مخملی، ضدآب ۲۴ ساعته و بدون ریزش زیر چشم' ] );
		$rep->add_control( 'bg', [ 'label' => 'گرادینت پس‌زمینه CSS', 'type' => Controls_Manager::TEXT, 'default' => 'linear-gradient(125deg, #EAD8C5 0%, #F5EAE0 48%, #DCC4AF 100%)' ] );
		$rep->add_control( 'color', [ 'label' => 'رنگ متن', 'type' => Controls_Manager::COLOR, 'default' => '#1F1A17' ] );
		$rep->add_control( 'img', [ 'label' => 'تصویر اسلاید', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'eye_mascara_palette_1796331967717.jpg' ) ] ] );
		$this->add_control( 'slides', [
			'label'       => 'لیست اسلایدها',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[
					'en'    => 'SOLARIS BEAUTY',
					'subEn' => 'MASCARA & EYE STUDIO',
					'title' => 'ریمل حجم‌دهنده و بلندکننده سولاریس',
					'desc'  => 'مخملی، ضدآب ۲۴ ساعته و بدون ریزش زیر چشم',
					'bg'    => 'linear-gradient(125deg, #EAD8C5 0%, #F5EAE0 48%, #DCC4AF 100%)',
					'color' => '#1F1A17',
					'img'   => [ 'url' => arka_theme_img( 'eye_mascara_palette_1796331967717.jpg' ) ],
				],
				[
					'en'    => 'VELVET ROSE',
					'subEn' => 'MATTE SILK LIPSTICK',
					'title' => 'رژلب جامد مخملی وِلوِت رُز',
					'desc'  => 'پیگمنت غنی در یک حرکت با کره شی ارگانیک',
					'bg'    => 'linear-gradient(125deg, #F6DFE5 0%, #FDF2F5 50%, #EECBD4 100%)',
					'color' => '#4A1523',
					'img'   => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
				],
				[
					'en'    => 'AQUA BOTANICA',
					'subEn' => 'HYALURONIC GLOW SERUM',
					'title' => 'سرم آبرسان سه‌لایه آکوا بوتانیکا',
					'desc'  => 'جذب فوری بدون چسبندگی مناسب انواع پوست',
					'bg'    => 'linear-gradient(125deg, #DCEEEE 0%, #F2F9F9 50%, #C7E3E3 100%)',
					'color' => '#12363A',
					'img'   => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ],
				],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$raw      = ! empty( $s['slides'] ) ? $s['slides'] : [];
		$slides   = [];
		foreach ( $raw as $item ) {
			$slides[] = [
				'en'    => $item['en'] ?? '',
				'subEn' => $item['subEn'] ?? '',
				'title' => $item['title'] ?? '',
				'desc'  => $item['desc'] ?? '',
				'bg'    => $item['bg'] ?? 'linear-gradient(125deg, #EAD8C5 0%, #F5EAE0 48%, #DCC4AF 100%)',
				'color' => $item['color'] ?? '#1F1A17',
				'img'   => $item['img']['url'] ?? arka_theme_img( 'eye_mascara_palette_1796331967717.jpg' ),
			];
		}
		$first = $slides[0] ?? [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 pt-6 pb-2">
			<div class="js-arka-cls-slider relative rounded-[28px] overflow-hidden min-h-[290px] sm:min-h-[360px] lg:min-h-[410px] border border-black/[0.06] flex items-center transition-colors duration-500" style="background: <?php echo esc_attr( $first['bg'] ?? '' ); ?>;" data-slides="<?php echo esc_attr( wp_json_encode( $slides ) ); ?>">
				<div class="pointer-events-none absolute inset-0 opacity-30">
					<img src="<?php echo esc_url( $first['img'] ?? '' ); ?>" alt="<?php echo esc_attr( $first['title'] ?? '' ); ?>" class="js-cls-slide-bg w-full h-full object-cover object-center mix-blend-multiply" />
				</div>
				<div class="relative z-10 w-full grid grid-cols-1 md:grid-cols-12 items-center gap-6 px-7 sm:px-14 lg:px-20 py-10">
					<div class="js-cls-slide-copy md:col-span-7 space-y-3 text-right" style="color: <?php echo esc_attr( $first['color'] ?? '#1F1A17' ); ?>;">
						<p class="js-cls-slide-en font-latin-sans text-3xl sm:text-5xl lg:text-[3.4rem] font-light tracking-[0.14em] uppercase leading-tight"><?php echo esc_html( $first['en'] ?? '' ); ?></p>
						<p class="js-cls-slide-suben font-latin-sans text-xs sm:text-sm tracking-[0.28em] uppercase opacity-75"><?php echo esc_html( $first['subEn'] ?? '' ); ?></p>
						<h1 class="js-cls-slide-title text-lg sm:text-2xl font-extrabold pt-1"><?php echo esc_html( $first['title'] ?? '' ); ?></h1>
						<p class="js-cls-slide-desc text-xs sm:text-sm opacity-80 max-w-md leading-relaxed"><?php echo esc_html( $first['desc'] ?? '' ); ?></p>
						<div class="flex flex-wrap items-center gap-3 pt-3">
							<a href="<?php echo esc_url( $shop_url ); ?>" class="h-10 px-6 rounded-full bg-[#111113] hover:bg-[#E12D67] text-white text-xs font-bold inline-flex items-center transition-colors"><?php echo esc_html( $s['cta_primary'] ?: 'مشاهده و خرید محصول' ); ?></a>
							<a href="<?php echo esc_url( $shop_url ); ?>" class="h-10 px-5 rounded-full bg-white/85 hover:bg-white text-[#111113] text-xs font-bold border border-black/10 inline-flex items-center transition-colors"><?php echo esc_html( $s['cta_secondary'] ?: 'همه محصولات' ); ?></a>
						</div>
					</div>
					<div class="md:col-span-5 flex items-center justify-center">
						<div class="relative w-full max-w-[360px] aspect-[4/3] rounded-[24px] overflow-hidden border-2 border-white/85 shadow-[0_24px_55px_-20px_rgba(17,17,19,0.28)] bg-white">
							<img src="<?php echo esc_url( $first['img'] ?? '' ); ?>" alt="<?php echo esc_attr( $first['title'] ?? '' ); ?>" class="js-cls-slide-photo w-full h-full object-cover" />
						</div>
					</div>
				</div>
				<button type="button" class="js-cls-prev hidden sm:flex absolute right-4 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-[#111113] shadow-sm items-center justify-center z-20" aria-label="قبلی">
					<?php echo arka_svg_icon( 'chevron-right', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<button type="button" class="js-cls-next hidden sm:flex absolute left-4 top-1/2 -translate-y-1/2 w-9 h-9 rounded-full bg-white/80 hover:bg-white text-[#111113] shadow-sm items-center justify-center z-20" aria-label="بعدی">
					<?php echo arka_svg_icon( 'chevron-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<div class="absolute bottom-3.5 inset-x-0 flex items-center justify-center gap-1.5 z-20">
					<?php foreach ( $slides as $idx => $sl ) : ?>
						<button type="button" data-index="<?php echo esc_attr( (string) $idx ); ?>" aria-label="اسلاید" class="js-cls-dot h-2 rounded-full transition-all <?php echo 0 === $idx ? 'w-6 bg-[#111113]' : 'w-2 bg-[#111113]/25'; ?>"></button>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
		<?php
	}
}

/**
 * Widget 3: 8 Category Square Tiles Strip ("دسته‌ها").
 */
class Classic_Category_Tiles_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_category_tiles'; }
	public function get_title(): string { return esc_html__( 'دسته‌بندی‌های مربعی مارکت (دسته‌ها)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-gallery-grid'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'cats_sec', [ 'label' => esc_html__( 'تایل‌های دسته‌بندی', 'arka-beauty' ) ] );
		$this->add_control( 'heading', [ 'label' => 'تیتر بخش', 'type' => Controls_Manager::TEXT, 'default' => 'دسته‌ها' ] );
		$this->add_control( 'cta_text', [ 'label' => 'دکمه مشاهده همه', 'type' => Controls_Manager::TEXT, 'default' => 'نمایش همه' ] );

		$rep = new Repeater();
		$rep->add_control( 'title', [ 'label' => 'عنوان دسته', 'type' => Controls_Manager::TEXT, 'default' => 'لب و رژلب' ] );
		$rep->add_control( 'slug', [ 'label' => 'نامک دسته (Slug)', 'type' => Controls_Manager::TEXT, 'default' => 'lips' ] );
		$rep->add_control( 'img', [ 'label' => 'تصویر دسته', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ] );
		$this->add_control( 'categories', [
			'label'       => 'لیست دسته‌ها',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'title' => 'لب و رژلب', 'slug' => 'lips', 'img' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ] ],
				[ 'title' => 'آرایش چشم', 'slug' => 'eyes', 'img' => [ 'url' => arka_theme_img( 'eye_mascara_palette_1796331967717.jpg' ) ] ],
				[ 'title' => 'پوست و کرم‌پودر', 'slug' => 'face', 'img' => [ 'url' => arka_theme_img( 'foundation_concealer_studio_1796331968780.jpg' ) ] ],
				[ 'title' => 'مراقبت پوست', 'slug' => 'skincare', 'img' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ],
				[ 'title' => 'عطر و ادکلن', 'slug' => 'fragrance', 'img' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ] ],
				[ 'title' => 'ناخن و ابزار', 'slug' => 'nails', 'img' => [ 'url' => arka_theme_img( 'nail_tools_brushes_1796331970023.jpg' ) ] ],
				[ 'title' => 'رژگونه و پودر', 'slug' => 'tools', 'img' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ] ],
				[ 'title' => 'پکیج و هدیه', 'slug' => 'sets', 'img' => [ 'url' => arka_theme_img( 'luxury_gift_set_1796331970349.jpg' ) ] ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$cats     = ! empty( $s['categories'] ) ? $s['categories'] : [];
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-4">
			<div class="flex items-center justify-between mb-4">
				<div class="flex items-center gap-2.5">
					<span class="w-8 h-8 rounded-xl bg-[#FFF2F5] border border-[#F8D6E0] flex items-center justify-center text-[#E12D67]">
						<?php echo arka_svg_icon( 'layers', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<h2 class="text-base sm:text-lg font-extrabold text-[#111113]"><?php echo esc_html( $s['heading'] ?: 'دسته‌ها' ); ?></h2>
				</div>
				<a href="<?php echo esc_url( $shop_url ); ?>" class="text-xs font-bold text-[#17171A]/75 hover:text-[#E12D67] flex items-center gap-1">
					<span><?php echo esc_html( $s['cta_text'] ?: 'نمایش همه' ); ?></span>
					<?php echo arka_svg_icon( 'chevron-left', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
			<div class="flex items-start justify-start lg:justify-between gap-3.5 overflow-x-auto no-scrollbar pb-2">
				<?php foreach ( $cats as $c ) : ?>
					<?php $img = $c['img']['url'] ?? arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ); ?>
					<a href="<?php echo esc_url( add_query_arg( 'cat', $c['slug'] ?? '', $shop_url ) ); ?>" class="group flex flex-col items-center gap-2 shrink-0 w-[112px] sm:w-[132px]">
						<div class="w-full aspect-square rounded-2xl bg-[#FFF6F8] border border-[#F6DDE4] group-hover:border-[#E12D67]/50 p-1.5 overflow-hidden transition-all">
							<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $c['title'] ?? '' ); ?>" class="w-full h-full object-cover rounded-xl transition-transform duration-300 group-hover:scale-105" />
						</div>
						<span class="text-xs font-bold text-[#17171A] group-hover:text-[#E12D67] transition-colors text-center"><?php echo esc_html( $c['title'] ?? '' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		</section>
		<?php
	}
}

/**
 * Widget 4: Amazing Deals Shelf ("پیشنهادات شگفت‌انگیز").
 */
class Classic_Deal_Shelf_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_deal_shelf'; }
	public function get_title(): string { return esc_html__( 'باکس پیشنهادات شگفت‌انگیز مارکت', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-price-table'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'deal_sec', [ 'label' => esc_html__( 'تنظیمات باکس تخفیف', 'arka-beauty' ) ] );
		$this->add_control( 'title_top', [ 'label' => 'خط اول تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'پیشنهادات' ] );
		$this->add_control( 'title_highlight', [ 'label' => 'خط دوم (رنگی)', 'type' => Controls_Manager::TEXT, 'default' => 'شگفت‌انگیز' ] );
		$this->add_control( 'accent_color', [ 'label' => 'رنگ باکس درصد', 'type' => Controls_Manager::COLOR, 'default' => '#E12D67' ] );
		$this->add_control( 'cta_text', [ 'label' => 'متن دکمه', 'type' => Controls_Manager::TEXT, 'default' => 'نمایش همه' ] );
		$this->add_control( 'limit', [ 'label' => 'تعداد محصولات تخفیف‌دار', 'type' => Controls_Manager::NUMBER, 'default' => 8, 'min' => 2, 'max' => 12 ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$limit    = max( 2, min( 12, (int) ( $s['limit'] ?? 8 ) ) );
		$accent   = $s['accent_color'] ?: '#E12D67';
		$products = function_exists( 'arka_query_products' ) ? arka_query_products( [ 'demo' => 'classic', 'on_sale' => true, 'limit' => $limit ] ) : [];
		$fallback = [];
		if ( empty( $products ) && function_exists( 'arka_get_sample_products' ) ) {
			$all_samples = arka_get_sample_products( 'classic' );
			$sale_only   = array_values( array_filter( $all_samples, static fn( $it ) => ! empty( $it['sale_price'] ) ) );
			$fallback    = array_slice( ! empty( $sale_only ) ? $sale_only : $all_samples, 0, $limit );
		}
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-4">
			<div class="rounded-[28px] bg-[#F7F7F9] border border-black/[0.05] p-4 sm:p-5 flex gap-4 overflow-x-auto no-scrollbar items-stretch">
				<div class="w-[180px] sm:w-[210px] shrink-0 rounded-2xl bg-gradient-to-b from-[#FFFFFF] via-[#FFF4F7] to-[#FFE4EC] border border-[#F5CBD6] p-5 flex flex-col items-center justify-between text-center">
					<div class="space-y-1">
						<p class="text-lg font-black text-[#111113] leading-tight"><?php echo esc_html( $s['title_top'] ?: 'پیشنهادات' ); ?></p>
						<p class="text-lg font-black leading-tight" style="color: <?php echo esc_attr( $accent ); ?>;"><?php echo esc_html( $s['title_highlight'] ?: 'شگفت‌انگیز' ); ?></p>
					</div>
					<div class="w-20 h-20 rounded-full text-white shadow-lg flex items-center justify-center my-4" style="background: linear-gradient(135deg, #B81D4D, <?php echo esc_attr( $accent ); ?>);">
						<?php echo arka_svg_icon( 'percent', 'w-9 h-9' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="text-xs font-extrabold text-[#111113] hover:text-[#E12D67] flex items-center gap-1">
						<span><?php echo esc_html( $s['cta_text'] ?: 'نمایش همه' ); ?></span>
						<?php echo arka_svg_icon( 'chevron-left', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
				<?php if ( ! empty( $products ) ) : ?>
					<?php foreach ( $products as $p ) : ?>
						<div class="w-[210px] sm:w-[235px] shrink-0">
							<?php arka_render_product_card_html( $p, [], 'classic' ); ?>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<?php foreach ( $fallback as $fb ) : ?>
						<div class="w-[210px] sm:w-[235px] shrink-0">
							<?php arka_render_product_card_html( null, $fb, 'classic' ); ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}

/**
 * Widget 5: Wide Coral-Pink Festival / Bottom Promo Banner.
 */
class Classic_Festival_Banner_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_festival_banner'; }
	public function get_title(): string { return esc_html__( 'بنر سراسری جشنواره و پروموی مارکت', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-call-to-action'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'fest_sec', [ 'label' => esc_html__( 'محتوا و تصاویر بنر', 'arka-beauty' ) ] );
		$this->add_control( 'variant', [
			'label'   => 'نوع بنر',
			'type'    => Controls_Manager::SELECT,
			'default' => 'festival',
			'options' => [
				'festival' => 'بنر بالایی با ۳ تصویر چرخیده',
				'bottom'   => 'بنر پایینی تمیز',
			],
		] );
		$this->add_control( 'badge_text', [ 'label' => 'متن نشان بالا', 'type' => Controls_Manager::TEXT, 'default' => 'جشنواره فصلی زیبایی آرکا' ] );
		$this->add_control( 'headline', [ 'label' => 'تیتر اصلی', 'type' => Controls_Manager::TEXT, 'default' => 'تا ۷۰٪ تخفیف ویژه منتخب محصولات' ] );
		$this->add_control( 'cta_text', [ 'label' => 'متن دکمه', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده تخفیف‌ها' ] );
		$this->add_control( 'img_1', [ 'label' => 'تصویر ۱', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ], 'condition' => [ 'variant' => 'festival' ] ] );
		$this->add_control( 'img_2', [ 'label' => 'تصویر ۲', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'blush_powder_compact_1796331969770.jpg' ) ], 'condition' => [ 'variant' => 'festival' ] ] );
		$this->add_control( 'img_3', [ 'label' => 'تصویر ۳', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ], 'condition' => [ 'variant' => 'festival' ] ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$variant  = $s['variant'] ?? 'festival';
		if ( 'bottom' === $variant ) :
			?>
			<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-4">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="rounded-[28px] overflow-hidden bg-gradient-to-r from-[#FF7B98] via-[#FFA4B8] to-[#FF8EA7] px-6 sm:px-14 py-7 sm:py-8 flex flex-col md:flex-row items-center justify-between gap-5">
					<div class="text-center md:text-right space-y-1">
						<p class="text-xs font-bold text-white/90"><?php echo esc_html( $s['badge_text'] ?: 'بسته‌بندی هدیه رایگان + تضمین اصالت' ); ?></p>
						<h3 class="text-xl sm:text-3xl font-black text-white"><?php echo esc_html( $s['headline'] ?: 'فروشگاه تخصصی آرکا بیوتی — همیشه با بهترین قیمت' ); ?></h3>
					</div>
					<span class="h-10 px-6 rounded-full bg-[#111113] text-white text-xs font-bold flex items-center gap-2 shrink-0">
						<span><?php echo esc_html( $s['cta_text'] ?: 'ورود به همه محصولات' ); ?></span>
						<?php echo arka_svg_icon( 'chevron-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
				</a>
			</section>
		<?php else : ?>
			<?php
			$i1 = $s['img_1']['url'] ?? arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
			$i2 = $s['img_2']['url'] ?? arka_theme_img( 'blush_powder_compact_1796331969770.jpg' );
			$i3 = $s['img_3']['url'] ?? arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' );
			?>
			<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-4">
				<a href="<?php echo esc_url( $shop_url ); ?>" class="group relative rounded-[28px] overflow-hidden bg-gradient-to-l from-[#FF8EA7] via-[#FFA4B8] to-[#FF7B98] px-6 sm:px-14 py-7 sm:py-9 flex flex-col md:flex-row items-center justify-between gap-6 shadow-sm hover:shadow-md transition-shadow">
					<div class="flex items-center gap-3">
						<div class="w-20 h-20 rounded-2xl overflow-hidden border-2 border-white/75 shadow-sm -rotate-3 group-hover:rotate-0 transition-transform">
							<img src="<?php echo esc_url( $i1 ); ?>" alt="" class="w-full h-full object-cover" />
						</div>
						<div class="hidden sm:block w-20 h-20 rounded-2xl overflow-hidden border-2 border-white/75 shadow-sm rotate-3 group-hover:rotate-0 transition-transform">
							<img src="<?php echo esc_url( $i2 ); ?>" alt="" class="w-full h-full object-cover" />
						</div>
					</div>
					<div class="text-center space-y-1.5">
						<div class="inline-flex items-center gap-2 bg-white/90 text-[#E12D67] px-3.5 py-1 rounded-full text-xs font-extrabold">
							<?php echo arka_svg_icon( 'tag', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span><?php echo esc_html( $s['badge_text'] ?: 'جشنواره فصلی زیبایی آرکا' ); ?></span>
						</div>
						<h2 class="text-2xl sm:text-4xl font-black text-white drop-shadow-xs"><?php echo esc_html( $s['headline'] ?: 'تا ۷۰٪ تخفیف ویژه منتخب محصولات' ); ?></h2>
					</div>
					<div class="flex items-center gap-3">
						<span class="px-5 py-2.5 rounded-full bg-white text-[#111113] group-hover:bg-[#111113] group-hover:text-white text-xs font-extrabold transition-colors"><?php echo esc_html( $s['cta_text'] ?: 'مشاهده تخفیف‌ها' ); ?></span>
						<div class="hidden sm:block w-20 h-20 rounded-2xl overflow-hidden border-2 border-white/75 shadow-sm rotate-3 group-hover:rotate-0 transition-transform">
							<img src="<?php echo esc_url( $i3 ); ?>" alt="" class="w-full h-full object-cover" />
						</div>
					</div>
				</a>
			</section>
			<?php
		endif;
	}
}

/**
 * Widget 6: Dual Split Lifestyle Brand Banners (Customizable Repeater + Presets).
 */
class Classic_Dual_Banners_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_dual_banners'; }
	public function get_title(): string { return esc_html__( 'بنرهای دوتایی معرفی برند مارکت', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-columns'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'dual_sec', [ 'label' => esc_html__( 'تنظیمات بنرهای دوتایی', 'arka-beauty' ) ] );
		$this->add_control( 'pair', [
			'label'   => 'حالت داده بنرها',
			'type'    => Controls_Manager::SELECT,
			'default' => 'custom',
			'options' => [
				'custom' => 'ویرایش دستی بنرها با لیست زیر (پیشنهادی)',
				'pair1'  => 'پیش‌فرض ۱: آکوا بوتانیکا + وِلوِت رُز',
				'pair2'  => 'پیش‌فرض ۲: مه‌رخ + دِل‌کُور',
			],
		] );
		$this->add_control( 'cta_label', [ 'label' => 'متن دکمه روی کارت', 'type' => Controls_Manager::TEXT, 'default' => 'مشاهده و خرید محصولات' ] );

		$rep = new Repeater();
		$rep->add_control( 'brand', [ 'label' => 'نام برند (فیلتر فروشگاه)', 'type' => Controls_Manager::TEXT, 'default' => 'آکوا بوتانیکا' ] );
		$rep->add_control( 'latin', [ 'label' => 'عنوان لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'AQUA BOTANICA' ] );
		$rep->add_control( 'subLatin', [ 'label' => 'زیرعنوان لاتین', 'type' => Controls_Manager::TEXT, 'default' => 'SCIENCE OF HYDRATION' ] );
		$rep->add_control( 'headline', [ 'label' => 'تیتر فارسی', 'type' => Controls_Manager::TEXT, 'default' => 'راز شادابی و جوانی در دل طبیعت' ] );
		$rep->add_control( 'sub', [ 'label' => 'متن توضیح', 'type' => Controls_Manager::TEXTAREA, 'default' => 'مراقبت از پوست با سرم‌های هیالورونیک و ضدآفتاب تخصصی' ] );
		$rep->add_control( 'bg', [ 'label' => 'گرادینت پس‌زمینه CSS', 'type' => Controls_Manager::TEXT, 'default' => 'linear-gradient(110deg, #E2E6C5 0%, #F2F4E3 60%, #E7ECD1 100%)' ] );
		$rep->add_control( 'btn', [ 'label' => 'رنگ دکمه', 'type' => Controls_Manager::COLOR, 'default' => '#2E3A24' ] );
		$rep->add_control( 'img', [ 'label' => 'تصویر برند', 'type' => Controls_Manager::MEDIA, 'default' => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ] ] );
		$this->add_control( 'banners', [
			'label'       => 'کارت‌های بنر',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ brand }}}',
			'default'     => [
				[
					'brand'    => 'آکوا بوتانیکا',
					'latin'    => 'AQUA BOTANICA',
					'subLatin' => 'SCIENCE OF HYDRATION',
					'headline' => 'راز شادابی و جوانی در دل طبیعت',
					'sub'      => 'مراقبت از پوست با سرم‌های هیالورونیک و ضدآفتاب تخصصی',
					'bg'       => 'linear-gradient(110deg, #E2E6C5 0%, #F2F4E3 60%, #E7ECD1 100%)',
					'btn'      => '#2E3A24',
					'img'      => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ],
				],
				[
					'brand'    => 'وِلوِت رُز',
					'latin'    => 'VELVET ROSE',
					'subLatin' => 'NATURAL BEAUTY',
					'headline' => 'راز زیبایی طبیعی و بی‌نقص',
					'sub'      => 'مجموعه محصولات آرایشی مات، کرم‌پودر و رژگونه سبک',
					'bg'       => 'linear-gradient(110deg, #DFD0BD 0%, #EFE6DA 60%, #E6D8C8 100%)',
					'btn'      => '#3D352E',
					'img'      => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
				],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$pair     = $s['pair'] ?? 'custom';
		$cta      = $s['cta_label'] ?: 'مشاهده و خرید محصولات';

		if ( 'pair1' === $pair ) {
			$banners = [
				[
					'brand'    => 'آکوا بوتانیکا',
					'latin'    => 'AQUA BOTANICA',
					'subLatin' => 'SCIENCE OF HYDRATION',
					'headline' => 'راز شادابی و جوانی در دل طبیعت',
					'sub'      => 'مراقبت از پوست با سرم‌های هیالورونیک و ضدآفتاب تخصصی',
					'bg'       => 'linear-gradient(110deg, #E2E6C5 0%, #F2F4E3 60%, #E7ECD1 100%)',
					'btn'      => '#2E3A24',
					'img'      => [ 'url' => arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' ) ],
				],
				[
					'brand'    => 'وِلوِت رُز',
					'latin'    => 'VELVET ROSE',
					'subLatin' => 'NATURAL BEAUTY',
					'headline' => 'راز زیبایی طبیعی و بی‌نقص',
					'sub'      => 'مجموعه محصولات آرایشی مات، کرم‌پودر و رژگونه سبک',
					'bg'       => 'linear-gradient(110deg, #DFD0BD 0%, #EFE6DA 60%, #E6D8C8 100%)',
					'btn'      => '#3D352E',
					'img'      => [ 'url' => arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' ) ],
				],
			];
		} elseif ( 'pair2' === $pair ) {
			$banners = [
				[
					'brand'    => 'مه‌رخ',
					'latin'    => 'MAHROKH',
					'subLatin' => 'BOTANICAL CARE',
					'headline' => 'تجربه‌ای طبیعی از لطافت و طراوت پوست',
					'sub'      => 'مراقبت روزانه با روغن‌ها و ماسک‌های گیاهی ملایم',
					'bg'       => 'linear-gradient(110deg, #D5E8D4 0%, #EAF4EA 60%, #DCECD9 100%)',
					'btn'      => '#1C5B36',
					'img'      => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ],
				],
				[
					'brand'    => 'دِل‌کُور',
					'latin'    => 'DELCOUR',
					'subLatin' => 'MAISON DE PARFUM',
					'headline' => 'امضای ماندگار عطرهای گل و کهربا',
					'sub'      => 'ادوپرفیوم‌های غلیظ با ماندگاری بالا برای روز و شب',
					'bg'       => 'linear-gradient(110deg, #DBE2CA 0%, #EFF3E6 60%, #E3EAD3 100%)',
					'btn'      => '#38462A',
					'img'      => [ 'url' => arka_theme_img( 'botanical_fragrance_editorial_1796322818680.jpg' ) ],
				],
			];
		} else {
			$banners = ! empty( $s['banners'] ) ? $s['banners'] : [];
		}
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-4 grid grid-cols-1 md:grid-cols-2 gap-5">
			<?php foreach ( $banners as $b ) : ?>
				<?php
				$img_url = is_array( $b['img'] ?? null ) ? ( $b['img']['url'] ?? '' ) : (string) ( $b['img'] ?? '' );
				if ( ! $img_url ) {
					$img_url = arka_theme_img( 'skincare_serum_editorial_1796322818503.jpg' );
				}
				?>
				<a href="<?php echo esc_url( add_query_arg( 'brand', $b['brand'] ?? '', $shop_url ) ); ?>" style="background: <?php echo esc_attr( $b['bg'] ?? '' ); ?>;" class="group relative rounded-[26px] overflow-hidden border border-black/[0.06] p-6 sm:p-8 flex items-center justify-between gap-4 min-h-[210px]">
					<div class="space-y-2.5 text-right max-w-[60%] z-10">
						<div>
							<p class="font-latin-sans text-2xl sm:text-3xl font-light tracking-[0.14em] text-[#111113]"><?php echo esc_html( $b['latin'] ?? '' ); ?></p>
							<p class="font-latin-sans text-[10px] tracking-[0.22em] text-[#17171A]/55"><?php echo esc_html( $b['subLatin'] ?? '' ); ?></p>
						</div>
						<h3 class="text-base sm:text-lg font-extrabold text-[#111113] leading-snug"><?php echo esc_html( $b['headline'] ?? '' ); ?></h3>
						<p class="text-xs text-[#17171A]/70 line-clamp-2"><?php echo esc_html( $b['sub'] ?? '' ); ?></p>
						<span style="background-color: <?php echo esc_attr( $b['btn'] ?? '#111113' ); ?>;" class="inline-flex items-center gap-1.5 h-9 px-4 rounded-full text-white text-xs font-bold group-hover:opacity-90 transition-opacity mt-1">
							<span><?php echo esc_html( $cta ); ?></span>
							<?php echo arka_svg_icon( 'chevron-left', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
					</div>
					<div class="w-28 h-36 sm:w-36 sm:h-44 rounded-2xl overflow-hidden bg-white/60 border border-white shrink-0 shadow-sm group-hover:scale-105 transition-transform duration-500">
						<img src="<?php echo esc_url( $img_url ); ?>" alt="<?php echo esc_attr( $b['brand'] ?? '' ); ?>" class="w-full h-full object-cover" />
					</div>
				</a>
			<?php endforeach; ?>
		</section>
		<?php
	}
}

/**
 * Widget 7: Curated Brand / Category WooCommerce Product Shelf.
 */
class Classic_Brand_Shelves_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_brand_shelves'; }
	public function get_title(): string { return esc_html__( 'قفسه افقی محصولات برند (ووکامرس)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-products'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'shelf_sec', [ 'label' => esc_html__( 'تنظیمات قفسه محصولات', 'arka-beauty' ) ] );
		$this->add_control( 'heading', [ 'label' => 'نام برند / عنوان قفسه', 'type' => Controls_Manager::TEXT, 'default' => 'سولاریس' ] );
		$this->add_control( 'subtitle', [ 'label' => 'توضیح زیر عنوان', 'type' => Controls_Manager::TEXT, 'default' => 'لوازم آرایش چشم و چهره با پیگمنت حرفه‌ای' ] );
		$this->add_control( 'brand_filter', [ 'label' => 'فیلتر متای برند (اختیاری)', 'type' => Controls_Manager::TEXT, 'default' => 'سولاریس' ] );
		$this->add_control( 'limit', [ 'label' => 'تعداد محصولات', 'type' => Controls_Manager::NUMBER, 'default' => 6, 'min' => 2, 'max' => 12 ] );
		$this->add_control( 'only_sale', [ 'label' => 'فقط محصولات تخفیف‌دار', 'type' => Controls_Manager::SWITCHER, 'default' => 'no' ] );
		$this->add_control( 'cta_text', [ 'label' => 'متن دکمه مشاهده همه', 'type' => Controls_Manager::TEXT, 'default' => 'نمایش همه' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$heading  = $s['heading'] ?: 'سولاریس';
		$brand    = trim( (string) ( $s['brand_filter'] ?? '' ) );
		$limit    = max( 2, min( 12, (int) ( $s['limit'] ?? 6 ) ) );

		$args = [
			'demo'  => 'classic',
			'limit' => $limit,
		];
		if ( $brand ) {
			$args['brand'] = $brand;
		}
		if ( 'yes' === ( $s['only_sale'] ?? 'no' ) ) {
			$args['on_sale'] = true;
		}
		$products = function_exists( 'arka_query_products' ) ? arka_query_products( $args ) : [];
		if ( empty( $products ) && function_exists( 'arka_query_products' ) ) {
			$products = arka_query_products( [ 'demo' => 'classic', 'limit' => $limit ] );
		}
		$fallback = [];
		if ( empty( $products ) && function_exists( 'arka_get_sample_products' ) ) {
			$samples = arka_get_sample_products( 'classic' );
			if ( $brand ) {
				$matched = array_values( array_filter( $samples, static fn( $it ) => ( $it['brand'] ?? '' ) === $brand ) );
				$samples = ! empty( $matched ) ? $matched : $samples;
			}
			$fallback = array_slice( $samples, 0, $limit );
		}
		$view_url = $brand ? add_query_arg( 'brand', $brand, $shop_url ) : $shop_url;
		?>
		<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-4">
			<div class="flex items-center justify-between mb-4">
				<div class="flex items-center gap-2.5">
					<span class="w-8 h-8 rounded-xl bg-[#FFF2F5] border border-[#F8D6E0] flex items-center justify-center text-[#E12D67]">
						<?php echo arka_svg_icon( 'sparkles', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</span>
					<div>
						<h2 class="text-base sm:text-lg font-extrabold text-[#111113]"><?php echo esc_html( $heading ); ?></h2>
						<?php if ( ! empty( $s['subtitle'] ) ) : ?>
							<p class="text-[11px] text-[#17171A]/50"><?php echo esc_html( $s['subtitle'] ); ?></p>
						<?php endif; ?>
					</div>
				</div>
				<div class="flex items-center gap-2">
					<div class="hidden sm:flex items-center gap-1">
						<button type="button" class="js-arka-rail-scroll w-7 h-7 rounded-full border border-black/10 bg-white hover:border-[#E12D67] flex items-center justify-center text-[#111113]" data-dir="prev" aria-label="قبلی">
							<?php echo arka_svg_icon( 'chevron-right', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
						<button type="button" class="js-arka-rail-scroll w-7 h-7 rounded-full border border-black/10 bg-white hover:border-[#E12D67] flex items-center justify-center text-[#111113]" data-dir="next" aria-label="بعدی">
							<?php echo arka_svg_icon( 'chevron-left', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</button>
					</div>
					<a href="<?php echo esc_url( $view_url ); ?>" class="text-xs font-bold text-[#17171A]/75 hover:text-[#E12D67] flex items-center gap-1 transition-colors">
						<span><?php echo esc_html( $s['cta_text'] ?: 'نمایش همه' ); ?></span>
						<?php echo arka_svg_icon( 'chevron-left', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				</div>
			</div>
			<div class="js-arka-rail-track flex gap-4 overflow-x-auto no-scrollbar pb-2 snap-x snap-mandatory">
				<?php if ( ! empty( $products ) ) : ?>
					<?php foreach ( $products as $p ) : ?>
						<div class="w-[215px] sm:w-[238px] lg:w-[252px] shrink-0 snap-start">
							<?php arka_render_product_card_html( $p, [], 'classic' ); ?>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<?php foreach ( $fallback as $fb ) : ?>
						<div class="w-[215px] sm:w-[238px] lg:w-[252px] shrink-0 snap-start">
							<?php arka_render_product_card_html( null, $fb, 'classic' ); ?>
						</div>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</section>
		<?php
	}
}

/**
 * Widget 8: Quick Quiz & Routine CTA Box + 4-Item Trust Strip.
 */
class Classic_Action_Trust_Strip_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_classic_action_trust_strip'; }
	public function get_title(): string { return esc_html__( 'باکس مشاوره هوشمند و نوار اعتماد مارکت', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-info-box'; }
	public function get_categories(): array { return [ 'arka-studio-classic' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'quiz_box_sec', [ 'label' => esc_html__( 'باکس مشاوره هوشمند', 'arka-beauty' ) ] );
		$this->add_control( 'show_quiz', [ 'label' => 'نمایش باکس مشاوره', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->add_control( 'quiz_kicker', [ 'label' => 'روتیتر', 'type' => Controls_Manager::TEXT, 'default' => 'مشاوره هوشمند رنگ و مراقبت' ] );
		$this->add_control( 'quiz_title', [ 'label' => 'تیتر', 'type' => Controls_Manager::TEXT, 'default' => 'مطمئن نیستی کدام رنگ کرم‌پودر یا روتین پوست مناسب توست؟' ] );
		$this->add_control( 'quiz_btn_1', [ 'label' => 'دکمه اول', 'type' => Controls_Manager::TEXT, 'default' => 'تست رایگان پیدا کردن رنگ' ] );
		$this->add_control( 'quiz_btn_2', [ 'label' => 'دکمه دوم', 'type' => Controls_Manager::TEXT, 'default' => 'ساخت روتین شخصی' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'trust_strip_sec', [ 'label' => esc_html__( 'نوار ۴ گانه اعتماد مشتریان', 'arka-beauty' ) ] );
		$this->add_control( 'show_trust', [ 'label' => 'نمایش نوار اعتماد', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$rep = new Repeater();
		$rep->add_control( 'icon', [
			'label'   => 'آیکون',
			'type'    => Controls_Manager::SELECT,
			'default' => 'shield-check',
			'options' => [
				'shield-check' => 'سپر اصالت',
				'crown'        => 'تاج بهترین قیمت',
				'headphones'   => 'هدفون پشتیبانی',
				'truck'        => 'ارسال سریع',
			],
		] );
		$rep->add_control( 'title', [ 'label' => 'عنوان', 'type' => Controls_Manager::TEXT, 'default' => 'امنیت کامل' ] );
		$rep->add_control( 'sub', [ 'label' => 'توضیح', 'type' => Controls_Manager::TEXT, 'default' => 'دارای درگاه ایمن و مطمئن' ] );
		$this->add_control( 'trust_items', [
			'label'       => 'آیتم‌های اعتماد',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ title }}}',
			'default'     => [
				[ 'icon' => 'shield-check', 'title' => 'امنیت کامل', 'sub' => 'دارای درگاه ایمن و مطمئن' ],
				[ 'icon' => 'crown', 'title' => 'بهترین قیمت', 'sub' => 'تضمین بهترین قیمت بازار' ],
				[ 'icon' => 'headphones', 'title' => 'پشتیبانی خوب', 'sub' => 'همیشه آنلاین و پاسخگو' ],
				[ 'icon' => 'truck', 'title' => 'ارسال سریع', 'sub' => 'ارسال سریع و فوری به سراسر کشور' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$quiz_url = arka_get_demo_page_url( 'quiz', 'classic' );
		$shop_url = arka_get_demo_page_url( 'shop', 'classic' );
		$items    = ! empty( $s['trust_items'] ) ? $s['trust_items'] : [];
		?>
		<?php if ( 'yes' === ( $s['show_quiz'] ?? 'yes' ) ) : ?>
			<section class="max-w-[1440px] mx-auto px-4 lg:px-8 py-4">
				<div class="rounded-[24px] bg-[#FFF6F8] border border-[#F5D6DF] p-5 sm:p-7 flex flex-col sm:flex-row items-center justify-between gap-4">
					<div class="space-y-1 text-center sm:text-right">
						<p class="text-xs font-bold text-[#E12D67]"><?php echo esc_html( $s['quiz_kicker'] ?: 'مشاوره هوشمند رنگ و مراقبت' ); ?></p>
						<h3 class="text-base sm:text-xl font-extrabold text-[#111113]"><?php echo esc_html( $s['quiz_title'] ?: 'مطمئن نیستی کدام رنگ کرم‌پودر یا روتین پوست مناسب توست؟' ); ?></h3>
					</div>
					<div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
						<a href="<?php echo esc_url( $quiz_url ); ?>" class="h-10 px-5 rounded-full bg-[#E12D67] hover:bg-[#111113] text-white text-xs font-bold inline-flex items-center transition-colors"><?php echo esc_html( $s['quiz_btn_1'] ?: 'تست رایگان پیدا کردن رنگ' ); ?></a>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="h-10 px-5 rounded-full bg-white border border-black/10 hover:border-[#E12D67] text-[#111113] text-xs font-bold inline-flex items-center transition-colors"><?php echo esc_html( $s['quiz_btn_2'] ?: 'ساخت روتین شخصی' ); ?></a>
					</div>
				</div>
			</section>
		<?php endif; ?>

		<?php if ( 'yes' === ( $s['show_trust'] ?? 'yes' ) ) : ?>
			<section class="bg-[#F7F7F8] border-y border-black/[0.06] py-7">
				<div class="max-w-[1440px] mx-auto px-4 lg:px-8 grid grid-cols-2 lg:grid-cols-4 gap-6">
					<?php foreach ( $items as $it ) : ?>
						<div class="flex items-center justify-center sm:justify-start gap-3">
							<div class="w-11 h-11 rounded-2xl bg-white border border-black/[0.07] flex items-center justify-center text-[#111113] shrink-0">
								<?php echo arka_svg_icon( $it['icon'] ?? 'shield-check', 'w-5 h-5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</div>
							<div class="text-right">
								<p class="text-sm font-extrabold text-[#111113]"><?php echo esc_html( $it['title'] ?? '' ); ?></p>
								<p class="text-[11px] text-[#17171A]/60 mt-0.5"><?php echo esc_html( $it['sub'] ?? '' ); ?></p>
							</div>
						</div>
					<?php endforeach; ?>
				</div>
			</section>
		<?php endif; ?>
		<?php
	}
}
