<?php
/**
 * Elementor Integration Bootstrap, Crisp Lucide SVG Helper,
 * 1:1 Skin-Matched Product Card Renderer, and «آرکا استودیو» Widget Registry.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Clean inline SVG icon helper matching Lucide icons from the React preview.
 */
function arka_svg_icon( string $name, string $class = 'w-4 h-4' ): string {
	$icons = [
		'search'        => '<circle cx="11" cy="11" r="8"/><path d="m21 21-4.3-4.3"/>',
		'heart'         => '<path d="M19 14c1.49-1.46 3-3.21 3-5.5A5.5 5.5 0 0 0 16.5 3c-1.76 0-3 .5-4.5 2-1.5-1.5-2.74-2-4.5-2A5.5 5.5 0 0 0 2 8.5c0 2.3 1.5 4.05 3 5.5l7 7Z"/>',
		'shopping-bag'  => '<path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4Z"/><path d="M3 6h18"/><path d="M16 10a4 4 0 0 1-8 0"/>',
		'user'          => '<path d="M19 21v-2a4 4 0 0 0-4-4H9a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>',
		'sparkles'      => '<path d="m12 3-1.912 5.813a2 2 0 0 1-1.275 1.275L3 12l5.813 1.912a2 2 0 0 1 1.275 1.275L12 21l1.912-5.813a2 2 0 0 1 1.275-1.275L21 12l-5.813-1.912a2 2 0 0 1-1.275-1.275L12 3Z"/><path d="M5 3v4"/><path d="M19 17v4"/><path d="M3 5h4"/><path d="M17 19h4"/>',
		'arrow-left'    => '<path d="m12 19-7-7 7-7"/><path d="M19 12H5"/>',
		'arrow-up-left' => '<path d="M17 17 7 7"/><path d="M17 7H7v10"/>',
		'chevron-left'  => '<path d="m15 18-6-6 6-6"/>',
		'chevron-right' => '<path d="m9 18 6-6-6-6"/>',
		'plus'          => '<path d="M5 12h14"/><path d="M12 5v14"/>',
		'sun'           => '<circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/>',
		'moon'          => '<path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>',
		'quote'         => '<path d="M16 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/><path d="M5 3a2 2 0 0 0-2 2v6a2 2 0 0 0 2 2 1 1 0 0 1 1 1v1a2 2 0 0 1-2 2 1 1 0 0 0-1 1v2a1 1 0 0 0 1 1 6 6 0 0 0 6-6V5a2 2 0 0 0-2-2z"/>',
		'star'          => '<polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>',
		'shield-check'  => '<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/><path d="m9 12 2 2 4-4"/>',
		'truck'         => '<path d="M14 18V6a2 2 0 0 0-2-2H4a2 2 0 0 0-2 2v11a1 1 0 0 0 1 1h2"/><path d="M15 18H9"/><path d="M19 18h2a1 1 0 0 0 1-1v-3.65a1 1 0 0 0-.22-.624l-3.48-4.35A1 1 0 0 0 17.52 8H14"/><circle cx="17" cy="18" r="2"/><circle cx="7" cy="18" r="2"/>',
		'gift'          => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M12 8v13"/><path d="M19 12v7a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2v-7"/><path d="M7.5 8a2.5 2.5 0 0 1 0-5A4.8 8 0 0 1 12 8a4.8 8 0 0 1 4.5-5 2.5 2.5 0 0 1 0 5"/>',
		'rotate-ccw'    => '<path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/>',
		'check-circle'  => '<circle cx="12" cy="12" r="10"/><path d="m9 12 2 2 4-4"/>',
		'play'          => '<polygon points="6 3 20 12 6 21 6 3"/>',
		'droplets'      => '<path d="M7 16.3c2.2 0 4-1.83 4-4.05 0-1.16-.57-2.26-1.71-3.19S7.29 6.75 7 5.3c-.29 1.45-1.14 2.84-2.29 3.76S3 11.1 3 12.25c0 2.22 1.8 4.05 4 4.05z"/><path d="M12.56 6.6A10.97 10.97 0 0 0 14 3.02c.5 2.5 2 4.9 4 6.5s3 3.5 3 5.5a6.98 6.98 0 0 1-11.91 4.97"/>',
		'layers'        => '<path d="m12.83 2.18a2 2 0 0 0-1.66 0L2.6 6.08a1 1 0 0 0 0 1.83l8.58 3.91a2 2 0 0 0 1.66 0l8.58-3.9a1 1 0 0 0 0-1.83Z"/><path d="m22 17.65-9.17 4.16a2 2 0 0 1-1.66 0L2 17.65"/><path d="m22 12.65-9.17 4.16a2 2 0 0 1-1.66 0L2 12.65"/>',
		'percent'       => '<line x1="19" x2="5" y1="5" y2="19"/><circle cx="6.5" cy="6.5" r="2.5"/><circle cx="17.5" cy="17.5" r="2.5"/>',
		'tag'           => '<path d="M12.586 2.586A2 2 0 0 0 11.172 2H4a2 2 0 0 0-2 2v7.172a2 2 0 0 0 .586 1.414l8.704 8.704a2.426 2.426 0 0 0 3.42 0l6.58-6.58a2.426 2.426 0 0 0 0-3.42z"/><circle cx="7.5" cy="7.5" r=".5" fill="currentColor"/>',
		'crown'         => '<path d="M11.562 3.266a.5.5 0 0 1 .876 0L15.39 8.87a1 1 0 0 0 1.516.294L21.183 5.5a.5.5 0 0 1 .798.519l-2.834 10.246a1 1 0 0 1-.956.734H5.81a1 1 0 0 1-.957-.734L2.02 6.02a.5.5 0 0 1 .798-.519l4.276 3.664a1 1 0 0 0 1.516-.294z"/><path d="M5 21h14"/>',
		'headphones'    => '<path d="M3 14h3a2 2 0 0 1 2 2v3a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-7a9 9 0 0 1 18 0v7a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3"/>',
		'phone'         => '<path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/>',
		'instagram'     => '<rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/>',
		'map-pin'       => '<path d="M20 10c0 4.993-5.539 10.193-7.399 11.799a1 1 0 0 1-1.202 0C9.539 20.193 4 14.993 4 10a8 8 0 0 1 16 0"/><circle cx="12" cy="10" r="3"/>',
		'layout-grid'   => '<rect width="7" height="7" x="3" y="3" rx="1"/><rect width="7" height="7" x="14" y="3" rx="1"/><rect width="7" height="7" x="14" y="14" rx="1"/><rect width="7" height="7" x="3" y="14" rx="1"/>',
		'home'          => '<path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8"/><path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z"/>',
		'store'         => '<path d="m2 7 4.41-4.41A2 2 0 0 1 7.83 2h8.34a2 2 0 0 1 1.42.59L22 7"/><path d="M4 12v8a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-8"/><path d="M15 22v-4a2 2 0 0 0-2-2h-2a2 2 0 0 0-2 2v4"/><path d="M2 7h20"/><path d="M22 7v3a2 2 0 0 1-2 2a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 16 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 12 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 8 12a2.7 2.7 0 0 1-1.59-.63.7.7 0 0 0-.82 0A2.7 2.7 0 0 1 4 12a2 2 0 0 1-2-2V7"/>',
		'eye'           => '<path d="M2.062 12.348a1 1 0 0 1 0-.696 10.75 10.75 0 0 1 19.876 0 1 1 0 0 1 0 .696 10.75 10.75 0 0 1-19.876 0"/><circle cx="12" cy="12" r="3"/>',
	];

	$body = $icons[ $name ] ?? $icons['sparkles'];
	return '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="' . esc_attr( $class ) . '" aria-hidden="true">' . $body . '</svg>';
}

