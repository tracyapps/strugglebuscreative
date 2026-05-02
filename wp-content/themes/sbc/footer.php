<?php
/**
 * Site footer.
 *
 * @package SBC
 */
?>
</main>
<footer class="sbc-site-footer">
	<div class="sbc-shell sbc-footer-inner">
		<strong><?php echo esc_html( get_bloginfo( 'name' ) ); ?></strong>
		<span><?php echo esc_html( date_i18n( 'Y' ) ); ?>. Creative help for people and businesses on the struggle bus.</span>
	</div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
