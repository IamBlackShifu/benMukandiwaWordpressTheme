<?php
/**
 * Theme setup and widget areas.
 *
 * @package BensonMukandiwa
 */

namespace BensonMukandiwa\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Configure theme supports, menus, and image sizes.
 */
function setup(): void {
	load_theme_textdomain( 'benson-mukandiwa', BM_THEME_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'elementor' );
	add_editor_style( 'assets/dist/css/editor.css' );

	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);

	add_theme_support(
		'custom-logo',
		array(
			'height'      => 90,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'custom-background',
		array( 'default-color' => 'ffffff' )
	);

	register_nav_menus(
		array(
			'primary' => esc_html__( 'Primary Menu', 'benson-mukandiwa' ),
			'footer'  => esc_html__( 'Footer Menu', 'benson-mukandiwa' ),
			'legal'   => esc_html__( 'Legal Menu', 'benson-mukandiwa' ),
		)
	);

	add_image_size( 'bm-hero', 1920, 1080, true );
	add_image_size( 'bm-profile', 900, 1100, true );
	add_image_size( 'bm-card-landscape', 800, 520, true );
	add_image_size( 'bm-card-square', 700, 700, true );
	add_image_size( 'bm-book-cover', 600, 900, false );
	add_image_size( 'bm-gallery', 1200, 800, true );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\setup' );

/**
 * Expose independent theme locations to Elementor Theme Builder.
 *
 * @param object $manager Elementor location manager.
 */
function register_elementor_locations( $manager ): void {
	if ( method_exists( $manager, 'register_all_core_location' ) ) { $manager->register_all_core_location(); }
}
add_action( 'elementor/theme/register_locations', __NAMESPACE__ . '\\register_elementor_locations' );

/**
 * Set the default content width.
 */
function content_width(): void {
	$GLOBALS['content_width'] = (int) apply_filters( 'bm_theme_content_width', 760 );
}
add_action( 'after_setup_theme', __NAMESPACE__ . '\\content_width', 0 );

/**
 * Register widget areas.
 */
function widgets_init(): void {
	$sidebars = array(
		'sidebar-1' => esc_html__( 'Blog Sidebar', 'benson-mukandiwa' ),
		'footer-1'  => esc_html__( 'Footer Column One', 'benson-mukandiwa' ),
		'footer-2'  => esc_html__( 'Footer Column Two', 'benson-mukandiwa' ),
	);

	foreach ( $sidebars as $id => $name ) {
		register_sidebar(
			array(
				'name'          => $name,
				'id'            => $id,
				'before_widget' => '<section id="%1$s" class="widget %2$s">',
				'after_widget'  => '</section>',
				'before_title'  => '<h2 class="widget__title">',
				'after_title'   => '</h2>',
			)
		);
	}
}
add_action( 'widgets_init', __NAMESPACE__ . '\\widgets_init' );
