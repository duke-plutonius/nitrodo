<?php
/**
 * Creator studio page (purple context). Shortcode renders the studio app.
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

get_header();
?>
<main class="nitro-container nitro-studio-grid">
	<nav class="nitro-studio-nav" aria-label="<?php esc_attr_e( 'Studio sections', 'nitrodo' ); ?>">
		<a class="is-active" href="#dashboard"><?php esc_html_e( 'Dashboard', 'nitrodo' ); ?></a>
		<a href="#works"><?php esc_html_e( 'My works', 'nitrodo' ); ?></a>
		<a href="#support"><?php esc_html_e( 'Support & crowdfund', 'nitrodo' ); ?></a>
		<a href="#audience"><?php esc_html_e( 'Audience', 'nitrodo' ); ?></a>
	</nav>
	<div>
		<h1><?php esc_html_e( 'Creator Studio', 'nitrodo' ); ?></h1>

		<section id="dashboard" class="nitro-card" style="margin:16px 0">
			<h2><?php esc_html_e( 'Overview', 'nitrodo' ); ?></h2>
			<?php echo do_shortcode( '[nitrodo_studio_dashboard]' ); ?>
		</section>

		<section id="works" class="nitro-card" style="margin:16px 0">
			<h2><?php esc_html_e( 'My works', 'nitrodo' ); ?></h2>
			<p>
				<a class="nitro-btn nitro-btn--purple" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=nitrodo_work' ) ); ?>"><?php esc_html_e( 'New work', 'nitrodo' ); ?></a>
			</p>
			<?php echo do_shortcode( '[nitrodo_studio_works]' ); ?>
		</section>

		<section id="support" class="nitro-card" style="margin:16px 0">
			<h2><?php esc_html_e( 'Support & crowdfund', 'nitrodo' ); ?></h2>
			<?php echo do_shortcode( '[nitrodo_studio_support_form]' ); ?>
		</section>

		<section id="audience" class="nitro-card" style="margin:16px 0">
			<h2><?php esc_html_e( 'Audience', 'nitrodo' ); ?></h2>
			<?php echo do_shortcode( '[nitrodo_studio_audience]' ); ?>
		</section>
	</div>
</main>
<?php
get_footer();
