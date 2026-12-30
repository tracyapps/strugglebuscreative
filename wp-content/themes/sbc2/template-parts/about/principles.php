<?php
/**
 * About — "Four rules of the road" principles grid (.principles).
 *
 * Ported from about.html's <section> immediately after the manifesto.
 * Numbered 01–04 automatically from the repeater's row order, matching
 * this codebase's established convention for short editable lists (see
 * acf-json/group_sbc2_services.json's service_lines instructions) —
 * no separate "number" sub-field for an editor to keep in sync.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'principles_eyebrow', 'How we drive' );
$h1      = sbc2_field( 'principles_heading_line1', 'Four rules of' );
$h2      = sbc2_field( 'principles_heading_line2', 'the road.' );
$lede    = sbc2_field( 'principles_lede', "Not a values poster nobody reads. These are the things we'll actually say no to work over." );

$principles = sbc2_field(
	'principles_items',
	array(
		array(
			'heading' => 'Strategy rides up front',
			'body'    => "We won't build you the wrong thing beautifully. Direction comes before decoration, every single time — even when it's the less exciting answer.",
		),
		array(
			'heading' => 'No jargon tolls',
			'body'    => 'Plain language, honest timelines, real prices. If we say it, we can explain it without a slide deck or a smoke machine.',
		),
		array(
			'heading' => "You're a co-driver",
			'body'    => 'Nothing important gets decided about you, without you. Your expertise plus our craft beats either one alone.',
		),
		array(
			'heading' => 'We hand over the keys',
			'body'    => "Training and handoff aren't an upsell. We don't strand you with something only we can run. No black boxes, no hostage situations.",
		),
	)
);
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

		<?php if ( ! empty( $principles ) ) : ?>
			<div class="principles reveal">
				<?php foreach ( $principles as $i => $principle ) : ?>
					<div class="principle">
						<span class="n"><?php echo esc_html( sprintf( '%02d', $i + 1 ) ); ?></span>
						<h3><?php echo esc_html( $principle['heading'] ); ?></h3>
						<p><?php echo esc_html( $principle['body'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
