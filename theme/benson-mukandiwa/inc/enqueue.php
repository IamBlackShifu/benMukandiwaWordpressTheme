<?php
/**
 * Asset registration and enqueueing.
 *
 * @package BensonMukandiwa
 */

namespace BensonMukandiwa\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a cache-friendly asset version.
 *
 * @param string $relative_path Path relative to theme root.
 */
function asset_version( string $relative_path ): string {
	$file = BM_THEME_DIR . $relative_path;
	return defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $file ) ? (string) filemtime( $file ) : BM_THEME_VERSION;
}

/**
 * Enqueue public assets.
 */
function enqueue_assets(): void {
	$css = '/assets/dist/css/theme.css';
	$pages = '/assets/dist/css/pages.css';
	$images = '/assets/dist/css/image-utils.css';
	$refinements = '/assets/dist/css/refinements.css';
	$editorial = '/assets/dist/css/editorial.css';
	$js  = '/assets/dist/js/navigation.js';
	$polish = '/assets/dist/js/polish.js';

	wp_enqueue_style( 'bm-theme', BM_THEME_URI . $css, array(), asset_version( $css ) );
	wp_enqueue_style( 'bm-theme-pages', BM_THEME_URI . $pages, array( 'bm-theme' ), asset_version( $pages ) );
	wp_enqueue_style( 'bm-theme-images', BM_THEME_URI . $images, array( 'bm-theme' ), asset_version( $images ) );
	wp_enqueue_style( 'bm-theme-refinements', BM_THEME_URI . $refinements, array( 'bm-theme-pages' ), asset_version( $refinements ) );
	wp_enqueue_style( 'bm-theme-editorial', BM_THEME_URI . $editorial, array( 'bm-theme-refinements' ), asset_version( $editorial ) );
	wp_enqueue_script( 'bm-navigation', BM_THEME_URI . $js, array(), asset_version( $js ), true );
	wp_enqueue_script( 'bm-polish', BM_THEME_URI . $polish, array(), asset_version( $polish ), true );

	wp_localize_script(
		'bm-navigation',
		'bmThemeL10n',
		array(
			'menuOpen'   => esc_html__( 'Open menu', 'benson-mukandiwa' ),
			'menuClose'  => esc_html__( 'Close menu', 'benson-mukandiwa' ),
			'submenuOpen' => esc_html__( 'Open submenu', 'benson-mukandiwa' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', __NAMESPACE__ . '\\enqueue_assets' );
