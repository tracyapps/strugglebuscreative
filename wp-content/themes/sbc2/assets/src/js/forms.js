/**
 * sbc2 — form-mock interaction layer (forms.js)
 *
 * Third and last file in the gulpfile's concat order (sbc.js + pages.js +
 * forms.js -> assets/dist/js/scripts.js).
 *
 * Why this file exists despite having (currently) nothing to do:
 * the design hand-off's theme/forms.js drove a hand-rolled [data-form]
 * mock-submission UI. Both real forms in this theme — the homepage
 * contact form (template-parts/home/contact.php) and the Drive
 * application form (template-parts/drive/apply.php) — were built on
 * Formidable Forms Pro shortcodes instead (per the project's "use the
 * licensed plugins already on the site" rule), which render and submit
 * via Formidable's own JS, not this file. So the [data-form] markup
 * contract this file would normally drive does not exist anywhere in
 * sbc2's current templates.
 *
 * functions.php's own file-level docblock (deviation #2) already made
 * the call to keep forms.js in the sitewide bundle regardless — bundling
 * it conditionally per-template was judged more error-prone than just
 * always including a few harmless bytes — so this file stays, scoped to
 * be functionally inert today and ready to pick up real behaviour the
 * moment a future template reintroduces a [data-form] element.
 *
 * The one bit of live behaviour kept: if a [data-form] element ever does
 * show up, mark it `is-submitting` on submit so _forms.scss (if it gains
 * a rule for that class) has something to hook a busy/disabled state to.
 * This costs nothing when the guard clause below finds no forms, which
 * is the expected case in production today — see DEV-README.md, Task #13.
 */
( function () {
	'use strict';

	function init() {
		var forms = document.querySelectorAll( '[data-form]' );
		if ( !forms.length ) {
			return;
		}

		forms.forEach( function ( form ) {
			form.addEventListener( 'submit', function () {
				form.classList.add( 'is-submitting' );
			} );
		} );
	}

	try {
		init();
	} catch ( err ) {
		if ( window.console && window.console.error ) {
			window.console.error( 'forms.js init() error:', err );
		}
	}
} )();
