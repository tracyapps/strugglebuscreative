<?php
/**
 * Inline SVG icon helper.
 *
 * The design hand-off's icons aren't a font or a sprite an admin would
 * ever swap — they're hand-tuned inline SVGs (stroke-width, viewBox,
 * and currentColor all matter for the hover/tilt/theme-aware styling
 * already built in the SCSS). Rather than letting ACF repeater fields
 * store raw SVG/HTML markup (an accessibility + injection-safety risk,
 * and a guarantee that someone eventually pastes in a mismatched icon),
 * editable areas that need an icon expose an ACF `select` field of
 * named keys (see acf-json/*.json), and the template calls
 * sbc2_icon( $key ) to print the matching hand-copied markup below.
 *
 * Every icon here is decorative — aria-hidden="true" is baked into the
 * wrapper, matching how the static prototype marks every one of these
 * spans up. If a future icon is ever meaningful content rather than
 * decoration, give it its own accessible name at the call site instead
 * of changing this helper's contract.
 *
 * Source: design_handoff_wordpress_theme/site/index.html (+ the other
 * static pages for keys not on the homepage — services/seats/care/etc.
 * keys below are pre-registered ahead of need so Tasks #7/#10/#11 can
 * reuse this same helper instead of re-inventing icon handling).
 */

defined( 'ABSPATH' ) || exit;

