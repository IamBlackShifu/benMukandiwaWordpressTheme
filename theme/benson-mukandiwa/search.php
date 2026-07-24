<?php
/**
 * Search results template.
 *
 * @package BensonMukandiwa
 */

get_header();
?>
<main id="primary" class="site-main">
	<header class="page-hero page-hero--compact"><div class="bm-container"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Search', 'benson-mukandiwa' ); ?></p><h1><?php printf( esc_html__( 'Results for “%s”', 'benson-mukandiwa' ), esc_html( get_search_query() ) ); ?></h1><?php get_search_form(); ?></div></header>
	<section class="bm-section"><div class="bm-container">
		<?php if ( have_posts() ) : ?><p class="results-count"><?php global $wp_query; printf( esc_html( _n( '%s result found', '%s results found', (int) $wp_query->found_posts, 'benson-mukandiwa' ) ), esc_html( number_format_i18n( (int) $wp_query->found_posts ) ) ); ?></p><div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'search' ); endwhile; ?></div><?php \BensonMukandiwa\Theme\pagination(); else : get_template_part( 'template-parts/content', 'none' ); endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
