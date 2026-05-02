<?php
/**
 * Single post template.
 *
 * @package SBC
 */

get_header();
?>
<section class="sbc-content">
	<div class="sbc-shell">
		<?php
		while ( have_posts() ) :
			the_post();
			?>
			<article <?php post_class(); ?>>
				<h1><?php the_title(); ?></h1>
				<?php the_content(); ?>
			</article>
			<?php
		endwhile;
		?>
	</div>
</section>
<?php
get_footer();
