<?php
/**
 * Plugin service container.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Plugin {
	private static ?Plugin $instance = null;
	private bool $booted = false;

	public static function instance(): Plugin {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
		return self::$instance;
	}

	public function boot(): void {
		if ( $this->booted ) {
			return;
		}
		$this->booted = true;

		load_plugin_textdomain( 'bm-core', false, dirname( plugin_basename( BM_CORE_FILE ) ) . '/languages' );

		$files = array(
			'class-post-types.php',
			'class-meta-boxes.php',
			'class-settings.php',
			'class-admin.php',
			'class-shortcodes.php',
			'class-schema.php',
			'class-dependencies.php',
			'class-elementor.php',
			'class-demo-importer.php',
			'class-demo-integrations.php',
		);

		foreach ( $files as $file ) {
			require_once BM_CORE_DIR . 'includes/' . $file;
		}

		Post_Types::register_hooks();
		Meta_Boxes::register_hooks();
		Settings::register_hooks();
		Admin::register_hooks();
		Shortcodes::register_hooks();
		Schema::register_hooks();
		Dependencies::register_hooks();
		Elementor::register_hooks();
		Demo_Importer::register_hooks();

		do_action( 'bm_core_loaded', $this );
	}

	public static function activate(): void {
		require_once BM_CORE_DIR . 'includes/class-post-types.php';
		Post_Types::register();
		Post_Types::register_taxonomies();
		flush_rewrite_rules();
	}

	public static function deactivate(): void {
		flush_rewrite_rules();
	}

	private function __construct() {}
}
