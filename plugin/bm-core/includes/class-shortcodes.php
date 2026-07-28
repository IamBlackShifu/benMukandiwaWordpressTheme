<?php
/**
 * Portable public shortcodes.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Shortcodes {
	public static function register_hooks(): void {
		add_action( 'init', array( self::class, 'register' ) );
		add_action( 'wp_enqueue_scripts', array( self::class, 'register_assets' ) );
	}

	public static function register(): void {
		add_shortcode( 'bm_content_grid', array( self::class, 'grid' ) );
		add_shortcode( 'bm_contact_info', array( self::class, 'contact' ) );
		add_shortcode( 'bm_booking_options', array( self::class, 'booking' ) );
		add_shortcode( 'bm_booking_forms', array( self::class, 'booking_forms' ) );
		add_shortcode( 'bm_media_gallery', array( self::class, 'media_gallery' ) );
	}

	public static function register_assets(): void {
		wp_register_style( 'bm-core-public', BM_CORE_URL . 'assets/css/public.css', array(), BM_CORE_VERSION );
		wp_register_style( 'bm-core-forms', BM_CORE_URL . 'assets/css/forms.css', array( 'bm-core-public' ), BM_CORE_VERSION );
	}

	public static function grid( array $atts = array() ): string {
		$atts = shortcode_atts( array( 'type' => 'bm_service', 'limit' => 6, 'featured' => '', 'verified' => 'false', 'columns' => 3, 'paginate' => 'false', 'page_var' => 'bm_page' ), $atts, 'bm_content_grid' );
		$allowed = array_keys( Post_Types::TYPES ); $type = in_array( $atts['type'], $allowed, true ) ? $atts['type'] : 'bm_service';
		$meta_query = array();
		if ( 'true' === $atts['featured'] ) { $meta_query[] = array( 'key' => '_bm_featured', 'value' => 1, 'compare' => '=' ); }
		if ( 'true' === $atts['verified'] ) { $meta_query[] = array( 'key' => '_bm_verification_status', 'value' => 'verified', 'compare' => '=' ); }
		$paginate = 'true' === $atts['paginate'];
		$page_var = sanitize_key( $atts['page_var'] ) ?: 'bm_page';
		$current_page = $paginate && isset( $_GET[ $page_var ] ) ? max( 1, absint( wp_unslash( $_GET[ $page_var ] ) ) ) : 1;
		$query = new \WP_Query( array( 'post_type' => $type, 'posts_per_page' => min( 48, max( 1, absint( $atts['limit'] ) ) ), 'paged' => $current_page, 'post_status' => 'publish', 'no_found_rows' => ! $paginate, 'meta_query' => $meta_query, 'orderby' => array( 'menu_order' => 'ASC', 'date' => 'DESC' ) ) );
		if ( ! $query->have_posts() ) { return current_user_can( 'edit_posts' ) ? '<p class="bm-core-empty">' . esc_html__( 'No matching BM content is published yet.', 'bm-core' ) . '</p>' : ''; }
		wp_enqueue_style( 'bm-core-public' ); ob_start();
		echo '<div class="bm-core-grid bm-core-grid--' . esc_attr( min( 4, max( 1, absint( $atts['columns'] ) ) ) ) . '">';
		while ( $query->have_posts() ) { $query->the_post(); self::card( $type ); }
		echo '</div>';
		if ( $paginate && $query->max_num_pages > 1 ) {
			$base = remove_query_arg( $page_var );
			echo '<nav class="navigation pagination bm-core-pagination" aria-label="' . esc_attr__( 'Content pages', 'bm-core' ) . '"><div class="nav-links">';
			echo wp_kses_post( paginate_links( array( 'base' => esc_url_raw( add_query_arg( $page_var, '%#%', $base ) ), 'format' => '', 'current' => $current_page, 'total' => (int) $query->max_num_pages, 'prev_text' => esc_html__( 'Previous', 'bm-core' ), 'next_text' => esc_html__( 'Next', 'bm-core' ) ) ) );
			echo '</div></nav>';
		}
		wp_reset_postdata(); return (string) ob_get_clean();
	}

	private static function card( string $type ): void {
		$status = get_post_meta( get_the_ID(), '_bm_verification_status', true );
		$is_book = 'bm_book' === $type;
		$source_url = 'bm_media' === $type ? get_post_meta( get_the_ID(), '_bm_source_url', true ) : ( 'bm_recognition' === $type ? get_post_meta( get_the_ID(), '_bm_verification_source_url', true ) : '' );
		$url = $is_book ? ( get_post_meta( get_the_ID(), '_bm_purchase_url', true ) ?: get_permalink() ) : ( $source_url ?: get_permalink() );
		$external = str_starts_with( $url, 'http' ) ? ' target="_blank" rel="noopener noreferrer"' : '';
		echo '<article class="bm-core-card">';
		if ( has_post_thumbnail() ) { echo '<a class="bm-core-card__image" href="' . esc_url( $url ) . '"' . $external . ' tabindex="-1" aria-hidden="true">'; the_post_thumbnail( 'medium_large' ); echo '</a>'; }
		echo '<div class="bm-core-card__body">';
		if ( 'bm_recognition' === $type ) { $issuer = get_post_meta( get_the_ID(), '_bm_issuing_body', true ); $year = get_post_meta( get_the_ID(), '_bm_year', true ); if ( $issuer || $year ) { echo '<p class="bm-core-card__meta">' . esc_html( trim( $issuer . ' · ' . $year, ' ·' ) ) . '</p>'; } }
		the_title( '<h3 class="bm-core-card__title"><a href="' . esc_url( $url ) . '"' . $external . '>', '</a></h3>' );
		if ( ! $is_book ) {
			echo '<div class="bm-core-card__excerpt">'; the_excerpt();
			if ( $source_url ) {
				echo '</div><a class="bm-core-card__link" href="' . esc_url( $source_url ) . '" target="_blank" rel="noopener noreferrer">' . esc_html__( 'Read the full story', 'bm-core' ) . ' <span aria-hidden="true">&nearr;</span></a>';
			} else {
				echo '</div><a class="bm-core-card__link" href="' . esc_url( get_permalink() ) . '">' . esc_html__( 'Explore', 'bm-core' ) . ' <span aria-hidden="true">&rarr;</span></a>';
			}
		} else {
			echo '<a class="bm-core-card__link" href="' . esc_url( $url ) . '"' . $external . '>' . esc_html__( 'Get a Copy', 'bm-core' ) . ' <span aria-hidden="true">&rarr;</span></a>';
		}
		if ( 'verified' !== $status && current_user_can( 'edit_posts' ) ) { echo '<span class="bm-core-card__draft">' . esc_html__( 'Proof not verified', 'bm-core' ) . '</span>'; }
		echo '</div></article>';
	}

	public static function contact(): string {
		wp_enqueue_style( 'bm-core-public' ); $items = array( 'email' => Settings::get( 'email' ), 'phone' => Settings::get( 'phone' ), 'phone_secondary' => Settings::get( 'phone_secondary' ), 'address' => Settings::get( 'address' ), 'hours' => Settings::get( 'hours' ) );
		if ( ! array_filter( $items ) ) { return current_user_can( 'manage_options' ) ? '<p>' . esc_html__( 'Add approved public contact details in BM Site Settings.', 'bm-core' ) . '</p>' : ''; }
		ob_start(); echo '<address class="bm-contact-info">';
		if ( $items['email'] ) { echo '<a href="mailto:' . esc_attr( antispambot( $items['email'] ) ) . '">' . esc_html( antispambot( $items['email'] ) ) . '</a>'; }
		if ( $items['phone'] ) { echo '<a href="tel:' . esc_attr( preg_replace( '/[^+0-9]/', '', $items['phone'] ) ) . '">' . esc_html( $items['phone'] ) . '</a>'; }
		if ( $items['phone_secondary'] ) { echo '<a href="tel:' . esc_attr( preg_replace( '/[^+0-9]/', '', $items['phone_secondary'] ) ) . '">' . esc_html( $items['phone_secondary'] ) . '</a>'; }
		if ( $items['address'] ) { echo '<span>' . nl2br( esc_html( $items['address'] ) ) . '</span>'; }
		if ( $items['hours'] ) { echo '<span>' . esc_html( $items['hours'] ) . '</span>'; }
		echo '</address>'; return (string) ob_get_clean();
	}

	public static function booking(): string {
		wp_enqueue_style( 'bm-core-public' ); $base = Settings::get( 'booking_page_url', home_url( '/book-benson/' ) );
		$options = array( 'speaking' => __( 'Speaking engagement', 'bm-core' ), 'consulting' => __( 'Consulting or advisory', 'bm-core' ), 'workshop' => __( 'Workshop or training', 'bm-core' ), 'coaching' => __( 'Coaching enquiry', 'bm-core' ), 'media' => __( 'Media or interview', 'bm-core' ), 'books' => __( 'Books or organisational reading', 'bm-core' ), 'partnership' => __( 'Partnership or collaboration', 'bm-core' ) );
		ob_start(); echo '<div class="bm-booking-options">'; foreach ( $options as $key => $label ) { echo '<a href="' . esc_url( add_query_arg( 'enquiry', $key, $base ) ) . '"><span>' . esc_html( $label ) . '</span><span aria-hidden="true">→</span></a>'; } echo '</div>'; return (string) ob_get_clean();
	}

	public static function booking_forms(): string {
		$forms = array(
			'speaking-booking'          => array( __( 'Keynote, conference or corporate speaking', 'bm-core' ), __( 'Speaking booking request', 'bm-core' ) ),
			'consultation-request'       => array( __( 'Consulting or executive advisory', 'bm-core' ), __( 'Consultation request', 'bm-core' ) ),
			'workshop-training-request' => array( __( 'Workshop, facilitation or training', 'bm-core' ), __( 'Workshop or training request', 'bm-core' ) ),
			'coaching-enquiry'          => array( __( 'Individual coaching', 'bm-core' ), __( 'Individual coaching enquiry', 'bm-core' ) ),
			'media-interview-request'   => array( __( 'Media, interview or expert commentary', 'bm-core' ), __( 'Media or interview request', 'bm-core' ) ),
			'book-bulk-order-enquiry'   => array( __( 'Books or organisational reading', 'bm-core' ), __( 'Book or bulk order enquiry', 'bm-core' ) ),
			'general-contact'           => array( __( 'Partnership or another enquiry', 'bm-core' ), __( 'General contact', 'bm-core' ) ),
		);
		$ids = get_option( 'bm_core_form_ids', array() );
		$requested = isset( $_GET['enquiry'] ) ? sanitize_key( wp_unslash( $_GET['enquiry'] ) ) : '';
		$aliases = array( 'speaking' => 'speaking-booking', 'consulting' => 'consultation-request', 'workshop' => 'workshop-training-request', 'coaching' => 'coaching-enquiry', 'media' => 'media-interview-request', 'books' => 'book-bulk-order-enquiry', 'partnership' => 'general-contact' );
		$open_slug = $aliases[ $requested ] ?? ( isset( $forms[ $requested ] ) ? $requested : '' );
		wp_enqueue_style( 'bm-core-forms' );
		ob_start();
		echo '<div class="bm-booking-forms">';
		foreach ( $forms as $slug => $form ) {
			echo '<details' . ( $slug === $open_slug ? ' open' : '' ) . '><summary>' . esc_html( $form[0] ) . '</summary>';
			$form_id = isset( $ids[ $slug ] ) ? absint( $ids[ $slug ] ) : 0;
			if ( $form_id && shortcode_exists( 'contact-form-7' ) ) {
				echo '<div class="bm-form-location--active">';
				echo do_shortcode( '[contact-form-7 id="' . $form_id . '" title="' . esc_attr( $form[1] ) . '"]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				echo '</div>';
			} else {
				echo '<p>' . esc_html__( 'Activate Contact Form 7 and run the Complete Demo Site installer to connect this form.', 'bm-core' ) . '</p>';
			}
			echo '</details>';
		}
		echo '</div>';
		return (string) ob_get_clean();
	}

	public static function media_gallery(): string {
		$media_map = (array) get_option( 'bm_core_demo_media_ids', array() );
		$media_ids = array_values( array_filter( array_map( 'absint', array_filter( $media_map, static fn( $key ): bool => ! str_starts_with( (string) $key, 'thinkers360-' ), ARRAY_FILTER_USE_KEY ) ) ) );
		if ( ! $media_ids ) { return current_user_can( 'upload_files' ) ? '<p>' . esc_html__( 'Run the complete demo installer to populate the approved media gallery.', 'bm-core' ) . '</p>' : ''; }
		ob_start();
		echo '<div class="bm-media-gallery">';
		foreach ( $media_ids as $index => $attachment_id ) {
			$full = wp_get_attachment_image_url( $attachment_id, 'full' );
			if ( ! $full ) { continue; }
			echo '<figure class="bm-media-gallery__item bm-media-gallery__item--' . esc_attr( (string) ( ( $index % 5 ) + 1 ) ) . '"><a href="' . esc_url( $full ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( sprintf( __( 'Open photograph %d at full size', 'bm-core' ), $index + 1 ) ) . '">';
			echo wp_get_attachment_image( $attachment_id, 'large', false, array( 'loading' => $index < 2 ? 'eager' : 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			echo '</a>';
			$caption = wp_get_attachment_caption( $attachment_id );
			if ( $caption ) { echo '<figcaption>' . esc_html( $caption ) . '</figcaption>'; }
			echo '</figure>';
		}
		echo '</div>';
		return (string) ob_get_clean();
	}
}