function sbc2_icon( $key ) {
	$icons = array(

		// ---- Services teaser (svc-card__icon) ----
		'svc-brand'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5l2.4 5.2 5.6.6-4.2 3.8 1.2 5.6L12 20.7 6.9 17.7 8.1 12 3.9 8.3l5.6-.6z"/></svg>',
		'svc-web'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="2.5" y="4" width="19" height="14" rx="2"/><path d="M2.5 8h19M6 6.2h.01M8.5 6.2h.01M9 22h6M12 18v4"/></svg>',
		'svc-social' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M20 4H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h3v4l5-4h8a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2Z"/><path d="M7 9.5h10M7 13h6"/></svg>',

		// ---- Generic link/button arrow (svc-card__foot, CTAs) ----
		'arrow-right' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',

		// ---- Drivers teaser seats (.seat .ico) ----
		'seat-design' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5l2.4 5.2 5.6.6-4.2 3.8 1.2 5.6L12 20.7 6.9 17.7 8.1 12 3.9 8.3l5.6-.6z"/></svg>',
		'seat-dev'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M8 6 3 12l5 6M16 6l5 6-5 6"/></svg>',
		'seat-writer' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 5h16M4 10h16M4 15h10"/></svg>',

		// ---- Care / promise grid (.care-card .ico) ----
		'care-strategy' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="m15.5 8.5-2 5-5 2 2-5z"/></svg>',
		'care-jargon'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M3 11l18-7-7 18-2.5-7.5z"/></svg>',
		'care-drive'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3 2 8l10 5 10-5-10-5Z"/><path d="M6 10.5V15c0 1.7 2.7 3 6 3s6-1.3 6-3v-4.5"/></svg>',

		// ---- Contact section ----
		'envelope' => '<svg viewBox="0 0 24 24" fill="none" stroke="var(--sbc-ink)" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4zM4 7l8 6 8-6"/></svg>',
		'send'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 2 11 13M22 2l-7 20-4-9-9-4z"/></svg>',
		'check'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',

		// ---- "The Route" decorative bus glyph (route__bus-glyph) ----
		'route-bus-glyph' => '<svg viewBox="0 0 10.856 12.635" fill="none"><path fill="currentColor" d="M 9.842 0 L 1.01 0 C 0.452 0 0 0.452 0 1.01 L 0 10.048 C 0 10.505 0.307 10.888 0.726 11.012 L 0.726 11.625 C 0.726 12.184 1.177 12.635 1.736 12.635 L 2.62 12.635 C 3.178 12.635 3.629 12.182 3.629 11.625 L 3.629 11.058 L 7.226 11.058 L 7.226 11.625 C 7.226 12.184 7.678 12.635 8.236 12.635 L 9.12 12.635 C 9.678 12.635 10.13 12.182 10.13 11.625 L 10.13 11.012 C 10.549 10.888 10.856 10.507 10.856 10.048 L 10.852 1.01 C 10.852 0.452 10.4 0 9.842 0 Z M 2.555 8.912 C 1.894 8.912 1.357 8.375 1.357 7.714 C 1.357 7.053 1.894 6.516 2.555 6.516 C 3.216 6.516 3.753 7.053 3.753 7.714 C 3.753 8.375 3.218 8.912 2.555 8.912 Z M 8.297 8.912 C 7.636 8.912 7.099 8.375 7.099 7.714 C 7.099 7.053 7.636 6.516 8.297 6.516 C 8.958 6.516 9.495 7.053 9.495 7.714 C 9.495 8.375 8.958 8.912 8.297 8.912 Z M 9.528 5.529 L 1.324 5.529 L 1.324 1.36 L 9.526 1.36 L 9.528 5.529 Z"/></svg>',

		// ---- Hero decorative mini-bus (hero__bus) ----
		'hero-bus' => '<svg viewBox="0 0 59.5 27" fill="none"><rect width="54" height="20" rx="5" ry="5" fill="currentColor"/><path d="M50.9,6.9l8.3,2.4c.9.1,1.7.8,1.9,1.6l.3,1.7v6c0,1.1-1.4,2-3,2h-7.6V6.9Z" fill="currentColor"/><rect x="5" y="4" width="9" height="7" rx="1.5" ry="1.5" fill="var(--sbc-blue)"/><rect x="17" y="4" width="9" height="7" rx="1.5" ry="1.5" fill="var(--sbc-blue)"/><rect x="29" y="4" width="9" height="7" rx="1.5" ry="1.5" fill="var(--sbc-blue)"/><rect x="41" y="4" width="9" height="7" rx="1.5" ry="1.5" fill="var(--sbc-blue)"/><circle cx="21" cy="21.5" r="5.5" fill="var(--sbc-ink)"/><circle cx="21" cy="21.5" r="2.2" fill="currentColor"/><circle cx="47.8" cy="21.5" r="5.5" fill="var(--sbc-ink)"/><circle cx="47.8" cy="21.5" r="2.2" fill="currentColor"/></svg>',

		// ---- Hero title underline squiggle (.ulroute, inline in the <em>) ----
		'hero-underline' => '<svg class="ulroute" viewBox="0 0 300 7" preserveAspectRatio="none" aria-hidden="true"><path d="M2 5 Q 75 1 150 4 T 298 3" fill="none" stroke="currentColor" stroke-width="4" stroke-linecap="round"/></svg>',

		// ---- Generic accordion toggle (.svc-line__toggle, .faq__q .ic) ----
		// Same plus glyph for both of Services' accordions — CSS rotates it
		// to an "x" on the open state (see components/_accordion.scss and
		// pages/_services.scss), so one icon key covers both.
		'plus' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M12 5v14M5 12h14"/></svg>',

		// ---- Services — Flagship strategy band (.flagship__list .ico) ----
		// Row 1 reuses care-strategy and row 4 reuses care-drive (identical
		// markup in the hand-off); only these two are genuinely new.
		'flagship-channels' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 12h4l3 8 4-16 3 8h4"/></svg>',
		'flagship-roadmap'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v12H4zM4 20h16"/><path d="M8 9l3 3 5-5"/></svg>',

		// ---- Work archive card (.work-card__media, no-thumbnail state) ----
		// New for Task #8 — not in the static hand-off (which always shows
		// an <image-slot> placeholder graphic, never an empty state). Used
		// by template-parts/work/work-card.php whenever a case study has
		// no featured image set, so the card still reads as a deliberate
		// "no image yet" state rather than a broken one.
		'image-placeholder' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="16" rx="2"/><circle cx="8.5" cy="9.5" r="1.5"/><path d="M21 15l-5-5-4 4-3-3-5 5"/></svg>',

		// ---- Work archive empty state (.work-empty .ico) ----
		// Verbatim from work.html line 162 — used by both the
		// JS-driven "no results for this filter" state and the
		// no-posts-at-all fallback in archive-case_study.php.
		'search' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>',

		// ---- About — "How we work" value list (.value-list .v .ico) ----
		// Ported from about.html (verbatim, line-by-line transcription).
		// Only the first of the three value-list icons (the bar-chart
		// glyph) is byte-identical to a key already registered above
		// ('flagship-channels') and is reused as-is at the call site. The
		// other two looked like near-duplicates of existing keys but
		// aren't quite — the people/crew glyph (head-and-shoulders pair)
		// is a 3-path variant of a common icon shape, and the
		// star/sparkle glyph differs from 'svc-brand' by exactly one
		// coordinate (`L12 17.7` here vs. `L12 20.7` there) — so both are
		// registered as their own keys to stay byte-exact to the hand-off
		// rather than reusing a visually-similar-but-not-identical icon.
		'about-crew'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/></svg>',
		'about-spark' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2.5l2.4 5.2 5.6.6-4.2 3.8 1.2 5.6L12 17.7 6.9 17.7 8.1 12 3.9 8.3l5.6-.6z"/></svg>',

		// ---- Drive — "Why this bus" perks grid (.perk .ico) ----
		// Ported verbatim from call-for-drivers.html. drive-crew looks like
		// about-crew at a glance but isn't byte-identical (it has an extra
		// "M16 3.13a4 4 0 0 1 0 7.75" path the about-page version lacks),
		// so — same rule as about-crew/about-spark above — it gets its own
		// key rather than reusing a near-duplicate.
		'drive-leads' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>',
		'drive-fit'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4M12 18v4M2 12h4M18 12h4"/><circle cx="12" cy="12" r="4"/></svg>',
		'drive-rates' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 1v22M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>',
		'drive-crew'  => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/></svg>',

		// ---- Drive — open seats board (.seat-row__meta .ico) ----
		// Each seat row carries exactly these two meta icons regardless of
		// its own label text (the visible "Remote"/"Project"/"Contract"/
		// "Ride-along" wording is data, not the icon) — confirmed by
		// diffing all six rows in the hand-off, which all reuse the same
		// two SVGs. seat-row__go's arrow is byte-identical to the existing
		// 'arrow-right' key, so it's reused rather than re-registered.
		'seat-remote' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><path d="M2 12h20M12 2a15 15 0 0 1 0 20M12 2a15 15 0 0 0 0 20"/></svg>',
		'seat-time'   => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>',

		// ---- Drive — apply section value-list checkmark (.v .ico) ----
		// Same checkmark path as the existing 'check' key, but the
		// hand-off draws this one at stroke-width 2, not 2.2 — a
		// near-duplicate-but-not-identical case, so it gets its own key
		// rather than reusing 'check' (same rule as about-crew/drive-crew
		// above).
		'apply-check' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6 9 17l-5-5"/></svg>',

		// ---- Hero board controls — motion pause/play toggle ----
		// New, not in the static hand-off (whose only motion control is
		// the dev-only tweaks.js panel). Same icon-swap contract as
		// .theme-toggle's sun/moon pair: both SVGs always render, CSS
		// shows/hides one off [data-motion="off"] on <html> (see
		// _home.scss). Standard two-bar pause / right-pointing play
		// triangle glyphs, filled (not stroked) to read clearly at the
		// small .icon-btn size.
		'pause' => '<svg class="ic-pause" viewBox="0 0 24 24" fill="currentColor"><rect x="6" y="4" width="4" height="16" rx="1"/><rect x="14" y="4" width="4" height="16" rx="1"/></svg>',
		'play'  => '<svg class="ic-play" viewBox="0 0 24 24" fill="currentColor"><path d="M7 4.5v15a1 1 0 0 0 1.52.85l11-7.5a1 1 0 0 0 0-1.7l-11-7.5A1 1 0 0 0 7 4.5Z"/></svg>',
	);

	if ( ! isset( $icons[ $key ] ) ) {
		return;
	}

	// hero-underline already carries its own aria-hidden (it sits inline
	// mid-sentence, not in a dedicated decorative wrapper span) — every
	// other key is meant to be dropped inside a wrapper that's already
	// aria-hidden, so only echo the bare <svg> for it; everything else
	// also gets aria-hidden="true" added defensively in case a future
	// call site forgets the wrapper.
	if ( 'hero-underline' === $key ) {
		echo $icons[ $key ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, developer-authored markup, not user input.
		return;
	}

	echo str_replace( '<svg ', '<svg aria-hidden="true" ', $icons[ $key ] ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static, developer-authored markup, not user input.
}

/**
 * Echo-safe wrapper for use directly inside an aria-hidden span, e.g.
 * <span class="ico" aria-hidden="true"><?php sbc2_icon( 'care-drive' ); ?></span>
 * Kept as a thin function (not a class) on purpose — this isn't meant
 * to grow into an icon system, just a safe stand-in for raw SVG in ACF.
 */
