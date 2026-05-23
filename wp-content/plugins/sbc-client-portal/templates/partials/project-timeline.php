<?php
/**
 * Compact project timeline map.
 *
 * Override in: your-theme/sbc-client-portal/partials/project-timeline.php
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$dated_events = array_values(
	array_filter(
		(array) $events,
		function ( $event ) {
			return ! empty( $event['date'] ) && strtotime( $event['date'] );
		}
	)
);

if ( empty( $dated_events ) ) {
	return;
}

$timestamps = array_map(
	function ( $event ) {
		return strtotime( $event['date'] );
	},
	$dated_events
);

$today_timestamp = strtotime( current_time( 'Y-m-d' ) );
$start_timestamp = min( min( $timestamps ), $today_timestamp );
$end_timestamp   = max( max( $timestamps ), $today_timestamp );

if ( $start_timestamp === $end_timestamp ) {
	$start_timestamp = strtotime( '-1 day', $start_timestamp );
	$end_timestamp   = strtotime( '+1 day', $end_timestamp );
}

$range = max( 1, $end_timestamp - $start_timestamp );
$today_position = max( 0, min( 100, ( ( $today_timestamp - $start_timestamp ) / $range ) * 100 ) );
$phase_labels = array(
	__( 'Research', 'sbc-client-portal' ),
	__( 'Design', 'sbc-client-portal' ),
	__( 'Build', 'sbc-client-portal' ),
	__( 'QA', 'sbc-client-portal' ),
	__( 'Launch', 'sbc-client-portal' ),
);
?>
<section class="sbcp-route-map" aria-labelledby="sbcp-route-map-title">
	<header class="sbcp-route-map__header">
		<div>
			<p class="sbcp-kicker"><?php esc_html_e( 'Route map', 'sbc-client-portal' ); ?></p>
			<h3 id="sbcp-route-map-title"><?php esc_html_e( 'Where the project is now', 'sbc-client-portal' ); ?></h3>
		</div>
		<a href="#sbcp-project-history"><?php esc_html_e( 'View full history', 'sbc-client-portal' ); ?></a>
	</header>

	<div class="sbcp-route-map__track" role="list" aria-label="<?php esc_attr_e( 'Project timeline milestones', 'sbc-client-portal' ); ?>">
		<div class="sbcp-route-map__phases" aria-hidden="true">
			<?php foreach ( $phase_labels as $label ) : ?>
				<span><?php echo esc_html( $label ); ?></span>
			<?php endforeach; ?>
		</div>
		<div class="sbcp-route-map__line" aria-hidden="true"></div>
		<span class="sbcp-route-map__today" style="--sbcp-position: <?php echo esc_attr( (string) $today_position ); ?>%;">
			<span><?php esc_html_e( 'Today', 'sbc-client-portal' ); ?></span>
		</span>

		<?php foreach ( $dated_events as $event ) : ?>
			<?php
			$event_timestamp = strtotime( $event['date'] );
			$position        = max( 0, min( 100, ( ( $event_timestamp - $start_timestamp ) / $range ) * 100 ) );
			$status          = sanitize_html_class( $event['status'] ?? 'upcoming' );
			?>
			<div class="sbcp-route-stop sbcp-route-stop--<?php echo esc_attr( $status ); ?>" style="--sbcp-position: <?php echo esc_attr( (string) $position ); ?>%;" role="listitem">
				<span class="sbcp-route-stop__dot" aria-hidden="true"></span>
				<span class="sbcp-route-stop__label"><?php echo esc_html( $event['label'] ?? '' ); ?></span>
				<time datetime="<?php echo esc_attr( $event['date'] ); ?>"><?php echo esc_html( date_i18n( 'M j', $event_timestamp ) ); ?></time>
			</div>
		<?php endforeach; ?>
	</div>
</section>
