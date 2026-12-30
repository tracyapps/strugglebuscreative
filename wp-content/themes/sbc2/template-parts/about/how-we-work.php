<?php
/**
 * About — "How the bus runs" value list (.value-list).
 *
 * Ported from about.html's closing content section before the CTA
 * band. Background tint + heading reuse the same inline-style
 * precedent as numbers.php (one-off section background, not a new
 * SCSS class). Icons come from the shared inc/icons.php registry —
 * flagship-channels/about-crew/about-spark are the three keys the
 * hand-off uses here, already confirmed present in that registry.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'how_eyebrow', 'How the bus runs' );
$heading = sbc2_field( 'how_heading', 'Who’s on your project?' );

$values = sbc2_field(
	'value_items',
	array(
		array(
			'icon'    => 'flagship-channels',
			'heading' => 'One point of contact',
			'body'    => "You get a lead who knows the whole project, not a rotating cast of account managers reading from a deck.",
		),
		array(
			'icon'    => 'about-crew',
			'heading' => 'The right crew, every time',
			'body'    => "When a project needs an extra hand, we bring in a specialist and explain their role before work starts.",
		),
		array(
			'icon'    => 'about-spark',
			'heading' => 'Access from day one',
			'body'    => "We check color, type, navigation and forms while we design. You see what we tested and what still needs attention.",
		),
	)
);
?>
<section class="section-pad" style="background:var(--color-bg-subtle);">
	<div class="wrap wrap--narrow">
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="display-lg reveal" data-delay="1"><?php echo esc_html( $heading ); ?></h2>

		<?php if ( ! empty( $values ) ) : ?>
			<div class="value-list reveal">
				<?php foreach ( $values as $value ) : ?>
					<div class="v">
						<span class="ico" aria-hidden="true"><?php sbc2_icon( $value['icon'] ); ?></span>
						<div>
							<b><?php echo esc_html( $value['heading'] ); ?></b>
							<p><?php echo esc_html( $value['body'] ); ?></p>
						</div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