/**
 * Register Dedicated «آرکا استودیو» Categories inside Elementor Panel.
 */
add_action( 'elementor/elements/categories_registered', function ( $elements_manager ): void {
	$elements_manager->add_category(
		'arka-studio-modern',
		[
			'title' => esc_html__( 'آرکا استودیو · دموی ۱ (مدرن)', 'arka-beauty' ),
			'icon'  => 'eicon-sparkles',
		]
	);
	$elements_manager->add_category(
		'arka-studio-classic',
		[
			'title' => esc_html__( 'آرکا استودیو · دموی ۲ (مارکت کلاسیک)', 'arka-beauty' ),
			'icon'  => 'eicon-gallery-grid',
		]
	);
	$elements_manager->add_category(
		'arka-studio-glass',
		[
			'title' => esc_html__( 'آرکا استودیو · دموی ۳ (لیکویید گلس)', 'arka-beauty' ),
			'icon'  => 'eicon-tint',
		]
	);
	$elements_manager->add_category(
		'arka-studio-header-footer',
		[
			'title' => esc_html__( 'آرکا استودیو · هدر و فوتر المنتوری', 'arka-beauty' ),
			'icon'  => 'eicon-header',
		]
	);
	$elements_manager->add_category(
		'arka-studio-common',
		[
			'title' => esc_html__( 'آرکا استودیو · ووکامرس و برگه‌های استاندارد', 'arka-beauty' ),
			'icon'  => 'eicon-cart',
		]
	);
} );

