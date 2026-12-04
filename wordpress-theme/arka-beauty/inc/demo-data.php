<?php
/**
 * Bundled Per-Demo Isolated Catalogs, Category Slug Normalization & Demo Default Settings.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return demo-specific branding, colors, and contact configuration.
 */
function arka_get_demo_defaults( string $demo ): array {
	$base = [
		'modern' => [
			'demo_id'      => 'modern',
			'title'        => 'دموی ۱ · ادیتوریال مدرن',
			'brand_name'   => 'آرکا بیوتی',
			'tagline'      => 'پوستِ زنده، رنگِ خالص و بی‌تکلف',
			'accent'       => '#C82854',
			'surface'      => '#FBF8F4',
			'dark'         => '#17120F',
			'phone'        => '۰۹۱۲۳۴۵۶۷۸۹',
			'instagram'    => '@arka.beauty',
			'address'      => 'تهران، خیابان فرشته، نبش کوچه مریم، پلاک ۱۸',
			'announcement' => 'ارسال اکسپرس رایگان برای سفارش‌های بالای ۲٬۵۰۰٬۰۰۰ تومان · کد هدیه نخستین خرید: ARKA10',
			'club_name'    => 'باشگاه استودیو آرکا',
		],
		'classic' => [
			'demo_id'      => 'classic',
			'title'        => 'دموی ۲ · آرکا مارکت جامع',
			'brand_name'   => 'آرکا بیوتی مارکت',
			'tagline'      => 'فروشگاه چندبرندی لوازم آرایشی و مراقبتی اصل',
			'accent'       => '#E12D67',
			'surface'      => '#FFFFFF',
			'dark'         => '#111113',
			'phone'        => '۰۲۱-۸۸۷۷۶۶۵۵',
			'instagram'    => '@arka.market',
			'address'      => 'تهران، بلوار جردن، مجتمع تجاری آرکا، طبقه ۲',
			'announcement' => 'ارسال اکسپرس سفارش‌های بالای ۲٬۵۰۰٬۰۰۰ تومان رایگان + تضمین اصالت کالا',
			'club_name'    => 'حساب آرکا مارکت',
		],
		'glass' => [
			'demo_id'      => 'glass',
			'title'        => 'دموی ۳ · آکوا لیکویید گلس',
			'brand_name'   => 'آرکا آکوا',
			'tagline'      => 'شفافیتِ هوشمند، درخششِ پوستِ زنده',
			'accent'       => '#2D9A95',
			'surface'      => '#F6F8FA',
			'dark'         => '#0B1218',
			'phone'        => '۰۹۱۲۳۴۵۶۷۸۹',
			'instagram'    => '@arka.aqua',
			'address'      => 'تهران، خیابان فرشته، گالری شیشه‌ای آرکا، پلاک ۱۸',
			'announcement' => 'ارسال سریع با بسته‌بندی خنک‌کننده رایگان بالای ۲٬۵۰۰٬۰۰۰ تومان · کد ARKA10',
			'club_name'    => 'کلاب کریستال آکوا',
		],
	];

	return $base[ $demo ] ?? $base['modern'];
}

/**
 * Canonical mapping from URL/widget category slugs & aliases to clean Persian category names.
 */
function arka_get_category_slug_aliases(): array {
	return [
		'lips'              => 'لب',
		'eyes'              => 'چشم',
		'face'              => 'صورت',
		'skincare'          => 'مراقبت از پوست',
		'fragrance'         => 'عطر',
		'nails'             => 'ناخن',
		'tools'             => 'ابزار',
		'sets'              => 'ست‌های هدیه',
		'لب و رژلب'         => 'لب',
		'آرایش چشم'         => 'چشم',
		'پوست و کرم‌پودر'   => 'صورت',
		'مراقبت پوست'       => 'مراقبت از پوست',
		'عطر و ادکلن'       => 'عطر',
		'ناخن و ابزار'      => 'ناخن',
		'رژگونه و پودر'     => 'صورت',
		'ابزار و براش'      => 'ابزار',
		'پکیج و هدیه'       => 'ست‌های هدیه',
	];
}

/**
 * Resolve any incoming ?cat= slug or Persian display alias into canonical Persian category label.
 */
function arka_resolve_category_label( string $slug_or_name ): string {
	$clean = trim( $slug_or_name );
	if ( '' === $clean || 'all' === strtolower( $clean ) ) {
		return '';
	}

	$aliases = arka_get_category_slug_aliases();
	$lower   = strtolower( $clean );
	if ( isset( $aliases[ $lower ] ) ) {
		return $aliases[ $lower ];
	}
	if ( isset( $aliases[ $clean ] ) ) {
		return $aliases[ $clean ];
	}

	return $clean;
}

