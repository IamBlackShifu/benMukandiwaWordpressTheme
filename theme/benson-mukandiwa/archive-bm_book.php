<?php
/** Books archive.
 * @package BensonMukandiwa
 */
get_header(); ?>
<main id="primary" class="site-main"><header class="page-hero page-hero--compact"><div class="bm-container"><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Publications', 'benson-mukandiwa' ); ?></p><h1><?php post_type_archive_title(); ?></h1><p class="bm-lead"><?php esc_html_e( 'Explore ideas across experience, leadership, service, entrepreneurship, and personal excellence.', 'benson-mukandiwa' ); ?></p></div></header><section class="bm-section"><div class="bm-container"><?php \BensonMukandiwa\Theme\core_grid( 'bm_book', 24, false, 4 ); ?></div></section></main>
<?php get_footer(); ?>
