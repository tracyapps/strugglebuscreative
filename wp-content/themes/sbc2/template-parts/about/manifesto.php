<?php
/**
 * About — Manifesto, the signature word-reveal block (.manifesto).
 *
 * Ported from about.html's <section class="section-pad manifesto"
 * data-manifesto">. The word-by-word fade-in is runtime JS, not PHP:
 * a script finds [data-manifesto], wraps each word of .manifesto__words
 * in its own <span class="w">, and toggles a .is-in class on scroll
 * (design_handoff_wordpress_theme/README.md, "manifesto" section; see
 * DEV-README.md, Task #13 for the porting status of that script into
 * this theme's own JS pipeline). This template therefore prints plain
 * text inside .manifesto__words — NOT pre-split spans — so the markup
 * is correct today and simply lights up once Task #13 lands the script.
 *
 * The accent word lives in its own ACF field (manifesto_accent) rather
 * than being baked into manifesto_text, since it needs its own <em>
 * wrapper and a literal trailing period the hand-off always renders
 * right after it — splitting the field keeps both editable without an
 * editor needing to hand-type HTML.
 */

defined( 'ABSPATH' ) || exit;

$eyebrow = sbc2_field( 'manifesto_eyebrow', 'Our one promise' );
$text    = sbc2_field( 'manifesto_text', 'We bring structure to creative chaos — without sanding off the ' );
$accent  = sbc2_field( 'manifesto_accent', 'humanity' );
?>
<section class="section-pad manifesto" data-manifesto>
	<div class="wrap wrap--narrow">
		<p class="eyebrow"><?php echo esc_html( $eyebrow ); ?></p>
		<p class="manifesto__big"><span class="manifesto__words"><?php echo esc_html( $text ); ?></span><em><?php echo esc_html( $accent ); ?></em>.</p>
	</div>
</section>
