<?php
/**
 * Case study detail — narrative body (.cs-body), driven by the
 * `body` ACF flexible-content field (acf-json/group_sbc2_case_study.json).
 *
 * Ported from case-study.html's .cs-body — a fixed sequence of: text
 * block / pull quote / text block / single figure / phases stepper /
 * paired figure. Flexible content lets an editor reorder, repeat, or
 * drop any of those per case study (see the field group's own
 * `instructions` for why this is flexible_content rather than a fixed
 * repeater — DEV-README.md, Task #9 & #14).
 *
 * Uses `sbc2_field( 'body', $default )` rather than have_rows() — same
 * convention as every other repeater in this theme (e.g.
 * template-parts/services/faq.php's `faq_items`): get_field() on an
 * empty flexible-content field returns false/array(), which
 * sbc2_field() catches and swaps for the literal default array below,
 * so a freshly-created case study still looks right out of the box.
 * That default array is a verbatim transcription of case-study.html's
 * demo copy. Each row carries 'acf_fc_layout' (ACF's own key, set to
 * the matching layout's `name`) so the switch below works identically
 * whether the rows came from ACF or from this fallback.
 *
 * DOCUMENTED DECISIONS (DEV-README.md, Task #9):
 *
 * 1. Pull-quote quotation marks. The ACF field's instructions say
 *    marks are "added automatically by the template" — this renders
 *    straight double quotes around the value to match the hand-off's
 *    literal markup exactly (plain " ", not typographic curly quotes —
 *    case-study.html itself uses straight quotes).
 *
 * 2. Figure images. No custom image size is registered for body
 *    figures (unlike the hero cover / work-card thumbnail) — these are
 *    freeform editor uploads of unpredictable subject matter, so this
 *    uses ACF's built-in "large" size and lets `.cs-figure img`'s
 *    `object-fit: cover` (pages/_case-study.scss) do the cropping.
 *    Falls back to the shared image-placeholder icon per slot when no
 *    image is set, matching work-card.php's no-thumbnail convention.
 *
 * Must be called from inside The Loop (single-case_study.php).
 */

defined( 'ABSPATH' ) || exit;

$default_body = array(
	array(
		'acf_fc_layout' => 'block',
		'eyebrow'       => 'The struggle',
		'heading'       => 'The brand was running on fumes.',
		'paragraphs'    => array(
			array(
				'text'  => 'Years of well-meaning volunteers had left five different logos, three fonts, and a color palette that shifted depending on who made the flyer. New staff had nothing to point to. Every poster, post, and donation page felt like it came from a different organization — which made a small team look smaller than it was.',
				'muted' => true,
			),
			array(
				'text'  => 'They didn\'t need a louder brand. They needed one they could actually use, without a designer on call for every social post.',
				'muted' => true,
			),
		),
	),
	array(
		'acf_fc_layout' => 'pull',
		'quote'         => 'We were spending more time arguing about which logo to use than doing the work the logo was for.',
	),
	array(
		'acf_fc_layout' => 'block',
		'eyebrow'       => 'The route we plotted',
		'heading'       => 'Strategy first, decoration second.',
		'paragraphs'    => array(
			array(
				'text'  => 'We started where we always do — not with sketches, but with the question underneath. Who is this for, what do they need to feel, and which decisions can we make once so the team never has to re-litigate them. From there, a single identity system: one logo with clear rules, a tight type and color set, and templates the team could run themselves.',
				'muted' => false,
			),
		),
	),
	array(
		'acf_fc_layout' => 'figure',
		'variant'       => 'single',
		'image_1'       => null,
		'image_2'       => null,
		'caption'       => 'Replace with a real artifact — moodboard, logo exploration, or before/after.',
	),
	array(
		'acf_fc_layout' => 'phases',
		'eyebrow'       => 'How it drove',
		'heading'       => 'Seven stops, no surprises.',
		'items'         => array(
			array(
				'step_label' => 'Stop 01 · All aboard',
				'title'      => 'A real conversation',
				'body'       => 'We listened for the thing underneath the thing — what was actually slowing the team down day to day.',
			),
			array(
				'step_label' => 'Stop 02 · Plot the route',
				'title'      => 'One strategy to repeat',
				'body'       => 'Positioning and messaging the team could apply themselves, instead of a 60-page binder nobody opens.',
			),
			array(
				'step_label' => 'Stop 03 · Build the kit',
				'title'      => 'One identity, with rules',
				'body'       => 'A flexible logo, a tight type and color system, and components designed to survive a busy Tuesday.',
			),
			array(
				'step_label' => 'Stop 04 · Learn to drive',
				'title'      => 'Templates & training',
				'body'       => 'Canva and CMS templates plus a live walkthrough, so the team left able to run it without us.',
			),
		),
	),
	array(
		'acf_fc_layout' => 'figure',
		'variant'       => 'pair',
		'image_1'       => null,
		'image_2'       => null,
		'caption'       => '',
	),
);

