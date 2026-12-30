<?php
/**
 * Case study detail — meta facts strip (<dl class="cs-meta">).
 *
 * Ported from case-study.html. The "Services" definition reads this
 * post's service_tags terms directly (core WP taxonomy — already
 * assigned in the standard "Service Tags" box on the edit screen, same
 * terms the /work/ archive filters on). These render as plain, neutral
 * .chip spans — NOT the coloured .work-tag--{color} pills work-card.php
 * uses on the archive grid (DOCUMENTED DEVIATION-that-isn't, DEV-README.md
 * Task #9: the hand-off's case-study.html literally uses
 * <span class="chip">Strategy</span>, not a coloured tag pill, so the
 * per-term `tag_color` ACF field is intentionally not read here).
 *
 * Must be called from inside The Loop (single-case_study.php).
 */

defined( 'ABSPATH' ) || exit;

$terms = get_the_terms( get_the_ID(), 'service_tags' );
$terms = ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();

$timeline = sbc2_field( 'meta_timeline', '8 weeks' );
$seat     = sbc2_field( 'meta_seat', 'Strategy, identity, build' );
$keys     = sbc2_field( 'meta_keys', 'Brand kit + CMS + training' );
?>
<section style="padding-top:0;">
	<div class="wrap wrap--narrow">
		<dl class="cs-meta reveal">
			<div>
				<dt>Services</dt>
				<dd>
					<?php if ( ! empty( $terms ) ) : ?>
						<?php foreach ( $terms as $term ) : ?>
							<span class="chip"><?php echo esc_html( $term->name ); ?></span>
						<?php endforeach; ?>
					<?php else : ?>
						<span class="chip">Strategy</span>
					<?php endif; ?>
				</dd>
			</div>
			<div>
				<dt>Timeline</dt>
				<dd><?php echo esc_html( $timeline ); ?></dd>
			</div>
			<div>
				<dt>Our seat</dt>
				<dd><?php echo esc_html( $seat ); ?></dd>
			</div>
			<div>
				<dt>The keys</dt>
				<dd><?php echo esc_html( $keys ); ?></dd>
			</div>
		</dl>
	</div>
</section>
