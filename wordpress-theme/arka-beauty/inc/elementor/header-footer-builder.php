<?php
/**
 * Commercial Elementor Header & Footer Template Builder (`arka_template` CPT).
 * Works natively with Elementor Free using nested Flexbox Containers & granular Header/Footer widgets.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register `arka_template` Custom Post Type & attach Elementor support automatically.
 */
add_action( 'init', function (): void {
	register_post_type( 'arka_template', [
		'labels' => [
			'name'               => __( 'قالب‌های هدر و فوتر', 'arka-beauty' ),
			'singular_name'      => __( 'قالب هدر / فوتر', 'arka-beauty' ),
			'add_new'            => __( 'افزودن قالب جدید', 'arka-beauty' ),
			'add_new_item'       => __( 'ایجاد قالب هدر یا فوتر جدید', 'arka-beauty' ),
			'edit_item'          => __( 'ویرایش قالب', 'arka-beauty' ),
			'new_item'           => __( 'قالب جدید', 'arka-beauty' ),
			'view_item'          => __( 'پیش‌نمایش قالب', 'arka-beauty' ),
			'search_items'       => __( 'جستجو در قالب‌ها', 'arka-beauty' ),
			'not_found'          => __( 'قالبی یافت نشد.', 'arka-beauty' ),
			'menu_name'          => __( 'هدر و فوتر المنتوری', 'arka-beauty' ),
		],
		'public'              => true,
		'publicly_queryable'  => true,
		'exclude_from_search' => true,
		'show_ui'             => true,
		'show_in_menu'        => 'arka-studio',
		'show_in_admin_bar'   => false,
		'show_in_nav_menus'   => false,
		'show_in_rest'        => true,
		'has_archive'         => false,
		'rewrite'             => false,
		'supports'            => [ 'title', 'editor', 'elementor', 'custom-fields' ],
		'capability_type'     => 'page',
	] );

	add_post_type_support( 'arka_template', 'elementor' );

	$cpt_support = get_option( 'elementor_cpt_support', [ 'page', 'post' ] );
	if ( is_array( $cpt_support ) && ! in_array( 'arka_template', $cpt_support, true ) ) {
		$cpt_support[] = 'arka_template';
		update_option( 'elementor_cpt_support', $cpt_support );
	}
}, 5 );

/**
 * Ensure our single-arka_template.php canvas loads when editing/previewing header or footer templates in Elementor.
 */
add_filter( 'template_include', function ( string $template ): string {
	if ( is_singular( 'arka_template' ) ) {
		$canvas = ARKA_THEME_DIR . '/single-arka_template.php';
		if ( file_exists( $canvas ) ) {
			return $canvas;
		}
	}
	return $template;
}, 99 );

/**
 * Helper: Get isolated Header or Footer `arka_template` ID for a demo (`header` | `footer`).
 */
function arka_get_demo_template_id( string $type, string $demo = '' ): int {
	if ( '' === $demo ) {
		$demo = function_exists( 'arka_get_active_demo' ) ? arka_get_active_demo() : 'modern';
	}
	$templates = get_option( 'arka_demo_' . $demo . '_templates', [] );
	$tid       = isset( $templates[ $type ] ) ? (int) $templates[ $type ] : 0;

	if ( $tid > 0 && 'arka_template' === get_post_type( $tid ) && 'publish' === get_post_status( $tid ) ) {
		return $tid;
	}
	return 0;
}

/**
 * Enqueue Elementor generated post CSS files for active demo's Header & Footer templates cleanly in <head>.
 */
