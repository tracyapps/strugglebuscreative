<?php
/**
 * Theme setup for Struggle Bus Creative.
 *
 * @package SBC
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function sbc_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' ) );
	add_theme_support( 'custom-logo', array(
		'height'      => 120,
		'width'       => 120,
		'flex-height' => true,
		'flex-width'  => true,
	) );

	register_nav_menus( array(
		'primary' => __( 'Primary Menu', 'sbc' ),
	) );
}
add_action( 'after_setup_theme', 'sbc_theme_setup' );

function sbc_enqueue_assets() {
	wp_enqueue_style( 'sbc-style', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
}
add_action( 'wp_enqueue_scripts', 'sbc_enqueue_assets' );

function sbc_primary_nav() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu( array(
			'theme_location' => 'primary',
			'container'      => false,
			'menu_class'     => 'sbc-nav',
			'fallback_cb'    => false,
			'depth'          => 1,
		) );
		return;
	}

	$links = array(
		'#services'   => __( 'Services', 'sbc' ),
		'#drivers'    => __( 'Drivers', 'sbc' ),
		'#process'    => __( 'Process', 'sbc' ),
		'#principles' => __( 'Care', 'sbc' ),
	);

	echo '<nav class="sbc-nav" aria-label="' . esc_attr__( 'Primary', 'sbc' ) . '">';
	foreach ( $links as $url => $label ) {
		printf( '<a href="%s">%s</a>', esc_url( $url ), esc_html( $label ) );
	}
	echo '<a class="sbc-nav-cta" href="#contact">' . esc_html__( 'Get unstuck', 'sbc' ) . '</a>';
	echo '</nav>';
}
