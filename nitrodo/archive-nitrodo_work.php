<?php
/**
 * Quadrant gate + Netflix layout for a vertical archive.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();

$vertical = get_query_var( 'nitrodo_vertical' ) ?: 'book';
?>
<main class="nitro-container">

	<?php if ( ! $vertical ) : ?>
		<?php nitrodo_quadrant(); ?>
	<?php else : ?>

		<?php
		// Hero billboard: top-trending work in this vertical.
		$hero = new WP_Query(
			array(
				'post_type'      => 'nitrodo_work',
				'posts_per_page' => 1,
				'meta_key'       => 'nitrodo_trend_score',
				'orderby'        => 'meta_value_num',
				'order'          => 'DESC',
				'tax_query'      => array(
					array(
						'taxonomy' => 'nitrodo_vertical',
						'field'    => 'slug',
						'terms'    => $vertical,
					),
				),
				'no_found_rows'  => true,
			)
		);
		if ( $hero->have_posts() ) :
			$hero->the_post();
			$cover = get_the_post_thumbnail_url( get_the_ID(), 'nitrodo-billboard' );
			?>
			<section class="nitro-hero" <?php echo $cover ? 'style="background-image:url(' . esc_url( $cover ) . ')"' : ''; ?>>
				<div class="nitro-hero__inner">
					<h1 style="font-size:clamp(2rem,5vw,3.5rem);margin:0 0 8px"><?php the_title(); ?></h1>
					<p style="max-width:52ch"><?php echo esc_html( wp_trim_words( get_the_excerpt(), 32 ) ); ?></p>
					<p>
						<a class="nitro-btn nitro-btn--purple" href="<?php the_permalink(); ?>"><?php esc_html_e( 'Start reading', 'nitrodo' ); ?></a>
						<a class="nitro-btn nitro-btn--ghost" href="<?php the_permalink(); ?>"><?php esc_html_e( 'More info', 'nitrodo' ); ?></a>
					</p>
				</div>
			</section>
			<?php
			wp_reset_postdata();
		endif;

		nitrodo_rail( __( 'Trending now', 'nitrodo' ), array( 'tax_query' => array( array( 'taxonomy' => 'nitrodo_vertical', 'field' => 'slug', 'terms' => $vertical ) ), 'meta_key' => 'nitrodo_trend_score', 'orderby' => 'meta_value_num' ) );
		nitrodo_rail( __( 'New chapters', 'nitrodo' ), array( 'tax_query' => array( array( 'taxonomy' => 'nitrodo_vertical', 'field' => 'slug', 'terms' => $vertical ) ), 'orderby' => 'modified' ) );
		nitrodo_rail( __( 'Staff picks', 'nitrodo' ), array( 'tax_query' => array( array( 'taxonomy' => 'nitrodo_vertical', 'field' => 'slug', 'terms' => $vertical ) ), 'meta_key' => 'nitrodo_staff_pick', 'meta_value' => '1' ) );
		?>

	<?php endif; ?>
</main>
<?php
get_footer();
