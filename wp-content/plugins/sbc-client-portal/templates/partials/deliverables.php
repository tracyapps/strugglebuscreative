<?php
/**
 * Deliverables panel.
 *
 * Override in: your-theme/sbc-client-portal/partials/deliverables.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sbcp-panel">
	<p class="sbcp-kicker"><?php esc_html_e( 'Cargo', 'sbc-client-portal' ); ?></p>
	<h2><?php esc_html_e( 'Deliverables', 'sbc-client-portal' ); ?></h2>
	<?php if ( empty( $items ) ) : ?>
		<p class="sbcp-empty"><?php esc_html_e( 'No deliverables posted yet.', 'sbc-client-portal' ); ?></p>
	<?php else : ?>
		<ul class="sbcp-deliverables">
			<?php foreach ( $items as $item ) : ?>
				<?php
				$asset_url       = SBCP_Client_Portal::get_meta( $item->ID, '_sbcp_asset_url', '' );
				$due             = SBCP_Client_Portal::get_meta( $item->ID, '_sbcp_due_date', '' );
				$approval_status = SBCP_Client_Portal::get_meta( $item->ID, '_sbcp_approval_status', 'pending' );
				$attachment_ids  = SBCP_Client_Portal::get_deliverable_attachment_ids( $item->ID, ! current_user_can( 'sbcp_view_internal' ) );
				$final_id        = (int) SBCP_Client_Portal::get_meta( $item->ID, '_sbcp_final_attachment_id', 0 );
				$upload_log      = SBCP_Client_Portal::get_attachment_log( $item->ID );
				$history         = SBCP_Client_Portal::get_approval_history( $item->ID );
				if ( ! current_user_can( 'sbcp_view_internal' ) && $upload_log ) {
					$visible_ids = array_map( 'absint', $attachment_ids );
					$upload_log  = array_values(
						array_filter(
							$upload_log,
							function ( $entry ) use ( $visible_ids ) {
								return in_array( absint( $entry['attachment_id'] ?? 0 ), $visible_ids, true );
							}
						)
					);
				}
				?>
				<li>
					<div>
						<strong><?php echo esc_html( get_the_title( $item ) ); ?></strong>
						<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( SBCP_Client_Portal::get_meta( $item->ID, '_sbcp_status', 'drafting' ) ) ); ?> / <?php echo esc_html( SBCP_Client_Portal::pretty_status( $approval_status ) ); ?></span>
					</div>
					<?php if ( $due ) : ?>
						<time datetime="<?php echo esc_attr( $due ); ?>"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $due ) ) ); ?></time>
					<?php endif; ?>
					<?php if ( $asset_url ) : ?>
						<a href="<?php echo esc_url( $asset_url ); ?>"><?php esc_html_e( 'Open', 'sbc-client-portal' ); ?></a>
					<?php endif; ?>
					<?php if ( $final_id ) : ?>
						<a class="sbcp-final-link" href="<?php echo esc_url( wp_get_attachment_url( $final_id ) ); ?>"><?php esc_html_e( 'Final approved file', 'sbc-client-portal' ); ?></a>
					<?php endif; ?>
					<?php if ( $upload_log || $attachment_ids || $history ) : ?>
						<details class="sbcp-history">
							<summary><?php esc_html_e( 'Versions and decisions', 'sbc-client-portal' ); ?></summary>
							<?php if ( $upload_log || $attachment_ids ) : ?>
								<div class="sbcp-history-group">
									<strong><?php esc_html_e( 'Uploads', 'sbc-client-portal' ); ?></strong>
									<ol>
										<?php if ( $upload_log ) : ?>
											<?php foreach ( $upload_log as $index => $entry ) : ?>
												<?php
												$attachment_id = absint( $entry['attachment_id'] ?? 0 );
												$user          = get_userdata( absint( $entry['user_id'] ?? 0 ) );
												?>
												<li>
													<a href="<?php echo esc_url( wp_get_attachment_url( $attachment_id ) ); ?>"><?php echo esc_html( sprintf( __( 'Version %d', 'sbc-client-portal' ), $index + 1 ) ); ?></a>
													<span><?php echo esc_html( $user ? $user->display_name : __( 'Unknown user', 'sbc-client-portal' ) ); ?></span>
													<?php if ( ! empty( $entry['created_at'] ) ) : ?>
														<time datetime="<?php echo esc_attr( $entry['created_at'] ); ?>"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $entry['created_at'] ) ) ); ?></time>
													<?php endif; ?>
													<?php if ( ! empty( $entry['note'] ) ) : ?>
														<small><?php echo esc_html( $entry['note'] ); ?></small>
													<?php endif; ?>
												</li>
											<?php endforeach; ?>
										<?php else : ?>
											<?php foreach ( $attachment_ids as $index => $attachment_id ) : ?>
												<li><a href="<?php echo esc_url( wp_get_attachment_url( $attachment_id ) ); ?>"><?php echo esc_html( sprintf( __( 'Version %d', 'sbc-client-portal' ), $index + 1 ) ); ?></a></li>
											<?php endforeach; ?>
										<?php endif; ?>
									</ol>
								</div>
							<?php endif; ?>
							<?php if ( $history ) : ?>
								<div class="sbcp-history-group">
									<strong><?php esc_html_e( 'Approval history', 'sbc-client-portal' ); ?></strong>
									<ol>
										<?php foreach ( $history as $entry ) : ?>
											<?php $user = get_userdata( absint( $entry['user_id'] ?? 0 ) ); ?>
											<li>
												<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( $entry['decision'] ?? '' ) ); ?></span>
												<span><?php echo esc_html( $user ? $user->display_name : __( 'Unknown user', 'sbc-client-portal' ) ); ?></span>
												<?php if ( ! empty( $entry['created_at'] ) ) : ?>
													<time datetime="<?php echo esc_attr( $entry['created_at'] ); ?>"><?php echo esc_html( date_i18n( get_option( 'date_format' ), strtotime( $entry['created_at'] ) ) ); ?></time>
												<?php endif; ?>
												<?php if ( ! empty( $entry['note'] ) ) : ?>
													<small><?php echo esc_html( $entry['note'] ); ?></small>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ol>
								</div>
							<?php endif; ?>
						</details>
					<?php endif; ?>
					<?php if ( current_user_can( 'sbcp_approve_deliverables' ) && SBCP_Client_Portal::is_deliverable_client_visible( $item->ID ) ) : ?>
						<form class="sbcp-inline-form" method="post">
							<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
							<input type="hidden" name="sbcp_action" value="approve_deliverable">
							<input type="hidden" name="deliverable_id" value="<?php echo esc_attr( (string) $item->ID ); ?>">
							<textarea name="approval_note" rows="2" placeholder="<?php esc_attr_e( 'Optional note', 'sbc-client-portal' ); ?>"></textarea>
							<div>
								<button class="sbcp-mini-button" type="submit" name="decision" value="approved"><?php esc_html_e( 'Approve', 'sbc-client-portal' ); ?></button>
								<button class="sbcp-mini-button sbcp-mini-button--light" type="submit" name="decision" value="needs-revision"><?php esc_html_e( 'Revise', 'sbc-client-portal' ); ?></button>
							</div>
						</form>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php endif; ?>
</section>
