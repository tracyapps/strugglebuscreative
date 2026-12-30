<?php
/**
 * Template Name: Services
 *
 * Top-level template for the Services page (design hand-off:
 * site/services.html). Also auto-resolves via WP's `page-{slug}.php`
 * template-hierarchy convention for a Page with slug "services" — but
 * the "Template Name" header above is still required so this shows up
 * in Page Attributes → Template, which is what ACF's `page_template`
 * location rule (acf-json/group_sbc2_services.json) actually matches
 * against.
 *
 * No Loop here, same reasoning as front-page.php: WordPress's
 * WP::register_globals() already sets $GLOBALS['post'] for a singular
 * Page request, so every template-part below can call sbc2_field()
 * with no have_posts()/the_post().
 *
 * Order matches services.html exactly: Page Hero → Flagship strategy
 * band → Catalog (9-line accordion) → Engagement Models → FAQ →
 * CTA band.
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/services/hero' );
get_template_part( 'template-parts/services/flagship' );
get_template_part( 'template-parts/services/catalog' );
get_template_part( 'template-parts/services/audits' );
if ( sbc2_field( 'engagement_models' ) ) {
	get_template_part( 'template-parts/services/models' );
}
get_template_part( 'template-parts/services/faq' );

get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'heading'      => sbc2_field( 'cta_heading', 'Not sure which line you need?' ),
		'body'         => sbc2_field( 'cta_body', 'Tell us what you want people to do on your site. We’ll help you choose a starting point.' ),
		'button_label' => sbc2_field( 'cta_button_label', 'Start a project' ),
		'button_url'   => sbc2_field( 'cta_button_url', home_url( '/#contact' ) ),
	)
);

get_footer();
