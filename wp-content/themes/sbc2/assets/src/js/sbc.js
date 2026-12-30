/**
 * sbc2 — sitewide interaction layer (sbc.js)
 *
 * First file in the gulpfile's concat order (sbc.js + pages.js + forms.js
 * -> assets/dist/js/scripts.js). Sets up the globals/utilities the other
 * two files lean on (window.SBC.motionOff) plus every interaction that
 * runs on every template: theme toggle, header scroll state, mobile
 * menu, the generic .reveal/.stop scroll-reveal system, magnetic
 * buttons, the one tilt card, and the homepage "Route" scrolling-bus
 * section.
 *
 * Every DOM contract below (attribute names + values, not just classes)
 * was confirmed against the real rendered markup/SCSS rather than
 * assumed from the design hand-off's reference scripts — see the
 * individual function docblocks for the specific file each contract
 * was checked against. Notably:
 *   - data-scrolled, data-open, data-done, --progress, --bus-y, --mx,
 *     --my are all attribute/custom-property driven, not classes.
 *   - aria-current="true" (a plain ARIA boolean) on route legend
 *     buttons is a different contract than the page-level nav's
 *     aria-current="page" (that one is server-side, see functions.php
 *     sbc2_nav_menu_aria_current() — not this file's job).
 *
 * Known limitation (flag for DEV-README.md, Task #14): if a visitor has
 * JavaScript disabled entirely, .reveal/.stop content has no JS to add
 * body.is-ready/.is-in and stays at the SCSS's opacity:0 resting state
 * forever. A <noscript> stylesheet override in header.php's <head>
 * would close this gap; not added here since header.php's markup is
 * locked for this task and the fix belongs there, not in this file.
 */
