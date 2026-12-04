<?php
/**
 * Modular, Drag-and-Drop Elementor Header & Footer Widgets
 * Category: «آرکا استودیو · هدر و فوتر المنتوری»
 * Compatible with Elementor Free Flexbox Containers (`arka-hf-row`).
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
 * Shared Skin Resolver Helper for Header & Footer Widgets.
 */
function arka_hf_resolve_skin( array $settings ): string {
	$skin = isset( $settings['skin_mode'] ) ? (string) $settings['skin_mode'] : 'auto';
	if ( in_array( $skin, [ 'modern', 'classic', 'glass' ], true ) ) {
		return $skin;
	}
	return function_exists( 'arka_get_active_demo' ) ? arka_get_active_demo() : 'modern';
}

/**
 * Widget 1: Top Announcement Bar (`arka_hf_announcement_bar`)
 */
class Arka_HF_Announcement_Bar_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_announcement_bar'; }
	public function get_title(): string { return esc_html__( 'نوار اطلاعیه بالای هدر', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-alert'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'ann_sec', [ 'label' => esc_html__( 'متن و رنگ نوار اطلاعیه', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'استایل دمو',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار بر اساس دموی فعال', 'modern' => 'مدرن', 'classic' => 'مارکت کلاسیک', 'glass' => 'لیکویید گلس' ],
		] );
		$this->add_control( 'text', [
			'label'   => 'متن اطلاعیه',
			'type'    => Controls_Manager::TEXTAREA,
			'default' => 'ارسال اکسپرس رایگان برای سفارش‌های بالای ۲٬۵۰۰٬۰۰۰ تومان · کد هدیه نخستین خرید: ARKA10',
		] );
		$this->add_control( 'bg_color', [ 'label' => 'رنگ پس‌زمینه', 'type' => Controls_Manager::COLOR, 'default' => '#17120F' ] );
		$this->add_control( 'text_color', [ 'label' => 'رنگ متن', 'type' => Controls_Manager::COLOR, 'default' => '#FBF8F4' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$skin     = arka_hf_resolve_skin( $s );
		$defaults = function_exists( 'arka_get_demo_defaults' ) ? arka_get_demo_defaults( $skin ) : [];
		$text     = ! empty( $s['text'] ) ? $s['text'] : ( $defaults['announcement'] ?? '' );
		$bg       = ! empty( $s['bg_color'] ) ? $s['bg_color'] : '#17120F';
		$color    = ! empty( $s['text_color'] ) ? $s['text_color'] : '#FBF8F4';
		?>
		<div class="w-full text-[11px] py-2 px-4 text-center font-normal tracking-wide" style="background-color: <?php echo esc_attr( $bg ); ?>; color: <?php echo esc_attr( $color ); ?>;">
			<?php echo esc_html( $text ); ?>
		</div>
		<?php
	}
}

/**
 * Widget 2: Brand Logo / Wordmark (`arka_hf_logo`)
 */
class Arka_HF_Logo_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_logo'; }
	public function get_title(): string { return esc_html__( 'لوگو و نشان برند هدر', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-site-logo'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'logo_sec', [ 'label' => esc_html__( 'لوگو و استایل برند', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'حالت لوگو',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار بر اساس دموی فعال', 'modern' => 'کپسولی با نشان آ (مدرن)', 'classic' => 'لوگوتایپ ARKA (مارکت)', 'glass' => 'متن دوحالته آکوا (گلس)' ],
		] );
		$this->add_control( 'brand_title', [ 'label' => 'نام برند / بخش اول', 'type' => Controls_Manager::TEXT, 'default' => 'آرکا بیوتی' ] );
		$this->add_control( 'brand_bold', [ 'label' => 'بخش دوم بولد (در حالت گلس)', 'type' => Controls_Manager::TEXT, 'default' => 'آکوا' ] );
		$this->add_control( 'badge_char', [ 'label' => 'حرف داخل مربع (در حالت مدرن)', 'type' => Controls_Manager::TEXT, 'default' => 'آ' ] );
		$this->add_control( 'link_url', [ 'label' => 'لینک دلخواه (خالی = صفحه اصلی)', 'type' => Controls_Manager::URL, 'default' => [ 'url' => '' ] ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$skin = arka_hf_resolve_skin( $s );
		$href = ! empty( $s['link_url']['url'] ) ? $s['link_url']['url'] : ( function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( 'home', $skin ) : home_url( '/' ) );

		if ( 'classic' === $skin ) :
			$wordmark = ! empty( $s['brand_title'] ) && 'آرکا بیوتی' !== $s['brand_title'] ? $s['brand_title'] : 'ARKA';
			?>
			<a href="<?php echo esc_url( $href ); ?>" class="flex items-center gap-2 whitespace-nowrap shrink-0">
				<span class="font-latin-sans text-2xl sm:text-[26px] font-black tracking-[0.14em] text-[#111113]"><?php echo esc_html( $wordmark ); ?></span>
			</a>
			<?php
		elseif ( 'glass' === $skin ) :
			$first = ! empty( $s['brand_title'] ) && 'آرکا بیوتی' !== $s['brand_title'] ? $s['brand_title'] : 'آرکا';
			$bold  = ! empty( $s['brand_bold'] ) ? $s['brand_bold'] : 'آکوا';
			?>
			<a href="<?php echo esc_url( $href ); ?>" class="text-xl sm:text-2xl font-light tracking-tight whitespace-nowrap shrink-0 text-[#0B1218]">
				<?php echo esc_html( $first ); ?> <span class="font-bold"><?php echo esc_html( $bold ); ?></span>
			</a>
			<?php
		else :
			$badge = ! empty( $s['badge_char'] ) ? $s['badge_char'] : 'آ';
			$title = ! empty( $s['brand_title'] ) ? $s['brand_title'] : 'آرکا بیوتی';
			?>
			<a href="<?php echo esc_url( $href ); ?>" class="flex items-center gap-2.5 text-lg sm:text-xl font-black tracking-tight text-[#17120F] whitespace-nowrap shrink-0 group">
				<span class="w-8 h-8 rounded-xl bg-[#17120F] group-hover:bg-[#C82854] text-white text-sm font-black flex items-center justify-center -rotate-6 group-hover:rotate-0 transition-all duration-300 shadow-sm"><?php echo esc_html( $badge ); ?></span>
				<span><?php echo esc_html( $title ); ?></span>
			</a>
			<?php
		endif;
	}
}

