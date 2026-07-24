<?php
/** Single book. @package BensonMukandiwa */
get_header();
while ( have_posts() ) :
	the_post();
	$buy      = get_post_meta( get_the_ID(), '_bm_purchase_url', true );
	$year     = get_post_meta( get_the_ID(), '_bm_publication_year', true );
	$themes   = get_post_meta( get_the_ID(), '_bm_key_themes', true );
	$audience = get_post_meta( get_the_ID(), '_bm_target_audience', true );
?>
<main id="primary" class="site-main">
	<article <?php post_class(); ?>>
		<header class="bm-book-hero"><div class="bm-container bm-book-hero__grid">
			<div class="bm-book-hero__visual"><?php if ( has_post_thumbnail() ) { the_post_thumbnail( 'bm-book-cover' ); } else { ?><div class="bm-book-hero__mark"><span>BM</span><small><?php esc_html_e( 'Published work', 'benson-mukandiwa' ); ?></small></div><?php } ?></div>
			<div><p class="bm-eyebrow"><span></span><?php echo esc_html( $year ?: __( 'Publication', 'benson-mukandiwa' ) ); ?></p><h1><?php the_title(); ?></h1><p class="bm-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php if ( $buy ) : ?><a class="bm-button" href="<?php echo esc_url( $buy ); ?>" target="_blank" rel="noopener noreferrer sponsored"><?php esc_html_e( 'View on Amazon', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&nearr;</span></a><?php endif; ?></div>
		</div></header>
		<section class="bm-section"><div class="bm-container bm-detail-grid">
			<div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'About the book', 'benson-mukandiwa' ); ?></p><h2 class="bm-book-summary-title"><?php esc_html_e( 'A practical perspective for readers ready to move from insight to action.', 'benson-mukandiwa' ); ?></h2><?php if ( trim( wp_strip_all_tags( get_the_content() ) ) !== trim( wp_strip_all_tags( get_the_excerpt() ) ) ) : ?><div class="entry-content"><?php the_content(); ?></div><?php else : ?><p class="bm-lead"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?></div>
			<aside class="bm-detail-panel"><h2><?php esc_html_e( 'Book details', 'benson-mukandiwa' ); ?></h2><?php if ( $year ) : ?><p><strong><?php esc_html_e( 'Published', 'benson-mukandiwa' ); ?></strong><br><?php echo esc_html( $year ); ?></p><?php endif; ?><?php if ( $themes ) : ?><p><strong><?php esc_html_e( 'Key themes', 'benson-mukandiwa' ); ?></strong><br><?php echo nl2br( esc_html( $themes ) ); ?></p><?php endif; ?><?php if ( $audience ) : ?><p><strong><?php esc_html_e( 'Recommended for', 'benson-mukandiwa' ); ?></strong><br><?php echo esc_html( $audience ); ?></p><?php endif; ?></aside>
		</div></section>
		<?php \BensonMukandiwa\Theme\cta_panel( __( 'Books for teams', 'benson-mukandiwa' ), __( 'Ask about organisational reading and potential bulk orders.', 'benson-mukandiwa' ), __( 'Make a book enquiry', 'benson-mukandiwa' ), home_url( '/book-benson/?enquiry=books' ) ); ?>
	</article>
</main>
<?php endwhile; get_footer(); ?>
