<?php
/**
 * Custom Theme-Matched WooCommerce Product Archive / Shop Template (Isolated Per Active Demo).
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
$demo       = arka_get_active_demo();
$defaults   = arka_get_demo_defaults( $demo );
$shop_url   = arka_get_demo_page_url( 'shop', $demo );
$brand_q    = isset( $_GET['arka_brand'] ) ? sanitize_text_field( wp_unslash( $_GET['arka_brand'] ) ) : ( isset( $_GET['brand'] ) ? sanitize_text_field( wp_unslash( $_GET['brand'] ) ) : '' );
$cat_q      = isset( $_GET['cat'] ) ? sanitize_text_field( wp_unslash( $_GET['cat'] ) ) : '';
?>
<main id="primary" class="arka-main-wrap arka-main-<?php echo esc_attr( $demo ); ?>">
	<section class="arka-container arka-sec-pad">
		<div class="arka-shop-banner arka-shop-banner--<?php echo esc_attr( $demo ); ?>">
			<div>
				<span class="arka-kicker"><?php echo esc_html( $defaults['brand_name'] ); ?> · کاتالوگ اختصاصی</span>
				<h1><?php woocommerce_page_title(); ?></h1>
				<?php if ( '' !== $brand_q || '' !== $cat_q ) : ?>
					<div class="arka-filter-pills" style="margin-top: 10px; margin-bottom: 0;">
						<?php if ( '' !== $brand_q ) : ?>
							<span class="arka-filter-pill is-active">برند: <?php echo esc_html( $brand_q ); ?></span>
						<?php endif; ?>
						<?php if ( '' !== $cat_q ) : ?>
							<span class="arka-filter-pill is-active">دسته: <?php echo esc_html( arka_resolve_category_label( $cat_q ) ); ?></span>
						<?php endif; ?>
						<a href="<?php echo esc_url( $shop_url ); ?>" class="arka-filter-pill">نمایش همه محصولات ×</a>
					</div>
				<?php endif; ?>
				<?php do_action( 'woocommerce_archive_description' ); ?>
			</div>
			<div class="arka-shop-controls">
				<?php woocommerce_catalog_ordering(); ?>
			</div>
		</div>

		<?php
		if ( woocommerce_product_loop() ) {
			do_action( 'woocommerce_before_shop_loop' );
			echo '<div class="arka-products-grid-4">';
			if ( wc_get_loop_prop( 'total' ) ) {
				while ( have_posts() ) {
					the_post();
					do_action( 'woocommerce_shop_loop' );
					wc_get_template_part( 'content', 'product' );
				}
			}
			echo '</div>';
			do_action( 'woocommerce_after_shop_loop' );
		} else {
			$fallback_products = function_exists( 'arka_query_products' ) ? arka_query_products( [
				'demo'     => $demo,
				'limit'    => 12,
				'brand'    => $brand_q,
				'category' => $cat_q,
			] ) : [];

			if ( ! empty( $fallback_products ) ) {
				echo '<div class="arka-products-grid-4">';
				foreach ( $fallback_products as $fp ) {
					arka_render_product_card_html( $fp, [], $demo );
				}
				echo '</div>';
			} else {
				$samples = arka_get_sample_products( $demo );
				echo '<div class="arka-products-grid-4">';
				foreach ( array_slice( $samples, 0, 12 ) as $fb ) {
					arka_render_product_card_html( null, $fb, $demo );
				}
				echo '</div>';
			}
		}
		?>
	</section>
</main>
<?php
get_footer( 'shop' );
