<?php
/**
 * Template Name: Blank Canvas
 *
 * Almost-blank page template — Task #12's "needs an almost-blank page
 * template" requirement, written for the in-progress sbc-client-portal
 * plugin (binding requirement #8) before that plugin had been inspected
 * directly. Investigation this task found the plugin is actually a
 * complete, self-registering system (v0.1.13): it adds its OWN "Client
 * Portal Full Width" entry to Page Attributes → Template via the
 * `theme_page_templates` filter, and serves its OWN template file via
 * `template_include` — wp-content/plugins/sbc-client-portal/templates/
 * sbcp-portal-full-width.php — which already calls this theme's
 * get_header()/get_footer() directly. None of that needs a matching
 * file here to exist or work; see
 * wp-content/plugins/sbc-client-portal/templates/README.md and
 * docs/frontend-templating.md for the plugin's own documented
 * Theme Overrides convention if a future need arises to customize that
 * markup (copy to wp-content/themes/sbc2/sbc-client-portal/
 * sbcp-portal-full-width.php) — not done here since the plugin's
 * version is already correct for this theme as-is (confirmed below).
 *
 * Also confirmed: this theme's <main id="main"> (header.php/footer.php)
 * carries no width constraint of its own — the only width-constraining
 * selector anywhere in assets/src/scss is the opt-in `.wrap` class
 * (layout/_containers.scss), never applied globally to <main>. There is
 * also no `.site-content` selector in this theme at all, so the
 * plugin doc's generic suggested CSS accommodation,
 * `.sbcp-full-width-page .site-content { max-width: none; }`, is a
 * no-op here and intentionally not added — there is no narrow-column
 * constraint in sbc2 for it to remove in the first place. The plugin's
 * full-width portal template already renders genuinely full-width
 * against this theme with zero theme CSS changes required.
 *
 * So what THIS file is for: a generic, theme-owned "blank" page
 * template for any case that isn't the plugin's own full-width
 * template — most notably the plugin's *other*, simpler install
 * method (dropping the `[sbc_portal]` shortcode into a page's content
 * instead of assigning the full-width template), or any other future
 * plugin/shortcode that wants an unstyled canvas without this theme's
 * usual page-hero / sec-head / cta-band furniture. Standard Loop (not
 * the no-Loop pattern page-about.php/page-services.php/page-drive.php
 * use) because the_content() is what actually runs shortcodes through
 * do_shortcode() via the_content filter — there are no ACF fields to
 * read here, just whatever an editor types or pastes into the page.
 *
 * Title only prints if the page actually has one filled in, so a
 * completely empty title doesn't leave a stray empty <h1> behind.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section-pad">
	<div class="wrap">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<?php if ( get_the_title() ) : ?>
				<h1 class="display-md" style="margin-bottom: var(--space-6);"><?php the_title(); ?></h1>
			<?php endif; ?>

			<?php the_content(); ?>

		<?php endwhile; ?>
	</div>
</section>

<?php
get_footer();
