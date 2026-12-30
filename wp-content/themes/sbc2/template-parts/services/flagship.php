<?php
/**
 * Services — Flagship strategy band (.flagship).
 *
 * Ported from services.html's flagship <section>. Rows 1 and 4 of
 * .flagship__list reuse the existing care-strategy / care-drive icon
 * keys byte-for-byte (same markup in the hand-off); rows 2 and 3 use the
 * two new flagship-channels / flagship-roadmap keys added to
 * inc/icons.php for this template.
 *
 * DOCUMENTED DEVIATION (DEV-README.md, Task #14): the body paragraph's
 * inline `<em style="...">off it</em>` accent is replaced with
 * `<em class="is-accent">`, matching the same fix already applied to the
 * homepage's Route stops (template-parts/home/route.php) — sanitized
 * with the same strict wp_kses() allow-list (em + class only).
 */

defined( 'ABSPATH' ) || exit;

$eyebrow   = sbc2_field( 'flagship_eyebrow', 'Brand & web design' );
$heading   = sbc2_field( 'flagship_heading', 'From a new look to a working website.' );
$body      = sbc2_field( 'flagship_body', 'Maybe your logo still fits, but your website makes it hard to book an appointment. Maybe the whole thing needs a rethink. We’ll figure out what to keep, design what’s missing and show your team how to run it.' );
$cta_label = sbc2_field( 'flagship_cta_label', 'Talk through a project' );

$points = sbc2_field(
	'flagship_points',
	array(
		array( 'icon' => 'care-strategy', 'text' => 'Logo, type and color guidelines' ),
		array( 'icon' => 'flagship-channels', 'text' => 'Web design and WordPress development' ),
		array( 'icon' => 'flagship-roadmap', 'text' => 'Keyboard and screen reader testing' ),
		array( 'icon' => 'care-drive', 'text' => 'Templates and a hands-on walkthrough' ),
	)
);

// Strict allow-list for body markup — see header docblock.
$body_allowed_html = array( 'em' => array( 'class' => array() ) );
?>
<section class="section-pad" style="padding-top:clamp(32px,4vw,56px);">
	<div class="wrap">
		<div class="flagship reveal">
			<div class="flagship__in">
				<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
				<h2><?php echo esc_html( $heading ); ?></h2>
				<p><?php echo wp_kses( $body, $body_allowed_html ); ?></p>
				<div style="margin-top:var(--space-7);">
					<span class="magnetic" data-magnetic>
						<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
							<?php echo esc_html( $cta_label ); ?>
							<?php sbc2_icon( 'arrow-right' ); ?>
						</a>
					</span>
				</div>
			</div>
			<?php if ( ! empty( $points ) ) : ?>
				<div class="flagship__list">
					<?php foreach ( $points as $point ) : ?>
						<div class="row">
							<span class="ico"><?php sbc2_icon( $point['icon'] ); ?></span>
							<b><?php echo esc_html( $point['text'] ); ?></b>
						</div>
					<?php endforeach; ?>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>