$body_rows = sbc2_field( 'body', $default_body );
?>
<section class="section-pad" style="padding-top:0;">
	<div class="wrap wrap--narrow">
	<div class="cs-body">
	<div>
		<?php foreach ( $body_rows as $row ) :
			$layout = isset( $row['acf_fc_layout'] ) ? $row['acf_fc_layout'] : '';

			switch ( $layout ) :

				case 'block' :
					$eyebrow    = isset( $row['eyebrow'] ) ? $row['eyebrow'] : '';
					$heading    = isset( $row['heading'] ) ? $row['heading'] : '';
					$paragraphs = ! empty( $row['paragraphs'] ) ? $row['paragraphs'] : array();
					?>
					<div class="cs-block reveal">
						<?php if ( $eyebrow ) : ?><p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
						<?php if ( $heading ) : ?><h2><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
						<?php foreach ( $paragraphs as $para ) :
							$text  = isset( $para['text'] ) ? $para['text'] : '';
							$muted = ! empty( $para['muted'] );
							if ( ! $text ) {
								continue;
							}
							?>
							<p<?php echo $muted ? ' class="muted"' : ''; ?>><?php echo esc_html( $text ); ?></p>
						<?php endforeach; ?>
					</div>
					<?php
					break;

				case 'pull' :
					$quote = isset( $row['quote'] ) ? $row['quote'] : '';
					if ( $quote ) :
						?>
						<p class="cs-pull reveal">&quot;<?php echo esc_html( $quote ); ?>&quot;</p>
						<?php
					endif;
					break;

				case 'phases' :
					$eyebrow = isset( $row['eyebrow'] ) ? $row['eyebrow'] : '';
					$heading = isset( $row['heading'] ) ? $row['heading'] : '';
					$items   = ! empty( $row['items'] ) ? $row['items'] : array();
					?>
					<div class="cs-block reveal">
						<?php if ( $eyebrow ) : ?><p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p><?php endif; ?>
						<?php if ( $heading ) : ?><h2><?php echo esc_html( $heading ); ?></h2><?php endif; ?>
						<?php if ( ! empty( $items ) ) : ?>
							<div class="cs-phases">
								<?php foreach ( $items as $item ) :
									get_template_part(
										'template-parts/case-study/phase',
										null,
										array(
											'step_label' => isset( $item['step_label'] ) ? $item['step_label'] : '',
											'title'      => isset( $item['title'] ) ? $item['title'] : '',
											'body'       => isset( $item['body'] ) ? $item['body'] : '',
										)
									);
								endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
					<?php
					break;

				case 'figure' :
					$variant = ! empty( $row['variant'] ) ? $row['variant'] : 'single';
					$caption = isset( $row['caption'] ) ? $row['caption'] : '';
					$images  = ( 'pair' === $variant )
						? array( $row['image_1'], $row['image_2'] )
						: array( $row['image_1'] );
					?>
					<figure class="cs-figure reveal<?php echo ( 'pair' === $variant ) ? ' cs-figure--pair' : ''; ?>">
						<?php foreach ( $images as $img ) : ?>
							<?php if ( ! empty( $img ) && is_array( $img ) ) : ?>
								<img
									src="<?php echo esc_url( ! empty( $img['sizes']['large'] ) ? $img['sizes']['large'] : $img['url'] ); ?>"
									alt="<?php echo esc_attr( $img['alt'] ); ?>"
									loading="lazy"
								/>
							<?php else : ?>
								<span class="cs-figure__placeholder" aria-hidden="true"><?php sbc2_icon( 'image-placeholder' ); ?></span>
							<?php endif; ?>
						<?php endforeach; ?>
						<?php if ( $caption && 'pair' !== $variant ) : ?>
							<figcaption><?php echo esc_html( $caption ); ?></figcaption>
						<?php endif; ?>
					</figure>
					<?php
					break;

			endswitch;
		endforeach; ?>
	</div>
	</div>
	</div>
</section>
