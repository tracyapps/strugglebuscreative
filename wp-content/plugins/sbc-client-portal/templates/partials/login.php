<?php
/**
 * Portal login.
 *
 * Override in: your-theme/sbc-client-portal/partials/login.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="sbcp-login">
	<h2><?php esc_html_e( 'Portal passengers only.', 'sbc-client-portal' ); ?></h2>
	<p><?php esc_html_e( 'Sign in to see the work, the team, and the messages attached to your route.', 'sbc-client-portal' ); ?></p>
	<?php
	wp_login_form(
		array(
			'echo'           => true,
			'remember'       => true,
			'redirect'       => $redirect,
			'label_username' => __( 'Email or username', 'sbc-client-portal' ),
			'label_password' => __( 'Password', 'sbc-client-portal' ),
			'label_log_in'   => __( 'Get in', 'sbc-client-portal' ),
		)
	);
	?>
</div>
