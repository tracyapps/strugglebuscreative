<?php
/**
 * App-first operations surface.
 *
 * Override in: your-theme/sbc-client-portal/partials/operations.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$options = wp_parse_args( (array) $options, SBCP_Client_Portal::defaults() );
?>
<section class="sbcp-operations">
	<header class="sbcp-ops-header">
		<div>
			<p class="sbcp-kicker"><?php esc_html_e( 'Operations', 'sbc-client-portal' ); ?></p>
			<h2><?php esc_html_e( 'Portal control room', 'sbc-client-portal' ); ?></h2>
			<p><?php esc_html_e( 'Use this app surface for everyday portal setup. WordPress admin remains available for raw records, recovery, and troubleshooting.', 'sbc-client-portal' ); ?></p>
		</div>
		<a class="sbcp-button sbcp-button--light" href="<?php echo esc_url( $portal_url ); ?>"><?php esc_html_e( 'Back to dashboard', 'sbc-client-portal' ); ?></a>
	</header>

	<div class="sbcp-ops-grid">
		<div class="sbcp-ops-main">
			<?php if ( current_user_can( 'sbcp_assign_access' ) ) : ?>
				<section class="sbcp-panel sbcp-ops-access" aria-labelledby="sbcp-ops-access-title">
					<p class="sbcp-kicker"><?php esc_html_e( 'Access', 'sbc-client-portal' ); ?></p>
					<h3 id="sbcp-ops-access-title"><?php esc_html_e( 'Client and project access', 'sbc-client-portal' ); ?></h3>
					<?php if ( empty( $access_clients ) ) : ?>
						<p class="sbcp-empty"><?php esc_html_e( 'Create a client before assigning portal access.', 'sbc-client-portal' ); ?></p>
					<?php else : ?>
						<form class="sbcp-inline-selector" method="get">
							<input type="hidden" name="sbcp_view" value="operations">
							<label for="sbcp-ops-client"><span><?php esc_html_e( 'Client', 'sbc-client-portal' ); ?></span></label>
							<select id="sbcp-ops-client" name="ops_client_id">
								<?php foreach ( (array) $access_clients as $client ) : ?>
									<option value="<?php echo esc_attr( (string) $client->ID ); ?>" <?php selected( (int) $selected_client_id, (int) $client->ID ); ?>><?php echo esc_html( get_the_title( $client ) ); ?></option>
								<?php endforeach; ?>
							</select>
							<button class="sbcp-mini-button sbcp-mini-button--light" type="submit"><?php esc_html_e( 'Load', 'sbc-client-portal' ); ?></button>
						</form>

						<?php if ( ! empty( $selected_client ) ) : ?>
							<form class="sbcp-access-form" method="post">
								<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
								<input type="hidden" name="sbcp_action" value="save_client_access">
								<input type="hidden" name="client_id" value="<?php echo esc_attr( (string) $selected_client_id ); ?>">

								<div class="sbcp-access-columns">
									<section class="sbcp-access-box">
										<h4><?php esc_html_e( 'Client users', 'sbc-client-portal' ); ?></h4>
										<p><?php esc_html_e( 'People who can see this client and linked projects.', 'sbc-client-portal' ); ?></p>
										<div class="sbcp-check-list">
											<?php foreach ( (array) $client_people as $person ) : ?>
												<label>
													<input type="checkbox" name="client_user_ids[]" value="<?php echo esc_attr( (string) $person->ID ); ?>" <?php checked( in_array( (int) $person->ID, (array) $client_user_ids, true ) ); ?>>
													<span><?php echo esc_html( $person->display_name ); ?><small><?php echo esc_html( $person->user_email ); ?></small></span>
												</label>
											<?php endforeach; ?>
										</div>
									</section>

									<section class="sbcp-access-box">
										<h4><?php esc_html_e( 'Assigned team', 'sbc-client-portal' ); ?></h4>
										<p><?php esc_html_e( 'Internal users who can work on this client and its linked projects.', 'sbc-client-portal' ); ?></p>
										<div class="sbcp-check-list">
											<?php foreach ( (array) $team_people as $person ) : ?>
												<label>
													<input type="checkbox" name="team_user_ids[]" value="<?php echo esc_attr( (string) $person->ID ); ?>" <?php checked( in_array( (int) $person->ID, (array) $team_user_ids, true ) ); ?>>
													<span><?php echo esc_html( $person->display_name ); ?><small><?php echo esc_html( $person->user_email ); ?></small></span>
												</label>
											<?php endforeach; ?>
										</div>
									</section>
								</div>

								<section class="sbcp-access-box">
									<h4><?php esc_html_e( 'Linked projects', 'sbc-client-portal' ); ?></h4>
									<p><?php esc_html_e( 'Checked projects belong to this client. This supports either create-client-first or create-project-first workflows.', 'sbc-client-portal' ); ?></p>
									<div class="sbcp-project-checks">
										<?php foreach ( (array) $access_projects as $project ) : ?>
											<?php $project_client_id = (int) SBCP_Client_Portal::get_meta( $project->ID, '_sbcp_client_id', 0 ); ?>
											<label>
												<input type="checkbox" name="project_ids[]" value="<?php echo esc_attr( (string) $project->ID ); ?>" <?php checked( in_array( (int) $project->ID, (array) $linked_project_ids, true ) ); ?>>
												<span>
													<strong><?php echo esc_html( get_the_title( $project ) ); ?></strong>
													<small><?php echo $project_client_id ? esc_html( get_the_title( $project_client_id ) ) : esc_html__( 'No client linked', 'sbc-client-portal' ); ?></small>
												</span>
											</label>
										<?php endforeach; ?>
									</div>
									<label class="sbcp-check-row">
										<input type="checkbox" name="sync_project_team" value="1" checked>
										<span><?php esc_html_e( 'Apply assigned team to checked projects', 'sbc-client-portal' ); ?></span>
									</label>
									<label class="sbcp-check-row">
										<input type="checkbox" name="unlink_removed_projects" value="1">
										<span><?php esc_html_e( 'Unlink unchecked projects currently assigned to this client', 'sbc-client-portal' ); ?></span>
									</label>
								</section>

								<button class="sbcp-button" type="submit"><?php esc_html_e( 'Save access', 'sbc-client-portal' ); ?></button>
							</form>
						<?php endif; ?>
					<?php endif; ?>
				</section>
			<?php endif; ?>

			<section class="sbcp-panel sbcp-ops-settings" aria-labelledby="sbcp-ops-settings-title">
				<p class="sbcp-kicker"><?php esc_html_e( 'Settings', 'sbc-client-portal' ); ?></p>
				<h3 id="sbcp-ops-settings-title"><?php esc_html_e( 'App basics', 'sbc-client-portal' ); ?></h3>
				<form class="sbcp-composer" method="post">
					<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
					<input type="hidden" name="sbcp_action" value="save_portal_settings">
					<input type="hidden" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[portal_page_id]" value="<?php echo esc_attr( (string) ( $options['portal_page_id'] ?? 0 ) ); ?>">

					<label>
						<span><?php esc_html_e( 'Brand name', 'sbc-client-portal' ); ?></span>
						<input name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[brand_name]" value="<?php echo esc_attr( $options['brand_name'] ); ?>">
					</label>

					<label>
						<span><?php esc_html_e( 'Logo URL', 'sbc-client-portal' ); ?></span>
						<input type="url" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[logo_url]" value="<?php echo esc_attr( $options['logo_url'] ); ?>" placeholder="https://">
					</label>

					<label>
						<span><?php esc_html_e( 'Theme preset', 'sbc-client-portal' ); ?></span>
						<select name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[theme_preset]">
							<?php foreach ( (array) $presets as $key => $preset ) : ?>
								<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $options['theme_preset'], $key ); ?>><?php echo esc_html( $preset['label'] ?? $key ); ?></option>
							<?php endforeach; ?>
						</select>
					</label>

					<div class="sbcp-field-row">
						<label>
							<span><?php esc_html_e( 'Primary color', 'sbc-client-portal' ); ?></span>
							<input type="color" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[primary_color]" value="<?php echo esc_attr( $options['primary_color'] ); ?>">
						</label>
						<label>
							<span><?php esc_html_e( 'Accent color', 'sbc-client-portal' ); ?></span>
							<input type="color" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[accent_color]" value="<?php echo esc_attr( $options['accent_color'] ); ?>">
						</label>
					</div>

					<label>
						<span><?php esc_html_e( 'Welcome copy', 'sbc-client-portal' ); ?></span>
						<textarea rows="3" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[welcome_blurb]"><?php echo esc_textarea( $options['welcome_blurb'] ); ?></textarea>
					</label>

					<label>
						<span><?php esc_html_e( 'Support email', 'sbc-client-portal' ); ?></span>
						<input type="email" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[support_email]" value="<?php echo esc_attr( $options['support_email'] ); ?>">
					</label>

					<label>
						<span><?php esc_html_e( 'Intake form shortcode', 'sbc-client-portal' ); ?></span>
						<input name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[intake_form_shortcode]" value="<?php echo esc_attr( $options['intake_form_shortcode'] ); ?>" placeholder="[formidable id=1]">
					</label>

					<label>
						<span><?php esc_html_e( 'Billing URL', 'sbc-client-portal' ); ?></span>
						<input type="url" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[billing_url]" value="<?php echo esc_attr( $options['billing_url'] ); ?>" placeholder="https://">
					</label>

					<label class="sbcp-check-row">
						<input type="checkbox" name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[notifications_enabled]" value="1" <?php checked( ! empty( $options['notifications_enabled'] ) ); ?>>
						<span><?php esc_html_e( 'Send basic email notifications', 'sbc-client-portal' ); ?></span>
					</label>

					<label>
						<span><?php esc_html_e( 'Email subject prefix', 'sbc-client-portal' ); ?></span>
						<input name="<?php echo esc_attr( SBCP_Client_Portal::OPTION_KEY ); ?>[notify_subject_prefix]" value="<?php echo esc_attr( $options['notify_subject_prefix'] ); ?>">
					</label>

					<button class="sbcp-button" type="submit"><?php esc_html_e( 'Save settings', 'sbc-client-portal' ); ?></button>
				</form>
			</section>
		</div>

		<aside class="sbcp-ops-rail">
			<section class="sbcp-panel">
				<p class="sbcp-kicker"><?php esc_html_e( 'Status', 'sbc-client-portal' ); ?></p>
				<h3><?php esc_html_e( 'Workspace shape', 'sbc-client-portal' ); ?></h3>
				<ul class="sbcp-ops-list">
					<li><strong><?php echo esc_html( (string) count( (array) $clients ) ); ?></strong><span><?php esc_html_e( 'clients visible to you', 'sbc-client-portal' ); ?></span></li>
					<li><strong><?php echo esc_html( (string) count( (array) $projects ) ); ?></strong><span><?php esc_html_e( 'projects visible to you', 'sbc-client-portal' ); ?></span></li>
				</ul>
			</section>

			<section class="sbcp-panel">
				<p class="sbcp-kicker"><?php esc_html_e( 'Maintenance', 'sbc-client-portal' ); ?></p>
				<h3><?php esc_html_e( 'Service bay', 'sbc-client-portal' ); ?></h3>
				<p class="sbcp-panel-copy"><?php esc_html_e( 'Use these links for low-level record work while the app interface keeps growing.', 'sbc-client-portal' ); ?></p>
				<div class="sbcp-ops-actions">
					<a class="sbcp-mini-button sbcp-mini-button--light" href="<?php echo esc_url( admin_url( 'admin.php?page=sbcp-access-manager' ) ); ?>"><?php esc_html_e( 'Raw access manager', 'sbc-client-portal' ); ?></a>
					<a class="sbcp-mini-button sbcp-mini-button--light" href="<?php echo esc_url( admin_url( 'admin.php?page=sbcp-tools' ) ); ?>"><?php esc_html_e( 'Seed tools', 'sbc-client-portal' ); ?></a>
					<a class="sbcp-mini-button sbcp-mini-button--light" href="<?php echo esc_url( $maintenance_url ); ?>"><?php esc_html_e( 'WP maintenance', 'sbc-client-portal' ); ?></a>
				</div>
			</section>
		</aside>
	</div>
</section>
