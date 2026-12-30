<?php
/**
 * Footer chrome: closes <main> (opened in header.php), .site-footer,
 * and closing document tags.
 *
 * Lifted near-verbatim from design_handoff_wordpress_theme's shared
 * footer markup (see README.md, "Shared chrome"). The three footer
 * link columns ("Routes" / "Studio" / "Say hello") are wired to three
 * registered nav menu locations so an admin can edit the link list and
 * label text from Appearance → Menus without a code deploy — see
 * assets/src/scss/layout/_footer.scss's header comment, which records
 * this same decision. Column HEADINGS stay hardcoded (structural, not
 * editorial content); only each <ul> of links is dynamic.
 *
 * The footer brand blurb paragraph stays hardcoded copy for now — same
 * tier as the homepage hero copy, which README.md explicitly flags as
 * an open question for the client ("which content should be admin-
 * editable vs. hardcoded"). Revisit as an ACF options-page field later
 * if the client wants to edit it without a deploy; noted for
 * DEV-README.md (Task #14).
 *
 * The prototype's inline `<script>document.getElementById('year')...`
 * is replaced with date_i18n( 'Y' ) directly, per README.md's explicit
 * instruction. No <script src="theme/..."> tags are hardcoded here —
 * sbc2-scripts (the compiled sbc.js + pages.js + forms.js bundle) is
 * enqueued in functions.php and printed by wp_footer() below. tweaks.js
 * is never enqueued (dev/review-only — see README.md + functions.php).
 */

defined( 'ABSPATH' ) || exit;
?>
</main>

<!-- ============ FOOTER ============ -->
<footer class="site-footer">
	<div class="wrap">
		<div class="footer__grid">
			<div class="footer__brand">
				<?php get_template_part( 'template-parts/logo' ); ?>
				<p><?php esc_html_e( "Brand design, creative direction and accessible websites for small teams and nonprofits.", 'sbc2' ); ?></p>
			</div>
			<div class="footer__col">
				<h2><?php esc_html_e( 'Routes', 'sbc2' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-routes',
						'container'      => false,
						'items_wrap'     => '<ul id="%1$s">%3$s</ul>',
						'depth'          => 1,
						'fallback_cb'    => 'sbc2_footer_routes_menu_fallback',
					)
				);
				?>
			</div>
			<div class="footer__col">
				<h2><?php esc_html_e( 'Studio', 'sbc2' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-studio',
						'container'      => false,
						'items_wrap'     => '<ul id="%1$s">%3$s</ul>',
						'depth'          => 1,
						'fallback_cb'    => 'sbc2_footer_studio_menu_fallback',
					)
				);
				?>
			</div>
			<div class="footer__col">
				<h2><?php esc_html_e( 'Say hello', 'sbc2' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer-contact',
						'container'      => false,
						'items_wrap'     => '<ul id="%1$s">%3$s</ul>',
						'depth'          => 1,
						'fallback_cb'    => 'sbc2_footer_contact_menu_fallback',
					)
				);
				?>
			</div>
		</div>
		<div class="footer__bottom">
			<span>
				<?php
				printf(
					/* translators: %d: current year. */
					esc_html__( '© %d Struggle Bus Creative. Still on the road.', 'sbc2' ),
					(int) date_i18n( 'Y' )
				);
				?>
			</span>
			<span class="mono-tag"><?php esc_html_e( 'DESIGNED TO GET YOU UN-STUCK', 'sbc2' ); ?></span>
		</div>
	</div>
</footer>

<?php wp_footer(); ?>
</body>
</html>
