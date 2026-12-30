<?php
/**
 * sbc2 theme bootstrap.
 *
 * Scope of this file as of Phase 1 / Task #3 ("theme shell"): theme
 * supports, nav menu registration + aria-current handling, asset
 * enqueueing, and ACF local-JSON sync paths. CPT/taxonomy registration
 * (Task #4) will live in inc/cpt.php (required from the bottom of this
 * file once written) rather than being added here, to keep this file
 * from growing into a junk drawer.
 *
 * DOCUMENTED DEVIATIONS from design_handoff_wordpress_theme/README.md
 * (full write-up to follow in DEV-README.md per Task #14 — flagged
 * here inline so they aren't lost before that doc exists):
 *
 * 1. The README's example enqueue function loads the *unbundled* token
 *    + component CSS files directly (tokens/colors.css, sbc.css,
 *    pages.css, ...). This theme instead enqueues a single Gulp-
 *    compiled stylesheet, assets/dist/css/style.css, built from the
 *    full SCSS partials architecture (assets/src/scss/**) — see
 *    gulpfile.js. Same idea, compiled instead of shipped raw.
 *
 * 2. The README's example conditionally enqueues forms.js only when
 *    `is_page_template( 'page-drive.php' )`. That would have broken
 *    the homepage's own contact form — both the homepage contact form
 *    AND the Drive With Us application form share the same
 *    `[data-form]` JS contract (see assets/src/js/forms.js). This
 *    theme's gulpfile concatenates sbc.js + pages.js + forms.js into
 *    one bundle (assets/dist/js/scripts.js) and enqueues it sitewide,
 *    which sidesteps the bug entirely.
 *
 * 3. Formidable Forms Pro (already active site-wide) is used for the
 *    Drive With Us application form instead of the README's suggested
 *    WPForms/Gravity Forms/raw admin-post.php handler. See Task #11.
 *
 * 4. tweaks.js and image-slot.js are intentionally never enqueued —
 *    both are dev/prototype-only tools per the README and are not
 *    shipped to production.
 */

defined( 'ABSPATH' ) || exit;

define( 'SBC2_VERSION', wp_get_theme()->get( 'Version' ) );
define( 'SBC2_THEME_DIR', get_template_directory() );
define( 'SBC2_THEME_URI', get_template_directory_uri() );

/**
 * Theme setup: supported core features, content width, editor style.
 */
function sbc2_theme_setup() {
	// Classic-theme (non-block) supports — keep this list deliberately
	// scoped to what a PHP template-hierarchy theme actually uses.
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );

	// Work archive card thumbnail — hard-cropped to the 16:11 ratio
	// .work-card__media expects (pages/_work.scss). Used by
	// template-parts/work/work-card.php via get_the_post_thumbnail().
	add_image_size( 'sbc2-work-card', 640, 440, true );

	// Case study hero cover — hard-cropped to the 16:8 ratio .cs-cover
	// expects (pages/_case-study.scss). Same Featured Image as
	// sbc2-work-card above; one upload on the case_study post produces
	// both crops, rather than a separate ACF "cover image" field
	// duplicating what core WP's Featured Image already does (Task #9).
	add_image_size( 'sbc2-case-cover', 1280, 640, true );

	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'script', 'style' ) );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'customize-selective-refresh-widgets' );

	// Deliberately NOT adding 'custom-logo' support — see
	// template-parts/logo.php's header comment. The brand mark is a
	// finished asset (per README.md), not an admin-swappable upload.

	// Block-editor (Gutenberg) content styling only — this is NOT a block
	// theme; this just makes the Page/Post content editor preview look
	// correct. See assets/src/scss/editor-styles.scss for what's included.
	add_editor_style( 'assets/dist/css/editor-style.css' );

	register_nav_menus(
		array(
			'primary'        => __( 'Primary Menu (header + mobile drawer)', 'sbc2' ),
			'footer-routes'  => __( 'Footer — Routes column', 'sbc2' ),
			'footer-studio'  => __( 'Footer — Studio column', 'sbc2' ),
			'footer-contact' => __( 'Footer — Say Hello column', 'sbc2' ),
		)
	);
}
add_action( 'after_setup_theme', 'sbc2_theme_setup' );

/**
 * Enqueue compiled CSS/JS + Google Fonts.
 *
 * See the file-level docblock above for why this deliberately does NOT
 * match the README's example function line-for-line.
 */
