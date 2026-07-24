<?php
/** Full-width renderer for pages built with Elementor. @package BensonMukandiwa */
get_header();
?>
<main id="primary" class="site-main bm-elementor-page">
	<?php while ( have_posts() ) : the_post(); the_content(); endwhile; ?>
</main>
<?php get_footer(); ?>
