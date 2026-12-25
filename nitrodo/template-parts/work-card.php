<?php
/**
 * Single work card. Expects nitrodo_card_id (int).
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

$id = get_query_var( 'nitrodo_card_id' );
if ( ! $id ) {
	return;
}
?>
<a class="nitro-work-card" href="<?php echo esc_url( (string) get_permalink( $id ) ); ?>">
	<div class="nitro-work-card__cover">
		<?php echo get_the_post_thumbnail( $id, 'nitrodo-cover', array( 'loading' => 'lazy', 'alt' => esc_attr( (string) get_the_title( $id ) ) ) ); ?>
	</div>
	<p class="nitro-work-card__title"><?php echo esc_html( (string) get_the_title( $id ) ); ?></p>
	<p class="nitro-work-card__meta">
		<?php
		$author = get_userdata( (int) get_post_field( 'post_author', $id ) );
		echo esc_html( $author ? $author->display_name : '' );
		?>
	</p>
</a>
