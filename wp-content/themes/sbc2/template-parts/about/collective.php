<?php
/**
 * About — "The collective" driver roster (.drivers-grid).
 *
 * Ported from about.html's section after the numbers grid. Each driver
 * card sets --driver-color inline (matching the hand-off's per-card
 * style attribute exactly) and renders one of two photo states:
 *
 * - .driver__photo + real <img> (object-fit: cover) when the ACF
 *   `photo` image field is populated — same real-image/placeholder
 *   pairing as .work-card__media img and .cs-figure img elsewhere in
 *   this theme (see pages/_about.scss, DEV-README.md Task #10).
 * - .driver__ph + sbc2_icon('image-placeholder') when it isn't.
 *
 * The hand-off's <image-slot> custom element is dev/prototype-only
 * (functions.php docblock) and is never rendered here.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'collective_eyebrow', 'The collective' );
$h1      = sbc2_field( 'collective_heading_line1', 'A bench of people' );
$h2      = sbc2_field( 'collective_heading_line2', 'who like getting unstuck.' );
$lede    = sbc2_field( 'collective_lede', "Designers, devs, writers, strategists, and researchers who'd rather do great work together than chase it alone. Here's a few of the drivers." );

$drivers = sbc2_field(
	'drivers',
	array(
		array( 'photo' => '', 'name' => 'Driver one', 'role' => 'Strategy & ops', 'driver_color' => 'sbc-yellow' ),
		array( 'photo' => '', 'name' => 'Driver two', 'role' => 'Brand & identity', 'driver_color' => 'sbc-teal' ),
		array( 'photo' => '', 'name' => 'Driver three', 'role' => 'Product design', 'driver_color' => 'sbc-green-accent' ),
		array( 'photo' => '', 'name' => 'Driver four', 'role' => 'Engineering', 'driver_color' => 'sbc-red' ),
		array( 'photo' => '', 'name' => 'Driver five', 'role' => 'Content & copy', 'driver_color' => 'sbc-blue-accent' ),
		array( 'photo' => '', 'name' => 'Driver six', 'role' => 'Research', 'driver_color' => 'sbc-green' ),
	)
);

$seats_intro = sbc2_field( 'collective_seats_intro', 'Want a seat on the bench?' );
$seats_label = sbc2_field( 'collective_seats_label', 'Careers · Drive with us' );
$seats_url   = sbc2_field( 'collective_seats_url', home_url( '/call-for-drivers/' ) );
?>
<section class="section-pad">
	<div class="wrap">
		<div class="sec-head">
			<div>
				<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 class="display-lg reveal" data-delay="1"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>
			</div>
			<p class="lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
		</div>

		<?php if ( ! empty( $drivers ) ) : ?>
			<div class="drivers-grid reveal">
				<?php foreach ( $drivers as $driver ) :
					$photo = isset( $driver['photo'] ) ? $driver['photo'] : '';
					$color = ! empty( $driver['driver_color'] ) ? $driver['driver_color'] : 'sbc-teal';
					?>
					<div class="driver" style="--driver-color: var(--<?php echo esc_attr( $color ); ?>);">
						<?php if ( is_array( $photo ) && ! empty( $photo['url'] ) ) : ?>
							<div class="driver__photo">
								<img src="<?php echo esc_url( $photo['url'] ); ?>" alt="<?php echo esc_attr( $photo['alt'] ?: $driver['name'] ); ?>">
							</div>
						<?php else : ?>
							<div class="driver__ph">
								<?php sbc2_icon( 'image-placeholder' ); ?>
							</div>
						<?php endif; ?>
						<h3><?php echo esc_html( $driver['name'] ); ?></h3>
						<span class="role"><?php echo esc_html( $driver['role'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<p class="lede reveal" style="margin-top:var(--space-8);max-width:none;">
			<?php echo esc_html( $seats_intro ); ?>
			<a href="<?php echo esc_url( $seats_url ); ?>" style="font-weight:600;"><?php echo esc_html( $seats_label ); ?> &rarr;</a>
		</p>
	</div>
</section>
