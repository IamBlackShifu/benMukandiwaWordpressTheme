<?php
/**
 * Elementor Free integration.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Elementor {
	public static function register_hooks(): void {
		add_action( 'elementor/elements/categories_registered', array( self::class, 'category' ) );
		add_action( 'elementor/widgets/register', array( self::class, 'widgets' ) );
		add_action( 'elementor/frontend/after_register_styles', array( self::class, 'styles' ) );
	}

	public static function category( $elements_manager ): void {
		$elements_manager->add_category( 'benson-mukandiwa', array( 'title' => __( 'Benson Mukandiwa', 'bm-core' ), 'icon' => 'fa fa-plug' ) );
	}

	public static function styles(): void {
		wp_register_style( 'bm-core-public', BM_CORE_URL . 'assets/css/public.css', array(), BM_CORE_VERSION );
		wp_register_style( 'bm-core-forms', BM_CORE_URL . 'assets/css/forms.css', array( 'bm-core-public' ), BM_CORE_VERSION );
	}

	public static function widgets( $widgets_manager ): void {
		if ( ! class_exists( '\\Elementor\\Widget_Base' ) ) { return; }
		$files = array( 'class-widget-section-heading.php', 'class-widget-content-grid.php', 'class-widget-authority-stats.php', 'class-widget-cta.php', 'class-widget-contact-form.php', 'class-widget-profile-hero.php' );
		foreach ( $files as $file ) { require_once BM_CORE_DIR . 'includes/elementor/' . $file; }
		$widgets_manager->register( new Elementor\Widget_Section_Heading() );
		$widgets_manager->register( new Elementor\Widget_Content_Grid() );
		$widgets_manager->register( new Elementor\Widget_Authority_Stats() );
		$widgets_manager->register( new Elementor\Widget_CTA() );
		$widgets_manager->register( new Elementor\Widget_Contact_Form() );
		$widgets_manager->register( new Elementor\Widget_Profile_Hero() );
	}
}
