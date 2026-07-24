<?php
/**
 * Comments template.
 *
 * @package BensonMukandiwa
 */

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="comments-area bm-container bm-content-width">
	<?php if ( have_comments() ) : ?>
		<h2 class="comments-title"><?php $count = get_comments_number(); printf( esc_html( _n( '%s response', '%s responses', $count, 'benson-mukandiwa' ) ), esc_html( number_format_i18n( $count ) ) ); ?></h2>
		<ol class="comment-list"><?php wp_list_comments( array( 'style' => 'ol', 'short_ping' => true, 'avatar_size' => 56 ) ); ?></ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php if ( ! comments_open() && get_comments_number() ) : ?><p class="no-comments"><?php esc_html_e( 'Comments are closed.', 'benson-mukandiwa' ); ?></p><?php endif; ?>
	<?php comment_form(); ?>
</section>
