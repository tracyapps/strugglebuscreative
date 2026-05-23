<?php
/**
 * Portal hero.
 *
 * Override in: your-theme/sbc-client-portal/partials/hero.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<header class="sbcp-hero">
	<div class="sbcp-brand">
		<span class="sbcp-brand-mark">
			<?php if ( ! empty( $options['logo_url'] ) ) : ?>
				<img src="<?php echo esc_url( $options['logo_url'] ); ?>" alt="">
			<?php else : ?>
				<?php echo esc_html( $brand_initials ); ?>
			<?php endif; ?>
		</span>
		<div>
			<p><?php echo esc_html( $options['brand_name'] ); ?></p>
			<h1><?php echo esc_html( $dashboard_title ); ?></h1>
		</div>
	</div>
	<p class="sbcp-hero-copy"><?php echo esc_html( $options['welcome_blurb'] ); ?></p>
	<div class="sbcp-actions">
		<?php if ( ! empty( $options['support_email'] ) ) : ?>
			<a class="sbcp-button" href="mailto:<?php echo esc_attr( $options['support_email'] ); ?>"><?php esc_html_e( 'Flag support', 'sbc-client-portal' ); ?></a>
		<?php endif; ?>
		<?php if ( ! empty( $options['billing_url'] ) ) : ?>
			<a class="sbcp-button sbcp-button--light" href="<?php echo esc_url( $options['billing_url'] ); ?>"><?php esc_html_e( 'Billing', 'sbc-client-portal' ); ?></a>
		<?php endif; ?>
		<?php if ( current_user_can( 'sbcp_manage_portal' ) ) : ?>
			<a class="sbcp-button sbcp-button--light" href="<?php echo esc_url( SBCP_Client_Portal::portal_url( array( 'sbcp_view' => 'operations' ) ) ); ?>"><?php esc_html_e( 'Operations', 'sbc-client-portal' ); ?></a>
		<?php endif; ?>
	</div>
</header>
