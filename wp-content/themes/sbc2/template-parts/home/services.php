<?php
/**
 * Homepage — Services Teaser (.svc-grid tilt cards).
 *
 * Ported from index.html's <section class="services">. Each card is
 * [data-tilt] (3D tilt-on-hover, see sbc.js) and carries the same
 * staggered [data-delay] reveal pattern as the prototype: the first
 * card has none, each following card increments by one.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'services_eyebrow', 'Routes we run' );
$h1      = sbc2_field( 'services_heading_line1', 'Three ways to get' );
$h2      = sbc2_field( 'services_heading_line2', 'back on the road.' );
$lede    = sbc2_field( 'services_lede', 'Bring us a new idea, an unfinished redesign or a campaign that needs a little help getting out the door.' );

$cards = sbc2_field(
	'services_cards',
	array(
		array(
			'route_label' => 'ROUTE 01',
			'icon'        => 'svc-brand',
			'title'       => 'Brand & Identity',
			'description' => "From a first logo to a full rebrand, we give you a visual identity, a clear voice and a guide that keeps everything consistent.",
			'link'        => array( 'url' => home_url( '/services/#brand' ) ),
			'foot_label'  => 'Explore the route',
		),
		array(
			'route_label' => 'ROUTE 02',
			'icon'        => 'svc-web',
			'title'       => 'Websites & Digital',
			'description' => "We design and build WordPress sites that visitors can navigate and your team can update. We test with a keyboard and screen reader as we go.",
			'link'        => array( 'url' => home_url( '/services/#web' ) ),
			'foot_label'  => 'Explore the route',
		),
		array(
			'route_label' => 'ROUTE 03',
			'icon'        => 'svc-social',
			'title'       => 'Campaigns & Content',
			'description' => 'Launching something? We turn one idea into a set of emails, social graphics and templates you can use again.',
			'link'        => array( 'url' => home_url( '/services/#social' ) ),
			'foot_label'  => 'Explore the route',
		),
	)
);
?>

<section class="services section-pad" id="services">
	<div class="wrap">
		<div class="services__head">
			<div>
				<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 class="display-lg reveal" data-delay="1"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>
			</div>
			<p class="lede reveal" data-delay="2" style="margin:0;max-width:38ch;"><?php echo esc_html( $lede ); ?></p>
		</div>

		<?php if ( ! empty( $cards ) ) : ?>
			<div class="svc-grid">
				<?php
				foreach ( $cards as $i => $card ) :
					$url = ! empty( $card['link']['url'] ) ? $card['link']['url'] : '#';
					?>
					<a class="svc-card reveal" <?php echo $i > 0 ? 'data-delay="' . (int) $i . '"' : ''; ?> data-tilt href="<?php echo esc_url( $url ); ?>">
						<span class="svc-card__glow" aria-hidden="true"></span>
						<span class="svc-card__num"><?php echo esc_html( $card['route_label'] ); ?></span>
						<span class="svc-card__icon" aria-hidden="true"><?php sbc2_icon( $card['icon'] ); ?></span>
						<h3><?php echo esc_html( $card['title'] ); ?></h3>
						<p><?php echo esc_html( $card['description'] ); ?></p>
						<span class="svc-card__foot"><?php echo esc_html( $card['foot_label'] ); ?> <?php sbc2_icon( 'arrow-right' ); ?></span>
					</a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
