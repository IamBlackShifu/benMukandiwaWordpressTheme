<?php
/**
 * Plugin Name: BM Core
 * Plugin URI: https://infinitylinesofcode.com/
 * Description: Portable content, verification governance, shortcodes, schema, and Elementor integration for Benson Mukandiwa.
 * Version: 1.0.7
 * Requires at least: 6.7
 * Requires PHP: 8.1
 * Author: Infinity Lines of Code (Pvt) Ltd
 * Author URI: https://infinitylinesofcode.com/
 * License: GPL-2.0-or-later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: bm-core
 * Domain Path: /languages
 *
 * @package BensonMukandiwaCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BM_CORE_VERSION', '1.0.7' );
define( 'BM_CORE_FILE', __FILE__ );
define( 'BM_CORE_DIR', plugin_dir_path( __FILE__ ) );
define( 'BM_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once BM_CORE_DIR . 'includes/class-plugin.php';

register_activation_hook( __FILE__, array( 'BensonMukandiwa\Core\Plugin', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'BensonMukandiwa\Core\Plugin', 'deactivate' ) );

add_action(
	'plugins_loaded',
	static function (): void {
		BensonMukandiwa\Core\Plugin::instance()->boot();
	}
);
