<?php
/** Single speaking topic.
 * @package BensonMukandiwa
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main id="primary" class="site-main"><article <?php post_class(); ?>><?php \BensonMukandiwa\Theme\page_hero( __( 'Speaking topic', 'benson-mukandiwa' ), get_the_title(), get_the_excerpt(), 'speaking' ); ?><section class="bm-section"><div class="bm-container bm-detail-grid"><div class="entry-content"><?php the_content(); ?></div><aside class="bm-detail-panel"><h2><?php esc_html_e( 'Session profile', 'benson-mukandiwa' ); ?></h2><?php foreach ( array( '_bm_audience' => __( 'Audience', 'benson-mukandiwa' ), '_bm_duration' => __( 'Suggested duration', 'benson-mukandiwa' ), '_bm_delivery_mode' => __( 'Delivery mode', 'benson-mukandiwa' ) ) as $key => $label ) { $value = get_post_meta( get_the_ID(), $key, true ); if ( $value ) { echo '<p><strong>' . esc_html( $label ) . '</strong><br>' . esc_html( $value ) . '</p>'; } } ?></aside></div></section><?php \BensonMukandiwa\Theme\cta_panel( __( 'Invite Benson', 'benson-mukandiwa' ), __( 'Shape this topic around your audience and event outcome.', 'benson-mukandiwa' ), __( 'Request speaking availability', 'benson-mukandiwa' ), get_post_meta( get_the_ID(), '_bm_cta_url', true ) ); ?></article></main>
<?php endwhile; get_footer(); ?>
