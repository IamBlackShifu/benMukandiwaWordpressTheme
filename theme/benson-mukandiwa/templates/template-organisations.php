<?php
/** Template Name: Organisations
 * @package BensonMukandiwa
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Organisations and sectors', 'benson-mukandiwa' ), get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Selected experience across organisations, institutions and industries.', 'benson-mukandiwa' ) ); ?>
	<?php \BensonMukandiwa\Theme\page_editor_content(); ?>
	<section class="bm-section"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'Organisation experience', 'benson-mukandiwa' ), __( 'Experience across institutions and industries.', 'benson-mukandiwa' ), __( 'Explore selected sectors and organisation engagements represented in Benson’s professional work.', 'benson-mukandiwa' ) ); \BensonMukandiwa\Theme\core_grid( 'bm_organisation', 40, true, 4 ); ?></div></section>
	<?php \BensonMukandiwa\Theme\cta_panel( __( 'Your organisation', 'benson-mukandiwa' ), __( 'Explore what an experience-led engagement could unlock.', 'benson-mukandiwa' ) ); ?>
</main><?php endwhile; get_footer(); ?>
