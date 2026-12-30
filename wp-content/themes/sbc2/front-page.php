<?php
/**
 * Front page template (WordPress template hierarchy: front-page.php).
 *
 * Only used when Settings → Reading has "A static page" selected as the
 * homepage — this is what makes the group_sbc2_home ACF field group's
 * `page_type == front_page` location rule resolve to the right Page.
 *
 * No Loop here: every section pulls its content via sbc2_field()
 * (get_field() wrapper), which relies on the global $post WordPress has
 * already set up for the front page — see inc/template-helpers.php.
 *
 * Each section of the design hand-off's single-page index.html became
 * its own template-part so individual sections stay easy to find, test,
 * and reorder. Order here matches the hand-off exactly: Hero → Departure
 * Board → Services Teaser → Accessibility → The Route → Care Grid →
 * Contact.
 *
 * No wrapping <main> here — header.php already opens <main id="main">
 * (the skip-link's target) and footer.php closes it, so every page
 * template just prints its sections in between, this one included.
 */

defined( 'ABSPATH' ) || exit;

get_header();

get_template_part( 'template-parts/home/hero' );
get_template_part( 'template-parts/home/board' );
get_template_part( 'template-parts/home/services' );
get_template_part( 'template-parts/home/audits' );
get_template_part( 'template-parts/home/route' );
get_template_part( 'template-parts/home/care' );
get_template_part( 'template-parts/home/contact' );

get_footer();
