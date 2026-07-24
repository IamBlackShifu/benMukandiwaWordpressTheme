<?php
/**
 * Safe, repeatable demo-content setup.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Demo_Importer {
	private const PAGE_SLUG = 'bm-demo-import';
	private const ACTION    = 'bm_core_import_demo';
	private const RESET_ACTION = 'bm_core_reset_demo';

	public static function register_hooks(): void {
		add_action( 'admin_menu', array( self::class, 'menu' ) );
		add_action( 'admin_post_' . self::ACTION, array( self::class, 'handle' ) );
		add_action( 'admin_post_' . self::RESET_ACTION, array( self::class, 'handle_reset' ) );
	}

	public static function menu(): void {
		add_management_page( __( 'BM Demo Setup', 'bm-core' ), __( 'BM Demo Setup', 'bm-core' ), 'manage_options', self::PAGE_SLUG, array( self::class, 'render' ) );
	}

	public static function render(): void {
		if ( ! current_user_can( 'manage_options' ) ) { return; }
		$result = isset( $_GET['bm_demo_result'] ) ? sanitize_key( wp_unslash( $_GET['bm_demo_result'] ) ) : '';
		$count  = isset( $_GET['bm_demo_count'] ) ? absint( $_GET['bm_demo_count'] ) : 0;
		$errors = get_transient( 'bm_core_demo_errors_' . get_current_user_id() );
		delete_transient( 'bm_core_demo_errors_' . get_current_user_id() );
		$media_progress = Demo_Integrations::media_progress();
		?>
		<div class="wrap">
			<div class="bm-admin-brand"><img src="<?php echo esc_url( BM_CORE_URL . 'assets/images/icon-128x128.png' ); ?>" width="72" height="72" alt=""><div><p>BM Core</p><h1><?php esc_html_e( 'Benson Mukandiwa demo setup', 'bm-core' ); ?></h1></div></div>
			<?php if ( 'success' === $result ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sprintf( __( 'Demo setup completed. %d records were created; existing demo records were left in place.', 'bm-core' ), $count ) ); ?></p></div>
			<?php endif; ?>
			<?php if ( 'reset' === $result ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php echo esc_html( sprintf( __( 'BM demo reset completed. %d importer-owned records were removed. You can now install a clean copy.', 'bm-core' ), $count ) ); ?></p></div>
			<?php endif; ?>
			<?php if ( $errors ) : ?><div class="notice notice-error"><p><strong><?php esc_html_e( 'The installer recovered from an error:', 'bm-core' ); ?></strong></p><ul><?php foreach ( (array) $errors as $error ) : ?><li><code><?php echo esc_html( $error ); ?></code></li><?php endforeach; ?></ul><p><?php esc_html_e( 'Correct the reported dependency or server issue, then run the installer again. Completed items will not be duplicated.', 'bm-core' ); ?></p></div><?php endif; ?>
			<p><?php echo esc_html( sprintf( __( 'Approved media progress: %1$d of %2$d images imported.', 'bm-core' ), $media_progress['complete'], $media_progress['total'] ) ); ?></p>
			<p><?php esc_html_e( 'Builds the complete approved demo: pages, content, media, menus, theme defaults, Contact Form 7 forms, and Elementor saved templates. Run it again safely after activating a missing dependency.', 'bm-core' ); ?></p>
			<div class="notice notice-info inline"><p><strong><?php esc_html_e( 'Approval recorded:', 'bm-core' ); ?></strong> <?php esc_html_e( 'Client-approved text and Benson photographs will be imported. Placeholder testimonials, organisations, and unapproved third-party proof remain drafts.', 'bm-core' ); ?></p></div>
			<?php if ( ! class_exists( '\\WPCF7_ContactForm' ) ) : ?><div class="notice notice-warning inline"><p><?php esc_html_e( 'Contact Form 7 is not active. Activate it, then run this installer again to create all seven forms.', 'bm-core' ); ?></p></div><?php endif; ?>
			<?php if ( ! did_action( 'elementor/loaded' ) ) : ?><div class="notice notice-warning inline"><p><?php esc_html_e( 'Elementor is not active. Activate it, then run this installer again to create all saved templates.', 'bm-core' ); ?></p></div><?php endif; ?>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::ACTION ); ?>">
				<?php wp_nonce_field( self::ACTION ); ?>
				<?php submit_button( __( 'Install complete demo website', 'bm-core' ), 'primary', 'submit', true, array( 'onclick' => "return confirm('Install the complete approved Benson Mukandiwa demo website?');" ) ); ?>
			</form>
			<hr>
			<h2><?php esc_html_e( 'Reset the BM demo', 'bm-core' ); ?></h2>
			<p><?php esc_html_e( 'Use this before a clean E2E test. It permanently removes only records marked as created by the BM importer: demo pages and content, bundled media, generated forms, saved Elementor templates, importer-owned menus and widgets. Other WordPress content is left in place.', 'bm-core' ); ?></p>
			<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
				<input type="hidden" name="action" value="<?php echo esc_attr( self::RESET_ACTION ); ?>">
				<?php wp_nonce_field( self::RESET_ACTION ); ?>
				<?php submit_button( __( 'Reset imported BM demo', 'bm-core' ), 'delete', 'submit', true, array( 'onclick' => "return confirm('Permanently remove all importer-owned BM demo records? This cannot be undone.');" ) ); ?>
			</form>
			<p><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=bm_service' ) ); ?>"><?php esc_html_e( 'Review services', 'bm-core' ); ?></a> &middot; <a href="<?php echo esc_url( admin_url( 'nav-menus.php' ) ); ?>"><?php esc_html_e( 'Review menus', 'bm-core' ); ?></a></p>
		</div>
		<?php
	}

	public static function handle(): void {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'You are not allowed to import demo content.', 'bm-core' ), '', array( 'response' => 403 ) ); }
		check_admin_referer( self::ACTION );
		$data = require BM_CORE_DIR . 'demo/demo-content.php'; $created = 0; $errors = array();
		try { $created = self::import( $data ); } catch ( \Throwable $error ) { $errors[] = get_class( $error ) . ': ' . $error->getMessage(); }
		if ( $errors ) { set_transient( 'bm_core_demo_errors_' . get_current_user_id(), $errors, 10 * MINUTE_IN_SECONDS ); }
		flush_rewrite_rules( false );
		$url = add_query_arg( array( 'page' => self::PAGE_SLUG, 'bm_demo_result' => 'success', 'bm_demo_count' => $created ), admin_url( 'tools.php' ) );
		wp_safe_redirect( $url );
		exit;
	}

	public static function handle_reset(): void {
		if ( ! current_user_can( 'manage_options' ) ) { wp_die( esc_html__( 'You are not allowed to reset demo content.', 'bm-core' ), '', array( 'response' => 403 ) ); }
		check_admin_referer( self::RESET_ACTION );
		$count = self::reset();
		flush_rewrite_rules( false );
		wp_safe_redirect( add_query_arg( array( 'page' => self::PAGE_SLUG, 'bm_demo_result' => 'reset', 'bm_demo_count' => $count ), admin_url( 'tools.php' ) ) );
		exit;
	}

	private static function reset(): int {
		$count = 0;
		$data = require BM_CORE_DIR . 'demo/demo-content.php';
		$queries = array(
			array( 'post_type' => 'any', 'post_status' => 'any', 'meta_key' => '_bm_demo_key' ),
			array( 'post_type' => 'attachment', 'post_status' => 'inherit', 'meta_key' => '_bm_demo_media_key' ),
			array( 'post_type' => 'elementor_library', 'post_status' => 'any', 'meta_key' => '_bm_demo_elementor_file' ),
			array( 'post_type' => 'wpcf7_contact_form', 'post_status' => 'any', 'meta_key' => '_bm_demo_form_slug' ),
		);
		foreach ( $queries as $query ) {
			$ids = get_posts( array_merge( $query, array( 'fields' => 'ids', 'posts_per_page' => -1, 'no_found_rows' => true ) ) );
			foreach ( $ids as $id ) { if ( wp_delete_post( (int) $id, true ) ) { ++$count; } }
		}
		$menu_ids = (array) get_option( 'bm_core_demo_menu_ids', array() );
		foreach ( $data['menus'] ?? array() as $menu_data ) {
			$menu = wp_get_nav_menu_object( $menu_data['name'] ?? '' );
			if ( $menu ) { $menu_ids[] = (int) $menu->term_id; }
		}
		foreach ( array_unique( array_map( 'absint', $menu_ids ) ) as $menu_id ) {
			if ( wp_delete_nav_menu( (int) $menu_id ) ) { ++$count; }
		}
		$widget_ids = (array) get_option( 'bm_core_demo_widget_ids', array() );
		$widgets = get_option( 'widget_custom_html', array() );
		foreach ( $widgets as $widget_id => $widget ) {
			if ( in_array( $widget['title'] ?? '', array( 'Start a conversation', 'Before launch', 'Contact Benson' ), true ) ) { $widget_ids[] = (int) $widget_id; }
		}
		$widget_ids = array_unique( array_map( 'absint', $widget_ids ) );
		if ( $widget_ids ) {
			foreach ( $widget_ids as $widget_id ) { unset( $widgets[ (int) $widget_id ] ); }
			update_option( 'widget_custom_html', $widgets );
			$sidebars = get_option( 'sidebars_widgets', array() );
			foreach ( array( 'footer-1', 'footer-2' ) as $sidebar ) {
				$sidebars[ $sidebar ] = array_values( array_filter( $sidebars[ $sidebar ] ?? array(), static fn( $id ): bool => ! in_array( absint( str_replace( 'custom_html-', '', $id ) ), array_map( 'absint', $widget_ids ), true ) ) );
			}
			update_option( 'sidebars_widgets', $sidebars );
		}
		foreach ( array( 'bm_core_demo_media_ids', 'bm_core_form_ids', 'bm_core_demo_menu_ids', 'bm_core_demo_widget_ids', 'bm_core_demo_imported_at' ) as $option ) { delete_option( $option ); }
		foreach ( array( 'bm_header_cta_url', 'bm_header_cta_label', 'bm_sticky_header', 'bm_show_back_to_top', 'bm_show_utility_bar', 'bm_utility_text', 'bm_show_utility_contacts', 'bm_utility_email', 'bm_utility_phone', 'bm_show_utility_social', 'bm_social_linkedin', 'bm_social_facebook', 'bm_social_instagram', 'bm_social_youtube', 'bm_social_x', 'bm_navy_color', 'bm_gold_color' ) as $mod ) { remove_theme_mod( $mod ); }
		update_option( 'show_on_front', 'posts' ); delete_option( 'page_on_front' ); delete_option( 'page_for_posts' );
		return $count;
	}

	private static function import( array $data ): int {
		$created = 0;
		$ids     = array();
		foreach ( $data['terms'] as $taxonomy => $terms ) {
			foreach ( $terms as $term ) {
				if ( ! term_exists( $term['slug'], $taxonomy ) ) { wp_insert_term( $term['name'], $taxonomy, array( 'slug' => $term['slug'] ) ); ++$created; }
			}
		}
		foreach ( $data['posts'] as $item ) {
			$key      = sanitize_key( $item['key'] );
			$existing = get_posts( array( 'post_type' => $item['post_type'], 'post_status' => 'any', 'meta_key' => '_bm_demo_key', 'meta_value' => $key, 'fields' => 'ids', 'posts_per_page' => 1 ) );
			if ( $existing ) {
				$ids[ $key ] = (int) $existing[0];
				wp_update_post( wp_slash( array( 'ID' => $ids[ $key ], 'post_status' => $item['status'], 'post_title' => $item['title'], 'post_excerpt' => $item['excerpt'] ?? '', 'post_content' => $item['content'] ?? '' ) ) );
				foreach ( $item['meta'] ?? array() as $meta_key => $value ) { update_post_meta( $ids[ $key ], $meta_key, $value ); }
				continue;
			}
			$post_id = wp_insert_post( wp_slash( array( 'post_type' => $item['post_type'], 'post_status' => $item['status'], 'post_title' => $item['title'], 'post_name' => $item['slug'], 'post_excerpt' => $item['excerpt'] ?? '', 'post_content' => $item['content'] ?? '', 'menu_order' => $item['menu_order'] ?? 0 ) ), true );
			if ( is_wp_error( $post_id ) ) { continue; }
			$ids[ $key ] = $post_id;
			update_post_meta( $post_id, '_bm_demo_key', $key );
			foreach ( $item['meta'] ?? array() as $meta_key => $value ) { update_post_meta( $post_id, $meta_key, $value ); }
			foreach ( $item['terms'] ?? array() as $taxonomy => $slugs ) { wp_set_object_terms( $post_id, $slugs, $taxonomy ); }
			++$created;
		}
		self::pages( $ids, $data['front_page'] );
		$created += self::menus( $ids, $data['menus'] );
		self::widgets();
		try { $created += Demo_Integrations::media( $ids, 50 ); } catch ( \Throwable $error ) { self::integration_error( 'Media', $error ); }
		try { $created += Demo_Integrations::forms(); } catch ( \Throwable $error ) { self::integration_error( 'Forms', $error ); }
		try { $created += Demo_Integrations::elementor(); } catch ( \Throwable $error ) { self::integration_error( 'Elementor', $error ); }
		self::theme_defaults( $ids );
		update_option( 'bm_core_demo_imported_at', current_time( 'mysql', true ), false );
		return $created;
	}

	private static function theme_defaults( array $ids ): void {
		$booking_url = isset( $ids['booking'] ) ? get_permalink( $ids['booking'] ) : home_url( '/book-benson/' );
		set_theme_mod( 'bm_header_cta_url', $booking_url );
		set_theme_mod( 'bm_header_cta_label', __( 'Book Benson to Speak', 'bm-core' ) ); set_theme_mod( 'bm_sticky_header', true ); set_theme_mod( 'bm_show_back_to_top', true ); set_theme_mod( 'bm_show_utility_bar', true ); set_theme_mod( 'bm_navy_color', '#0B1F3A' ); set_theme_mod( 'bm_gold_color', '#C9A227' );
		set_theme_mod( 'bm_hero_heading', __( 'Empowering Leaders. Transforming Customer Experience. Inspiring Africa.', 'bm-core' ) );
		set_theme_mod( 'bm_hero_description', __( 'Benson Mukandiwa is an internationally recognized Customer Experience Strategist, leadership speaker, consultant, author, and humanitarian. He helps organizations build customer-centred cultures, develop exceptional leaders, and improve service excellence through leadership, innovation, and the African Ubuntu philosophy.', 'bm-core' ) );
		$settings = wp_parse_args( get_option( 'bm_site_settings', array() ), Settings::defaults() );
		$settings['email'] = 'info@bensonmukandiwa.com'; $settings['phone'] = '+263 71 319 7100'; $settings['phone_secondary'] = ''; $settings['whatsapp'] = '+263 71 319 7100'; $settings['booking_page_url'] = $booking_url; $settings['person_name'] = 'Benson Mukandiwa';
		set_theme_mod( 'bm_utility_email', 'info@bensonmukandiwa.com' ); set_theme_mod( 'bm_utility_phone', '+263 71 319 7100' ); set_theme_mod( 'bm_show_utility_contacts', true ); set_theme_mod( 'bm_show_utility_social', true );
		update_option( 'bm_site_settings', Settings::sanitize( $settings ), false );
	}

	private static function integration_error( string $stage, \Throwable $error ): void {
		$errors = get_transient( 'bm_core_demo_errors_' . get_current_user_id() ) ?: array(); $errors[] = $stage . ' — ' . get_class( $error ) . ': ' . $error->getMessage(); set_transient( 'bm_core_demo_errors_' . get_current_user_id(), $errors, 10 * MINUTE_IN_SECONDS );
	}

	private static function pages( array $ids, string $front_key ): void {
		if ( isset( $ids[ $front_key ] ) ) { update_option( 'show_on_front', 'page' ); update_option( 'page_on_front', $ids[ $front_key ] ); }
		if ( isset( $ids['insights'] ) ) { update_option( 'page_for_posts', $ids['insights'] ); }
	}

	private static function menus( array $ids, array $menus ): int {
		$created = 0;
		$locations = get_theme_mod( 'nav_menu_locations', array() );
		$demo_menu_ids = array();
		foreach ( $menus as $location => $menu_data ) {
			$menu = wp_get_nav_menu_object( $menu_data['name'] );
			$menu_result = $menu ? (int) $menu->term_id : wp_create_nav_menu( $menu_data['name'] );
			if ( is_wp_error( $menu_result ) ) { continue; }
			$menu_id = (int) $menu_result;
			if ( ! $menu ) { ++$created; }
			$existing = wp_get_nav_menu_items( $menu_id ) ?: array();
			$object_ids = array_map( static fn( $item ) => (int) $item->object_id, $existing );
			foreach ( $menu_data['items'] as $key ) {
				if ( isset( $ids[ $key ] ) && ! in_array( $ids[ $key ], $object_ids, true ) ) { wp_update_nav_menu_item( $menu_id, 0, array( 'menu-item-object-id' => $ids[ $key ], 'menu-item-object' => 'page', 'menu-item-type' => 'post_type', 'menu-item-status' => 'publish' ) ); ++$created; }
			}
			$locations[ $location ] = $menu_id;
			$demo_menu_ids[] = $menu_id;
		}
		set_theme_mod( 'nav_menu_locations', $locations );
		update_option( 'bm_core_demo_menu_ids', array_values( array_unique( $demo_menu_ids ) ), false );
		return $created;
	}

	private static function widgets(): void {
		$sidebars = get_option( 'sidebars_widgets', array() );
		if ( ! empty( $sidebars['footer-1'] ) || ! empty( $sidebars['footer-2'] ) ) { return; }
		$widgets = get_option( 'widget_custom_html', array() );
		$next = $widgets ? max( array_map( 'intval', array_keys( $widgets ) ) ) + 1 : 2;
		$widgets[ $next ] = array( 'title' => __( 'Start a conversation', 'bm-core' ), 'content' => '<p>Choose speaking, consulting, workshop, coaching, media, or partnership enquiries from the booking hub.</p>' );
		$sidebars['footer-1'] = array( 'custom_html-' . $next );
		$widgets[ $next + 1 ] = array( 'title' => __( 'Contact Benson', 'bm-core' ), 'content' => '<p><a href="mailto:info@bensonmukandiwa.com">info@bensonmukandiwa.com</a><br><a href="tel:+263713197100">+263 71 319 7100</a></p>' );
		$sidebars['footer-2'] = array( 'custom_html-' . ( $next + 1 ) );
		update_option( 'widget_custom_html', $widgets );
		update_option( 'sidebars_widgets', $sidebars );
		update_option( 'bm_core_demo_widget_ids', array( $next, $next + 1 ), false );
	}
}
