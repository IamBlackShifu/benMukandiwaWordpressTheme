<?php
/**
 * Not-found template.
 *
 * @package BensonMukandiwa
 */

get_header();
?>
<main id="primary" class="site-main error-404">
	<div class="bm-container error-404__grid">
		<div><p class="error-404__code" aria-hidden="true">404</p><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Page not found', 'benson-mukandiwa' ); ?></p><h1><?php esc_html_e( 'The path changed. The conversation can continue.', 'benson-mukandiwa' ); ?></h1><p class="bm-lead"><?php esc_html_e( 'Try a search, return home, or explore the latest thinking on leadership and human experience.', 'benson-mukandiwa' ); ?></p><div class="bm-button-row"><a class="bm-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'benson-mukandiwa' ); ?></a></div></div>
		<div><?php get_search_form(); ?><h2><?php esc_html_e( 'Useful destinations', 'benson-mukandiwa' ); ?></h2><?php wp_nav_menu( array( 'theme_location' => 'primary', 'menu_class' => 'error-menu', 'container' => false, 'fallback_cb' => 'wp_page_menu', 'depth' => 1 ) ); ?></div>
	</div>
</main>
<?php get_footer(); ?>