/**
 * Complete 16-Item Catalog Definition Per Demo (`modern`, `classic`, `glass`) with strictly isolated SKUs
 * covering all 8 categories and all 6 partner brands across all 12 studio JPG assets.
 */
function arka_get_sample_products( string $demo = '' ): array {
	if ( '' === $demo ) {
		$demo = function_exists( 'arka_get_active_demo' ) ? arka_get_active_demo() : 'modern';
	}
	$demo = in_array( $demo, [ 'modern', 'classic', 'glass' ], true ) ? $demo : 'modern';

	$prefix_map = [
		'modern'  => 'MOD',
		'classic' => 'CLS',
		'glass'   => 'GLS',
	];
	$prefix = $prefix_map[ $demo ];

	$catalog = [
		[
			'code'        => 'LIP-01',
			'name'        => 'رژلب مخملی ابریشمی «رُز شب»',
			'brand'       => 'وِلوِت رُز',
			'brand_latin' => 'VELVET ROSE',
			'badge'       => 'پرفروش‌ترین',
			'category'    => 'لب',
			'cat_slug'    => 'lips',
			'cat_group'   => 'lips_face',
			'price'       => '890000',
			'sale_price'  => '790000',
			'short_desc'  => 'رژلب مات نرم و ابریشمی با رنگ‌دانه‌های فشرده و بافت سبک بدون ترک‌خوردگی روی لب.',
			'image_file'  => 'velvet_lipstick_editorial_1796322818393.jpg',
			'shades'      => [
				[ 'name' => 'زرشکی درباری', 'hex' => '#7E172E' ],
				[ 'name' => 'رز چوبی نود', 'hex' => '#B35D63' ],
				[ 'name' => 'تمشک وحشی', 'hex' => '#D92E5F' ],
			],
		],
		[
			'code'        => 'LIP-02',
			'name'        => 'لیپ‌گلاس پپتیدی درخشش آینه‌ای',
			'brand'       => 'سولاریس',
			'brand_latin' => 'SOLARIS PARIS',
			'badge'       => 'جدید',
			'category'    => 'لب',
			'cat_slug'    => 'lips',
			'cat_group'   => 'lips_face',
			'price'       => '760000',
			'sale_price'  => '680000',
			'short_desc'  => 'ترکیب برق لب آینه‌ای و روغن مراقبتی اسکوالان با درخشش لطیف و غیرچسبناک.',
			'image_file'  => 'modern_pop_beauty_hero_1796322817594.jpg',
			'shades'      => [
				[ 'name' => 'شربت هلو', 'hex' => '#F3947C' ],
				[ 'name' => 'شبنم گلبرگ', 'hex' => '#EC7A9B' ],
			],
		],
		[
			'code'        => 'SKIN-01',
			'name'        => 'سرم آبرسان سه‌وزنی هیالورونیک و پپتید',
			'brand'       => 'آکوا بوتانیکا',
			'brand_latin' => 'AQUA BOTANICA',
			'badge'       => 'منتخب آتلیه',
			'category'    => 'مراقبت از پوست',
			'cat_slug'    => 'skincare',
			'cat_group'   => 'skincare',
			'price'       => '1380000',
			'sale_price'  => '1240000',
			'short_desc'  => 'سرم آبرسان روزانه با جذب آنی برای پوست‌های دهیدراته، خسته و نیازمند طراوت.',
			'image_file'  => 'skincare_serum_editorial_1796322818503.jpg',
			'shades'      => [
				[ 'name' => 'فرمول خالص ۳۰ میل', 'hex' => '#C7ECE9' ],
			],
		],
		[
			'code'        => 'FACE-03',
			'name'        => 'رژگونه کرمی ذوب‌شونده «مخملی»',
			'brand'       => 'سولاریس',
			'brand_latin' => 'SOLARIS PARIS',
			'badge'       => 'پرفروش‌ترین',
			'category'    => 'صورت',
			'cat_slug'    => 'face',
			'cat_group'   => 'lips_face',
			'price'       => '780000',
			'sale_price'  => '695000',
			'short_desc'  => 'رژگونه کرمی نرم که به راحتی با نوک انگشت یا براش در پوست ذوب می‌شود.',
			'image_file'  => 'blush_powder_compact_1796331969770.jpg',
			'shades'      => [
				[ 'name' => 'صورتی پاپ', 'hex' => '#FF5B82' ],
				[ 'name' => 'هلویی شهد', 'hex' => '#F98D6B' ],
				[ 'name' => 'رز برنزه', 'hex' => '#C6665C' ],
			],
		],
		[
			'code'        => 'EYE-01',
			'name'        => 'ریمل حجم‌دهنده و لیفت مژه «آرکا»',
			'brand'       => 'وِلوِت رُز',
			'brand_latin' => 'VELVET ROSE',
			'badge'       => '۲۴ ساعته',
			'category'    => 'چشم',
			'cat_slug'    => 'eyes',
			'cat_group'   => 'eyes_fragrance',
			'price'       => '920000',
			'sale_price'  => '',
			'short_desc'  => 'ریمل سبک با فیبرهای طبیعی برای مژه‌های بلند، فر و پرحجم بدون سنگینی.',
			'image_file'  => 'eye_mascara_palette_1796331967717.jpg',
			'shades'      => [
				[ 'name' => 'مشکی پرکلاغی', 'hex' => '#141112' ],
				[ 'name' => 'قهوه‌ای اسپرسو', 'hex' => '#432A23' ],
			],
		],
		[
			'code'        => 'FACE-01',
			'name'        => 'کرم‌پودر سرمی پوست دوم «لومیر»',
			'brand'       => 'نور آتلیه',
			'brand_latin' => 'NOUR ATELIER',
			'badge'       => 'پوست دوم',
			'category'    => 'صورت',
			'cat_slug'    => 'face',
			'cat_group'   => 'lips_face',
			'price'       => '1980000',
			'sale_price'  => '1790000',
			'short_desc'  => 'کرم‌پودر سبک با بافت سرمی که منافذ را محو کرده و درخشش طبیعی پوست را حفظ می‌کند.',
			'image_file'  => 'foundation_concealer_studio_1796331968780.jpg',
			'shades'      => [
				[ 'name' => '۱۰ سرد (عاجی)', 'hex' => '#F3DCD1' ],
				[ 'name' => '۲۰ خنثی (وانیل)', 'hex' => '#ECC8B4' ],
				[ 'name' => '۳۰ گرم (عسل)', 'hex' => '#E1B596' ],
			],
		],
		[
			'code'        => 'SKIN-03',
			'name'        => 'ضدآفتاب فلوئید نامرئی SPF50 آکوا',
			'brand'       => 'آکوا بوتانیکا',
			'brand_latin' => 'AQUA BOTANICA',
			'badge'       => 'بدون رد سفید',
			'category'    => 'مراقبت از پوست',
			'cat_slug'    => 'skincare',
			'cat_group'   => 'skincare',
			'price'       => '980000',
			'sale_price'  => '890000',
			'short_desc'  => 'فلوئید ضدآفتاب فوق‌سبک با جذب فوری و فینیش طبیعی غیرچرب بدون رد سفیدی.',
			'image_file'  => 'sunscreen_cream_jar_1796331970044.jpg',
			'shades'      => [
				[ 'name' => 'بی‌رنگ نامرئی', 'hex' => '#E9F4F4' ],
			],
		],
		[
			'code'        => 'FRAG-01',
			'name'        => 'ادو پرفیوم «زعفران و رز کاشان»',
			'brand'       => 'دِل‌کُور',
			'brand_latin' => 'MAISON DELCOEUR',
			'badge'       => 'ادیشن لوکس',
			'category'    => 'عطر',
			'cat_slug'    => 'fragrance',
			'cat_group'   => 'eyes_fragrance',
			'price'       => '3450000',
			'sale_price'  => '3120000',
			'short_desc'  => 'عطری باشکوه از ترکیب زعفران خراسان، گل محمدی کاشان و عنبر کهربایی گرم.',
			'image_file'  => 'botanical_fragrance_editorial_1796322818680.jpg',
			'shades'      => [
				[ 'name' => 'شیشه کریستالی ۵۰ میل', 'hex' => '#C68D3E' ],
			],
		],
		[
			'code'        => 'FACE-04',
			'name'        => 'هایلایتر مایع مرواریدی «دِو»',
			'brand'       => 'آکوا بوتانیکا',
			'brand_latin' => 'AQUA BOTANICA',
			'badge'       => 'درخشش شیشه‌ای',
			'category'    => 'صورت',
			'cat_slug'    => 'face',
			'cat_group'   => 'lips_face',
			'price'       => '860000',
			'sale_price'  => '',
			'short_desc'  => 'هایلایتر مایع با پیگمنت‌های ریز مرواریدی برای درخشش خیس و شیشه‌ای بدون اکلیل درشت.',
			'image_file'  => 'glass_aqua_hero_1796322818413.jpg',
			'shades'      => [
				[ 'name' => 'شامپاین مرواریدی', 'hex' => '#F3DEC3' ],
				[ 'name' => 'کوارتز رز', 'hex' => '#F2C7C9' ],
			],
		],
		[
			'code'        => 'EYE-02',
			'name'        => 'پالت سایه ۹ رنگ «طلوع کویر»',
			'brand'       => 'نور آتلیه',
			'brand_latin' => 'NOUR ATELIER',
			'badge'       => '۹ رنگ مات و شیمر',
			'category'    => 'چشم',
			'cat_slug'    => 'eyes',
			'cat_group'   => 'eyes_fragrance',
			'price'       => '1850000',
			'sale_price'  => '1650000',
			'short_desc'  => 'مجموعه ۹ رنگ مات ابریشمی و شیمر فویلی بدون ریزش برای آرایش روزانه تا اسموکی شب.',
			'image_file'  => 'classic_maison_hero_1796322817630.jpg',
			'shades'      => [
				[ 'name' => 'تراکوتا و طلایی گرم', 'hex' => '#B9644C' ],
				[ 'name' => 'آلو دودی و شامپاین', 'hex' => '#7C4256' ],
			],
		],
		[
			'code'        => 'TOOL-01',
			'name'        => 'ست ۳ عددی براش ابریشمی وگان آتلیه',
			'brand'       => 'نور آتلیه',
			'brand_latin' => 'NOUR ATELIER',
			'badge'       => 'الیاف وگان',
			'category'    => 'ابزار',
			'cat_slug'    => 'tools',
			'cat_group'   => 'lips_face',
			'price'       => '1120000',
			'sale_price'  => '',
			'short_desc'  => 'براش‌های دست‌ساز با الیاف فوق‌نرم وگان برای پخش یکنواخت کرم‌پودر، رژگونه و سایه.',
			'image_file'  => 'nail_tools_brushes_1796331970023.jpg',
			'shades'      => [
				[ 'name' => 'دسته کرم مات', 'hex' => '#E5DDD5' ],
			],
		],
		[
			'code'        => 'SETS-01',
			'name'        => 'ست روتین کامل درخشش و آبرسانی روزانه',
			'brand'       => 'آکوا بوتانیکا',
			'brand_latin' => 'AQUA BOTANICA',
			'badge'       => 'پکیج ۴ عددی',
			'category'    => 'ست‌های هدیه',
			'cat_slug'    => 'sets',
			'cat_group'   => 'skincare',
			'price'       => '3540000',
			'sale_price'  => '2980000',
			'short_desc'  => 'یک روتین کامل ۴ مرحله‌ای صبح و شب برای شادابی، آبرسانی و محافظت از پوست.',
			'image_file'  => 'luxury_gift_set_1796331970349.jpg',
			'shades'      => [
				[ 'name' => 'پکیج ۴ محصول فول‌سایز', 'hex' => '#9FE3E0' ],
			],
		],
		[
			'code'        => 'NAIL-01',
			'name'        => 'لاک تنفس‌پذیر و براق «صدف صورتی»',
			'brand'       => 'مه‌رخ',
			'brand_latin' => 'MAHROKH',
			'badge'       => 'تنفس‌پذیر',
			'category'    => 'ناخن',
			'cat_slug'    => 'nails',
			'cat_group'   => 'lips_face',
			'price'       => '440000',
			'sale_price'  => '390000',
			'short_desc'  => 'لاک بدون تولوئن و فرمالدهید با درخشش ژلی سریع‌خشک و ماندگاری هفت‌روزه.',
			'image_file'  => 'nail_tools_brushes_1796331970023.jpg',
			'shades'      => [
				[ 'name' => 'صدف رز', 'hex' => '#F2B8C6' ],
				[ 'name' => 'یاقوت تیره', 'hex' => '#8E1E3A' ],
			],
		],
		[
			'code'        => 'SKIN-02',
			'name'        => 'کرم سرامید بازسازی‌کننده و تسکین‌دهنده شب',
			'brand'       => 'مه‌رخ',
			'brand_latin' => 'MAHROKH',
			'badge'       => 'ترمیم شبانه',
			'category'    => 'مراقبت از پوست',
			'cat_slug'    => 'skincare',
			'cat_group'   => 'skincare',
			'price'       => '1090000',
			'sale_price'  => '',
			'short_desc'  => 'کرم ابری حاوی ۵ سرامید هم‌جنس پوست و عصاره جو دوسر برای سد رطوبتی سالم.',
			'image_file'  => 'sunscreen_cream_jar_1796331970044.jpg',
			'shades'      => [
				[ 'name' => 'جار ۵۰ میل', 'hex' => '#EAE0D5' ],
			],
		],
		[
			'code'        => 'EYE-03',
			'name'        => 'خط چشم ماژیکی ضدآب کالیگرافی',
			'brand'       => 'سولاریس',
			'brand_latin' => 'SOLARIS PARIS',
			'badge'       => 'ضدآب ۲۴ ساعته',
			'category'    => 'چشم',
			'cat_slug'    => 'eyes',
			'cat_group'   => 'eyes_fragrance',
			'price'       => '690000',
			'sale_price'  => '590000',
			'short_desc'  => 'نوک مویی فوق‌ظریف با جوهر مات غلیظ و مقاوم در برابر تعریق و اشک.',
			'image_file'  => 'eye_mascara_palette_1796331967717.jpg',
			'shades'      => [
				[ 'name' => 'مشکی کربن', 'hex' => '#111113' ],
			],
		],
		[
			'code'        => 'FRAG-02',
			'name'        => 'ادو پرفیوم «بهارنارنج و کهربای شب»',
			'brand'       => 'دِل‌کُور',
			'brand_latin' => 'MAISON DELCOEUR',
			'badge'       => 'کالکشن ویژه',
			'category'    => 'عطر',
			'cat_slug'    => 'fragrance',
			'cat_group'   => 'eyes_fragrance',
			'price'       => '3190000',
			'sale_price'  => '2890000',
			'short_desc'  => 'رایحه‌ای ماندگار از بهارنارنج شیراز، یاس سفید و چوب صندل گرم.',
			'image_file'  => 'botanical_fragrance_editorial_1796322818680.jpg',
			'shades'      => [
				[ 'name' => 'ادوپرفیوم ۵۰ میل', 'hex' => '#D4A55D' ],
			],
		],
	];

	// Tailor ordering & demo-specific curation so each demo highlights its signature products cleanly.
	$order_map = [
		'modern'  => [ 'LIP-01', 'LIP-02', 'FACE-03', 'SKIN-01', 'EYE-01', 'FACE-01', 'EYE-02', 'FRAG-01', 'FACE-04', 'SKIN-03', 'TOOL-01', 'SETS-01', 'NAIL-01', 'SKIN-02', 'EYE-03', 'FRAG-02' ],
		'classic' => [ 'EYE-03', 'LIP-01', 'SKIN-01', 'FACE-01', 'FRAG-01', 'FACE-03', 'SKIN-03', 'EYE-01', 'NAIL-01', 'EYE-02', 'TOOL-01', 'SETS-01', 'LIP-02', 'SKIN-02', 'FACE-04', 'FRAG-02' ],
		'glass'   => [ 'SKIN-01', 'FACE-04', 'SKIN-03', 'SETS-01', 'SKIN-02', 'LIP-02', 'FACE-01', 'FRAG-01', 'FACE-03', 'LIP-01', 'EYE-01', 'NAIL-01', 'TOOL-01', 'EYE-02', 'EYE-03', 'FRAG-02' ],
	];

	$demo_badge_map = [
		'modern'  => 'منتخب استودیو',
		'classic' => 'فروش ویژه مارکت',
		'glass'   => 'فرمول آکوا',
	];

	$demo_suffix_map = [
		'modern'  => '',
		'classic' => '',
		'glass'   => '',
	];

	$indexed = [];
	foreach ( $catalog as $entry ) {
		$indexed[ $entry['code'] ] = $entry;
	}

	$result = [];
	foreach ( $order_map[ $demo ] as $code ) {
		if ( ! isset( $indexed[ $code ] ) ) {
			continue;
		}
		$item               = $indexed[ $code ];
		$item['sku']        = 'ARKA-' . $prefix . '-' . $code;
		$item['demo_skin']  = $demo;
		$item['name']       = $item['name'] . $demo_suffix_map[ $demo ];
		if ( empty( $item['badge'] ) ) {
			$item['badge'] = $demo_badge_map[ $demo ];
		}
		$result[] = $item;
	}

	return $result;
}