function sbc2_assets() {
	// Google Fonts: Gloock (display), Hanken Grotesk (body/UI), JetBrains
	// Mono (timestamps/labels) — exact families per design_handoff README.
	wp_enqueue_style(
		'sbc2-fonts',
		'https://fonts.googleapis.com/css2?family=Gloock&family=Hanken+Grotesk:wght@300;400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap',
		array(),
		null
	);

	$style_path = SBC2_THEME_DIR . '/assets/dist/css/style.css';
	wp_enqueue_style(
		'sbc2-style',
		SBC2_THEME_URI . '/assets/dist/css/style.css',
		array( 'sbc2-fonts' ),
		file_exists( $style_path ) ? filemtime( $style_path ) : SBC2_VERSION
	);

	$script_path = SBC2_THEME_DIR . '/assets/dist/js/scripts.js';
	wp_enqueue_script(
		'sbc2-scripts',
		SBC2_THEME_URI . '/assets/dist/js/scripts.js',
		array(),
		file_exists( $script_path ) ? filemtime( $script_path ) : SBC2_VERSION,
		true
	);
}
add_action( 'wp_enqueue_scripts', 'sbc2_assets' );

/**
 * Add aria-current="page" to the current nav item's <a>, matching the
 * design hand-off's CSS contract ( .nav__links a[aria-current="page"]::after
 * — see assets/src/scss/layout/_header.scss ). WordPress core marks the
 * current item with a `current-menu-item` class on the <li> but does not
 * add aria-current itself, so this fills that gap.
 */
