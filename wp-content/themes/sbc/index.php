<?php
/**
 * Default template.
 *
 * @package SBC
 */

get_header();
?>
<section class="sbc-content">
	<div class="sbc-shell">
		<?php
		if ( have_posts() ) :
			while ( have_posts() ) :
				the_post();
				?>
				<article <?php post_class(); ?>>
					<h1><?php the_title(); ?></h1>
					<?php the_content(); ?>
				</article>
				<?php
			endwhile;
		else :
			?>
			<h1><?php esc_html_e( 'Nothing here yet.', 'sbc' ); ?></h1>
			<p><?php esc_html_e( 'The bus has not pulled into this stop.', 'sbc' ); ?></p>
			<?php
		endif;
		?>
	</div>
</section>
<?php
get_footer();
