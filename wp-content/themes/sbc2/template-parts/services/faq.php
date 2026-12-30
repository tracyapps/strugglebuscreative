<?php
/**
 * Services — FAQ accordion (.faq).
 *
 * Ported from services.html's final pre-CTA <section>. Uses the
 * GENERIC shared accordion behaviour (`data-accordion` with no value
 * means multi-open is allowed) — distinct from the catalog's own
 * single-open `.svc-line` accordion above (template-parts/services/
 * catalog.php), which is intentionally a separate implementation.
 *
 * Shares the same `plus` icon key as the catalog toggle; CSS rotates
 * it 135deg on `data-open="true"` (components/_accordion.scss).
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'faq_eyebrow', 'Before you board' );
$h1      = sbc2_field( 'faq_heading_line1', 'Questions, answered' );
$h2      = sbc2_field( 'faq_heading_line2', 'without the runaround.' );

$items = sbc2_field(
	'faq_items',
	array(
		array(
			'open_by_default' => true,
			'question'        => 'Can we start with just an accessibility review?',
			'answer'          => "Yes. Send a link and tell us what someone needs to do there. We’ll suggest a scope and fee before you decide whether to go ahead.",
		),
		array(
			'open_by_default' => false,
			'question'        => 'Can you take over a half-finished project?',
			'answer'          => "Yes. We'll audit what exists, tell you honestly what's worth keeping, and map the shortest route to finished. No shame about the state it's in.",
		),
		array(
			'open_by_default' => false,
			'question'        => 'What happens when the project ends?',
			'answer'          => 'You get the keys — files, docs, logins, and a walkthrough so your team can run it without us. We stick around for the questions that come up at mile 1,000, and a ride-along retainer is there if you want backup.',
		),
		array(
			'open_by_default' => false,
			'question'        => 'Are you a good fit for small teams and nonprofits?',
			'answer'          => "That's exactly who we built this for. Founders, small teams, nonprofits, and local orgs whose creative needs have outgrown their bandwidth. We scope to your budget and tell you plainly what it'll get you.",
		),
	)
);
?>
<section class="section-pad">
	<div class="wrap wrap--narrow">
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="display-lg reveal" data-delay="1" style="margin-bottom:var(--space-10);"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>

		<?php if ( ! empty( $items ) ) : ?>
			<div class="faq reveal" data-accordion>
				<?php foreach ( $items as $item ) :
					$is_open = ! empty( $item['open_by_default'] );
					?>
					<div class="faq__item" data-acc-item data-open="<?php echo $is_open ? 'true' : 'false'; ?>">
						<button class="faq__q" data-acc-trigger aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
							<?php echo esc_html( $item['question'] ); ?>
							<span class="ic" aria-hidden="true"><?php sbc2_icon( 'plus' ); ?></span>
						</button>
						<div class="faq__panel"><div><p><?php echo esc_html( $item['answer'] ); ?></p></div></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
