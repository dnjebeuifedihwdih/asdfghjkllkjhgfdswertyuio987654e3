<?php
/**
 * Custom Theme-Matched WooCommerce Single Product Template.
 *
 * @package ArkaBeauty
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
$demo = arka_get_active_demo();
?>
<main id="primary" class="arka-main-wrap arka-main-<?php echo esc_attr( $demo ); ?>">
	<div class="arka-container arka-sec-pad">
		<?php
		while ( have_posts() ) :
			the_post();
			global $product;
			$pid    = get_the_ID();
			$brand  = get_post_meta( $pid, '_arka_brand', true ) ?: 'آرکا بیوتی';
			$shades = json_decode( (string) get_post_meta( $pid, '_arka_shades', true ), true );
			$img    = wp_get_attachment_image_url( get_post_thumbnail_id( $pid ), 'large' ) ?: arka_theme_img( 'velvet_lipstick_editorial_1796322818393.jpg' );
			?>
			<div class="arka-single-product-grid arka-wc-surface--<?php echo esc_attr( $demo ); ?>">
				<div class="arka-single-product-media">
					<img src="<?php echo esc_url( $img ); ?>" alt="<?php the_title_attribute(); ?>" />
				</div>
				<div class="arka-single-product-info">
					<span class="arka-kicker"><?php echo esc_html( $brand ); ?></span>
					<h1><?php the_title(); ?></h1>
					<div class="arka-single-price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
					<div class="arka-single-excerpt"><?php the_excerpt(); ?></div>

					<?php if ( is_array( $shades ) && ! empty( $shades ) ) : ?>
						<div class="arka-single-shades">
							<strong>انتخاب رنگ و تناژ:</strong>
							<div class="arka-single-shades__row">
								<?php foreach ( $shades as $idx => $sh ) : ?>
									<button type="button" class="arka-shade-chip js-arka-pick-shade <?php echo 0 === $idx ? 'is-active' : ''; ?>">
										<span class="arka-swatch-dot" style="background-color: <?php echo esc_attr( $sh['hex'] ?? '#C82854' ); ?>;"></span>
										<span><?php echo esc_html( $sh['name'] ?? '' ); ?></span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>
					<?php endif; ?>

					<div class="arka-single-cart-form">
						<?php woocommerce_template_single_add_to_cart(); ?>
					</div>

					<div class="arka-wc-trust-badges">
						<span>✓ ضمانت کتبی اصالت کالا</span>
						<span>✓ مرجوعی ۷ روزه بدون قید و شرط</span>
					</div>
				</div>
			</div>
			<?php
		endwhile;
		?>
	</div>
</main>
<?php
get_footer( 'shop' );
