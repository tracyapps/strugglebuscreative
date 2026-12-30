<?php
/**
 * Case study detail — results stat grid (.cs-results).
 *
 * Ported from case-study.html. Emits the same data-count/data-prefix/
 * data-suffix contract the homepage stats already use (Task #13's
 * count-up JS, ported from theme/pages.js) — the visible inner text of
 * each <b> is always the literal string "0"; the JS animates it up to
 * data-count on scroll-into-view. See template-parts/services/faq.php
 * for the project's established `sbc2_field( name, $default_rows )`
 * repeater convention this follows.
 *
 * Must be called from inside The Loop (single-case_study.php).
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'results_eyebrow', 'Where it landed' );
$heading = sbc2_field( 'results_heading', 'A small team that finally looks like one.' );
$note    = sbc2_field( 'results_note', 'Numbers are placeholders — swap in the real outcomes once a project wraps. Soft results count too: "the team stopped dreading the flyer" is a perfectly good headline.' );

$items = sbc2_field(
	'results_items',
	array(
		array(
			'count'  => 1,
			'prefix' => '',
			'suffix' => '',
			'label'  => 'Identity system, replacing five orphan logos',
		),
		array(
			'count'  => 0,
			'prefix' => '~',
			'suffix' => ' hrs',
			'label'  => 'Designer time needed per social post now',
		),
		array(
			'count'  => 100,
			'prefix' => '',
			'suffix' => '%',
			'label'  => 'Of templates handed over to the team',
		),
	)
);
?>
<section class="section-pad" style="background:var(--color-bg-subtle);">
	<div class="wrap">
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="display-lg reveal" data-delay="1" style="margin-bottom:var(--space-10);max-width:20ch;"><?php echo esc_html( $heading ); ?></h2>
		<?php if ( ! empty( $items ) ) : ?>
			<div class="cs-results reveal">
				<?php foreach ( $items as $item ) :
					$count  = isset( $item['count'] ) ? (int) $item['count'] : 0;
					$prefix = isset( $item['prefix'] ) ? $item['prefix'] : '';
					$suffix = isset( $item['suffix'] ) ? $item['suffix'] : '';
					$label  = isset( $item['label'] ) ? $item['label'] : '';
					?>
					<div class="cs-result">
						<b
							data-count="<?php echo esc_attr( $count ); ?>"
							<?php if ( $prefix ) : ?>data-prefix="<?php echo esc_attr( $prefix ); ?>"<?php endif; ?>
							<?php if ( $suffix ) : ?>data-suffix="<?php echo esc_attr( $suffix ); ?>"<?php endif; ?>
						>0</b>
						<span><?php echo esc_html( $label ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php if ( $note ) : ?>
			<p class="lede reveal" style="margin-top:var(--space-8);"><?php echo esc_html( $note ); ?></p>
		<?php endif; ?>
	</div>
</section>
