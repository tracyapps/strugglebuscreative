/**
 * sbc2 — page-specific interaction layer (pages.js)
 *
 * Second file in the gulpfile's concat order (sbc.js + pages.js + forms.js
 * -> assets/dist/js/scripts.js). Everything in here is scoped to a single
 * template's markup rather than running sitewide, and all four init
 * functions guard-clause out immediately if their markup isn't present on
 * the current page — so this file is safe to run unconditionally on every
 * template via the shared bundle.
 *
 * Relies on window.SBC.motionOff (exported by sbc.js, which always runs
 * first in the concat order) instead of re-implementing the
 * prefers-reduced-motion / data-motion="off" check.
 *
 * Contracts implemented (confirmed against real markup + compiled CSS,
 * not assumed from the design hand-off's reference scripts):
 *
 *   - Generic accordion (template-parts/services/faq.php, catalog.php):
 *     [data-accordion] / [data-accordion="single"] containers holding
 *     [data-acc-item][data-open] items with an inner [data-acc-trigger]
 *     button. _accordion.scss / _services.scss drive the open/close
 *     animation purely off the data-open attribute via a
 *     grid-template-rows 0fr->1fr transition — this file ONLY ever
 *     toggles data-open + aria-expanded, it never touches height/style.
 *
 *   - Work-archive filter (archive-case_study.php / work-card.php):
 *     [data-work-filter] buttons ([data-filter]/[aria-pressed]) toggle
 *     the native `hidden` attribute on [data-work-card] elements (matched
 *     by their space-separated data-tags) and on [data-work-empty] —
 *     confirmed via _work.scss's `.work-card[hidden] { display: none; }`.
 *
 *   - Count-up numbers (about/numbers.php, case-study/results.php):
 *     <b data-count data-prefix? data-suffix?>0</b> — cubic-ease-out rAF
 *     animation from 0, IntersectionObserver-triggered once per element.
 *
 *   - Manifesto word-by-word reveal (about/manifesto.php):
 *     [data-manifesto] > .manifesto__words holds plain text (NOT
 *     pre-split spans — see that file's docblock). This script splits it
 *     into <span class="w"> per word at runtime and assigns an inline
 *     transitionDelay of (index * 55ms) each, since _about.scss
 *     deliberately has no CSS-side stagger rule for .manifesto__words .w
 *     (confirmed by direct read) — the stagger is this file's job. The
 *     container-level .is-in class lands on .manifesto itself, per
 *     _about.scss's own comment pointing at this script.
 */
