<?php
/**
 * Main fallback template.
 *
 * @package BensonMukandiwa
 */

get_header();
?>
<main id="primary" class="site-main bm-section">
	<div class="bm-container">
		<?php if ( have_posts() ) : ?>
			<header class="archive-header">
				<p class="bm-eyebrow"><span></span><?php esc_html_e( 'Insights', 'benson-mukandiwa' ); ?></p>
				<h1><?php esc_html_e( 'Ideas for better human experiences', 'benson-mukandiwa' ); ?></h1>
			</header>
			<div class="post-grid">
				<?php while ( have_posts() ) : the_post(); get_template_part( 'template-parts/content', get_post_type() ); endwhile; ?>
			</div>
			<?php \BensonMukandiwa\Theme\pagination(); ?>
		<?php else : get_template_part( 'template-parts/content', 'none' ); endif; ?>
	</div>
</main>
<?php
get_footer();
