<?php
/**
 * Hooks that modify theme output.
 *
 * @package BensonMukandiwa
 */

namespace BensonMukandiwa\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add semantic body classes.
 *
 * @param string[] $classes Body classes.
 * @return string[]
 */
function body_classes( array $classes ): array {
	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}
	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}
	if ( get_theme_mod( 'bm_sticky_header', true ) ) {
		$classes[] = 'has-sticky-header';
	}
	return $classes;
}
add_filter( 'body_class', __NAMESPACE__ . '\\body_classes' );

/**
 * Add a pingback header for singular content.
 */
function pingback_header(): void {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">' . "\n", esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', __NAMESPACE__ . '\\pingback_header' );

/** Route Elementor-built pages away from duplicate native compositions. */
function elementor_template_route( string $template ): string {
	if ( is_page() && 'builder' === get_post_meta( get_queried_object_id(), '_elementor_edit_mode', true ) ) {
		$elementor_template = BM_THEME_DIR . '/templates/template-elementor-page.php';
		if ( is_file( $elementor_template ) ) { return $elementor_template; }
	}
	return $template;
}
add_filter( 'template_include', __NAMESPACE__ . '\\elementor_template_route', 99 );

/**
 * Add a menu toggle button after parent items with submenus.
 *
 * @param string   $item_output Original menu item output.
 * @param \WP_Post $item        Menu item.
 * @param int      $depth       Menu depth.
 * @param \stdClass $args       Menu arguments.
 * @return string
 */
function submenu_toggle( string $item_output, $item, int $depth, $args ): string {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location || ! in_array( 'menu-item-has-children', $item->classes, true ) ) {
		return $item_output;
	}

	$label = sprintf(
		/* translators: %s: menu item label. */
		esc_html__( 'Toggle submenu for %s', 'benson-mukandiwa' ),
		wp_strip_all_tags( $item->title )
	);

	return $item_output . '<button class="submenu-toggle" type="button" aria-expanded="false"><span class="screen-reader-text">' . esc_html( $label ) . '</span><span aria-hidden="true">+</span></button>';
}
add_filter( 'walker_nav_menu_start_el', __NAMESPACE__ . '\\submenu_toggle', 10, 4 );
