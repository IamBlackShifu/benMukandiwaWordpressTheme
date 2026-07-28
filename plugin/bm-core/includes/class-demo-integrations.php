<?php
/** Complete demo integration imports. @package BensonMukandiwaCore */
namespace BensonMukandiwa\Core;
if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Demo_Integrations {
	public static function media( array $content_ids, int $batch_size = 3 ): int {
		require_once ABSPATH . 'wp-admin/includes/image.php';
		$map = array(
			'home' => 'benson-mukandiwa-executive-portrait-hero', 'about' => 'benson-mukandiwa-executive-portrait-hero',
			'speaking' => 'benson-mukandiwa-speaking-outdoor-feature', 'consulting' => 'benson-mukandiwa-presenting-workshop',
			'services' => 'benson-mukandiwa-facilitating-workshop', 'media' => 'benson-mukandiwa-seamless-africa-panel',
			'contact' => 'benson-mukandiwa-executive-portrait-hero', 'booking' => 'benson-mukandiwa-speaking-outdoor-feature',
			'outstanding_customer_service_strategist' => 'benson-mukandiwa-corporate-recognition-event',
			'leadership_customer_engagement' => 'benson-mukandiwa-speaking-outdoor-feature',
			'matrix_customer_centricity' => 'benson-mukandiwa-presenting-workshop',
			'arise_shine' => 'benson-mukandiwa-outdoor-speech',
			'cx_africa_awards' => 'benson-mukandiwa-gulf-cx-awards-portrait',
			'cem_africa_johannesburg' => 'benson-mukandiwa-seamless-africa-panel',
			'mining_sector_growth' => 'benson-mukandiwa-training-session',
			'megafest_accolades' => 'benson-mukandiwa-corporate-recognition-event',
			'bulawayo_customer_service' => 'benson-mukandiwa-training-session',
			'impact_stories_global_recognition' => 'benson-mukandiwa-gulf-cx-awards-portrait',
			'maz_leadership_profile' => 'benson-mukandiwa-conference-panel',
		);
		$alts = array(
			'benson-mukandiwa-executive-portrait-hero' => 'Benson Mukandiwa in a formal executive portrait',
			'benson-mukandiwa-speaking-outdoor-feature' => 'Benson Mukandiwa delivering an outdoor speech',
			'benson-mukandiwa-presenting-workshop' => 'Benson Mukandiwa presenting beside a laptop and flip chart',
			'benson-mukandiwa-facilitating-workshop' => 'Benson Mukandiwa facilitating a workshop with seated participants',
			'benson-mukandiwa-training-session' => 'Benson Mukandiwa addressing participants during a training session',
			'benson-mukandiwa-conference-panel' => 'Benson Mukandiwa participating in a professional conference panel',
			'benson-mukandiwa-conference-collage' => 'Benson Mukandiwa speaking during a professional conference',
			'benson-mukandiwa-corporate-recognition-event' => 'Benson Mukandiwa presenting a framed recognition at a corporate event',
			'benson-mukandiwa-outdoor-speech' => 'Benson Mukandiwa speaking at an outdoor professional event',
			'benson-mukandiwa-seamless-africa-panel' => 'Benson Mukandiwa speaking on a Seamless Africa panel',
			'benson-mukandiwa-gulf-cx-awards-portrait' => 'Benson Mukandiwa at the Gulf Customer Experience Awards',
			'benson-mukandiwa-social-share' => 'Benson Mukandiwa speaking at an outdoor event',
			'benson-mukandiwa-workshop-speaker-portrait' => 'Benson Mukandiwa speaking during a professional workshop',
			'thinkers360-culture-top-50' => 'Thinkers360 Top 50 Thought Leader badge for Culture',
			'thinkers360-customer-experience-top-25' => 'Thinkers360 Top 25 Thought Leader badge for Customer Experience',
			'thinkers360-customer-loyalty-top-10' => 'Thinkers360 Top 10 Thought Leader badge for Customer Loyalty',
			'thinkers360-open-source-top-25' => 'Thinkers360 Top 25 Thought Leader badge for Open Source',
			'thinkers360-top-voice-2023' => 'Thinkers360 Top Voice 2023 badge',
		);
		$attachments = array(); $created = 0;
		foreach ( glob( BM_CORE_DIR . 'demo/media/*.jpg' ) ?: array() as $source ) {
			$key = basename( $source, '.jpg' );
			$found = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_bm_demo_media_key', 'meta_value' => $key, 'fields' => 'ids', 'posts_per_page' => 1 ) );
			if ( $found ) { $attachments[ $key ] = (int) $found[0]; continue; }
			$upload = wp_upload_bits( basename( $source ), null, file_get_contents( $source ) );
			if ( ! empty( $upload['error'] ) ) { continue; }
			$attachment_id = wp_insert_attachment( array( 'post_mime_type' => 'image/jpeg', 'post_title' => ucwords( str_replace( '-', ' ', $key ) ), 'post_status' => 'inherit' ), $upload['file'] );
			if ( is_wp_error( $attachment_id ) ) { continue; }
			wp_update_attachment_metadata( $attachment_id, wp_generate_attachment_metadata( $attachment_id, $upload['file'] ) );
			update_post_meta( $attachment_id, '_bm_demo_media_key', $key ); update_post_meta( $attachment_id, '_wp_attachment_image_alt', $alts[ $key ] ?? '' );
			$attachments[ $key ] = $attachment_id; ++$created;
			if ( $created >= $batch_size ) { break; }
		}
		foreach ( $map as $content_key => $media_key ) { if ( isset( $content_ids[ $content_key ], $attachments[ $media_key ] ) ) { set_post_thumbnail( $content_ids[ $content_key ], $attachments[ $media_key ] ); } }
		foreach ( $content_ids as $content_id ) {
			$image_key = (string) get_post_meta( $content_id, '_bm_demo_image_key', true );
			if ( $image_key && isset( $attachments[ $image_key ] ) ) { set_post_thumbnail( $content_id, $attachments[ $image_key ] ); }
		}
		update_option( 'bm_core_demo_media_ids', $attachments, false );
		return $created;
	}

	public static function media_progress(): array {
		$total = count( glob( BM_CORE_DIR . 'demo/media/*.jpg' ) ?: array() );
		$imported = get_posts( array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_bm_demo_media_key', 'fields' => 'ids', 'posts_per_page' => -1 ) );
		return array( 'complete' => min( $total, count( $imported ) ), 'total' => $total );
	}

	public static function elementor(): int {
		if ( ! did_action( 'elementor/loaded' ) ) { return 0; }
		$created = 0;
		foreach ( glob( BM_CORE_DIR . 'demo/elementor/*.json' ) ?: array() as $file ) {
			if ( 'templates-manifest.json' === basename( $file ) ) { continue; }
			$key = basename( $file ); $data = json_decode( file_get_contents( $file ), true );
			if ( ! is_array( $data ) || empty( $data['content'] ) ) { continue; }
			$found = get_posts( array( 'post_type' => 'elementor_library', 'post_status' => 'any', 'meta_key' => '_bm_demo_elementor_file', 'meta_value' => $key, 'fields' => 'ids', 'posts_per_page' => 1 ) );
			if ( $found ) {
				$post_id = (int) $found[0];
				wp_update_post( array( 'ID' => $post_id, 'post_title' => sanitize_text_field( $data['title'] ?? $key ) ) );
			} else {
				$post_id = wp_insert_post( array( 'post_type' => 'elementor_library', 'post_status' => 'publish', 'post_title' => sanitize_text_field( $data['title'] ?? $key ) ), true );
				if ( is_wp_error( $post_id ) ) { continue; }
				++$created;
			}
			update_post_meta( $post_id, '_bm_demo_elementor_file', $key ); update_post_meta( $post_id, '_elementor_edit_mode', 'builder' ); update_post_meta( $post_id, '_elementor_template_type', sanitize_key( $data['type'] ?? 'page' ) ); update_post_meta( $post_id, '_elementor_data', wp_slash( wp_json_encode( $data['content'] ) ) ); update_post_meta( $post_id, '_elementor_page_settings', $data['page_settings'] ?? array() );
			wp_set_object_terms( $post_id, sanitize_key( $data['type'] ?? 'page' ), 'elementor_library_type' );
		}
		return $created;
	}

	public static function forms(): int {
		if ( ! class_exists( '\\WPCF7_ContactForm' ) ) { return 0; }
		$manifest = json_decode( file_get_contents( BM_CORE_DIR . 'demo/contact-form-7/forms-manifest.json' ), true ); $created = 0; $ids = array();
		foreach ( $manifest['forms'] ?? array() as $entry ) {
			$existing = get_posts( array( 'post_type' => 'wpcf7_contact_form', 'post_status' => 'any', 's' => $entry['title'], 'fields' => 'ids', 'posts_per_page' => 20 ) );
			$form_id = 0; foreach ( $existing as $candidate ) { if ( get_the_title( $candidate ) === $entry['title'] ) { $form_id = (int) $candidate; break; } }
			$raw = file_get_contents( BM_CORE_DIR . 'demo/contact-form-7/' . basename( $entry['file'] ) ); $parts = self::form_parts( $raw ); if ( ! $parts ) { continue; }
			$form = $form_id ? \WPCF7_ContactForm::get_instance( $form_id ) : \WPCF7_ContactForm::get_template( array( 'title' => $entry['title'] ) );
			if ( ! $form instanceof \WPCF7_ContactForm ) { continue; }
			$form->set_title( $entry['title'] ); $properties = $form->get_properties();
			$properties['form'] = $parts['form']; $properties['mail'] = self::mail( $parts['mail'], true ); $properties['mail_2'] = self::mail( $parts['mail_2'], true ); $properties['messages'] = array_merge( $properties['messages'] ?? array(), self::messages( $parts['messages'] ) ); $form->set_properties( $properties ); $form->save();
			$saved_form_id = (int) $form->id(); if ( $saved_form_id ) { update_post_meta( $saved_form_id, '_bm_demo_form_slug', $entry['slug'] ); $ids[ $entry['slug'] ] = $saved_form_id; if ( ! $form_id ) { ++$created; } }
		}
		update_option( 'bm_core_form_ids', $ids, false ); return $created;
	}

	private static function form_parts( string $raw ): array {
		$pattern = '/FORM\R-+\R(.*?)\R\RMAIL\R-+\R(.*?)\R\RMAIL \(2\)\R-+\R(.*?)\R\RMESSAGES\R-+\R(.*)$/s';
		return preg_match( $pattern, $raw, $matches ) ? array( 'form' => trim( $matches[1] ), 'mail' => trim( $matches[2] ), 'mail_2' => trim( $matches[3] ), 'messages' => trim( $matches[4] ) ) : array();
	}
	private static function mail( string $raw, bool $active ): array {
		$get = static function ( string $label ) use ( $raw ): string { return preg_match( '/^' . preg_quote( $label, '/' ) . ':\s*(.*)$/mi', $raw, $m ) ? trim( $m[1] ) : ''; };
		$body = preg_match( '/Message body:\R(.*)$/si', $raw, $m ) ? trim( $m[1] ) : '';
		$headers = preg_match( '/Additional headers:\R(.*?)(?:\RMessage body:)/si', $raw, $m ) ? trim( $m[1] ) : '';
		return array( 'active' => $active, 'subject' => $get( 'Subject' ), 'sender' => $get( 'From' ), 'recipient' => $get( 'To' ), 'body' => $body, 'additional_headers' => $headers, 'attachments' => '', 'use_html' => false, 'exclude_blank' => false );
	}
	private static function messages( string $raw ): array {
		$labels = array( 'Sender\'s message was sent successfully' => 'mail_sent_ok', 'Sender\'s message failed to send' => 'mail_sent_ng', 'Validation errors occurred' => 'validation_error', 'Spam detected' => 'spam', 'Terms and conditions' => 'accept_terms' ); $messages = array();
		foreach ( preg_split( '/\R/', $raw ) as $line ) { foreach ( $labels as $label => $key ) { if ( str_starts_with( $line, $label . ':' ) ) { $messages[ $key ] = trim( substr( $line, strlen( $label ) + 1 ) ); } } }
		return $messages;
	}
}
