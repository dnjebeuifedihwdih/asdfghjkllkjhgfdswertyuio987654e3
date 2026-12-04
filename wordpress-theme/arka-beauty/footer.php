<?php
/**
 * Theme Footer Dispatcher, Slide-Over Cart Drawer & Interactive Story Modal.
 *
 * @package ArkaBeauty
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$demo     = arka_get_active_demo();
$defaults = arka_get_demo_defaults( $demo );

if ( ! function_exists( 'arka_render_elementor_template_part' ) || ! arka_render_elementor_template_part( 'footer', $demo ) ) {
	get_template_part( 'template-parts/footer', $demo, [
		'demo'     => $demo,
		'defaults' => $defaults,
	] );
}

get_template_part( 'template-parts/cart-drawer', null, [
	'demo' => $demo,
] );
?>

<!-- Interactive Story Viewer Modal -->
<div id="arka-story-modal" class="arka-modal-backdrop" hidden aria-hidden="true">
	<div class="arka-story-modal-card" role="dialog" aria-label="<?php esc_attr_e( 'نمایش استوری', 'arka-beauty' ); ?>">
		<button type="button" class="arka-story-modal-close js-arka-close-story" aria-label="<?php esc_attr_e( 'بستن', 'arka-beauty' ); ?>">✕</button>
		<img id="arka-story-modal-img" src="" alt="" />
		<div class="arka-story-modal-caption">
			<small id="arka-story-modal-sub"></small>
			<h3 id="arka-story-modal-title"></h3>
			<a href="<?php echo esc_url( arka_get_demo_page_url( 'shop', $demo ) ); ?>" class="arka-btn-accent"><?php esc_html_e( 'خرید محصولات این استوری ←', 'arka-beauty' ); ?></a>
		</div>
	</div>
</div>

</div><!-- #arka-page -->
<?php wp_footer(); ?>
</body>
</html>
