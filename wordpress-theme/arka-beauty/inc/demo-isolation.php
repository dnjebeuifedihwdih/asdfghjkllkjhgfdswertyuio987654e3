<?php
/**
 * Strict Per-Demo Database Isolation, Multi-Level Nested Elementor Flexbox Container Importer,
 * and Standard Pages + WooCommerce Endpoints Generator.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Create isolated per-demo database tables safely using dbDelta.
 */
function arka_install_isolated_tables(): void {
	global $wpdb;

	$charset_collate = $wpdb->get_charset_collate();
	$table_settings  = $wpdb->prefix . 'arka_demo_settings';
	$table_inquiries = $wpdb->prefix . 'arka_demo_inquiries';

	$sql_settings = "CREATE TABLE {$table_settings} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		demo_slug varchar(32) NOT NULL,
		setting_key varchar(64) NOT NULL,
		setting_value longtext NOT NULL,
		updated_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		UNIQUE KEY demo_key (demo_slug, setting_key)
	) {$charset_collate};";

	$sql_inquiries = "CREATE TABLE {$table_inquiries} (
		id bigint(20) unsigned NOT NULL AUTO_INCREMENT,
		demo_slug varchar(32) NOT NULL,
		sender_name varchar(120) NOT NULL,
		sender_phone varchar(40) NOT NULL,
		sender_email varchar(120) NOT NULL,
		message text NOT NULL,
		created_at datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY (id),
		KEY demo_idx (demo_slug)
	) {$charset_collate};";

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';
	dbDelta( $sql_settings );
	dbDelta( $sql_inquiries );
}

/**
 * Read a setting from the demo's isolated database row.
 */
function arka_get_demo_setting( string $demo, string $key, $default = '' ) {
	global $wpdb;
	$table = $wpdb->prefix . 'arka_demo_settings';

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$val = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT setting_value FROM {$table} WHERE demo_slug = %s AND setting_key = %s LIMIT 1",
			$demo,
			$key
		)
	);

	if ( null === $val ) {
		return $default;
	}

	$decoded = json_decode( $val, true );
	return ( JSON_ERROR_NONE === json_last_error() ) ? $decoded : $val;
}

/**
 * Write a setting into the demo's isolated database row.
 */
function arka_save_demo_setting( string $demo, string $key, $value ): void {
	global $wpdb;
	$table = $wpdb->prefix . 'arka_demo_settings';
	$raw   = is_array( $value ) || is_object( $value ) ? wp_json_encode( $value, JSON_UNESCAPED_UNICODE ) : (string) $value;

	// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
	$wpdb->replace(
		$table,
		[
			'demo_slug'     => $demo,
			'setting_key'   => $key,
			'setting_value' => $raw,
			'updated_at'    => current_time( 'mysql' ),
		],
		[ '%s', '%s', '%s', '%s' ]
	);
}

/**
 * Generate a unique 7-character hex ID for Elementor nodes.
 */
function arka_el_id(): string {
	return substr( md5( uniqid( '', true ) ), 0, 7 );
}

/**
 * Build an Elementor Flexbox Container node with clean full-bleed padding and Navigator title.
 */
function arka_el_container( array $elements, array $settings = [], bool $is_inner = false, string $title = '' ): array {
	$defaults = [
		'padding' => [
			'unit'     => 'px',
			'top'      => '0',
			'right'    => '0',
			'bottom'   => '0',
			'left'     => '0',
			'isLinked' => true,
		],
	];

	if ( '' !== $title ) {
		$defaults['_title'] = $title;
	}

	return [
		'id'       => arka_el_id(),
		'elType'   => 'container',
		'isInner'  => $is_inner,
		'settings' => array_merge( $defaults, $settings ),
		'elements' => $elements,
	];
}

/**
 * Helper to wrap a single widget inside a dedicated titled Outer Section Container + Inner Column Container
 * so every visible block on the page is individually nestable, draggable, and stylable in Elementor.
 */
function arka_el_section_block( string $section_title, string $inner_title, string $widget_type, array $widget_settings = [], array $outer_settings = [] ): array {
	$inner = arka_el_container(
		[ arka_el_widget( $widget_type, $widget_settings ) ],
		[
			'content_width'  => 'full',
			'flex_direction' => 'column',
		],
		true,
		$inner_title
	);

	return arka_el_container(
		[ $inner ],
		array_merge(
			[
				'content_width'  => 'full',
				'flex_direction' => 'column',
			],
			$outer_settings
		),
		false,
		$section_title
	);
}

/**
 * Build an Elementor Widget node.
 */
function arka_el_widget( string $widget_type, array $settings = [] ): array {
	return [
		'id'         => arka_el_id(),
		'elType'     => 'widget',
		'widgetType' => $widget_type,
		'settings'   => $settings,
		'elements'   => [],
	];
}

/**
 * Build complete multi-level nested Elementor Flexbox container blueprint matching the live preview 1:1.
 * Every visible section is its own titled outer Flexbox Container with nested inner Flexbox Containers.
 */
