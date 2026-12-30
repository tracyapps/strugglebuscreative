<?php
/**
 * Logo / wordmark partial — shared by header.php and footer.php.
 *
 * The hexagon "bus" mark below is copied character-for-character from
 * design_handoff_wordpress_theme/site/index.html (it's identical inline
 * SVG markup in both the header and footer of every page in the static
 * hand-off). Per README.md: "The logo ... and the inline hexagon SVG
 * are final brand assets — use as-is, don't trace new ones."
 *
 * No header/footer parameter is needed to control the wordmark colour:
 * .footer__brand .brand__name { color: var(--color-bg); } already lives
 * in assets/src/scss/layout/_footer.scss and wins via selector context,
 * so this partial can stay 100% context-agnostic.
 *
 * Usage: get_template_part( 'template-parts/logo' );
 */

defined( 'ABSPATH' ) || exit;

// Deliberately NOT wired to add_theme_support( 'custom-logo' ) / the
// Customizer logo uploader — per README.md this mark is a finished
// brand asset ("use as-is, don't trace new ones"), not something an
// admin should be able to swap for an arbitrary upload.
?>
<a class="brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
	<svg class="brand__mark" viewBox="0 0 48 48" fill="none" aria-hidden="true">
		<path d="M22 3.27a4 4 0 0 1 4 0l14.32 8.27a4 4 0 0 1 2 3.46v16.54a4 4 0 0 1-2 3.46L26 43.27a4 4 0 0 1-4 0L7.68 35a4 4 0 0 1-2-3.46V15a4 4 0 0 1 2-3.46L22 3.27Z" fill="var(--sbc-yellow)"/>
		<g transform="translate(15.6 15.0) scale(1.32)" fill="var(--sbc-ink)" fill-rule="nonzero">
			<path d="M 9.842 0 L 1.01 0 C 0.452 0 0 0.452 0 1.01 L 0 10.048 C 0 10.505 0.307 10.888 0.726 11.012 L 0.726 11.625 C 0.726 12.184 1.177 12.635 1.736 12.635 L 2.62 12.635 C 3.178 12.635 3.629 12.182 3.629 11.625 L 3.629 11.058 L 7.226 11.058 L 7.226 11.625 C 7.226 12.184 7.678 12.635 8.236 12.635 L 9.12 12.635 C 9.678 12.635 10.13 12.182 10.13 11.625 L 10.13 11.012 C 10.549 10.888 10.856 10.507 10.856 10.048 L 10.852 1.01 C 10.852 0.452 10.4 0 9.842 0 Z M 2.555 8.912 C 1.894 8.912 1.357 8.375 1.357 7.714 C 1.357 7.053 1.894 6.516 2.555 6.516 C 3.216 6.516 3.753 7.053 3.753 7.714 C 3.753 8.375 3.218 8.912 2.555 8.912 Z M 8.297 8.912 C 7.636 8.912 7.099 8.375 7.099 7.714 C 7.099 7.053 7.636 6.516 8.297 6.516 C 8.958 6.516 9.495 7.053 9.495 7.714 C 9.495 8.375 8.958 8.912 8.297 8.912 Z M 9.528 5.529 L 1.324 5.529 L 1.324 1.36 L 9.526 1.36 L 9.528 5.529 Z"/>
		</g>
	</svg>
	<span class="brand__name"><?php esc_html_e( 'Struggle Bus', 'sbc2' ); ?> <small><?php esc_html_e( 'Creative Studio', 'sbc2' ); ?></small></span>
</a>
