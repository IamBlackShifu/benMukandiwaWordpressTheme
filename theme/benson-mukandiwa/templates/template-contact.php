<?php
/** Template Name: Contact
 * @package BensonMukandiwa
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Contact', 'benson-mukandiwa' ), get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Choose the most relevant route or send a general enquiry.', 'benson-mukandiwa' ) ); ?>
	<section class="bm-section"><div class="bm-container bm-contact-layout"><div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Public contact details', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Start with the right context.', 'benson-mukandiwa' ); ?></h2><?php if ( shortcode_exists( 'bm_contact_info' ) ) { echo do_shortcode( '[bm_contact_info]' ); } ?><p class="bm-privacy-note"><?php esc_html_e( 'Do not send passwords, payment-card details, medical information, identity documents, or confidential client records through the public form.', 'benson-mukandiwa' ); ?></p></div><div><?php \BensonMukandiwa\Theme\form_embed_message( __( 'General Contact form', 'benson-mukandiwa' ), 'general-contact' ); ?></div></div></section>
	<?php \BensonMukandiwa\Theme\page_editor_content(); ?>
	<section class="bm-section bm-section--cool"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'A more specific request?', 'benson-mukandiwa' ), __( 'Use the booking hub to reach the correct workflow faster.', 'benson-mukandiwa' ) ); if ( shortcode_exists( 'bm_booking_options' ) ) { echo do_shortcode( '[bm_booking_options]' ); } ?></div></section>
</main><?php endwhile; get_footer(); ?>
