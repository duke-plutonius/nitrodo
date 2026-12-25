<?php
/**
 * Author profile: details, works carousel, posts carousel.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();

$author = get_queried_object();
if ( ! $author instanceof WP_User ) {
	get_template_part( 'index' );
	return;
}

$author_id   = (int) $author->ID;
$description = get_the_author_meta( 'description', $author_id );
?>
<main class="nitro-container" style="padding-block:48px">

	<section class="nitro-author-hero" style="display:grid;grid-template-columns:auto 1fr;gap:24px;align-items:center;margin-bottom:40px">
		<div style="width:96px;height:96px;border-radius:999px;overflow:hidden;background:#241542">
			<?php echo get_avatar( $author_id, 96, '', esc_attr( $author->display_name ), array( 'class' => 'nitro-author-avatar' ) ); ?>
		</div>
		<div>
			<h1 style="margin:0 0 6px"><?php echo esc_html( $author->display_name ); ?></h1>
			<?php if ( $description ) : ?>
				<p style="max-width:64ch;color:#6b7280;margin:0"><?php echo esc_html( $description ); ?></p>
			<?php endif; ?>
			<p style="margin:10px 0 0">
				<?php
				$website = get_the_author_meta( 'user_url', $author_id );
				if ( $website ) {
					printf( '<a href="%s" target="_blank" rel="noopener nofollow">%s</a> ', esc_url( $website ), esc_html__( 'Website', 'nitrodo' ) );
				}
				?>
			</p>
		</div>
	</section>

	<?php
	// Works carousel.
	$works = new WP_Query(
		array(
			'post_type'      => 'nitrodo_work',
			'post_status'    => 'publish',
			'author'         => $author_id,
			'posts_per_page' => 24,
			'no_found_rows'  => true,
		)
	);
	if ( $works->have_posts() ) {
		set_query_var( 'nitrodo_rail_title', __( 'Works', 'nitrodo' ) );
		set_query_var( 'nitrodo_rail_query', $works );
		get_template_part( 'template-parts/rail' );
	} else {
		echo '<p>' . esc_html__( 'No published works yet.', 'nitrodo' ) . '</p>';
	}

	// Blog posts carousel.
	$posts_q = new WP_Query(
		array(
			'post_type'      => 'post',
			'post_status'    => 'publish',
			'author'         => $author_id,
			'posts_per_page' => 24,
			'no_found_rows'  => true,
		)
	);
	if ( $posts_q->have_posts() ) :
		?>
		<section class="nitro-rail">
			<h2 class="nitro-rail__title"><?php esc_html_e( 'Posts', 'nitrodo' ); ?></h2>
			<div class="nitro-rail__track">
				<?php
				while ( $posts_q->have_posts() ) :
					$posts_q->the_post();
					?>
					<a class="nitro-work-card" href="<?php the_permalink(); ?>">
						<div class="nitro-work-card__cover">
							<?php
							if ( has_post_thumbnail() ) {
								the_post_thumbnail( 'nitrodo-cover', array( 'loading' => 'lazy', 'alt' => esc_attr( (string) get_the_title() ) ) );
							} else {
								echo '<div style="display:flex;align-items:center;justify-content:center;height:100%;font-size:2rem">&infin;</div>';
							}
							?>
						</div>
						<p class="nitro-work-card__title"><?php the_title(); ?></p>
						<p class="nitro-work-card__meta"><?php echo esc_html( get_the_date() ); ?></p>
					</a>
					<?php
				endwhile;
				wp_reset_postdata();
				?>
			</div>
		</section>
		<?php
	endif;

	// Support panel for this author.
	nitrodo_support_panel( $author_id );
	?>
</main>
<?php
get_footer();
