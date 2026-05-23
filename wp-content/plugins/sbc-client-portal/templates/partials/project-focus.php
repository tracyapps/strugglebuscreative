<?php
/**
 * Project current-focus panel.
 *
 * Override in: your-theme/sbc-client-portal/partials/project-focus.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$focus = wp_parse_args(
	(array) $focus,
	array(
		'state'        => 'steady',
		'tone'         => 'neutral',
		'title'        => __( 'We are working on this', 'sbc-client-portal' ),
		'body'         => __( 'No action is needed right now.', 'sbc-client-portal' ),
		'action_label' => __( 'View project room', 'sbc-client-portal' ),
		'action_url'   => '',
		'meta'         => '',
	)
);
?>
<section class="sbcp-focus sbcp-focus--<?php echo esc_attr( sanitize_html_class( $focus['tone'] ) ); ?>" aria-labelledby="sbcp-focus-title">
	<div>
		<p class="sbcp-kicker"><?php esc_html_e( 'Current focus', 'sbc-client-portal' ); ?></p>
		<h3 id="sbcp-focus-title"><?php echo esc_html( $focus['title'] ); ?></h3>
		<p><?php echo esc_html( $focus['body'] ); ?></p>
		<?php if ( ! empty( $focus['meta'] ) ) : ?>
			<span class="sbcp-focus-meta"><?php echo esc_html( $focus['meta'] ); ?></span>
		<?php endif; ?>
	</div>
	<?php if ( ! empty( $focus['action_url'] ) && ! empty( $focus['action_label'] ) ) : ?>
		<a class="sbcp-button" href="<?php echo esc_url( $focus['action_url'] ); ?>"><?php echo esc_html( $focus['action_label'] ); ?></a>
	<?php endif; ?>
</section>
