<?php
/**
 * 404 template.
 *
 * @package SBC
 */

get_header();
?>
<section class="sbc-content">
	<div class="sbc-shell">
		<h1><?php esc_html_e( 'This stop is not on the route.', 'sbc' ); ?></h1>
		<p><?php esc_html_e( 'Try the homepage or send a note if something important went missing.', 'sbc' ); ?></p>
		<p><a class="sbc-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back home', 'sbc' ); ?></a></p>
	</div>
</section>
<?php
get_footer();
