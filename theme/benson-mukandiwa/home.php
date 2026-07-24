<?php
/**
 * Posts index.
 *
 * @package BensonMukandiwa
 */

get_header();
$posts_page = (int) get_option( 'page_for_posts' );
?>
<main id="primary" class="site-main">
	<header class="page-hero page-hero--compact">
		<div class="bm-container">
			<p class="bm-eyebrow"><span></span><?php esc_html_e( 'Insights', 'benson-mukandiwa' ); ?></p>
			<h1><?php echo $posts_page ? esc_html( get_the_title( $posts_page ) ) : esc_html__( 'Ideas for better human experiences', 'benson-mukandiwa' ); ?></h1>
			<?php if ( $posts_page && get_post_field( 'post_excerpt', $posts_page ) ) : ?><p class="bm-lead"><?php echo esc_html( get_post_field( 'post_excerpt', $posts_page ) ); ?></p><?php endif; ?>
		</div>
	</header>
	<section class="bm-section"><div class="bm-container">
		<?php if ( have_posts() ) : ?><div class="post-grid"><?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', 'post' ); endwhile; ?></div><?php \BensonMukandiwa\Theme\pagination(); else : get_template_part( 'template-parts/content', 'none' ); endif; ?>
	</div></section>
</main>
<?php get_footer(); ?>
