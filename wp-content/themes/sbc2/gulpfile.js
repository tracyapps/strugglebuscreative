/**
 * Struggle Bus Creative — sbc2 theme build pipeline.
 *
 * Based on the studio's reference gulpfile (provided by the client) and
 * modernized for this project. Every behavioral difference from that
 * reference is logged in DEV-README.md → "Build pipeline" so nothing
 * changes silently. Short version of what changed, for convenience:
 *   - gulp-sourcemaps added for CSS + JS (reference only sourcemapped JS)
 *   - SCSS entry point is a single assets/src/scss/style.scss that
 *     @use's settings/tools/base/layout/components/pages partials, vs.
 *     the reference's flat "compile everything in this folder" glob
 *   - svg-sprite no longer builds the HTML example page (cleaner dest)
 *   - watch tasks are now targeted per asset type instead of always
 *     rebuilding the entire pipeline on every change (faster rebuilds)
 *   - browser-sync proxy URL is a constant at the top of this file —
 *     update PROXY_URL to match your Local site's domain before running
 *     `npm run dev`
 */

const gulp = require('gulp');
const { src, dest, watch, series, parallel } = gulp;
const sass = require('gulp-sass')(require('sass'));
const terser = require('gulp-terser');
const concat = require('gulp-concat');
const rename = require('gulp-rename');
const svgSprite = require('gulp-svg-sprite');
const browsersync = require('browser-sync').create();

// ---- update this to match your Local site's domain (Local app → site → "Open site") ----
const PROXY_URL = 'http://strugglebuscreative.local';

const paths = {
	scssEntry: 'assets/src/scss/style.scss',
	editorScssEntry: 'assets/src/scss/editor-styles.scss',
	scssWatch: 'assets/src/scss/**/*.scss',
	jsFiles: [
		'assets/src/js/sbc.js',
		'assets/src/js/pages.js',
		'assets/src/js/forms.js',
	],
	jsWatch: 'assets/src/js/**/*.js',
	svgOriginals: 'assets/src/svg/originals/*.svg',
	cssDest: 'assets/dist/css',
	jsDest: 'assets/dist/js',
	svgDest: 'assets/dist/svg',
	phpWatch: ['./*.php', './template-parts/**/*.php', './inc/**/*.php'],
};

// Compiles assets/src/scss/style.scss -> assets/dist/css/style.css
function stylesTask() {
	return src(paths.scssEntry, { sourcemaps: true })
		.pipe(sass({ outputStyle: 'expanded' }).on('error', sass.logError))
		.pipe(dest(paths.cssDest, { sourcemaps: '.' }));
}

// Minimal stylesheet loaded in the block/classic editor so ACF/Gutenberg
// content previews roughly match the front end (headings, links, spacing).
function editorStylesTask() {
	return src(paths.editorScssEntry)
		.pipe(sass({ outputStyle: 'compressed' }).on('error', sass.logError))
		.pipe(rename('editor-style.css'))
		.pipe(dest(paths.cssDest));
}

// Concatenates + minifies the theme's hand-written JS in a fixed, safe
// order (sbc.js sets up globals/utilities that pages.js and forms.js use).
function scriptsTask() {
	return src(paths.jsFiles, { sourcemaps: true, allowEmpty: true })
		.pipe(concat('scripts.js'))
		.pipe(terser())
		.pipe(dest(paths.jsDest, { sourcemaps: '.' }));
}

// Builds a single SVG <symbol> sprite from assets/src/svg/originals/*.svg
function svgSpriteTask() {
	const config = {
		mode: {
			symbol: {
				render: {
					css: false,
					scss: true, // emits _icons.scss with a %s-sized icon list for reference
				},
				dest: '.',
				prefix: '.icon-%s',
				sprite: 'icons.svg',
				example: false,
			},
		},
		svg: {
			xmlDeclaration: false,
			namespaceClassnames: false,
		},
	};

	return src(paths.svgOriginals, { allowEmpty: true })
		.pipe(svgSprite(config))
		.pipe(dest(paths.svgDest));
}

function browsersyncServe(cb) {
	browsersync.init({ proxy: PROXY_URL, notify: false });
	cb();
}

function browsersyncReload(cb) {
	browsersync.reload();
	cb();
}

const build = parallel(stylesTask, editorStylesTask, scriptsTask, svgSpriteTask);

function watchTask() {
	watch(paths.scssWatch, series(stylesTask, editorStylesTask, browsersyncReload));
	watch(paths.jsWatch, series(scriptsTask, browsersyncReload));
	watch(paths.svgOriginals, series(svgSpriteTask, browsersyncReload));
	// Polling keeps this working inside Local's Docker-backed sites/WSL/etc.
	watch(paths.phpWatch, { interval: 1000, usePolling: true }, browsersyncReload);
}

exports.styles = stylesTask;
exports.editorStyles = editorStylesTask;
exports.scripts = scriptsTask;
exports.svgs = svgSpriteTask;
exports.default = build;
exports.watch = series(build, browsersyncServe, watchTask);