/**
 * Widget 3: Responsive Horizontal Navigation Menu (`arka_hf_nav_menu`)
 */
class Arka_HF_Nav_Menu_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_nav_menu'; }
	public function get_title(): string { return esc_html__( 'منوی ناوبری هدر (قابل چیدمان و ویرایش)', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-nav-menu'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'nav_sec', [ 'label' => esc_html__( 'تنظیمات منو و لینک‌ها', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'استایل لینک‌ها',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار بر اساس دموی فعال', 'modern' => 'کپسولی مدرن', 'classic' => 'نوار مارکت کلاسیک', 'glass' => 'شفاف لیکویید گلس' ],
		] );
		$this->add_control( 'use_wp_menu', [
			'label'   => 'استفاده از فهرست وردپرس دمو (در صورت تعریف)',
			'type'    => Controls_Manager::SWITCHER,
			'default' => '',
		] );
		$this->add_control( 'show_cat_btn', [
			'label'   => 'نمایش دکمه «دسته‌بندی‌ها» (ویژه مارکت کلاسیک)',
			'type'    => Controls_Manager::SWITCHER,
			'default' => '',
		] );
		$this->add_control( 'cat_btn_label', [
			'label'     => 'متن دکمه دسته‌بندی',
			'type'      => Controls_Manager::TEXT,
			'default'   => 'دسته‌بندی‌ها',
			'condition' => [ 'show_cat_btn' => 'yes' ],
		] );

		$rep = new Repeater();
		$rep->add_control( 'label', [ 'label' => 'عنوان لینک', 'type' => Controls_Manager::TEXT, 'default' => 'فروشگاه' ] );
		$rep->add_control( 'page_key', [
			'label'   => 'برگه مقصد',
			'type'    => Controls_Manager::SELECT,
			'default' => 'shop',
			'options' => [
				'home'      => 'صفحه اصلی',
				'shop'      => 'فروشگاه',
				'quiz'      => 'آزمون کشف رنگ',
				'about'     => 'درباره ما',
				'contact'   => 'تماس با ما',
				'faq'       => 'پرسش‌های متداول',
				'myaccount' => 'حساب کاربری',
				'cart'      => 'سبد خرید',
				'custom'    => 'لینک دلخواه',
			],
		] );
		$rep->add_control( 'custom_url', [
			'label'     => 'لینک دلخواه',
			'type'      => Controls_Manager::URL,
			'default'   => [ 'url' => '' ],
			'condition' => [ 'page_key' => 'custom' ],
		] );

		$this->add_control( 'links', [
			'label'       => esc_html__( 'آیتم‌های منو (قابل جابه‌جایی با کشیدن)', 'arka-beauty' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ label }}}',
			'default'     => [
				[ 'label' => 'فروشگاه', 'page_key' => 'shop' ],
				[ 'label' => 'آزمون کشف رنگ', 'page_key' => 'quiz' ],
				[ 'label' => 'درباره ما', 'page_key' => 'about' ],
				[ 'label' => 'تماس با ما', 'page_key' => 'contact' ],
				[ 'label' => 'حساب و باشگاه', 'page_key' => 'myaccount' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$skin     = arka_hf_resolve_skin( $s );
		$shop_url = function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( 'shop', $skin ) : home_url( '/' );
		$links    = ! empty( $s['links'] ) && is_array( $s['links'] ) ? $s['links'] : [];
		$loc      = 'arka_menu_' . $skin;

		$resolve_link = static function ( array $it ) use ( $skin ): string {
			$pk = $it['page_key'] ?? 'shop';
			if ( 'custom' === $pk && ! empty( $it['custom_url']['url'] ) ) {
				return (string) $it['custom_url']['url'];
			}
			return function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( $pk, $skin ) : home_url( '/' );
		};

		if ( 'classic' === $skin ) :
			?>
			<div class="hidden lg:flex items-center gap-8 text-xs font-medium text-[#17171A]/80">
				<?php if ( 'yes' === ( $s['show_cat_btn'] ?? '' ) ) : ?>
					<a href="<?php echo esc_url( $shop_url ); ?>" class="h-9 px-4 rounded-xl bg-[#F4F4F6] hover:bg-[#EAEAEF] text-[#111113] font-bold flex items-center gap-2 transition-colors whitespace-nowrap shrink-0">
						<span class="text-[#E12D67]"><?php echo arka_svg_icon( 'layout-grid', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><?php echo esc_html( $s['cat_btn_label'] ?: 'دسته‌بندی‌ها' ); ?></span>
					</a>
				<?php endif; ?>
				<nav class="flex items-center gap-7" aria-label="<?php esc_attr_e( 'منوی دموی مارکت', 'arka-beauty' ); ?>">
					<?php
					if ( 'yes' === ( $s['use_wp_menu'] ?? '' ) && has_nav_menu( $loc ) ) {
						wp_nav_menu( [
							'theme_location' => $loc,
							'container'      => false,
							'menu_class'     => 'flex items-center gap-7 list-none m-0 p-0 hover:[&_a]:text-[#E12D67] [&_a]:whitespace-nowrap',
							'depth'          => 1,
						] );
					} else {
						foreach ( $links as $it ) {
							echo '<a href="' . esc_url( $resolve_link( $it ) ) . '" class="hover:text-[#E12D67] transition-colors whitespace-nowrap">' . esc_html( $it['label'] ?? '' ) . '</a>';
						}
					}
					?>
				</nav>
			</div>
			<?php
		elseif ( 'glass' === $skin ) :
			?>
			<nav class="hidden lg:flex items-center gap-7 text-[13px] font-medium text-[#0B1218]/80" aria-label="<?php esc_attr_e( 'منوی دموی لیکویید گلس', 'arka-beauty' ); ?>">
				<?php
				if ( 'yes' === ( $s['use_wp_menu'] ?? '' ) && has_nav_menu( $loc ) ) {
					wp_nav_menu( [
						'theme_location' => $loc,
						'container'      => false,
						'menu_class'     => 'flex items-center gap-7 list-none m-0 p-0 hover:[&_a]:text-[#0B1218] [&_a]:whitespace-nowrap',
						'depth'          => 1,
					] );
				} else {
					foreach ( $links as $it ) {
						echo '<a href="' . esc_url( $resolve_link( $it ) ) . '" class="hover:text-[#0B1218] py-2 whitespace-nowrap shrink-0">' . esc_html( $it['label'] ?? '' ) . '</a>';
					}
				}
				?>
			</nav>
			<?php
		else :
			?>
			<nav class="hidden lg:flex items-center gap-1.5 text-[13px] font-semibold text-[#17120F]/80" aria-label="<?php esc_attr_e( 'منوی دموی مدرن', 'arka-beauty' ); ?>">
				<?php
				if ( 'yes' === ( $s['use_wp_menu'] ?? '' ) && has_nav_menu( $loc ) ) {
					wp_nav_menu( [
						'theme_location' => $loc,
						'container'      => false,
						'menu_class'     => 'flex items-center gap-1.5 list-none m-0 p-0 [&_a]:px-4 [&_a]:py-2 [&_a]:rounded-full [&_a]:whitespace-nowrap hover:[&_a]:bg-black/[0.05] hover:[&_a]:text-[#17120F] [&_.current-menu-item_a]:bg-[#17120F] [&_.current-menu-item_a]:text-white',
						'depth'          => 1,
					] );
				} else {
					foreach ( $links as $it ) {
						echo '<a href="' . esc_url( $resolve_link( $it ) ) . '" class="px-4 py-2 rounded-full hover:bg-black/[0.05] hover:text-[#17120F] whitespace-nowrap shrink-0">' . esc_html( $it['label'] ?? '' ) . '</a>';
					}
				}
				?>
			</nav>
			<?php
		endif;
	}
}

/**
 * Widget 4: Header Search (Inline Marketplace Bar or Modal Trigger Icon) (`arka_hf_search`)
 */
class Arka_HF_Search_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_search'; }
	public function get_title(): string { return esc_html__( 'باکس یا آیکون جستجوی هدر', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-search'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'srch_sec', [ 'label' => esc_html__( 'تنظیمات جستجو', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'استایل دمو',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار', 'modern' => 'دکمه گرد مدرن', 'classic' => 'باکس جستجوی پهن مارکت', 'glass' => 'دکمه شیشه‌ای گلس' ],
		] );
		$this->add_control( 'variant', [
			'label'   => 'حالت نمایش',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار متناسب دمو', 'classic_bar' => 'نوار جستجوی کامل', 'modal_icon' => 'دکمه باز کردن مودال' ],
		] );
		$this->add_control( 'placeholder', [ 'label' => 'متن راهنما', 'type' => Controls_Manager::TEXT, 'default' => 'دنبال چی هستی؟...' ] );
		$this->add_control( 'btn_text', [ 'label' => 'متن دکمه', 'type' => Controls_Manager::TEXT, 'default' => 'جستجو' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$skin     = arka_hf_resolve_skin( $s );
		$variant  = ( 'auto' === ( $s['variant'] ?? 'auto' ) ) ? ( 'classic' === $skin ? 'classic_bar' : 'modal_icon' ) : $s['variant'];
		$shop_url = function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( 'shop', $skin ) : home_url( '/' );

		if ( 'classic_bar' === $variant ) :
			?>
			<form action="<?php echo esc_url( $shop_url ); ?>" method="get" class="hidden md:flex flex-1 w-full max-w-xl items-center bg-[#F4F4F6] border border-black/[0.06] rounded-full p-1 pr-4 focus-within:border-black/25 focus-within:bg-white transition-colors">
				<span class="text-[#17171A]/45 shrink-0 ml-2.5"><?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<input type="search" name="s" placeholder="<?php echo esc_attr( $s['placeholder'] ?: 'دنبال چی هستی؟...' ); ?>" class="flex-1 bg-transparent text-xs sm:text-sm text-[#17171A] placeholder:text-[#17171A]/45 focus:outline-none border-0" />
				<button type="submit" class="h-9 px-6 rounded-full bg-[#111113] hover:bg-[#E12D67] text-white text-xs font-bold transition-colors shrink-0"><?php echo esc_html( $s['btn_text'] ?: 'جستجو' ); ?></button>
			</form>
			<button type="button" class="js-arka-open-search md:hidden w-10 h-10 rounded-full bg-[#F4F4F6] flex items-center justify-center text-[#111113]" aria-label="جستجو">
				<?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<?php
		else :
			$cls = 'glass' === $skin
				? 'js-arka-open-search w-10 h-10 rounded-full bg-white/75 hover:bg-white border border-black/[0.06] flex items-center justify-center transition-colors text-[#0B1218]'
				: 'js-arka-open-search w-10 h-10 rounded-full bg-white border border-black/[0.07] hover:border-black/25 flex items-center justify-center transition-colors text-[#17120F]';
			?>
			<button type="button" class="<?php echo esc_attr( $cls ); ?>" aria-label="<?php esc_attr_e( 'جستجو', 'arka-beauty' ); ?>">
				<?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</button>
			<?php
		endif;
	}
}