add_action( 'wp_enqueue_scripts', function (): void {
	if ( is_singular( 'arka_template' ) || ! class_exists( '\Elementor\Core\Files\CSS\Post' ) ) {
		return;
	}

	$demo = function_exists( 'arka_get_active_demo' ) ? arka_get_active_demo() : 'modern';
	foreach ( [ 'header', 'footer' ] as $slot ) {
		$tid = arka_get_demo_template_id( $slot, $demo );
		if ( $tid > 0 && 'builder' === get_post_meta( $tid, '_elementor_edit_mode', true ) ) {
			$css_file = \Elementor\Core\Files\CSS\Post::create( $tid );
			if ( $css_file ) {
				$css_file->enqueue();
			}
		}
	}
}, 20 );

/**
 * Render an active demo's Elementor Header or Footer template if built with Elementor.
 * Returns true if rendered via Elementor; returns false to trigger clean PHP template-part fallback.
 */
function arka_render_elementor_template_part( string $type, string $demo = '' ): bool {
	if ( is_singular( 'arka_template' ) || ! class_exists( '\Elementor\Plugin' ) ) {
		return false;
	}

	if ( '' === $demo ) {
		$demo = function_exists( 'arka_get_active_demo' ) ? arka_get_active_demo() : 'modern';
	}

	$tid = arka_get_demo_template_id( $type, $demo );
	if ( $tid <= 0 || 'builder' !== get_post_meta( $tid, '_elementor_edit_mode', true ) ) {
		return false;
	}

	$html = \Elementor\Plugin::$instance->frontend->get_builder_content_for_display( $tid, false );
	if ( ! is_string( $html ) || '' === trim( $html ) ) {
		return false;
	}

	if ( 'header' === $type && 'glass' === $demo ) :
		?>
		<svg class="sr-only" aria-hidden="true">
			<defs>
				<filter id="liquid-refract" x="-10%" y="-10%" width="120%" height="120%">
					<feTurbulence type="fractalNoise" baseFrequency="0.012" numOctaves="2" result="noise" />
					<feDisplacementMap in="SourceGraphic" in2="noise" scale="6" xChannelSelector="R" yChannelSelector="G" />
				</filter>
			</defs>
		</svg>
		<?php
	endif;

	$wrap_class = 'header' === $type
		? 'arka-elementor-header-wrap arka-hf-skin-' . esc_attr( $demo )
		: 'arka-elementor-footer-wrap arka-hf-skin-' . esc_attr( $demo );

	echo '<div class="' . esc_attr( $wrap_class ) . '">';
	echo $html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	echo '</div>';

	return true;
}

/**
 * Add Quick "Edit Header / Footer / Page with Elementor" Links to WordPress Admin Bar.
 */
add_action( 'admin_bar_menu', function ( \WP_Admin_Bar $wp_admin_bar ): void {
	if ( is_admin() || ! current_user_can( 'edit_pages' ) ) {
		return;
	}

	$demo      = function_exists( 'arka_get_active_demo' ) ? arka_get_active_demo() : 'modern';
	$header_id = arka_get_demo_template_id( 'header', $demo );
	$footer_id = arka_get_demo_template_id( 'footer', $demo );

	if ( $header_id || $footer_id ) {
		$wp_admin_bar->add_node( [
			'id'    => 'arka-edit-hf',
			'title' => __( 'آرکا · هدر و فوتر المنتور', 'arka-beauty' ),
			'href'  => admin_url( 'admin.php?page=arka-studio' ),
		] );

		if ( $header_id ) {
			$wp_admin_bar->add_node( [
				'parent' => 'arka-edit-hf',
				'id'     => 'arka-edit-header-el',
				'title'  => __( 'ویرایش هدر با المنتور', 'arka-beauty' ),
				'href'   => admin_url( 'post.php?post=' . $header_id . '&action=elementor' ),
			] );
		}

		if ( $footer_id ) {
			$wp_admin_bar->add_node( [
				'parent' => 'arka-edit-hf',
				'id'     => 'arka-edit-footer-el',
				'title'  => __( 'ویرایش فوتر با المنتور', 'arka-beauty' ),
				'href'   => admin_url( 'post.php?post=' . $footer_id . '&action=elementor' ),
			] );
		}
	}
}, 95 );
