<?php
/**
 * Studio shortcodes rendered inside page-create.php.
 *
 * @package nitrodo-core
 */

declare( strict_types = 1 );

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

final class Nitrodo_Core_Shortcodes {

	public static function init(): void {
		add_shortcode( 'nitrodo_studio_dashboard', array( __CLASS__, 'dashboard' ) );
		add_shortcode( 'nitrodo_studio_works', array( __CLASS__, 'works' ) );
		add_shortcode( 'nitrodo_studio_support_form', array( __CLASS__, 'support_form' ) );
		add_shortcode( 'nitrodo_studio_audience', array( __CLASS__, 'audience' ) );
	}

	private static function guard(): string {
		if ( ! is_user_logged_in() ) {
			return '<p>' . esc_html__( 'Please log in to use the studio.', 'nitrodo-core' ) . '</p>';
		}
		return '';
	}

	public static function dashboard(): string {
		if ( $early = self::guard() ) {
			return $early;
		}
		$works = count_user_posts( get_current_user_id(), 'nitrodo_work' );
		return '<p>' . sprintf( esc_html__( 'You have published %d work(s).', 'nitrodo-core' ), (int) $works ) . '</p>';
	}

	public static function works(): string {
		if ( $early = self::guard() ) {
			return $early;
		}
		$query = new WP_Query(
			array(
				'post_type'      => 'nitrodo_work',
				'author'         => get_current_user_id(),
				'post_status'    => array( 'publish', 'draft' ),
				'posts_per_page' => 50,
			)
		);
		$out = '<ul>';
		while ( $query->have_posts() ) {
			$query->the_post();
			$out .= '<li><a href="' . esc_url( (string) get_permalink() ) . '">' . esc_html( (string) get_the_title() ) . '</a> (' . esc_html( get_post_status() ) . ')</li>';
		}
		wp_reset_postdata();
		return $out . '</ul>';
	}

	public static function support_form(): string {
		if ( $early = self::guard() ) {
			return $early;
		}
		$user_id = get_current_user_id();
		$val     = fn( string $key ): string => (string) get_user_meta( $user_id, $key, true );

		ob_start();
		?>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="nitrodo_support_save">
			<?php wp_nonce_field( 'nitrodo_support_save', 'nitrodo_support_nonce' ); ?>
			<p><label><?php esc_html_e( 'Crowdfund URL (Kickstarter, Ko-fi, Patreon…)', 'nitrodo-core' ); ?><br>
				<input style="width:100%" type="url" name="nitrodo_crowdfund_url" value="<?php echo esc_attr( $val( 'nitrodo_crowdfund_url' ) ); ?>"></label></p>
			<p><label><?php esc_html_e( 'Link label', 'nitrodo-core' ); ?><br>
				<input style="width:100%" type="text" name="nitrodo_crowdfund_label" value="<?php echo esc_attr( $val( 'nitrodo_crowdfund_label' ) ); ?>"></label></p>
			<p><label><?php esc_html_e( 'Funding goal (optional)', 'nitrodo-core' ); ?><br>
				<input type="number" name="nitrodo_crowdfund_goal" value="<?php echo esc_attr( $val( 'nitrodo_crowdfund_goal' ) ); ?>"></label></p>
			<p><label><?php esc_html_e( 'Progress % (self-reported)', 'nitrodo-core' ); ?><br>
				<input type="number" min="0" max="100" name="nitrodo_crowdfund_progress" value="<?php echo esc_attr( $val( 'nitrodo_crowdfund_progress' ) ); ?>"></label></p>
			<p><label><?php esc_html_e( 'Tip jar URL', 'nitrodo-core' ); ?><br>
				<input style="width:100%" type="url" name="nitrodo_tip_url" value="<?php echo esc_attr( $val( 'nitrodo_tip_url' ) ); ?>"></label></p>
			<p><label><?php esc_html_e( 'Wallet address / ENS (optional)', 'nitrodo-core' ); ?><br>
				<input style="width:100%" type="text" name="nitrodo_wallet_address" value="<?php echo esc_attr( $val( 'nitrodo_wallet_address' ) ); ?>"></label></p>
			<p><button class="nitro-btn nitro-btn--purple" type="submit"><?php esc_html_e( 'Save', 'nitrodo-core' ); ?></button></p>
		</form>
		<?php
		return (string) ob_get_clean();
	}

	public static function audience(): string {
		if ( $early = self::guard() ) {
			return $early;
		}
		global $wpdb;
		$followers = (int) $wpdb->get_var(
			$wpdb->prepare(
				"SELECT COUNT(*) FROM {$wpdb->prefix}nitrodo_follows WHERE object_type = 'author' AND object_id = %d",
				get_current_user_id()
			)
		);
		return '<p>' . sprintf( esc_html__( 'Followers: %d', 'nitrodo-core' ), $followers ) . '</p>';
	}
}

Nitrodo_Core_Shortcodes::init();
