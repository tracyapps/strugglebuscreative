<?php
/**
 * Case study detail — "Next route" link to the next case study
 * (.cs-next). Ported from case-study.html's <div class="cs-next">.
 *
 * Uses core WP's `get_adjacent_post()` rather than a custom ACF
 * "related case study" picker — it's automatically scoped to the
 * current post's post_type (case_study), so no extra wiring is needed
 * as more case studies get added (DEV-README.md, Task #9).
 *
 * DOCUMENTED DEVIATION: the hand-off's only demo instance links
 * case-study.html back to itself (there's nothing else to link to in a
 * static prototype). A real site has more than one case study, so this
 * chains to whichever one comes next by publish date and simply omits
 * the whole section when there isn't a next one yet, rather than
 * linking a post to itself.
 *
 * Must be called from inside The Loop (single-case_study.php).
 */

defined( 'ABSPATH' ) || exit;

$next = get_adjacent_post( false, '', false );

if ( ! $next ) {
	return;
}
?>
<section class="section-pad">
	<div class="wrap">
		<div class="cs-next">
			<div>
				<span class="mono-tag">Next route</span>
				<a href="<?php echo esc_url( get_permalink( $next ) ); ?>">
					<?php echo esc_html( get_the_title( $next ) ); ?>
					<?php sbc2_icon( 'arrow-right' ); ?>
				</a>
			</div>
		</div>
	</div>
</section>
