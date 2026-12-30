<?php
/**
 * Homepage — Drivers Teaser ("call for drivers" card + 3 seat rows).
 *
 * Ported from index.html's <section class="drivers" id="drivers">.
 * `drivers_cta_link` is an ACF page_link field (falls back to the
 * call-for-drivers/ slug) so the link follows the actual Page once one
 * exists, instead of hardcoding a static-site .html filename.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = sbc2_field( 'drivers_eyebrow', 'Call for drivers' );
$heading   = sbc2_field( 'drivers_heading', 'Good with a craft and a deadline? Come drive with us.' );
$body      = sbc2_field( 'drivers_body', "Struggle Bus is a roster of independent makers — designers, devs, writers, strategists — who'd rather pick up great projects than chase their own. We handle the route; you do the work you love." );
$cta_label = sbc2_field( 'drivers_cta_label', 'See open seats' );
$cta_link  = sbc2_field( 'drivers_cta_link', home_url( '/drive-with-us/' ) );
$cta_url   = is_array( $cta_link ) ? get_permalink( $cta_link ) : $cta_link;

$seats = sbc2_field(
	'drivers_seats',
	array(
		array( 'icon' => 'seat-design', 'title' => 'Designers & illustrators', 'subtitle' => 'Brand, web, the lot' ),
		array( 'icon' => 'seat-dev', 'title' => 'Developers', 'subtitle' => 'Front-end, WordPress, full-stack' ),
		array( 'icon' => 'seat-writer', 'title' => 'Writers & strategists', 'subtitle' => 'Voice, content, the plan' ),
	)
);
?>

<section class="drivers section-pad" id="drivers">
	<div class="wrap">
		<div class="drivers__card reveal">
			<span class="drivers__route" aria-hidden="true"></span>
			<div>
				<p class="eyebrow" style="color:color-mix(in oklab, var(--color-bg) 70%, transparent);"><?php echo esc_html( $eyebrow ); ?></p>
				<h2><?php echo esc_html( $heading ); ?></h2>
				<p><?php echo esc_html( $body ); ?></p>
				<span class="magnetic" data-magnetic>
					<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $cta_url ); ?>">
						<?php echo esc_html( $cta_label ); ?>
						<?php sbc2_icon( 'arrow-right' ); ?>
					</a>
				</span>
			</div>
			<?php if ( ! empty( $seats ) ) : ?>
				<div class="drivers__seats">
					<?php foreach ( $seats as $seat ) : ?>
						<div class="seat">
							<span class="ico" aria-hidden="true"><?php sbc2_icon( $seat['icon'] ); ?></span>
							<span><b><?php echo esc_html( $seat['title'] ); ?></b><span><?php echo esc_html( $seat['subtitle'] ); ?></span></span>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
