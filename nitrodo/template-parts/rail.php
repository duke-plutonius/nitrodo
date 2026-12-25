<?php
/**
 * Netflix-style horizontal rail. Expects:
 * nitrodo_rail_title (string), nitrodo_rail_query (WP_Query).
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

$title = get_query_var( 'nitrodo_rail_title' );
$query = get_query_var( 'nitrodo_rail_query' );

if ( ! $query instanceof WP_Query || ! $query->have_posts() ) {
	return;
}
?>
<section class="nitro-rail">
	<h2 class="nitro-rail__title"><?php echo esc_html( $title ); ?></h2>
	<div class="nitro-rail__track">
		<?php
		while ( $query->have_posts() ) {
			$query->the_post();
			nitrodo_work_card( get_the_ID() );
		}
		wp_reset_postdata();
		?>
	</div>
</section>
