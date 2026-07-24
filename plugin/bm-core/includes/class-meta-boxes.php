<?php
/**
 * Native metadata schemas and secure save handlers.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Meta_Boxes {
	public static function register_hooks(): void {
		add_action( 'add_meta_boxes', array( self::class, 'add' ) );
		add_action( 'save_post', array( self::class, 'save' ) );
		add_action( 'init', array( self::class, 'register_meta' ) );
	}

	public static function schema(): array {
		$common = array(
			'_bm_verification_status' => array( 'label' => __( 'Verification status', 'bm-core' ), 'type' => 'select', 'options' => array( 'placeholder' => __( 'Placeholder', 'bm-core' ), 'approval_required' => __( 'Approval required', 'bm-core' ), 'verified' => __( 'Verified', 'bm-core' ) ), 'default' => 'approval_required' ),
			'_bm_verification_source_url' => array( 'label' => __( 'Verification source URL', 'bm-core' ), 'type' => 'url' ),
			'_bm_internal_source_note' => array( 'label' => __( 'Internal source note', 'bm-core' ), 'type' => 'textarea', 'private' => true ),
			'_bm_display_order' => array( 'label' => __( 'Display order', 'bm-core' ), 'type' => 'number', 'default' => 0 ),
			'_bm_featured' => array( 'label' => __( 'Featured item', 'bm-core' ), 'type' => 'checkbox', 'default' => 0 ),
		);

		return array(
			'bm_service' => $common + array(
				'_bm_summary' => array( 'label' => __( 'Short summary', 'bm-core' ), 'type' => 'textarea' ),
				'_bm_outcomes' => array( 'label' => __( 'Outcomes (one per line)', 'bm-core' ), 'type' => 'textarea' ),
				'_bm_delivery_formats' => array( 'label' => __( 'Delivery formats', 'bm-core' ), 'type' => 'text' ),
				'_bm_duration' => array( 'label' => __( 'Typical duration', 'bm-core' ), 'type' => 'text' ),
				'_bm_icon' => array( 'label' => __( 'Icon slug', 'bm-core' ), 'type' => 'text' ),
				'_bm_cta_label' => array( 'label' => __( 'CTA label', 'bm-core' ), 'type' => 'text' ),
				'_bm_cta_url' => array( 'label' => __( 'CTA URL', 'bm-core' ), 'type' => 'url' ),
			),
			'bm_book' => $common + array(
				'_bm_publication_year' => array( 'label' => __( 'Publication year', 'bm-core' ), 'type' => 'number' ),
				'_bm_key_themes' => array( 'label' => __( 'Key themes', 'bm-core' ), 'type' => 'textarea' ),
				'_bm_target_audience' => array( 'label' => __( 'Target audience', 'bm-core' ), 'type' => 'textarea' ),
				'_bm_learning_outcomes' => array( 'label' => __( 'Learning outcomes', 'bm-core' ), 'type' => 'textarea' ),
				'_bm_isbn' => array( 'label' => __( 'ISBN', 'bm-core' ), 'type' => 'text' ),
				'_bm_publisher' => array( 'label' => __( 'Publisher', 'bm-core' ), 'type' => 'text' ),
				'_bm_purchase_url' => array( 'label' => __( 'Primary purchase URL', 'bm-core' ), 'type' => 'url' ),
				'_bm_secondary_purchase_url' => array( 'label' => __( 'Secondary purchase URL', 'bm-core' ), 'type' => 'url' ),
			),
			'bm_speaking_topic' => $common + array(
				'_bm_audience' => array( 'label' => __( 'Audience', 'bm-core' ), 'type' => 'text' ),
				'_bm_takeaways' => array( 'label' => __( 'Key takeaways (one per line)', 'bm-core' ), 'type' => 'textarea' ),
				'_bm_duration' => array( 'label' => __( 'Suggested duration', 'bm-core' ), 'type' => 'text' ),
				'_bm_delivery_mode' => array( 'label' => __( 'Delivery mode', 'bm-core' ), 'type' => 'text' ),
				'_bm_cta_url' => array( 'label' => __( 'Booking URL', 'bm-core' ), 'type' => 'url' ),
			),
			'bm_testimonial' => $common + array(
				'_bm_person_name' => array( 'label' => __( 'Person name', 'bm-core' ), 'type' => 'text' ),
				'_bm_job_title' => array( 'label' => __( 'Job title', 'bm-core' ), 'type' => 'text' ),
				'_bm_organisation_name' => array( 'label' => __( 'Organisation', 'bm-core' ), 'type' => 'text' ),
				'_bm_source_url' => array( 'label' => __( 'Source URL', 'bm-core' ), 'type' => 'url' ),
				'_bm_consent_status' => array( 'label' => __( 'Consent status', 'bm-core' ), 'type' => 'select', 'options' => array( 'not_confirmed' => __( 'Not confirmed', 'bm-core' ), 'confirmed' => __( 'Confirmed', 'bm-core' ) ), 'default' => 'not_confirmed' ),
			),
			'bm_organisation' => $common + array(
				'_bm_website' => array( 'label' => __( 'Website', 'bm-core' ), 'type' => 'url' ),
				'_bm_relationship_type' => array( 'label' => __( 'Relationship type', 'bm-core' ), 'type' => 'text' ),
				'_bm_logo_approval_status' => array( 'label' => __( 'Logo approval', 'bm-core' ), 'type' => 'select', 'options' => array( 'not_confirmed' => __( 'Not confirmed', 'bm-core' ), 'confirmed' => __( 'Confirmed', 'bm-core' ) ), 'default' => 'not_confirmed' ),
			),
			'bm_recognition' => $common + array(
				'_bm_issuing_body' => array( 'label' => __( 'Issuing body', 'bm-core' ), 'type' => 'text' ),
				'_bm_year' => array( 'label' => __( 'Year', 'bm-core' ), 'type' => 'number' ),
				'_bm_category' => array( 'label' => __( 'Category', 'bm-core' ), 'type' => 'text' ),
			),
			'bm_media' => $common + array(
				'_bm_outlet' => array( 'label' => __( 'Outlet', 'bm-core' ), 'type' => 'text' ),
				'_bm_media_date' => array( 'label' => __( 'Publication/event date', 'bm-core' ), 'type' => 'date' ),
				'_bm_source_url' => array( 'label' => __( 'Source URL', 'bm-core' ), 'type' => 'url' ),
				'_bm_embed_url' => array( 'label' => __( 'Embed URL', 'bm-core' ), 'type' => 'url' ),
			),
		);
	}

	public static function register_meta(): void {
		foreach ( self::schema() as $post_type => $fields ) {
			foreach ( $fields as $key => $field ) {
				register_post_meta( $post_type, $key, array( 'single' => true, 'type' => 'number' === $field['type'] || 'checkbox' === $field['type'] ? 'integer' : 'string', 'show_in_rest' => empty( $field['private'] ), 'sanitize_callback' => static fn( $value ) => self::sanitize( $value, $field ), 'auth_callback' => static fn() => current_user_can( 'edit_posts' ) ) );
			}
		}
	}

	public static function add(): void {
		foreach ( array_keys( self::schema() ) as $post_type ) {
			add_meta_box( 'bm_core_details', __( 'BM Content Details and Verification', 'bm-core' ), array( self::class, 'render' ), $post_type, 'normal', 'high' );
		}
	}

	public static function render( \WP_Post $post ): void {
		$fields = self::schema()[ $post->post_type ] ?? array();
		wp_nonce_field( 'bm_core_save_meta', 'bm_core_meta_nonce' );
		echo '<div class="bm-core-fields"><p class="description">' . esc_html__( 'Claims, logos, and endorsements stay out of production proof sections until marked Verified and separately approved.', 'bm-core' ) . '</p>';
		foreach ( $fields as $key => $field ) {
			$value = get_post_meta( $post->ID, $key, true );
			if ( '' === $value && isset( $field['default'] ) ) { $value = $field['default']; }
			echo '<div class="bm-core-field"><label for="' . esc_attr( $key ) . '"><strong>' . esc_html( $field['label'] ) . '</strong></label>';
			self::field( $key, $field, $value );
			echo '</div>';
		}
		echo '</div>';
	}

	private static function field( string $key, array $field, $value ): void {
		if ( 'textarea' === $field['type'] ) { printf( '<textarea class="widefat" rows="4" id="%1$s" name="%1$s">%2$s</textarea>', esc_attr( $key ), esc_textarea( (string) $value ) ); return; }
		if ( 'select' === $field['type'] ) { echo '<select id="' . esc_attr( $key ) . '" name="' . esc_attr( $key ) . '">'; foreach ( $field['options'] as $option => $label ) { printf( '<option value="%1$s"%2$s>%3$s</option>', esc_attr( $option ), selected( $value, $option, false ), esc_html( $label ) ); } echo '</select>'; return; }
		if ( 'checkbox' === $field['type'] ) { printf( '<input type="hidden" name="%1$s" value="0"><input id="%1$s" name="%1$s" type="checkbox" value="1"%2$s>', esc_attr( $key ), checked( $value, 1, false ) ); return; }
		printf( '<input class="widefat" id="%1$s" name="%1$s" type="%2$s" value="%3$s">', esc_attr( $key ), esc_attr( $field['type'] ), esc_attr( (string) $value ) );
	}

	public static function save( int $post_id ): void {
		$post_type = get_post_type( $post_id );
		$schema = self::schema();
		if ( ! isset( $schema[ $post_type ] ) || ! isset( $_POST['bm_core_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bm_core_meta_nonce'] ) ), 'bm_core_save_meta' ) || ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) { return; }
		foreach ( $schema[ $post_type ] as $key => $field ) {
			if ( ! array_key_exists( $key, $_POST ) ) { continue; }
			$value = self::sanitize( wp_unslash( $_POST[ $key ] ), $field );
			if ( '' === $value && empty( $field['default'] ) ) { delete_post_meta( $post_id, $key ); } else { update_post_meta( $post_id, $key, $value ); }
		}
	}

	private static function sanitize( $value, array $field ) {
		if ( 'url' === $field['type'] ) { return esc_url_raw( (string) $value ); }
		if ( 'number' === $field['type'] || 'checkbox' === $field['type'] ) { return absint( $value ); }
		if ( 'textarea' === $field['type'] ) { return sanitize_textarea_field( (string) $value ); }
		if ( 'select' === $field['type'] ) { $value = sanitize_key( (string) $value ); return isset( $field['options'][ $value ] ) ? $value : ( $field['default'] ?? '' ); }
		return sanitize_text_field( (string) $value );
	}
}
