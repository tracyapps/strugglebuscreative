<?php
/**
 * Template Name: Client Portal Full Width
 * Template Post Type: page
 *
 * Full-width portal page template.
 *
 * Copy this file to:
 * wp-content/themes/your-theme/sbc-client-portal/sbcp-portal-full-width.php
 * to override it in a theme.
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<section class="sbcp-page-template sbcp-page-template--full-width">
	<?php
	while ( have_posts() ) :
		the_post();
		?>
		<div class="sbcp-page-template__content">
			<?php
			/**
			 * Fires before the full-width portal template renders the portal UI.
			 *
			 * @param int $page_id Current page ID.
			 */
			do_action( 'sbcp_before_portal_page_template', get_the_ID() );

			echo SBCP_Client_Portal::portal_shortcode(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped

			/**
			 * Fires after the full-width portal template renders the portal UI.
			 *
			 * @param int $page_id Current page ID.
			 */
			do_action( 'sbcp_after_portal_page_template', get_the_ID() );
			?>
		</div>
		<?php
	endwhile;
	?>
</section>
<?php
get_footer();
