<?php
/**
 * Drive — "Why this bus" perks grid (.perks .perk).
 *
 * Ported from call-for-drivers.html's section right after the hero.
 * Structurally identical to about/how-we-work.php's .value-list (an
 * eyebrow+heading .sec-head, then a grid of icon+heading+body items),
 * but the hand-off uses its own `.perks`/`.perk` classes here instead
 * of `.value-list`/`.v`, so the markup follows that distinction rather
 * than collapsing the two into one shared partial.
 *
 * The heading is three lines (not the usual two), so this template
 * carries its own heading_line1/2/3 fields rather than reusing the
 * two-line convention used elsewhere.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'perks_eyebrow', 'Why this bus' );
$h1      = sbc2_field( 'perks_heading_line1', 'The good parts of' );
$h2      = sbc2_field( 'perks_heading_line2', 'freelance, minus the parts' );
$h3      = sbc2_field( 'perks_heading_line3', 'that wear you down.' );
$lede    = sbc2_field( 'perks_lede', "You're great at the craft. We're great at the unglamorous scaffolding around it — so the work stays the work." );

$perks = sbc2_field(
	'perks_items',
	array(
		array(
			'icon'    => 'drive-leads',
			'heading' => 'We chase the leads, not you',
			'body'    => "No cold outreach, no proposals into the void. Projects come pre-scoped with a brief and a budget that's already been agreed.",
		),
		array(
			'icon'    => 'drive-fit',
			'heading' => 'Pick what fits your week',
			'body'    => 'Take the projects that suit your craft and your capacity. Busy season? Sit one out. We don\'t punish a "not this time."',
		),
		array(
			'icon'    => 'drive-rates',
			'heading' => 'Fair rates, paid on time',
			'body'    => "Transparent splits agreed up front and invoices that actually get paid when they're due. No silent drowning over money.",
		),
		array(
			'icon'    => 'drive-crew',
			'heading' => 'A crew, not a job board',
			'body'    => "Real collaborators to bounce work off, cover a deadline, or learn from. Getting stuck is normal here — you won't do it alone.",
		),
	)
);
?>
<section class="section-pad" style="padding-top:clamp(32px,4vw,56px);">
	<div class="wrap">
		<div class="sec-head">
			<div>
				<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 class="display-lg reveal" data-delay="1"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?><br><?php echo esc_html( $h3 ); ?></h2>
			</div>
			<p class="lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
		</div>

		<?php if ( ! empty( $perks ) ) : ?>
			<div class="perks reveal">
				<?php foreach ( $perks as $perk ) : ?>
					<div class="perk">
						<span class="ico" aria-hidden="true"><?php sbc2_icon( $perk['icon'] ); ?></span>
						<div>
							<b><?php echo esc_html( $perk['heading'] ); ?></b>
							<p><?php echo esc_html( $perk['body'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
