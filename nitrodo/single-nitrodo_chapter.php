<?php
/**
 * Chapter reader.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();

while ( have_posts() ) :
	the_post();
	$work_id = (int) get_post_field( 'post_parent' );
	$work    = $work_id ? get_post( $work_id ) : null;
	?>
	<div class="nitro-reader" data-mode="light">
		<div class="nitro-reader__progress" aria-hidden="true"></div>

		<?php if ( $work ) : ?>
			<nav class="nitro-reader__work-link" aria-label="<?php esc_attr_e( 'Related work', 'nitrodo' ); ?>">
				<a href="<?php echo esc_url( (string) get_permalink( $work ) ); ?>">
					&larr; <?php
					printf(
						/* translators: %s: work title */
						esc_html__( 'Back to %s', 'nitrodo' ),
						esc_html( (string) get_the_title( $work ) )
					);
					?>
				</a>
			</nav>
		<?php endif; ?>

		<main class="nitro-reader__page">
			<h1 style="font-size:1.6rem"><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</main>

		<?php nitrodo_support_panel( (int) get_post_field( 'post_author', $work ? $work->ID : 0 ) ); ?>

		<nav class="nitro-reader__nav" aria-label="<?php esc_attr_e( 'Chapter navigation', 'nitrodo' ); ?>">
			<?php
			$siblings = $work
				? wp_list_pluck(
					get_posts(
						array(
							'post_type'      => 'nitrodo_chapter',
							'post_parent'    => $work->ID,
							'post_status'    => 'publish',
							'posts_per_page' => -1,
							'orderby'        => 'menu_order',
							'order'          => 'ASC',
							'fields'         => 'ids',
						)
					),
					null
				)
				: array();
			$current  = array_search( get_the_ID(), $siblings, true );
			$prev     = false !== $current && $current > 0 ? $siblings[ $current - 1 ] : null;
			$next     = false !== $current && $current < count( $siblings ) - 1 ? $siblings[ $current + 1 ] : null;

			echo $prev
				? '<a class="nitro-btn nitro-btn--ghost" href="' . esc_url( (string) get_permalink( $prev ) ) . '">' . esc_html__( 'Previous', 'nitrodo' ) . '</a>'
				: '<span></span>';
			echo $next
				? '<a class="nitro-btn nitro-btn--purple" href="' . esc_url( (string) get_permalink( $next ) ) . '">' . esc_html__( 'Next chapter', 'nitrodo' ) . '</a>'
				: '<span></span>';
			?>
		</nav>

		<div class="nitro-reader__controls">
			<button type="button" data-nitrodo-reader="font" class="nitro-btn nitro-btn--ghost" style="padding:8px 16px">A&plusmn;</button>
			<button type="button" data-nitrodo-reader="mode" class="nitro-btn nitro-btn--ghost" style="padding:8px 16px"><?php esc_html_e( 'Theme', 'nitrodo' ); ?></button>
		</div>
	</div>
	<?php
endwhile;

get_footer();
