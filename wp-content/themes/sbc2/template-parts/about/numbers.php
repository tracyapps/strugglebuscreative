<?php
/**
 * About — "By the numbers" count-up stat grid (.numbers).
 *
 * Ported from about.html's <section style="background:var(--color-bg-
 * subtle);padding-block:clamp(48px,7vw,96px);">. The literal inline
 * style is reproduced verbatim (same precedent as numbers.php's
 * sibling sections in this template and as cta-band.php's flex wrapper)
 * rather than promoted to a new SCSS class for a one-off section.
 *
 * Each stat prints as <b data-count="…" data-suffix="…">0</b> — the
 * "0" text content and the two data-attributes are exactly what the
 * count-up animation script expects to find and animate from (see
 * DEV-README.md, Task #13 for that script's porting status into this
 * theme's own JS pipeline; the markup here is correct regardless of
 * whether the script has landed yet).
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'numbers_eyebrow', 'By the numbers' );

$stats = sbc2_field(
	'numbers_items',
	array(
		array( 'count' => 14, 'suffix' => '', 'label' => 'Drivers on the roster and counting' ),
		array( 'count' => 60, 'suffix' => '+', 'label' => 'Projects routed since we started' ),
		array( 'count' => 2, 'suffix' => ' days', 'label' => 'Typical time to a real human reply' ),
		array( 'count' => 100, 'suffix' => '%', 'label' => 'Projects handed over with the keys' ),
	)
);
?>
<section class="section-pad" style="background:var(--color-bg-subtle);padding-block:clamp(48px,7vw,96px);">
	<div class="wrap">
		<p class="eyebrow reveal" style="margin-bottom:var(--space-8);"><?php echo esc_html( $eyebrow ); ?></p>
		<?php if ( ! empty( $stats ) ) : ?>
			<div class="numbers reveal">
				<?php foreach ( $stats as $stat ) : ?>
					<div class="num">
						<b data-count="<?php echo esc_attr( $stat['count'] ); ?>" data-suffix="<?php echo esc_attr( $stat['suffix'] ); ?>">0</b>
						<span><?php echo esc_html( $stat['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