function arka_build_home_elementor_json( string $demo ): array {
	if ( 'classic' === $demo ) {
		return [
			arka_el_section_block(
				'بخش ۰۱ · ریل دایره‌ای برندها و استوری‌ها',
				'کانتینر داخلی · ریل دایره‌ای',
				'arka_classic_brand_stories',
				[],
				[ 'background_color' => '#FFFFFF' ]
			),
			arka_el_section_block(
				'بخش ۰۲ · کاروسل بنر کمپین ۳ اسلایدی',
				'کانتینر داخلی · اسلایدر کمپین',
				'arka_classic_hero_slider',
				[
					'cta_primary'   => 'مشاهده و خرید محصول',
					'cta_secondary' => 'همه محصولات',
				]
			),
			arka_el_section_block(
				'بخش ۰۳ · تایل‌های ۸ دسته‌بندی مارکت',
				'کانتینر داخلی · دسته‌بندی‌ها',
				'arka_classic_category_tiles',
				[ 'heading' => 'دسته‌ها', 'cta_text' => 'نمایش همه' ]
			),
			arka_el_section_block(
				'بخش ۰۴ · قفسه پیشنهادات شگفت‌انگیز',
				'کانتینر داخلی · باکس درصد و اسلاید تخفیف',
				'arka_classic_deal_shelf',
				[ 'title_top' => 'پیشنهادات', 'title_highlight' => 'شگفت‌انگیز' ]
			),
			arka_el_section_block(
				'بخش ۰۵ · بنر سراسری جشنواره ۷۰٪ تخفیف',
				'کانتینر داخلی · بنر جشنواره',
				'arka_classic_festival_banner',
				[
					'variant'    => 'festival',
					'badge_text' => 'جشنواره فصلی زیبایی آرکا',
					'headline'   => 'تا ۷۰٪ تخفیف ویژه منتخب محصولات',
				]
			),
			arka_el_section_block(
				'بخش ۰۶ · قفسه برند سولاریس',
				'کانتینر داخلی · اسلایدر سولاریس',
				'arka_classic_brand_shelves',
				[
					'heading'      => 'سولاریس',
					'subtitle'     => 'لوازم آرایش چشم و چهره با پیگمنت حرفه‌ای',
					'brand_filter' => 'سولاریس',
				]
			),
			arka_el_section_block(
				'بخش ۰۷ · بنر دوتایی (آکوا بوتانیکا + وِلوِت رُز)',
				'کانتینر داخلی · جفت بنر اول',
				'arka_classic_dual_banners',
				[
					'pair'    => 'custom',
					'banners' => [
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
				]
			),
			arka_el_section_block(
				'بخش ۰۸ · قفسه برند آکوا بوتانیکا',
				'کانتینر داخلی · اسلایدر آکوا بوتانیکا',
				'arka_classic_brand_shelves',
				[
					'heading'      => 'آکوا بوتانیکا',
					'subtitle'     => 'روتین آبرسان، سرم‌ها و مراقبت پوستی روزانه',
					'brand_filter' => 'آکوا بوتانیکا',
				]
			),
			arka_el_section_block(
				'بخش ۰۹ · قفسه برند نور آتلیه',
				'کانتینر داخلی · اسلایدر نور آتلیه',
				'arka_classic_brand_shelves',
				[
					'heading'      => 'نور آتلیه',
					'subtitle'     => 'کرم‌پودر پوست دوم و پالت‌های میکاپ',
					'brand_filter' => 'نور آتلیه',
				]
			),
			arka_el_section_block(
				'بخش ۱۰ · بنر دوتایی (مه‌رخ + دِل‌کُور)',
				'کانتینر داخلی · جفت بنر دوم',
				'arka_classic_dual_banners',
				[
					'pair'    => 'custom',
					'banners' => [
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
					],
				]
			),
			arka_el_section_block(
				'بخش ۱۱ · قفسه پرتخفیف‌ترین عطریات و ست‌ها',
				'کانتینر داخلی · اسلایدر عطریات',
				'arka_classic_brand_shelves',
				[
					'heading'      => 'پرتخفیف‌ترین عطریات و ست‌ها',
					'subtitle'     => 'ادوپرفیوم‌های کلکسیونی زعفران و رز',
					'brand_filter' => 'دِل‌کُور',
				]
			),
			arka_el_section_block(
				'بخش ۱۲ · قفسه برند وِلوِت رُز',
				'کانتینر داخلی · اسلایدر وِلوِت رُز',
				'arka_classic_brand_shelves',
				[
					'heading'      => 'وِلوِت رُز',
					'subtitle'     => 'رژلب‌های مخملی و آرایش چشم ماندگار',
					'brand_filter' => 'وِلوِت رُز',
				]
			),
			arka_el_section_block(
				'بخش ۱۳ · باکس مشاوره هوشمند رنگ',
				'کانتینر داخلی · باکس تست رنگ',
				'arka_classic_action_trust_strip',
				[ 'show_quiz' => 'yes', 'show_trust' => 'no' ]
			),
			arka_el_section_block(
				'بخش ۱۴ · بنر سراسری پایینی مارکت',
				'کانتینر داخلی · بنر پایینی',
				'arka_classic_festival_banner',
				[
					'variant'    => 'bottom',
					'badge_text' => 'بسته‌بندی هدیه رایگان + تضمین اصالت',
					'headline'   => 'فروشگاه تخصصی آرکا بیوتی — همیشه با بهترین قیمت',
					'cta_text'   => 'ورود به همه محصولات',
				]
			),
			arka_el_section_block(
				'بخش ۱۵ · نوار ۴ گانه اعتماد مشتریان',
				'کانتینر داخلی · آیکون‌های تضمین',
				'arka_classic_action_trust_strip',
				[ 'show_quiz' => 'no', 'show_trust' => 'yes' ]
			),
		];
	}

	if ( 'glass' === $demo ) {
		return [
			// Section 1: Trendy Preview-Free Liquid Glass Capsule Story Strip
			arka_el_section_block(
				'بخش ۰۱ · نوار استوری‌های کپسولی لیکویید گلس',
				'کانتینر داخلی · کارت‌های شیشه‌ای استوری',
				'arka_glass_top_stories',
				[
					'title'    => 'استوری‌های کریستال آکوا',
					'subtitle' => 'برش‌های کوتاه و واقعی از بافت، شید و درخشش پوست شیشه‌ای',
					'cta_text' => 'پخش استوری‌ها',
				]
			),

			// Section 2: Nested 2-Column Interactive Liquid Glass Hero Stage
			arka_el_container(
				[
					arka_el_container(
						[
							arka_el_widget( 'arka_glass_hero_copy', [
								'kicker'         => 'تلاقی شفافیت آب و طراحی مینیمال',
								'headline_light' => 'شفافیتِ هوشمند،',
								'headline_bold'  => 'درخششِ پوستِ زنده',
								'subheadline'    => 'سرم‌های سبک هیالورونیک و رنگ‌های شفاف که جای سنگینی آرایش، رطوبت و لطافت طبیعی پوست را برجسته می‌کنند.',
								'cta_primary'    => 'کاوش محصولات',
								'cta_secondary'  => 'قطره رنگ‌یاب',
							] ),
						],
						[
							'content_width'  => 'full',
							'flex_direction' => 'column',
							'width'          => [ 'unit' => '%', 'size' => 50 ],
							'width_tablet'   => [ 'unit' => '%', 'size' => 100 ],
							'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
							'padding'        => [ 'unit' => 'px', 'top' => '12', 'right' => '16', 'bottom' => '12', 'left' => '16', 'isLinked' => false ],
						],
						true,
						'ستون راست · تیتر و دکمه‌های مود نوری'
					),
					arka_el_container(
						[
							arka_el_widget( 'arka_glass_hero_capsule', [
								'capsule_title' => 'عدسی سه‌گانه درخشش شیشه‌ای',
								'blur_label'    => 'وضوح عدسی',
								'default_blur'  => 85,
								'footer_label'  => 'ست روزانه پوست شیشه‌ای',
								'footer_btn'    => '+ افزودن هر سه',
							] ),
						],
						[
							'content_width'  => 'full',
							'flex_direction' => 'column',
							'width'          => [ 'unit' => '%', 'size' => 50 ],
							'width_tablet'   => [ 'unit' => '%', 'size' => 100 ],
							'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
							'padding'        => [ 'unit' => 'px', 'top' => '12', 'right' => '16', 'bottom' => '12', 'left' => '16', 'isLinked' => false ],
						],
						true,
						'ستون چپ · کپسول عدسی شیشه‌ای سه‌تایی'
					),
				],
				[
					'content_width'                 => 'boxed',
					'boxed_width'                   => [ 'unit' => 'px', 'size' => 1408 ],
					'flex_direction'                => 'row',
					'flex_wrap'                     => 'wrap',
					'flex_align_items'              => 'center',
					'background_background'         => 'classic',
					'background_color'              => '#0B1218',
					'background_image'              => [ 'url' => arka_theme_img( 'glass_aqua_hero_1796322818413.jpg' ) ],
					'background_position'           => 'center center',
					'background_size'               => 'cover',
					'background_overlay_background' => 'gradient',
					'background_overlay_color'      => 'rgba(11,18,24,0.84)',
					'background_overlay_color_b'    => 'rgba(11,18,24,0.38)',
					'background_overlay_gradient_angle' => [ 'unit' => 'deg', 'size' => 90 ],
					'_css_classes'                  => 'js-arka-glass-stage relative rounded-[36px] overflow-hidden min-h-[560px] text-white shadow-2xl mx-auto mt-4 mb-10',
					'padding'                       => [ 'unit' => 'px', 'top' => '40', 'right' => '24', 'bottom' => '40', 'left' => '24', 'isLinked' => false ],
				],
				false,
				'بخش ۰۲ · هیرو ۲ ستونه عدسی شیشه‌ای لیکویید گلس'
			),

			arka_el_section_block(
				'بخش ۰۳ · کارت‌ها و تگ‌های دسته‌بندی شیشه‌ای',
				'کانتینر داخلی · دسته‌بندی شیشه‌ای',
				'arka_glass_category_tiles',
				[ 'show_pills' => 'yes' ]
			),
			arka_el_section_block(
				'بخش ۰۴ · ویترین محبوب‌ترین انتخاب‌های آکوا',
				'کانتینر داخلی · ویترین محصولات قابل فیلتر',
				'arka_modern_product_tabs',
				[
					'kicker'    => 'فرمولاسیون سبک و تنفس‌پذیر',
					'heading'   => 'محبوب‌ترین انتخاب‌های آکوا',
					'skin_mode' => 'glass',
					'limit'     => 8,
				]
			),
			arka_el_section_block(
				'بخش ۰۵ · ست‌های ۳ عددی پوست شیشه‌ای و آبرسانی',
				'کانتینر داخلی · کارت‌های ست آبرسانی',
				'arka_glass_hydration_kits',
				[ 'heading' => 'ست‌های پوست شیشه‌ای و آبرسانی' ]
			),
			arka_el_section_block(
				'بخش ۰۶ · ریل افقی عرضه‌های جدید آکوا',
				'کانتینر داخلی · اسلایدر افقی محصولات',
				'arka_glass_new_arrivals_rail',
				[ 'heading' => 'عرضه‌های جدید و محصولات پرفروش' ]
			),
			arka_el_section_block(
				'بخش ۰۷ · فصل شیشه تیره روتین شب آکوا',
				'کانتینر داخلی · کارت‌های روتین شب',
				'arka_glass_night_chapter',
				[ 'heading' => 'مراقبت آرام در طول خواب' ]
			),
			arka_el_section_block(
				'بخش ۰۸ · ۶ برند کلکسیونی آکوا',
				'کانتینر داخلی · گرید برندهای آکوا',
				'arka_glass_brand_spotlights',
				[ 'heading' => 'کاوش بر اساس ۶ برند کلکسیونی' ]
			),
			arka_el_section_block(
				'بخش ۰۹ · نظرات خریداران با فیلتر نوع پوست',
				'کانتینر داخلی · نظرات و فیلتر پوست',
				'arka_glass_skin_reviews',
				[ 'heading' => 'تجربه واقعی خریداران آکوا' ]
			),
			arka_el_section_block(
				'بخش ۱۰ · گالری شفافیت «روی پوست شما»',
				'کانتینر داخلی · گالری تصاویر مشتریان',
				'arka_glass_ugc_gallery',
				[ 'heading' => 'درخشش آکوا روی پوست شما' ]
			),
			arka_el_section_block(
				'بخش ۱۱ · مجله علم شفافیت و نوار اعتماد',
				'کانتینر داخلی · مقالات و تضمین‌ها',
				'arka_glass_journal_trust',
				[ 'heading' => 'مجله علم و شفافیت پوست' ]
			),
		];
	}

	// Default: 'modern' (Demo 1 — 12 Dedicated Section Flexbox Containers + Split 2-Column Hero)
	return [
		// Section 1: Nested 2-Column Interactive Hero Stage (overlapping capsule header via -mt-20 pt-24)
		arka_el_container(
			[
				arka_el_container(
					[
						arka_el_widget( 'arka_modern_hero_copy', [
							'badge_prefix' => 'کالکشن استودیو آرکا',
							'badge_latin'  => '04 Baie Velours',
							'headline'     => 'پوستِ زنده، رنگِ خالص و بی‌تکلف',
							'subheadline'  => 'فرمولاسیون سبک و تنفس‌پذیر بر پایه سرم‌های گیاهی و پیگمنت‌های خالص؛ ساخته‌شده برای درخشش طبیعی و ماندگار در تمام روز.',
							'cta_text'     => 'خرید آرایش لب ستاره',
						] ),
					],
					[
						'content_width'  => 'full',
						'flex_direction' => 'column',
						'width'          => [ 'unit' => '%', 'size' => 50 ],
						'width_tablet'   => [ 'unit' => '%', 'size' => 100 ],
						'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
						'padding'        => [ 'unit' => 'px', 'top' => '0', 'right' => '16', 'bottom' => '0', 'left' => '16', 'isLinked' => false ],
					],
					true,
					'ستون راست · تیتر، دکمه‌های مود و متریک‌ها'
				),
				arka_el_container(
					[
						arka_el_widget( 'arka_modern_hero_visual', [
							'spot_title' => 'رژلب مخملی ابریشمی «رُز شب»',
						] ),
					],
					[
						'content_width'  => 'full',
						'flex_direction' => 'column',
						'width'          => [ 'unit' => '%', 'size' => 50 ],
						'width_tablet'   => [ 'unit' => '%', 'size' => 100 ],
						'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
						'padding'        => [ 'unit' => 'px', 'top' => '0', 'right' => '16', 'bottom' => '0', 'left' => '16', 'isLinked' => false ],
					],
					true,
					'ستون چپ · کلاژ تصاویر کج و کارت محصول'
				),
			],
			[
				'content_width'    => 'boxed',
				'boxed_width'      => [ 'unit' => 'px', 'size' => 1440 ],
				'flex_direction'   => 'row',
				'flex_wrap'        => 'wrap',
				'flex_align_items' => 'center',
				'background_color' => '#FBF3F5',
				'_css_classes'     => 'js-arka-hero-scope relative -mt-20 pt-24 pb-14 lg:pb-20 border-b border-black/[0.07] transition-colors duration-700',
				'padding'          => [ 'unit' => 'px', 'top' => '96', 'right' => '16', 'bottom' => '64', 'left' => '16', 'isLinked' => false ],
			],
			false,
			'بخش ۰۱ · هیرو دو ستونه کلاژ کج مدرن'
		),

		arka_el_section_block(
			'بخش ۰۲ · نوارهای متقاطع کج تعهدات',
			'کانتینر داخلی · نوار متحرک',
			'arka_modern_criss_cross_marquee'
		),
		arka_el_section_block(
			'بخش ۰۳ · استوری‌های تعاملی استودیو',
			'کانتینر داخلی · ردیف استوری‌ها',
			'arka_modern_stories'
		),
		arka_el_section_block(
			'بخش ۰۴ · ویترین محصولات قابل فیلتر',
			'کانتینر داخلی · تب‌های دسته‌بندی محصولات',
			'arka_modern_product_tabs',
			[
				'kicker'    => 'ویترین پرفروش‌های آتلیه',
				'heading'   => 'محبوب‌ترین فرمول‌های انتخاب‌شده',
				'skin_mode' => 'modern',
				'limit'     => 8,
			]
		),
		arka_el_section_block(
			'بخش ۰۵ · ست‌های ترکیبی جفت‌شده آرایشگران',
			'کانتینر داخلی · ۳ کارت ست ترکیبی',
			'arka_modern_combo_studio',
			[ 'heading' => 'کالکشن‌های جفت‌شده آرایشگران آرکا' ]
		),
		arka_el_section_block(
			'بخش ۰۶ · لوک‌بوک ۸ دسته‌بندی',
			'کانتینر داخلی · کارت‌های لوک‌بوک',
			'arka_modern_category_lookbook',
			[ 'heading' => 'انتخاب بر اساس دسته‌بندی و بافت' ]
		),
		arka_el_section_block(
			'بخش ۰۷ · ۶ برند تخصصی آتلیه',
			'کانتینر داخلی · معرفی برندها',
			'arka_modern_brand_spotlights',
			[ 'heading' => '۶ برند تخصصی آتلیه آرکا' ]
		),
		arka_el_section_block(
			'بخش ۰۸ · روتین‌ساز دوحالته صبح و شب',
			'کانتینر داخلی · روتین صبح و شب',
			'arka_modern_routine_explorer',
			[ 'heading' => 'آماده‌سازی پوست شفاف پیش از آرایش' ]
		),
		arka_el_section_block(
			'بخش ۰۹ · ریل افقی ۱۰ محصول جدید',
			'کانتینر داخلی · کاروسل افقی محصولات',
			'arka_modern_new_arrivals_rail',
			[ 'heading' => '۱۰ محصول برگزیده و جدید فصل' ]
		),
		arka_el_section_block(
			'بخش ۱۰ · گالری پلاروید «آرکا روی پوست شما»',
			'کانتینر داخلی · گالری پلاروید',
			'arka_modern_polaroid_ugc',
			[ 'heading' => 'آرکا روی پوست شما' ]
		),
		arka_el_section_block(
			'بخش ۱۱ · نظرات کج مشتریان',
			'کانتینر داخلی · کارت‌های نظر کج',
			'arka_modern_polaroid_reviews',
			[ 'heading' => 'تجربه واقعی بعد از استفاده' ]
		),
		arka_el_section_block(
			'بخش ۱۲ · مجله زیبایی و نوار اعتماد',
			'کانتینر داخلی · مقالات و تضمین‌ها',
			'arka_modern_journal_trust',
			[ 'heading' => 'مجله و یادداشت‌های زیبایی' ]
		),
	];
}

/**
 * Build modular, movable Header Template Elementor JSON (`arka_template` type = header)
 * using horizontal `arka-hf-row` containers and individual HF widgets.
 */
function arka_build_header_elementor_json( string $demo ): array {
	$defaults = arka_get_demo_defaults( $demo );

	if ( 'classic' === $demo ) {
		return [
			arka_el_container(
				[
					arka_el_container(
						[
							arka_el_widget( 'arka_hf_logo', [
								'skin_mode'   => 'classic',
								'brand_title' => 'ARKA',
							] ),
							arka_el_widget( 'arka_hf_search', [
								'skin_mode'    => 'classic',
								'variant'      => 'classic_bar',
								'placeholder'  => 'دنبال چی هستی؟...',
								'btn_text'     => 'جستجو',
								'_css_classes' => 'arka-hf-grow',
							] ),
							arka_el_widget( 'arka_hf_header_actions', [
								'skin_mode'     => 'classic',
								'show_search'   => 'no',
								'show_wishlist' => 'yes',
								'show_account'  => 'yes',
								'show_cart'     => 'yes',
								'cart_label'    => 'سبد خرید',
							] ),
						],
						[
							'content_width'        => 'full',
							'flex_direction'       => 'row',
							'flex_wrap'            => 'nowrap',
							'flex_align_items'     => 'center',
							'flex_justify_content' => 'space-between',
							'_css_classes'         => 'arka-hf-row max-w-[1440px] mx-auto px-4 lg:px-8 h-[72px] flex items-center justify-between gap-4 lg:gap-8',
						],
						true,
						'ردیف اول · لوگو، جستجو و حساب کاربری'
					),
					arka_el_container(
						[
							arka_el_widget( 'arka_hf_nav_menu', [
								'skin_mode'     => 'classic',
								'show_cat_btn'  => 'yes',
								'cat_btn_label' => 'دسته‌بندی‌ها',
								'links'         => [
									[ 'label' => 'فروشگاه', 'page_key' => 'shop' ],
									[ 'label' => 'تست رنگ و آندرتون', 'page_key' => 'quiz' ],
									[ 'label' => 'درباره مارکت', 'page_key' => 'about' ],
									[ 'label' => 'تماس و پشتیبانی', 'page_key' => 'contact' ],
									[ 'label' => 'سوالات متداول', 'page_key' => 'faq' ],
								],
							] ),
						],
						[
							'content_width'    => 'full',
							'flex_direction'   => 'row',
							'flex_wrap'        => 'nowrap',
							'flex_align_items' => 'center',
							'_css_classes'     => 'arka-hf-row hidden lg:flex max-w-[1440px] mx-auto px-8 h-12 items-center gap-8 border-t border-black/[0.05]',
						],
						true,
						'ردیف دوم · دکمه دسته‌بندی و منو'
					),
				],
				[
					'content_width'    => 'full',
					'flex_direction'   => 'column',
					'background_color' => '#FFFFFF',
					'_css_classes'     => 'arka-hf-sticky bg-white border-b border-black/[0.07]',
				],
				false,
				'هدر ۲ ردیفه مارکت کلاسیک'
			),
		];
	}

	if ( 'glass' === $demo ) {
		return [
			arka_el_container(
				[
					arka_el_widget( 'arka_hf_logo', [
						'skin_mode'   => 'glass',
						'brand_title' => 'آرکا',
						'brand_bold'  => 'آکوا',
					] ),
					arka_el_widget( 'arka_hf_nav_menu', [
						'skin_mode' => 'glass',
						'links'     => [
							[ 'label' => 'مجموعه محصولات', 'page_key' => 'shop' ],
							[ 'label' => 'رنگ‌یاب قطره‌ای', 'page_key' => 'quiz' ],
							[ 'label' => 'درباره آکوا', 'page_key' => 'about' ],
							[ 'label' => 'تماس با ما', 'page_key' => 'contact' ],
							[ 'label' => 'حساب من', 'page_key' => 'myaccount' ],
						],
					] ),
					arka_el_widget( 'arka_hf_header_actions', [
						'skin_mode'     => 'glass',
						'show_search'   => 'yes',
						'show_wishlist' => 'yes',
						'show_account'  => 'yes',
						'show_cart'     => 'yes',
						'cart_label'    => 'سبد',
					] ),
				],
				[
					'content_width'        => 'full',
					'flex_direction'       => 'row',
					'flex_wrap'            => 'nowrap',
					'flex_align_items'     => 'center',
					'flex_justify_content' => 'space-between',
					'_css_classes'         => 'arka-hf-sticky-float arka-hf-row max-w-[1400px] mx-auto mt-3 aqua-glass rounded-full px-5 lg:px-7 h-15 flex items-center justify-between gap-8 text-[#0B1218]',
				],
				false,
				'کپسول هدر شیشه‌ای آکوا گلس'
			),
		];
	}

	// Default: 'modern'
	return [
		arka_el_container(
			[
				arka_el_widget( 'arka_hf_announcement_bar', [
					'skin_mode'  => 'modern',
					'text'       => $defaults['announcement'],
					'bg_color'   => '#17120F',
					'text_color' => '#FBF8F4',
				] ),
			],
			[
				'content_width'  => 'full',
				'flex_direction' => 'column',
			],
			false,
			'نوار اطلاعیه بالای هدر مدرن'
		),
		arka_el_container(
			[
				arka_el_widget( 'arka_hf_logo', [
					'skin_mode'   => 'modern',
					'brand_title' => $defaults['brand_name'],
					'badge_char'  => 'آ',
				] ),
				arka_el_widget( 'arka_hf_nav_menu', [
					'skin_mode' => 'modern',
					'links'     => [
						[ 'label' => 'فروشگاه', 'page_key' => 'shop' ],
						[ 'label' => 'آزمون کشف رنگ', 'page_key' => 'quiz' ],
						[ 'label' => 'درباره ما', 'page_key' => 'about' ],
						[ 'label' => 'تماس با ما', 'page_key' => 'contact' ],
						[ 'label' => 'حساب و باشگاه', 'page_key' => 'myaccount' ],
					],
				] ),
				arka_el_widget( 'arka_hf_header_actions', [
					'skin_mode'     => 'modern',
					'show_search'   => 'yes',
					'show_wishlist' => 'yes',
					'show_account'  => 'yes',
					'show_cart'     => 'yes',
					'cart_label'    => 'سبد خرید',
				] ),
			],
			[
				'content_width'        => 'full',
				'flex_direction'       => 'row',
				'flex_wrap'            => 'nowrap',
				'flex_align_items'     => 'center',
				'flex_justify_content' => 'space-between',
				'_css_classes'         => 'arka-hf-sticky-float arka-hf-row max-w-[1400px] mx-auto mt-3 h-16 px-4 sm:px-7 rounded-full bg-[#FBF8F4]/90 backdrop-blur-xl border border-black/[0.09] shadow-[0_16px_42px_-18px_rgba(23,18,15,0.24)] flex items-center justify-between gap-4 lg:gap-8',
			],
			false,
			'کپسول شناور هدر مدرن'
		),
	];
}

/**
 * Build modular, multi-column Footer Template Elementor JSON (`arka_template` type = footer)
 * matching each demo's live preview footer 1:1 with movable columns & widgets.
 */
function arka_build_footer_elementor_json( string $demo ): array {
	$defaults = arka_get_demo_defaults( $demo );

	if ( 'classic' === $demo ) {
		return [
			arka_el_container(
				[
					arka_el_container(
						[
							arka_el_container(
								[
									arka_el_widget( 'arka_hf_footer_brand', [
										'skin_mode'   => 'classic',
										'brand_title' => 'ARKA',
										'phone'       => $defaults['phone'],
										'instagram'   => $defaults['instagram'],
										'address'     => $defaults['address'],
									] ),
								],
								[
									'content_width'  => 'full',
									'flex_direction' => 'column',
									'width'          => [ 'unit' => '%', 'size' => 32 ],
									'width_tablet'   => [ 'unit' => '%', 'size' => 48 ],
									'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
								],
								true,
								'ستون اول · برند و نشانی'
							),
							arka_el_container(
								[
									arka_el_widget( 'arka_hf_footer_links', [
										'skin_mode'  => 'classic',
										'col1_title' => 'دسترسی سریع',
										'col2_title' => 'محبوب‌ها',
										'col1_links' => [
											[ 'label' => 'پنل کاربری', 'page_key' => 'myaccount' ],
											[ 'label' => 'دسته‌بندی‌ها', 'page_key' => 'shop' ],
											[ 'label' => 'سوالات متداول', 'page_key' => 'faq' ],
										],
										'col2_links' => [
											[ 'label' => 'کشف رنگ پوست', 'page_key' => 'quiz' ],
											[ 'label' => 'درباره مارکت', 'page_key' => 'about' ],
											[ 'label' => 'تماس با پشتیبانی', 'page_key' => 'contact' ],
										],
									] ),
								],
								[
									'content_width'  => 'full',
									'flex_direction' => 'column',
									'width'          => [ 'unit' => '%', 'size' => 32 ],
									'width_tablet'   => [ 'unit' => '%', 'size' => 48 ],
									'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
								],
								true,
								'ستون دوم · لینک‌های سریع'
							),
							arka_el_container(
								[
									arka_el_widget( 'arka_hf_footer_newsletter', [
										'skin_mode'  => 'classic',
										'seal_title' => 'ضمانت اصالت و امنیت آرکا',
										'seal_sub'   => 'کد رهگیری و پرداخت ایمن شتاب',
									] ),
								],
								[
									'content_width'  => 'full',
									'flex_direction' => 'column',
									'width'          => [ 'unit' => '%', 'size' => 32 ],
									'width_tablet'   => [ 'unit' => '%', 'size' => 100 ],
									'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
								],
								true,
								'ستون سوم · نشان ضمانت'
							),
						],
						[
							'content_width'        => 'boxed',
							'boxed_width'          => [ 'unit' => 'px', 'size' => 1440 ],
							'flex_direction'       => 'row',
							'flex_wrap'            => 'wrap',
							'flex_align_items'     => 'flex-start',
							'flex_justify_content' => 'space-between',
							'padding'              => [ 'unit' => 'px', 'top' => '48', 'right' => '24', 'bottom' => '32', 'left' => '24', 'isLinked' => false ],
						],
						true,
						'ردیف ۳ ستونه فوتر مارکت'
					),
					arka_el_container(
						[
							arka_el_widget( 'arka_hf_footer_bottom', [
								'skin_mode'        => 'classic',
								'copyright'        => 'تمامی حقوق برای فروشگاه اینترنتی آرکا بیوتی محفوظ است.',
								'right_note'       => 'طراحی فروشگاه جامع زیبایی · نسخه ۲',
								'show_mobile_dock' => 'yes',
							] ),
						],
						[
							'content_width'  => 'boxed',
							'boxed_width'    => [ 'unit' => 'px', 'size' => 1440 ],
							'flex_direction' => 'column',
							'padding'        => [ 'unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '16', 'left' => '24', 'isLinked' => false ],
						],
						true,
						'نوار کپی‌رایت و داک موبایل'
					),
				],
				[
					'content_width'    => 'full',
					'flex_direction'   => 'column',
					'background_color' => '#0B0B0D',
					'_css_classes'     => 'bg-[#0B0B0D] text-white mt-12',
				],
				false,
				'پوسته فوتر مارکت کلاسیک'
			),
		];
	}

	if ( 'glass' === $demo ) {
		return [
			arka_el_container(
				[
					arka_el_container(
						[
							arka_el_container(
								[
									arka_el_widget( 'arka_hf_footer_brand', [
										'skin_mode'   => 'glass',
										'brand_title' => 'آرکا آکوا گلس',
										'description' => 'تلاقی شفافیت اپتیکال، فرمولاسیون سبک بر پایه آب و سطح‌سازی مینیمال برای پوست‌های زنده و تنفس‌پذیر.',
										'phone'       => $defaults['phone'],
										'instagram'   => $defaults['instagram'],
										'address'     => $defaults['address'],
									] ),
								],
								[
									'content_width'  => 'full',
									'flex_direction' => 'column',
									'width'          => [ 'unit' => '%', 'size' => 32 ],
									'width_tablet'   => [ 'unit' => '%', 'size' => 48 ],
									'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
								],
								true,
								'ستون اول · برند آکوا'
							),
							arka_el_container(
								[
									arka_el_widget( 'arka_hf_footer_links', [
										'skin_mode'  => 'glass',
										'col1_title' => 'مسیرها',
										'col2_title' => 'پشتیبانی',
										'col1_links' => [
											[ 'label' => 'فروشگاه', 'page_key' => 'shop' ],
											[ 'label' => 'رنگ‌یاب قطره‌ای', 'page_key' => 'quiz' ],
											[ 'label' => 'درباره آکوا', 'page_key' => 'about' ],
											[ 'label' => 'تماس با ما', 'page_key' => 'contact' ],
										],
										'col2_links' => [
											[ 'label' => 'سوالات متداول و مرجوعی', 'page_key' => 'faq' ],
											[ 'label' => 'سبد آکوا', 'page_key' => 'cart' ],
											[ 'label' => 'باشگاه آرکا', 'page_key' => 'myaccount' ],
										],
									] ),
								],
								[
									'content_width'  => 'full',
									'flex_direction' => 'column',
									'width'          => [ 'unit' => '%', 'size' => 32 ],
									'width_tablet'   => [ 'unit' => '%', 'size' => 48 ],
									'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
								],
								true,
								'ستون دوم · مسیرهای آکوا'
							),
							arka_el_container(
								[
									arka_el_widget( 'arka_hf_footer_newsletter', [
										'skin_mode' => 'glass',
										'title'     => 'خبرنامه شفافیت',
										'subtitle'  => 'اطلاع از فرمول‌های آبرسان و محصولات تازه آکوا.',
										'btn_text'  => 'ثبت',
									] ),
								],
								[
									'content_width'  => 'full',
									'flex_direction' => 'column',
									'width'          => [ 'unit' => '%', 'size' => 32 ],
									'width_tablet'   => [ 'unit' => '%', 'size' => 100 ],
									'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
								],
								true,
								'ستون سوم · خبرنامه آکوا'
							),
						],
						[
							'content_width'        => 'boxed',
							'boxed_width'          => [ 'unit' => 'px', 'size' => 1400 ],
							'flex_direction'       => 'row',
							'flex_wrap'            => 'wrap',
							'flex_align_items'     => 'flex-start',
							'flex_justify_content' => 'space-between',
							'padding'              => [ 'unit' => 'px', 'top' => '52', 'right' => '24', 'bottom' => '32', 'left' => '24', 'isLinked' => false ],
						],
						true,
						'ردیف ۳ ستونه فوتر آکوا'
					),
					arka_el_container(
						[
							arka_el_widget( 'arka_hf_footer_bottom', [
								'skin_mode'        => 'glass',
								'copyright'        => '© ۱۴۰۳–۱۴۰۴ آرکا آکوا — طراحی ترکیبی شفاف و مینیمال',
								'right_note'       => 'فرمولاسیون سبک بر پایه آب',
								'show_mobile_dock' => 'yes',
							] ),
						],
						[
							'content_width'  => 'boxed',
							'boxed_width'    => [ 'unit' => 'px', 'size' => 1400 ],
							'flex_direction' => 'column',
							'padding'        => [ 'unit' => 'px', 'top' => '0', 'right' => '24', 'bottom' => '20', 'left' => '24', 'isLinked' => false ],
						],
						true,
						'نوار کپی‌رایت و داک شیشه‌ای موبایل'
					),
				],
				[
					'content_width'    => 'full',
					'flex_direction'   => 'column',
					'background_color' => '#0B1218',
					'_css_classes'     => 'mt-16 bg-[#0B1218] text-[#F2F6F8] border-t border-white/10',
				],
				false,
				'پوسته فوتر لیکویید گلس'
			),
		];
	}

	// Default: 'modern' Dark Rounded Bento Footer
	return [
		arka_el_container(
			[
				arka_el_container(
					[
						arka_el_container(
							[
								arka_el_widget( 'arka_hf_footer_brand', [
									'skin_mode'   => 'modern',
									'brand_title' => $defaults['brand_name'],
									'description' => 'آرایشی معاصر، فرمولاسیون وگان و رنگ‌هایی مهندسی‌شده برای تناژ واقعی پوست ایرانی — با ارسال اکسپرس.',
									'phone'       => $defaults['phone'],
									'instagram'   => $defaults['instagram'],
									'address'     => $defaults['address'],
								] ),
							],
							[
								'content_width'  => 'full',
								'flex_direction' => 'column',
								'width'          => [ 'unit' => '%', 'size' => 32 ],
								'width_tablet'   => [ 'unit' => '%', 'size' => 48 ],
								'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
							],
							true,
							'کارت اول · ارتباط مستقیم با بوتیک'
						),
						arka_el_container(
							[
								arka_el_widget( 'arka_hf_footer_links', [
									'skin_mode'  => 'modern',
									'col1_title' => 'فروشگاه و راهنما',
									'col2_title' => 'خدمات مشتریان',
									'col1_links' => [
										[ 'label' => 'همه محصولات', 'page_key' => 'shop' ],
										[ 'label' => 'آزمون کشف رنگ', 'page_key' => 'quiz' ],
										[ 'label' => 'درباره ما', 'page_key' => 'about' ],
										[ 'label' => 'تماس با ما', 'page_key' => 'contact' ],
									],
									'col2_links' => [
										[ 'label' => 'پرسش‌های متداول', 'page_key' => 'faq' ],
										[ 'label' => 'سبد خرید', 'page_key' => 'cart' ],
										[ 'label' => 'پیگیری سفارش و باشگاه', 'page_key' => 'myaccount' ],
										[ 'label' => 'تسویه سریع', 'page_key' => 'checkout' ],
									],
								] ),
							],
							[
								'content_width'  => 'full',
								'flex_direction' => 'column',
								'width'          => [ 'unit' => '%', 'size' => 32 ],
								'width_tablet'   => [ 'unit' => '%', 'size' => 48 ],
								'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
							],
							true,
							'کارت دوم · ستون‌های لینک فوتر'
						),
						arka_el_container(
							[
								arka_el_widget( 'arka_hf_footer_newsletter', [
									'skin_mode' => 'modern',
									'title'     => 'عضویت در باشگاه استودیو آرکا',
									'subtitle'  => 'زودتر از همه از رنگ‌های فصلی و ست‌های محدود مطلع شوید و کد ۱۰٪ (ARKA10) هدیه بگیرید.',
									'btn_text'  => 'عضویت',
								] ),
							],
							[
								'content_width'  => 'full',
								'flex_direction' => 'column',
								'width'          => [ 'unit' => '%', 'size' => 32 ],
								'width_tablet'   => [ 'unit' => '%', 'size' => 100 ],
								'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
							],
							true,
							'کارت سوم · خبرنامه باشگاه آرکا'
						),
					],
					[
						'content_width'        => 'full',
						'flex_direction'       => 'row',
						'flex_wrap'            => 'wrap',
						'flex_align_items'     => 'stretch',
						'flex_justify_content' => 'space-between',
						'padding'              => [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '24', 'left' => '0', 'isLinked' => false ],
					],
					true,
					'ردیف ۳ کارت بنتو فوتر مدرن'
				),
				arka_el_container(
					[
						arka_el_widget( 'arka_hf_footer_bottom', [
							'skin_mode'        => 'modern',
							'copyright'        => '© ۱۴۰۳–۱۴۰۴ ' . $defaults['brand_name'] . ' — تمامی حقوق محفوظ است.',
							'right_note'       => 'تضمین اصالت کالا · بدون تست حیوانی',
							'show_mobile_dock' => 'yes',
						] ),
					],
					[
						'content_width'  => 'full',
						'flex_direction' => 'column',
					],
					true,
					'نوار کپی‌رایت کپسولی و داک موبایل'
				),
			],
			[
				'content_width'    => 'boxed',
				'boxed_width'      => [ 'unit' => 'px', 'size' => 1440 ],
				'flex_direction'   => 'column',
				'background_color' => '#17120F',
				'_css_classes'     => 'max-w-[1440px] mx-auto rounded-[36px] sm:rounded-[48px] bg-[#17120F] text-[#FBF8F4] overflow-hidden relative shadow-[0_30px_80px_-28px_rgba(23,18,15,0.45)] p-6 sm:p-10 lg:p-14 mt-16 mb-20 lg:mb-6',
				'padding'          => [ 'unit' => 'px', 'top' => '40', 'right' => '32', 'bottom' => '40', 'left' => '32', 'isLinked' => false ],
			],
			false,
			'کانتینر اصلی فوتر بنتو مدرن'
		),
	];
}

/**
 * Create or update an Elementor-editable `arka_template` post (Header or Footer) for an isolated demo.
 */
function arka_upsert_demo_template( string $demo, string $type, string $title, array $elementor_data ): int {
	$opt_key   = 'arka_demo_' . $demo . '_templates';
	$templates = get_option( $opt_key, [] );
	$existing  = isset( $templates[ $type ] ) ? (int) $templates[ $type ] : 0;

	if ( $existing > 0 && 'arka_template' === get_post_type( $existing ) ) {
		wp_update_post( [
			'ID'          => $existing,
			'post_title'  => $title,
			'post_status' => 'publish',
		] );
		$post_id = $existing;
	} else {
		$post_id = wp_insert_post( [
			'post_title'   => $title,
			'post_name'    => sanitize_title( 'arka-' . $demo . '-' . $type ),
			'post_content' => '',
			'post_status'  => 'publish',
			'post_type'    => 'arka_template',
		] );
	}

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return 0;
	}

	update_post_meta( $post_id, '_arka_demo_skin', $demo );
	update_post_meta( $post_id, '_arka_template_type', $type );
	update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
	update_post_meta( $post_id, '_elementor_template_type', 'page' );
	update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
	update_post_meta( $post_id, '_elementor_page_settings', [ 'hide_title' => 'yes' ] );
	update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $elementor_data, JSON_UNESCAPED_UNICODE ) ) );

	$templates[ $type ] = $post_id;
	update_option( $opt_key, $templates );

	return $post_id;
}