/**
 * Widget 5: Header Actions (Wishlist, Account & Cart Drawer Pill) (`arka_hf_header_actions`)
 */
class Arka_HF_Header_Actions_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_header_actions'; }
	public function get_title(): string { return esc_html__( 'آیکون‌های سبد خرید، علاقه‌مندی و حساب کاربری', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-cart'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'act_sec', [ 'label' => esc_html__( 'دکمه‌های هدر', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'استایل دکمه‌ها',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار متناسب دمو', 'modern' => 'کپسولی مدرن', 'classic' => 'مارکت کلاسیک با مبلغ', 'glass' => 'لیکویید گلس' ],
		] );
		$this->add_control( 'show_search', [ 'label' => 'آیکون جستجو در کنار دکمه‌ها', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->add_control( 'show_wishlist', [ 'label' => 'دکمه علاقه‌مندی‌ها', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->add_control( 'show_account', [ 'label' => 'دکمه حساب کاربری', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->add_control( 'show_cart', [ 'label' => 'دکمه کشوی سبد خرید', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->add_control( 'cart_label', [ 'label' => 'برچسب دکمه سبد', 'type' => Controls_Manager::TEXT, 'default' => 'سبد خرید' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s            = $this->get_settings_for_display();
		$skin         = arka_hf_resolve_skin( $s );
		$cart_count   = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;
		$cart_total   = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_subtotal() : 0;
		$account_url  = function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( 'myaccount', $skin ) : home_url( '/' );
		$wishlist_url = function_exists( 'wc_get_account_endpoint_url' ) ? ( wc_get_account_endpoint_url( 'wishlist' ) ?: $account_url ) : $account_url;
		?>
		<div class="flex items-center gap-2 shrink-0">
			<?php if ( 'yes' === ( $s['show_search'] ?? 'yes' ) && 'classic' !== $skin ) : ?>
				<button type="button" class="js-arka-open-search w-10 h-10 rounded-full <?php echo 'glass' === $skin ? 'bg-white/75 hover:bg-white border border-black/[0.06] text-[#0B1218]' : 'bg-white border border-black/[0.07] hover:border-black/25 text-[#17120F]'; ?> flex items-center justify-center transition-colors" aria-label="<?php esc_attr_e( 'جستجو', 'arka-beauty' ); ?>">
					<?php echo arka_svg_icon( 'search', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
			<?php endif; ?>

			<?php if ( 'yes' === ( $s['show_wishlist'] ?? 'yes' ) ) : ?>
				<a href="<?php echo esc_url( $wishlist_url ); ?>" class="relative w-10 h-10 rounded-full <?php echo 'classic' === $skin ? 'hidden sm:flex hover:bg-[#F4F4F6] text-[#17171A]/75' : ( 'glass' === $skin ? 'bg-white/75 hover:bg-white border border-black/[0.06] text-[#0B1218]' : 'bg-white border border-black/[0.07] hover:border-black/25 text-[#17120F]' ); ?> flex items-center justify-center transition-colors" aria-label="<?php esc_attr_e( 'علاقه‌مندی‌ها', 'arka-beauty' ); ?>">
					<?php echo arka_svg_icon( 'heart', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			<?php endif; ?>

			<?php if ( 'yes' === ( $s['show_account'] ?? 'yes' ) ) : ?>
				<?php if ( 'classic' === $skin ) : ?>
					<a href="<?php echo esc_url( $account_url ); ?>" class="hidden sm:flex items-center gap-2 text-right hover:text-[#E12D67] transition-colors text-[#111113]">
						<?php echo arka_svg_icon( 'user', 'w-5 h-5 text-[#17171A]/75' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<div class="leading-tight">
							<span class="block text-[10px] text-[#17171A]/50">ورود به</span>
							<span class="block text-xs font-bold">حساب کاربری</span>
						</div>
					</a>
				<?php else : ?>
					<a href="<?php echo esc_url( $account_url ); ?>" class="hidden sm:flex w-10 h-10 rounded-full <?php echo 'glass' === $skin ? 'bg-white/75 hover:bg-white border border-black/[0.06] text-[#0B1218]' : 'bg-white border border-black/[0.07] hover:border-black/25 text-[#17120F]'; ?> items-center justify-center transition-colors" title="<?php esc_attr_e( 'حساب کاربری', 'arka-beauty' ); ?>">
						<?php echo arka_svg_icon( 'user', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</a>
				<?php endif; ?>
			<?php endif; ?>

			<?php if ( 'yes' === ( $s['show_cart'] ?? 'yes' ) ) : ?>
				<?php if ( 'classic' === $skin ) : ?>
					<button type="button" class="js-arka-open-cart flex items-center gap-2.5 pl-1 py-1 rounded-full hover:bg-[#F4F4F6] transition-colors text-[#111113]">
						<div class="relative w-10 h-10 rounded-full bg-[#F4F4F6] flex items-center justify-center">
							<?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4 text-[#111113]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span class="arka-cart-count-badge absolute -top-0.5 -right-0.5 w-4.5 h-4.5 rounded-full bg-[#E12D67] text-white text-[10px] font-bold flex items-center justify-center tabular-nums"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>
						</div>
						<div class="text-right leading-tight">
							<span class="block text-[10px] text-[#17171A]/50">مبلغ</span>
							<span class="block text-xs font-extrabold tabular-nums"><?php echo esc_html( function_exists( 'arka_format_toman' ) ? arka_format_toman( $cart_total ) : (string) $cart_total ); ?></span>
						</div>
					</button>
				<?php elseif ( 'glass' === $skin ) : ?>
					<button type="button" class="js-arka-open-cart h-10 px-4 rounded-full bg-[#0B1218] text-white text-xs font-semibold flex items-center gap-1.5 transition-transform duration-300 whitespace-nowrap">
						<span class="text-[#8CE0DC]"><?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><?php echo esc_html( $s['cart_label'] ?: 'سبد' ); ?></span>
						<span class="tabular-nums">(<span class="arka-cart-count-badge"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>)</span>
					</button>
				<?php else : ?>
					<button type="button" class="js-arka-open-cart h-10 px-4 sm:px-5 rounded-full bg-[#17120F] hover:bg-[#C82854] text-white text-xs font-bold flex items-center gap-2 transition-colors whitespace-nowrap shadow-sm">
						<?php echo arka_svg_icon( 'shopping-bag', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span><?php echo esc_html( $s['cart_label'] ?: 'سبد خرید' ); ?></span>
						<span class="arka-cart-count-badge px-1.5 py-0.5 rounded-full bg-white/15 tabular-nums text-[11px]"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>
					</button>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<?php
	}
}

/**
 * Widget 6: Footer Brand Identity & Contact Info (`arka_hf_footer_brand`)
 */
class Arka_HF_Footer_Brand_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_footer_brand'; }
	public function get_title(): string { return esc_html__( 'باکس معرفی برند و اطلاعات تماس فوتر', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-info-circle'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'fbrand_sec', [ 'label' => esc_html__( 'هویت و تماس در فوتر', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'استایل کارت',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار متناسب دمو', 'modern' => 'کارت شیشه‌ای تیره مدرن', 'classic' => 'ستون مینیمال مارکت', 'glass' => 'متن آکوا گلس' ],
		] );
		$this->add_control( 'brand_title', [ 'label' => 'نام برند', 'type' => Controls_Manager::TEXT, 'default' => 'آرکا بیوتی' ] );
		$this->add_control( 'description', [ 'label' => 'توضیح کوتاه', 'type' => Controls_Manager::TEXTAREA, 'default' => 'آرایشی معاصر، فرمولاسیون وگان و رنگ‌هایی مهندسی‌شده برای تناژ واقعی پوست ایرانی.' ] );
		$this->add_control( 'phone', [ 'label' => 'تلفن تماس', 'type' => Controls_Manager::TEXT, 'default' => '۰۹۱۲۳۴۵۶۷۸۹' ] );
		$this->add_control( 'instagram', [ 'label' => 'اینستاگرام', 'type' => Controls_Manager::TEXT, 'default' => '@arka.beauty' ] );
		$this->add_control( 'address', [ 'label' => 'نشانی', 'type' => Controls_Manager::TEXTAREA, 'default' => 'تهران، خیابان فرشته، نبش کوچه مریم، پلاک ۱۸' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s        = $this->get_settings_for_display();
		$skin     = arka_hf_resolve_skin( $s );
		$defaults = function_exists( 'arka_get_demo_defaults' ) ? arka_get_demo_defaults( $skin ) : [];
		$phone    = ! empty( $s['phone'] ) ? $s['phone'] : ( $defaults['phone'] ?? '' );
		$ig       = ! empty( $s['instagram'] ) ? $s['instagram'] : ( $defaults['instagram'] ?? '' );
		$address  = ! empty( $s['address'] ) ? $s['address'] : ( $defaults['address'] ?? '' );

		if ( 'modern' === $skin ) :
			?>
			<div class="rounded-[30px] bg-white/[0.05] border border-white/10 p-6 space-y-4 text-right text-white h-full">
				<h4 class="font-bold text-sm text-white">ارتباط مستقیم با <?php echo esc_html( $s['brand_title'] ?: 'بوتیک' ); ?></h4>
				<?php if ( ! empty( $s['description'] ) ) : ?>
					<p class="text-xs text-white/70 leading-relaxed"><?php echo esc_html( $s['description'] ); ?></p>
				<?php endif; ?>
				<div class="space-y-3 text-xs text-white/75">
					<p class="flex items-center gap-2.5">
						<span class="text-[#E87358] shrink-0"><?php echo arka_svg_icon( 'phone', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="tabular-nums">مشاوره تلفنی: <?php echo esc_html( $phone ); ?></span>
					</p>
					<p class="flex items-center gap-2.5">
						<span class="text-[#C82854] shrink-0"><?php echo arka_svg_icon( 'instagram', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="font-latin-sans"><?php echo esc_html( $ig ); ?></span>
					</p>
					<p class="flex items-start gap-2.5 leading-relaxed">
						<span class="text-[#3E9A95] shrink-0 mt-0.5"><?php echo arka_svg_icon( 'map-pin', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span><?php echo esc_html( $address ); ?></span>
					</p>
				</div>
			</div>
			<?php
		elseif ( 'classic' === $skin ) :
			?>
			<div class="space-y-3 text-right text-white">
				<span class="font-latin-sans text-2xl font-black tracking-[0.14em] block"><?php echo esc_html( 'آرکا بیوتی' === ( $s['brand_title'] ?? '' ) ? 'ARKA' : $s['brand_title'] ); ?></span>
				<p class="text-xs text-white/65 leading-relaxed max-w-xs"><?php echo esc_html( $address ); ?></p>
				<p class="text-xs text-white/65">تماس: <?php echo esc_html( $phone ); ?> · اینستاگرام: <?php echo esc_html( $ig ); ?></p>
			</div>
			<?php
		else :
			?>
			<div class="space-y-3 text-right text-[#F2F6F8]">
				<h3 class="text-2xl font-light text-white">آرکا <span class="font-bold text-[#8CE0DC]">آکوا گلس</span></h3>
				<p class="text-xs text-white/65 leading-relaxed"><?php echo esc_html( $s['description'] ); ?></p>
				<div class="text-xs text-white/60 space-y-1">
					<p>تماس: <?php echo esc_html( $phone ); ?></p>
					<p>اینستاگرام: <?php echo esc_html( $ig ); ?></p>
					<p><?php echo esc_html( $address ); ?></p>
				</div>
			</div>
			<?php
		endif;
	}
}

/**
 * Widget 7: Two-Column Footer Link Directory (`arka_hf_footer_links`)
 */
class Arka_HF_Footer_Links_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_footer_links'; }
	public function get_title(): string { return esc_html__( 'ستون‌های لینک دسترسی سریع فوتر', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-editor-list-ul'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'flinks_sec', [ 'label' => esc_html__( 'ستون‌های لینک فوتر', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'استایل کارت',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار', 'modern' => 'کارت شیشه‌ای تیره', 'classic' => 'ستون تمیز مارکت', 'glass' => 'لینک آکوا' ],
		] );
		$this->add_control( 'col1_title', [ 'label' => 'عنوان ستون اول', 'type' => Controls_Manager::TEXT, 'default' => 'فروشگاه و راهنما' ] );
		$this->add_control( 'col2_title', [ 'label' => 'عنوان ستون دوم', 'type' => Controls_Manager::TEXT, 'default' => 'خدمات مشتریان' ] );

		$rep = new Repeater();
		$rep->add_control( 'label', [ 'label' => 'عنوان', 'type' => Controls_Manager::TEXT, 'default' => 'همه محصولات' ] );
		$rep->add_control( 'page_key', [
			'label'   => 'برگه مقصد',
			'type'    => Controls_Manager::SELECT,
			'default' => 'shop',
			'options' => [ 'home' => 'خانه', 'shop' => 'فروشگاه', 'quiz' => 'کشف رنگ', 'about' => 'درباره ما', 'contact' => 'تماس با ما', 'faq' => 'سوالات متداول', 'cart' => 'سبد خرید', 'checkout' => 'تسویه حساب', 'myaccount' => 'حساب کاربری' ],
		] );

		$this->add_control( 'col1_links', [
			'label'       => 'لینک‌های ستون اول',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ label }}}',
			'default'     => [
				[ 'label' => 'همه محصولات', 'page_key' => 'shop' ],
				[ 'label' => 'آزمون کشف رنگ', 'page_key' => 'quiz' ],
				[ 'label' => 'درباره ما', 'page_key' => 'about' ],
				[ 'label' => 'تماس با ما', 'page_key' => 'contact' ],
			],
		] );
		$this->add_control( 'col2_links', [
			'label'       => 'لینک‌های ستون دوم',
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $rep->get_controls(),
			'title_field' => '{{{ label }}}',
			'default'     => [
				[ 'label' => 'پرسش‌های متداول', 'page_key' => 'faq' ],
				[ 'label' => 'سبد خرید', 'page_key' => 'cart' ],
				[ 'label' => 'پیگیری سفارش و حساب', 'page_key' => 'myaccount' ],
				[ 'label' => 'تسویه سریع', 'page_key' => 'checkout' ],
			],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s         = $this->get_settings_for_display();
		$skin      = arka_hf_resolve_skin( $s );
		$col1      = ! empty( $s['col1_links'] ) && is_array( $s['col1_links'] ) ? $s['col1_links'] : [];
		$col2      = ! empty( $s['col2_links'] ) && is_array( $s['col2_links'] ) ? $s['col2_links'] : [];
		$wrap_cls  = 'modern' === $skin ? 'rounded-[30px] bg-white/[0.05] border border-white/10 p-6 grid grid-cols-2 gap-6 h-full text-right' : 'grid grid-cols-2 gap-6 text-right';
		$title_cls = 'glass' === $skin ? 'font-bold text-[#8CE0DC] text-xs' : 'font-bold text-white text-xs';
		?>
		<div class="<?php echo esc_attr( $wrap_cls ); ?>">
			<div class="space-y-3">
				<h4 class="<?php echo esc_attr( $title_cls ); ?>"><?php echo esc_html( $s['col1_title'] ?: 'فروشگاه و راهنما' ); ?></h4>
				<ul class="space-y-2.5 text-white/70 text-xs list-none m-0 p-0">
					<?php foreach ( $col1 as $it ) : ?>
						<?php $url = function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( $it['page_key'] ?? 'shop', $skin ) : home_url( '/' ); ?>
						<li><a href="<?php echo esc_url( $url ); ?>" class="hover:text-white transition-colors"><?php echo esc_html( $it['label'] ?? '' ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
			<div class="space-y-3">
				<h4 class="<?php echo esc_attr( $title_cls ); ?>"><?php echo esc_html( $s['col2_title'] ?: 'خدمات مشتریان' ); ?></h4>
				<ul class="space-y-2.5 text-white/70 text-xs list-none m-0 p-0">
					<?php foreach ( $col2 as $it ) : ?>
						<?php $url = function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( $it['page_key'] ?? 'faq', $skin ) : home_url( '/' ); ?>
						<li><a href="<?php echo esc_url( $url ); ?>" class="hover:text-white transition-colors"><?php echo esc_html( $it['label'] ?? '' ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		<?php
	}
}

/**
 * Widget 8: Footer Newsletter Box OR Classic Trust Seal Card (`arka_hf_footer_newsletter`)
 */
class Arka_HF_Footer_Newsletter_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_footer_newsletter'; }
	public function get_title(): string { return esc_html__( 'خبرنامه / باکس ضمانت اصالت فوتر', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-mail'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'fn_sec', [ 'label' => esc_html__( 'خبرنامه یا نشان اعتماد', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'حالت نمایش',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار بر اساس دمو', 'modern' => 'کارت خبرنامه مدرن', 'classic' => 'کارت ضمانت سفید مارکت', 'glass' => 'کارت خبرنامه آکوا گلس' ],
		] );
		$this->add_control( 'title', [ 'label' => 'عنوان خبرنامه', 'type' => Controls_Manager::TEXT, 'default' => 'عضویت در باشگاه استودیو آرکا' ] );
		$this->add_control( 'subtitle', [ 'label' => 'توضیح زیر عنوان', 'type' => Controls_Manager::TEXTAREA, 'default' => 'زودتر از همه از رنگ‌های فصلی و کد ۱۰٪ هدیه (ARKA10) مطلع شوید.' ] );
		$this->add_control( 'btn_text', [ 'label' => 'متن دکمه عضویت', 'type' => Controls_Manager::TEXT, 'default' => 'عضویت' ] );
		$this->add_control( 'seal_title', [ 'label' => 'تیتر کارت ضمانت (مارکت)', 'type' => Controls_Manager::TEXT, 'default' => 'ضمانت اصالت و امنیت آرکا' ] );
		$this->add_control( 'seal_sub', [ 'label' => 'زیرمتن کارت ضمانت (مارکت)', 'type' => Controls_Manager::TEXT, 'default' => 'کد رهگیری و پرداخت ایمن شتاب' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s    = $this->get_settings_for_display();
		$skin = arka_hf_resolve_skin( $s );

		if ( 'classic' === $skin ) :
			?>
			<div class="flex md:justify-end">
				<div class="bg-white text-[#111113] rounded-2xl px-6 py-4 flex items-center gap-4 shadow-lg">
					<svg viewBox="0 0 48 48" class="w-11 h-11 shrink-0" aria-hidden="true">
						<path d="M24 4 L40 10 V24 C40 34 32 41 24 44 C16 41 8 34 8 24 V10 Z" fill="#EEF4FF" stroke="#2563EB" stroke-width="2.5" />
						<path d="M17 24 L22 29 L31 19" fill="none" stroke="#E12D67" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />
					</svg>
					<div class="text-right">
						<span class="block text-xs font-extrabold"><?php echo esc_html( $s['seal_title'] ?: 'ضمانت اصالت و امنیت آرکا' ); ?></span>
						<span class="block text-[10px] text-black/55 mt-0.5"><?php echo esc_html( $s['seal_sub'] ?: 'کد رهگیری و پرداخت ایمن شتاب' ); ?></span>
					</div>
				</div>
			</div>
			<?php
		elseif ( 'glass' === $skin ) :
			?>
			<div class="bg-white/[0.05] border border-white/10 rounded-2xl p-5 space-y-3 text-right text-white">
				<h4 class="text-sm font-bold text-white"><?php echo esc_html( $s['title'] ?: 'خبرنامه شفافیت' ); ?></h4>
				<p class="text-xs text-white/65"><?php echo esc_html( $s['subtitle'] ?: 'اطلاع از فرمول‌های آبرسان و محصولات تازه آکوا.' ); ?></p>
				<form class="js-arka-newsletter flex gap-2">
					<input type="email" required placeholder="ایمیل..." class="flex-1 h-10 px-3 rounded-xl bg-white text-[#0B1218] text-xs" />
					<button type="submit" class="h-10 px-4 rounded-xl bg-[#8CE0DC] text-[#0B1218] font-bold text-xs"><?php echo esc_html( $s['btn_text'] ?: 'ثبت' ); ?></button>
				</form>
			</div>
			<?php
		else :
			?>
			<div class="rounded-[30px] bg-gradient-to-br from-white/[0.09] to-white/[0.03] border border-white/15 p-6 space-y-3.5 text-right text-white h-full">
				<h4 class="font-bold text-sm text-white"><?php echo esc_html( $s['title'] ?: 'عضویت در باشگاه استودیو آرکا' ); ?></h4>
				<p class="text-xs text-white/70 leading-relaxed"><?php echo esc_html( $s['subtitle'] ); ?></p>
				<form class="js-arka-newsletter flex gap-2 pt-1">
					<input type="email" required placeholder="نشانی ایمیل شما..." class="flex-1 min-w-0 h-11 px-4 rounded-full bg-white text-[#17120F] text-xs" />
					<button type="submit" class="h-11 px-5 rounded-full bg-[#C82854] hover:bg-[#E87358] text-white text-xs font-bold whitespace-nowrap transition-colors"><?php echo esc_html( $s['btn_text'] ?: 'عضویت' ); ?></button>
				</form>
			</div>
			<?php
		endif;
	}
}

/**
 * Widget 9: Footer Copyright Bar + Mobile Bottom Sticky Dock (`arka_hf_footer_bottom`)
 */
class Arka_HF_Footer_Bottom_Widget extends Widget_Base {
	public function get_name(): string { return 'arka_hf_footer_bottom'; }
	public function get_title(): string { return esc_html__( 'نوار کپی‌رایت فوتر و منوی موبایل پایین', 'arka-beauty' ); }
	public function get_icon(): string { return 'eicon-footer'; }
	public function get_categories(): array { return [ 'arka-studio-header-footer' ]; }

	protected function register_controls(): void {
		$this->start_controls_section( 'fb_sec', [ 'label' => esc_html__( 'کپی‌رایت و داک موبایل', 'arka-beauty' ) ] );
		$this->add_control( 'skin_mode', [
			'label'   => 'استایل',
			'type'    => Controls_Manager::SELECT,
			'default' => 'auto',
			'options' => [ 'auto' => 'خودکار متناسب دمو', 'modern' => 'کپسولی مدرن', 'classic' => 'خطی مارکت کلاسیک', 'glass' => 'متن آکوا گلس' ],
		] );
		$this->add_control( 'copyright', [ 'label' => 'متن کپی‌رایت', 'type' => Controls_Manager::TEXT, 'default' => '© ۱۴۰۳–۱۴۰۴ آرکا بیوتی — تمامی حقوق محفوظ است.' ] );
		$this->add_control( 'right_note', [ 'label' => 'متن سمت چپ', 'type' => Controls_Manager::TEXT, 'default' => 'تضمین اصالت کالا · بدون تست حیوانی' ] );
		$this->add_control( 'show_mobile_dock', [ 'label' => 'نمایش نوار ناوبری ثابت موبایل', 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$s          = $this->get_settings_for_display();
		$skin       = arka_hf_resolve_skin( $s );
		$cart_count = function_exists( 'WC' ) && WC()->cart ? WC()->cart->get_cart_contents_count() : 0;

		if ( 'modern' === $skin ) :
			?>
			<div class="rounded-full bg-white/[0.05] border border-white/10 px-6 py-3.5 flex flex-wrap items-center justify-between gap-3 text-[11px] text-white/60">
				<span><?php echo esc_html( $s['copyright'] ); ?></span>
				<span><?php echo esc_html( $s['right_note'] ); ?></span>
			</div>
			<?php
		else :
			?>
			<div class="border-t border-white/10 py-4 flex flex-wrap items-center justify-between gap-3 text-[11px] text-white/50">
				<span><?php echo esc_html( $s['copyright'] ); ?></span>
				<span><?php echo esc_html( $s['right_note'] ); ?></span>
			</div>
			<?php
		endif;

		if ( 'yes' === ( $s['show_mobile_dock'] ?? 'yes' ) ) :
			$accent_cls = 'classic' === $skin ? 'text-[#E12D67]' : ( 'glass' === $skin ? 'opacity-85' : 'text-[#C82854]' );
			$dock_cls   = 'glass' === $skin
				? 'lg:hidden fixed bottom-2 inset-x-3 z-50 h-14 aqua-glass rounded-full grid grid-cols-5 items-center text-[10px] font-medium px-2 text-[#0B1218]'
				: ( 'classic' === $skin
					? 'lg:hidden fixed bottom-0 inset-x-0 z-50 h-14 bg-white/95 backdrop-blur-md border-t border-black/10 grid grid-cols-5 items-center text-[10px] text-[#111113]'
					: 'lg:hidden fixed bottom-2.5 inset-x-3 z-50 h-14 rounded-full bg-[#FBF8F4]/95 backdrop-blur-xl border border-black/10 shadow-[0_14px_35px_-12px_rgba(23,18,15,0.3)] grid grid-cols-5 items-center text-[10px] font-semibold text-[#17120F]' );
			?>
			<nav aria-label="ناوبری موبایل" class="<?php echo esc_attr( $dock_cls ); ?>">
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'home', $skin ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'home', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>خانه</span></a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', $skin ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'store', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>فروشگاه</span></a>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'quiz', $skin ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1 <?php echo esc_attr( $accent_cls ); ?>"><?php echo arka_svg_icon( 'sparkles', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>کشف رنگ</span></a>
				<button type="button" class="js-arka-open-cart flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'shopping-bag', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>سبد (<span class="arka-cart-count-badge-inline"><?php echo esc_html( number_format_i18n( $cart_count ) ); ?></span>)</span></button>
				<a href="<?php echo esc_url( arka_get_demo_page_url( 'myaccount', $skin ) ); ?>" class="flex flex-col items-center justify-center gap-0.5 py-1"><?php echo arka_svg_icon( 'user', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span>حساب</span></a>
			</nav>
			<?php
		endif;
	}
}
