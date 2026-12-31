<?php
/**
 * Work archive — Page Hero (.page-hero).
 *
 * Ported from work.html's <section class="page-hero">. Plain PHP, not
 * ACF-driven — unlike the Page templates' heroes (e.g. template-parts/
 * services/hero.php), there's no Page object behind the /work/ archive
 * for an editor to attach an ACF field group to via a page_template
 * location rule, so this copy lives here the way a classic theme's
 * archive-*.php content normally would. If this ever needs to be
 * editable, an ACF Options Page location rule would be the way in —
 * not built, since the hand-off doesn't call for it.
 *
 * Same shared bus-route graphic + breadcrumbs partial as every other
 * internal page's hero (see template-parts/services/hero.php's
 * docblock for why both are reused rather than redeclared).
 */

defined( 'ABSPATH' ) || exit;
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
				'current' => 'Work',
			)
		);
		?>
		<p class="eyebrow reveal">Routes we've driven</p>
		<h1 class="display-xl reveal" data-delay="1">The work.</h1>
		<p class="lede page-hero__lede reveal" data-delay="2">Explore websites Tracy has built for clients and communities, along with her own software and games.</p>
	</div>
</section>
