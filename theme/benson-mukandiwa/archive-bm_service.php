<?php
/** Services archive.
 * @package BensonMukandiwa
 */
get_header(); ?>
<main id="primary" class="site-main"><header class="page-hero page-hero--compact"><div class="bm-container"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Services', 'benson-mukandiwa' ); ?></p><h1><?php post_type_archive_title(); ?></h1><p class="bm-lead"><?php esc_html_e( 'Advisory, speaking, facilitation, coaching, and organisational transformation.', 'benson-mukandiwa' ); ?></p></div></header><section class="bm-section"><div class="bm-container"><?php \BensonMukandiwa\Theme\core_grid( 'bm_service', 24, false, 3 ); ?></div></section></main>
<?php get_footer(); ?>