/**
 * Create or update an Elementor-editable page strictly inside a demo's isolated namespace.
 */
function arka_upsert_isolated_page( string $demo, string $page_key, string $title, array $elementor_data, string $fallback_shortcode = '' ): int {
	$pages_option = 'arka_demo_' . $demo . '_pages';
	$saved_pages  = get_option( $pages_option, [] );
	$slug         = sanitize_title( 'arka-' . $demo . '-' . $page_key );
	$existing_id  = isset( $saved_pages[ $page_key ] ) ? (int) $saved_pages[ $page_key ] : 0;

	$post_content = $fallback_shortcode ?: '<!-- wp:shortcode -->[arka_elementor_notice]<!-- /wp:shortcode -->';

	if ( $existing_id > 0 && get_post( $existing_id ) ) {
		wp_update_post( [
			'ID'           => $existing_id,
			'post_title'   => $title,
			'post_content' => $post_content,
			'post_status'  => 'publish',
		] );
		$post_id = $existing_id;
	} else {
		$post_id = wp_insert_post( [
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => $post_content,
			'post_status'  => 'publish',
			'post_type'    => 'page',
		] );
	}

	if ( is_wp_error( $post_id ) || ! $post_id ) {
		return 0;
	}

	update_post_meta( $post_id, '_arka_demo_skin', $demo );
	update_post_meta( $post_id, '_arka_page_key', $page_key );
	update_post_meta( $post_id, '_wp_page_template', 'page.php' );

	if ( ! empty( $elementor_data ) ) {
		update_post_meta( $post_id, '_elementor_edit_mode', 'builder' );
		update_post_meta( $post_id, '_elementor_template_type', 'wp-page' );
		update_post_meta( $post_id, '_elementor_version', defined( 'ELEMENTOR_VERSION' ) ? ELEMENTOR_VERSION : '3.25.0' );
		update_post_meta( $post_id, '_elementor_page_settings', [ 'hide_title' => 'yes' ] );
		update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $elementor_data, JSON_UNESCAPED_UNICODE ) ) );
	}

	$saved_pages[ $page_key ] = $post_id;
	update_option( $pages_option, $saved_pages );

	return $post_id;
}

