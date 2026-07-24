<?php
/**
 * Native page-composition helpers shared by specialist templates.
 *
 * @package BensonMukandiwa
 */

namespace BensonMukandiwa\Theme;

if ( ! defined( 'ABSPATH' ) ) { exit; }

function page_hero( string $eyebrow, string $title, string $lead = '', string $variant = '' ): void {
	$classes = 'page-hero page-hero--editorial' . ( $variant ? ' page-hero--' . sanitize_html_class( $variant ) : '' );
	echo '<header class="' . esc_attr( $classes ) . '"><div class="bm-container page-hero__grid"><div><p class="bm-eyebrow"><span></span>' . esc_html( $eyebrow ) . '</p><h1>' . esc_html( $title ) . '</h1>';
	if ( $lead ) { echo '<p class="bm-lead">' . esc_html( $lead ) . '</p>'; }
	echo '</div>';
	if ( has_post_thumbnail() ) { echo '<figure class="page-hero__image">'; the_post_thumbnail( 'bm-profile', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); echo '</figure>'; }
	echo '</div></header>';
}

function section_heading( string $eyebrow, string $title, string $description = '' ): void {
	echo '<header class="bm-section-heading' . ( $description ? '' : ' bm-section-heading--single' ) . '"><div><p class="bm-eyebrow"><span></span>' . esc_html( $eyebrow ) . '</p><h2>' . esc_html( $title ) . '</h2></div>';
	if ( $description ) { echo '<p>' . esc_html( $description ) . '</p>'; }
	echo '</header>';
}

function core_grid( string $type, int $limit = 6, bool $verified = false, int $columns = 3 ): void {
	if ( shortcode_exists( 'bm_content_grid' ) ) {
		echo do_shortcode( sprintf( '[bm_content_grid type="%s" limit="%d" columns="%d" verified="%s"]', esc_attr( $type ), $limit, $columns, $verified ? 'true' : 'false' ) );
	} elseif ( current_user_can( 'edit_posts' ) ) {
		echo '<p class="bm-admin-placeholder">' . esc_html__( 'Activate BM Core to display structured content here.', 'benson-mukandiwa' ) . '</p>';
	}
}

function page_editor_content(): void {
	if ( trim( (string) get_the_content() ) ) {
		echo '<section class="bm-section bm-page-editor"><div class="bm-container bm-content-width entry-content">'; the_content(); wp_link_pages(); echo '</div></section>';
	}
}

function cta_panel( string $eyebrow, string $title, string $label = '', string $url = '' ): void {
	$label = $label ?: get_theme_mod( 'bm_header_cta_label', __( 'Book Benson', 'benson-mukandiwa' ) );
	$url   = $url ?: get_theme_mod( 'bm_header_cta_url', '' );
	echo '<section class="bm-page-cta"><div class="bm-container bm-page-cta__inner"><div><p class="bm-eyebrow"><span></span>' . esc_html( $eyebrow ) . '</p><h2>' . esc_html( $title ) . '</h2></div>';
	if ( $url ) { echo '<a class="bm-button bm-button--light" href="' . esc_url( $url ) . '">' . esc_html( $label ) . ' <span aria-hidden="true">→</span></a>'; }
	echo '</div></section>';
}

function process_steps( array $steps ): void {
	echo '<ol class="bm-process">'; $number = 0;
	foreach ( $steps as $title => $description ) { ++$number; echo '<li><span>' . esc_html( str_pad( (string) $number, 2, '0', STR_PAD_LEFT ) ) . '</span><div><h3>' . esc_html( $title ) . '</h3><p>' . esc_html( $description ) . '</p></div></li>'; }
	echo '</ol>';
}

function form_embed_message( string $context, string $form_slug = '' ): void {
	$form_ids = get_option( 'bm_core_form_ids', array() );
	$active = $form_slug && ! empty( $form_ids[ $form_slug ] ) && shortcode_exists( 'contact-form-7' );
	if ( $active ) { wp_enqueue_style( 'bm-core-forms' ); }
	echo '<div class="bm-form-location' . ( $active ? ' bm-form-location--active' : '' ) . '"><p class="bm-form-location__title"><strong>' . esc_html( $context ) . '</strong></p>';
	if ( $active ) { echo do_shortcode( '[contact-form-7 id="' . absint( $form_ids[ $form_slug ] ) . '"]' ); }
	elseif ( current_user_can( 'edit_posts' ) ) { echo '<p>' . esc_html__( 'Run Tools > BM Demo Setup after activating Contact Form 7 to install and connect this form.', 'benson-mukandiwa' ) . '</p>'; }
	echo '</div>';
}
