<?php
/**
 * Portal stat card.
 *
 * Override in: your-theme/sbc-client-portal/partials/stat-card.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<article class="sbcp-stat">
	<strong><?php echo esc_html( (string) $value ); ?></strong>
	<span><?php echo esc_html( $label ); ?></span>
	<small><?php echo esc_html( $caption ); ?></small>
</article>
