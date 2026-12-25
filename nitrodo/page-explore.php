<?php
/**
 * Explore page: quadrant gate.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();
?>
<main class="nitro-container">
	<h1 style="padding-top:40px"><?php esc_html_e( 'What are you in the mood for?', 'nitrodo' ); ?></h1>
	<?php nitrodo_quadrant(); ?>
</main>
<?php
get_footer();
