<?php
/**
 * Drive — Page Hero (.page-hero).
 *
 * Ported from call-for-drivers.html's <section class="page-hero">. Same
 * shared "internal page" hero markup as services/hero.php — see that
 * file's docblock for the breadcrumbs/hero-bus precedent this reuses.
 *
 * One difference from Services' hero: the facts row here holds short
 * text values ("Remote", "Project-based", "Fair split") rather than
 * numbers, so the `stat_value`/`stat_label` sub-fields are reused as-is
 * (they're plain text fields already, nothing numeric-specific about
 * them) instead of inventing a separate field shape.
 *
 * Both CTA buttons point at on-page anchors (#apply / #seats) further
 * down this same template, not other pages, so their ACF fields store
 * plain anchor strings rather than home_url()-built URLs.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow    = sbc2_field( 'hero_eyebrow', 'Careers · Freelance collaborators' );
$h1_line1   = sbc2_field( 'hero_heading_line1', 'Come drive' );
$h1_line2   = sbc2_field( 'hero_heading_line2', 'with us.' );
$lede       = sbc2_field( 'hero_lede', 'We call our creative collaborators drivers. When a project could use your particular skills, we’ll talk through the work, budget and timing together. This is an invitation to introduce yourself for future projects.' );
$cta_label  = sbc2_field( 'hero_cta_label', 'Introduce yourself' );
$cta_anchor = sbc2_field( 'hero_cta_anchor', '#apply' );
$sec_label  = sbc2_field( 'hero_secondary_label', 'Explore specialties' );
$sec_anchor = sbc2_field( 'hero_secondary_anchor', '#seats' );

$stats = sbc2_field( 'hero_stats', array() );
?>
<section class="page-hero">
	<div class="page-hero__route" aria-hidden="true">
		<div class="page-hero__busline"></div>
		<div class="page-hero__bus">
			<?php sbc2_icon( 'hero-bus' ); ?>
		</div>
	</div>
	<div class="wrap page-hero__inner">
		<?php
		get_template_part(
			'template-parts/breadcrumbs',
			null,
			array(
				'crumbs'  => array(
					array( 'label' => 'Home', 'url' => home_url( '/' ) ),
				),
				'current' => 'Drive With Us',
			)
		);
		?>
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h1 class="display-xl reveal" data-delay="1"><?php echo esc_html( $h1_line1 ); ?><br><?php echo esc_html( $h1_line2 ); ?></h1>
		<p class="lede page-hero__lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
		<div class="page-hero__cta reveal" data-delay="3">
			<span class="magnetic" data-magnetic>
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $cta_anchor ); ?>">
					<?php echo esc_html( $cta_label ); ?>
					<?php sbc2_icon( 'arrow-right' ); ?>
				</a>
			</span>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( $sec_anchor ); ?>"><?php echo esc_html( $sec_label ); ?></a>
		</div>
		<?php if ( ! empty( $stats ) ) : ?>
			<div class="page-hero__facts reveal" data-delay="3">
				<?php foreach ( $stats as $stat ) : ?>
					<div class="stat"><b><?php echo esc_html( $stat['stat_value'] ); ?></b><span><?php echo esc_html( $stat['stat_label'] ); ?></span></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
