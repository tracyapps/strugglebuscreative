<?php
/**
 * Projects panel.
 *
 * Override in: your-theme/sbc-client-portal/partials/projects.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sbcp-panel">
	<div class="sbcp-panel-head">
		<div>
			<p class="sbcp-kicker"><?php esc_html_e( 'Route map', 'sbc-client-portal' ); ?></p>
			<h2><?php esc_html_e( 'Projects in motion', 'sbc-client-portal' ); ?></h2>
		</div>
	</div>
	<?php if ( empty( $projects ) ) : ?>
		<p class="sbcp-empty"><?php esc_html_e( 'No active projects yet. Beautifully quiet, possibly suspicious.', 'sbc-client-portal' ); ?></p>
	<?php else : ?>
		<div class="sbcp-project-grid">
			<?php foreach ( $projects as $project ) : ?>
				<?php
				$client_id = (int) SBCP_Client_Portal::get_meta( $project->ID, '_sbcp_client_id', 0 );
				$due       = SBCP_Client_Portal::get_meta( $project->ID, '_sbcp_due_date', '' );
				$focus     = SBCP_Client_Portal::get_project_focus( $project );
				?>
				<article class="sbcp-project">
					<div class="sbcp-chip"><?php echo esc_html( SBCP_Client_Portal::pretty_status( SBCP_Client_Portal::get_meta( $project->ID, '_sbcp_status', 'in-motion' ) ) ); ?></div>
					<h3><?php echo esc_html( get_the_title( $project ) ); ?></h3>
					<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $project->post_content ), 22 ) ); ?></p>
					<div class="sbcp-project-focus">
						<strong><?php echo esc_html( $focus['title'] ?? __( 'Current focus', 'sbc-client-portal' ) ); ?></strong>
						<span><?php echo esc_html( $focus['meta'] ?? '' ); ?></span>
					</div>
					<footer>
						<span><?php echo $client_id ? esc_html( get_the_title( $client_id ) ) : esc_html__( 'No client linked', 'sbc-client-portal' ); ?></span>
						<?php if ( $due ) : ?>
							<time datetime="<?php echo esc_attr( $due ); ?>"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $due ) ) ); ?></time>
						<?php endif; ?>
					</footer>
					<a class="sbcp-project-link" href="<?php echo esc_url( add_query_arg( 'sbcp_project', $project->ID ) ); ?>"><?php esc_html_e( 'Open review room', 'sbc-client-portal' ); ?></a>
				</article>
			<?php endforeach; ?>
		</div>
	<?php endif; ?>
</section>
