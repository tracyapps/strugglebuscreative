<?php
/**
 * Case study detail — Hero (.page-hero.cs-hero) + cover image.
 *
 * Ported from case-study.html's "CASE HERO" section. Must be called
 * from inside The Loop on single-case_study.php (uses get_the_ID()/
 * the_title() directly, same pattern as template-parts/work/work-card.php).
 *
 * DOCUMENTED DEVIATIONS (DEV-README.md, Task #14):
 *
 * 1. Breadcrumb terminal crumb. The hand-off hardcodes the literal
 *    placeholder "Case 01" (there's only ever one demo case study in
 *    the static prototype). A real site has many, so this uses the
 *    post's actual title instead — the only choice that makes sense
 *    once /work/ has more than one entry.
 *
 * 2. H1 line break. The hand-off's H1 has a manual mid-sentence <br>
 *    for a deliberate two-line layout ("Five logos, no system —<br>
 *    into one identity that fits."). Per the ACF field group's own
 *    design decision (acf-json/group_sbc2_case_study.json), the H1 is
 *    the post title with NO separate ACF field — duplicating the
 *    title into a second field just to carry a manual <br> isn't
 *    worth it, and `.cs-hero h1 { max-width: 22ch; }` (pages/
 *    _case-study.scss) already wraps long titles onto two lines on
 *    its own. Editors get core WP's plain-text title field; the
 *    layout still reads as two lines for titles of a similar length.
 *
 * 3. Cover image. Same Featured Image as the /work/ archive card
 *    thumbnail (functions.php's `sbc2-case-cover` image size) — see
 *    the ACF field group's `hero_cover_note` message field. Falls
 *    back to the shared image-placeholder icon if no Featured Image
 *    is set yet, matching template-parts/work/work-card.php's
 *    no-thumbnail handling.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow          = sbc2_field( 'hero_eyebrow', 'Brand · Strategy' );
$client_name      = sbc2_field( 'client_name', 'Northside Community Org' );
$client_subtitle  = sbc2_field( 'client_subtitle', 'Local nonprofit · Placeholder client' );
$client_avatar    = sbc2_field( 'client_avatar_initial', 'N' );
$has_cover        = has_post_thumbnail();
?>
<section class="page-hero cs-hero" style="padding-bottom:0;">
	<div class="wrap page-hero__inner">
		<?php
		get_template_part(
			'template-parts/breadcrumbs',
			null,
			array(
				'crumbs'  => array(
					array( 'label' => 'Home', 'url' => home_url( '/' ) ),
					array( 'label' => 'Work', 'url' => home_url( '/work/' ) ),
				),
				'current' => get_the_title(),
			)
		);
		?>
		<p class="eyebrow reveal"><?php echo esc_html( $eyebrow ); ?></p>
		<h1 class="display-xl reveal" data-delay="1"><?php the_title(); ?></h1>
		<div class="cs-hero__client reveal" data-delay="2">
			<span class="avatar" aria-hidden="true"><?php echo esc_html( $client_avatar ); ?></span>
			<div><b><?php echo esc_html( $client_name ); ?></b><span><?php echo esc_html( $client_subtitle ); ?></span></div>
		</div>
	</div>
	<div class="wrap cs-cover reveal<?php echo $has_cover ? '' : ' cs-cover--placeholder'; ?>" data-delay="2">
		<?php if ( $has_cover ) : ?>
			<?php the_post_thumbnail( 'sbc2-case-cover', array( 'alt' => the_title_attribute( array( 'echo' => false ) ) ) ); ?>
		<?php else : ?>
			<?php sbc2_icon( 'image-placeholder' ); ?>
		<?php endif; ?>
	</div>
</section>
