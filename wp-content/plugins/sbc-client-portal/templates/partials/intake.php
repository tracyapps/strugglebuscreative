<?php
/**
 * Intake panel.
 *
 * Override in: your-theme/sbc-client-portal/partials/intake.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sbcp-panel">
	<p class="sbcp-kicker"><?php esc_html_e( 'Intake', 'sbc-client-portal' ); ?></p>
	<h2><?php esc_html_e( 'New request lane', 'sbc-client-portal' ); ?></h2>
	<div class="sbcp-form-embed">
		<?php echo do_shortcode( $options['intake_form_shortcode'] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
