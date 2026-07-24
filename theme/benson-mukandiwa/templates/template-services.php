<?php
/** Template Name: Services Overview
 * @package BensonMukandiwa
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Services', 'benson-mukandiwa' ), get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Advisory, speaking, facilitation, and development designed around the outcome you need.', 'benson-mukandiwa' ) ); ?>
	<section class="bm-section"><div class="bm-container"><?php get_template_part( 'template-parts/audience', 'pathways' ); ?></div></section>
	<?php \BensonMukandiwa\Theme\page_editor_content(); ?>
	<section class="bm-section bm-section--cool"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'Service portfolio', 'benson-mukandiwa' ), __( 'Start with the change, then shape the engagement.', 'benson-mukandiwa' ), __( 'Every service record can define audience, outcomes, format, duration, and the appropriate request route.', 'benson-mukandiwa' ) ); \BensonMukandiwa\Theme\core_grid( 'bm_service', 12, false, 3 ); ?></div></section>
	<section class="bm-section"><div class="bm-container bm-split"><div><?php \BensonMukandiwa\Theme\section_heading( __( 'Engagement process', 'benson-mukandiwa' ), __( 'Clear from first conversation to measured progress.', 'benson-mukandiwa' ) ); ?></div><?php \BensonMukandiwa\Theme\process_steps( array( __( 'Choose the need', 'benson-mukandiwa' ) => __( 'Select the service or request route closest to your intended outcome.', 'benson-mukandiwa' ), __( 'Qualify the context', 'benson-mukandiwa' ) => __( 'Clarify audience, challenge, timing, constraints, and measures of success.', 'benson-mukandiwa' ), __( 'Shape the engagement', 'benson-mukandiwa' ) => __( 'Agree scope, format, responsibilities, investment, and terms.', 'benson-mukandiwa' ), __( 'Deliver and learn', 'benson-mukandiwa' ) => __( 'Activate the work, review the evidence, and strengthen what follows.', 'benson-mukandiwa' ) ) ); ?></div></section>
	<?php \BensonMukandiwa\Theme\cta_panel( __( 'Find the right route', 'benson-mukandiwa' ), __( 'Tell us what needs to change. We will help identify the right conversation.', 'benson-mukandiwa' ) ); ?>
</main><?php endwhile; get_footer(); ?>
