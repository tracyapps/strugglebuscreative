<?php
/**
 * Focused project review/detail screen.
 *
 * Override in: your-theme/sbc-client-portal/partials/project-detail.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$back_url    = remove_query_arg( array( 'sbcp_project', 'sbcp_deliverable', 'sbcp_status' ) );
$is_internal = current_user_can( 'sbcp_view_internal' );
?>
<section class="sbcp-project-detail">
	<header class="sbcp-detail-header">
		<a class="sbcp-back-link" href="<?php echo esc_url( $back_url ); ?>"><?php esc_html_e( 'Back to dashboard', 'sbc-client-portal' ); ?></a>
		<p class="sbcp-kicker"><?php echo $client_id ? esc_html( get_the_title( $client_id ) ) : esc_html__( 'Project', 'sbc-client-portal' ); ?></p>
		<h2><?php echo esc_html( get_the_title( $project ) ); ?></h2>
		<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $project->post_content ), 36 ) ); ?></p>
	</header>

	<?php
	SBCP_Client_Portal::render_project_timeline( $project, $timeline_events ?? array() );
	SBCP_Client_Portal::render_project_focus( $project, $focus ?? array() );
	?>

	<div class="sbcp-review-layout">
		<aside class="sbcp-review-nav">
			<section class="sbcp-panel">
				<p class="sbcp-kicker"><?php esc_html_e( 'Review items', 'sbc-client-portal' ); ?></p>
				<h3><?php esc_html_e( 'Deliverables', 'sbc-client-portal' ); ?></h3>
				<?php if ( empty( $deliverables ) ) : ?>
					<p class="sbcp-empty"><?php esc_html_e( 'No deliverables are attached to this project yet.', 'sbc-client-portal' ); ?></p>
				<?php else : ?>
					<ul class="sbcp-review-list">
						<?php foreach ( $deliverables as $deliverable ) : ?>
							<?php
							$is_selected = $selected_deliverable && (int) $selected_deliverable->ID === (int) $deliverable->ID;
							$status      = SBCP_Client_Portal::get_meta( $deliverable->ID, '_sbcp_approval_status', 'pending' );
							?>
							<li>
								<a class="<?php echo $is_selected ? 'is-active' : ''; ?>" href="<?php echo esc_url( add_query_arg( array( 'sbcp_project' => $project->ID, 'sbcp_deliverable' => $deliverable->ID ) ) ); ?>">
									<strong><?php echo esc_html( get_the_title( $deliverable ) ); ?></strong>
									<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( $status ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</section>

			<section class="sbcp-panel">
				<p class="sbcp-kicker"><?php esc_html_e( 'All feedback', 'sbc-client-portal' ); ?></p>
				<h3><?php esc_html_e( 'Collated threads', 'sbc-client-portal' ); ?></h3>
				<?php if ( empty( $feedback ) ) : ?>
					<p class="sbcp-empty"><?php esc_html_e( 'No feedback has been posted yet.', 'sbc-client-portal' ); ?></p>
				<?php else : ?>
					<div class="sbcp-feedback-feed">
						<?php foreach ( $feedback as $message ) : ?>
							<?php
							$message_deliverable_id = (int) SBCP_Client_Portal::get_meta( $message->ID, '_sbcp_deliverable_id', 0 );
							$message_attachment_id  = (int) SBCP_Client_Portal::get_meta( $message->ID, '_sbcp_attachment_id', 0 );
							?>
							<article class="sbcp-feedback-item">
								<header>
									<strong><?php echo esc_html( get_the_title( $message ) ); ?></strong>
									<span><?php echo esc_html( get_the_author_meta( 'display_name', $message->post_author ) ); ?></span>
								</header>
								<?php if ( $message_deliverable_id ) : ?>
									<small><?php echo esc_html( get_the_title( $message_deliverable_id ) ); ?><?php echo $message_attachment_id ? ' / ' . esc_html( get_the_title( $message_attachment_id ) ) : ''; ?></small>
								<?php endif; ?>
								<div><?php echo wp_kses_post( wpautop( $message->post_content ) ); ?></div>
								<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $message ) ); ?>"><?php echo esc_html( get_the_date( '', $message ) ); ?></time>
							</article>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</section>
		</aside>

		<main class="sbcp-review-main">
			<?php if ( ! $selected_deliverable ) : ?>
				<section class="sbcp-panel">
					<h3><?php esc_html_e( 'Nothing selected yet.', 'sbc-client-portal' ); ?></h3>
					<p class="sbcp-empty"><?php esc_html_e( 'Choose a deliverable to view files, post feedback, or make an approval decision.', 'sbc-client-portal' ); ?></p>
				</section>
			<?php else : ?>
				<?php
				$latest_id      = (int) SBCP_Client_Portal::get_meta( $selected_deliverable->ID, '_sbcp_latest_attachment_id', 0 );
				$final_id       = (int) SBCP_Client_Portal::get_meta( $selected_deliverable->ID, '_sbcp_final_attachment_id', 0 );
				$asset_url      = SBCP_Client_Portal::get_meta( $selected_deliverable->ID, '_sbcp_asset_url', '' );
				$status         = SBCP_Client_Portal::get_meta( $selected_deliverable->ID, '_sbcp_status', 'drafting' );
				$proof_file_ids = SBCP_Client_Portal::get_deliverable_attachment_ids( $selected_deliverable->ID, ! $is_internal );
				$upload_log     = SBCP_Client_Portal::get_attachment_log( $selected_deliverable->ID );
				$history        = SBCP_Client_Portal::get_approval_history( $selected_deliverable->ID );
				$can_edit_files = $is_internal && ! SBCP_Client_Portal::is_deliverable_locked_for_upload( $selected_deliverable->ID );

				if ( ! $is_internal && $upload_log ) {
					$visible_ids = array_map( 'absint', $proof_file_ids );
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
				<section class="sbcp-panel sbcp-review-stage">
					<p class="sbcp-kicker"><?php esc_html_e( 'Review', 'sbc-client-portal' ); ?></p>
					<h3><?php echo esc_html( get_the_title( $selected_deliverable ) ); ?></h3>
					<p><?php echo esc_html( wp_trim_words( wp_strip_all_tags( $selected_deliverable->post_content ), 28 ) ); ?></p>

					<?php if ( $proof_file_ids || $asset_url ) : ?>
						<div class="sbcp-proof-set">
							<?php foreach ( $proof_file_ids as $index => $attachment_id ) : ?>
								<?php
								$file_url = wp_get_attachment_url( $attachment_id );
								$mime     = get_post_mime_type( $attachment_id );
								$title    = get_the_title( $attachment_id );
								if ( ! $file_url ) {
									continue;
								}
								?>
								<article class="sbcp-proof-file">
									<header>
										<strong><?php echo esc_html( $title ? $title : sprintf( __( 'Proof file %d', 'sbc-client-portal' ), $index + 1 ) ); ?></strong>
										<a href="<?php echo esc_url( $file_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open', 'sbc-client-portal' ); ?></a>
									</header>
									<?php if ( wp_attachment_is_image( $attachment_id ) ) : ?>
										<img src="<?php echo esc_url( $file_url ); ?>" alt="<?php echo esc_attr( $title ); ?>">
									<?php elseif ( 'application/pdf' === $mime ) : ?>
										<iframe src="<?php echo esc_url( $file_url ); ?>" title="<?php echo esc_attr( $title ); ?>"></iframe>
									<?php elseif ( 0 === strpos( (string) $mime, 'video/' ) ) : ?>
										<video controls src="<?php echo esc_url( $file_url ); ?>"></video>
									<?php elseif ( 0 === strpos( (string) $mime, 'audio/' ) ) : ?>
										<audio controls src="<?php echo esc_url( $file_url ); ?>"></audio>
									<?php else : ?>
										<div class="sbcp-preview-frame">
											<a href="<?php echo esc_url( $file_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open file', 'sbc-client-portal' ); ?></a>
										</div>
									<?php endif; ?>
								</article>
							<?php endforeach; ?>
							<?php if ( $asset_url && empty( $proof_file_ids ) ) : ?>
								<article class="sbcp-proof-file">
									<header>
										<strong><?php esc_html_e( 'Linked proof', 'sbc-client-portal' ); ?></strong>
										<a href="<?php echo esc_url( $asset_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Open', 'sbc-client-portal' ); ?></a>
									</header>
									<iframe src="<?php echo esc_url( $asset_url ); ?>" title="<?php esc_attr_e( 'Linked proof', 'sbc-client-portal' ); ?>"></iframe>
								</article>
							<?php endif; ?>
						</div>
					<?php else : ?>
						<p class="sbcp-empty"><?php esc_html_e( 'No proof file has been uploaded yet.', 'sbc-client-portal' ); ?></p>
					<?php endif; ?>

					<div class="sbcp-review-actions">
						<?php if ( $is_internal ) : ?>
							<?php if ( $can_edit_files ) : ?>
								<form class="sbcp-composer sbcp-proof-upload" method="post" enctype="multipart/form-data">
									<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
									<input type="hidden" name="sbcp_action" value="upload_file">
									<input type="hidden" name="project_id" value="<?php echo esc_attr( (string) $project->ID ); ?>">
									<input type="hidden" name="deliverable_id" value="<?php echo esc_attr( (string) $selected_deliverable->ID ); ?>">
									<label>
										<span><?php esc_html_e( 'Add proof files', 'sbc-client-portal' ); ?></span>
										<input type="file" name="sbcp_files[]" multiple required>
									</label>
									<label>
										<span><?php esc_html_e( 'Upload note', 'sbc-client-portal' ); ?></span>
										<textarea name="upload_note" rows="2"></textarea>
									</label>
									<button class="sbcp-mini-button" type="submit"><?php esc_html_e( 'Add files to proof', 'sbc-client-portal' ); ?></button>
								</form>
							<?php else : ?>
								<p class="sbcp-empty"><?php esc_html_e( 'This proof set is locked because it has been sent to the client.', 'sbc-client-portal' ); ?></p>
							<?php endif; ?>
							<?php if ( $can_edit_files && ( $proof_file_ids || $asset_url ) ) : ?>
								<form method="post">
									<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
									<input type="hidden" name="sbcp_action" value="send_deliverable">
									<input type="hidden" name="deliverable_id" value="<?php echo esc_attr( (string) $selected_deliverable->ID ); ?>">
									<button class="sbcp-button" type="submit"><?php echo 'revision' === $status ? esc_html__( 'Send revised proof to client', 'sbc-client-portal' ) : esc_html__( 'Send proof to client', 'sbc-client-portal' ); ?></button>
								</form>
							<?php endif; ?>
						<?php endif; ?>
						<?php if ( $final_id ) : ?>
							<a class="sbcp-button sbcp-button--light" href="<?php echo esc_url( wp_get_attachment_url( $final_id ) ); ?>"><?php esc_html_e( 'Open final approved file', 'sbc-client-portal' ); ?></a>
						<?php endif; ?>
						<?php if ( current_user_can( 'sbcp_approve_deliverables' ) && SBCP_Client_Portal::is_deliverable_client_visible( $selected_deliverable->ID ) ) : ?>
							<form class="sbcp-inline-form" method="post">
								<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
								<input type="hidden" name="sbcp_action" value="approve_deliverable">
								<input type="hidden" name="deliverable_id" value="<?php echo esc_attr( (string) $selected_deliverable->ID ); ?>">
								<textarea name="approval_note" rows="3" placeholder="<?php esc_attr_e( 'Decision note', 'sbc-client-portal' ); ?>"></textarea>
								<div>
									<button class="sbcp-mini-button" type="submit" name="decision" value="approved"><?php esc_html_e( 'Approve', 'sbc-client-portal' ); ?></button>
									<button class="sbcp-mini-button sbcp-mini-button--light" type="submit" name="decision" value="needs-revision"><?php esc_html_e( 'Request revision', 'sbc-client-portal' ); ?></button>
								</div>
							</form>
						<?php endif; ?>
					</div>
				</section>

				<section class="sbcp-panel">
					<p class="sbcp-kicker"><?php esc_html_e( 'Feedback', 'sbc-client-portal' ); ?></p>
					<h3><?php esc_html_e( 'Post a comment', 'sbc-client-portal' ); ?></h3>
					<form class="sbcp-composer" method="post">
						<?php $feedback_attachment_id = ! empty( $proof_file_ids ) ? (int) end( $proof_file_ids ) : $latest_id; ?>
						<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
						<input type="hidden" name="sbcp_action" value="new_feedback">
						<input type="hidden" name="project_id" value="<?php echo esc_attr( (string) $project->ID ); ?>">
						<input type="hidden" name="deliverable_id" value="<?php echo esc_attr( (string) $selected_deliverable->ID ); ?>">
						<input type="hidden" name="attachment_id" value="<?php echo esc_attr( (string) $feedback_attachment_id ); ?>">
						<label>
							<span><?php esc_html_e( 'Subject', 'sbc-client-portal' ); ?></span>
							<input name="feedback_title" maxlength="120" placeholder="<?php esc_attr_e( 'Feedback summary', 'sbc-client-portal' ); ?>">
						</label>
						<label>
							<span><?php esc_html_e( 'Comment', 'sbc-client-portal' ); ?></span>
							<textarea name="feedback_body" rows="4" required></textarea>
						</label>
						<button class="sbcp-button" type="submit"><?php esc_html_e( 'Post feedback', 'sbc-client-portal' ); ?></button>
					</form>
				</section>

				<section class="sbcp-panel" id="sbcp-project-history">
					<p class="sbcp-kicker"><?php esc_html_e( 'History', 'sbc-client-portal' ); ?></p>
					<h3><?php esc_html_e( 'Versions and decisions', 'sbc-client-portal' ); ?></h3>
					<?php if ( empty( $upload_log ) && empty( $history ) ) : ?>
						<p class="sbcp-empty"><?php esc_html_e( 'No version or decision history yet.', 'sbc-client-portal' ); ?></p>
					<?php else : ?>
						<div class="sbcp-history is-open">
							<?php if ( $upload_log ) : ?>
								<div class="sbcp-history-group">
									<strong><?php esc_html_e( 'Uploads', 'sbc-client-portal' ); ?></strong>
									<ol>
										<?php foreach ( $upload_log as $index => $entry ) : ?>
											<?php $attachment_id = absint( $entry['attachment_id'] ?? 0 ); ?>
											<li>
												<a href="<?php echo esc_url( wp_get_attachment_url( $attachment_id ) ); ?>"><?php echo esc_html( sprintf( __( 'Version %d', 'sbc-client-portal' ), $index + 1 ) ); ?></a>
												<span><?php echo esc_html( get_the_author_meta( 'display_name', absint( $entry['user_id'] ?? 0 ) ) ); ?></span>
												<time datetime="<?php echo esc_attr( $entry['created_at'] ?? '' ); ?>"><?php echo ! empty( $entry['created_at'] ) ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $entry['created_at'] ) ) ) : ''; ?></time>
											</li>
										<?php endforeach; ?>
									</ol>
								</div>
							<?php endif; ?>
							<?php if ( $history ) : ?>
								<div class="sbcp-history-group">
									<strong><?php esc_html_e( 'Decisions', 'sbc-client-portal' ); ?></strong>
									<ol>
										<?php foreach ( $history as $entry ) : ?>
											<li>
												<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( $entry['decision'] ?? '' ) ); ?></span>
												<span><?php echo esc_html( get_the_author_meta( 'display_name', absint( $entry['user_id'] ?? 0 ) ) ); ?></span>
												<time datetime="<?php echo esc_attr( $entry['created_at'] ?? '' ); ?>"><?php echo ! empty( $entry['created_at'] ) ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $entry['created_at'] ) ) ) : ''; ?></time>
												<?php if ( ! empty( $entry['note'] ) ) : ?>
													<small><?php echo esc_html( $entry['note'] ); ?></small>
												<?php endif; ?>
											</li>
										<?php endforeach; ?>
									</ol>
								</div>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</section>
			<?php endif; ?>
		</main>
	</div>
</section>
