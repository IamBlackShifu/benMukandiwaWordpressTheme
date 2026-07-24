<?php
/**
 * Generic singular template.
 *
 * @package BensonMukandiwa
 */

get_header();
?>
<main id="primary" class="site-main bm-section"><div class="bm-container bm-content-width">
	<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'single' ); the_post_navigation(); if ( comments_open() || get_comments_number() ) { comments_template(); } endwhile; ?>
</div></main>
<?php get_footer(); ?>
