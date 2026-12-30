<?php
/**
 * Shared breadcrumb trail (.crumbs).
 *
 * Used by every internal page's hero (anything except front-page.php,
 * which has no breadcrumb in the hand-off). Not a WP "Loop" template
 * part in the usual sense — it just prints a small nav from an $args
 * array the calling template builds, per components/_breadcrumbs.scss's
 * own note that a small PHP helper walking the page ancestry is enough
 * (no need for a breadcrumbs block/plugin on a classic theme).
 *
 * Usage:
 *   get_template_part( 'template-parts/breadcrumbs', null, array(
 *       'crumbs' => array(
 *           array( 'label' => 'Home', 'url' => home_url( '/' ) ),
 *       ),
 *       'current' => 'Services',
 *   ) );
 *
 * $args['crumbs'] is every crumb BEFORE the current page (each needs a
 * url); $args['current'] is the current page's label, printed last with
 * no link, matching the hand-off's <span>Services</span>.
 */

defined( 'ABSPATH' ) || exit;

$crumbs  = isset( $args['crumbs'] ) ? (array) $args['crumbs'] : array();
$current = isset( $args['current'] ) ? $args['current'] : '';

if ( empty( $crumbs ) && '' === $current ) {
	return;
}
?>
<nav class="crumbs" aria-label="Breadcrumb">
	<?php foreach ( $crumbs as $crumb ) : ?>
		<a href="<?php echo esc_url( $crumb['url'] ); ?>"><?php echo esc_html( $crumb['label'] ); ?></a>
		<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M9 18l6-6-6-6"/></svg>
	<?php endforeach; ?>
	<?php if ( '' !== $current ) : ?>
		<span aria-current="page"><?php echo esc_html( $current ); ?></span>
	<?php endif; ?>
</nav>
