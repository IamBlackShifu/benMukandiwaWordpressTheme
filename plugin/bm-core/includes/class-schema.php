<?php
/**
 * Lightweight, filterable structured data helpers.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) { exit; }

final class Schema {
	public static function register_hooks(): void {
		add_action( 'wp_head', array( self::class, 'output' ), 30 );
	}

	public static function output(): void {
		if ( ! apply_filters( 'bm_core_enable_schema', true ) || self::seo_plugin_active() ) { return; }
		$graph = array();
		if ( is_front_page() || is_page() ) {
			$graph[] = array( '@type' => 'Person', '@id' => home_url( '/#person' ), 'name' => Settings::get( 'person_name', 'Benson Mukandiwa' ), 'url' => home_url( '/' ), 'sameAs' => array_values( array_filter( array( Settings::get( 'linkedin' ), Settings::get( 'facebook' ), Settings::get( 'instagram' ), Settings::get( 'youtube' ), Settings::get( 'x' ) ) ) ) );
		}
		if ( is_singular( 'bm_book' ) && 'verified' === get_post_meta( get_queried_object_id(), '_bm_verification_status', true ) ) {
			$graph[] = array( '@type' => 'Book', '@id' => get_permalink() . '#book', 'name' => get_the_title(), 'url' => get_permalink(), 'datePublished' => (string) get_post_meta( get_queried_object_id(), '_bm_publication_year', true ), 'isbn' => (string) get_post_meta( get_queried_object_id(), '_bm_isbn', true ), 'author' => array( '@id' => home_url( '/#person' ) ) );
		}
		if ( ! $graph ) { return; }
		$data = apply_filters( 'bm_core_schema_graph', array( '@context' => 'https://schema.org', '@graph' => $graph ) );
		echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded structured data.
	}

	private static function seo_plugin_active(): bool {
		return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' );
	}
}
