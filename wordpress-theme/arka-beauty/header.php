<?php
/**
 * Theme Header Dispatcher (RTL + Active Demo Skin Dispatch).
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo     = arka_get_active_demo();
$defaults = arka_get_demo_defaults( $demo );
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<div id="arka-page" class="arka-site arka-site--<?php echo esc_attr( $demo ); ?>">
	<?php
	if ( ! function_exists( 'arka_render_elementor_template_part' ) || ! arka_render_elementor_template_part( 'header', $demo ) ) {
		get_template_part( 'template-parts/header', $demo, [
			'demo'     => $demo,
			'defaults' => $defaults,
		] );
	}
	?>

	<!-- Live Search Modal Overlay -->
	<div id="arka-search-modal" class="arka-modal-backdrop" hidden aria-hidden="true">
		<div class="arka-modal-card arka-search-panel" role="dialog" aria-label="<?php esc_attr_e( 'جستجوی سریع محصولات', 'arka-beauty' ); ?>">
			<div class="arka-search-panel__head">
				<input type="search" id="arka-live-search-input" placeholder="<?php esc_attr_e( 'نام محصول، برند یا کد رنگ را بنویسید...', 'arka-beauty' ); ?>" autocomplete="off" />
				<button type="button" class="arka-modal-close js-arka-close-search" aria-label="<?php esc_attr_e( 'بستن', 'arka-beauty' ); ?>">✕</button>
			</div>
			<div id="arka-live-search-results" class="arka-search-panel__results">
				<p class="arka-search-hint"><?php esc_html_e( 'برای جستجو در کاتالوگ ووکامرس تایپ کنید...', 'arka-beauty' ); ?></p>
			</div>
		</div>
	</div>
