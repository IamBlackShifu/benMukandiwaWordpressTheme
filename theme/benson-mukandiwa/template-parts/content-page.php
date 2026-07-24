<?php
/**
 * Page content.
 *
 * @package BensonMukandiwa
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
	<?php if ( ! is_front_page() ) : ?><header class="page-hero page-hero--compact"><div class="bm-container"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Benson Mukandiwa', 'benson-mukandiwa' ); ?></p><?php the_title( '<h1>', '</h1>' ); ?><?php if ( has_excerpt() ) : ?><p class="bm-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></div></header><?php endif; ?>
	<div class="bm-section"><div class="bm-container bm-content-width entry-content"><?php if ( has_post_thumbnail() ) : ?><figure class="entry-featured-image"><?php the_post_thumbnail( 'bm-gallery' ); ?></figure><?php endif; ?><?php the_content(); wp_link_pages(); ?></div></div>
	<footer class="bm-container bm-content-width entry-footer"><?php edit_post_link( esc_html__( 'Edit this page', 'benson-mukandiwa' ) ); ?></footer>
</article>