/**
 * Count isolated WooCommerce products belonging strictly to one demo.
 */
function arka_count_isolated_products( string $demo ): int {
	$ids = get_posts( [
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => -1,
		'fields'         => 'ids',
		'meta_key'       => '_arka_demo_skin',
		'meta_value'     => $demo,
	] );
	return is_array( $ids ) ? count( $ids ) : 0;
}

/**
 * Import sample images to WP Media Library & seed strictly demo-isolated WooCommerce products cleanly (idempotent by SKU).
 * Always sets `_arka_demo_skin`, `_arka_cat_slug`, assigns `product_cat`, and backfills missing thumbnails.
 */
function arka_seed_woocommerce_products( string $demo = '' ): int {
	if ( ! class_exists( 'WC_Product_Simple' ) ) {
		return 0;
	}

	$demos   = '' !== $demo && in_array( $demo, arka_get_valid_demos(), true ) ? [ $demo ] : arka_get_valid_demos();
	$created = 0;

	foreach ( $demos as $target_demo ) {
		foreach ( arka_get_sample_products( $target_demo ) as $item ) {
			$term = term_exists( $item['category'], 'product_cat' );
			if ( ! $term ) {
				$term = wp_insert_term( $item['category'], 'product_cat' );
			}
			$term_id = ( ! is_wp_error( $term ) && isset( $term['term_id'] ) ) ? (int) $term['term_id'] : 0;

			$existing_id = wc_get_product_id_by_sku( $item['sku'] );
			if ( $existing_id ) {
				update_post_meta( $existing_id, '_arka_demo_skin', $target_demo );
				update_post_meta( $existing_id, '_arka_cat_slug', $item['cat_slug'] ?? 'face' );
				update_post_meta( $existing_id, '_arka_brand', $item['brand'] );
				update_post_meta( $existing_id, '_arka_brand_latin', $item['brand_latin'] ?? 'ARKA STUDIO' );
				update_post_meta( $existing_id, '_arka_badge', $item['badge'] ?? '' );
				update_post_meta( $existing_id, '_arka_cat_group', $item['cat_group'] ?? 'lips_face' );
				update_post_meta( $existing_id, '_arka_shades', wp_json_encode( $item['shades'], JSON_UNESCAPED_UNICODE ) );

				if ( $term_id > 0 ) {
					$assigned = wp_get_post_terms( $existing_id, 'product_cat', [ 'fields' => 'ids' ] );
					if ( empty( $assigned ) || is_wp_error( $assigned ) ) {
						wp_set_object_terms( $existing_id, [ $term_id ], 'product_cat' );
					}
				}

				if ( ! has_post_thumbnail( $existing_id ) || ! file_exists( (string) get_attached_file( (int) get_post_thumbnail_id( $existing_id ) ) ) ) {
					$img_path = ARKA_THEME_DIR . '/assets/images/' . $item['image_file'];
					if ( file_exists( $img_path ) ) {
						$attach_id = arka_import_local_image( $img_path, $existing_id );
						if ( $attach_id ) {
							set_post_thumbnail( $existing_id, $attach_id );
						}
					}
				}
				continue;
			}

			$product = new WC_Product_Simple();
			$product->set_name( $item['name'] );
			$product->set_sku( $item['sku'] );
			$product->set_regular_price( $item['price'] );
			if ( ! empty( $item['sale_price'] ) ) {
				$product->set_sale_price( $item['sale_price'] );
			}
			$product->set_short_description( $item['short_desc'] );
			$product->set_description( $item['short_desc'] );
			$product->set_status( 'publish' );
			$product->set_catalog_visibility( 'visible' );
			$product->set_stock_status( 'instock' );

			if ( $term_id > 0 ) {
				$product->set_category_ids( [ $term_id ] );
			}

			$pid = $product->save();
			if ( $pid ) {
				update_post_meta( $pid, '_arka_demo_skin', $target_demo );
				update_post_meta( $pid, '_arka_cat_slug', $item['cat_slug'] ?? 'face' );
				update_post_meta( $pid, '_arka_brand', $item['brand'] );
				update_post_meta( $pid, '_arka_brand_latin', $item['brand_latin'] ?? 'ARKA STUDIO' );
				update_post_meta( $pid, '_arka_badge', $item['badge'] ?? '' );
				update_post_meta( $pid, '_arka_cat_group', $item['cat_group'] ?? 'lips_face' );
				update_post_meta( $pid, '_arka_shades', wp_json_encode( $item['shades'], JSON_UNESCAPED_UNICODE ) );

				$img_path = ARKA_THEME_DIR . '/assets/images/' . $item['image_file'];
				if ( file_exists( $img_path ) ) {
					$attach_id = arka_import_local_image( $img_path, $pid );
					if ( $attach_id ) {
						set_post_thumbnail( $pid, $attach_id );
					}
				}
				++$created;
			}
		}
	}

	return $created;
}

