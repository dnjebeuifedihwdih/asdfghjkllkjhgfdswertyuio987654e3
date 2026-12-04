<?php
/**
 * Elementor Canvas Template for Editing & Previewing `arka_template` (Header & Footer Builder).
 * Renders cleanly full-width with RTL + active demo skin classes and zero recursive header/footer.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo = get_post_meta( get_queried_object_id(), '_arka_demo_skin', true );
if ( ! is_string( $demo ) || ! in_array( $demo, arka_get_valid_demos(), true ) ) {
	$demo = arka_get_active_demo();
}
?><!doctype html>
<html <?php language_attributes(); ?> dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>" />
	<meta name="viewport" content="width=device-width, initial-scale=1" />
	<?php wp_head(); ?>
</head>
<body <?php body_class( [ 'rtl', 'arka-demo-active', 'arka-skin-' . $demo, 'arka-template-canvas' ] ); ?>>
<?php wp_body_open(); ?>

<div id="arka-page" class="arka-site arka-site--<?php echo esc_attr( $demo ); ?> min-h-screen">
	<?php if ( 'glass' === $demo ) : ?>
		<svg class="sr-only" aria-hidden="true">
			<defs>
				<filter id="liquid-refract" x="-10%" y="-10%" width="120%" height="120%">
					<feTurbulence type="fractalNoise" baseFrequency="0.012" numOctaves="2" result="noise" />
					<feDisplacementMap in="SourceGraphic" in2="noise" scale="6" xChannelSelector="R" yChannelSelector="G" />
				</filter>
			</defs>
		</svg>
	<?php endif; ?>

	<main class="arka-template-stage py-6">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
</div>

<?php wp_footer(); ?>
</body>
</html>
