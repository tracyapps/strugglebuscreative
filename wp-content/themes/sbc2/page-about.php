<?php
/**
 * Template Name: About
 *
 * Top-level template for the About page (design hand-off:
 * site/about.html). Also auto-resolves via WP's `page-{slug}.php`
 * template-hierarchy convention for a Page with slug "about" — the
 * "Template Name" header above is still required so this shows up in
 * Page Attributes → Template, which is what ACF's `page_template`
 * location rule (acf-json/group_sbc2_about.json) actually matches
 * against.
 *
 * No Loop here, same reasoning as front-page.php/page-services.php:
 * WordPress's WP::register_globals() already sets $GLOBALS['post']
 * for a singular Page request, so every template-part below can call
 * sbc2_field() with no have_posts()/the_post().
 *
 * Order matches about.html exactly: Page Hero → Manifesto (word
 * reveal) → Four principles → By-the-numbers (count-up) → The
 * collective (driver roster) → How the bus runs (value list) → CTA
 * band (two buttons — see template-parts/cta-band.php's docblock for
 * why the secondary button pair exists at all).
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/about/hero' );
get_template_part( 'template-parts/about/manifesto' );
get_template_part( 'template-parts/about/principles' );
// Only show verified figures and people entered by the studio.
if ( sbc2_field( 'numbers_items' ) ) {
	get_template_part( 'template-parts/about/numbers' );
}
if ( sbc2_field( 'drivers' ) ) {
	get_template_part( 'template-parts/about/collective' );
}
get_template_part( 'template-parts/about/how-we-work' );

get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'heading'         => sbc2_field( 'cta_heading', 'Have a project in mind?' ),
		'body'            => sbc2_field( 'cta_body', 'Send us the short version. We’ll help you work out the next step.' ),
		'button_label'    => sbc2_field( 'cta_button_label', 'Start a project' ),
		'button_url'      => sbc2_field( 'cta_button_url', home_url( '/#contact' ) ),
		'secondary_label' => sbc2_field( 'cta_secondary_label', 'See our work' ),
		'secondary_url'   => sbc2_field( 'cta_secondary_url', home_url( '/work/' ) ),
	)
);

get_footer();
