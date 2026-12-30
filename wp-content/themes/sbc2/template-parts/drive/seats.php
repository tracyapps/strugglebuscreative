<?php
/**
 * Drive — Open Seats Board (.seats-board), the page's signature feature.
 *
 * Ported from call-for-drivers.html's <section id="seats">. Every
 * `.seat-row` is a single full-row `<a>` pointing at #apply further
 * down this same page — there's no per-seat URL field in ACF because
 * every seat applies through the one shared form.
 *
 * The "N specialties" count badge is deliberately NOT its own ACF
 * field: it's derived from count( $seats ) so it can never drift out
 * of sync with the actual number of rows below (same reasoning as the
 * auto-numbered list pattern used in about/numbers.php).
 *
 * Each row's two meta icons (location pin / clock) are fixed —
 * seat-remote and seat-time — while their adjoining text comes from
 * the location_label/type_label sub-fields, matching the hand-off
 * where the icon shapes never change but the labels do (Remote/
 * Project/Contract/Ride-along).
 */

defined( 'ABSPATH' ) || exit;

$eyebrow    = sbc2_field( 'seats_eyebrow', 'Our network' );
$heading    = sbc2_field( 'seats_heading', 'Who we work with.' );
$lede       = sbc2_field( 'seats_lede', 'These are examples of people we team up with. If you work in another creative field, we’d love to hear about it too.' );
$board_label = sbc2_field( 'seats_board_label', 'Creative specialties' );

$seats = sbc2_field(
	'seats_items',
	array(
		array( 'role' => 'Brand & identity designer', 'description' => 'Logos with a system behind them, not five orphan files.', 'location_label' => 'Remote', 'type_label' => 'Project' ),
		array( 'role' => 'Front-end / WordPress developer', 'description' => 'Build sites people can actually drive — fast and accessible.', 'location_label' => 'Remote', 'type_label' => 'Project' ),
		array( 'role' => 'UX / content writer', 'description' => 'From the hero headline to the error message — words that carry weight.', 'location_label' => 'Remote', 'type_label' => 'Project' ),
		array( 'role' => 'UX researcher', 'description' => 'Scout the terrain — interviews, usability tests, real evidence.', 'location_label' => 'Remote', 'type_label' => 'Contract' ),
		array( 'role' => 'Social & content manager', 'description' => 'Systems and templates that keep the wheels turning — not burnout.', 'location_label' => 'Remote', 'type_label' => 'Ride-along' ),
		array( 'role' => 'Accessibility specialist', 'description' => 'Build it so everyone can ride — WCAG audits and remediation.', 'location_label' => 'Remote', 'type_label' => 'Contract' ),
	)
);
?>
<section class="section-pad" id="seats" style="background:var(--color-bg-subtle);padding-top:clamp(40px,5vw,72px);">
	<div class="wrap">
		<div class="sec-head">
			<div>
				<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 class="display-lg reveal" data-delay="1"><?php echo esc_html( $heading ); ?></h2>
			</div>
			<p class="lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
		</div>

		<?php if ( ! empty( $seats ) ) : ?>
			<div class="seats-board reveal">
				<div class="seats-board__head">
					<span class="ttl"><span class="dot" aria-hidden="true"></span><?php echo esc_html( $board_label ); ?></span>
					<span class="count"><?php echo esc_html( count( $seats ) ); ?> specialties</span>
				</div>
				<?php foreach ( $seats as $seat ) : ?>
					<a class="seat-row" href="#apply">
						<span class="seat-row__role"><b><?php echo esc_html( $seat['role'] ); ?></b><span><?php echo esc_html( $seat['description'] ); ?></span></span>
						<span class="seat-row__meta"><?php sbc2_icon( 'seat-remote' ); ?><?php echo esc_html( $seat['location_label'] ); ?></span>
						<span class="seat-row__meta"><?php sbc2_icon( 'seat-time' ); ?><?php echo esc_html( $seat['type_label'] ); ?></span>
						<span class="seat-row__go"><?php esc_html_e( 'Say hi', 'sbc2' ); ?> <?php sbc2_icon( 'arrow-right' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
