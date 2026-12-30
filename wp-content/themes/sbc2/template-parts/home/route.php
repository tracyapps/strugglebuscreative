<?php
/**
 * Homepage — The Route (scrolling-bus process section).
 *
 * Ported from index.html's <section class="route" id="process" data-route>.
 *
 * CRITICAL JS contract (assets/src/js/sbc.js): the .route__legend buttons
 * and the .route__stops <li class="stop"> items are matched up by ARRAY
 * INDEX, not by id/href — sbc.js reads both NodeLists once on load and
 * assumes legend[i] corresponds to stops[i]. To guarantee that invariant
 * can never drift (e.g. an editor adding a stop but forgetting the
 * matching legend button), BOTH lists are generated from the SAME
 * `route_stops` ACF repeater in THIS single loop below. Do not split
 * this into two separate loops/fields.
 *
 * .route__nodes MUST render as an empty, childless element — sbc.js
 * populates it with one node-dot per stop at runtime; pre-rendering
 * dots here would double them up.
 *
 * DOCUMENTED DEVIATION (flag for DEV-README.md, Task #14): the static
 * prototype hand-writes `<em style="font-style:normal;color:var(--route-
 * accent)">` inline on two stops' titles (stops 2 and 4) to highlight a
 * single word. Inline styles aren't something an ACF text field should
 * carry (sanitization + content/presentation separation), so this
 * template instead expects editors to wrap the word in `<em
 * class="is-accent">…</em>` and a small CSS rule (added to
 * assets/src/scss/pages/_home.scss's .stop h3 em.is-accent) supplies the
 * identical look. Title fields are sanitized with a strict wp_kses()
 * allow-list (`em` + `class` only) rather than wp_kses_post(), since
 * nothing else in a stop title should ever need markup.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'route_eyebrow', 'The Route · How we work' );
$h1      = sbc2_field( 'route_heading_line1', "We don't just floor it." );
$h2      = sbc2_field( 'route_heading_line2', 'We map the whole trip.' );
$lede    = sbc2_field( 'route_lede', 'You bring the problem. Together we set a budget, agree on what success looks like and make a plan your team can keep using.' );

$stops = sbc2_field(
	'route_stops',
	array(
		array(
			'chip_label'    => 'STOP 01',
			'stop_name'     => 'All Aboard',
			'legend_number' => '01',
			'title'         => 'First, tell us where it hurts.',
			'body'          => 'A real conversation — no jargon gauntlet, no sales theatre. You tell us your struggles and your hopes; we listen for the thing underneath the thing. Zero shame on this bus.',
			'aside1_label'  => 'You bring',
			'aside1_value'  => 'The mess, honestly',
			'aside2_label'  => 'We bring',
			'aside2_value'  => 'Ears & good questions',
		),
		array(
			'chip_label'    => 'STOP 02',
			'stop_name'     => 'Plot the Route',
			'legend_number' => '02',
			'title'         => 'Find the <em class="is-accent">right</em> problem.',
			'body'          => "This is the part most people skip. Before we design a single pixel, we figure out where you're actually trying to go — and which problem, solved, moves everything else. A pretty answer to the wrong question is just expensive wallpaper.",
			'aside1_label'  => 'Output',
			'aside1_value'  => 'A strategy you can repeat',
			'aside2_label'  => 'Not',
			'aside2_value'  => 'A 60‑page binder',
		),
		array(
			'chip_label'    => 'STOP 03',
			'stop_name'     => 'Scout the Terrain',
			'legend_number' => '03',
			'title'         => 'Learn the road ahead.',
			'body'          => "We dig into your audience, your competitors, and the way people actually use what you've got. Research isn't a luxury lane — it's how we avoid building a beautiful bridge to nowhere.",
			'aside1_label'  => 'We study',
			'aside1_value'  => 'Your people & their why',
			'aside2_label'  => 'We map',
			'aside2_value'  => 'Where you can win',
		),
		array(
			'chip_label'    => 'STOP 04',
			'stop_name'     => 'Share the Wheel',
			'legend_number' => '04',
			'title'         => "You're a co‑driver, not cargo.",
			'body'          => 'You know your world better than we ever will. So we work <em class="is-accent">with</em> you in live working sessions — your expertise plus our craft. Nothing important gets decided about you, without you.',
			'aside1_label'  => 'Format',
			'aside1_value'  => 'Working sessions, together',
			'aside2_label'  => 'Vibe',
			'aside2_value'  => 'Collaborators, not vendors',
		),
		array(
			'chip_label'    => 'STOP 05',
			'stop_name'     => 'Regular Stops',
			'legend_number' => '05',
			'title'         => 'We check in. Out loud. Often.',
			'body'          => 'No disappearing for six weeks and resurfacing with a "ta‑da." We show work early and often, so there are no nasty surprises at the destination — just small, steady course corrections.',
			'aside1_label'  => 'Cadence',
			'aside1_value'  => 'Show early, show often',
			'aside2_label'  => 'Surprises',
			'aside2_value'  => 'Kept to zero',
		),
		array(
			'chip_label'    => 'STOP 06',
			'stop_name'     => 'Learn to Drive',
			'legend_number' => '06',
			'title'         => 'We teach you to drive it.',
			'body'          => 'The work is only done if you can keep it running. So we hand over clear docs, a walkthrough, and training — your team leaves knowing exactly how everything works. No black boxes, no hostage situations.',
			'aside1_label'  => 'You get',
			'aside1_value'  => 'Docs + a real walkthrough',
			'aside2_label'  => 'You keep',
			'aside2_value'  => 'The keys, for good',
		),
		array(
			'chip_label'    => 'STOP 07',
			'stop_name'     => 'Down the Road',
			'legend_number' => '07',
			'title'         => "We don't leave you without a map.",
			'body'          => "Launch isn't goodbye. We stick around for the questions that come up at mile 1,000 — and we're a text away when the road throws something new at you. You always know where the next stop is.",
			'aside1_label'  => 'After launch',
			'aside1_value'  => 'Support that answers',
			'aside2_label'  => 'Always',
			'aside2_value'  => 'A map in the glovebox',
		),
	)
);

// Strict allow-list for title markup — see header docblock.
$title_allowed_html = array( 'em' => array( 'class' => array() ) );
?>

<section class="route" id="process" data-route aria-labelledby="route-heading">
	<div class="wrap route__intro">
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<h2 class="display-lg" id="route-heading"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>
		<p class="lede"><?php echo wp_kses_post( $lede ); ?></p>

		<?php if ( ! empty( $stops ) ) : ?>
			<div class="route__legend" role="group" aria-label="Jump to a stop on the route">
				<?php foreach ( $stops as $stop ) : ?>
					<button type="button"><?php echo esc_html( $stop['legend_number'] . ' · ' . $stop['stop_name'] ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>

	<div class="wrap route__grid">
		<div class="route__rail">
			<div class="route__rail-sticky">
				<span class="route__line" aria-hidden="true"></span>
				<span class="route__line-fill" aria-hidden="true"></span>
				<span class="route__nodes" aria-hidden="true"></span>
				<span class="route__bus" aria-hidden="true">
					<span class="route__bus-glyph">
						<?php sbc2_icon( 'route-bus-glyph' ); ?>
					</span>
				</span>
			</div>
		</div>

		<?php if ( ! empty( $stops ) ) : ?>
			<ol class="route__stops" role="list">
				<?php foreach ( $stops as $i => $stop ) : ?>
					<li class="stop" id="stop-<?php echo (int) $i; ?>">
						<span class="stop__id"><span class="chip"><?php echo esc_html( $stop['chip_label'] ); ?></span> <?php echo esc_html( $stop['stop_name'] ); ?></span>
						<h3><?php echo wp_kses( $stop['title'], $title_allowed_html ); ?></h3>
						<p><?php echo wp_kses( $stop['body'], $title_allowed_html ); ?></p>
						<div class="stop__aside">
							<span class="kv"><?php echo esc_html( $stop['aside1_label'] ); ?><b><?php echo esc_html( $stop['aside1_value'] ); ?></b></span>
							<span class="kv"><?php echo esc_html( $stop['aside2_label'] ); ?><b><?php echo esc_html( $stop['aside2_value'] ); ?></b></span>
						</div>
					</li>
				<?php endforeach; ?>
			</ol>
		<?php endif; ?>
	</div>
</section>
