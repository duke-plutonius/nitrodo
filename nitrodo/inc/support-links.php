<?php
/**
 * Support / crowdfunding link handling (V1: external links only).
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Hostnames allowed in support panels. Filterable by admins.
 */
function nitrodo_allowed_support_hosts(): array {
	return apply_filters(
		'nitrodo_allowed_support_hosts',
		array(
			'kickstarter.com',
			'indiegogo.com',
			'ko-fi.com',
			'patreon.com',
			'buymeacoffee.com',
			'gofundme.com',
		)
	);
}

/**
 * Validate a support URL against the allow-list.
 */
function nitrodo_validate_support_url( string $url ): bool {
	$host = wp_parse_url( $url, PHP_URL_HOST );
	if ( ! is_string( $host ) ) {
		return false;
	}
	$host = strtolower( preg_replace( '/^www\./', '', $host ) );
	foreach ( nitrodo_allowed_support_hosts() as $allowed ) {
		if ( $host === $allowed || str_ends_with( $host, '.' . $allowed ) ) {
			return true;
		}
	}
	return false;
}

/**
 * Save the support profile from the studio form.
 */
function nitrodo_save_support_profile(): void {
	if ( ! isset( $_POST['nitrodo_support_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nitrodo_support_nonce'] ), 'nitrodo_support_save' ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$user_id = get_current_user_id();

	$crowdfund_url = esc_url_raw( wp_unslash( $_POST['nitrodo_crowdfund_url'] ?? '' ) );
	if ( $crowdfund_url && ! nitrodo_validate_support_url( $crowdfund_url ) ) {
		add_action( 'admin_notices', fn() => printf( '<div class="notice notice-error"><p>%s</p></div>', esc_html__( 'Crowdfund URL is not on the allowed platforms list.', 'nitrodo' ) ) );
		$crowdfund_url = '';
	}

	update_user_meta( $user_id, 'nitrodo_crowdfund_url', $crowdfund_url );
	update_user_meta( $user_id, 'nitrodo_crowdfund_label', sanitize_text_field( wp_unslash( $_POST['nitrodo_crowdfund_label'] ?? '' ) ) );
	update_user_meta( $user_id, 'nitrodo_crowdfund_goal', (string) (int) ( $_POST['nitrodo_crowdfund_goal'] ?? 0 ) );
	update_user_meta( $user_id, 'nitrodo_crowdfund_progress', (string) (int) ( $_POST['nitrodo_crowdfund_progress'] ?? 0 ) );
	update_user_meta( $user_id, 'nitrodo_tip_url', esc_url_raw( wp_unslash( $_POST['nitrodo_tip_url'] ?? '' ) ) );
	update_user_meta( $user_id, 'nitrodo_wallet_address', sanitize_text_field( wp_unslash( $_POST['nitrodo_wallet_address'] ?? '' ) ) );
}
add_action( 'admin_post_nitrodo_support_save', 'nitrodo_save_support_profile' );
