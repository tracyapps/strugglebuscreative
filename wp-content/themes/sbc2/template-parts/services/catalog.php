<?php
/**
 * Services — The Catalog (signature colour-coded accordion, .svc-line).
 *
 * Ported from services.html's <section id="catalog">. This is its OWN
 * accordion implementation, separate from the generic .faq accordion
 * used lower on this same page (see template-parts/services/faq.php and
 * components/_accordion.scss's note on why the two aren't shared) —
 * `data-accordion="single"` means only one .svc-line can be open at a
 * time, matching the static prototype.
 *
 * Each row supplies its own `--line` colour custom property (CSS var
 * name selected via the `line_color` ACF select field, matching the
 * design-token palette) which drives the left accent bar, the number,
 * the toggle's open state, and the tag pills.
 *
 * Numbering (01–09) is generated from array position, not stored per
 * row — reorder rows in ACF to renumber automatically.
 *
 * `anchor_id` is optional per-row and powers the deep-links the footer
 * already uses (services.html#brand, #web, #social).
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'catalog_eyebrow', 'The full map' );
$h1      = sbc2_field( 'catalog_heading_line1', 'Pick a line.' );
$h2      = sbc2_field( 'catalog_heading_line2', 'Or ride them all.' );
$lede    = sbc2_field( 'catalog_lede', "Tap any line to see what's on board — what we do, what you walk away with, and the tools we drive. Most projects run two or three lines together." );

$lines = sbc2_field(
	'service_lines',
	array(
		array(
			'line_color'     => 'sbc-yellow',
			'anchor_id'      => '',
			'open_by_default' => true,
			'title'          => 'Strategy &amp; planning',
			'one_liner'      => 'The route map everything else runs on — goals, audience, and a plan you can repeat.',
			'body'           => 'We map where you actually want to go before anyone designs a thing. Positioning, messaging, channel strategy, and a phased roadmap that turns "we should probably…" into a route with real stops and owners.',
			'tags'           => array( array( 'label' => 'Positioning' ), array( 'label' => 'Messaging' ), array( 'label' => 'Roadmaps' ), array( 'label' => 'Channel mix' ) ),
			'deliverables'   => array( array( 'label' => 'Brand &amp; product positioning' ), array( 'label' => 'Messaging framework &amp; voice' ), array( 'label' => 'Quarterly roadmap with milestones' ), array( 'label' => 'Measurement plan &amp; KPIs' ) ),
		),
		array(
			'line_color'     => 'sbc-red',
			'anchor_id'      => 'brand',
			'open_by_default' => false,
			'title'          => 'Brand &amp; identity',
			'one_liner'      => 'A name, a look, a voice that finally sounds like you — with a system behind it, not five orphan files.',
			'body'           => "When your brand's running on fumes, we give it one that fits — and rules anyone on your team can actually follow. Logo, type, color, and the templates that keep it all consistent long after we've waved goodbye.",
			'tags'           => array( array( 'label' => 'Logo &amp; identity' ), array( 'label' => 'Brand systems' ), array( 'label' => 'Guidelines' ), array( 'label' => 'Templates' ) ),
			'deliverables'   => array( array( 'label' => 'Logo &amp; visual identity' ), array( 'label' => 'Brand guidelines &amp; voice' ), array( 'label' => 'Color, type &amp; asset system' ), array( 'label' => 'Editable templates (deck, social)' ) ),
		),
		array(
			'line_color'     => 'sbc-teal',
			'anchor_id'      => '',
			'open_by_default' => false,
			'title'          => 'Research &amp; usability',
			'one_liner'      => 'Scout the terrain before you build — real people, real tasks, real evidence.',
			'body'           => 'Opinions are cheap; evidence keeps you off the shoulder. We run interviews, usability tests, and audits so decisions rest on how people actually behave — not on whoever argues loudest in the meeting.',
			'tags'           => array( array( 'label' => 'Interviews' ), array( 'label' => 'Usability testing' ), array( 'label' => 'Audits' ), array( 'label' => 'Journey maps' ) ),
			'deliverables'   => array( array( 'label' => 'Moderated usability testing' ), array( 'label' => 'User &amp; stakeholder interviews' ), array( 'label' => 'Heuristic &amp; content audits' ), array( 'label' => 'Journey maps &amp; opportunity lists' ) ),
		),
		array(
			'line_color'     => 'sbc-blue-accent',
			'anchor_id'      => 'web',
			'open_by_default' => false,
			'title'          => 'Web &amp; mobile',
			'one_liner'      => 'Sites and apps you can actually drive — fast, accessible, handed over with a map.',
			'body'           => "Design and build for web and mobile, from a one-page launch to a CMS your team isn't scared of. Quick to load, easy to update, and shipped with documentation so you're never stranded waiting on us.",
			'tags'           => array( array( 'label' => 'UX/UI design' ), array( 'label' => 'Front-end' ), array( 'label' => 'WordPress' ), array( 'label' => 'Mobile' ) ),
			'deliverables'   => array( array( 'label' => 'Responsive web design &amp; build' ), array( 'label' => 'WordPress &amp; headless CMS' ), array( 'label' => 'Design systems &amp; component kits' ), array( 'label' => 'Native &amp; PWA mobile apps' ) ),
		),
		array(
			'line_color'     => 'sbc-green',
			'anchor_id'      => '',
			'open_by_default' => false,
			'title'          => 'SEO &amp; findability',
			'one_liner'      => 'Be where people are already looking — without chasing every algorithm rumor.',
			'body'           => 'Technical foundations, content built around real search intent, and the local signals that help nearby customers find you. We optimize for humans first and search engines second — which, conveniently, is what the engines now reward too.',
			'tags'           => array( array( 'label' => 'Technical SEO' ), array( 'label' => 'Keyword strategy' ), array( 'label' => 'Local' ), array( 'label' => 'Analytics' ) ),
			'deliverables'   => array( array( 'label' => 'Technical &amp; on-page SEO' ), array( 'label' => 'Keyword &amp; intent research' ), array( 'label' => 'Local SEO &amp; listings' ), array( 'label' => 'Analytics &amp; reporting setup' ) ),
		),
		array(
			'line_color'     => 'sbc-red',
			'anchor_id'      => '',
			'open_by_default' => false,
			'title'          => 'Accessibility &amp; ADA audits',
			'one_liner'      => 'Build it so everyone can ride — WCAG-aligned, audited, and documented.',
			'body'           => "We test real tasks against WCAG 2.2 AA criteria and show you where people get stuck. Start with one task or choose a broader review. See the audit packages below.",
			'tags'           => array( array( 'label' => 'WCAG 2.2 AA' ), array( 'label' => 'Audits' ), array( 'label' => 'Remediation' ), array( 'label' => 'Retesting' ) ),
			'deliverables'   => array( array( 'label' => 'Prioritized findings with examples' ), array( 'label' => 'Remediation &amp; dev support' ), array( 'label' => 'Screen-reader &amp; keyboard testing' ), array( 'label' => 'Retesting after fixes' ) ),
		),
		array(
			'line_color'     => 'sbc-yellow',
			'anchor_id'      => 'content',
			'open_by_default' => false,
			'title'          => 'Content &amp; UX writing',
			'one_liner'      => 'Words that carry their weight — from the hero headline to the error message.',
			'body'           => "Interface copy, content design, and the long-form pieces that do the explaining for you. We write the way you'd talk on a good day — clear, warm, and never padded — then leave you templates so the next page sounds like you too.",
			'tags'           => array( array( 'label' => 'UX writing' ), array( 'label' => 'Content design' ), array( 'label' => 'Editorial' ), array( 'label' => 'Voice guides' ) ),
			'deliverables'   => array( array( 'label' => 'UX &amp; interface copy' ), array( 'label' => 'Website &amp; landing-page content' ), array( 'label' => 'Voice &amp; tone guidelines' ), array( 'label' => 'Content templates &amp; style guide' ) ),
		),
		array(
			'line_color'     => 'sbc-green-accent',
			'anchor_id'      => 'social',
			'open_by_default' => false,
			'title'          => 'Marketing &amp; social',
			'one_liner'      => 'Campaigns and content systems that keep the wheels turning — without eating your week.',
			'body'           => "Campaign concepts, email, and a social system built on templates and a calendar instead of last-minute dread. We set up the engine and, if you want, ride along to keep it running — but you'll always be able to take the wheel.",
			'tags'           => array( array( 'label' => 'Campaigns' ), array( 'label' => 'Social systems' ), array( 'label' => 'Email' ), array( 'label' => 'Content calendars' ) ),
			'deliverables'   => array( array( 'label' => 'Campaign strategy &amp; creative' ), array( 'label' => 'Social templates &amp; calendars' ), array( 'label' => 'Email &amp; lifecycle marketing' ), array( 'label' => 'Launch assets &amp; ad creative' ) ),
		),
		array(
			'line_color'     => 'sbc-mid-grey',
			'anchor_id'      => '',
			'open_by_default' => false,
			'title'          => 'Training &amp; handoff',
			'one_liner'      => 'We teach you to drive it — then stay a text away when the road throws something new.',
			'body'           => 'The work is only finished if you can keep it running. We hand over clear docs, record walkthroughs, and run live training so your team owns it for good. Want backup? Ongoing support and retainers are there — never a hostage situation.',
			'tags'           => array( array( 'label' => 'Documentation' ), array( 'label' => 'Workshops' ), array( 'label' => 'Walkthroughs' ), array( 'label' => 'Support' ) ),
			'deliverables'   => array( array( 'label' => 'Custom documentation &amp; guides' ), array( 'label' => 'Live training workshops' ), array( 'label' => 'Recorded walkthroughs' ), array( 'label' => 'Ongoing support &amp; retainers' ) ),
		),
	)
);
?>
<section class="section-pad" id="catalog" style="padding-top:clamp(40px,5vw,72px);">
	<div class="wrap">
		<div class="sec-head">
			<div>
				<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
				<h2 class="display-lg reveal" data-delay="1"><?php echo esc_html( $h1 ); ?><br><?php echo esc_html( $h2 ); ?></h2>
			</div>
			<p class="lede reveal" data-delay="2"><?php echo esc_html( $lede ); ?></p>
		</div>

		<?php if ( ! empty( $lines ) ) : ?>
			<div class="catalog reveal" data-accordion="single">
				<?php foreach ( $lines as $i => $line ) :
					$num         = sprintf( '%02d', $i + 1 );
					$is_open     = ! empty( $line['open_by_default'] );
					$anchor_id   = ! empty( $line['anchor_id'] ) ? $line['anchor_id'] : '';
					$line_color  = ! empty( $line['line_color'] ) ? $line['line_color'] : 'sbc-yellow';
					$tags        = ! empty( $line['tags'] ) ? (array) $line['tags'] : array();
					$deliverables = ! empty( $line['deliverables'] ) ? (array) $line['deliverables'] : array();
					?>
					<div class="svc-line"<?php echo $anchor_id ? ' id="' . esc_attr( $anchor_id ) . '"' : ''; ?> data-acc-item data-open="<?php echo $is_open ? 'true' : 'false'; ?>" style="--line: var(--<?php echo esc_attr( $line_color ); ?>);">
						<button class="svc-line__head" data-acc-trigger aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
							<span class="svc-line__num"><?php echo esc_html( $num ); ?></span>
							<span class="svc-line__title">
								<h3><?php echo wp_kses_post( $line['title'] ); ?></h3>
								<p class="svc-line__one"><?php echo esc_html( $line['one_liner'] ); ?></p>
							</span>
							<span class="svc-line__toggle" aria-hidden="true"><?php sbc2_icon( 'plus' ); ?></span>
						</button>
						<div class="svc-line__panel"><div><div class="svc-line__body">
							<div>
								<p><?php echo esc_html( $line['body'] ); ?></p>
								<?php if ( ! empty( $tags ) ) : ?>
									<div class="svc-line__tags">
										<?php foreach ( $tags as $tag ) : ?>
											<span><?php echo wp_kses_post( $tag['label'] ); ?></span>
										<?php endforeach; ?>
									</div>
								<?php endif; ?>
							</div>
							<?php if ( ! empty( $deliverables ) ) : ?>
								<div class="svc-line__deliv">
									<p><strong>On board</strong></p>
									<ul>
										<?php foreach ( $deliverables as $item ) : ?>
											<li><?php sbc2_icon( 'check' ); ?><?php echo wp_kses_post( $item['label'] ); ?></li>
										<?php endforeach; ?>
									</ul>
								</div>
							<?php endif; ?>
						</div></div></div>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
