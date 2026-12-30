<?php
/**
 * Case study detail (/work/{case_study}/) — single-case_study.php.
 *
 * Ported from case-study.html. Filename matches the `case_study` CPT's
 * own slug (register_post_type( 'case_study', ... ), inc/cpt.php) per
 * WP's template hierarchy, so this is picked up automatically — no
 * page_template location rule needed (unlike the front-page.php /
 * page-services.php Pages, which DO need one since core Pages all
 * share the generic page-*.php hierarchy).
 *
 * Like the other singular templates in this theme, this uses the
 * "no-Loop pattern" — WP auto-populates $GLOBALS['post'] for a single
 * queried object, so each template part below reads get_the_ID()/
 * the_title()/get_field() etc. directly rather than looping with
 * have_posts()/the_post() (see archive-case_study.php's docblock for
 * the contrasting real-archive case, which DOES need the Loop).
 *
 * Each signature section of case-study.html (hero / meta / body /
 * results / next+CTA) is its own self-contained template part, per
 * this codebase's established convention (see page-services.php) —
 * this file just chains them in order.
 *
 * DOCUMENTED DEVIATION (DEV-README.md, Task #9): the hand-off's
 * .cs-next "Next route" link and .cta-band share one <div class="wrap">
 * in case-study.html. Here they're two stacked <section class="section-pad">
 * blocks instead — template-parts/case-study/next.php (own section,
 * default top+bottom padding) immediately followed by the shared,
 * already-self-contained template-parts/cta-band.php (padding-top:0).
 * Visually equivalent spacing, but keeps cta-band.php reusable as-is
 * across every page that calls it, and lets next.php cleanly omit
 * itself when there's no adjacent case study yet (see that file's own
 * docblock). The CTA copy itself is hardcoded here rather than pulled
 * from an ACF field, mirroring archive-case_study.php's own precedent
 * — case_study is a CPT, not a Page, so there's no per-post "CTA tab"
 * field group location to hang a custom field on.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<?php get_template_part( 'template-parts/case-study/hero' ); ?>
<?php get_template_part( 'template-parts/case-study/meta' ); ?>
<?php get_template_part( 'template-parts/case-study/body' ); ?>
<?php get_template_part( 'template-parts/case-study/results' ); ?>
<?php get_template_part( 'template-parts/case-study/next' ); ?>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'heading'      => 'Got a struggle that looks like this?',
		'body'         => "Tell us where it hurts and we'll map the route out together — usually within two working days, always with a human on the other end.",
		'button_label' => 'Tell us your struggles',
		'button_url'   => home_url( '/#contact' ),
	)
);

get_footer();
