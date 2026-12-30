<?php
/**
 * Fallback template (template hierarchy's last resort).
 *
 * WordPress requires index.php to exist for a theme to be valid at all
 * — without it wp-admin flags sbc2 as a "Broken Theme" and refuses to
 * activate it. The design hand-off has no generic "blog index" design
 * (it's a marketing site: homepage, services, work archive/single,
 * about, drive-with-us — each gets its own specific template in Tasks
 * #6–#11), so this file is intentionally plain: a generic, accessible
 * post loop using the same .wrap / .section-pad layout primitives as
 * the rest of the theme, styled by the shared components (not a
 * dedicated _home.scss-style signature section). It only actually
 * renders if something resolves to a template WordPress can't match
 * more specifically — e.g. a default "Posts page" if one ever gets
 * set, or search/category archives before Tasks #7–#9 give those
 * post types their own templates.
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>

<section class="section-pad">
	<div class="wrap">

		<?php if ( have_posts() ) : ?>

			<?php if ( is_home() && ! is_front_page() ) : ?>
				<header style="margin-bottom: var(--space-8);">
					<h1 class="display-md"><?php single_post_title(); ?></h1>
				</header>
			<?php elseif ( is_search() ) : ?>
				<header style="margin-bottom: var(--space-8);">
					<h1 class="display-md">
						<?php
						printf(
							/* translators: %s: search query. */
							esc_html__( 'Search results for: %s', 'sbc2' ),
							'<span>' . get_search_query() . '</span>'
						);
						?>
					</h1>
				</header>
			<?php endif; ?>

			<div style="display: grid; gap: var(--space-10);">
				<?php
				while ( have_posts() ) :
					the_post();
					?>
					<article <?php post_class(); ?> id="post-<?php the_ID(); ?>">
						<h2 style="margin-bottom: var(--space-2);">
							<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
						</h2>
						<?php if ( has_excerpt() || ! is_singular() ) : ?>
							<div class="lede"><?php the_excerpt(); ?></div>
						<?php else : ?>
							<div><?php the_content(); ?></div>
						<?php endif; ?>
					</article>
				<?php endwhile; ?>
			</div>

			<?php
			the_posts_pagination(
				array(
					'prev_text' => esc_html__( '← Newer', 'sbc2' ),
					'next_text' => esc_html__( 'Older →', 'sbc2' ),
				)
			);
			?>

		<?php else : ?>

			<div class="work-empty">
				<h3><?php esc_html_e( 'Nothing here yet', 'sbc2' ); ?></h3>
				<p><?php esc_html_e( "We couldn't find anything to show. Try a different search, or head back home.", 'sbc2' ); ?></p>
			</div>

		<?php endif; ?>

	</div>
</section>

<?php
get_footer();