( function () {
	'use strict';

	/* ------------------------------------------------------------------
	 * Motion helper
	 *
	 * Mirrors assets/src/scss/settings/_motion.scss's --motion /
	 * [data-motion="off"] contract so JS-driven animation (rAF loops,
	 * IntersectionObservers) respects the same "off" switch the CSS
	 * does, instead of inventing a separate one. data-motion="off" is
	 * only ever set by the (dev-only, never-enqueued — see functions.php
	 * deviation #4) Tweaks panel, so in production this resolves purely
	 * from prefers-reduced-motion.
	 * ---------------------------------------------------------------- */
	function motionOff() {
		return (
			document.documentElement.getAttribute( 'data-motion' ) === 'off' ||
			window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches
		);
	}

	/* ------------------------------------------------------------------
	 * body.is-ready / body.anim-done
	 *
	 * Confirmed against assets/src/scss/components/_reveal.scss:
	 * .is-ready unlocks the .reveal/.stop transition (it's how a page
	 * never "flashes" already-visible content before JS has had a
	 * chance to register the starting state), and body.anim-done is the
	 * project's documented fail-safe ("never ship a page that depends on
	 * JS to become readable") — it force-shows every .reveal/.stop/
	 * .hero__title line instantly. See the init()/catch block at the
	 * bottom of this file for the runtime-error fail-safe path.
	 * ---------------------------------------------------------------- */
	function initBodyState() {
		window.requestAnimationFrame( function () {
			document.body.classList.add( 'is-ready' );
		} );

		if ( motionOff() ) {
			document.body.classList.add( 'anim-done' );
		}
	}

	/* ------------------------------------------------------------------
	 * Theme toggle
	 *
	 * Contract confirmed against header.php: the inline <head> bootstrap
	 * script reads/writes localStorage key "sbc-theme" ('dark'|'light')
	 * and sets data-theme on <html> pre-paint. This function only needs
	 * to re-sync on click + live prefers-color-scheme changes — the
	 * sun/moon swap itself is pure CSS off [data-theme="dark"]
	 * (_header.scss), nothing to do here for that part.
	 * ---------------------------------------------------------------- */
	function initThemeToggle() {
		var btn = document.querySelector( '[data-theme-toggle]' );
		if ( !btn ) {
			return;
		}

		var root = document.documentElement;
		var STORAGE_KEY = 'sbc-theme';

		// DEVIATION (flag for DEV-README.md): the static markup ships one
		// generic aria-label ("Switch theme"). Swapping in the
		// *destination* state on every click/sync is a small a11y
		// upgrade — screen reader users hear what the button will do,
		// not just that it toggles something.
		function label( theme ) {
			return theme === 'dark' ? 'Switch to light theme' : 'Switch to dark theme';
		}

		function readStored() {
			try {
				return localStorage.getItem( STORAGE_KEY );
			} catch ( e ) {
				return null;
			}
		}

		btn.setAttribute( 'aria-label', label( root.getAttribute( 'data-theme' ) || 'light' ) );

		btn.addEventListener( 'click', function () {
			var next = root.getAttribute( 'data-theme' ) === 'dark' ? 'light' : 'dark';
			root.setAttribute( 'data-theme', next );
			try {
				localStorage.setItem( STORAGE_KEY, next );
			} catch ( e ) {
				// Private mode / storage disabled — theme just won't persist.
			}
			btn.setAttribute( 'aria-label', label( next ) );
		} );

		// Live-follow the OS theme only while the visitor hasn't made an
		// explicit choice of their own.
		var media = window.matchMedia( '(prefers-color-scheme: dark)' );
		function onSchemeChange( e ) {
			if ( readStored() ) {
				return;
			}
			var next = e.matches ? 'dark' : 'light';
			root.setAttribute( 'data-theme', next );
			btn.setAttribute( 'aria-label', label( next ) );
		}
		if ( media.addEventListener ) {
			media.addEventListener( 'change', onSchemeChange );
		} else if ( media.addListener ) {
			media.addListener( onSchemeChange ); // older Safari
		}
	}

	/* ------------------------------------------------------------------
	 * Accent-color switcher (.board-controls__swatches, hero.php)
	 *
	 * Production, binary-state cousin of the dev-only theme/tweaks.js
	 * panel's applyAccent(): same four accent keys and the same
	 * --route-accent / --route-accent-press custom-property contract
	 * (settings/_motion.scss, consumed sitewide — see DEV-README.md),
	 * just persisted under this theme's own localStorage key rather than
	 * tweaks.js's in-memory state object (which also carries a
	 * postMessage/editor-mode protocol that has no place in production).
	 * Each swatch button already carries its own color + press hex as
	 * data attributes (rendered by hero.php), so this never duplicates
	 * the ACCENTS map in JS — it just reads what the markup gives it.
	 * ---------------------------------------------------------------- */
	function initAccentSwitcher() {
		var group = document.querySelector( '[data-accent-switcher]' );
		if ( !group ) {
			return;
		}

		var root = document.documentElement;
		var STORAGE_KEY = 'sbc-accent';
		var swatches = Array.prototype.slice.call( group.querySelectorAll( '[data-accent]' ) );

		function apply( btn, persist ) {
			if ( !btn ) {
				return;
			}
			root.setAttribute( 'data-accent-choice', btn.getAttribute( 'data-accent' ) );
			root.style.setProperty( '--route-accent', btn.getAttribute( 'data-accent-color' ) );
			root.style.setProperty( '--route-accent-press', btn.getAttribute( 'data-accent-press' ) );
			swatches.forEach( function ( s ) {
				s.setAttribute( 'aria-pressed', s === btn ? 'true' : 'false' );
			} );
			if ( persist ) {
				try {
					localStorage.setItem( STORAGE_KEY, btn.getAttribute( 'data-accent' ) );
				} catch ( e ) {
					// Private mode / storage disabled — choice just won't persist.
				}
			}
		}

		try {
			var stored = localStorage.getItem( STORAGE_KEY );
			if ( stored ) {
				apply( group.querySelector( '[data-accent="' + stored + '"]' ), false );
			}
		} catch ( e ) {
			// Storage unavailable — falls through to the yellow default
			// already rendered server-side (hero.php) and set sitewide in
			// settings/_motion.scss's :root.
		}

		swatches.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				apply( btn, true );
			} );
		} );
	}

	/* ------------------------------------------------------------------
	 * Motion pause/play toggle (.motion-toggle, hero.php)
	 *
	 * Deliberately binary (play/pause) — simpler than dev-only
	 * theme/tweaks.js's 3-state (full/calm/off) applyMotion(). Sets the
	 * exact same data-motion="off" attribute on <html> that
	 * settings/_motion.scss's --motion custom property and every
	 * html[data-motion="off"] hard-stop rule already key off of, so this
	 * button's only job is flipping that one attribute (+ persisting the
	 * choice) — every existing CSS consumer responds immediately with no
	 * extra wiring needed here. Known limitation, not fixed by this
	 * function: the handful of JS-driven effects that call motionOff()
	 * once at their own init() (magnetic button, tilt card, route bus,
	 * count-up, manifesto reveal — see each function's own call site
	 * below/in pages.js) decide their behavior at page load only and
	 * won't retroactively start/stop mid-session; see DEV-README.md.
	 * ---------------------------------------------------------------- */
	function initMotionToggle() {
		var btn = document.querySelector( '[data-motion-toggle]' );
		if ( !btn ) {
			return;
		}

		var root = document.documentElement;
		var STORAGE_KEY = 'sbc-motion';

		// Same destination-state-label convention as initThemeToggle()'s
		// label() — describe what the click will do, not the current state.
		function label( paused ) {
			return paused ? 'Resume site animations' : 'Pause site animations';
		}

		function sync() {
			btn.setAttribute( 'aria-label', label( motionOff() ) );
		}

		// prefers-reduced-motion is already honoured with zero JS, purely
		// via _motion.scss's media query. This only needs to re-apply an
		// explicit, persisted *user* choice on load — same readStored()
		// shape as initThemeToggle() — and otherwise leave the system
		// preference alone.
		try {
			var stored = localStorage.getItem( STORAGE_KEY );
			if ( 'off' === stored ) {
				root.setAttribute( 'data-motion', 'off' );
			} else if ( 'on' === stored ) {
				root.removeAttribute( 'data-motion' );
			}
		} catch ( e ) {
			// Storage unavailable — falls through to the system preference.
		}
		sync();

		btn.addEventListener( 'click', function () {
			if ( motionOff() ) {
				root.removeAttribute( 'data-motion' );
			} else {
				root.setAttribute( 'data-motion', 'off' );
			}
			try {
				localStorage.setItem( STORAGE_KEY, motionOff() ? 'off' : 'on' );
			} catch ( e ) {
				// Private mode / storage disabled — choice just won't persist.
			}
			sync();
		} );
	}

	/* ------------------------------------------------------------------
	 * Departure board (.board-band, template-parts/home/board.php) —
	 * click-and-drag horizontal scrub
	 *
	 * .board-band switched from overflow:hidden to overflow-x:auto
	 * (_home.scss) so the row is natively scrollable — touchscreens and
	 * trackpads already get that for free. The one input mode a plain
	 * overflow:auto container doesn't support is a mouse click-and-drag,
	 * so that's the only thing this function adds. Guarded to
	 * e.pointerType === 'mouse' on purpose: touch/pen already scroll the
	 * element natively via the browser's own gesture handling, and
	 * letting this handler also fire for them would just double up two
	 * different drag implementations fighting over the same scrollLeft.
	 *
	 * Adds/removes .is-scrubbing, which _home.scss pairs with the
	 * pre-existing :hover rule to pause the marquee animation while a
	 * visitor is actively dragging — same idea as the hover-pause, just
	 * extended to the one interaction (touch/pen drag) that never
	 * triggers :hover at all.
	 * ---------------------------------------------------------------- */
	function initBoardScrub() {
		var band = document.querySelector( '.board-band' );
		if ( !band ) {
			return;
		}

		var dragging = false;
		var startX = 0;
		var startScroll = 0;

		band.addEventListener( 'pointerdown', function ( e ) {
			if ( e.pointerType !== 'mouse' ) {
				return;
			}
			dragging = true;
			startX = e.clientX;
			startScroll = band.scrollLeft;
			band.classList.add( 'is-scrubbing' );
			try {
				band.setPointerCapture( e.pointerId );
			} catch ( err ) {
				// Pointer capture isn't essential — drag still works via
				// the move/up listeners below without it.
			}
		} );

		band.addEventListener( 'pointermove', function ( e ) {
			if ( !dragging ) {
				return;
			}
			band.scrollLeft = startScroll - ( e.clientX - startX );
		} );

		function release( e ) {
			if ( !dragging ) {
				return;
			}
			dragging = false;
			band.classList.remove( 'is-scrubbing' );
			try {
				band.releasePointerCapture( e.pointerId );
			} catch ( err ) {
				// Already released by the browser — fine either way.
			}
		}

		band.addEventListener( 'pointerup', release );
		band.addEventListener( 'pointercancel', release );
	}

	/* ------------------------------------------------------------------
	 * Header scroll state
	 *
	 * Contract confirmed against _header.scss:
	 * .site-header[data-scrolled="true"] { border-bottom-color: ... }
	 * ---------------------------------------------------------------- */
	function initHeaderScroll() {
		var header = document.querySelector( '.site-header' );
		if ( !header ) {
			return;
		}

		var ticking = false;
		function update() {
			header.setAttribute( 'data-scrolled', window.scrollY > 8 ? 'true' : 'false' );
			ticking = false;
		}
		update();

		window.addEventListener(
			'scroll',
			function () {
				if ( ticking ) {
					return;
				}
				ticking = true;
				window.requestAnimationFrame( update );
			},
			{ passive: true }
		);
	}

	/* ------------------------------------------------------------------
	 * Mobile menu
	 *
	 * Contract confirmed against header.php + _header.scss:
	 * [data-menu-toggle] button (aria-expanded/aria-controls="mobile-menu")
	 * and #mobile-menu[data-open="true"]. Closes on Escape or a click on
	 * any in-menu link, restoring focus to the toggle in both cases.
	 *
	 * Accessibility note (Task #14 a11y pass): the panel itself has no
	 * role="dialog"/aria-modal — it's a fixed-position disclosure under
	 * the header (see _header.scss's `.mobile-menu { position: fixed;
	 * inset: 64px 0 auto 0; }`), not a full-screen modal, so a hard focus
	 * trap isn't strictly required by WCAG. This implementation still
	 * adds the two practical wins that cost nothing extra: focus moves
	 * to the first link on open (so keyboard/AT users land inside the
	 * now-visible content instead of past it), and Tab/Shift+Tab cycle
	 * within the menu's links while it's open rather than tabbing into
	 * page content that may sit visually underneath the open panel.
	 * ---------------------------------------------------------------- */
	function initMobileMenu() {
		var toggle = document.querySelector( '[data-menu-toggle]' );
		var menu = document.getElementById( 'mobile-menu' );
		if ( !toggle || !menu ) {
			return;
		}

		function getLinks() {
			return Array.prototype.slice.call( menu.querySelectorAll( 'a' ) );
		}

		function setOpen( open ) {
			menu.setAttribute( 'data-open', open ? 'true' : 'false' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
			toggle.setAttribute( 'aria-label', open ? 'Close menu' : 'Open menu' );
			// Scroll-lock behind the open drawer. Pure JS, no CSS
			// contract required — reversible inline style only.
			document.documentElement.style.overflow = open ? 'hidden' : '';

			if ( open ) {
				var links = getLinks();
				if ( links.length ) {
					links[ 0 ].focus();
				}
			}
		}
		setOpen( false );

		toggle.addEventListener( 'click', function () {
			setOpen( toggle.getAttribute( 'aria-expanded' ) !== 'true' );
		} );

		menu.addEventListener( 'click', function ( e ) {
			if ( e.target.closest( 'a' ) ) {
				setOpen( false );
			}
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( toggle.getAttribute( 'aria-expanded' ) !== 'true' ) {
				return;
			}

			if ( e.key === 'Escape' ) {
				setOpen( false );
				toggle.focus();
				return;
			}

			if ( e.key === 'Tab' ) {
				var links = getLinks();
				if ( !links.length ) {
					return;
				}
				var first = links[ 0 ];
				var last = links[ links.length - 1 ];

				if ( e.shiftKey && document.activeElement === first ) {
					e.preventDefault();
					last.focus();
				} else if ( !e.shiftKey && document.activeElement === last ) {
					e.preventDefault();
					first.focus();
				}
			}
		} );
	}

	/* ------------------------------------------------------------------
	 * .reveal / .stop scroll reveal
	 *
	 * Contract confirmed against assets/src/scss/components/_reveal.scss
	 * in full: body.is-ready gates the transition, .is-in triggers it,
	 * [data-motion="off"] (handled by initBodyState's anim-done class +
	 * the CSS itself) shows everything instantly. .stop shares the same
	 * is-ready gating per _home.scss's ".is-ready .stop { transition: }"
	 * rule, so both selector sets are observed together here.
	 * ---------------------------------------------------------------- */
	function initReveal() {
		var targets = document.querySelectorAll( '.reveal, .stop' );
		if ( !targets.length ) {
			return;
		}

		if ( motionOff() || !( 'IntersectionObserver' in window ) ) {
			// Reduced motion: CSS already shows everything via
			// [data-motion="off"]. No IntersectionObserver support: snap
			// .is-in on immediately rather than leaving content invisible
			// forever in an old browser.
			targets.forEach( function ( el ) {
				el.classList.add( 'is-in' );
			} );
			return;
		}

		var observer = new IntersectionObserver(
			function ( entries, obs ) {
				entries.forEach( function ( entry ) {
					if ( !entry.isIntersecting ) {
						return;
					}
					entry.target.classList.add( 'is-in' );
					obs.unobserve( entry.target );
				} );
			},
			{ rootMargin: '0px 0px -12% 0px', threshold: 0.15 }
		);

		targets.forEach( function ( el ) {
			observer.observe( el );
		} );
	}

	/* ------------------------------------------------------------------
	 * [data-magnetic] buttons
	 *
	 * Used on header.php's nav CTA, cta-band.php's primary button, and
	 * home/hero.php's primary CTA — confirmed via grep across all three.
	 * ---------------------------------------------------------------- */
	function initMagnetic() {
		var wraps = document.querySelectorAll( '[data-magnetic]' );
		if ( !wraps.length || motionOff() ) {
			return;
		}

		wraps.forEach( function ( wrap ) {
			var inner = wrap.querySelector( 'a, button' );
			if ( !inner ) {
				return;
			}
			var strength = 0.32;

			wrap.addEventListener( 'mousemove', function ( e ) {
				var rect = wrap.getBoundingClientRect();
				var x = e.clientX - ( rect.left + rect.width / 2 );
				var y = e.clientY - ( rect.top + rect.height / 2 );
				inner.style.transform = 'translate(' + ( x * strength ).toFixed( 2 ) + 'px, ' + ( y * strength ).toFixed( 2 ) + 'px)';
			} );

			wrap.addEventListener( 'mouseleave', function () {
				inner.style.transform = '';
			} );
		} );
	}

	/* ------------------------------------------------------------------
	 * [data-tilt] cards
	 *
	 * Confirmed exactly one usage theme-wide: template-parts/home/
	 * services.php's .svc-card. Sets --mx/--my (used by the card's own
	 * sheen/glow styling) plus a perspective transform.
	 * ---------------------------------------------------------------- */
	function initTilt() {
		var cards = document.querySelectorAll( '[data-tilt]' );
		if ( !cards.length || motionOff() ) {
			return;
		}

		cards.forEach( function ( card ) {
			card.addEventListener( 'mousemove', function ( e ) {
				var rect = card.getBoundingClientRect();
				var px = ( e.clientX - rect.left ) / rect.width;
				var py = ( e.clientY - rect.top ) / rect.height;
				var rx = ( 0.5 - py ) * 10;
				var ry = ( px - 0.5 ) * 12;

				card.style.setProperty( '--mx', ( px * 100 ).toFixed( 2 ) + '%' );
				card.style.setProperty( '--my', ( py * 100 ).toFixed( 2 ) + '%' );
				card.style.transform =
					'perspective(900px) rotateX(' + rx.toFixed( 2 ) + 'deg) rotateY(' + ry.toFixed( 2 ) + 'deg) translateY(-4px)';
			} );

			card.addEventListener( 'mouseleave', function () {
				card.style.transform = '';
				card.style.removeProperty( '--mx' );
				card.style.removeProperty( '--my' );
			} );
		} );
	}

	/* ------------------------------------------------------------------
	 * [data-route] — "The Route" scrolling-bus section
	 *
	 * Contract confirmed against template-parts/home/route.php (full
	 * read) + assets/src/scss/pages/_home.scss (grepped in full):
	 *   - .route__legend buttons and .route__stops .stop items are
	 *     index-matched, NOT id/href-matched (explicit docblock warning
	 *     in route.php — do not split into two separate loops).
	 *   - .route__nodes ships empty server-side on purpose; one
	 *     .route__node span per stop is built here at runtime.
	 *   - --progress (0–100%) drives .route__line-fill's height,
	 *     --bus-y (px) drives .route__bus's transform, both inherited
	 *     down from this custom-property set on the section itself.
	 *   - .route__node[data-done="true"] and
	 *     .route__legend button[aria-current="true"] are attribute
	 *     selectors (the legend's aria-current is the ARIA-boolean
	 *     "true" string, not "page" — that's the separate nav contract
	 *     in functions.php).
	 *   - .route__grid's own height equals .route__stops' height (the
	 *     sticky rail column stretches to match via CSS Grid's default
	 *     stretch behaviour), so (gridHeight - innerHeight) is the
	 *     correct total scroll distance for the sticky effect.
	 *
	 * Node placement + active-stop math (fixed after real copy went in):
	 * layoutNodes() used to place node i at a flat (i / last) * 100% down
	 * the rail, and update() picked the active stop the same way —
	 * Math.round(progress * last) — both implicitly assuming every stop
	 * occupies an equal slice of the rail's height. That was never
	 * actually true even with placeholder copy (.route__stops has its
	 * own `padding-block: 30vh` plus a `gap` between stops — see
	 * _home.scss — so node 0 was never really at the very top to begin
	 * with), it just wasn't visible until real copy made each stop a
	 * different height. Both functions now measure each .stop's actual
	 * rendered position (getBoundingClientRect(), relative to .route__grid)
	 * instead of assuming a uniform fraction, so the dots line up with
	 * where their stop really sits and the highlighted/"done" stop
	 * matches what's actually in view, no matter how uneven the stops'
	 * heights are.
	 * ---------------------------------------------------------------- */
	function initRoute() {
		var section = document.querySelector( '[data-route]' );
		if ( !section ) {
			return;
		}

		var grid = section.querySelector( '.route__grid' );
		var stops = Array.prototype.slice.call( section.querySelectorAll( '.route__stops .stop' ) );
		var legendButtons = Array.prototype.slice.call( section.querySelectorAll( '.route__legend button' ) );
		var nodesWrap = section.querySelector( '.route__nodes' );
		var bus = section.querySelector( '.route__bus' );

		// Index-matched by design — bail rather than guess if markup
		// ever drifts out of sync (see route.php's header docblock).
		if ( !grid || !stops.length || !nodesWrap || legendButtons.length !== stops.length ) {
			return;
		}

		var nodes = stops.map( function () {
			var node = document.createElement( 'span' );
			node.className = 'route__node';
			node.setAttribute( 'data-done', 'false' );
			nodesWrap.appendChild( node );
			return node;
		} );

		var reduced = motionOff();
		var lastIndex = -1;
		var nodePercents = [];

		// Each node's vertical position is its stop's own measured
		// center, as a percentage of the rail's total height — not an
		// assumed equal fraction. nodePercents is kept (not just written
		// to the DOM) so update() can reuse the exact same boundaries to
		// decide which stop is "active", instead of re-deriving a
		// different, possibly-inconsistent fraction of its own.
		function layoutNodes() {
			var gridRect = grid.getBoundingClientRect();
			var gridHeight = gridRect.height;
			nodePercents = stops.map( function ( stop ) {
				if ( gridHeight <= 0 ) {
					return 0;
				}
				var stopRect = stop.getBoundingClientRect();
				var center = ( stopRect.top - gridRect.top ) + ( stopRect.height / 2 );
				return Math.min( 100, Math.max( 0, ( center / gridHeight ) * 100 ) );
			} );
			nodes.forEach( function ( node, i ) {
				node.style.top = nodePercents[ i ] + '%';
			} );
		}

		function setActive( index ) {
			if ( index === lastIndex ) {
				return;
			}
			lastIndex = index;

			legendButtons.forEach( function ( btn, i ) {
				if ( i === index ) {
					btn.setAttribute( 'aria-current', 'true' );
				} else {
					btn.removeAttribute( 'aria-current' );
				}
			} );

			nodes.forEach( function ( node, i ) {
				node.setAttribute( 'data-done', i <= index ? 'true' : 'false' );
			} );
		}

		function update() {
			var rect = grid.getBoundingClientRect();
			var total = rect.height - window.innerHeight;
			var progress = total > 0 ? Math.min( 1, Math.max( 0, -rect.top / total ) ) : 0;

			section.style.setProperty( '--progress', ( progress * 100 ).toFixed( 2 ) + '%' );

			if ( bus ) {
				var top = window.innerHeight * 0.14;
				var bottom = window.innerHeight * 0.8;
				section.style.setProperty( '--bus-y', ( top + progress * ( bottom - top ) ).toFixed( 1 ) + 'px' );
			}

			// Active stop = the last node whose measured position
			// (nodePercents, from layoutNodes()) the scroll has actually
			// reached — not an assumed equal fraction. Walking forward and
			// keeping the last match is deliberate: it lands on the
			// final/lowest qualifying stop if rounding ever ties two.
			var progressPct = progress * 100;
			var activeIndex = 0;
			for ( var i = 0; i < nodePercents.length; i++ ) {
				if ( progressPct >= nodePercents[ i ] ) {
					activeIndex = i;
				}
			}
			setActive( activeIndex );
		}

		layoutNodes();
		update();

		var ticking = false;
		function onScroll() {
			if ( ticking ) {
				return;
			}
			ticking = true;
			window.requestAnimationFrame( function () {
				update();
				ticking = false;
			} );
		}

		window.addEventListener( 'scroll', onScroll, { passive: true } );
		window.addEventListener( 'resize', function () {
			layoutNodes();
			onScroll();
		} );
		if ( document.fonts && document.fonts.ready ) {
			// Web-font swap can reflow stop heights (and so each node's
			// measured position) after the very first layoutNodes() call
			// above ran against fallback-font metrics — re-measure, not
			// just re-read the (now possibly stale) scroll position.
			document.fonts.ready.then( function () {
				layoutNodes();
				onScroll();
			} );
		}

		legendButtons.forEach( function ( btn, i ) {
			btn.addEventListener( 'click', function () {
				var target = stops[ i ];
				if ( !target ) {
					return;
				}
				target.scrollIntoView( { behavior: motionOff() ? 'instant' : 'smooth', block: 'center' } );
			} );
		} );
	}

	/* ------------------------------------------------------------------
	 * Init
	 * ---------------------------------------------------------------- */
	function init() {
		initBodyState();
		initThemeToggle();
		initAccentSwitcher();
		initMotionToggle();
		initBoardScrub();
		initHeaderScroll();
		initMobileMenu();
		initReveal();
		initMagnetic();
		initTilt();
		initRoute();
	}

	try {
		init();
	} catch ( err ) {
		// Fail-safe: a bug in any one feature above must never leave
		// .reveal/.stop content permanently stuck at opacity:0. See
		// initBodyState()'s docblock.
		document.body.classList.add( 'is-ready', 'anim-done' );
		if ( window.console && window.console.error ) {
			window.console.error( 'sbc.js init() error:', err );
		}
	}

	window.SBC = window.SBC || {};
	window.SBC.motionOff = motionOff;
} )();