function sbc2_nav_menu_aria_current( $atts, $item ) {
	if ( in_array( 'current-menu-item', (array) $item->classes, true ) ) {
		$atts['aria-current'] = 'page';
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'sbc2_nav_menu_aria_current', 10, 2 );

/**
 * Primary nav fallback — renders before an admin has created a "Primary
 * Menu (header + mobile drawer)" menu in Appearance → Menus. Mirrors the
 * 5 items from the static prototype's desktop nav__links exactly
 * (Services / Work / About / Drive With Us / Contact). URLs are best-
 * guess slugs that match the templates this build will register in
 * later tasks (services, the case_study archive at /work/, about,
 * drive-with-us) — once a real "Primary" menu exists in wp-admin this
 * fallback never runs.
 *
 * wp_nav_menu() passes its own $args back into the fallback_cb, so this
 * reads $args['menu_class'] to decide whether to print the desktop
 * `.nav__links` class or the classless `<ul>` the mobile drawer expects.
 * This matters: `.nav__links { display: none; }` under the 960px
 * breakpoint (see _header.scss) would silently hide the mobile drawer's
 * fallback items if both call sites printed the same class.
 */
function sbc2_primary_menu_fallback( $args = array() ) {
	$items = array(
		array( 'label' => __( 'Services', 'sbc2' ), 'url' => home_url( '/services/' ) ),
		array( 'label' => __( 'Work', 'sbc2' ), 'url' => home_url( '/work/' ) ),
		array( 'label' => __( 'About', 'sbc2' ), 'url' => home_url( '/about/' ) ),
		array( 'label' => __( 'Accessibility', 'sbc2' ), 'url' => home_url( '/services/#accessibility' ) ),
	);
	$menu_class = is_array( $args ) && ! empty( $args['menu_class'] ) ? $args['menu_class'] : '';
	printf( '<ul%s>', $menu_class ? ' class="' . esc_attr( $menu_class ) . '"' : '' );
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

/**
 * Footer column fallbacks — mirror the static prototype's three footer
 * link columns exactly, so the footer is never empty before an admin
 * sets up the corresponding menu in Appearance → Menus.
 */
function sbc2_footer_routes_menu_fallback() {
	$items = array(
		array( 'label' => __( 'Brand & Identity', 'sbc2' ), 'url' => home_url( '/services/#brand' ) ),
		array( 'label' => __( 'Web Design & Dev', 'sbc2' ), 'url' => home_url( '/services/#web' ) ),
		array( 'label' => __( 'Content & Campaigns', 'sbc2' ), 'url' => home_url( '/services/#content' ) ),
		array( 'label' => __( 'Accessibility audits', 'sbc2' ), 'url' => home_url( '/services/#accessibility' ) ),
	);
	echo '<ul>';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

function sbc2_footer_studio_menu_fallback() {
	$items = array(
		array( 'label' => __( 'Work', 'sbc2' ), 'url' => home_url( '/work/' ) ),
		array( 'label' => __( 'About', 'sbc2' ), 'url' => home_url( '/about/' ) ),
		array( 'label' => __( 'Careers · Drive with us', 'sbc2' ), 'url' => home_url( '/call-for-drivers/' ) ),
	);
	echo '<ul>';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

function sbc2_footer_contact_menu_fallback() {
	$items = array(
		array( 'label' => __( 'hello@strugglebuscreative.com', 'sbc2' ), 'url' => 'mailto:hello@strugglebuscreative.com' ),
	);
	echo '<ul>';
	foreach ( $items as $item ) {
		printf( '<li><a href="%s">%s</a></li>', esc_url( $item['url'] ), esc_html( $item['label'] ) );
	}
	echo '</ul>';
}

/**
 * ACF local JSON — save/load field group definitions from this theme's
 * acf-json/ folder (Task #5) so field groups travel with the codebase
 * instead of only living in the database.
 */
add_filter(
	'acf/settings/save_json',
	function () {
		return get_stylesheet_directory() . '/acf-json';
	}
);
add_filter(
	'acf/settings/load_json',
	function ( $paths ) {
		unset( $paths[0] );
		$paths[] = get_stylesheet_directory() . '/acf-json';
		return $paths;
	}
);

/**
 * Task #12 resolution note (sbc-client-portal compatibility): direct
 * inspection of wp-content/plugins/sbc-client-portal found it is a
 * complete, self-registering plugin (v0.1.13), not an in-progress stub.
 * It adds its own "Client Portal Full Width" page template via the
 * `theme_page_templates` / `template_include` filters and that template
 * already calls get_header()/get_footer() — no matching file needs to
 * exist in this theme for it to appear in Page Attributes or to render.
 * This theme's <main> also has no width constraint of its own (only
 * the opt-in .wrap class constrains width — see _containers.scss), so
 * the plugin's full-width template already renders correctly here with
 * no theme CSS changes needed.
 *
 * page-blank.php ("Blank Canvas") was added as the actual deliverable:
 * a generic, theme-owned almost-blank template for the plugin's other
 * install method (the `[sbc_portal]` shortcode dropped into ordinary
 * page content) or any future shortcode-driven page that wants no
 * page-hero/sec-head/cta-band furniture. Full write-up for
 * DEV-README.md per Task #14.
 */

/**
 * CPT/taxonomy registration (Task #4) and the icon helper (used by the
 * homepage + later service/drivers/care sections) live in their own
 * inc/ files, required here so functions.php doesn't become a junk
 * drawer — see this file's header docblock.
 */
require SBC2_THEME_DIR . '/inc/cpt.php';
require SBC2_THEME_DIR . '/inc/icons.php';
require SBC2_THEME_DIR . '/inc/template-helpers.php';

function sbc2_page_titles( $parts ) {
	if ( is_front_page() ) {
		$parts['tagline'] = 'Brand design, WordPress websites & accessibility audits';
	} elseif ( is_page( 'call-for-drivers' ) ) {
		$parts['title'] = 'Careers · Drive with us';
	}
	return $parts;
}
add_filter( 'document_title_parts', 'sbc2_page_titles' );

/**
 * The public site predates these two landing pages. Provision only missing
 * routes on activation. Never republish a draft or replace editor content.
 */
function sbc2_schedule_landing_pages() {
	add_option( 'sbc2_landing_pages_pending', '1', '', false );
}
add_action( 'after_switch_theme', 'sbc2_schedule_landing_pages' );

function sbc2_create_landing_pages() {
	if ( ! get_option( 'sbc2_landing_pages_pending' ) || ! current_user_can( 'publish_pages' ) ) {
		return;
	}
	foreach ( array( 'services' => 'Services', 'about' => 'About' ) as $slug => $title ) {
		if ( get_page_by_path( $slug ) ) {
			continue;
		}
		wp_insert_post(
			array(
				'post_type'      => 'page',
				'post_title'     => $title,
				'post_name'      => $slug,
				'post_status'    => 'publish',
				'page_template'  => 'page-' . $slug . '.php',
				'comment_status' => 'closed',
				'ping_status'    => 'closed',
			)
		);
	}
	delete_option( 'sbc2_landing_pages_pending' );
}
add_action( 'admin_init', 'sbc2_create_landing_pages' );
