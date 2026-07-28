<?php
/** Template Name: Credentials and Recognition
 * @package BensonMukandiwa
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Credentials and recognition', 'benson-mukandiwa' ), get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Professional standing presented with context, dates, issuing bodies, and verification.', 'benson-mukandiwa' ) ); ?>
	<section class="bm-section"><div class="bm-container bm-split"><div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Proof standard', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Recognition means more when its provenance is clear.', 'benson-mukandiwa' ); ?></h2></div><div class="bm-prose"><p><?php esc_html_e( 'This page is intentionally governed: public entries should identify the issuing body, year, category, and verification path. Unapproved badges and claims remain excluded.', 'benson-mukandiwa' ); ?></p></div></div></section>
	<?php \BensonMukandiwa\Theme\page_editor_content(); ?>
	<section class="bm-section bm-section--cool bm-recognition-catalogue"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'Professional recognition', 'benson-mukandiwa' ), __( 'Credentials, fellowships, roles, awards and rankings.', 'benson-mukandiwa' ), __( 'A curated set of nine records appears at a time. Follow available source links for verification and additional context.', 'benson-mukandiwa' ) ); echo do_shortcode( '[bm_content_grid type="bm_recognition" limit="9" columns="3" verified="true" paginate="true" page_var="recognition_page"]' ); ?></div></section>
	<?php \BensonMukandiwa\Theme\cta_panel( __( 'Put the expertise to work', 'benson-mukandiwa' ), __( 'Explore what this experience can unlock for your organisation.', 'benson-mukandiwa' ) ); ?>
</main><?php endwhile; get_footer(); ?>
