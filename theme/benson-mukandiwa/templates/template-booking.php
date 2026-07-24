<?php
/** Template Name: Book Benson Hub @package BensonMukandiwa */
get_header();
while ( have_posts() ) : the_post();
?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Book Benson', 'benson-mukandiwa' ), get_the_title(), __( 'Choose the conversation that matches your outcome, share the essential context, and let the team guide the next step.', 'benson-mukandiwa' ) ); ?>
	<section class="bm-section bm-section--compact"><div class="bm-container">
		<?php \BensonMukandiwa\Theme\section_heading( __( 'Start here', 'benson-mukandiwa' ), __( 'Make your request easy to understand.', 'benson-mukandiwa' ), __( 'A useful enquiry explains the audience, desired outcome, timing, location or delivery mode, and the decision-maker or organiser involved.', 'benson-mukandiwa' ) ); ?>
		<div class="bm-booking-guidance">
			<article><span>01</span><h3><?php esc_html_e( 'Choose the right form', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Speaking, consulting, workshops, coaching and media requests each need different context.', 'benson-mukandiwa' ); ?></p></article>
			<article><span>02</span><h3><?php esc_html_e( 'Describe the outcome', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Tell the team what should be different for the audience or organisation after the engagement.', 'benson-mukandiwa' ); ?></p></article>
			<article><span>03</span><h3><?php esc_html_e( 'Allow for review', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Submission begins a conversation. Availability, scope, fees and terms are confirmed separately.', 'benson-mukandiwa' ); ?></p></article>
		</div>
	</div></section>
	<section class="bm-section bm-section--cool" id="booking-forms"><div class="bm-container bm-booking-layout">
		<div class="bm-booking-intro"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Enquiry forms', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'What would you like to discuss?', 'benson-mukandiwa' ); ?></h2><p><?php esc_html_e( 'Open one form only. The focused questions help the team respond with the right next step.', 'benson-mukandiwa' ); ?></p><?php if ( shortcode_exists( 'bm_contact_info' ) ) { echo do_shortcode( '[bm_contact_info]' ); } ?></div>
		<?php echo do_shortcode( '[bm_booking_forms]' ); ?>
	</div></section>
	<section class="bm-section bm-section--navy"><div class="bm-container bm-split"><div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'What happens next', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'A request becomes a conversation before it becomes a booking.', 'benson-mukandiwa' ); ?></h2></div><?php \BensonMukandiwa\Theme\process_steps( array( __( 'Submit', 'benson-mukandiwa' ) => __( 'Share the essential context through the most relevant form.', 'benson-mukandiwa' ), __( 'Review', 'benson-mukandiwa' ) => __( 'The team checks fit, timing, completeness and the right engagement route.', 'benson-mukandiwa' ), __( 'Discover', 'benson-mukandiwa' ) => __( 'A conversation clarifies outcomes, stakeholders, logistics and constraints.', 'benson-mukandiwa' ), __( 'Confirm', 'benson-mukandiwa' ) => __( 'Scope, terms, fees and availability are agreed outside the public form.', 'benson-mukandiwa' ) ) ); ?></div></section>
</main>
<?php endwhile; get_footer(); ?>
