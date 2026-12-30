<?php
/**
 * Work archive — one case study card (.work-card).
 *
 * Ported from work.html's .work-card anchors. Unlike the Services
 * template parts, this one is deliberately NOT built on ACF fields —
 * every piece of content here already has a first-class core WP home
 * on the case_study CPT (title, excerpt, featured image, service_tags
 * terms), so per the project's "use core WP functionality as much as
 * possible" rule, ACF is only used for the one thing core WP has no
 * field for: the per-tag pill colour (the `tag_color` field on the
 * service_tags taxonomy itself — acf-json/group_sbc2_service_tags.json).
 *
 * Must be called from INSIDE the archive Loop (have_posts()/the_post()
 * in archive-case_study.php) — it reads the current post via the
 * standard template tags, not via $args['post_id'], same pattern core
 * WP template parts use.
 *
 * Usage:
 *   get_template_part( 'template-parts/work/work-card', null, array(
 *       'num' => $i + 1, // 1-based position in the Loop, for "CASE 0n".
 *   ) );
 *
 * Emits the exact data-attributes the work-filter JS (Task #13, ported
 * from the hand-off's theme/pages.js) expects:
 *   - the card itself:   [data-work-card] data-tags="{space-separated
 *                         service_tags slugs}"
 *   - no wiring needed here for the filter buttons or empty state —
 *     those live in archive-case_study.php.
 */

defined( 'ABSPATH' ) || exit;

$num   = isset( $args['num'] ) ? (int) $args['num'] : 1;
$terms = get_the_terms( get_the_ID(), 'service_tags' );
$terms = ( $terms && ! is_wp_error( $terms ) ) ? $terms : array();

$tag_slugs = wp_list_pluck( $terms, 'slug' );
$has_thumb = has_post_thumbnail();

// Matches the hand-off's alternating .reveal stagger on the 2nd/4th
// card in a row of 2 (work-grid is a 2-col grid) — same data-delay="1"
// pattern every other internal-page list already uses.
$delay_attr = ( 0 === $num % 2 ) ? ' data-delay="1"' : '';
?>
<a class="work-card reveal" href="<?php the_permalink(); ?>"<?php echo $delay_attr; ?> data-work-card data-tags="<?php echo esc_attr( implode( ' ', $tag_slugs ) ); ?>">
	<div class="work-card__media<?php echo $has_thumb ? '' : ' work-card__media--placeholder'; ?>">
		<?php if ( $has_thumb ) : ?>
			<?php the_post_thumbnail( 'sbc2-work-card', array( 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
		<?php else : ?>
			<?php sbc2_icon( 'image-placeholder' ); ?>
		<?php endif; ?>
		<span class="work-card__num"><?php echo esc_html( sprintf( 'CASE %02d', $num ) ); ?></span>
	</div>
	<div class="work-card__body">
		<?php if ( ! empty( $terms ) ) : ?>
			<div class="work-card__tags">
				<?php foreach ( $terms as $term ) :
					$color = sbc2_field( 'tag_color', 'teal', $term );
					?>
					<span class="work-tag work-tag--<?php echo esc_attr( $color ); ?>"><?php echo esc_html( $term->name ); ?></span>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<h3><?php the_title(); ?></h3>
		<p class="work-card__sum"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<span class="work-card__go">
			Read the route
			<?php sbc2_icon( 'arrow-right' ); ?>
		</span>
	</div>
</a>
