<?php
/** Template Name: Media and Press @package BensonMukandiwa */
get_header();
while ( have_posts() ) : the_post();
?>
<main id="primary" class="site-main">
	<?php \BensonMukandiwa\Theme\page_hero( __( 'Media and press', 'benson-mukandiwa' ), get_the_title(), has_excerpt() ? get_the_excerpt() : __( 'Interviews, commentary, event photography and resources for media teams.', 'benson-mukandiwa' ) ); ?>
	<section class="bm-section"><div class="bm-container bm-split"><div><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Media perspective', 'benson-mukandiwa' ); ?></p><h2><?php esc_html_e( 'Clear thinking for conversations that matter.', 'benson-mukandiwa' ); ?></h2></div><div class="bm-prose"><p><?php esc_html_e( 'Benson contributes perspective across leadership, Customer Experience, Employee Experience, service, culture, management, entrepreneurship and human-centred transformation.', 'benson-mukandiwa' ); ?></p><p><?php esc_html_e( 'Media requests should include the outlet, format, topic, audience, deadline and whether the appearance is live or recorded.', 'benson-mukandiwa' ); ?></p></div></div></section>
	<?php \BensonMukandiwa\Theme\page_editor_content(); ?>
	<section class="bm-section bm-section--cool"><div class="bm-container">
		<?php \BensonMukandiwa\Theme\section_heading( __( 'Publications and experience', 'benson-mukandiwa' ), __( 'Ideas, interviews and features from original sources.', 'benson-mukandiwa' ), __( 'Each card links directly to the publisher so visitors can read the complete article in context.', 'benson-mukandiwa' ) ); ?>
		<?php \BensonMukandiwa\Theme\core_grid( 'bm_media', 12, false, 3 ); ?>
	</div></section>
	<section class="bm-section"><div class="bm-container">
		<?php \BensonMukandiwa\Theme\section_heading( __( 'Recognition and verification', 'benson-mukandiwa' ), __( 'Public proof, linked to the issuing or reporting source.', 'benson-mukandiwa' ), __( 'Supplied Thinkers360 assets appear as clickable badges. Where no issued artwork was supplied, the site uses a neutral card instead of manufacturing an official badge.', 'benson-mukandiwa' ) ); ?>
		<?php \BensonMukandiwa\Theme\core_grid( 'bm_recognition', 24, true, 3 ); ?>
	</div></section>
	<section class="bm-section bm-section--cool"><div class="bm-container">
		<?php \BensonMukandiwa\Theme\section_heading( __( 'Media recognition', 'benson-mukandiwa' ), __( 'Selected public features and professional community mentions.', 'benson-mukandiwa' ), __( 'These links open the original publisher or social platform for context and verification.', 'benson-mukandiwa' ) ); ?>
		<div class="bm-core-grid bm-core-grid--4">
			<article class="bm-core-card"><div class="bm-core-card__body"><p class="bm-core-card__meta">Thinkers360</p><h3 class="bm-core-card__title"><?php esc_html_e( 'Thought-leader profile', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Benson’s public portfolio, expertise areas and thought-leadership activity on Thinkers360.', 'benson-mukandiwa' ); ?></p><a class="bm-core-card__link" href="https://www.thinkers360.com/tl/profiles/view/15992" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View source', 'benson-mukandiwa' ); ?> &rarr;</a></div></article>
			<article class="bm-core-card"><div class="bm-core-card__body"><p class="bm-core-card__meta">Marketers Association of Zimbabwe</p><h3 class="bm-core-card__title"><?php esc_html_e( 'Marketing leadership recognition', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'A public feature highlighting Benson’s contribution to Customer Experience and marketing leadership.', 'benson-mukandiwa' ); ?></p><a class="bm-core-card__link" href="https://www.facebook.com/Marketers.Association.of.Zimbabwe/posts/5861396187265610/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View source', 'benson-mukandiwa' ); ?> &rarr;</a></div></article>
			<article class="bm-core-card"><div class="bm-core-card__body"><p class="bm-core-card__meta">Impact Stories Zimbabwe</p><h3 class="bm-core-card__title"><?php esc_html_e( 'Global recognition feature', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'A public story celebrating Benson’s international recognition and contribution to Customer Experience leadership.', 'benson-mukandiwa' ); ?></p><a class="bm-core-card__link" href="https://www.facebook.com/ImpactStoriesZw/posts/1023559606458442/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View source', 'benson-mukandiwa' ); ?> &rarr;</a></div></article>
			<article class="bm-core-card"><div class="bm-core-card__body"><p class="bm-core-card__meta">Customer Experience World Games</p><h3 class="bm-core-card__title"><?php esc_html_e( 'LinkedIn feature', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Professional updates connecting Benson with global Customer Experience activities and CX for good.', 'benson-mukandiwa' ); ?></p><a class="bm-core-card__link" href="https://www.linkedin.com/posts/cxwg_cxwg2026-customerexperience-cxforgood-activity-7478092568724094976-ijEl/" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'View source', 'benson-mukandiwa' ); ?> &rarr;</a></div></article>
		</div>
	</div></section>
	<section class="bm-section bm-section--cool"><div class="bm-container">
		<?php \BensonMukandiwa\Theme\section_heading( __( 'Photo gallery', 'benson-mukandiwa' ), __( 'Benson in conversation, facilitation and professional practice.', 'benson-mukandiwa' ), __( 'Photography from speaking engagements, workshops, panels and professional events.', 'benson-mukandiwa' ) ); ?>
		<?php echo do_shortcode( '[bm_media_gallery]' ); ?>
	</div></section>
	<section class="bm-section"><div class="bm-container bm-form-section"><div><?php \BensonMukandiwa\Theme\section_heading( __( 'Media invitation', 'benson-mukandiwa' ), __( 'Make the editorial request easy to assess.', 'benson-mukandiwa' ), __( 'Include the outlet, proposed angle, format, audience and deadline so the team can respond efficiently.', 'benson-mukandiwa' ) ); ?></div><?php \BensonMukandiwa\Theme\form_embed_message( __( 'Media or Interview Request form', 'benson-mukandiwa' ), 'media-interview-request' ); ?></div></section>
</main>
<?php endwhile; get_footer(); ?>
