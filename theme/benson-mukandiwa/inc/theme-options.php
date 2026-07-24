<?php
/** Consolidated theme presentation options. @package BensonMukandiwa */
namespace BensonMukandiwa\Theme;
if ( ! defined( 'ABSPATH' ) ) { exit; }

function theme_option_schema(): array {
	return array(
		'bm_show_utility_bar' => array( 'label' => __( 'Show utility bar', 'benson-mukandiwa' ), 'type' => 'checkbox', 'default' => true, 'section' => 'header' ),
		'bm_utility_text' => array( 'label' => __( 'Utility bar text', 'benson-mukandiwa' ), 'type' => 'text', 'default' => __( 'Global leadership and experience enhancement', 'benson-mukandiwa' ), 'section' => 'header' ),
		'bm_show_utility_contacts' => array( 'label' => __( 'Show utility bar email and phone', 'benson-mukandiwa' ), 'type' => 'checkbox', 'default' => true, 'section' => 'header' ),
		'bm_utility_email' => array( 'label' => __( 'Utility bar email', 'benson-mukandiwa' ), 'type' => 'email', 'default' => 'info@bensonmukandiwa.com', 'section' => 'header' ),
		'bm_utility_phone' => array( 'label' => __( 'Utility bar phone', 'benson-mukandiwa' ), 'type' => 'text', 'default' => '+263 71 319 7100', 'section' => 'header' ),
		'bm_show_utility_social' => array( 'label' => __( 'Show utility bar social icons', 'benson-mukandiwa' ), 'type' => 'checkbox', 'default' => true, 'section' => 'header' ),
		'bm_social_linkedin' => array( 'label' => __( 'LinkedIn URL', 'benson-mukandiwa' ), 'type' => 'url', 'default' => '', 'section' => 'social' ),
		'bm_social_facebook' => array( 'label' => __( 'Facebook URL', 'benson-mukandiwa' ), 'type' => 'url', 'default' => '', 'section' => 'social' ),
		'bm_social_instagram' => array( 'label' => __( 'Instagram URL', 'benson-mukandiwa' ), 'type' => 'url', 'default' => '', 'section' => 'social' ),
		'bm_social_youtube' => array( 'label' => __( 'YouTube URL', 'benson-mukandiwa' ), 'type' => 'url', 'default' => '', 'section' => 'social' ),
		'bm_social_x' => array( 'label' => __( 'X URL', 'benson-mukandiwa' ), 'type' => 'url', 'default' => '', 'section' => 'social' ),
		'bm_header_cta_label' => array( 'label' => __( 'Header CTA label', 'benson-mukandiwa' ), 'type' => 'text', 'default' => __( 'Book Benson', 'benson-mukandiwa' ), 'section' => 'header' ),
		'bm_header_cta_url' => array( 'label' => __( 'Header CTA URL', 'benson-mukandiwa' ), 'type' => 'url', 'default' => '', 'section' => 'header' ),
		'bm_sticky_header' => array( 'label' => __( 'Use sticky header', 'benson-mukandiwa' ), 'type' => 'checkbox', 'default' => true, 'section' => 'header' ),
		'bm_show_back_to_top' => array( 'label' => __( 'Show back-to-top link', 'benson-mukandiwa' ), 'type' => 'checkbox', 'default' => true, 'section' => 'header' ),
		'bm_hero_eyebrow' => array( 'label' => __( 'Home hero eyebrow', 'benson-mukandiwa' ), 'type' => 'text', 'default' => __( 'Customer Experience · Leadership · Strategy', 'benson-mukandiwa' ), 'section' => 'hero' ),
		'bm_hero_heading' => array( 'label' => __( 'Home hero heading', 'benson-mukandiwa' ), 'type' => 'textarea', 'default' => __( 'Transforming Customer Experience Through Global Leadership', 'benson-mukandiwa' ), 'section' => 'hero' ),
		'bm_hero_description' => array( 'label' => __( 'Home hero description', 'benson-mukandiwa' ), 'type' => 'textarea', 'default' => __( 'Connect leadership, culture, people, and customer experience around meaningful action.', 'benson-mukandiwa' ), 'section' => 'hero' ),
		'bm_navy_color' => array( 'label' => __( 'Primary navy', 'benson-mukandiwa' ), 'type' => 'color', 'default' => '#0B1F3A', 'section' => 'colours' ),
		'bm_gold_color' => array( 'label' => __( 'Accent gold', 'benson-mukandiwa' ), 'type' => 'color', 'default' => '#C9A227', 'section' => 'colours' ),
	);
}
function theme_options_menu(): void { add_theme_page( __( 'BM Theme Options', 'benson-mukandiwa' ), __( 'Theme Options', 'benson-mukandiwa' ), 'edit_theme_options', 'bm-theme-options', __NAMESPACE__ . '\\theme_options_page' ); }
add_action( 'admin_menu', __NAMESPACE__ . '\\theme_options_menu' );
function register_theme_options(): void {
	register_setting( 'bm_theme_options', 'bm_theme_options', array( 'type' => 'array', 'sanitize_callback' => __NAMESPACE__ . '\\sanitize_theme_options', 'default' => array() ) );
	foreach ( array( 'header' => __( 'Header and navigation', 'benson-mukandiwa' ), 'social' => __( 'Utility bar social links', 'benson-mukandiwa' ), 'hero' => __( 'Home hero', 'benson-mukandiwa' ), 'colours' => __( 'Brand colours', 'benson-mukandiwa' ) ) as $id => $title ) { add_settings_section( 'bm_theme_' . $id, $title, '__return_false', 'bm-theme-options' ); }
	foreach ( theme_option_schema() as $key => $field ) { add_settings_field( $key, $field['label'], __NAMESPACE__ . '\\render_theme_option', 'bm-theme-options', 'bm_theme_' . $field['section'], array( 'key' => $key, 'field' => $field ) ); }
}
add_action( 'admin_init', __NAMESPACE__ . '\\register_theme_options' );
function sanitize_theme_options( $input ): array {
	$input = is_array( $input ) ? $input : array(); $clean = array();
	foreach ( theme_option_schema() as $key => $field ) {
		$value = $input[ $key ] ?? '';
		if ( 'checkbox' === $field['type'] ) { $clean[ $key ] = empty( $value ) ? 0 : 1; }
		elseif ( 'url' === $field['type'] ) { $clean[ $key ] = esc_url_raw( (string) $value ); }
		elseif ( 'email' === $field['type'] ) { $clean[ $key ] = sanitize_email( (string) $value ); }
		elseif ( 'color' === $field['type'] ) { $clean[ $key ] = sanitize_hex_color( (string) $value ) ?: $field['default']; }
		elseif ( 'textarea' === $field['type'] ) { $clean[ $key ] = sanitize_textarea_field( (string) $value ); }
		else { $clean[ $key ] = sanitize_text_field( (string) $value ); }
		set_theme_mod( $key, $clean[ $key ] );
	}
	$site_settings = (array) get_option( 'bm_site_settings', array() );
	$site_settings['email'] = $clean['bm_utility_email'];
	$site_settings['phone'] = $clean['bm_utility_phone'];
	$site_settings['phone_secondary'] = '';
	foreach ( array( 'linkedin', 'facebook', 'instagram', 'youtube', 'x' ) as $network ) { $site_settings[ $network ] = $clean[ 'bm_social_' . $network ]; }
	update_option( 'bm_site_settings', $site_settings, false );
	return $clean;
}
function render_theme_option( array $args ): void {
	$key = $args['key']; $field = $args['field']; $options = get_option( 'bm_theme_options', array() ); $value = array_key_exists( $key, $options ) ? $options[ $key ] : get_theme_mod( $key, $field['default'] ); $name = 'bm_theme_options[' . $key . ']';
	if ( 'checkbox' === $field['type'] ) { printf( '<label><input type="checkbox" name="%1$s" value="1"%2$s> %3$s</label>', esc_attr( $name ), checked( $value, 1, false ), esc_html__( 'Enabled', 'benson-mukandiwa' ) ); return; }
	if ( 'textarea' === $field['type'] ) { printf( '<textarea class="large-text" rows="3" name="%1$s">%2$s</textarea>', esc_attr( $name ), esc_textarea( (string) $value ) ); return; }
	printf( '<input class="regular-text" type="%1$s" name="%2$s" value="%3$s">', esc_attr( $field['type'] ), esc_attr( $name ), esc_attr( (string) $value ) );
}
function theme_options_page(): void {
	if ( ! current_user_can( 'edit_theme_options' ) ) { return; }
	echo '<div class="wrap"><h1>' . esc_html__( 'Benson Mukandiwa Theme Options', 'benson-mukandiwa' ) . '</h1><p>' . esc_html__( 'Control the utility bar, social links, header, home hero and brand presentation here.', 'benson-mukandiwa' ) . '</p><form action="options.php" method="post">'; settings_fields( 'bm_theme_options' ); do_settings_sections( 'bm-theme-options' ); submit_button(); echo '</form><p><a href="' . esc_url( admin_url( 'customize.php' ) ) . '">' . esc_html__( 'Open logo and Site Identity settings', 'benson-mukandiwa' ) . '</a></p></div>';
}
function theme_option_css(): void { $navy = sanitize_hex_color( get_theme_mod( 'bm_navy_color', '#0B1F3A' ) ) ?: '#0B1F3A'; $gold = sanitize_hex_color( get_theme_mod( 'bm_gold_color', '#C9A227' ) ) ?: '#C9A227'; echo '<style id="bm-theme-options-css">:root{--bm-navy-900:' . esc_html( $navy ) . ';--bm-gold-500:' . esc_html( $gold ) . '}</style>'; }
add_action( 'wp_head', __NAMESPACE__ . '\\theme_option_css', 30 );
