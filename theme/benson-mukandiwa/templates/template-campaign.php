<?php
/** Template Name: Focused Campaign
 * @package BensonMukandiwa
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Focused programme', 'benson-mukandiwa' ), get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'A distraction-light landing page for one audience, one outcome, and one next step.', 'benson-mukandiwa' ), 'campaign' ); ?>
	<section class="bm-section"><div class="bm-container bm-content-width entry-content"><?php the_content(); ?></div></section>
	<?php \BensonMukandiwa\Theme\cta_panel( __( 'Take the next step', 'benson-mukandiwa' ), __( 'Start a focused conversation about this programme.', 'benson-mukandiwa' ) ); ?>
</main><?php endwhile; get_footer(); ?>
