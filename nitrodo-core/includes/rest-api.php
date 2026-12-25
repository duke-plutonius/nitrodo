<?php
/**
 * REST routes: reading progress and entitlement checks.
 *
 * @package nitrodo-core
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Nitrodo_Core_Rest {

	public static function register_routes(): void {
		register_rest_route(
			'nitrodo/v1',
			'/progress',
			array(
				array(
					'methods'             => 'POST',
					'callback'            => array( __CLASS__, 'save_progress' ),
					'permission_callback' => fn() => is_user_logged_in(),
					'args'                => array(
						'chapter_id' => array( 'type' => 'integer', 'required' => true ),
						'percent'    => array( 'type' => 'integer', 'required' => true ),
					),
				),
			)
		);

		register_rest_route(
			'nitrodo/v1',
			'/library',
			array(
				array(
					'methods'             => 'GET',
					'callback'            => array( __CLASS__, 'get_library' ),
					'permission_callback' => fn() => is_user_logged_in(),
				),
			)
		);
	}

	public static function save_progress( WP_REST_Request $request ): WP_REST_Response {
		global $wpdb;

		$user_id    = get_current_user_id();
		$chapter_id = absint( $request->get_param( 'chapter_id' ) );
		$percent    = max( 0, min( 100, absint( $request->get_param( 'percent' ) ) ) );

		if ( ! get_post( $chapter_id ) ) {
			return new WP_REST_Response( array( 'error' => 'invalid_chapter' ), 400 );
		}

		$wpdb->query(
			$wpdb->prepare(
				"INSERT INTO {$wpdb->prefix}nitrodo_progress (user_id, chapter_id, percent, updated_at)
				 VALUES (%d, %d, %d, NOW())
				 ON DUPLICATE KEY UPDATE percent = GREATEST(percent, VALUES(percent)), updated_at = NOW()",
				$user_id,
				$chapter_id,
				$percent
			)
		);

		return new WP_REST_Response( array( 'ok' => true ) );
	}

	public static function get_library( WP_REST_Request $request ): WP_REST_Response {
		global $wpdb;

		$rows = $wpdb->get_results(
			$wpdb->prepare(
				"SELECT p.chapter_id, p.percent, p.updated_at
				 FROM {$wpdb->prefix}nitrodo_progress p
				 WHERE p.user_id = %d AND p.percent < 100
				 ORDER BY p.updated_at DESC LIMIT 50",
				get_current_user_id()
			)
		);

		return new WP_REST_Response( $rows );
	}
}
