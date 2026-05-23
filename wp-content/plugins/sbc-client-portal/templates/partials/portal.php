<?php
/**
 * Portal application shell.
 *
 * Override in: your-theme/sbc-client-portal/partials/portal.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="sbcp-portal sbcp-theme-<?php echo esc_attr( $theme_class ?? '' ); ?>" style="<?php echo esc_attr( $css_vars ?? '' ); ?>">
	<?php
	SBCP_Client_Portal::render_template_part(
		'partials/hero.php',
		array(
			'options'         => $options,
			'user'            => $user,
			'dashboard_title' => $dashboard_title,
			'brand_initials'  => $brand_initials,
		)
	);

	SBCP_Client_Portal::render_portal_notice();

	if ( 'operations' === ( $portal_view ?? '' ) && current_user_can( 'sbcp_manage_portal' ) ) {
		SBCP_Client_Portal::render_operations( $clients, $projects );
		echo '</div>';
		return;
	}

	if ( ! empty( $selected_project ) ) {
		SBCP_Client_Portal::render_project_detail( $selected_project, $selected_deliverable ?? null );
		echo '</div>';
		return;
	}

	if ( in_array( 'summary', $sections, true ) ) {
		SBCP_Client_Portal::render_template_part(
			'partials/stats.php',
			array(
				'stats' => $stats,
			)
		);
	}
	?>

	<div class="sbcp-layout">
		<main class="sbcp-main">
			<?php
			if ( $is_team && in_array( 'messages', $sections, true ) ) {
				SBCP_Client_Portal::render_message_panel(
					'internal',
					0,
					0,
					__( 'Company-wide chatter', 'sbc-client-portal' ),
					__( 'Internal notes, capacity signals, tiny fires, and useful context.', 'sbc-client-portal' )
				);
			}

			if ( in_array( 'business', $sections, true ) ) {
				SBCP_Client_Portal::render_business_desk( $clients, $projects );
			}

			if ( in_array( 'projects', $sections, true ) ) {
				SBCP_Client_Portal::render_projects( $projects );
			}

			if ( in_array( 'deliverables', $sections, true ) ) {
				SBCP_Client_Portal::render_deliverables( $projects );
			}
			?>
		</main>

		<aside class="sbcp-side">
			<?php
			SBCP_Client_Portal::render_clients( $clients );

			if ( in_array( 'messages', $sections, true ) ) {
				SBCP_Client_Portal::render_client_message_panels( $clients, $projects );
			}

			if ( in_array( 'deliverables', $sections, true ) ) {
				SBCP_Client_Portal::render_upload_panel( $projects );
			}

			if ( in_array( 'intake', $sections, true ) && ! empty( $options['intake_form_shortcode'] ) ) {
				SBCP_Client_Portal::render_template_part(
					'partials/intake.php',
					array(
						'options' => $options,
					)
				);
			}
			?>
		</aside>
	</div>
</div>
