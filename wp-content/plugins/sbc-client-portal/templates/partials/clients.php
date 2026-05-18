<?php
/**
 * Assigned clients panel.
 *
 * Override in: your-theme/sbc-client-portal/partials/clients.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sbcp-panel">
	<p class="sbcp-kicker"><?php esc_html_e( 'Client lanes', 'sbc-client-portal' ); ?></p>
	<h2><?php esc_html_e( 'Who is on board', 'sbc-client-portal' ); ?></h2>
	<?php if ( empty( $clients ) ) : ?>
		<p class="sbcp-empty"><?php esc_html_e( 'No clients assigned yet. A controller can hand you the keys.', 'sbc-client-portal' ); ?></p>
	<?php else : ?>
		<ul class="sbcp-list">
			<?php foreach ( $clients as $client ) : ?>
				<li>
					<span><?php echo esc_html( get_the_title( $client ) ); ?></span>
					<small><?php echo esc_html( SBCP_Client_Portal::pretty_status( SBCP_Client_Portal::get_meta( $client->ID, '_sbcp_status', 'active' ) ) ); ?></small>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
