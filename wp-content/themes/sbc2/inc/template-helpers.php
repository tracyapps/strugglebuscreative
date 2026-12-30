<?php
/**
 * Small template helpers shared across template-parts.
 */

defined( 'ABSPATH' ) || exit;

/**
 * get_field() with a fallback for empty/unset values.
 *
 * Every homepage ACF field ships a `default_value` in acf-json so a
 * brand-new Page assigned as the front page already looks right in the
 * field editor — but ACF's default_value only pre-fills the *edit*
 * screen; get_field() on the front end still returns '' / false until
 * someone actually saves the field once. This helper keeps the front
 * end matching the design hand-off exactly in that gap (theme just
 * activated, no content entered yet — see the "activate on Local to
 * test" goal), while still preferring whatever an editor enters.
 *
 * @param string $selector ACF field name.
 * @param mixed  $default  Value to use if the field is empty/unset.
 * @param mixed  $post_id  Optional post ID, passed through to get_field().
 * @return mixed
 */
function sbc2_field( $selector, $default = '', $post_id = false ) {
	if ( ! function_exists( 'get_field' ) ) {
		return $default;
	}
	$value = get_field( $selector, $post_id );
	if ( '' === $value || false === $value || null === $value || array() === $value ) {
		return $default;
	}
	return $value;
}

/** Resolve the original saved prototype defaults without rewriting custom copy or the database. */
function sbc2_home_defaults( $value, $post_id, $field ) {
	if ( 0 !== strpos( $field['key'], 'field_sbc2home_' ) ) {
		return $value;
	}
	static $prototype = array(
		'hero_board_note' => "Small teams & solo founders welcome",
		'hero_title_line1' => "Is your strategy",
		'hero_title_line2' => "stuck on the",
		'hero_title_emphasis' => "struggle bus",
		'hero_title_suffix' => "?",
		'hero_lede' => "You're not broken, and you're not behind. Tell us your struggles — the half-finished rebrand, the site nobody updates, the socials that stress you out — and we'll map the route out together.",
		'hero_cta_primary_label' => "Tell us your struggles",
		'hero_cta_secondary_label' => "See how we drive",
		'services_lede' => "Pick a lane or ride along for the whole trip. Strategy comes standard on every route.",
		'route_lede' => "Most studios skip straight to “making things.” We spend the early miles finding the right problem to solve — then we ride shotgun the whole way, and teach you to drive before we wave goodbye.",
		'contact_heading_line1' => "Tell us your struggles.",
		'contact_heading_line2' => "We'll get through it together.",
		'contact_lede' => "No pitch trap, no obligation. Tell us what's stuck and we'll write back with where we'd start — usually within two working days.",
	);
	$name = $field['name'];
	return isset( $prototype[ $name ], $field['default_value'] ) && $prototype[ $name ] === $value
		? $field['default_value'] : $value;
}
add_filter( 'acf/load_value', 'sbc2_home_defaults', 15, 3 );
