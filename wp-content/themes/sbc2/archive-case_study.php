<?php
/**
 * Work archive (/work/) — case_study CPT archive template.
 *
 * Ported from work.html. Unlike the Page templates (front-page.php,
 * page-services.php, …) this is a genuine WP archive — there's no Page
 * object behind /work/ for an editor to attach ACF fields to via a
 * page_template location rule, so the hero (template-parts/work/hero.php)
 * is plain PHP rather than ACF-driven — see that file's own docblock.
 * Everything that DOES have a natural per-item home —
 * title, excerpt, featured image, service_tags — comes from core WP via
 * template-parts/work/work-card.php, per the project's "use core WP
 * functionality as much as possible" rule (see that file's docblock).
 *
 * The .work-filter buttons are built from the *actual* service_tags
 * terms in use (get_terms(), hide_empty), not hardcoded to the hand-
 * off's fixed 5 — DOCUMENTED DEVIATION (DEV-README.md, Task #14): this
 * keeps the filter UI correct as editors add/retire tags, and a term's
 * own name is exactly the label an editor would otherwise hardcode
 * anyway. Filtering itself is client-side JS (Task #13, ported from
 * the hand-off's theme/pages.js) — this template only needs to emit the
 * right data-attributes; see template-parts/work/work-card.php.
 *
 * Because this is a real archive with multiple posts, it uses the
 * standard have_posts()/the_post() Loop — NOT the no-Loop pattern the
 * singular Page templates use (WP only auto-populates $GLOBALS['post']
 * for a single queried object, not for an archive's full result set).
 */

defined( 'ABSPATH' ) || exit;

get_header();

$service_terms = get_terms(
	array(
		'taxonomy'   => 'service_tags',
		'hide_empty' => true,
	)
);
$service_terms = ( ! is_wp_error( $service_terms ) ) ? $service_terms : array();
?>

<?php get_template_part( 'template-parts/work/hero' ); ?>

<section class="section-pad" style="padding-top:clamp(28px,4vw,48px);">
	<div class="wrap">
		<?php if ( ! empty( $service_terms ) ) : ?>
			<div class="work-filter reveal" data-work-filter role="group" aria-label="Filter work by service">
				<button data-filter="all" aria-pressed="true">All work</button>
				<?php foreach ( $service_terms as $term ) : ?>
					<button data-filter="<?php echo esc_attr( $term->slug ); ?>" aria-pressed="false"><?php echo esc_html( $term->name ); ?></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php if ( have_posts() ) : ?>
			<div class="work-grid">
				<?php
				$i = 0;
				while ( have_posts() ) :
					the_post();
					$i++;
					get_template_part( 'template-parts/work/work-card', null, array( 'num' => $i ) );
				endwhile;
				?>
				<div class="work-empty" data-work-empty hidden>
					<span class="ico" aria-hidden="true"><?php sbc2_icon( 'search' ); ?></span>
					<h3>No routes on this line yet</h3>
					<p>We're just getting this one rolling. Try another filter — or tell us your struggles and become case study number one.</p>
				</div>
			</div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/work/featured' ); ?>
		<?php endif; ?>
		<?php if ( ! is_paged() ) { get_template_part( 'template-parts/work/portfolio' ); } ?>
	</div>
</section>

<?php
get_template_part(
	'template-parts/cta-band',
	null,
	array(
		'heading'      => 'What could we build together?',
		'body'         => 'Tell us what you need your website to do and where you’re getting stuck.',
		'button_label' => 'Start a project',
		'button_url'   => home_url( '/#contact' ),
	)
);

get_footer();
