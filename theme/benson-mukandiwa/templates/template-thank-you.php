<?php
/** Template Name: Thank You
 * @package BensonMukandiwa
 */
get_header(); while ( have_posts() ) : the_post(); ?>
<main id="primary" class="site-main bm-thank-you"><div class="bm-container bm-content-width"><p class="bm-thank-you__mark" aria-hidden="true">✓</p><p class="bm-eyebrow"><span></span><?php esc_html_e( 'Request received', 'benson-mukandiwa' ); ?></p><h1><?php the_title(); ?></h1><p class="bm-lead"><?php esc_html_e( 'Thank you for providing the context the team needs. Please check your inbox for an acknowledgement.', 'benson-mukandiwa' ); ?></p><div class="entry-content"><?php the_content(); ?></div><div class="bm-button-row"><a class="bm-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Return home', 'benson-mukandiwa' ); ?></a><a class="bm-button bm-button--outline" href="<?php echo esc_url( get_post_type_archive_link( 'post' ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'Explore insights', 'benson-mukandiwa' ); ?></a></div><p class="bm-thank-you__note"><?php esc_html_e( 'This acknowledgement does not confirm availability, pricing, stock, or an engagement.', 'benson-mukandiwa' ); ?></p></div></main>
<?php endwhile; get_footer(); ?>
