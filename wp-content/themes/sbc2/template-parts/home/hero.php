<?php
/**
 * Homepage — Hero section.
 *
 * Markup ported verbatim from design_handoff_wordpress_theme/site/
 * index.html (the <section class="hero">…</section> block) and styled
 * by assets/src/scss/pages/_home.scss's .hero* rules. Content comes
 * from the "Hero" tab of the group_sbc2_home ACF field group, with
 * hardcoded fallbacks matching the hand-off exactly so the section
 * still looks correct before any content has been entered.
 *
 * JS contracts this markup must satisfy (assets/src/js/sbc.js):
 * - [data-hero-title] / .line[style="--i:N"] spans drive the staggered
 *   reveal animation timed off body.is-ready.
 * - .hero__route / .hero__busline / .hero__bus are purely decorative
 *   (aria-hidden) — no content needed, never touched by JS.
 * - [data-magnetic] wraps the primary CTA for the magnetic-button effect.
 * - [data-accent-switcher] / [data-accent] buttons and [data-motion-toggle]
 *   are the production accent-color + motion controls (sbc.js
 *   initAccentSwitcher()/initMotionToggle()) — a binary (play/pause)
 *   re-implementation of dev-only theme/tweaks.js's accent-swatch and
 *   motion logic, wired to the same --route-accent / --motion /
 *   data-motion="off" contract the rest of the site already consumes
 *   (see settings/_motion.scss). See DEV-README.md for why this
 *   differs from tweaks.js's 3-state (full/calm/off) motion control.
 */

defined( 'ABSPATH' ) || exit;

// Same four accent options tweaks.js's ACCENTS map offers, keyed to this
// theme's own named color tokens (settings/_colors.scss) rather than
// re-hardcoding hex values here. --route-accent-press has no dedicated
// --sbc-*-press custom property of its own, so its hex stays a literal,
// copied verbatim from tweaks.js so the pressed/hover shade matches the
// hand-off's tuned values exactly.
$accent_swatches = array(
	'yellow' => array(
		'var'   => '--sbc-yellow',
		'press' => '#D49F12',
		'label' => __( 'Signal yellow', 'sbc2' ),
	),
	'teal'   => array(
		'var'   => '--sbc-teal',
		'press' => '#0a6258',
		'label' => __( 'Transit teal', 'sbc2' ),
	),
	'red'    => array(
		'var'   => '--sbc-red',
		'press' => '#b1281b',
		'label' => __( 'Stop red', 'sbc2' ),
	),
	'green'  => array(
		'var'   => '--sbc-green-accent',
		'press' => '#69a00d',
		'label' => __( 'Go green', 'sbc2' ),
	),
);

$board_note   = sbc2_field( 'hero_board_note', 'Small teams & nonprofits welcome' );
$line1        = sbc2_field( 'hero_title_line1', 'Your brand.' );
$line2        = sbc2_field( 'hero_title_line2', 'Your website.' );
$emphasis     = sbc2_field( 'hero_title_emphasis', 'Unstuck' );
$suffix       = sbc2_field( 'hero_title_suffix', '.' );
$lede         = sbc2_field( 'hero_lede', 'We design brands, build accessible WordPress sites and create campaigns for small teams. Already have a site? We can test where customers get stuck and help you fix it.' );
$cta_primary  = sbc2_field( 'hero_cta_primary_label', 'Start a project' );
$cta_secondary = sbc2_field( 'hero_cta_secondary_label', 'Explore accessibility audits' );

$stats = sbc2_field(
	'hero_stats',
	array(
		array( 'label' => 'Brand', 'description' => 'Identity that finally fits' ),
		array( 'label' => 'Web', 'description' => 'Sites you can actually run' ),
		array( 'label' => 'Accessibility', 'description' => 'Audits, fixes and retesting' ),
	)
);
?>

<section class="hero">
	<div class="hero__route" aria-hidden="true">
		<div class="hero__busline"></div>
		<div class="hero__bus"><?php sbc2_icon( 'hero-bus' ); ?></div>
	</div>
	<div class="wrap hero__inner">
		<div class="hero__board-row">
			<div class="hero__board">
				<span class="dot"></span>
				<span class="pill"><?php esc_html_e( 'Now boarding', 'sbc2' ); ?></span>
				<span style="font-size:14px;color:var(--color-text-muted);"><?php echo esc_html( $board_note ); ?></span>
			</div>

			<div class="board-controls">
				<div class="board-controls__swatches" data-accent-switcher role="group" aria-label="<?php esc_attr_e( 'Accent color', 'sbc2' ); ?>">
					<?php foreach ( $accent_swatches as $key => $swatch ) : ?>
						<button
							type="button"
							class="swatch"
							data-accent="<?php echo esc_attr( $key ); ?>"
							data-accent-color="var(<?php echo esc_attr( $swatch['var'] ); ?>)"
							data-accent-press="<?php echo esc_attr( $swatch['press'] ); ?>"
							style="--swatch-color: var(<?php echo esc_attr( $swatch['var'] ); ?>);"
							aria-pressed="<?php echo 'yellow' === $key ? 'true' : 'false'; ?>"
							aria-label="<?php echo esc_attr( $swatch['label'] ); ?>"
						></button>
					<?php endforeach; ?>
				</div>
				<button type="button" class="icon-btn motion-toggle" data-motion-toggle aria-label="<?php esc_attr_e( 'Pause site animations', 'sbc2' ); ?>">
					<?php sbc2_icon( 'pause' ); ?>
					<?php sbc2_icon( 'play' ); ?>
				</button>
			</div>
		</div>
		<h1 class="display-xl hero__title" data-hero-title>
			<span class="line" style="--i:0"><span><?php echo esc_html( $line1 ); ?></span></span>
			<span class="line" style="--i:1"><span><?php echo esc_html( $line2 ); ?></span></span>
			<span class="line" style="--i:2"><span><em><?php echo esc_html( $emphasis ); ?><?php sbc2_icon( 'hero-underline' ); ?></em><?php echo esc_html( $suffix ); ?></span></span>
		</h1>
		<p class="lede hero__lede" data-hero-lede><?php echo esc_html( $lede ); ?></p>
		<div class="hero__cta">
			<span class="magnetic" data-magnetic>
				<a class="btn btn--primary btn--lg" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>">
					<?php echo esc_html( $cta_primary ); ?>
					<?php sbc2_icon( 'arrow-right' ); ?>
				</a>
			</span>
			<a class="btn btn--ghost btn--lg" href="<?php echo esc_url( home_url( '/services/#accessibility' ) ); ?>"><?php echo esc_html( $cta_secondary ); ?></a>
		</div>
		<?php if ( ! empty( $stats ) ) : ?>
			<div class="hero__meta">
				<?php foreach ( $stats as $stat ) : ?>
					<div class="stat"><b><?php echo esc_html( $stat['label'] ); ?></b><span><?php echo esc_html( $stat['description'] ); ?></span></div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
