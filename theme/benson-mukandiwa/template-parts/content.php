<?php
/**
 * Default content card.
 *
 * @package BensonMukandiwa
 */
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'post-card' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?><a class="post-card__image" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true"><?php the_post_thumbnail( 'bm-card-landscape' ); ?></a><?php endif; ?>
	<div class="post-card__body">
		<p class="post-card__meta"><?php echo esc_html( get_the_date() ); ?> · <?php echo esc_html( \BensonMukandiwa\Theme\reading_time() ); ?></p>
		<?php the_title( '<h2 class="post-card__title"><a href="' . esc_url( get_permalink() ) . '">', '</a></h2>' ); ?>
		<div class="post-card__excerpt"><?php the_excerpt(); ?></div>
		<a class="bm-text-link" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Read insight', 'benson-mukandiwa' ); ?> <span aria-hidden="true">→</span></a>
	</div>
</article>
