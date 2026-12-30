<?php
/**
 * Shared CTA band closer (.cta-band) — used at the bottom of every
 * internal page. NOT built as an ACF flexible-content layout (that
 * approach was dropped project-wide in favour of the flat-tabbed-
 * repeater pattern, see DEV-README.md) — each page's own ACF field
 * group carries its own "CTA band" tab of plain fields, and the
 * calling template passes them in here as $args so the markup itself
 * only lives in one place.
 *
 * Usage:
 *   get_template_part( 'template-parts/cta-band', null, array(
 *       'heading'         => 'Not sure which line you need?',
 *       'body'            => 'Tell us where it hurts…',
 *       'button_label'    => 'Tell us your struggles',
 *       'button_url'      => home_url( '/#contact' ),
 *       'secondary_label' => 'See our work',  // optional
 *       'secondary_url'   => home_url( '/work/' ), // optional
 *   ) );
 *
 * The optional secondary_label/secondary_url pair was added for the
 * About page (DEV-README.md, Task #10) — about.html's closing CTA is
 * the one page in the hand-off with two buttons instead of one. Kept
 * optional and additive so every existing single-button call site
 * (services/home/case-study/work-archive) is unaffected.
 *
 * Renders as a plain `.btn--on-dark` anchor, not the `.btn--ghost`
 * secondary style used elsewhere (services/hero.php, home/hero.php) —
 * `.cta-band` itself has an inverted dark background
 * (components/_cta-band.scss), and `.btn--ghost`'s dark-on-transparent
 * styling would be invisible there. `.btn--on-dark` is the existing
 * button variant already built for exactly this (components/_buttons.scss),
 * matching about.html's own `<a class="btn btn--on-dark btn--lg">`
 * verbatim. The wrapping flex div is an inline style, not a new class,
 * mirroring the hand-off's own
 * `style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center;"`
 * exactly rather than inventing undocumented SCSS for it.
 */

defined( 'ABSPATH' ) || exit;

$heading         = isset( $args['heading'] ) ? $args['heading'] : '';
$body            = isset( $args['body'] ) ? $args['body'] : '';
$button_label    = isset( $args['button_label'] ) ? $args['button_label'] : '';
$button_url      = isset( $args['button_url'] ) ? $args['button_url'] : home_url( '/#contact' );
$secondary_label = isset( $args['secondary_label'] ) ? $args['secondary_label'] : '';
$secondary_url   = isset( $args['secondary_url'] ) ? $args['secondary_url'] : '';

if ( '' === $heading ) {
	return;
}
?>
<section class="section-pad" style="padding-top:0;">
	<div class="wrap">
		<div class="cta-band reveal">
			<span class="cta-band__route" aria-hidden="true"></span>
			<h2><?php echo esc_html( $heading ); ?></h2>
			<?php if ( '' !== $body ) : ?>
				<p><?php echo esc_html( $body ); ?></p>
			<?php endif; ?>
			<?php if ( '' !== $button_label || '' !== $secondary_label ) : ?>
				<div style="display:flex;gap:14px;flex-wrap:wrap;justify-content:center;">
					<?php if ( '' !== $button_label ) : ?>
						<span class="magnetic" data-magnetic>
							<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $button_url ); ?>">
								<?php echo esc_html( $button_label ); ?>
								<?php sbc2_icon( 'arrow-right' ); ?>
							</a>
						</span>
					<?php endif; ?>
					<?php if ( '' !== $secondary_label ) : ?>
						<a class="btn btn--on-dark btn--lg" href="<?php echo esc_url( $secondary_url ); ?>"><?php echo esc_html( $secondary_label ); ?></a>
					<?php endif; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
