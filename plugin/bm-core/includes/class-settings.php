<?php
/**
 * Operational site settings.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Settings {
	public static function register_hooks(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_init', array( self::class, 'register' ) );
		add_action( 'init', array( self::class, 'migrate_contact_defaults' ) );
	}

	public static function migrate_contact_defaults(): void {
		if ( get_option( 'bm_contact_defaults_1_0_4' ) ) { return; }
		$options = wp_parse_args( get_option( 'bm_site_settings', array() ), self::defaults() );
		if ( empty( $options['email'] ) || 'contact@bensonmukandiwa.com' === $options['email'] ) { $options['email'] = 'info@bensonmukandiwa.com'; }
		if ( empty( $options['phone'] ) || in_array( preg_replace( '/\s+/', '', $options['phone'] ), array( '+263774679071', '+263713197100' ), true ) ) { $options['phone'] = '+263 71 319 7100'; }
		if ( '+263774679071' === preg_replace( '/\s+/', '', $options['whatsapp'] ) ) { $options['whatsapp'] = '+263 71 319 7100'; }
		$options['phone_secondary'] = '';
		update_option( 'bm_site_settings', self::sanitize( $options ), false );
		$widgets = (array) get_option( 'widget_custom_html', array() );
		foreach ( $widgets as $widget_id => $widget ) {
			if ( ! is_array( $widget ) || 'Contact Benson' !== ( $widget['title'] ?? '' ) ) { continue; }
			$widgets[ $widget_id ]['content'] = '<p><a href="mailto:info@bensonmukandiwa.com">info@bensonmukandiwa.com</a><br><a href="tel:+263713197100">+263 71 319 7100</a></p>';
		}
		update_option( 'widget_custom_html', $widgets, false );
		set_theme_mod( 'bm_utility_email', 'info@bensonmukandiwa.com' );
		set_theme_mod( 'bm_utility_phone', '+263 71 319 7100' );
		update_option( 'bm_contact_defaults_1_0_4', 1, false );
	}

	public static function defaults(): array {
		return array( 'email' => '', 'phone' => '', 'phone_secondary' => '', 'whatsapp' => '', 'address' => '', 'hours' => '', 'linkedin' => '', 'facebook' => '', 'instagram' => '', 'youtube' => '', 'x' => '', 'scheduling_url' => '', 'booking_page_url' => '', 'person_name' => 'Benson Mukandiwa' );
	}

	public static function get( string $key, string $default = '' ): string {
		$options = wp_parse_args( get_option( 'bm_site_settings', array() ), self::defaults() );
		return isset( $options[ $key ] ) ? (string) $options[ $key ] : $default;
	}

	public static function menu(): void {
		add_options_page( __( 'BM Site Settings', 'bm-core' ), __( 'BM Site Settings', 'bm-core' ), 'manage_options', 'bm-site-settings', array( self::class, 'page' ) );
	}

	public static function register(): void {
		register_setting( 'bm_site_settings_group', 'bm_site_settings', array( 'type' => 'array', 'sanitize_callback' => array( self::class, 'sanitize' ), 'default' => self::defaults() ) );
		add_settings_section( 'bm_contact', __( 'Public identity and contact', 'bm-core' ), static function (): void { echo '<p>' . esc_html__( 'Enter approved public details only. Form notification recipients belong in Contact Form 7, not this option.', 'bm-core' ) . '</p>'; }, 'bm-site-settings' );
		foreach ( self::defaults() as $key => $default ) {
			$labels = array( 'email' => __( 'Public email', 'bm-core' ), 'phone' => __( 'Primary phone', 'bm-core' ), 'phone_secondary' => __( 'Secondary phone', 'bm-core' ), 'whatsapp' => __( 'WhatsApp', 'bm-core' ), 'address' => __( 'Address', 'bm-core' ), 'hours' => __( 'Business hours', 'bm-core' ), 'linkedin' => __( 'LinkedIn URL', 'bm-core' ), 'facebook' => __( 'Facebook URL', 'bm-core' ), 'instagram' => __( 'Instagram URL', 'bm-core' ), 'youtube' => __( 'YouTube URL', 'bm-core' ), 'x' => __( 'X URL', 'bm-core' ), 'scheduling_url' => __( 'External scheduling URL', 'bm-core' ), 'booking_page_url' => __( 'Booking hub URL', 'bm-core' ), 'person_name' => __( 'Public person name', 'bm-core' ) );
			add_settings_field( 'bm_' . $key, $labels[ $key ], array( self::class, 'field' ), 'bm-site-settings', 'bm_contact', array( 'key' => $key ) );
		}
	}

	public static function field( array $args ): void {
		$key = $args['key']; $value = self::get( $key );
		if ( 'address' === $key ) { printf( '<textarea class="large-text" rows="3" name="bm_site_settings[%1$s]">%2$s</textarea>', esc_attr( $key ), esc_textarea( $value ) ); return; }
		$type = 'email' === $key ? 'email' : ( str_contains( $key, 'url' ) || in_array( $key, array( 'linkedin', 'facebook', 'instagram', 'youtube', 'x' ), true ) ? 'url' : 'text' );
		printf( '<input class="regular-text" type="%1$s" name="bm_site_settings[%2$s]" value="%3$s">', esc_attr( $type ), esc_attr( $key ), esc_attr( $value ) );
	}

	public static function sanitize( $input ): array {
		$input = is_array( $input ) ? $input : array(); $clean = self::defaults();
		foreach ( $clean as $key => $default ) {
			$value = isset( $input[ $key ] ) ? wp_unslash( $input[ $key ] ) : $default;
			if ( 'email' === $key ) { $clean[ $key ] = sanitize_email( $value ); }
			elseif ( str_contains( $key, 'url' ) || in_array( $key, array( 'linkedin', 'facebook', 'instagram', 'youtube', 'x' ), true ) ) { $clean[ $key ] = esc_url_raw( $value ); }
			elseif ( 'address' === $key ) { $clean[ $key ] = sanitize_textarea_field( $value ); }
			else { $clean[ $key ] = sanitize_text_field( $value ); }
		}
		return $clean;
	}

	public static function page(): void {
		if ( ! current_user_can( 'manage_options' ) ) { return; }
		echo '<div class="wrap"><h1>' . esc_html__( 'BM Site Settings', 'bm-core' ) . '</h1><form method="post" action="options.php">';
		settings_fields( 'bm_site_settings_group' ); do_settings_sections( 'bm-site-settings' ); submit_button(); echo '</form></div>';
	}
}
