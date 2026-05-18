<?php
/**
 * Portal stats.
 *
 * Override in: your-theme/sbc-client-portal/partials/stats.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<section class="sbcp-stats" aria-label="<?php esc_attr_e( 'Portal summary', 'sbc-client-portal' ); ?>">
	<?php
	foreach ( $stats as $stat ) {
		SBCP_Client_Portal::stat_card( $stat['label'], $stat['value'], $stat['caption'] );
	}
	?>
</section>
