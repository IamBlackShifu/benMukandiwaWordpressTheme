<?php
/**
 * Single post template.
 *
 * @package BensonMukandiwa
 */

get_header();
?>
<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'single' ); ?>
		<div class="bm-container bm-content-width post-navigation-wrap"><?php the_post_navigation( array( 'prev_text' => '<span>' . esc_html__( 'Previous', 'benson-mukandiwa' ) . '</span>%title', 'next_text' => '<span>' . esc_html__( 'Next', 'benson-mukandiwa' ) . '</span>%title' ) ); ?></div>
		<?php if ( comments_open() || get_comments_number() ) { comments_template(); } endwhile; ?>
</main>
<?php get_footer(); ?>
