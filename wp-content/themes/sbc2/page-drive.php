<?php
/**
 * Template Name: Drive With Us
 *
 * Top-level template for the Drive With Us page (design hand-off:
 * site/call-for-drivers.html). Also auto-resolves via WP's
 * `page-{slug}.php` template-hierarchy convention for a Page with slug
 * "drive" — the "Template Name" header above is still required so this
 * shows up in Page Attributes → Template, which is what ACF's
 * `page_template` location rule (acf-json/group_sbc2_drive.json)
 * actually matches against.
 *
 * No Loop here, same reasoning as page-about.php/page-services.php:
 * WordPress's WP::register_globals() already sets $GLOBALS['post'] for
 * a singular Page request, so every template-part below can call
 * sbc2_field() with no have_posts()/the_post().
 *
 * Order matches call-for-drivers.html exactly: Page Hero → Why Drive
 * (perks grid) → Open Seats Board (#seats) → Application form (#apply,
 * Formidable shortcode) → CTA band (single button — the hand-off's
 * closing CTA here has only "Grab a seat", unlike About's two-button
 * version, so no secondary_label/secondary_url is passed).
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/drive/hero' );
get_template_part( 'template-parts/drive/seats' );
get_template_part( 'template-parts/drive/apply' );

get_footer();
