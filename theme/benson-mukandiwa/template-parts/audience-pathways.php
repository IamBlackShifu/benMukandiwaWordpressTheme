<?php
/** Outcome-led audience tabs. @package BensonMukandiwa */
?>
<div class="bm-tabs" data-bm-tabs>
	<div class="bm-tabs__intro">
		<p class="bm-eyebrow"><span></span><?php esc_html_e( 'Choose your pathway', 'benson-mukandiwa' ); ?></p>
		<h2><?php esc_html_e( 'Different challenges. One connected view of human experience.', 'benson-mukandiwa' ); ?></h2>
	</div>
	<div class="bm-tabs__nav" role="tablist" aria-label="<?php esc_attr_e( 'Engagement pathways', 'benson-mukandiwa' ); ?>">
		<button type="button" role="tab" aria-selected="true" aria-controls="bm-tab-organisations" id="bm-tab-button-organisations"><?php esc_html_e( 'Organisations', 'benson-mukandiwa' ); ?></button>
		<button type="button" role="tab" aria-selected="false" aria-controls="bm-tab-leaders" id="bm-tab-button-leaders" tabindex="-1"><?php esc_html_e( 'Leaders', 'benson-mukandiwa' ); ?></button>
		<button type="button" role="tab" aria-selected="false" aria-controls="bm-tab-events" id="bm-tab-button-events" tabindex="-1"><?php esc_html_e( 'Events', 'benson-mukandiwa' ); ?></button>
	</div>
	<div class="bm-tabs__panels">
		<section id="bm-tab-organisations" role="tabpanel" aria-labelledby="bm-tab-button-organisations"><p class="bm-card-kicker"><?php esc_html_e( 'For organisations and teams', 'benson-mukandiwa' ); ?></p><h3><?php esc_html_e( 'Align leadership, culture and service around the experience you want to deliver.', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Advisory, facilitation and capability-building translate strategic intent into decisions and behaviours people can apply.', 'benson-mukandiwa' ); ?></p><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/consulting/' ) ); ?>"><?php esc_html_e( 'Explore advisory', 'benson-mukandiwa' ); ?></a></section>
		<section id="bm-tab-leaders" role="tabpanel" aria-labelledby="bm-tab-button-leaders" hidden><p class="bm-card-kicker"><?php esc_html_e( 'For leaders and professionals', 'benson-mukandiwa' ); ?></p><h3><?php esc_html_e( 'Build the clarity and personal momentum to lead meaningful change.', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Coaching, leadership development and published thinking support professionals moving from insight to deliberate action.', 'benson-mukandiwa' ); ?></p><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/book-benson/' ) ); ?>"><?php esc_html_e( 'Discuss coaching', 'benson-mukandiwa' ); ?></a></section>
		<section id="bm-tab-events" role="tabpanel" aria-labelledby="bm-tab-button-events" hidden><p class="bm-card-kicker"><?php esc_html_e( 'For conferences and forums', 'benson-mukandiwa' ); ?></p><h3><?php esc_html_e( 'Give the room an idea worth carrying into its next decision.', 'benson-mukandiwa' ); ?></h3><p><?php esc_html_e( 'Keynotes, panels and facilitated conversations are shaped around the audience, context and practical shift required.', 'benson-mukandiwa' ); ?></p><a class="bm-button bm-button--outline" href="<?php echo esc_url( home_url( '/speaking/' ) ); ?>"><?php esc_html_e( 'Explore speaking', 'benson-mukandiwa' ); ?></a></section>
	</div>
</div>
