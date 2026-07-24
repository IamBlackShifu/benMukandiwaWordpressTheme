<?php
/**
 * Editorial admin experience.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Admin {
	public static function register_hooks(): void {
		add_action( 'admin_enqueue_scripts', array( self::class, 'assets' ) );
		foreach ( array_keys( Post_Types::TYPES ) as $type ) {
			add_filter( "manage_{$type}_posts_columns", array( self::class, 'columns' ) );
			add_action( "manage_{$type}_posts_custom_column", array( self::class, 'column' ), 10, 2 );
		}
		add_filter( 'plugin_action_links_' . plugin_basename( BM_CORE_FILE ), array( self::class, 'links' ) );
	}

	public static function assets( string $hook ): void {
		if ( in_array( $hook, array( 'post.php', 'post-new.php', 'settings_page_bm-site-settings', 'tools_page_bm-demo-import' ), true ) ) {
			wp_enqueue_style( 'bm-core-admin', BM_CORE_URL . 'assets/css/admin.css', array(), BM_CORE_VERSION );
		}
	}

	public static function columns( array $columns ): array {
		$columns['bm_verification'] = __( 'Verification', 'bm-core' );
		$columns['bm_featured'] = __( 'Featured', 'bm-core' );
		$columns['bm_order'] = __( 'Order', 'bm-core' );
		return $columns;
	}

	public static function column( string $column, int $post_id ): void {
		if ( 'bm_verification' === $column ) { $status = get_post_meta( $post_id, '_bm_verification_status', true ) ?: 'approval_required'; echo '<span class="bm-status bm-status--' . esc_attr( $status ) . '">' . esc_html( ucwords( str_replace( '_', ' ', $status ) ) ) . '</span>'; }
		elseif ( 'bm_featured' === $column ) { echo get_post_meta( $post_id, '_bm_featured', true ) ? esc_html__( 'Yes', 'bm-core' ) : '—'; }
		elseif ( 'bm_order' === $column ) { echo esc_html( (string) absint( get_post_meta( $post_id, '_bm_display_order', true ) ) ); }
	}

	public static function links( array $links ): array {
		array_unshift( $links, '<a href="' . esc_url( admin_url( 'options-general.php?page=bm-site-settings' ) ) . '">' . esc_html__( 'Settings', 'bm-core' ) . '</a>' );
		return $links;
	}
}
