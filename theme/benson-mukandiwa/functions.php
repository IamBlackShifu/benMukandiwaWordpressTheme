<?php
/**
 * Benson Mukandiwa theme bootstrap.
 *
 * @package BensonMukandiwa
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BM_THEME_VERSION', '1.0.7' );
define( 'BM_THEME_DIR', get_template_directory() );
define( 'BM_THEME_URI', get_template_directory_uri() );

$bm_theme_files = array(
	'/inc/setup.php',
	'/inc/enqueue.php',
	'/inc/customizer.php',
	'/inc/theme-options.php',
	'/inc/template-tags.php',
	'/inc/template-functions.php',
	'/inc/page-sections.php',
);

foreach ( $bm_theme_files as $bm_theme_file ) {
	require_once BM_THEME_DIR . $bm_theme_file;
}
