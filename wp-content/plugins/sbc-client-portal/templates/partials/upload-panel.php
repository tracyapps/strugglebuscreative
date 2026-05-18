<?php
/**
 * Upload panel.
 *
 * Override in: your-theme/sbc-client-portal/partials/upload-panel.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$editable_deliverables = array_values(
	array_filter(
		(array) $deliverables,
		function ( $deliverable ) {
			return ! SBCP_Client_Portal::is_deliverable_locked_for_upload( $deliverable->ID );
		}
	)
);
?>
<section class="sbcp-panel">
	<p class="sbcp-kicker"><?php esc_html_e( 'Uploads', 'sbc-client-portal' ); ?></p>
	<h2><?php esc_html_e( 'Drop off files', 'sbc-client-portal' ); ?></h2>
	<form class="sbcp-composer" method="post" enctype="multipart/form-data">
		<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
		<input type="hidden" name="sbcp_action" value="upload_file">
		<label>
			<span><?php esc_html_e( 'Project', 'sbc-client-portal' ); ?></span>
			<select name="project_id" required>
				<?php foreach ( $projects as $project ) : ?>
					<option value="<?php echo esc_attr( (string) $project->ID ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</label>
		<?php if ( ! empty( $editable_deliverables ) ) : ?>
			<label>
				<span><?php esc_html_e( 'Attach to deliverable', 'sbc-client-portal' ); ?></span>
				<select name="deliverable_id">
					<option value="0"><?php esc_html_e( 'Create a new upload deliverable', 'sbc-client-portal' ); ?></option>
					<?php foreach ( $editable_deliverables as $deliverable ) : ?>
						<option value="<?php echo esc_attr( (string) $deliverable->ID ); ?>"><?php echo esc_html( get_the_title( $deliverable ) ); ?></option>
					<?php endforeach; ?>
				</select>
			</label>
		<?php endif; ?>
		<label>
			<span><?php esc_html_e( 'Note', 'sbc-client-portal' ); ?></span>
			<textarea name="upload_note" rows="3" placeholder="<?php esc_attr_e( 'What is this, and what should happen next?', 'sbc-client-portal' ); ?>"></textarea>
		</label>
		<label>
			<span><?php esc_html_e( 'Files', 'sbc-client-portal' ); ?></span>
			<input type="file" name="sbcp_files[]" multiple required>
		</label>
		<button class="sbcp-button" type="submit"><?php esc_html_e( 'Upload files', 'sbc-client-portal' ); ?></button>
	</form>
</section>
