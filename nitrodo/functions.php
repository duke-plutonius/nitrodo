<?php
/**
 * Nitrodo theme bootstrap.
 *
 * The content model (CPTs, taxonomies, tables, REST, Stripe) lives in the
 * Nitrodo Core plugin. The theme only renders.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NITRODO_THEME_VERSION', '0.1.0' );
define( 'NITRODO_THEME_DIR', get_template_directory() );
define( 'NITRODO_THEME_URL', get_template_directory_uri() );

require_once NITRODO_THEME_DIR . '/inc/setup.php';
require_once NITRODO_THEME_DIR . '/inc/template-tags.php';
require_once NITRODO_THEME_DIR . '/inc/support-links.php';

/**
 * Nitrodo Core must be active; nudge the admin if not.
 */
function nitrodo_require_core(): void {
	if ( ! class_exists( 'Nitrodo_Core' ) && current_user_can( 'activate_plugins' ) ) {
		printf(
			'<div class="notice notice-error"><p>%s</p></div>',
			esc_html__( 'Nitrodo theme requires the Nitrodo Core plugin to be active.', 'nitrodo' )
		);
	}
}
add_action( 'admin_notices', 'nitrodo_require_core' );