( function () {
	'use strict';

	var motionOff =
		window.SBC && typeof window.SBC.motionOff === 'function'
			? window.SBC.motionOff
			: function () {
					return window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches;
			  };

	function initAccordions() {
		var groups = document.querySelectorAll( '[data-accordion]' );
		if ( !groups.length ) {
			return;
		}

		groups.forEach( function ( group ) {
			var single = group.getAttribute( 'data-accordion' ) === 'single';
			var items = Array.prototype.slice.call( group.querySelectorAll( '[data-acc-item]' ) );

			function setOpen( item, open ) {
				var trigger = item.querySelector( '[data-acc-trigger]' );
				item.setAttribute( 'data-open', open ? 'true' : 'false' );
				if ( trigger && trigger.nextElementSibling ) {
					trigger.nextElementSibling.toggleAttribute( 'inert', !open );
				}
				if ( trigger ) {
					trigger.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				}
			}

			items.forEach( function ( item ) {
				var trigger = item.querySelector( '[data-acc-trigger]' );
				if ( !trigger ) {
					return;
				}

				setOpen( item, item.getAttribute( 'data-open' ) === 'true' );
				trigger.addEventListener( 'click', function () {
					var isOpen = item.getAttribute( 'data-open' ) === 'true';

					if ( single && !isOpen ) {
						items.forEach( function ( other ) {
							if ( other !== item ) {
								setOpen( other, false );
							}
						} );
					}

					setOpen( item, !isOpen );
				} );
			} );

			function openLinkedService() {
				var target = document.getElementById( window.location.hash.slice( 1 ) );
				if ( !target || items.indexOf( target ) === -1 ) {
					return;
				}
				items.forEach( function ( item ) {
					if ( single || item === target ) {
						setOpen( item, item === target );
					}
				} );
				target.scrollIntoView( { block: 'start', behavior: 'instant' } );
			}
			openLinkedService();
			window.addEventListener( 'hashchange', openLinkedService );
		} );
	}

	function initWorkFilter() {
		var filter = document.querySelector( '[data-work-filter]' );
		if ( !filter ) {
			return;
		}

		var buttons = Array.prototype.slice.call( filter.querySelectorAll( 'button[data-filter]' ) );
		var cards = Array.prototype.slice.call( document.querySelectorAll( '[data-work-card]' ) );
		var empty = document.querySelector( '[data-work-empty]' );

		if ( !buttons.length || !cards.length ) {
			return;
		}

		// NEW for this theme (Task #14 a11y pass): a visually-hidden,
		// aria-live status node so screen-reader users hear the result
		// count change when a filter is applied — the [hidden]-toggling
		// itself is silent to AT otherwise. Built entirely in JS (no
		// archive-case_study.php markup change needed); degrades to
		// nothing if JS never runs, same as the rest of this filter.
		var status = document.createElement( 'p' );
		status.className = 'visually-hidden';
		status.setAttribute( 'role', 'status' );
		status.setAttribute( 'aria-live', 'polite' );
		filter.insertAdjacentElement( 'afterend', status );

		function applyFilter( slug, label ) {
			var visible = 0;

			cards.forEach( function ( card ) {
				var tags = ( card.getAttribute( 'data-tags' ) || '' ).split( ' ' );
				var show = slug === 'all' || tags.indexOf( slug ) !== -1;
				card.hidden = !show;
				if ( show ) {
					visible++;
				}
			} );

			if ( empty ) {
				empty.hidden = visible !== 0;
			}

			status.textContent =
				'Showing ' + visible + ( visible === 1 ? ' project' : ' projects' ) + ( label ? ' for ' + label : '' ) + '.';
		}

		buttons.forEach( function ( btn ) {
			btn.addEventListener( 'click', function () {
				buttons.forEach( function ( b ) {
					b.setAttribute( 'aria-pressed', b === btn ? 'true' : 'false' );
				} );
				var slug = btn.getAttribute( 'data-filter' ) || 'all';
				applyFilter( slug, slug === 'all' ? '' : btn.textContent.trim() );
			} );
		} );
	}

	function initCountUp() {
		var nodes = Array.prototype.slice.call( document.querySelectorAll( '[data-count]' ) );
		if ( !nodes.length ) {
			return;
		}

		function easeOutCubic( t ) {
			return 1 - Math.pow( 1 - t, 3 );
		}

		function animate( el ) {
			var target = parseFloat( el.getAttribute( 'data-count' ) ) || 0;
			var prefix = el.getAttribute( 'data-prefix' ) || '';
			var suffix = el.getAttribute( 'data-suffix' ) || '';

			if ( motionOff() ) {
				el.textContent = prefix + target + suffix;
				return;
			}

			var duration = 1300;
			var start = null;

			function step( timestamp ) {
				if ( start === null ) {
					start = timestamp;
				}
				var progress = Math.min( 1, ( timestamp - start ) / duration );
				var value = Math.round( target * easeOutCubic( progress ) );
				el.textContent = prefix + value + suffix;

				if ( progress < 1 ) {
					window.requestAnimationFrame( step );
				}
			}

			window.requestAnimationFrame( step );
		}

		if ( !( 'IntersectionObserver' in window ) ) {
			nodes.forEach( animate );
			return;
		}

		var observer = new IntersectionObserver(
			function ( entries, obs ) {
				entries.forEach( function ( entry ) {
					if ( !entry.isIntersecting ) {
						return;
					}
					animate( entry.target );
					obs.unobserve( entry.target );
				} );
			},
			{ threshold: 0.5 }
		);

		nodes.forEach( function ( el ) {
			observer.observe( el );
		} );
	}

	function initManifesto() {
		var section = document.querySelector( '[data-manifesto]' );
		if ( !section ) {
			return;
		}

		var wordsEl = section.querySelector( '.manifesto__words' );
		if ( !wordsEl ) {
			return;
		}

		var reduced = motionOff();
		var text = wordsEl.textContent;
		// Split on runs of whitespace but KEEP them as their own tokens
		// (capturing group) so the original spacing is reproduced exactly
		// via untouched text nodes between the new word spans.
		var tokens = text.split( /(\s+)/ );

		wordsEl.textContent = '';

		var wordIndex = 0;
		tokens.forEach( function ( token ) {
			if ( token === '' ) {
				return;
			}
			if ( /^\s+$/.test( token ) ) {
				wordsEl.appendChild( document.createTextNode( token ) );
				return;
			}

			var span = document.createElement( 'span' );
			span.className = 'w';
			span.textContent = token;
			if ( !reduced ) {
				span.style.transitionDelay = wordIndex * 55 + 'ms';
			}
			wordsEl.appendChild( span );
			wordIndex++;
		} );

		if ( reduced || !( 'IntersectionObserver' in window ) ) {
			section.classList.add( 'is-in' );
			return;
		}

		var observer = new IntersectionObserver(
			function ( entries, obs ) {
				entries.forEach( function ( entry ) {
					if ( !entry.isIntersecting ) {
						return;
					}
					section.classList.add( 'is-in' );
					obs.unobserve( entry.target );
				} );
			},
			{ threshold: 0.35 }
		);

		observer.observe( section );
	}

	function init() {
		initAccordions();
		initWorkFilter();
		initCountUp();
		initManifesto();
	}

	try {
		init();
	} catch ( err ) {
		if ( window.console && window.console.error ) {
			window.console.error( 'pages.js init() error:', err );
		}
	}
} )();
