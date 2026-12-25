<?php
/**
 * Chapter <-> Work relationship: "Related Work" metabox on the chapter editor.
 * Stores the selected work in post_parent so the reader, work pages, and
 * chapter lists all use one canonical relationship.
 *
 * @package nitrodo-core
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Nitrodo_Core_ChapterWork {

	public static function init(): void {
		add_action( 'add_meta_boxes', array( __CLASS__, 'add_metabox' ) );
		add_action( 'save_post_nitrodo_chapter', array( __CLASS__, 'save' ), 10, 2 );
		add_filter( 'manage_nitrodo_chapter_posts_columns', array( __CLASS__, 'columns' ) );
		add_action( 'manage_nitrodo_chapter_posts_custom_column', array( __CLASS__, 'column_content' ), 10, 2 );
	}

	public static function add_metabox(): void {
		add_meta_box(
			'nitrodo_related_work',
			__( 'Related Work', 'nitrodo-core' ),
			array( __CLASS__, 'render' ),
			'nitrodo_chapter',
			'side',
			'high'
		);
	}

	/**
	 * Dropdown of all works, current selection marked.
	 */
	public static function render( WP_Post $post ): void {
		wp_nonce_field( 'nitrodo_related_work_save', 'nitrodo_related_work_nonce' );

		$works = get_posts(
			array(
				'post_type'      => 'nitrodo_work',
				'post_status'    => array( 'publish', 'draft', 'pending' ),
				'posts_per_page' => 200,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'no_found_rows'  => true,
			)
		);

		echo '<p><label for="nitrodo_work_id">' . esc_html__( 'Select the work this chapter belongs to:', 'nitrodo-core' ) . '</label></p>';
		echo '<select name="nitrodo_work_id" id="nitrodo_work_id" style="width:100%">';
		echo '<option value="0">' . esc_html__( '&mdash; None &mdash;', 'nitrodo-core' ) . '</option>';
		foreach ( $works as $work ) {
			printf(
				'<option value="%d" %s>%s%s</option>',
				(int) $work->ID,
				selected( (int) $post->post_parent, (int) $work->ID, false ),
				esc_html( (string) get_the_title( $work ) ),
				'draft' === $work->post_status ? ' (' . esc_html__( 'draft', 'nitrodo-core' ) . ')' : ''
			);
		}
		echo '</select>';
		echo '<p style="font-size:12px;color:#666">' . esc_html__( 'Chapters appear on the work page and in the reader navigation based on this selection and the Order field below.', 'nitrodo-core' ) . '</p>';
	}

	public static function save( int $post_id, WP_Post $post ): void {
		if ( ! isset( $_POST['nitrodo_related_work_nonce'] ) || ! wp_verify_nonce( sanitize_key( $_POST['nitrodo_related_work_nonce'] ), 'nitrodo_related_work_save' ) ) {
			return;
		}
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		$work_id = isset( $_POST['nitrodo_work_id'] ) ? absint( $_POST['nitrodo_work_id'] ) : 0;
		if ( $work_id && 'nitrodo_work' !== get_post_type( $work_id ) ) {
			$work_id = 0;
		}

		// Keep post_parent authoritative; avoid needless writes.
		if ( (int) $post->post_parent !== $work_id ) {
			remove_action( 'save_post_nitrodo_chapter', array( __CLASS__, 'save' ), 10 );
			wp_update_post(
				array(
					'ID'          => $post_id,
					'post_parent' => $work_id,
				)
			);
			add_action( 'save_post_nitrodo_chapter', array( __CLASS__, 'save' ), 10, 2 );
		}
	}

	public static function columns( array $columns ): array {
		$columns['nitrodo_work'] = __( 'Work', 'nitrodo-core' );
		return $columns;
	}

	public static function column_content( string $column, int $post_id ): void {
		if ( 'nitrodo_work' !== $column ) {
			return;
		}
		$work_id = (int) get_post_field( 'post_parent', $post_id );
		if ( $work_id && get_post( $work_id ) ) {
			printf(
				'<a href="%s">%s</a>',
				esc_url( (string) get_edit_post_link( $work_id ) ),
				esc_html( (string) get_the_title( $work_id ) )
			);
		} else {
			echo '<span style="color:#b32d2e">' . esc_html__( 'Not linked', 'nitrodo-core' ) . '</span>';
		}
	}
}

Nitrodo_Core_ChapterWork::init();
