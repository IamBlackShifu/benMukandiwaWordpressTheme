<?php
/**
 * Optional dependency guidance.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Dependencies {
	public static function register_hooks(): void {
		add_action( 'admin_notices', array( self::class, 'notices' ) );
	}

	public static function notices(): void {
		if ( ! current_user_can( 'activate_plugins' ) || get_user_meta( get_current_user_id(), 'bm_core_hide_dependency_notice', true ) ) { return; }
		$missing = array();
		if ( ! did_action( 'elementor/loaded' ) ) { $missing[] = __( 'Elementor Free (visual templates and BM widgets)', 'bm-core' ); }
		if ( ! defined( 'WPCF7_VERSION' ) ) { $missing[] = __( 'Contact Form 7 (booking and enquiry forms)', 'bm-core' ); }
		if ( ! $missing ) { return; }
		echo '<div class="notice notice-info"><p><strong>' . esc_html__( 'BM Core is active.', 'bm-core' ) . '</strong> ' . esc_html__( 'The site remains functional, but these optional/recommended integrations are unavailable:', 'bm-core' ) . ' ' . esc_html( implode( '; ', $missing ) ) . '.</p></div>';
	}
}
