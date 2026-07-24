<?php
/**
 * Presentation settings in the WordPress Customizer.
 *
 * @package BensonMukandiwa
 */

namespace BensonMukandiwa\Theme;

use WP_Customize_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme settings.
 *
 * @param WP_Customize_Manager $wp_customize Customizer instance.
 */
function customize_register( WP_Customize_Manager $wp_customize ): void {
	$wp_customize->add_section(
		'bm_header_options',
		array(
			'title'       => esc_html__( 'Header and Calls to Action', 'benson-mukandiwa' ),
			'description' => esc_html__( 'Contact details belong to the companion plugin settings. These controls affect presentation only.', 'benson-mukandiwa' ),
			'priority'    => 35,
		)
	);

	$settings = array(
		'bm_show_utility_bar' => array(
			'default'  => false,
			'sanitize' => 'rest_sanitize_boolean',
			'label'    => esc_html__( 'Show utility bar', 'benson-mukandiwa' ),
			'type'     => 'checkbox',
		),
		'bm_utility_text' => array(
			'default'  => esc_html__( 'Global leadership and experience enhancement', 'benson-mukandiwa' ),
			'sanitize' => 'sanitize_text_field',
			'label'    => esc_html__( 'Utility bar text', 'benson-mukandiwa' ),
			'type'     => 'text',
		),
		'bm_header_cta_label' => array(
			'default'  => esc_html__( 'Book Benson', 'benson-mukandiwa' ),
			'sanitize' => 'sanitize_text_field',
			'label'    => esc_html__( 'Header CTA label', 'benson-mukandiwa' ),
			'type'     => 'text',
		),
		'bm_header_cta_url' => array(
			'default'  => '',
			'sanitize' => 'esc_url_raw',
			'label'    => esc_html__( 'Header CTA URL', 'benson-mukandiwa' ),
			'type'     => 'url',
		),
		'bm_sticky_header' => array(
			'default'  => true,
			'sanitize' => 'rest_sanitize_boolean',
			'label'    => esc_html__( 'Use sticky header', 'benson-mukandiwa' ),
			'type'     => 'checkbox',
		),
		'bm_show_back_to_top' => array(
			'default'  => true,
			'sanitize' => 'rest_sanitize_boolean',
			'label'    => esc_html__( 'Show back-to-top link', 'benson-mukandiwa' ),
			'type'     => 'checkbox',
		),
	);

	foreach ( $settings as $id => $setting ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $setting['default'],
				'sanitize_callback' => $setting['sanitize'],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $setting['label'],
				'section' => 'bm_header_options',
				'type'    => $setting['type'],
			)
		);
	}
}
add_action( 'customize_register', __NAMESPACE__ . '\\customize_register' );
