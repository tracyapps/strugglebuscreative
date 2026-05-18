<?php
/**
 * Message panel.
 *
 * Override in: your-theme/sbc-client-portal/partials/message-panel.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sbcp-panel sbcp-message-panel">
	<p class="sbcp-kicker"><?php echo 'internal' === $context ? esc_html__( 'Back channel', 'sbc-client-portal' ) : esc_html__( 'Client thread', 'sbc-client-portal' ); ?></p>
	<h2><?php echo esc_html( $title ); ?></h2>
	<p class="sbcp-panel-copy"><?php echo esc_html( $description ); ?></p>

	<?php if ( $can_message ) : ?>
		<form class="sbcp-composer" method="post">
			<?php wp_nonce_field( SBCP_Client_Portal::NONCE ); ?>
			<input type="hidden" name="sbcp_action" value="new_message">
			<input type="hidden" name="context" value="<?php echo esc_attr( $context ); ?>">
			<?php if ( 'client' === $context ) : ?>
				<label>
					<span><?php esc_html_e( 'Client', 'sbc-client-portal' ); ?></span>
					<select name="client_id">
						<?php foreach ( $clients as $client ) : ?>
							<option value="<?php echo esc_attr( (string) $client->ID ); ?>" <?php selected( $client_id, $client->ID ); ?>><?php echo esc_html( get_the_title( $client ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
				<label>
					<span><?php esc_html_e( 'Project', 'sbc-client-portal' ); ?></span>
					<select name="project_id">
						<option value="0"><?php esc_html_e( 'General', 'sbc-client-portal' ); ?></option>
						<?php foreach ( $projects as $project ) : ?>
							<option value="<?php echo esc_attr( (string) $project->ID ); ?>" <?php selected( $project_id, $project->ID ); ?>><?php echo esc_html( get_the_title( $project ) ); ?></option>
						<?php endforeach; ?>
					</select>
				</label>
			<?php else : ?>
				<input type="hidden" name="client_id" value="0">
				<input type="hidden" name="project_id" value="0">
			<?php endif; ?>
			<label>
				<span><?php esc_html_e( 'Subject', 'sbc-client-portal' ); ?></span>
				<input name="message_title" maxlength="120" placeholder="<?php esc_attr_e( 'Small fire, good news, or useful update', 'sbc-client-portal' ); ?>">
			</label>
			<label>
				<span><?php esc_html_e( 'Message', 'sbc-client-portal' ); ?></span>
				<textarea name="message_body" rows="4" required></textarea>
			</label>
			<button class="sbcp-button" type="submit"><?php esc_html_e( 'Send dispatch', 'sbc-client-portal' ); ?></button>
		</form>
	<?php endif; ?>

	<div class="sbcp-messages">
		<?php if ( empty( $messages ) ) : ?>
			<p class="sbcp-empty"><?php esc_html_e( 'No messages here yet.', 'sbc-client-portal' ); ?></p>
		<?php else : ?>
			<?php foreach ( $messages as $message ) : ?>
				<article class="sbcp-message">
					<header>
						<strong><?php echo esc_html( get_the_title( $message ) ); ?></strong>
						<span><?php echo esc_html( get_the_author_meta( 'display_name', $message->post_author ) ); ?></span>
					</header>
					<div><?php echo wp_kses_post( wpautop( $message->post_content ) ); ?></div>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C, $message ) ); ?>"><?php echo esc_html( get_the_date( '', $message ) ); ?></time>
				</article>
			<?php endforeach; ?>
		<?php endif; ?>
	</div>
</section>
