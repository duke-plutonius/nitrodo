<?php
/**
 * Nitrodo content model: CPTs and taxonomies.
 *
 * @package nitrodo-core
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Nitrodo_Core_PostTypes {

	public static function register(): void {
		register_post_type(
			'nitrodo_work',
			array(
				'labels'        => array(
					'name'          => __( 'Works', 'nitrodo-core' ),
					'singular_name' => __( 'Work', 'nitrodo-core' ),
				),
				'public'        => true,
				'has_archive'   => 'works',
				'show_in_rest'  => true,
				'rest_base'     => 'works',
				'supports'      => array( 'title', 'editor', 'author', 'thumbnail', 'excerpt', 'custom-fields' ),
				'rewrite'       => array( 'slug' => 'work' ),
				'menu_icon'     => 'dashicons-book',
			)
		);

		register_post_type(
			'nitrodo_chapter',
			array(
				'labels'       => array(
					'name'          => __( 'Chapters', 'nitrodo-core' ),
					'singular_name' => __( 'Chapter', 'nitrodo-core' ),
				),
				'public'       => true,
				'show_in_rest' => true,
				'supports'     => array( 'title', 'editor', 'page-attributes', 'custom-fields' ),
				'rewrite'      => array( 'slug' => 'read' ),
			)
		);

		register_taxonomy(
			'nitrodo_vertical',
			'nitrodo_work',
			array(
				'labels'            => array( 'name' => __( 'Verticals', 'nitrodo-core' ) ),
				'hierarchical'      => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
			)
		);

		register_taxonomy(
			'nitrodo_genre',
			'nitrodo_work',
			array(
				'labels'       => array( 'name' => __( 'Genres', 'nitrodo-core' ) ),
				'hierarchical' => true,
				'show_in_rest' => true,
			)
		);
	}
}
