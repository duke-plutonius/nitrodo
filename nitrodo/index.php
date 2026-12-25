<?php
/**
 * Fallback template.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();
?>
<main class="nitro-container" style="padding-block:48px">
	<?php
	if ( have_posts() ) :
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
	else :
		echo '<p>' . esc_html__( 'Nothing here yet. Explore instead.', 'nitrodo' ) . '</p>';
	endif;
	?>
</main>
<?php
get_footer();
