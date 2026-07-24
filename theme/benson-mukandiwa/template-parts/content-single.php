<?php
/**
 * Single content.
 *
 * @package BensonMukandiwa
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'single-entry' ); ?>>
	<header class="single-entry__header"><div class="bm-container bm-content-width"><p class="bm-eyebrow"><span></span><?php $category = get_the_category(); echo $category ? esc_html( $category[0]->name ) : esc_html__( 'Insight', 'benson-mukandiwa' ); ?></p><?php the_title( '<h1>', '</h1>' ); ?><div class="entry-meta"><?php \BensonMukandiwa\Theme\posted_on(); ?><span><?php echo esc_html( \BensonMukandiwa\Theme\reading_time() ); ?></span></div></div></header>
	<?php if ( has_post_thumbnail() ) : ?><figure class="single-entry__image bm-container"><?php the_post_thumbnail( 'bm-gallery' ); ?></figure><?php endif; ?>
	<div class="bm-section bm-section--article"><div class="bm-container bm-content-width entry-content"><?php the_content(); wp_link_pages(); ?></div></div>
	<footer class="bm-container bm-content-width entry-footer"><?php \BensonMukandiwa\Theme\entry_footer(); ?></footer>
</article>
