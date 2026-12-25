<?php
/**
 * Home: the binary split page.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();
?>
<main class="nitro-home">
	<a class="nitro-home__panel nitro-home__panel--create" href="<?php echo esc_url( home_url( '/create/' ) ); ?>">
		<h1 class="nitro-home__verb"><?php esc_html_e( 'Create', 'nitrodo' ); ?></h1>
		<p class="nitro-home__sub"><?php esc_html_e( 'Write, publish, and grow your audience.', 'nitrodo' ); ?></p>
		<span class="nitro-btn nitro-btn--light"><?php esc_html_e( 'Enter the studio', 'nitrodo' ); ?></span>
	</a>

	<a class="nitro-home__panel nitro-home__panel--explore" href="<?php echo esc_url( home_url( '/explore/' ) ); ?>">
		<span class="nitro-home__verbs">
			<h1 class="nitro-home__verb"><?php esc_html_e( 'Read', 'nitrodo' ); ?></h1>
			<span class="nitro-home__verb" style="font-size:clamp(1.6rem,4vw,3rem);opacity:.75"><?php esc_html_e( 'Listen', 'nitrodo' ); ?></span>
			<span class="nitro-home__verb" style="font-size:clamp(1.6rem,4vw,3rem);opacity:.75"><?php esc_html_e( 'Play', 'nitrodo' ); ?></span>
			<span class="nitro-home__verb" style="font-size:clamp(1.6rem,4vw,3rem);opacity:.75"><?php esc_html_e( 'Watch', 'nitrodo' ); ?></span>
		</span>
		<p class="nitro-home__sub"><?php esc_html_e( 'Discover stories, worlds, and creators.', 'nitrodo' ); ?></p>
		<span class="nitro-btn nitro-btn--purple"><?php esc_html_e( 'Explore', 'nitrodo' ); ?></span>
	</a>
</main>
<?php
get_footer();
