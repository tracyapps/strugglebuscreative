<?php
/**
 * Business operations desk.
 *
 * Override in: your-theme/sbc-client-portal/partials/business-desk.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$is_internal = current_user_can( 'sbcp_view_internal' );
$can_estimate = current_user_can( 'sbcp_manage_business' );
$attention   = array();
$complexities = SBCP_Client_Portal::estimate_complexities();
$draft_proposals = array_values(
	array_filter(
		(array) $proposals,
		function ( $proposal ) {
			return 'draft' === SBCP_Client_Portal::get_meta( $proposal->ID, '_sbcp_status', 'draft' );
		}
	)
);

foreach ( (array) $invoices as $invoice ) {
	if ( in_array( SBCP_Client_Portal::get_meta( $invoice->ID, '_sbcp_status', 'draft' ), array( 'sent', 'overdue' ), true ) ) {
		$attention[] = array( 'type' => __( 'Invoice', 'sbc-client-portal' ), 'record' => $invoice );
	}
}

foreach ( (array) $proposals as $proposal ) {
	if ( 'sent' === SBCP_Client_Portal::get_meta( $proposal->ID, '_sbcp_status', 'draft' ) ) {
		$attention[] = array( 'type' => __( 'Proposal', 'sbc-client-portal' ), 'record' => $proposal );
	}
}

foreach ( (array) $contracts as $contract ) {
	if ( 'sent' === SBCP_Client_Portal::get_meta( $contract->ID, '_sbcp_status', 'draft' ) ) {
		$attention[] = array( 'type' => __( 'Contract', 'sbc-client-portal' ), 'record' => $contract );
	}
}
?>
<section class="sbcp-panel sbcp-business-desk">
	<p class="sbcp-kicker"><?php esc_html_e( 'Business desk', 'sbc-client-portal' ); ?></p>
	<h2><?php esc_html_e( 'Money, paperwork, and time', 'sbc-client-portal' ); ?></h2>

	<?php if ( $is_internal && ! empty( $calendar_url ) ) : ?>
		<?php // Architecture note: Calendar subscriptions are one-way feeds now; direct Google/Outlook sync can layer onto this later. ?>
		<div class="sbcp-business-grid">
			<div class="sbcp-business-lane">
				<h3><?php esc_html_e( 'Calendar feed', 'sbc-client-portal' ); ?></h3>
				<p class="sbcp-empty"><?php esc_html_e( 'Subscribe from the calendar app you already use. This is a one-way feed for due dates, check-ins, and project milestones.', 'sbc-client-portal' ); ?></p>
				<a class="sbcp-mini-button" href="<?php echo esc_url( $calendar_url ); ?>"><?php esc_html_e( 'Subscribe to all portal dates', 'sbc-client-portal' ); ?></a>
			</div>

			<div class="sbcp-business-lane">
				<h3><?php esc_html_e( 'Client/project feeds', 'sbc-client-portal' ); ?></h3>
				<?php if ( empty( $clients ) && empty( $projects ) ) : ?>
					<p class="sbcp-empty"><?php esc_html_e( 'No scoped feeds yet.', 'sbc-client-portal' ); ?></p>
				<?php else : ?>
					<ul class="sbcp-business-list">
						<?php foreach ( array_slice( (array) $clients, 0, 3 ) as $client ) : ?>
							<li>
								<strong><?php echo esc_html( get_the_title( $client ) ); ?></strong>
								<a class="sbcp-mini-button sbcp-mini-button--light" href="<?php echo esc_url( SBCP_Client_Portal::calendar_feed_url( get_current_user_id(), array( 'client_id' => $client->ID ) ) ); ?>"><?php esc_html_e( 'Client feed', 'sbc-client-portal' ); ?></a>
							</li>
						<?php endforeach; ?>
						<?php foreach ( array_slice( (array) $projects, 0, 5 ) as $project ) : ?>
							<li>
								<strong><?php echo esc_html( get_the_title( $project ) ); ?></strong>
								<a class="sbcp-mini-button sbcp-mini-button--light" href="<?php echo esc_url( SBCP_Client_Portal::calendar_feed_url( get_current_user_id(), array( 'project_id' => $project->ID ) ) ); ?>"><?php esc_html_e( 'Project feed', 'sbc-client-portal' ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
		<?php if ( ! empty( $calendar_terms ) ) : ?>
			<div class="sbcp-business-lane sbcp-calendar-feeds">
				<h3><?php esc_html_e( 'Feed types', 'sbc-client-portal' ); ?></h3>
				<ul class="sbcp-business-list">
					<?php foreach ( $calendar_terms as $term ) : ?>
						<li>
							<strong><?php echo esc_html( $term->name ); ?></strong>
							<a class="sbcp-mini-button sbcp-mini-button--light" href="<?php echo esc_url( SBCP_Client_Portal::calendar_feed_url( get_current_user_id(), array( 'calendar_feed' => $term->slug ) ) ); ?>"><?php esc_html_e( 'Subscribe', 'sbc-client-portal' ); ?></a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		<?php endif; ?>
	<?php endif; ?>

	<div class="sbcp-business-grid">
		<?php // Architecture note: Needs attention is the future command center for unpaid invoices, unsigned docs, overdue reviews, and blockers. ?>
		<div class="sbcp-business-lane">
			<h3><?php esc_html_e( 'Needs attention', 'sbc-client-portal' ); ?></h3>
			<?php if ( empty( $attention ) ) : ?>
				<p class="sbcp-empty"><?php esc_html_e( 'No urgent paperwork right now.', 'sbc-client-portal' ); ?></p>
			<?php else : ?>
				<ul class="sbcp-business-list">
					<?php foreach ( array_slice( $attention, 0, 5 ) as $item ) : ?>
						<?php
						$record = $item['record'];
						$status = SBCP_Client_Portal::get_meta( $record->ID, '_sbcp_status', 'draft' );
						$amount = SBCP_Client_Portal::get_meta( $record->ID, '_sbcp_amount', '' );
						?>
						<li id="sbcp-business-record-<?php echo esc_attr( (string) $record->ID ); ?>">
							<strong><?php echo esc_html( $item['type'] . ': ' . get_the_title( $record ) ); ?></strong>
							<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( $status ) ); ?><?php echo $amount ? ' / ' . esc_html( SBCP_Client_Portal::format_money( $amount ) ) : ''; ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php // Architecture note: Invoice cards are intentionally lightweight until payment-provider integrations are added. ?>
		<div class="sbcp-business-lane">
			<h3><?php esc_html_e( 'Invoices', 'sbc-client-portal' ); ?></h3>
			<?php if ( empty( $invoices ) ) : ?>
				<p class="sbcp-empty"><?php esc_html_e( 'No invoices posted yet.', 'sbc-client-portal' ); ?></p>
			<?php else : ?>
				<ul class="sbcp-business-list">
					<?php foreach ( array_slice( $invoices, 0, 4 ) as $invoice ) : ?>
						<?php
						$status      = SBCP_Client_Portal::get_meta( $invoice->ID, '_sbcp_status', 'draft' );
						$amount      = SBCP_Client_Portal::get_meta( $invoice->ID, '_sbcp_amount', '' );
						$due         = SBCP_Client_Portal::get_meta( $invoice->ID, '_sbcp_due_date', '' );
						$payment_url = SBCP_Client_Portal::get_meta( $invoice->ID, '_sbcp_payment_url', '' );
						?>
						<li id="sbcp-business-record-<?php echo esc_attr( (string) $invoice->ID ); ?>">
							<strong><?php echo esc_html( get_the_title( $invoice ) ); ?></strong>
							<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( $status ) ); ?><?php echo $amount ? ' / ' . esc_html( SBCP_Client_Portal::format_money( $amount ) ) : ''; ?><?php echo $due ? ' / ' . esc_html( date_i18n( get_option( 'date_format' ), strtotime( $due ) ) ) : ''; ?></span>
							<?php if ( $payment_url && ! in_array( $status, array( 'paid', 'void' ), true ) ) : ?>
								<a class="sbcp-mini-button" href="<?php echo esc_url( $payment_url ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'Pay invoice', 'sbc-client-portal' ); ?></a>
							<?php endif; ?>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>
	</div>

	<div class="sbcp-business-grid">
		<?php // Architecture note: Proposal documents are currently previewed here, but can later split into a dedicated document builder screen. ?>
		<div class="sbcp-business-lane">
			<h3><?php esc_html_e( 'Proposals', 'sbc-client-portal' ); ?></h3>
			<?php if ( empty( $proposals ) ) : ?>
				<p class="sbcp-empty"><?php esc_html_e( 'No proposals posted yet.', 'sbc-client-portal' ); ?></p>
			<?php else : ?>
				<?php foreach ( array_slice( $proposals, 0, 3 ) as $proposal ) : ?>
					<?php
					$status = SBCP_Client_Portal::get_meta( $proposal->ID, '_sbcp_status', 'draft' );
					$lines  = SBCP_Client_Portal::get_proposal_estimate_lines( $proposal->ID );
					?>
					<article class="sbcp-business-doc" id="sbcp-business-record-<?php echo esc_attr( (string) $proposal->ID ); ?>">
						<header>
							<strong><?php echo esc_html( get_the_title( $proposal ) ); ?></strong>
							<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( $status ) ); ?></span>
						</header>
						<div><?php echo wp_kses_post( wpautop( wp_trim_words( $proposal->post_content, 60 ) ) ); ?></div>
						<?php if ( $lines ) : ?>
							<details class="sbcp-estimate-summary">
								<summary><?php echo esc_html( sprintf( __( '%1$s / %2$s estimated', 'sbc-client-portal' ), SBCP_Client_Portal::format_money( SBCP_Client_Portal::proposal_estimate_total( $proposal->ID ) ), SBCP_Client_Portal::format_minutes( SBCP_Client_Portal::proposal_estimate_hours( $proposal->ID ) * 60 ) ) ); ?></summary>
								<ul class="sbcp-business-list">
									<?php foreach ( $lines as $line ) : ?>
										<li>
											<strong><?php echo esc_html( $line['label'] ?? '' ); ?></strong>
											<span><?php echo esc_html( 'communication_overhead' === ( $line['type'] ?? '' ) ? __( 'Baked-in operations', 'sbc-client-portal' ) : SBCP_Client_Portal::pretty_status( $line['complexity'] ?? 'standard' ) ); ?> / <?php echo esc_html( $line['units'] ?? 0 ); ?> <?php esc_html_e( 'half-days', 'sbc-client-portal' ); ?> / <?php echo esc_html( SBCP_Client_Portal::format_money( $line['total'] ?? 0 ) ); ?></span>
										</li>
									<?php endforeach; ?>
								</ul>
								<?php $plan = get_post_meta( $proposal->ID, '_sbcp_communication_plan', true ); ?>
								<?php if ( ! empty( $plan['items'] ) ) : ?>
									<ul class="sbcp-business-list sbcp-communication-plan">
										<?php foreach ( array_slice( $plan['items'], 0, 4 ) as $item ) : ?>
											<li>
												<strong><?php echo esc_html( $item['label'] ?? __( 'Client update/check-in', 'sbc-client-portal' ) ); ?></strong>
												<span><?php echo ! empty( $item['date'] ) ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $item['date'] ) ) ) : ''; ?></span>
											</li>
										<?php endforeach; ?>
									</ul>
								<?php endif; ?>
							</details>
						<?php endif; ?>
						<?php if ( 'sent' === $status && current_user_can( 'sbcp_accept_documents' ) ) : ?>
							<form class="sbcp-inline-form" method="post">
								<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
								<input type="hidden" name="sbcp_action" value="accept_proposal">
								<input type="hidden" name="document_id" value="<?php echo esc_attr( (string) $proposal->ID ); ?>">
								<input name="signature_name" placeholder="<?php esc_attr_e( 'Type your name', 'sbc-client-portal' ); ?>" required>
								<button class="sbcp-mini-button" type="submit"><?php esc_html_e( 'Accept proposal', 'sbc-client-portal' ); ?></button>
							</form>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>

		<?php // Architecture note: Contract summaries live beside proposals for now so signing feels connected to the same business workflow. ?>
		<div class="sbcp-business-lane">
			<h3><?php esc_html_e( 'Contracts', 'sbc-client-portal' ); ?></h3>
			<?php if ( empty( $contracts ) ) : ?>
				<p class="sbcp-empty"><?php esc_html_e( 'No contracts posted yet.', 'sbc-client-portal' ); ?></p>
			<?php else : ?>
				<?php foreach ( array_slice( $contracts, 0, 3 ) as $contract ) : ?>
					<?php $status = SBCP_Client_Portal::get_meta( $contract->ID, '_sbcp_status', 'draft' ); ?>
					<article class="sbcp-business-doc" id="sbcp-business-record-<?php echo esc_attr( (string) $contract->ID ); ?>">
						<header>
							<strong><?php echo esc_html( get_the_title( $contract ) ); ?></strong>
							<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( $status ) ); ?></span>
						</header>
						<div><?php echo wp_kses_post( wpautop( wp_trim_words( $contract->post_content, 60 ) ) ); ?></div>
						<?php if ( 'sent' === $status && current_user_can( 'sbcp_accept_documents' ) ) : ?>
							<form class="sbcp-inline-form" method="post">
								<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
								<input type="hidden" name="sbcp_action" value="sign_contract">
								<input type="hidden" name="document_id" value="<?php echo esc_attr( (string) $contract->ID ); ?>">
								<input name="signature_name" placeholder="<?php esc_attr_e( 'Type your legal name', 'sbc-client-portal' ); ?>" required>
								<button class="sbcp-mini-button" type="submit"><?php esc_html_e( 'Sign contract', 'sbc-client-portal' ); ?></button>
							</form>
						<?php endif; ?>
					</article>
				<?php endforeach; ?>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( $is_internal ) : ?>
		<?php if ( $can_estimate ) : ?>
			<div class="sbcp-business-grid">
				<?php // Architecture note: Reusable proposal language starts as append-only blocks; future versions can become ordered sections with revisions. ?>
				<div class="sbcp-business-lane sbcp-library-builder">
					<h3><?php esc_html_e( 'Proposal library', 'sbc-client-portal' ); ?></h3>
					<?php if ( empty( $library_items ) ) : ?>
						<p class="sbcp-empty"><?php esc_html_e( 'Seed or create Library Items to reuse proposal, quote, and contract language.', 'sbc-client-portal' ); ?></p>
						<a class="sbcp-mini-button" href="<?php echo esc_url( admin_url( 'admin.php?page=sbcp-tools' ) ); ?>"><?php esc_html_e( 'Open portal tools', 'sbc-client-portal' ); ?></a>
					<?php else : ?>
						<form class="sbcp-composer" method="post">
							<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
							<input type="hidden" name="sbcp_action" value="add_library_to_proposal">
							<?php if ( empty( $draft_proposals ) ) : ?>
								<p class="sbcp-empty"><?php esc_html_e( 'Create or generate a proposal draft before adding library sections.', 'sbc-client-portal' ); ?></p>
							<?php endif; ?>
							<label>
								<span><?php esc_html_e( 'Proposal', 'sbc-client-portal' ); ?></span>
								<select name="proposal_id" required>
									<?php foreach ( $draft_proposals as $proposal ) : ?>
										<option value="<?php echo esc_attr( (string) $proposal->ID ); ?>"><?php echo esc_html( get_the_title( $proposal ) ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label>
								<span><?php esc_html_e( 'Library block', 'sbc-client-portal' ); ?></span>
								<select name="library_item_id" required>
									<?php foreach ( (array) $library_items as $item ) : ?>
										<option value="<?php echo esc_attr( (string) $item->ID ); ?>"><?php echo esc_html( SBCP_Client_Portal::pretty_status( SBCP_Client_Portal::get_meta( $item->ID, '_sbcp_library_type', 'boilerplate' ) ) . ': ' . get_the_title( $item ) ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<button class="sbcp-button" type="submit" <?php disabled( empty( $draft_proposals ) ); ?>><?php esc_html_e( 'Add section to proposal', 'sbc-client-portal' ); ?></button>
						</form>
						<ul class="sbcp-business-list sbcp-library-list">
							<?php foreach ( array_slice( (array) $library_items, 0, 5 ) as $item ) : ?>
								<li>
									<strong><?php echo esc_html( get_the_title( $item ) ); ?></strong>
									<span><?php echo esc_html( SBCP_Client_Portal::pretty_status( SBCP_Client_Portal::get_meta( $item->ID, '_sbcp_library_type', 'boilerplate' ) ) ); ?></span>
								</li>
							<?php endforeach; ?>
						</ul>
					<?php endif; ?>
				</div>

				<?php // Architecture note: Quote builder stays block-based so estimates can later generate tasks, schedules, and Gantt views. ?>
				<div class="sbcp-business-lane sbcp-estimate-builder">
					<h3><?php esc_html_e( 'Build a quote', 'sbc-client-portal' ); ?></h3>
					<?php if ( empty( $estimate_blocks ) ) : ?>
						<p class="sbcp-empty"><?php esc_html_e( 'Create Estimate Blocks first, then this becomes the quote-building tray.', 'sbc-client-portal' ); ?></p>
					<?php else : ?>
						<form class="sbcp-composer" method="post">
							<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
							<input type="hidden" name="sbcp_action" value="add_estimate_line">
							<label>
								<span><?php esc_html_e( 'Project', 'sbc-client-portal' ); ?></span>
								<select name="project_id" required>
									<?php foreach ( (array) $projects as $project ) : ?>
										<option value="<?php echo esc_attr( (string) $project->ID ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label>
								<span><?php esc_html_e( 'Proposal', 'sbc-client-portal' ); ?></span>
								<select name="proposal_id">
									<option value="0"><?php esc_html_e( 'Create a new proposal draft', 'sbc-client-portal' ); ?></option>
									<?php foreach ( (array) $proposals as $proposal ) : ?>
										<option value="<?php echo esc_attr( (string) $proposal->ID ); ?>"><?php echo esc_html( get_the_title( $proposal ) ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label>
								<span><?php esc_html_e( 'Block', 'sbc-client-portal' ); ?></span>
								<select name="estimate_block_id" required>
									<?php foreach ( (array) $estimate_blocks as $block ) : ?>
										<?php
										$category = SBCP_Client_Portal::get_meta( $block->ID, '_sbcp_category', '' );
										$standard = SBCP_Client_Portal::get_meta( $block->ID, '_sbcp_standard_units', 2 );
										?>
										<option value="<?php echo esc_attr( (string) $block->ID ); ?>"><?php echo esc_html( ( $category ? $category . ' / ' : '' ) . get_the_title( $block ) . ' / ' . $standard . ' half-days' ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label>
								<span><?php esc_html_e( 'Complexity', 'sbc-client-portal' ); ?></span>
								<select name="complexity">
									<?php foreach ( $complexities as $key => $label ) : ?>
										<option value="<?php echo esc_attr( $key ); ?>" <?php selected( 'standard', $key ); ?>><?php echo esc_html( $label ); ?></option>
									<?php endforeach; ?>
								</select>
							</label>
							<label>
								<span><?php esc_html_e( 'Quantity', 'sbc-client-portal' ); ?></span>
								<input type="number" name="quantity" min="1" step="1" value="1">
							</label>
							<label>
								<span><?php esc_html_e( 'Client label override', 'sbc-client-portal' ); ?></span>
								<input name="custom_label" placeholder="<?php esc_attr_e( 'Optional simpler wording', 'sbc-client-portal' ); ?>">
							</label>
							<button class="sbcp-button" type="submit"><?php esc_html_e( 'Add block to quote', 'sbc-client-portal' ); ?></button>
						</form>
					<?php endif; ?>
				</div>

				<div class="sbcp-business-lane">
					<h3><?php esc_html_e( 'Estimate rhythm', 'sbc-client-portal' ); ?></h3>
					<ul class="sbcp-business-list">
						<li>
							<strong><?php esc_html_e( 'One block = scoped feature', 'sbc-client-portal' ); ?></strong>
							<span><?php esc_html_e( 'Forms, member areas, landing pages, integrations, cleanup, revisions.', 'sbc-client-portal' ); ?></span>
						</li>
						<li>
							<strong><?php esc_html_e( 'One half-day = 4 hours', 'sbc-client-portal' ); ?></strong>
							<span><?php esc_html_e( 'The system stores the team math and shows clients cleaner labels.', 'sbc-client-portal' ); ?></span>
						</li>
						<li>
							<strong><?php esc_html_e( 'Complexity starts in the middle', 'sbc-client-portal' ); ?></strong>
							<span><?php esc_html_e( 'Standard is the default. Slide down for simple, up for custom.', 'sbc-client-portal' ); ?></span>
						</li>
						<li>
							<strong><?php esc_html_e( 'Communication is baked in', 'sbc-client-portal' ); ?></strong>
							<span><?php esc_html_e( 'Admin, update time, and check-ins auto-calculate from the client/project preference.', 'sbc-client-portal' ); ?></span>
						</li>
					</ul>
				</div>
			</div>
		<?php endif; ?>

		<div class="sbcp-business-grid">
			<?php // Architecture note: Time logging feeds future invoice review, capacity planning, and project profitability reporting. ?>
			<div class="sbcp-business-lane">
				<h3><?php esc_html_e( 'Log time', 'sbc-client-portal' ); ?></h3>
				<form class="sbcp-composer" method="post">
					<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
					<input type="hidden" name="sbcp_action" value="log_time">
					<label>
						<span><?php esc_html_e( 'Project', 'sbc-client-portal' ); ?></span>
						<select name="project_id" required>
							<?php foreach ( (array) $projects as $project ) : ?>
								<option value="<?php echo esc_attr( (string) $project->ID ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>
					<label>
						<span><?php esc_html_e( 'Minutes', 'sbc-client-portal' ); ?></span>
						<input type="number" name="minutes" min="1" step="1" required>
					</label>
					<label>
						<span><?php esc_html_e( 'Service', 'sbc-client-portal' ); ?></span>
						<input name="service_type" placeholder="<?php esc_attr_e( 'Design, strategy, revisions...', 'sbc-client-portal' ); ?>">
					</label>
					<label>
						<span><?php esc_html_e( 'Notes', 'sbc-client-portal' ); ?></span>
						<textarea name="time_notes" rows="3"></textarea>
					</label>
					<input type="hidden" name="work_date" value="<?php echo esc_attr( gmdate( 'Y-m-d' ) ); ?>">
					<button class="sbcp-button" type="submit"><?php esc_html_e( 'Log time', 'sbc-client-portal' ); ?></button>
				</form>
			</div>

			<div class="sbcp-business-lane">
				<h3><?php esc_html_e( 'Recent time', 'sbc-client-portal' ); ?></h3>
				<?php if ( empty( $time_entries ) ) : ?>
					<p class="sbcp-empty"><?php esc_html_e( 'No time logged yet.', 'sbc-client-portal' ); ?></p>
				<?php else : ?>
					<ul class="sbcp-business-list">
						<?php foreach ( $time_entries as $entry ) : ?>
							<?php
							$minutes = SBCP_Client_Portal::get_meta( $entry->ID, '_sbcp_minutes', 0 );
							$service = SBCP_Client_Portal::get_meta( $entry->ID, '_sbcp_service_type', '' );
							?>
							<li>
								<strong><?php echo esc_html( get_the_title( $entry ) ); ?></strong>
								<span><?php echo esc_html( SBCP_Client_Portal::format_minutes( $minutes ) ); ?><?php echo $service ? ' / ' . esc_html( $service ) : ''; ?></span>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	<?php endif; ?>
</section>
