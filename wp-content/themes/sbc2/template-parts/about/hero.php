<?php
/**
 * About — Page Hero (.page-hero).
 *
 * Ported from about.html's <section class="page-hero">. Same shared
 * "internal page" hero markup as template-parts/services/hero.php
 * (breadcrumbs partial, decorative bus reusing the hero-bus icon key),
 * but About's hero in the hand-off has neither the CTA buttons nor the
 * stats facts row that Services' hero has — so this is a deliberately
 * shorter variant rather than calling that file with empty args.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow  = sbc2_field( 'hero_eyebrow', "Who's driving" );
$h1_line1 = sbc2_field( 'hero_heading_line1', 'Meet Tracy' );
$h1_line2 = sbc2_field( 'hero_heading_line2', 'and Sue.' );
$lede     = sbc2_field( 'hero_lede', 'We’re the two people behind Struggle Bus Creative. We bring design, web development and marketing together for small teams who need an extra set of hands. You work directly with us, from the first messy idea to launch.' );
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
				'current' => 'About',
			)
		);
		?>
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h1 class="display-xl reveal" data-delay="1"><?php echo esc_html( $h1_line1 ); ?><br><?php echo esc_html( $h1_line2 ); ?></h1>
		<p class="lede page-hero__lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
	</div>
</section>