/**
 * Register All Arka Studio Elementor Widgets safely.
 */
add_action( 'elementor/widgets/register', function ( $widgets_manager ): void {
	require_once ARKA_THEME_DIR . '/inc/elementor/widgets-modern.php';
	require_once ARKA_THEME_DIR . '/inc/elementor/widgets-classic.php';
	require_once ARKA_THEME_DIR . '/inc/elementor/widgets-glass.php';
	require_once ARKA_THEME_DIR . '/inc/elementor/widgets-common.php';
	require_once ARKA_THEME_DIR . '/inc/elementor/widgets-header-footer.php';

	// Demo 1: Modern Editorial Widgets (Full + Granular Nestable Widgets)
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Hero_Copy_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Hero_Visual_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Hero_Collage_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Criss_Cross_Marquee_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Stories_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Product_Tabs_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Combo_Studio_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Category_Lookbook_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Brand_Spotlights_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Routine_Explorer_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_New_Arrivals_Rail_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Polaroid_Ugc_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Polaroid_Reviews_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Modern_Journal_Trust_Widget() );

	// Demo 2: Classic Marketplace Widgets
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Brand_Stories_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Hero_Slider_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Category_Tiles_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Deal_Shelf_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Festival_Banner_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Dual_Banners_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Brand_Shelves_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Classic_Action_Trust_Strip_Widget() );

	// Demo 3: Liquid Glass Studio Widgets (Full + Granular Nestable Widgets)
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Top_Stories_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Hero_Copy_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Hero_Capsule_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Hero_Lens_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Category_Tiles_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Hydration_Kits_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_New_Arrivals_Rail_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Night_Chapter_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Brand_Spotlights_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Skin_Reviews_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Ugc_Gallery_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Glass_Journal_Trust_Widget() );

	// Shared WooCommerce & Standard Pages Widgets
	$widgets_manager->register( new \ArkaBeauty\Elementor\Common_Contact_Studio_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Common_Faq_Accordion_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Common_Shade_Quiz_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Common_Wc_Embed_Widget() );

	// Movable Modular Header & Footer Builder Widgets
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Announcement_Bar_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Logo_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Nav_Menu_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Search_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Header_Actions_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Footer_Brand_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Footer_Links_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Footer_Newsletter_Widget() );
	$widgets_manager->register( new \ArkaBeauty\Elementor\Arka_HF_Footer_Bottom_Widget() );
} );

/**
 * Reusable 1:1 Skin-Matched Product Card Renderer used by all Elementor Widgets & WooCommerce Loops.
 */
