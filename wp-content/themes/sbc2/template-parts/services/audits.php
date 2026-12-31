<?php
defined( 'ABSPATH' ) || exit;
$email = sbc2_field( 'contact_email', 'hello@strugglebuscreative.com', (int) get_option( 'page_on_front' ) );
?>
<section class="section-pad audits" id="accessibility" aria-labelledby="audits-title">
	<div class="wrap">
		<div class="audits__intro">
		<div>
		<p class="eyebrow">Website accessibility &amp; ADA audits</p>
		<h2 class="display-lg" id="audits-title">Find what’s getting in the way.</h2>
		<p class="lede">We pair automated checks with hands-on testing using a keyboard and VoiceOver. Our own tool, a11ycat, helps us document the barriers we find and show your team how to fix them.</p>
		</div>
		<img loading="lazy" decoding="async" src="<?php echo esc_url( get_theme_file_uri( 'assets/images/a11ycat-overview.webp' ) ); ?>" width="1416" height="876" alt="a11ycat’s audit overview shows test coverage, the results for each check and which findings need a second look.">
		</div>
		<div class="care__grid">
			<div class="care-card">
				<p class="eyebrow">Start small</p>
				<h3>Accessibility &amp; UX checkup</h3>
				<p>Choose one task, like making a donation, across up to three screens. We check focus, contrast, labels and errors. You get a short brief with the most important fixes first.</p>
			</div>
			<div class="care-card">
				<p class="eyebrow">Go deeper</p>
				<h3>Website audit</h3>
				<p>We agree on representative pages, components and complete tasks. Get findings mapped to WCAG 2.2 AA criteria, with impact, steps to reproduce each issue and recommended fixes.</p>
			</div>
			<div class="care-card">
				<p class="eyebrow">After the audit</p>
				<h3>Fixes &amp; retesting</h3>
				<p>Bring your existing report or use ours. We can work with your developers or make the changes ourselves. We retest the agreed issues and document what’s resolved and what remains.</p>
			</div>
		</div>
		<p>Send us your URL and the task that matters most. We’ll quote the scope before testing. Findings cover the agreed sample and do not certify legal compliance.</p>
		<a class="btn btn--primary" href="<?php echo esc_url( 'mailto:' . $email . '?subject=Accessibility%20audit%20quote&body=Website%3A%20%0AThe%20task%20we%20want%20to%20test%3A%20' ); ?>">Request an audit quote <?php sbc2_icon( 'arrow-right' ); ?></a>
	</div>
</section>
