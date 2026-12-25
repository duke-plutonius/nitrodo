<?php
/**
 * Template helper functions.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a horizontal Netflix-style rail of works.
 *
 * @param string $title Rail title.
 * @param array  $args  WP_Query args; post_type defaults to nitrodo_work.
 */
function nitrodo_rail( string $title, array $args = array() ): void {
	$args = wp_parse_args(
		$args,
		array(
			'post_type'      => 'nitrodo_work',
			'posts_per_page' => 12,
			'no_found_rows'  => true,
		)
	);

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return;
	}

	set_query_var( 'nitrodo_rail_title', $title );
	set_query_var( 'nitrodo_rail_query', $query );
	get_template_part( 'template-parts/rail' );
}

/**
 * Render the support/crowdfunding panel for an author (or the current work's author).
 */
function nitrodo_support_panel( int $author_id = 0 ): void {
	$author_id = $author_id ?: (int) get_post_field( 'post_author' );
	if ( ! $author_id ) {
		return;
	}

	set_query_var( 'nitrodo_support_author', $author_id );
	get_template_part( 'template-parts/support-panel' );
}

/**
 * Work card link with cover art.
 */
function nitrodo_work_card( int $post_id ): void {
	set_query_var( 'nitrodo_card_id', $post_id );
	get_template_part( 'template-parts/work-card' );
}

/**
 * Quadrant tiles for /explore.
 */
function nitrodo_quadrant(): void {
	get_template_part( 'template-parts/quadrant' );
}
