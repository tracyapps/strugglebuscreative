<?php
/**
 * Custom post type + taxonomy registration (Task #4).
 *
 * case_study — the "Work" section of the design hand-off
 * (design_handoff_wordpress_theme/site/work.html + work-*.html detail
 * pages). Per the hand-off README's content-modeling recommendation,
 * this is a real CPT (not a Page + repeater) because each case study
 * needs its own permalink, archive, and featured image — everything
 * else on the site (homepage sections, services, drivers/seats, the
 * about page, etc.) stays as ACF repeaters on Pages per that same
 * recommendation.
 *
 * Archive lives at /work/ (matches the nav + footer fallbacks already
 * wired in functions.php, which link to home_url( '/work/' )). Single
 * case studies live at /work/{slug}/ — same base, so the "Work" nav
 * item and individual project links share one mental model for editors.
 *
 * service_tags — a simple, non-hierarchical (tag-style) taxonomy used
 * to filter the work archive client-side (see _work.scss's .work-filter
 * buttons, ported in Task #8). The archive's .work-tag--{teal,green,
 * yellow,blue,red} colour classes are keyed to a *colour*, not a tag
 * *name* — there's no fixed mapping from "Brand"/"Web"/"Social" to a
 * specific colour in the design tokens. Task #8 adds a `tag_color`
 * ACF field (select: teal/green/yellow/blue/red) on the service_tags
 * taxonomy itself so an editor picks the swatch per term in wp-admin,
 * rather than the colour being hardcoded by tag name in PHP — see
 * acf-json/group_sbc2_service_tags.json and
 * template-parts/work/work-card.php, which reads it via
 * get_field( 'tag_color', $term ).
 */

defined( 'ABSPATH' ) || exit;

function sbc2_register_case_study_cpt() {
	$labels = array(
		'name'                  => _x( 'Case Studies', 'Post type general name', 'sbc2' ),
		'singular_name'         => _x( 'Case Study', 'Post type singular name', 'sbc2' ),
		'menu_name'             => _x( 'Work', 'Admin Menu text', 'sbc2' ),
		'add_new'               => __( 'Add New', 'sbc2' ),
		'add_new_item'          => __( 'Add New Case Study', 'sbc2' ),
		'edit_item'             => __( 'Edit Case Study', 'sbc2' ),
		'new_item'              => __( 'New Case Study', 'sbc2' ),
		'view_item'             => __( 'View Case Study', 'sbc2' ),
		'view_items'            => __( 'View Case Studies', 'sbc2' ),
		'search_items'          => __( 'Search Case Studies', 'sbc2' ),
		'not_found'             => __( 'No case studies found.', 'sbc2' ),
		'not_found_in_trash'    => __( 'No case studies found in Trash.', 'sbc2' ),
		'all_items'             => __( 'All Work', 'sbc2' ),
		'archives'              => __( 'Work Archive', 'sbc2' ),
		'attributes'            => __( 'Case Study Attributes', 'sbc2' ),
		'insert_into_item'      => __( 'Insert into case study', 'sbc2' ),
		'uploaded_to_this_item' => __( 'Uploaded to this case study', 'sbc2' ),
	);

	// Keep the existing Work archive and single URLs when the site's plugin owns them.
	if ( post_type_exists( 'work' ) ) {
		register_taxonomy_for_object_type( 'service_tags', 'work' );
		return;
	}

	register_post_type(
		'case_study',
		array(
			'labels'             => $labels,
			'public'             => true,
			'publicly_queryable' => true,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'show_in_nav_menus'  => true,
			'show_in_admin_bar'  => true,
			'show_in_rest'       => true, // REST exposure only — this is still a classic PHP-template theme, not a block theme; REST just keeps Gutenberg's editor UI and any future headless use working.
			'query_var'          => true,
			'rewrite'            => array(
				'slug'       => 'work',
				'with_front' => false,
			),
			'has_archive'        => 'work',
			'capability_type'    => 'post',
			'hierarchical'       => false,
			'menu_position'      => 5,
			'menu_icon'          => 'dashicons-portfolio',
			'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'custom-fields' ),
		)
	);
}
add_action( 'init', 'sbc2_register_case_study_cpt', 30 );

function sbc2_register_service_tags_taxonomy() {
	$labels = array(
		'name'          => _x( 'Service Tags', 'taxonomy general name', 'sbc2' ),
		'singular_name' => _x( 'Service Tag', 'taxonomy singular name', 'sbc2' ),
		'search_items'  => __( 'Search Service Tags', 'sbc2' ),
		'all_items'     => __( 'All Service Tags', 'sbc2' ),
		'edit_item'     => __( 'Edit Service Tag', 'sbc2' ),
		'update_item'   => __( 'Update Service Tag', 'sbc2' ),
		'add_new_item'  => __( 'Add New Service Tag', 'sbc2' ),
		'new_item_name' => __( 'New Service Tag Name', 'sbc2' ),
		'menu_name'     => __( 'Service Tags', 'sbc2' ),
	);

	register_taxonomy(
		'service_tags',
		array( 'case_study' ),
		array(
			'labels'            => $labels,
			'hierarchical'      => false, // tag-style, not category-style — a case study can carry several.
			'public'            => true,
			'show_ui'           => true,
			'show_admin_column' => true,
			'show_in_nav_menus' => true,
			'show_in_rest'      => true,
			'query_var'         => true,
			'rewrite'           => array( 'slug' => 'service' ),
		)
	);
}
add_action( 'init', 'sbc2_register_service_tags_taxonomy' );