/**
 * Safely copy a local bundled theme image into WordPress Media Library (deduplicated by `_arka_source_file`).
 */
function arka_import_local_image( string $file_path, int $post_id = 0 ): int {
	if ( ! file_exists( $file_path ) ) {
		return 0;
	}

	$filename = basename( $file_path );
	$existing = get_posts( [
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'posts_per_page' => 1,
		'fields'         => 'ids',
		'meta_key'       => '_arka_source_file',
		'meta_value'     => $filename,
	] );
	if ( ! empty( $existing ) ) {
		$existing_att_id = (int) $existing[0];
		$attached_file   = get_attached_file( $existing_att_id );
		if ( $attached_file && file_exists( $attached_file ) ) {
			return $existing_att_id;
		}
	}

	require_once ABSPATH . 'wp-admin/includes/file.php';
	require_once ABSPATH . 'wp-admin/includes/image.php';

	$contents = file_get_contents( $file_path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( false === $contents ) {
		return 0;
	}

	$upload = wp_upload_bits( $filename, null, $contents );
	if ( ! empty( $upload['error'] ) || empty( $upload['file'] ) ) {
		return 0;
	}

	$dest_file  = $upload['file'];
	$filetype   = wp_check_filetype( basename( $dest_file ), null );
	$attachment = [
		'guid'           => $upload['url'],
		'post_mime_type' => $filetype['type'] ?: 'image/jpeg',
		'post_title'     => sanitize_file_name( preg_replace( '/\.[^.]+$/', '', basename( $dest_file ) ) ),
		'post_content'   => '',
		'post_status'    => 'inherit',
	];

	$attach_id = wp_insert_attachment( $attachment, $dest_file, $post_id );
	if ( ! is_wp_error( $attach_id ) ) {
		$attach_data = wp_generate_attachment_metadata( $attach_id, $dest_file );
		wp_update_attachment_metadata( $attach_id, $attach_data );
		update_post_meta( $attach_id, '_arka_source_file', $filename );
		return (int) $attach_id;
	}

	return 0;
}

/**
 * Import ONE isolated demo completely (Database row + Elementor Header & Footer Templates + 9 Nested Elementor Pages + Menus + Isolated Products).
 */
function arka_import_isolated_demo( string $demo, bool $activate = true ): array {
	if ( ! in_array( $demo, arka_get_valid_demos(), true ) ) {
		return [ 'success' => false, 'message' => 'دمو معتبر نیست' ];
	}

	// Ensure Elementor Flexbox Container & Nested Elements experiments are active so imported nested blueprints edit natively.
	update_option( 'elementor_experiment-container', 'active' );
	update_option( 'elementor_experiment-nested-elements', 'active' );

	arka_install_isolated_tables();
	$defaults = arka_get_demo_defaults( $demo );
	arka_save_demo_setting( $demo, 'theme_config', $defaults );

	$seeded_products = arka_seed_woocommerce_products( $demo );

	// Build modular Elementor-editable Header & Footer Templates for this demo
	$header_id = arka_upsert_demo_template(
		$demo,
		'header',
		'هدر المنتوری — ' . $defaults['title'],
		arka_build_header_elementor_json( $demo )
	);

	$footer_id = arka_upsert_demo_template(
		$demo,
		'footer',
		'فوتر المنتوری — ' . $defaults['title'],
		arka_build_footer_elementor_json( $demo )
	);

	$home_id = arka_upsert_isolated_page(
		$demo,
		'home',
		'صفحه اصلی — ' . $defaults['title'],
		arka_build_home_elementor_json( $demo )
	);

	// Standard Page: About Us with Nested 2-Column Elementor Flexbox Containers
	$about_id = arka_upsert_isolated_page(
		$demo,
		'about',
		'درباره ما — ' . $defaults['brand_name'],
		[
			arka_el_container(
				[
					arka_el_container(
						[
							arka_el_widget( 'heading', [
								'title' => 'داستان ' . $defaults['brand_name'],
								'size'  => 'xl',
							] ),
							arka_el_widget( 'text-editor', [
								'editor' => '<p>' . esc_html( $defaults['tagline'] ) . ' — فرمولاسیون وگان، بدون تست حیوانی و تولیدشده بر پایه تناژ واقعی پوست ایرانی.</p>',
							] ),
						],
						[
							'content_width'  => 'full',
							'flex_direction' => 'column',
							'width'          => [ 'unit' => '%', 'size' => 55 ],
							'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
						],
						true,
						'ستون راست · داستان برند'
					),
					arka_el_container(
						[
							arka_el_widget( 'arka_faq_accordion', [
								'heading' => 'چرا ' . $defaults['brand_name'] . '؟',
							] ),
						],
						[
							'content_width'  => 'full',
							'flex_direction' => 'column',
							'width'          => [ 'unit' => '%', 'size' => 45 ],
							'width_mobile'   => [ 'unit' => '%', 'size' => 100 ],
						],
						true,
						'ستون چپ · نقاط قوت و پرسش‌ها'
					),
				],
				[
					'content_width'  => 'boxed',
					'flex_direction' => 'row',
					'flex_wrap'      => 'wrap',
					'padding'        => [ 'unit' => 'px', 'top' => '40', 'right' => '16', 'bottom' => '40', 'left' => '16', 'isLinked' => false ],
				],
				false,
				'بخش ۰۱ · معرفی دو ستونه درباره ما'
			),
		]
	);

	// Standard Page: Contact Us with Nested Inner Container
	$contact_id = arka_upsert_isolated_page(
		$demo,
		'contact',
		'تماس با ما — ' . $defaults['brand_name'],
		[
			arka_el_section_block(
				'بخش ۰۱ · اطلاعات بوتیک و فرم تماس',
				'کانتینر داخلی · فرم تماس',
				'arka_contact_studio',
				[
					'heading' => 'ارتباط با مشاوران ' . $defaults['brand_name'],
					'phone'   => $defaults['phone'],
					'address' => $defaults['address'],
				]
			),
		]
	);

	// Standard Page: FAQ
	$faq_id = arka_upsert_isolated_page(
		$demo,
		'faq',
		'پرسش‌های متداول و مرجوعی — ' . $defaults['brand_name'],
		[
			arka_el_section_block(
				'بخش ۰۱ · سوالات متداول مشتریان',
				'کانتینر داخلی · آکاردئون پرسش‌ها',
				'arka_faq_accordion'
			),
		]
	);

	// Standard Page: Interactive Shade Quiz
	$quiz_id = arka_upsert_isolated_page(
		$demo,
		'quiz',
		'آزمون کشف رنگ — ' . $defaults['brand_name'],
		[
			arka_el_section_block(
				'بخش ۰۱ · آزمون هوشمند رنگ پوست',
				'کانتینر داخلی · انتخابگر آندرتون',
				'arka_shade_quiz'
			),
		]
	);

	// Shop Page (Elementor-editable wrapper)
	$shop_id = arka_upsert_isolated_page(
		$demo,
		'shop',
		'فروشگاه — ' . $defaults['brand_name'],
		[
			arka_el_section_block(
				'بخش ۰۱ · کاتالوگ محصولات فروشگاه',
				'کانتینر داخلی · لیست ووکامرس',
				'arka_wc_checkout_cart_embed',
				[ 'mode' => 'shop' ]
			),
		],
		'[products limit="16" columns="4" paginate="true"]'
	);

	// Cart Page (Elementor-editable container wrapping WooCommerce Cart template)
	$cart_id = arka_upsert_isolated_page(
		$demo,
		'cart',
		'سبد خرید — ' . $defaults['brand_name'],
		[
			arka_el_section_block(
				'بخش ۰۱ · سبد خرید اختصاصی دمو',
				'کانتینر داخلی · جدول سبد خرید ووکامرس',
				'arka_wc_checkout_cart_embed',
				[ 'mode' => 'cart' ]
			),
		],
		'[woocommerce_cart]'
	);

	// Checkout Page (Elementor-editable container wrapping WooCommerce Checkout template)
	$checkout_id = arka_upsert_isolated_page(
		$demo,
		'checkout',
		'تسویه حساب — ' . $defaults['brand_name'],
		[
			arka_el_section_block(
				'بخش ۰۱ · فرم تسویه حساب اختصاصی دمو',
				'کانتینر داخلی · تسویه ووکامرس',
				'arka_wc_checkout_cart_embed',
				[ 'mode' => 'checkout' ]
			),
		],
		'[woocommerce_checkout]'
	);

	// My Account Portal (Elementor-editable container wrapping WooCommerce My Account)
	$account_id = arka_upsert_isolated_page(
		$demo,
		'myaccount',
		$defaults['club_name'],
		[
			arka_el_section_block(
				'بخش ۰۱ · پنل حساب کاربری و باشگاه مشتریان',
				'کانتینر داخلی · پورتال ووکامرس',
				'arka_wc_checkout_cart_embed',
				[ 'mode' => 'myaccount' ]
			),
		],
		'[woocommerce_my_account]'
	);

	arka_build_isolated_menu( $demo, [
		'home'      => $home_id,
		'shop'      => $shop_id,
		'quiz'      => $quiz_id,
		'about'     => $about_id,
		'contact'   => $contact_id,
		'faq'       => $faq_id,
		'myaccount' => $account_id,
	] );

	if ( $activate ) {
		arka_activate_demo_environment( $demo );
	}

	if ( class_exists( '\Elementor\Plugin' ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}

	return [
		'success'   => true,
		'demo'      => $demo,
		'header_id' => $header_id,
		'footer_id' => $footer_id,
		'home_id'   => $home_id,
		'pages'     => [
			'home'      => $home_id,
			'shop'      => $shop_id,
			'cart'      => $cart_id,
			'checkout'  => $checkout_id,
			'myaccount' => $account_id,
			'about'     => $about_id,
			'contact'   => $contact_id,
			'quiz'      => $quiz_id,
			'faq'       => $faq_id,
		],
		'products'  => $seeded_products,
	];
}

/**
 * Create isolated WordPress menu for a demo without touching other demos' menus.
 */
function arka_build_isolated_menu( string $demo, array $page_ids ): void {
	$menu_name = 'Arka Beauty — ' . ucfirst( $demo );
	$menu_obj  = wp_get_nav_menu_object( $menu_name );
	$menu_id   = $menu_obj ? (int) $menu_obj->term_id : (int) wp_create_nav_menu( $menu_name );

	if ( ! $menu_id || is_wp_error( $menu_id ) ) {
		return;
	}

	$existing_items = wp_get_nav_menu_items( $menu_id );
	if ( empty( $existing_items ) ) {
		$items = [
			'خانه'            => $page_ids['home'] ?? 0,
			'فروشگاه'         => $page_ids['shop'] ?? 0,
			'کشف رنگ'         => $page_ids['quiz'] ?? 0,
			'درباره ما'       => $page_ids['about'] ?? 0,
			'تماس با ما'      => $page_ids['contact'] ?? 0,
			'پرسش‌های متداول' => $page_ids['faq'] ?? 0,
			'حساب کاربری'     => $page_ids['myaccount'] ?? 0,
		];

		foreach ( $items as $label => $pid ) {
			if ( $pid ) {
				wp_update_nav_menu_item( $menu_id, 0, [
					'menu-item-title'     => $label,
					'menu-item-object-id' => $pid,
					'menu-item-object'    => 'page',
					'menu-item-type'      => 'post_type',
					'menu-item-status'    => 'publish',
				] );
			}
		}
	}

	$locations                         = get_theme_mod( 'nav_menu_locations', [] );
	$locations[ 'arka_menu_' . $demo ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Point active Front Page + WooCommerce Cart/Checkout/Account/Shop endpoints cleanly to this demo's isolated pages.
 */
function arka_activate_demo_environment( string $demo ): void {
	update_option( 'arka_active_demo', $demo );
	$pages = get_option( 'arka_demo_' . $demo . '_pages', [] );

	if ( ! empty( $pages['home'] ) ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', (int) $pages['home'] );
	}
	if ( ! empty( $pages['shop'] ) ) {
		update_option( 'woocommerce_shop_page_id', (int) $pages['shop'] );
	}
	if ( ! empty( $pages['cart'] ) ) {
		update_option( 'woocommerce_cart_page_id', (int) $pages['cart'] );
	}
	if ( ! empty( $pages['checkout'] ) ) {
		update_option( 'woocommerce_checkout_page_id', (int) $pages['checkout'] );
	}
	if ( ! empty( $pages['myaccount'] ) ) {
		update_option( 'woocommerce_myaccount_page_id', (int) $pages['myaccount'] );
	}
}

/**
 * Helper: Get isolated page URL for active demo (falls back cleanly).
 */
function arka_get_demo_page_url( string $page_key, string $demo = '' ): string {
	if ( '' === $demo ) {
		$demo = arka_get_active_demo();
	}
	$pages = get_option( 'arka_demo_' . $demo . '_pages', [] );
	if ( ! empty( $pages[ $page_key ] ) && get_post_status( (int) $pages[ $page_key ] ) === 'publish' ) {
		return (string) get_permalink( (int) $pages[ $page_key ] );
	}
	if ( 'shop' === $page_key && function_exists( 'wc_get_page_permalink' ) ) {
		return (string) wc_get_page_permalink( 'shop' );
	}
	if ( 'cart' === $page_key && function_exists( 'wc_get_cart_url' ) ) {
		return (string) wc_get_cart_url();
	}
	if ( 'checkout' === $page_key && function_exists( 'wc_get_checkout_url' ) ) {
		return (string) wc_get_checkout_url();
	}
	if ( 'myaccount' === $page_key && function_exists( 'wc_get_account_endpoint_url' ) ) {
		return (string) wc_get_page_permalink( 'myaccount' );
	}
	return home_url( '/' );
}
