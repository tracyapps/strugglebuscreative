<?php
/**
 * Homepage — Care Grid ("why ride with us" promise cards).
 *
 * Ported from index.html's <section class="care section-pad" id="care">.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'care_eyebrow', 'Why ride with us' );
$heading = sbc2_field( 'care_heading', 'A studio that treats getting stuck as normal.' );

$cards = sbc2_field(
	'care_cards',
	array(
		array(
			'icon'  => 'care-strategy',
			'title' => 'Strategy rides up front',
			'body'  => "We won't build you the wrong thing beautifully. Direction comes before decoration, every single time.",
		),
		array(
			'icon'  => 'care-jargon',
			'title' => 'No jargon tolls',
			'body'  => 'Plain language, honest timelines, real prices. If we say it, we can explain it without a slide deck.',
		),
		array(
			'icon'  => 'care-drive',
			'title' => 'You leave knowing how to drive',
			'body'  => "Training and handoff aren't an upsell. We don't strand you with something only we can run.",
		),
	)
);
?>

<section class="care section-pad" id="care">
	<div class="wrap">
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="display-lg reveal" data-delay="1" style="max-width:18ch;"><?php echo esc_html( $heading ); ?></h2>

		<?php if ( ! empty( $cards ) ) : ?>
			<div class="care__grid">
				<?php foreach ( $cards as $i => $card ) : ?>
					<div class="care-card reveal" <?php echo $i > 0 ? 'data-delay="' . (int) $i . '"' : ''; ?>>
						<span class="ico" aria-hidden="true"><?php sbc2_icon( $card['icon'] ); ?></span>
						<h3><?php echo esc_html( $card['title'] ); ?></h3>
						<p><?php echo esc_html( $card['body'] ); ?></p>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
