<?php
/**
 * Services — Engagement Models (.models pricing cards).
 *
 * Ported from services.html's <section id="models">. Three cards —
 * Sprint / Project / Ride-along — where the middle "Project" card is
 * visually and structurally featured, not just a colour swap:
 *
 * - Featured card: `.model--feature`, gets a `.model__tag` ribbon, and
 *   its CTA is a `.btn--primary` wrapped in a full-width `.magnetic`
 *   span (`style="display:block;"` / `style="width:100%;"` in the
 *   prototype, reproduced here as inline styles same as the source).
 * - Non-featured cards: plain `.btn--ghost` anchor, no magnetic
 *   wrapper, no tag ribbon.
 *
 * This branch is driven by the `featured` true/false sub-field on the
 * `engagement_models` repeater — see acf-json/group_sbc2_services.json.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'models_eyebrow', 'Ways to ride' );
$h1      = sbc2_field( 'models_heading_line1', 'Three ways to' );
$h2      = sbc2_field( 'models_heading_line2', 'book a seat.' );
$lede    = sbc2_field( 'models_lede', 'However you start, you get the same strategy-first approach and the same honest pricing. No jargon tolls.' );

$models = sbc2_field(
	'engagement_models',
	array(
		array(
			'name'          => 'Sprint',
			'featured'      => false,
			'tag_label'     => '',
			'price_amount'  => 'From $4k',
			'price_suffix'  => '/ fixed',
			'description'   => 'A focused two-to-three-week burst to get one thing unstuck — an audit, a landing page, a messaging reset.',
			'bullets'       => array( array( 'label' => 'One clear goal, fixed scope' ), array( 'label' => 'Async + one working session' ), array( 'label' => 'Handoff docs included' ) ),
			'button_label'  => 'Plan a sprint',
			'button_url'    => '',
			'button_style'  => 'ghost',
		),
		array(
			'name'          => 'Project',
			'featured'      => true,
			'tag_label'     => 'Most booked',
			'price_amount'  => 'Custom',
			'price_suffix'  => '/ scoped',
			'description'   => 'The full route — strategy through build, launch, and training. Two or three service lines, run together.',
			'bullets'       => array( array( 'label' => 'Strategy rides up front' ), array( 'label' => 'Weekly check-ins, no surprises' ), array( 'label' => 'Training &amp; full handoff' ) ),
			'button_label'  => 'Scope a project',
			'button_url'    => '',
			'button_style'  => 'solid',
		),
		array(
			'name'          => 'Ride-along',
			'featured'      => false,
			'tag_label'     => '',
			'price_amount'  => 'From $2k',
			'price_suffix'  => '/ month',
			'description'   => 'An ongoing seat on the bus — a set number of hours each month for content, upkeep, and the next thing.',
			'bullets'       => array( array( 'label' => 'Flexible monthly hours' ), array( 'label' => 'Priority on your queue' ), array( 'label' => 'Cancel any time, keep the keys' ) ),
			'button_label'  => 'Hop on',
			'button_url'    => '',
			'button_style'  => 'ghost',
		),
	)
);
?>
<section class="section-pad" id="models" style="background:var(--color-bg-subtle);">
	<div class="wrap">
		<div class="sec-head">
			<div>
				<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 class="display-lg reveal" data-delay="1"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>
			</div>
			<p class="lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
		</div>

		<?php if ( ! empty( $models ) ) : ?>
			<div class="models reveal">
				<?php foreach ( $models as $model ) :
					$featured     = ! empty( $model['featured'] );
					$bullets      = ! empty( $model['bullets'] ) ? (array) $model['bullets'] : array();
					$button_url   = ! empty( $model['button_url'] ) ? $model['button_url'] : home_url( '/#contact' );
					$button_style = ! empty( $model['button_style'] ) ? $model['button_style'] : 'ghost';
					?>
					<div class="model<?php echo $featured ? ' model--feature' : ''; ?>">
						<?php if ( $featured && ! empty( $model['tag_label'] ) ) : ?>
							<span class="model__tag"><?php echo esc_html( $model['tag_label'] ); ?></span>
						<?php endif; ?>
						<h3><?php echo esc_html( $model['name'] ); ?></h3>
						<p class="model__price"><?php echo esc_html( $model['price_amount'] ); ?><small> <?php echo esc_html( $model['price_suffix'] ); ?></small></p>
						<p><?php echo esc_html( $model['description'] ); ?></p>
						<?php if ( ! empty( $bullets ) ) : ?>
							<ul>
								<?php foreach ( $bullets as $bullet ) : ?>
									<li><?php sbc2_icon( 'check' ); ?><?php echo wp_kses_post( $bullet['label'] ); ?></li>
								<?php endforeach; ?>
							</ul>
						<?php endif; ?>
						<?php if ( $featured || 'solid' === $button_style ) : ?>
							<span class="magnetic" data-magnetic style="display:block;">
								<a class="btn btn--primary" href="<?php echo esc_url( $button_url ); ?>" style="width:100%;"><?php echo esc_html( $model['button_label'] ); ?></a>
							</span>
						<?php else : ?>
							<a class="btn btn--ghost" href="<?php echo esc_url( $button_url ); ?>"><?php echo esc_html( $model['button_label'] ); ?></a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
