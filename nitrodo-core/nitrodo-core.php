<?php
/**
 * Plugin Name: Nitrodo Core
 * Description: Content model, REST API, and entitlements for the Nitrodo theme. Must be active for the theme to work.
 * Version: 0.1.0
 * Requires at least: 6.4
 * Requires PHP: 8.1
 * License: GPL v2 or later
 * Text Domain: nitrodo-core
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NITRODO_CORE_VERSION', '0.1.0' );

final class Nitrodo_Core {

	public static function init(): void {
		require_once __DIR__ . '/includes/post-types.php';
		require_once __DIR__ . '/includes/rest-api.php';
		require_once __DIR__ . '/includes/shortcodes.php';
		require_once __DIR__ . '/includes/chapter-work.php';

		add_action( 'init', array( __CLASS__, 'register_content_model' ) );
		add_action( 'rest_api_init', array( 'Nitrodo_Core_Rest', 'register_routes' ) );
		register_activation_hook( __FILE__, array( __CLASS__, 'activate' ) );
	}

	public static function register_content_model(): void {
		Nitrodo_Core_PostTypes::register();
	}

	/**
	 * Create custom tables on activation.
	 */
	public static function activate(): void {
		global $wpdb;
		require_once ABSPATH . 'wp-admin/includes/upgrade.php';

		$charset = $wpdb->get_charset_collate();

		dbDelta(
			"CREATE TABLE {$wpdb->prefix}nitrodo_progress (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				user_id BIGINT UNSIGNED NOT NULL,
				chapter_id BIGINT UNSIGNED NOT NULL,
				percent TINYINT UNSIGNED NOT NULL DEFAULT 0,
				updated_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY user_chapter (user_id, chapter_id)
			) $charset;"
		);

		dbDelta(
			"CREATE TABLE {$wpdb->prefix}nitrodo_entitlements (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				user_id BIGINT UNSIGNED NOT NULL,
				chapter_id BIGINT UNSIGNED NOT NULL,
				source VARCHAR(20) NOT NULL DEFAULT 'purchase',
				stripe_session VARCHAR(64) DEFAULT NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY user_chapter (user_id, chapter_id)
			) $charset;"
		);

		dbDelta(
			"CREATE TABLE {$wpdb->prefix}nitrodo_follows (
				id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
				user_id BIGINT UNSIGNED NOT NULL,
				object_type VARCHAR(10) NOT NULL DEFAULT 'work',
				object_id BIGINT UNSIGNED NOT NULL,
				created_at DATETIME NOT NULL,
				PRIMARY KEY (id),
				UNIQUE KEY user_object (user_id, object_type, object_id)
			) $charset;"
		);
	}
}

Nitrodo_Core::init();
