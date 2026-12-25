<?php
/**
 * Support / crowdfunding panel (V1: external destinations only).
 * Expects nitrodo_support_author (int).
 *
 * @package nitrodo
 */

declare( strict_types = 1 );

$author_id = (int) get_query_var( 'nitrodo_support_author' );
if ( ! $author_id ) {
	return;
}

$author   = get_userdata( $author_id );
$cf_url   = (string) get_user_meta( $author_id, 'nitrodo_crowdfund_url', true );
$cf_label = (string) get_user_meta( $author_id, 'nitrodo_crowdfund_label', true ) ?: __( 'Fund this project', 'nitrodo' );
$goal     = (int) get_user_meta( $author_id, 'nitrodo_crowdfund_goal', true );
$progress = min( 100, (int) get_user_meta( $author_id, 'nitrodo_crowdfund_progress', true ) );
$tip_url  = (string) get_user_meta( $author_id, 'nitrodo_tip_url', true );
$wallet   = (string) get_user_meta( $author_id, 'nitrodo_wallet_address', true );

if ( ! $cf_url && ! $tip_url && ! $wallet ) {
	return;
}
?>
<section class="nitro-support">
	<h2 style="margin:0 0 8px;font-size:1.1rem">
		<?php
		printf(
			/* translators: %s: author name */
			esc_html__( 'Support %s', 'nitrodo' ),
			esc_html( $author ? $author->display_name : '' )
		);
		?>
	</h2>

	<?php if ( $cf_url ) : ?>
		<?php if ( $goal > 0 ) : ?>
			<div class="nitro-support__goal" role="progressbar" aria-valuenow="<?php echo esc_attr( (string) $progress ); ?>" aria-valuemin="0" aria-valuemax="100">
				<span style="width:<?php echo esc_attr( (string) $progress ); ?>%"></span>
			</div>
			<p style="font-size:.85rem;margin:0">
				<?php
				printf(
					/* translators: 1: percent, 2: goal */
					esc_html__( '%1$d%% toward a %2$s goal', 'nitrodo' ),
					(int) $progress,
					wp_kses_post( number_format_i18n( $goal ) )
				);
				?>
			</p>
		<?php endif; ?>
		<p style="margin:14px 0 0">
			<a class="nitro-btn nitro-btn--purple" href="<?php echo esc_url( $cf_url ); ?>" target="_blank" rel="noopener nofollow"><?php echo esc_html( $cf_label ); ?></a>
		</p>
	<?php endif; ?>

	<?php if ( $tip_url ) : ?>
		<p style="margin:14px 0 0">
			<a class="nitro-btn nitro-btn--ghost" href="<?php echo esc_url( $tip_url ); ?>" target="_blank" rel="noopener nofollow"><?php esc_html_e( 'Leave a tip', 'nitrodo' ); ?></a>
		</p>
	<?php endif; ?>

	<?php if ( $wallet ) : ?>
		<p style="margin:14px 0 0;font-size:.85rem">
			<span style="color:#6b7280"><?php esc_html_e( 'Wallet:', 'nitrodo' ); ?></span>
			<code id="nitrodo-wallet"><?php echo esc_html( $wallet ); ?></code>
			<button type="button" class="nitro-btn nitro-btn--ghost" style="padding:4px 12px;font-size:.75rem" onclick="navigator.clipboard.writeText(document.getElementById('nitrodo-wallet').textContent)"><?php esc_html_e( 'Copy', 'nitrodo' ); ?></button>
		</p>
	<?php endif; ?>

	<p class="nitro-support__note">
		<?php esc_html_e( 'Crowdfunding and tips are managed externally by the creator. Nitrodo does not hold, guarantee, or process these funds.', 'nitrodo' ); ?>
	</p>
</section>