function arka_render_product_card_html( $wc_product = null, array $fallback = [], string $skin = 'modern' ): void {
	if ( $wc_product instanceof \WC_Product ) {
		$pid         = $wc_product->get_id();
		$title       = $wc_product->get_name();
		$price       = (float) $wc_product->get_price();
		$reg_price   = (float) $wc_product->get_regular_price();
		$is_sale     = $wc_product->is_on_sale() && $reg_price > $price;
		$brand       = get_post_meta( $pid, '_arka_brand', true ) ?: 'آرکا بیوتی';
		$brand_latin = get_post_meta( $pid, '_arka_brand_latin', true ) ?: 'ARKA STUDIO';
		$terms       = wp_get_post_terms( $pid, 'product_cat', [ 'fields' => 'names' ] );
		$sub_cat     = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0] : 'آرایشی';
		$shades_raw  = get_post_meta( $pid, '_arka_shades', true );
		$shades      = is_string( $shades_raw ) ? json_decode( $shades_raw, true ) : [];
		$url         = get_permalink( $pid );
		$badge       = $is_sale ? 'تخفیف ویژه' : ( get_post_meta( $pid, '_arka_badge', true ) ?: '' );
		$img         = wp_get_attachment_image_url( $pid ? get_post_thumbnail_id( $pid ) : 0, 'medium_large' );
		if ( ! $img ) {
			$img = arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
		}
	} else {
		$pid         = 0;
		$title       = $fallback['name'] ?? 'محصول آرایشی آرکا';
		$reg_price   = (float) ( $fallback['price'] ?? 890000 );
		$price       = ! empty( $fallback['sale_price'] ) ? (float) $fallback['sale_price'] : $reg_price;
		$is_sale     = ! empty( $fallback['sale_price'] ) && $reg_price > $price;
		$brand       = $fallback['brand'] ?? 'آرکا بیوتی';
		$brand_latin = $fallback['brand_latin'] ?? 'ARKA STUDIO';
		$sub_cat     = $fallback['category'] ?? 'آرایشی';
		$shades      = $fallback['shades'] ?? [];
		$badge       = $fallback['badge'] ?? ( $is_sale ? 'تخفیف ویژه' : '' );
		$url         = arka_get_demo_page_url( 'shop', $skin );
		$img         = arka_theme_img( $fallback['image_file'] ?? 'velvet_lipstick_editorial_1796322818393.jpg' );
	}

	$discount_pct = ( $is_sale && $reg_price > 0 ) ? (int) round( ( ( $reg_price - $price ) / $reg_price ) * 100 ) : 0;
	$num_price    = number_format_i18n( (int) $price );
	$num_reg      = number_format_i18n( (int) $reg_price );

	if ( 'classic' === $skin ) :
		?>
		<article class="group relative bg-white rounded-2xl border border-black/[0.07] p-3.5 flex flex-col justify-between transition-all duration-200 hover:-translate-y-0.5 hover:shadow-[0_14px_34px_-18px_rgba(17,17,19,0.18)] h-full text-right">
			<div class="relative rounded-xl overflow-hidden bg-[#FAFAFB] p-2 aspect-square">
				<a href="<?php echo esc_url( $url ); ?>" class="w-full h-full block" aria-label="<?php echo esc_attr( $title ); ?>">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" class="w-full h-full object-cover rounded-lg transition-transform duration-300 group-hover:scale-105" />
				</a>
				<div class="absolute top-2 left-2 flex flex-col gap-1">
					<button type="button" class="arka-wishlist-btn w-7 h-7 rounded-full border border-black/[0.07] bg-white/90 text-[#17171A]/70 hover:text-[#E12D67] flex items-center justify-center transition-colors" data-product-id="<?php echo esc_attr( $pid ); ?>" aria-label="علاقه‌مندی">
						<?php echo arka_svg_icon( 'heart', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
			</div>

			<div class="pt-3 flex-1 flex flex-col justify-between gap-2.5">
				<a href="<?php echo esc_url( $url ); ?>" class="block text-right w-full">
					<h3 class="text-xs sm:text-[13px] font-bold leading-relaxed line-clamp-2 text-[#111113] group-hover:text-[#E12D67] transition-colors">
						<?php echo esc_html( $title ); ?> | <?php echo esc_html( $brand_latin ); ?>
					</h3>
				</a>

				<?php if ( is_array( $shades ) && count( $shades ) > 1 ) : ?>
					<div class="flex items-center gap-1 min-h-[16px]">
						<?php foreach ( array_slice( $shades, 0, 5 ) as $idx => $sh ) : ?>
							<button type="button" title="<?php echo esc_attr( $sh['name'] ?? '' ); ?>" class="js-arka-pick-swatch w-3.5 h-3.5 rounded-full border border-black/10 transition-transform <?php echo 0 === $idx ? 'scale-110 ring-1 ring-offset-1 ring-[#111113]' : ''; ?>" style="background-color: <?php echo esc_attr( $sh['hex'] ?? '#E12D67' ); ?>;"></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>

				<div class="space-y-1.5 pt-1">
					<div class="flex items-center justify-between text-[11px]">
						<span class="text-[#E12D67]/75"><?php echo arka_svg_icon( 'gift', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="flex items-center gap-1 text-[#17171A]/70 tabular-nums">
							<span>۴.۹</span>
							<span class="text-amber-400">★</span>
						</span>
					</div>

					<div class="flex items-center justify-between gap-2 pt-1 border-t border-black/[0.05]">
						<?php if ( $pid ) : ?>
							<a href="<?php echo esc_url( '?add-to-cart=' . $pid ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $pid ); ?>" aria-label="<?php echo esc_attr( 'افزودن ' . $title ); ?>" class="add_to_cart_button ajax_add_to_cart w-8 h-8 rounded-full bg-[#F4F4F6] hover:bg-[#E12D67] text-[#111113] hover:text-white flex items-center justify-center transition-colors shrink-0">
								<?php echo arka_svg_icon( 'plus', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php else : ?>
							<a href="<?php echo esc_url( $url ); ?>" aria-label="<?php echo esc_attr( $title ); ?>" class="w-8 h-8 rounded-full bg-[#F4F4F6] hover:bg-[#E12D67] text-[#111113] hover:text-white flex items-center justify-center transition-colors shrink-0">
								<?php echo arka_svg_icon( 'plus', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							</a>
						<?php endif; ?>

						<div class="text-left leading-tight">
							<div class="flex items-center justify-end gap-1.5">
								<?php if ( $discount_pct > 0 ) : ?>
									<span class="px-1.5 py-0.5 rounded-full bg-[#E12D67] text-white text-[10px] font-bold tabular-nums">
										<?php echo esc_html( number_format_i18n( $discount_pct ) ); ?>٪
									</span>
								<?php endif; ?>
								<span class="text-xs sm:text-sm font-extrabold text-[#111113] tabular-nums">
									<?php echo esc_html( $num_price ); ?> <span class="text-[10px] font-medium opacity-65">تومان</span>
								</span>
							</div>
							<?php if ( $is_sale ) : ?>
								<span class="block text-[10px] line-through text-black/40 tabular-nums"><?php echo esc_html( $num_reg ); ?></span>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		</article>
		<?php
		return;
	endif;

	if ( 'glass' === $skin ) :
		?>
		<article class="group relative bg-white border border-[#0B1218]/[0.07] rounded-[26px] p-3 flex flex-col justify-between text-[#0B1218] transition-all duration-300 hover:-translate-y-1 shadow-[0_14px_34px_-22px_rgba(11,18,24,0.16)] overflow-hidden h-full text-right">
			<div class="relative rounded-[20px] overflow-hidden bg-[#EFF4F6] aspect-[4/4.3]">
				<a href="<?php echo esc_url( $url ); ?>" class="w-full h-full block" aria-label="<?php echo esc_attr( $title ); ?>">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
				</a>
				<?php if ( $badge ) : ?>
					<span class="aqua-glass absolute top-2.5 right-2.5 z-20 px-2.5 py-1 rounded-full text-[10px] font-semibold text-[#0B1218] pointer-events-none"><?php echo esc_html( $badge ); ?></span>
				<?php endif; ?>
				<div class="absolute top-2.5 left-2.5 z-20 flex flex-col gap-1.5">
					<button type="button" class="arka-wishlist-btn w-8 h-8 rounded-full aqua-glass text-[#0B1218] flex items-center justify-center transition-colors" data-product-id="<?php echo esc_attr( $pid ); ?>" aria-label="علاقه‌مندی">
						<?php echo arka_svg_icon( 'heart', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</button>
				</div>
			</div>

			<div class="p-2.5 pt-3.5 flex-1 flex flex-col justify-between gap-2.5">
				<div class="space-y-1">
					<div class="flex items-center justify-between text-[11px] text-[#0B1218]/55">
						<span><?php echo esc_html( $brand . ' · ' . $sub_cat ); ?></span>
						<span class="tabular-nums">★ ۴.۹</span>
					</div>
					<a href="<?php echo esc_url( $url ); ?>" class="block text-right w-full">
						<h3 class="text-sm sm:text-base font-bold leading-snug line-clamp-2 group-hover:text-[#2D9A95] transition-colors">
							<?php echo esc_html( $title ); ?>
						</h3>
					</a>
				</div>

				<div class="flex items-center gap-1.5 min-h-[22px]">
					<?php if ( is_array( $shades ) ) : ?>
						<?php foreach ( array_slice( $shades, 0, 5 ) as $idx => $sh ) : ?>
							<button type="button" title="<?php echo esc_attr( $sh['name'] ?? '' ); ?>" class="js-arka-pick-swatch w-4 h-4 rounded-full border border-white transition-transform shadow-xs <?php echo 0 === $idx ? 'scale-110 ring-2 ring-offset-1 ring-[#0B1218]' : 'hover:scale-110'; ?>" style="background: radial-gradient(circle at 30% 30%, rgba(255,255,255,0.5), <?php echo esc_attr( $sh['hex'] ?? '#2D9A95' ); ?> 70%);"></button>
						<?php endforeach; ?>
					<?php endif; ?>
				</div>

				<div class="flex items-center justify-between gap-2 pt-2.5 border-t border-[#0B1218]/[0.07]">
					<div>
						<?php if ( $is_sale ) : ?>
							<span class="block text-[10px] line-through opacity-45 tabular-nums"><?php echo esc_html( $num_reg ); ?> تومان</span>
						<?php endif; ?>
						<span class="text-sm font-extrabold tabular-nums"><?php echo esc_html( $num_price ); ?> تومان</span>
					</div>
					<?php if ( $pid ) : ?>
						<a href="<?php echo esc_url( '?add-to-cart=' . $pid ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $pid ); ?>" class="add_to_cart_button ajax_add_to_cart h-9 px-3.5 rounded-full bg-[#0B1218] hover:bg-[#2D9A95] text-white text-xs font-semibold flex items-center gap-1 transition-colors whitespace-nowrap">
							<?php echo arka_svg_icon( 'plus', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
							<span>افزودن</span>
						</a>
					<?php else : ?>
						<a href="<?php echo esc_url( $url ); ?>" class="h-9 px-3.5 rounded-full bg-[#0B1218] hover:bg-[#2D9A95] text-white text-xs font-semibold flex items-center gap-1 transition-colors whitespace-nowrap">مشاهده</a>
					<?php endif; ?>
				</div>
			</div>
		</article>
		<?php
		return;
	endif;

	// Default: 'modern'
	?>
	<article class="group bg-white border border-black/[0.07] rounded-[26px] overflow-hidden flex flex-col justify-between transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_24px_50px_-20px_rgba(23,18,15,0.18)] h-full text-right text-[#17120F]">
		<div class="relative overflow-hidden bg-[#F7F3EE] aspect-[4/4.5]">
			<a href="<?php echo esc_url( $url ); ?>" class="w-full h-full block text-right" aria-label="<?php echo esc_attr( $title ); ?>">
				<img src="<?php echo esc_url( $img ); ?>" alt="<?php echo esc_attr( $title ); ?>" loading="lazy" class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105" />
			</a>
			<?php if ( $badge ) : ?>
				<span class="absolute top-3.5 right-3.5 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-md text-[#17120F] text-[10px] font-semibold tracking-wide pointer-events-none"><?php echo esc_html( $badge ); ?></span>
			<?php endif; ?>
			<div class="absolute top-3.5 left-3.5 flex flex-col gap-1.5">
				<button type="button" class="arka-wishlist-btn w-9 h-9 rounded-full backdrop-blur-md border border-black/[0.08] bg-white/85 text-[#17120F] hover:bg-white flex items-center justify-center transition-all" data-product-id="<?php echo esc_attr( $pid ); ?>" aria-label="افزودن به علاقه‌مندی‌ها">
					<?php echo arka_svg_icon( 'heart', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</button>
				<a href="<?php echo esc_url( $url ); ?>" aria-label="مشاهده جزئیات" class="w-9 h-9 rounded-full backdrop-blur-md border border-black/[0.08] bg-white/85 text-[#17120F] hover:bg-white flex items-center justify-center lg:opacity-0 group-hover:opacity-100 transition-all">
					<?php echo arka_svg_icon( 'eye', 'w-4 h-4' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</div>
		</div>

		<div class="p-4 sm:p-5 flex-1 flex flex-col justify-between gap-3">
			<div class="space-y-1.5">
				<div class="flex items-center justify-between text-[11px] text-[#17120F]/55">
					<span><?php echo esc_html( $brand . ' · ' . $sub_cat ); ?></span>
					<span class="tabular-nums">★ ۴.۹</span>
				</div>
				<a href="<?php echo esc_url( $url ); ?>" class="block text-right w-full">
					<h3 class="text-[15px] font-bold leading-snug line-clamp-2 group-hover:text-[#C82854] transition-colors">
						<?php echo esc_html( $title ); ?>
					</h3>
				</a>
			</div>

			<div class="flex items-center gap-2 min-h-[22px]">
				<?php if ( is_array( $shades ) ) : ?>
					<?php foreach ( array_slice( $shades, 0, 5 ) as $idx => $sh ) : ?>
						<button type="button" title="<?php echo esc_attr( $sh['name'] ?? '' ); ?>" class="js-arka-pick-swatch w-4 h-4 rounded-full transition-all <?php echo 0 === $idx ? 'ring-2 ring-offset-2 ring-[#17120F] scale-110' : 'border border-black/15 hover:scale-110'; ?>" style="background-color: <?php echo esc_attr( $sh['hex'] ?? '#C82854' ); ?>;"></button>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>

			<div class="flex items-center justify-between gap-2 pt-3 border-t border-black/[0.06]">
				<div>
					<?php if ( $is_sale ) : ?>
						<span class="block text-[11px] line-through opacity-45 tabular-nums"><?php echo esc_html( $num_reg ); ?> تومان</span>
					<?php endif; ?>
					<span class="text-sm sm:text-[15px] font-bold tabular-nums"><?php echo esc_html( $num_price ); ?> تومان</span>
				</div>
				<?php if ( $pid ) : ?>
					<a href="<?php echo esc_url( '?add-to-cart=' . $pid ); ?>" data-quantity="1" data-product_id="<?php echo esc_attr( $pid ); ?>" class="add_to_cart_button ajax_add_to_cart h-9 px-4 rounded-full bg-[#F5EFE8] hover:bg-[#17120F] text-[#17120F] hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-colors whitespace-nowrap shrink-0">
						<?php echo arka_svg_icon( 'plus', 'w-3.5 h-3.5' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						<span>افزودن</span>
					</a>
				<?php else : ?>
					<a href="<?php echo esc_url( $url ); ?>" class="h-9 px-4 rounded-full bg-[#F5EFE8] hover:bg-[#17120F] text-[#17120F] hover:text-white text-xs font-semibold flex items-center gap-1.5 transition-colors whitespace-nowrap shrink-0">مشاهده</a>
				<?php endif; ?>
			</div>
		</div>
	</article>
	<?php
}
