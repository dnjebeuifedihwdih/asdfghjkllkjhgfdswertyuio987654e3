<?php
/**
 * Standard Page & Elementor Canvas Template.
 *
 * @package ArkaBeauty
 */

get_header();
$demo            = arka_get_active_demo();
$is_elementor    = (bool) get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
$hide_page_title = (bool) get_post_meta( get_the_ID(), '_arka_hide_title', true ) || $is_elementor || is_front_page();
?>
<main id="primary" class="arka-main-wrap arka-main-<?php echo esc_attr( $demo ); ?>">
	<?php
	while ( have_posts() ) :
		the_post();
		if ( $is_elementor ) :
			the_content();
		else :
			?>
			<div class="arka-container arka-page-shell">
				<?php if ( ! $hide_page_title ) : ?>
					<header class="arka-page-head">
						<h1 class="arka-page-title"><?php the_title(); ?></h1>
					</header>
				<?php endif; ?>
				<div class="arka-page-body">
					<?php the_content(); ?>
				</div>
			</div>
			<?php
		endif;
	endwhile;
	?>
</main>
<?php
get_footer();
