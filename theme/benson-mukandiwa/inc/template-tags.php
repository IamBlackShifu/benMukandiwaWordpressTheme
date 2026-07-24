<?php
/**
 * Reusable theme template tags.
 *
 * @package BensonMukandiwa
 */

namespace BensonMukandiwa\Theme;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Print posted date and author.
 */
function posted_on(): void {
	printf(
		'<span class="posted-on">%1$s <a href="%2$s" rel="bookmark"><time datetime="%3$s">%4$s</time></a></span><span class="byline">%5$s <span class="author vcard"><a class="url fn n" href="%6$s">%7$s</a></span></span>',
		esc_html__( 'Published', 'benson-mukandiwa' ),
		esc_url( get_permalink() ),
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() ),
		esc_html__( 'by', 'benson-mukandiwa' ),
		esc_url( get_author_posts_url( (int) get_the_author_meta( 'ID' ) ) ),
		esc_html( get_the_author() )
	);
}

/**
 * Print categories, tags, and edit link.
 */
function entry_footer(): void {
	if ( 'post' === get_post_type() ) {
		$categories = get_the_category_list( esc_html_x( ', ', 'list item separator', 'benson-mukandiwa' ) );
		$tags       = get_the_tag_list( '', esc_html_x( ', ', 'list item separator', 'benson-mukandiwa' ) );

		if ( $categories ) {
			printf( '<span class="cat-links">%1$s %2$s</span>', esc_html__( 'Filed under', 'benson-mukandiwa' ), wp_kses_post( $categories ) );
		}
		if ( $tags ) {
			printf( '<span class="tags-links">%1$s %2$s</span>', esc_html__( 'Topics', 'benson-mukandiwa' ), wp_kses_post( $tags ) );
		}
	}

	edit_post_link( esc_html__( 'Edit', 'benson-mukandiwa' ), '<span class="edit-link">', '</span>' );
}

/**
 * Print accessible pagination.
 */
function pagination(): void {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => sprintf( '<span aria-hidden="true">←</span> %s', esc_html__( 'Previous', 'benson-mukandiwa' ) ),
			'next_text'          => sprintf( '%s <span aria-hidden="true">→</span>', esc_html__( 'Next', 'benson-mukandiwa' ) ),
			'screen_reader_text' => esc_html__( 'Posts navigation', 'benson-mukandiwa' ),
		)
	);
}

/**
 * Estimate article reading time.
 */
function reading_time(): string {
	$content = wp_strip_all_tags( (string) get_post_field( 'post_content', get_the_ID() ) );
	$words   = str_word_count( $content );
	$minutes = max( 1, (int) ceil( $words / 220 ) );
	return sprintf(
		/* translators: %d is the estimated number of minutes. */
		_n( '%d minute read', '%d minute read', $minutes, 'benson-mukandiwa' ),
		$minutes
	);
}
