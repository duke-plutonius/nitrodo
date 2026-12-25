<?php
/**
 * Single work page: detail + chapter list + support panel.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main class="nitro-container" style="padding-block:48px">
		<div style="display:grid;grid-template-columns:minmax(180px,260px) 1fr;gap:40px" class="nitro-work-hero">
			<div><?php the_post_thumbnail( 'nitrodo-cover', array( 'class' => 'nitro-work-card__cover' ) ); ?></div>
			<div>
				<h1 style="margin:0 0 8px"><?php the_title(); ?></h1>
				<p style="color:#6b7280">
					<?php
					printf(
						/* translators: %s: author name */
						esc_html__( 'by %s', 'nitrodo' ),
						'<a href="' . esc_url( (string) get_author_posts_url( (int) get_post_field( 'post_author' ) ) ) . '">' . esc_html( (string) get_the_author() ) . '</a>'
					);
					?>
				</p>
				<div class="nitro-reader__page"><?php the_content(); ?></div>
			</div>
		</div>

		<h2><?php esc_html_e( 'Chapters', 'nitrodo' ); ?></h2>
		<ol>
			<?php
			$chapters = get_children(
				array(
					'post_parent'    => get_the_ID(),
					'post_type'      => 'nitrodo_chapter',
					'posts_per_page' => -1,
					'orderby'        => 'menu_order',
					'order'          => 'ASC',
				)
			);
			foreach ( $chapters as $chapter ) {
				$access = (string) get_post_meta( $chapter->ID, 'nitrodo_access', true ) ?: 'free';
				printf(
					'<li style="margin:10px 0"><a href="%s">%s</a> <span class="nitro-work-card__meta">%s</span></li>',
					esc_url( (string) get_permalink( $chapter ) ),
					esc_html( (string) get_the_title( $chapter ) ),
					esc_html( 'free' === $access ? '' : ucwords( $access ) )
				);
			}
			if ( ! $chapters ) {
				echo '<li>' . esc_html__( 'No chapters published yet.', 'nitrodo' ) . '</li>';
			}
			?>
		</ol>

		<?php nitrodo_support_panel(); ?>
	</main>
	<?php
endwhile;

get_footer();
