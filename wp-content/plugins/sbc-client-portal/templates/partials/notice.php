<?php
/**
 * Portal notice.
 *
 * Override in: your-theme/sbc-client-portal/partials/notice.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="sbcp-notice" data-sbcp-status="<?php echo esc_attr( $status ); ?>"><?php echo esc_html( $message ); ?></div>
