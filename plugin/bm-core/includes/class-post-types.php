<?php
/**
 * Portable post types and taxonomies.
 *
 * @package BensonMukandiwaCore
 */

namespace BensonMukandiwa\Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Post_Types {
	public const TYPES = array(
		'bm_service'        => array( 'Service', 'Services', 'services', 'dashicons-lightbulb', true ),
		'bm_book'           => array( 'Book', 'Books', 'books', 'dashicons-book-alt', true ),
		'bm_speaking_topic' => array( 'Speaking Topic', 'Speaking Topics', 'speaking-topics', 'dashicons-megaphone', true ),
		'bm_testimonial'    => array( 'Testimonial', 'Testimonials', 'testimonials', 'dashicons-format-quote', false ),
		'bm_organisation'   => array( 'Organisation', 'Organisations', 'organisations', 'dashicons-building', false ),
		'bm_recognition'    => array( 'Recognition', 'Recognitions', 'recognition', 'dashicons-awards', true ),
		'bm_media'          => array( 'Media Feature', 'Media', 'media', 'dashicons-video-alt3', true ),
	);

	public static function register_hooks(): void {
		add_action( 'init', array( self::class, 'register' ) );
		add_action( 'init', array( self::class, 'register_taxonomies' ) );
	}

	public static function register(): void {
		foreach ( self::TYPES as $type => $config ) {
			list( $singular, $plural, $slug, $icon, $archive ) = $config;
			$labels = array(
				'name'               => $plural,
				'singular_name'      => $singular,
				'add_new_item'       => sprintf( __( 'Add New %s', 'bm-core' ), $singular ),
				'edit_item'          => sprintf( __( 'Edit %s', 'bm-core' ), $singular ),
				'new_item'           => sprintf( __( 'New %s', 'bm-core' ), $singular ),
				'view_item'          => sprintf( __( 'View %s', 'bm-core' ), $singular ),
				'search_items'       => sprintf( __( 'Search %s', 'bm-core' ), $plural ),
				'not_found'          => sprintf( __( 'No %s found.', 'bm-core' ), strtolower( $plural ) ),
				'not_found_in_trash' => sprintf( __( 'No %s found in Trash.', 'bm-core' ), strtolower( $plural ) ),
				'all_items'          => sprintf( __( 'All %s', 'bm-core' ), $plural ),
			);

			register_post_type(
				$type,
				array(
					'labels'             => $labels,
					'public'             => true,
					'has_archive'        => $archive,
					'rewrite'            => array( 'slug' => $slug, 'with_front' => false ),
					'menu_icon'          => $icon,
					'show_in_rest'       => true,
					'menu_position'      => 22,
					'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'page-attributes' ),
					'publicly_queryable' => true,
					'template'           => array(),
				)
			);
		}
	}

	public static function register_taxonomies(): void {
		self::taxonomy( 'bm_service_audience', array( 'bm_service' ), __( 'Audiences', 'bm-core' ), __( 'Audience', 'bm-core' ), false );
		self::taxonomy( 'bm_industry', array( 'bm_service', 'bm_organisation', 'bm_media' ), __( 'Industries', 'bm-core' ), __( 'Industry', 'bm-core' ), true );
		self::taxonomy( 'bm_book_theme', array( 'bm_book' ), __( 'Book Themes', 'bm-core' ), __( 'Book Theme', 'bm-core' ), true );
		self::taxonomy( 'bm_media_format', array( 'bm_media' ), __( 'Media Formats', 'bm-core' ), __( 'Media Format', 'bm-core' ), true );
		self::taxonomy( 'bm_recognition_type', array( 'bm_recognition' ), __( 'Recognition Types', 'bm-core' ), __( 'Recognition Type', 'bm-core' ), true );
	}

	private static function taxonomy( string $taxonomy, array $objects, string $plural, string $singular, bool $hierarchical ): void {
		register_taxonomy(
			$taxonomy,
			$objects,
			array(
				'labels' => array(
					'name'          => $plural,
					'singular_name' => $singular,
					'search_items'  => sprintf( __( 'Search %s', 'bm-core' ), $plural ),
					'all_items'     => sprintf( __( 'All %s', 'bm-core' ), $plural ),
					'edit_item'     => sprintf( __( 'Edit %s', 'bm-core' ), $singular ),
					'add_new_item'  => sprintf( __( 'Add New %s', 'bm-core' ), $singular ),
				),
				'public'            => true,
				'show_in_rest'      => true,
				'hierarchical'      => $hierarchical,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => str_replace( '_', '-', $taxonomy ) ),
			)
		);
	}
}
