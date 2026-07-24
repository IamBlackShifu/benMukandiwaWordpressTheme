<?php
/**
 * Search result card.
 *
 * @package BensonMukandiwa
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'search-result' ); ?>>
	<p class="search-result__type"><?php echo esc_html( get_post_type_object( get_post_type() )->labels->singular_name ?? __( 'Content', 'benson-mukandiwa' ) ); ?></p>
	<?php the_title( '<h2><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
	<div><?php the_excerpt(); ?></div>
	<a class="bm-text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'View result', 'benson-mukandiwa' ); ?> <span aria-hidden="true">→</span></a>
</article>
