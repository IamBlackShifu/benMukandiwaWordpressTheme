<?php
/** Focused front-page conversion flow. @package BensonMukandiwa */
get_header();
$bm_home_media = (array) get_option( 'bm_core_demo_media_ids', array() );
$bm_profile_image_id = absint( $bm_home_media['benson-mukandiwa-presenting-workshop'] ?? 0 );
$bm_home_settings = array( 'phone' => get_theme_mod( 'bm_utility_phone', '+263 71 319 7100' ) );
?>
<main id="primary" class="site-main">
	<?php while ( have_posts() ) : the_post(); ?>
	<section class="front-hero"><div class="bm-container front-hero__inner"><div>
		<p class="bm-eyebrow"><span></span><?php echo esc_html( get_theme_mod( 'bm_hero_eyebrow', __( 'Customer Experience · Leadership · Strategy', 'benson-mukandiwa' ) ) ); ?></p>
		<h1><?php echo esc_html( get_theme_mod( 'bm_hero_heading', __( 'Empowering Leaders. Transforming Customer Experience. Inspiring Africa.', 'benson-mukandiwa' ) ) ); ?></h1>
		<p class="bm-lead"><?php echo esc_html( get_theme_mod( 'bm_hero_description', __( 'Benson Mukandiwa is an internationally recognized Customer Experience Strategist, leadership speaker, consultant, author, and humanitarian. He helps organizations build customer-centred cultures, develop exceptional leaders, and improve service excellence through leadership, innovation, and the African Ubuntu philosophy.', 'benson-mukandiwa' ) ) ); ?></p>
		<div class="bm-button-row"><?php $cta_url = get_theme_mod( 'bm_header_cta_url', home_url( '/book-benson/' ) ); ?><a class="bm-button" href="<?php echo esc_url( $cta_url ); ?>"><?php esc_html_e( 'Book Benson to Speak', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&rarr;</span></a><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/consulting/' ) ); ?>"><?php esc_html_e( 'Request Consulting', 'benson-mukandiwa' ); ?></a><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/books-and-publications/' ) ); ?>"><?php esc_html_e( 'View Publications', 'benson-mukandiwa' ); ?></a></div>
	</div><?php if ( has_post_thumbnail() ) : ?><figure class="front-hero__image"><?php the_post_thumbnail( 'bm-profile', array( 'fetchpriority' => 'high', 'loading' => 'eager' ) ); ?></figure><?php endif; ?></div></section>
	<?php if ( trim( (string) get_the_content() ) ) : ?><section class="bm-section bm-section--compact"><div class="bm-container bm-content-width entry-content"><?php the_content(); ?></div></section><?php endif; ?>
	<?php endwhile; ?>
	<section class="bm-hero-actions" aria-label="<?php esc_attr_e( 'Ways to work with Benson', 'benson-mukandiwa' ); ?>"><div class="bm-container bm-hero-actions__grid">
		<div class="bm-hero-action bm-hero-action--light"><div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'How can Benson help?', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Choose a starting point.', 'benson-mukandiwa' ); ?></h2></div><ul><li><a href="<?php echo esc_url( home_url( '/speaking/' ) ); ?>"><?php esc_html_e( 'Speaking', 'benson-mukandiwa' ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/consulting/' ) ); ?>"><?php esc_html_e( 'Advisory', 'benson-mukandiwa' ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/services-overview/' ) ); ?>"><?php esc_html_e( 'Workshops', 'benson-mukandiwa' ); ?></a></li><li><a href="<?php echo esc_url( home_url( '/book-benson/' ) ); ?>"><?php esc_html_e( 'Coaching', 'benson-mukandiwa' ); ?></a></li></ul></div>
		<div class="bm-hero-action bm-hero-action--accent"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Start a conversation', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Discuss the result you need.', 'benson-mukandiwa' ); ?></h2><p><?php esc_html_e( 'Share the audience, context and desired outcome. The team will guide you to the right engagement.', 'benson-mukandiwa' ); ?></p><p class="bm-hero-action__phone"><a href="tel:<?php echo esc_attr( preg_replace( '/[^+0-9]/', '', $bm_home_settings['phone'] ) ); ?>"><?php echo esc_html( $bm_home_settings['phone'] ); ?></a></p><a class="bm-text-link" href="<?php echo esc_url( home_url( '/book-benson/' ) ); ?>"><?php esc_html_e( 'Open booking options', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&rarr;</span></a></div>
	</div></section>
	<section class="bm-authority-band"><div class="bm-container"><div><strong>29</strong><span><?php esc_html_e( 'Published books', 'benson-mukandiwa' ); ?></span></div><div><strong>25+</strong><span><?php esc_html_e( 'Selected credentials, awards and affiliations', 'benson-mukandiwa' ); ?></span></div><div><strong>1</strong><span><?php esc_html_e( 'Integrated view of customer and employee experience', 'benson-mukandiwa' ); ?></span></div></div></section>
	<?php
	$bm_recognition_query = new WP_Query(
		array(
			'post_type'      => 'bm_recognition',
			'posts_per_page' => 8,
			'post_status'    => 'publish',
			'no_found_rows'  => true,
			'meta_query'     => array(
				array( 'key' => '_bm_featured', 'value' => 1, 'compare' => '=' ),
				array( 'key' => '_bm_verification_source_url', 'value' => '', 'compare' => '!=' ),
			),
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	);
	$bm_recognitions = $bm_recognition_query->posts;
	wp_reset_postdata();
	if ( $bm_recognitions ) :
	?>
	<section class="bm-recognition-strip" aria-labelledby="bm-recognition-title">
		<div class="bm-container bm-recognition-strip__heading">
			<p class="bm-eyebrow"><span></span><?php esc_html_e( 'Recognition and professional standing', 'benson-mukandiwa' ); ?></p>
			<h2 id="bm-recognition-title"><?php esc_html_e( 'Recognised across global leadership and experience communities.', 'benson-mukandiwa' ); ?></h2>
			<a class="bm-text-link" href="<?php echo esc_url( home_url( '/credentials-recognition/' ) ); ?>"><?php esc_html_e( 'View and verify all', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&rarr;</span></a>
		</div>
		<div class="bm-recognition-marquee" role="region" aria-label="<?php esc_attr_e( 'Featured recognition badges', 'benson-mukandiwa' ); ?>">
			<div class="bm-recognition-marquee__track">
				<?php for ( $bm_loop = 0; $bm_loop < 2; $bm_loop++ ) : ?>
					<div class="bm-recognition-marquee__group"<?php echo 1 === $bm_loop ? ' aria-hidden="true"' : ''; ?>>
						<?php foreach ( $bm_recognitions as $bm_recognition ) :
							$bm_verify_url = get_post_meta( $bm_recognition->ID, '_bm_verification_source_url', true );
							$bm_issuer = get_post_meta( $bm_recognition->ID, '_bm_issuing_body', true );
						?>
						<a class="bm-recognition-badge" href="<?php echo esc_url( $bm_verify_url ); ?>" target="_blank" rel="noopener noreferrer" aria-label="<?php echo esc_attr( sprintf( __( 'Verify %s', 'benson-mukandiwa' ), get_the_title( $bm_recognition ) ) ); ?>">
							<?php if ( has_post_thumbnail( $bm_recognition ) ) : ?>
								<?php echo get_the_post_thumbnail( $bm_recognition, 'medium', array( 'loading' => 'lazy' ) ); ?>
							<?php else : ?>
								<span class="bm-recognition-badge__mark" aria-hidden="true"><?php echo esc_html( strtoupper( substr( (string) $bm_issuer, 0, 3 ) ) ); ?></span>
							<?php endif; ?>
							<span><strong><?php echo esc_html( get_the_title( $bm_recognition ) ); ?></strong><small><?php echo esc_html( $bm_issuer ); ?></small></span>
						</a>
						<?php endforeach; ?>
					</div>
				<?php endfor; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>
	<section class="bm-section bm-home-profile"><div class="bm-container bm-home-profile__grid">
		<div class="bm-home-profile__visual">
			<div class="bm-home-profile__dots" aria-hidden="true"></div>
			<figure><?php if ( $bm_profile_image_id ) { echo wp_get_attachment_image( $bm_profile_image_id, 'bm-profile', false, array( 'loading' => 'lazy' ) ); } elseif ( has_post_thumbnail( get_option( 'page_on_front' ) ) ) { echo get_the_post_thumbnail( get_option( 'page_on_front' ), 'bm-profile', array( 'loading' => 'lazy' ) ); } ?></figure>
			<aside class="bm-home-profile__principle"><span aria-hidden="true">&ldquo;</span><p><?php esc_html_e( 'Leadership shapes the experience an organisation is able to deliver.', 'benson-mukandiwa' ); ?></p><small><?php esc_html_e( 'A connected view of leadership and human experience', 'benson-mukandiwa' ); ?></small></aside>
		</div>
		<div class="bm-home-profile__content"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Meet Benson Mukandiwa', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Helping leaders connect intention with the experience people actually receive.', 'benson-mukandiwa' ); ?></h2><p class="bm-lead"><?php esc_html_e( 'Benson is a globally recognized Customer Experience and Leadership expert helping organizations improve customer satisfaction, employee engagement and organizational performance.', 'benson-mukandiwa' ); ?></p><p><?php esc_html_e( 'His work combines international practice with African business experience, innovation and the Ubuntu philosophy. Beyond business, the bEnthusiaXM initiative brings ethical leadership, responsible citizenship and personal development to students across Africa.', 'benson-mukandiwa' ); ?></p><div class="bm-home-profile__signature"><strong><?php esc_html_e( 'Benson Mukandiwa', 'benson-mukandiwa' ); ?></strong><span><?php esc_html_e( 'Leadership and Experience Enhancement', 'benson-mukandiwa' ); ?></span></div><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/about/' ) ); ?>"><?php esc_html_e( 'About Benson', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&rarr;</span></a></div>
	</div></section>
	<section class="bm-section bm-section--cool"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'How Benson helps', 'benson-mukandiwa' ), __( 'Start with the outcome, not a generic package.', 'benson-mukandiwa' ), __( 'Selected services provide a clear first route. The complete portfolio remains available on the Services page.', 'benson-mukandiwa' ) ); \BensonMukandiwa\Theme\core_grid( 'bm_service', 3, false, 3 ); ?><p class="bm-section-action"><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/services-overview/' ) ); ?>"><?php esc_html_e( 'Explore all services', 'benson-mukandiwa' ); ?></a></p></div></section>
	<section class="bm-section"><div class="bm-container"><?php get_template_part( 'template-parts/audience', 'pathways' ); ?></div></section>
	<section class="bm-section bm-section--navy"><div class="bm-container bm-split"><div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Speaking and advisory', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Move from a compelling idea to a practical shift.', 'benson-mukandiwa' ); ?></h2><p><?php esc_html_e( 'Engagements are shaped around the audience, the decision context and the result that matters.', 'benson-mukandiwa' ); ?></p><p><a class="bm-text-link bm-text-link--light" href="<?php echo esc_url( home_url( '/speaking/' ) ); ?>"><?php esc_html_e( 'Explore speaking', 'benson-mukandiwa' ); ?> <span aria-hidden="true">&rarr;</span></a></p></div><?php \BensonMukandiwa\Theme\process_steps( array( __( 'Listen', 'benson-mukandiwa' ) => __( 'Understand the audience, evidence and intended outcome.', 'benson-mukandiwa' ), __( 'Shape', 'benson-mukandiwa' ) => __( 'Design the right conversation, intervention and delivery format.', 'benson-mukandiwa' ), __( 'Activate', 'benson-mukandiwa' ) => __( 'Turn insight into decisions and actions people can carry forward.', 'benson-mukandiwa' ) ) ); ?></div></section>
	<section class="bm-section"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'Books and publications', 'benson-mukandiwa' ), __( 'Ideas designed to travel beyond the room.', 'benson-mukandiwa' ), __( 'Explore selected titles or visit the full publication catalogue.', 'benson-mukandiwa' ) ); \BensonMukandiwa\Theme\core_grid( 'bm_book', 3, false, 3 ); ?><p class="bm-section-action"><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/books-and-publications/' ) ); ?>"><?php esc_html_e( 'View the complete catalogue', 'benson-mukandiwa' ); ?></a></p></div></section>
	<?php $latest = new WP_Query( array( 'posts_per_page' => 3, 'post_status' => 'publish', 'ignore_sticky_posts' => true ) ); if ( $latest->have_posts() ) : ?><section class="bm-section bm-section--cool"><div class="bm-container"><?php \BensonMukandiwa\Theme\section_heading( __( 'Latest thinking', 'benson-mukandiwa' ), __( 'Perspectives for experience-led organisations.', 'benson-mukandiwa' ) ); ?><div class="post-grid"><?php while ( $latest->have_posts() ) : $latest->the_post(); get_template_part( 'template-parts/content', 'post' ); endwhile; ?></div></div></section><?php wp_reset_postdata(); endif; ?>
	<?php \BensonMukandiwa\Theme\cta_panel( __( 'Bring Benson to your organisation', 'benson-mukandiwa' ), __( 'Start with the outcome you need to create.', 'benson-mukandiwa' ) ); ?>
</main>
<?php get_footer(); ?>
