<?php
/**
 * Theme setup, assets, and vertical archive routing.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'after_setup_theme', 'nitrodo_setup' );
function nitrodo_setup(): void {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo' );
	add_theme_support( 'responsive-embeds' );
	add_image_size( 'nitrodo-cover', 400, 600, true );
	add_image_size( 'nitrodo-billboard', 1600, 900, true );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'nitrodo' ),
			'footer'  => __( 'Footer menu', 'nitrodo' ),
		)
	);
}

add_action( 'wp_enqueue_scripts', 'nitrodo_enqueue' );
function nitrodo_enqueue(): void {
	wp_enqueue_style( 'nitrodo-base', NITRODO_THEME_URL . '/assets/css/base.css', array(), NITRODO_THEME_VERSION );
	wp_enqueue_style( 'nitrodo-theme', get_stylesheet_uri(), array( 'nitrodo-base' ), NITRODO_THEME_VERSION );

	if ( is_page( 'create' ) || get_query_var( 'nitrodo_vertical' ) ) {
		wp_enqueue_style( 'nitrodo-netflix', NITRODO_THEME_URL . '/assets/css/netflix.css', array( 'nitrodo-base' ), NITRODO_THEME_VERSION );
	}
	if ( is_singular( 'nitrodo_chapter' ) ) {
		wp_enqueue_style( 'nitrodo-reader', NITRODO_THEME_URL . '/assets/css/reader.css', array( 'nitrodo-base' ), NITRODO_THEME_VERSION );
		wp_enqueue_script( 'nitrodo-reader', NITRODO_THEME_URL . '/assets/js/reader.js', array(), NITRODO_THEME_VERSION, true );
		wp_localize_script(
			'nitrodo-reader',
			'NitrodoReader',
			array(
				'restUrl'   => esc_url_raw( rest_url( 'nitrodo/v1/progress' ) ),
				'nonce'     => wp_create_nonce( 'wp_rest' ),
				'chapterId' => get_the_ID(),
				'loggedIn'  => is_user_logged_in(),
			)
		);
	}

	if ( is_user_logged_in() && nitrodo_is_create_context() ) {
		wp_enqueue_script( 'nitrodo-studio', NITRODO_THEME_URL . '/assets/js/studio.js', array(), NITRODO_THEME_VERSION, true );
	}
}

/**
 * True when rendering the creator studio context (drives the purple theme).
 */
function nitrodo_is_create_context(): bool {
	return is_page( array( 'create', 'create-dashboard', 'create-editor', 'create-audience' ) );
}

add_action( 'wp_body_open', 'nitrodo_context_class' );
function nitrodo_context_class(): void {
	if ( nitrodo_is_create_context() ) {
		echo '<script>document.body.classList.add("nitro-context--create");</script>';
	}
}

/**
 * Vertical archive routing: /explore/books/ and friends render the
 * Netflix layout filtered by the nitrodo_vertical taxonomy.
 */
function nitrodo_vertical_slugs(): array {
	return array(
		'books'  => 'book',
		'games'  => 'game',
		'music'  => 'music',
		'videos' => 'video',
	);
}

add_action( 'init', 'nitrodo_add_vertical_rewrites' );
function nitrodo_add_vertical_rewrites(): void {
	foreach ( array_keys( nitrodo_vertical_slugs() ) as $plural ) {
		add_rewrite_rule( '^explore/' . $plural . '/?$', 'index.php?nitrodo_vertical=' . $plural, 'top' );
	}
}

add_filter( 'query_vars', 'nitrodo_query_vars' );
function nitrodo_query_vars( array $vars ): array {
	$vars[] = 'nitrodo_vertical';
	return $vars;
}

add_filter( 'template_include', 'nitrodo_vertical_template' );
function nitrodo_vertical_template( string $template ): string {
	$plural = get_query_var( 'nitrodo_vertical' );
	if ( $plural && isset( nitrodo_vertical_slugs()[ $plural ] ) ) {
		$archive = NITRODO_THEME_DIR . '/archive-nitrodo_work.php';
		if ( file_exists( $archive ) ) {
			// Normalise to the singular taxonomy slug for the tax_query.
			set_query_var( 'nitrodo_vertical_singular', nitrodo_vertical_slugs()[ $plural ] );
			return $archive;
		}
	}
	return $template;
}
