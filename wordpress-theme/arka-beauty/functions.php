<?php
/**
 * Arka Beauty Theme Functions & Core Bootstrap
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ARKA_THEME_VERSION', '1.0.0' );
define( 'ARKA_THEME_DIR', get_template_directory() );
define( 'ARKA_THEME_URI', get_template_directory_uri() );

/**
 * Valid isolated demos.
 */
function arka_get_valid_demos(): array {
	return [ 'modern', 'classic', 'glass' ];
}

/**
 * Resolve active demo skin strictly from WP Admin «آرکا استودیو» setting.
 * Storefront visitors cannot override demos via URL or cookies; Elementor editor/admin preview still inspects page skin cleanly.
 */
function arka_get_active_demo(): string {
	$valid = arka_get_valid_demos();

	if ( is_user_logged_in() && current_user_can( 'edit_pages' ) && is_singular() ) {
		$is_elementor_ctx = isset( $_GET['elementor-preview'] ) || is_preview() || ( class_exists( '\Elementor\Plugin' ) && \Elementor\Plugin::$instance->editor->is_edit_mode() );
		if ( $is_elementor_ctx ) {
			$page_demo = get_post_meta( get_queried_object_id(), '_arka_demo_skin', true );
			if ( is_string( $page_demo ) && in_array( $page_demo, $valid, true ) ) {
				return $page_demo;
			}
		}
	}

	$saved = get_option( 'arka_active_demo', 'modern' );
	return in_array( $saved, $valid, true ) ? $saved : 'modern';
}

/**
 * Theme Setup & WooCommerce Declarations.
 */
add_action( 'after_setup_theme', function (): void {
	load_theme_textdomain( 'arka-beauty', ARKA_THEME_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'custom-logo', [
		'height'      => 80,
		'width'       => 220,
		'flex-height' => true,
		'flex-width'  => true,
	] );
	add_theme_support( 'html5', [ 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ] );

	// WooCommerce full support
	add_theme_support( 'woocommerce', [
		'thumbnail_image_width' => 480,
		'single_image_width'    => 760,
		'product_grid'          => [
			'default_rows'    => 3,
			'min_rows'        => 1,
			'default_columns' => 4,
			'min_columns'     => 2,
			'max_columns'     => 4,
		],
	] );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	// Isolated Menu Locations per Demo
	register_nav_menus( [
		'arka_menu_modern'  => __( 'منوی اصلی دموی ۱ (ادیتوریال مدرن)', 'arka-beauty' ),
		'arka_menu_classic' => __( 'منوی اصلی دموی ۲ (آرکا مارکت)', 'arka-beauty' ),
		'arka_menu_glass'   => __( 'منوی اصلی دموی ۳ (لیکویید گلس)', 'arka-beauty' ),
	] );
} );

/**
 * Force Classic WooCommerce Shortcodes for Cart & Checkout so our skin-matched PHP overrides work cleanly.
 */
add_filter( 'woocommerce_blocks_enable_cart', '__return_false' );
add_filter( 'woocommerce_blocks_enable_checkout', '__return_false' );

/**
 * Remove default WooCommerce CSS clutter so each demo's bespoke design system rules.
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

/**
 * Enqueue Theme Styles, Persian Typography & Interactive Scripts.
 */
add_action( 'wp_enqueue_scripts', function (): void {
	$demo = arka_get_active_demo();

	wp_enqueue_style(
		'arka-fonts',
		'https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Cormorant+Garamond:ital,wght@0,500;0,700;1,500&family=Lalezar&family=Plus+Jakarta+Sans:wght@400;600;700&family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap',
		[],
		null
	);

	$core_deps = [ 'arka-fonts' ];
	if ( wp_style_is( 'elementor-frontend', 'registered' ) || wp_style_is( 'elementor-frontend', 'enqueued' ) ) {
		$core_deps[] = 'elementor-frontend';
	}

	wp_enqueue_style(
		'arka-core-style',
		ARKA_THEME_URI . '/assets/css/arka-core.css',
		$core_deps,
		ARKA_THEME_VERSION
	);

	wp_enqueue_style(
		'arka-skin-' . $demo,
		ARKA_THEME_URI . '/assets/css/skin-' . $demo . '.css',
		[ 'arka-core-style' ],
		ARKA_THEME_VERSION
	);

	wp_enqueue_style(
		'arka-preview-match',
		ARKA_THEME_URI . '/assets/css/arka-preview-match.css',
		[ 'arka-fonts', 'arka-core-style', 'arka-skin-' . $demo ],
		ARKA_THEME_VERSION
	);

	wp_enqueue_script(
		'arka-frontend',
		ARKA_THEME_URI . '/assets/js/arka-frontend.js',
		[ 'jquery' ],
		ARKA_THEME_VERSION,
		true
	);

	wp_localize_script( 'arka-frontend', 'ArkaConfig', [
		'ajaxUrl'       => admin_url( 'admin-ajax.php' ),
		'nonce'         => wp_create_nonce( 'arka_frontend_nonce' ),
		'activeDemo'    => $demo,
		'shopUrl'       => function_exists( 'arka_get_demo_page_url' ) ? arka_get_demo_page_url( 'shop', $demo ) : home_url( '/' ),
		'freeShipping'  => 2500000,
		'currencyLabel' => __( 'تومان', 'arka-beauty' ),
	] );
}, 25 );

/**
 * Add demo skin & RTL classes on <body>.
 */
add_filter( 'body_class', function ( array $classes ): array {
	$demo      = arka_get_active_demo();
	$classes[] = 'rtl';
	$classes[] = 'arka-skin-' . $demo;
	$classes[] = 'arka-demo-active';
	return $classes;
} );

/**
 * Load Core Theme Modules.
 */
require_once ARKA_THEME_DIR . '/inc/demo-data.php';
require_once ARKA_THEME_DIR . '/inc/demo-isolation.php';
require_once ARKA_THEME_DIR . '/inc/woocommerce-hooks.php';
require_once ARKA_THEME_DIR . '/inc/admin-studio.php';
require_once ARKA_THEME_DIR . '/inc/elementor/elementor-bootstrap.php';
require_once ARKA_THEME_DIR . '/inc/elementor/header-footer-builder.php';

/**
 * Ensure isolated per-demo DB table is created on theme switch.
 */
add_action( 'after_switch_theme', function (): void {
	arka_install_isolated_tables();
} );
