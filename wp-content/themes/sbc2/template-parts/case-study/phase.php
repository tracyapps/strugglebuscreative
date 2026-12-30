<?php
/**
 * Case study detail — one stop in the phases stepper (.cs-phase).
 *
 * Ported from case-study.html's .cs-phases > .cs-phase rows. Always
 * renders the rail/dot/connecting-line markup unconditionally — there's
 * no need for an `is_last` flag to omit .cs-phase__ln on the final row:
 * `.cs-phase:last-child .cs-phase__ln { display: none; }`
 * (pages/_case-study.scss) already does that purely in CSS, the same
 * way the hand-off's own static markup happens to (coincidentally) omit
 * the element on its last row — this template part doesn't need to know
 * which row is last to get the same result.
 *
 * Usage (called in a loop from template-parts/case-study/body.php):
 *   get_template_part( 'template-parts/case-study/phase', null, array(
 *       'step_label' => 'Stop 01 · All aboard',
 *       'title'      => 'Kickoff & audit',
 *       'body'       => '...',
 *   ) );
 */

defined( 'ABSPATH' ) || exit;

$step_label = isset( $args['step_label'] ) ? $args['step_label'] : '';
$title      = isset( $args['title'] ) ? $args['title'] : '';
$body       = isset( $args['body'] ) ? $args['body'] : '';
?>
<div class="cs-phase">
	<div class="cs-phase__rail">
		<span class="cs-phase__dot" aria-hidden="true"></span>
		<span class="cs-phase__ln" aria-hidden="true"></span>
	</div>
	<div>
		<?php if ( $step_label ) : ?><p class="cs-phase__step"><?php echo esc_html( $step_label ); ?></p><?php endif; ?>
		<?php if ( $title ) : ?><h4><?php echo esc_html( $title ); ?></h4><?php endif; ?>
		<?php if ( $body ) : ?><p><?php echo esc_html( $body ); ?></p><?php endif; ?>
	</div>
</div>
