<?php
/**
 * Services — Page Hero (.page-hero).
 *
 * Ported from services.html's <section class="page-hero">. This is the
 * shared "internal page" hero (components/_page-hero.scss) used by every
 * template except front-page.php, which has its own bigger .hero.
 *
 * The decorative bus graphic is byte-identical to the hero-bus icon key
 * already registered in inc/icons.php for the homepage hero, so it's
 * reused here rather than re-declared.
 *
 * Breadcrumbs are rendered via the shared template-parts/breadcrumbs.php
 * partial (see that file's docblock) so every other internal page reuses
 * the same markup/behaviour instead of each hero hand-rolling its own.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow      = sbc2_field( 'hero_eyebrow', 'Routes we run' );
$h1_line1     = sbc2_field( 'hero_heading_line1', 'Brand, web' );
$h1_line2     = sbc2_field( 'hero_heading_line2', '& creative.' );
$lede         = sbc2_field( 'hero_lede', 'A new identity, a better website or a campaign people remember. We help you decide what to tackle first and design for accessibility from the start.' );
$cta_label    = sbc2_field( 'hero_cta_label', 'Start a project' );
$cta_url      = sbc2_field( 'hero_cta_url', home_url( '/#contact' ) );
$sec_label    = sbc2_field( 'hero_secondary_label', 'Accessibility audits' );
$sec_anchor   = sbc2_field( 'hero_secondary_anchor', '#accessibility' );

$stats = sbc2_field(
	'hero_stats',
	array(
		array( 'stat_value' => '9', 'stat_label' => 'Service lines, one driver' ),
		array( 'stat_value' => '1', 'stat_label' => 'Strategy lead on every project' ),
		array( 'stat_value' => '0', 'stat_label' => 'Black boxes at handoff' ),
	)
);
?>
<section class="page-hero">

	<div class="wrap page-hero__inner">
		<?php
		get_template_part(
			'template-parts/breadcrumbs',
			null,
			array(
				'crumbs'  => array(
					array( 'label' => 'Home', 'url' => home_url( '/' ) ),
				),
				'current' => 'Services',
			)
		);
		?>
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h1 class="display-xl reveal" data-delay="1"><?php echo esc_html( $h1_line1 ); ?><br><?php echo esc_html( $h1_line2 ); ?></h1>
		<p class="lede page-hero__lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
		<div class="page-hero__cta reveal" data-delay="3">
			<span class="magnetic" data-magnetic>
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( $cta_url ); ?>">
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
