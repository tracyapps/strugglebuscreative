<?php
/** Show the configured Formidable form when available, with a direct email fallback. */

defined( 'ABSPATH' ) || exit;

$eyebrow   = sbc2_field( 'apply_eyebrow', 'Say hello' );
$h1        = sbc2_field( 'apply_heading_line1', 'Tell us what you make.' );
$h2        = sbc2_field( 'apply_heading_line2', "We'll take it from there." );
$lede      = sbc2_field( 'apply_lede', 'A few lines about your work and a portfolio link are plenty. We’ll be in touch if a project looks like a good fit.' );
$shortcode = sbc2_field( 'apply_form_shortcode', '' );

$points = sbc2_field(
	'apply_points',
	array(
		array( 'heading' => "Show, don't pitch", 'body' => 'A portfolio, a repo, a few links — whatever shows how you think.' ),
		array( 'heading' => 'No exclusivity', 'body' => 'Keep your own clients and your own name. This is a seat, not a leash.' ),
		array( 'heading' => 'Your availability', 'body' => 'Tell us what kinds of projects fit your schedule.' ),
	)
);
?>
<section class="section-pad" id="apply">
	<div class="wrap">
		<div class="apply-grid">
			<div>
				<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 class="display-md reveal" data-delay="1"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>
				<p class="lede reveal" data-delay="2" style="font-size:18px;"><?php echo esc_html( $lede ); ?></p>

				<?php if ( ! empty( $points ) ) : ?>
					<div class="value-list reveal" data-delay="2" style="margin-top:var(--space-8);">
						<?php foreach ( $points as $point ) : ?>
							<div class="v">
								<span class="ico"><?php sbc2_icon( 'apply-check' ); ?></span>
								<div>
									<b><?php echo esc_html( $point['heading'] ); ?></b>
									<p><?php echo esc_html( $point['body'] ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="form-card reveal" data-delay="1">
				<?php if ( ! empty( $shortcode ) && shortcode_exists( 'formidable' ) && has_shortcode( $shortcode, 'formidable' ) ) : ?>
					<?php echo do_shortcode( $shortcode ); ?>
				<?php else : ?>
					<h3>Send your portfolio</h3>
					<a href="mailto:drivers@strugglebuscreative.com">drivers@strugglebuscreative.com</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
