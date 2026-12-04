<?php
/**
 * Main fallback template.
 *
 * @package ArkaBeauty
 */

get_header();
$demo = arka_get_active_demo();
?>
<main id="primary" class="arka-main-wrap arka-main-<?php echo esc_attr( $demo ); ?>">
	<div class="arka-container">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article id="post-<?php the_ID(); ?>" <?php post_class( 'arka-entry-card' ); ?>>
					<header class="arka-entry-header">
						<h1 class="arka-entry-title"><?php the_title(); ?></h1>
					</header>
					<div class="arka-entry-content">
						<?php the_content(); ?>
					</div>
				</article>
				<?php
			endwhile;
		else :
			?>
			<div class="arka-empty-state">
				<h2><?php esc_html_e( 'محتوایی یافت نشد', 'arka-beauty' ); ?></h2>
				<a class="arka-btn-primary" href="<?php echo esc_url( home_url( '/' ) ); ?>">
					<?php esc_html_e( 'بازگشت به صفحه اصلی', 'arka-beauty' ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
