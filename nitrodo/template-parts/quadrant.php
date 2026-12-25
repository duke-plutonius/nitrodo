<?php
/**
 * Explore quadrant: Books / Games / Music / Videos.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

$verticals = array(
	'book'  => array( __( 'Books', 'nitrodo' ), '#7c3aed', home_url( '/explore/books/' ), false ),
	'game'  => array( __( 'Games', 'nitrodo' ), '#2A9AF0', home_url( '/explore/games/' ), true ),
	'music' => array( __( 'Music', 'nitrodo' ), '#3AA475', home_url( '/explore/music/' ), true ),
	'video' => array( __( 'Videos', 'nitrodo' ), '#f59e0b', home_url( '/explore/videos/' ), true ),
);
?>
<div class="nitro-quadrant" role="navigation" aria-label="<?php esc_attr_e( 'Content verticals', 'nitrodo' ); ?>">
	<?php foreach ( $verticals as list( $label, $color, $url, $soon ) ) : ?>
		<a class="nitro-quadrant__tile <?php echo $soon ? 'nitro-quadrant__tile--soon' : ''; ?>"
			href="<?php echo esc_url( $url ); ?>"
			style="background:linear-gradient(160deg, <?php echo esc_attr( $color ); ?>, #120c1f)">
			<span>
				<?php echo esc_html( $label ); ?>
				<?php if ( $soon ) : ?>
					<span class="badge-soon"><?php esc_html_e( 'Coming soon', 'nitrodo' ); ?></span>
				<?php endif; ?>
			</span>
		</a>
	<?php endforeach; ?>
</div>
