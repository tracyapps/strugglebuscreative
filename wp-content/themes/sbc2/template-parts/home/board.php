<?php
/**
 * Homepage — Departure Board (decorative scrolling marquee).
 *
 * Ported from index.html's <div class="board-band">. The static
 * prototype hardcodes each phrase twice back-to-back so the CSS
 * marquee animation loops seamlessly; this template does that
 * duplication automatically from a single ACF list so editors only
 * ever maintain one copy. Visual content is decorative (aria-hidden) —
 * but the container itself is a real overflow-x:auto scroll region,
 * click-and-drag scrubbable via sbc.js's initBoardScrub() (mouse) plus
 * native touch/trackpad scrolling, in addition to the animation, at
 * all times. When html[data-motion="off"], the SCSS only stops the
 * animation (see _home.scss's .board-band rules) — the row stays in
 * its normal single-line overflowing layout either way, no markup
 * change needed.
 */

defined( 'ABSPATH' ) || exit;

$items = sbc2_field(
	'board_items',
	array(
		array( 'phrase' => 'The rebrand we started last year' ),
		array( 'phrase' => 'A website nobody can update' ),
		array( 'phrase' => 'A checkout that skips the keyboard' ),
		array( 'phrase' => 'Five logos, no system' ),
		array( 'phrase' => '"What even is our brand?"' ),
		array( 'phrase' => 'A deck held together with tape' ),
	)
);

if ( empty( $items ) ) {
	return;
}
?>

<div class="board-band" aria-hidden="true">
	<div class="board-band__track">
		<?php
		// Render the list twice (seamless-loop requirement) without
		// asking an editor to maintain two copies in wp-admin.
		for ( $pass = 0; $pass < 2; $pass++ ) {
			foreach ( $items as $item ) {
				printf( '<span class="board-band__item">%s</span>', esc_html( $item['phrase'] ) );
			}
		}
		?>
	</div>
</div>
