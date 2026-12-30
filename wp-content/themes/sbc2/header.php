<?php
/**
 * Header chrome: <head>, skip-link, .site-header, opening <main>.
 *
 * Lifted near-verbatim from the shared markup that repeats identically
 * at the top of every page in design_handoff_wordpress_theme/site/*.html
 * (see README.md, "Shared chrome"). Two things made dynamic, per the
 * README's explicit instruction:
 *
 *   1. Primary nav — wp_nav_menu() against the registered 'primary'
 *      location, reused for BOTH the desktop nav__links AND the mobile
 *      drawer (see deviation note below).
 *   2. Logo — template-parts/logo.php, identical mark in header + footer.
 *
 * DOCUMENTED DEVIATION (see DEV-README.md, Task #14): the static
 * prototype's .mobile-menu list has a 6th item, "The Route"
 * (index.html#process), that the desktop .nav__links list does not
 * have. README.md explicitly directs both lists to come from ONE
 * registered 'primary' menu location ("the duplicate .mobile-menu
 * ul"), so this theme unifies them — desktop and mobile now render the
 * exact same Primary menu. Add a "The Route" custom link to the
 * Primary menu in wp-admin if that mobile-only item is still wanted.
 *
 * The inline theme-bootstrap script — reads localStorage (or
 * prefers-color-scheme) and sets data-theme on <html> before paint —
 * is kept inline in <head>, before wp_head() / any stylesheet, exactly
 * as the hand-off requires: "must stay inline in <head>, before
 * stylesheets." Do not move it into an enqueued/external JS file.
 *
 * That same script now also pre-applies the hero's accent-color +
 * motion controls (sbc.js initAccentSwitcher()/initMotionToggle()) for
 * the same reason: a returning visitor with "teal" + paused saved
 * would otherwise see one frame of yellow + running animation before
 * sbc.js loads and corrects it. The four accent hex/press pairs are
 * hardcoded here (not read from a shared source) because this script
 * runs before any stylesheet or enqueued JS exists to read them from —
 * same constraint the hand-off's theme-bootstrap script already lives
 * under. Keep these four pairs in sync with hero.php's $accent_swatches
 * and sbc.js's initAccentSwitcher() if a color is ever added/changed.
 */

defined( 'ABSPATH' ) || exit;
?><!DOCTYPE html>
<html <?php language_attributes(); ?> data-theme="light">
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<script>(function(){var d=document.documentElement;try{var t=localStorage.getItem('sbc-theme')||(matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light');d.setAttribute('data-theme',t);}catch(e){}try{var A={yellow:['var(--sbc-yellow)','#D49F12'],teal:['var(--sbc-teal)','#0a6258'],red:['var(--sbc-red)','#b1281b'],green:['var(--sbc-green-accent)','#69a00d']};var a=A[localStorage.getItem('sbc-accent')];if(a){d.setAttribute("data-accent-choice",localStorage.getItem("sbc-accent"));d.style.setProperty('--route-accent',a[0]);d.style.setProperty('--route-accent-press',a[1]);}}catch(e){}try{if('off'===localStorage.getItem('sbc-motion')){d.setAttribute('data-motion','off');}}catch(e){}})();</script>
<?php wp_head(); ?>
<noscript><style>
.reveal, .stop, .hero__title .line > span { opacity: 1 !important; transform: none !important; }
.svc-line__panel, .faq__panel { grid-template-rows: 1fr; }
.nav__toggle, .theme-toggle, .board-controls, .route__legend, .svc-line__toggle, .faq__q .ic { display: none; }
@media (max-width:960px) {
	.site-header { position: static; }
	.mobile-menu { visibility: visible; position: static; opacity: 1; pointer-events: auto; }
	.mobile-menu ul { display: flex; flex-wrap: wrap; }
}
</style></noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main"><?php esc_html_e( 'Skip to content', 'sbc2' ); ?></a>

<!-- ============ HEADER ============ -->
<header class="site-header">
	<div class="wrap nav">
		<?php get_template_part( 'template-parts/logo' ); ?>

		<nav aria-label="<?php esc_attr_e( 'Primary', 'sbc2' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'nav__links',
					'container'      => false,
					'depth'          => 1,
					'fallback_cb'    => 'sbc2_primary_menu_fallback',
				)
			);
			?>
		</nav>

		<div class="nav__right">
			<button class="icon-btn theme-toggle" data-theme-toggle aria-label="<?php esc_attr_e( 'Switch theme', 'sbc2' ); ?>">
				<svg class="sun" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
				<svg class="moon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 12.8A9 9 0 1 1 11.2 3a7 7 0 0 0 9.8 9.8Z"/></svg>
			</button>
			<span class="magnetic" data-magnetic><a class="btn btn--primary" href="<?php echo esc_url( home_url( '/#contact' ) ); ?>"><?php esc_html_e( 'Start a project', 'sbc2' ); ?></a></span>
			<button class="icon-btn nav__toggle" data-menu-toggle aria-label="<?php esc_attr_e( 'Open menu', 'sbc2' ); ?>" aria-expanded="false" aria-controls="mobile-menu">
				<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg>
			</button>
		</div>
	</div>
	<div class="mobile-menu" id="mobile-menu">
		<?php
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'items_wrap'     => '<ul id="%1$s">%3$s</ul>',
				'depth'          => 1,
				'fallback_cb'    => 'sbc2_primary_menu_fallback',
			)
		);
		?>
	</div>
</header>

<main id="main">
