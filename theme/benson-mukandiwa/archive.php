<?php
/**
 * Archive template.
 *
 * @package BensonMukandiwa
 */

get_header();
?>
<main id="primary" class="site-main">
	<header class="page-hero page-hero--compact"><div class="bm-container"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Archive', 'benson-mukandiwa' ); ?></p><?php the_archive_title( '<h1>', '</h1>' ); the_archive_description( '<div class="archive-description bm-lead">', '</div>' ); ?></div></header>
	<section class="bm-section"><div class="bm-container">
		<?php if ( have_posts() ) : ?><div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', get_post_type() ); endwhile; ?></div><?php \BensonMukandiwa\Theme\pagination(); else : get_template_part( 'template-parts/content', 'none' ); endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
