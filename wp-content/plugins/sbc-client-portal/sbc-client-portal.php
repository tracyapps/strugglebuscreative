<?php
/**
 * Plugin Name: Struggle Bus Client Portal
 * Plugin URI: https://strugglebuscreative.com
 * Description: A standalone client portal and internal creative dispatch room for small agencies, collectives, and service businesses.
 * Version: 0.1.13
 * Author: Struggle Bus Creative
 * Text Domain: sbc-client-portal
 * Requires at least: 6.0
 * Requires PHP: 7.4
 *
 * @package SBC_Client_Portal
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'SBCP_VERSION', '0.1.13' );
define( 'SBCP_FILE', __FILE__ );
define( 'SBCP_PATH', plugin_dir_path( __FILE__ ) );
define( 'SBCP_URL', plugin_dir_url( __FILE__ ) );

final class SBCP_Client_Portal {
	const OPTION_KEY = 'sbcp_options';
	const NONCE      = 'sbcp_portal_action';
	const FULL_WIDTH_TEMPLATE = 'sbcp-portal-full-width.php';

	/**
	 * Boot the plugin.
	 */
	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_post_types' ) );
		add_action( 'init', array( __CLASS__, 'handle_portal_actions' ) );
		add_action( 'template_redirect', array( __CLASS__, 'render_calendar_feed' ) );
		add_action( 'admin_menu', array( __CLASS__, 'register_admin_menu' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_init', array( __CLASS__, 'maybe_upgrade' ) );
		add_action( 'admin_post_sbcp_seed_demo', array( __CLASS__, 'handle_seed_demo' ) );
		add_action( 'admin_post_sbcp_seed_starter_library', array( __CLASS__, 'handle_seed_starter_library' ) );
		add_action( 'admin_post_sbcp_save_access', array( __CLASS__, 'handle_save_access' ) );
		add_action( 'update_option_' . self::OPTION_KEY, array( __CLASS__, 'sync_portal_page_template' ), 10, 3 );
		add_action( 'show_user_profile', array( __CLASS__, 'render_user_notification_fields' ) );
		add_action( 'edit_user_profile', array( __CLASS__, 'render_user_notification_fields' ) );
		add_action( 'personal_options_update', array( __CLASS__, 'save_user_notification_fields' ) );
		add_action( 'edit_user_profile_update', array( __CLASS__, 'save_user_notification_fields' ) );
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta_boxes' ), 10, 2 );
		add_action( 'wp_enqueue_scripts', array( __CLASS__, 'register_assets' ) );
		add_action( 'admin_enqueue_scripts', array( __CLASS__, 'admin_assets' ) );
		add_action( 'admin_bar_menu', array( __CLASS__, 'admin_bar_links' ), 82 );
		add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
		add_action( 'sbcp_message_created', array( __CLASS__, 'send_message_notification' ), 10, 4 );
		add_action( 'sbcp_file_uploaded', array( __CLASS__, 'send_file_notification' ), 10, 4 );
		add_action( 'sbcp_deliverable_sent', array( __CLASS__, 'send_proof_notification' ), 10, 3 );
		add_action( 'sbcp_deliverable_status_changed', array( __CLASS__, 'send_deliverable_notification' ), 10, 4 );
		add_filter( 'theme_page_templates', array( __CLASS__, 'register_page_templates' ) );
		add_filter( 'template_include', array( __CLASS__, 'load_page_template' ) );
		add_filter( 'body_class', array( __CLASS__, 'body_classes' ) );
		add_filter( 'manage_sbcp_client_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_project_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_deliverable_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_message_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_invoice_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_proposal_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_contract_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_time_entry_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_library_item_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_estimate_block_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_filter( 'manage_sbcp_calendar_event_posts_columns', array( __CLASS__, 'admin_columns' ) );
		add_action( 'manage_sbcp_client_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_project_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_deliverable_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_message_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_invoice_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_proposal_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_contract_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_time_entry_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_library_item_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_estimate_block_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_action( 'manage_sbcp_calendar_event_posts_custom_column', array( __CLASS__, 'admin_column_content' ), 10, 2 );
		add_shortcode( 'sbc_portal', array( __CLASS__, 'portal_shortcode' ) );
		add_shortcode( 'sbc_portal_login', array( __CLASS__, 'login_shortcode' ) );
		add_action( 'acf/init', array( __CLASS__, 'register_acf_fields' ) );

		/**
		 * Fires after the portal has registered its runtime hooks.
		 *
		 * Third-party plugins can use this as a stable integration point.
		 */
		do_action( 'sbcp_loaded' );
	}

	/**
	 * Activation tasks.
	 */
	public static function activate() {
		self::add_roles_and_caps();
		self::register_post_types();
		self::ensure_default_calendar_terms();
		self::maybe_create_portal_page();
		update_option( 'sbcp_version', SBCP_VERSION );
		flush_rewrite_rules();
	}

	/**
	 * Register REST endpoints for focused portal UI data.
	 */
	public static function register_rest_routes() {
		register_rest_route(
			'sbc-client-portal/v1',
			'/projects/(?P<id>\d+)/overview',
			array(
				'methods'             => WP_REST_Server::READABLE,
				'callback'            => array( __CLASS__, 'rest_project_overview' ),
				'permission_callback' => function ( $request ) {
					$project_id = absint( $request['id'] ?? 0 );
					return is_user_logged_in() && $project_id && self::can_access_project( $project_id, get_current_user_id() );
				},
				'args'                => array(
					'id' => array(
						'description' => __( 'Project ID.', 'sbc-client-portal' ),
						'type'        => 'integer',
						'required'    => true,
					),
				),
			)
		);
	}

	/**
	 * REST response for a project's current focus and compact timeline.
	 */
	public static function rest_project_overview( $request ) {
		$project_id = absint( $request['id'] ?? 0 );
		$project    = get_post( $project_id );

		if ( ! $project || 'sbcp_project' !== $project->post_type ) {
			return new WP_Error( 'sbcp_project_not_found', __( 'Project not found.', 'sbc-client-portal' ), array( 'status' => 404 ) );
		}

		$deliverables = self::get_deliverables_for_projects( array( $project ) );

		return rest_ensure_response(
			array(
				'id'       => $project_id,
				'title'    => get_the_title( $project ),
				'focus'   => self::get_project_focus( $project, $deliverables ),
				'timeline' => self::get_project_timeline_events( $project_id, $deliverables ),
			)
		);
	}

	/**
	 * Run small upgrade tasks when an existing install receives new caps/options.
	 */
	public static function maybe_upgrade() {
		if ( get_option( 'sbcp_version' ) === SBCP_VERSION ) {
			return;
		}

		self::add_roles_and_caps();
		self::ensure_default_calendar_terms();
		$options = self::get_options();
		if ( ! empty( $options['portal_page_id'] ) ) {
			update_post_meta( (int) $options['portal_page_id'], '_wp_page_template', self::FULL_WIDTH_TEMPLATE );
		}
		update_option( 'sbcp_version', SBCP_VERSION );
	}

	/**
	 * Deactivation tasks.
	 */
	public static function deactivate() {
		flush_rewrite_rules();
	}

	/**
	 * Role and capability map.
	 */
	public static function role_map() {
		return array(
			'sbcp_controller' => array(
				'label' => __( 'Portal Controller', 'sbc-client-portal' ),
				'caps'  => array(
					'read',
					'upload_files',
					'sbcp_manage_portal',
					'sbcp_assign_access',
					'sbcp_view_internal',
					'sbcp_message_internal',
					'sbcp_message_clients',
					'sbcp_upload_files',
					'sbcp_approve_deliverables',
					'sbcp_manage_business',
					'sbcp_track_time',
					'sbcp_view_clients',
					'sbcp_view_projects',
				),
			),
			'sbcp_creative'   => array(
				'label' => __( 'Creative Team Member', 'sbc-client-portal' ),
				'caps'  => array(
					'read',
					'upload_files',
					'sbcp_view_internal',
					'sbcp_message_internal',
					'sbcp_message_clients',
					'sbcp_upload_files',
					'sbcp_approve_deliverables',
					'sbcp_track_time',
					'sbcp_view_clients',
					'sbcp_view_projects',
				),
			),
			'sbcp_client'     => array(
				'label' => __( 'Client', 'sbc-client-portal' ),
				'caps'  => array(
					'read',
					'sbcp_message_clients',
					'sbcp_upload_files',
					'sbcp_approve_deliverables',
					'sbcp_accept_documents',
					'sbcp_view_clients',
					'sbcp_view_projects',
				),
			),
			'sbcp_observer'   => array(
				'label' => __( 'Client Observer', 'sbc-client-portal' ),
				'caps'  => array(
					'read',
					'sbcp_view_clients',
					'sbcp_view_projects',
				),
			),
		);
	}

	/**
	 * Add portal roles and grant portal caps to administrators.
	 */
	public static function add_roles_and_caps() {
		$all_caps = array();

		foreach ( self::role_map() as $role_key => $role ) {
			$caps = array_fill_keys( $role['caps'], true );
			add_role( $role_key, $role['label'], $caps );
			$existing = get_role( $role_key );

			if ( $existing ) {
				foreach ( $role['caps'] as $cap ) {
					$existing->add_cap( $cap );
				}
			}

			$all_caps = array_merge( $all_caps, $role['caps'] );
		}

		$administrator = get_role( 'administrator' );
		if ( $administrator ) {
			foreach ( array_unique( $all_caps ) as $cap ) {
				$administrator->add_cap( $cap );
			}
		}
	}

	/**
	 * Register records used by the portal.
	 */
	public static function register_post_types() {
		$shared = array(
			'public'              => false,
			'show_ui'             => true,
			'show_in_menu'        => 'sbcp-portal',
			'show_in_rest'        => true,
			'exclude_from_search' => true,
			'capabilities'        => self::post_type_caps(),
			'map_meta_cap'        => false,
		);

		register_post_type(
			'sbcp_client',
			array_merge(
				$shared,
				array(
					'labels'       => self::labels( __( 'Client', 'sbc-client-portal' ), __( 'Clients', 'sbc-client-portal' ) ),
					'menu_icon'    => 'dashicons-businessperson',
					'supports'     => array( 'title', 'editor', 'thumbnail' ),
					'hierarchical' => false,
				)
			)
		);

		register_post_type(
			'sbcp_project',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Project', 'sbc-client-portal' ), __( 'Projects', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-clipboard',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_deliverable',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Deliverable', 'sbc-client-portal' ), __( 'Deliverables', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-portfolio',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_message',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Portal Message', 'sbc-client-portal' ), __( 'Portal Messages', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-format-chat',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_invoice',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Invoice', 'sbc-client-portal' ), __( 'Invoices', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-money-alt',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_proposal',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Proposal', 'sbc-client-portal' ), __( 'Proposals', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-media-document',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_contract',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Contract', 'sbc-client-portal' ), __( 'Contracts', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-clipboard',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_time_entry',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Time Entry', 'sbc-client-portal' ), __( 'Time Entries', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-clock',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_library_item',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Library Item', 'sbc-client-portal' ), __( 'Library Items', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-book',
					'supports'  => array( 'title', 'editor', 'thumbnail', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_estimate_block',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Estimate Block', 'sbc-client-portal' ), __( 'Estimate Blocks', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-screenoptions',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_post_type(
			'sbcp_calendar_event',
			array_merge(
				$shared,
				array(
					'labels'    => self::labels( __( 'Calendar Event', 'sbc-client-portal' ), __( 'Calendar Events', 'sbc-client-portal' ) ),
					'menu_icon' => 'dashicons-calendar-alt',
					'supports'  => array( 'title', 'editor', 'author' ),
				)
			)
		);

		register_taxonomy(
			'sbcp_calendar_feed',
			array( 'sbcp_calendar_event' ),
			array(
				'labels'       => self::labels( __( 'Calendar Feed', 'sbc-client-portal' ), __( 'Calendar Feeds', 'sbc-client-portal' ) ),
				'public'       => false,
				'show_ui'      => true,
				'show_in_rest' => true,
				'hierarchical' => false,
				'show_in_menu' => 'sbcp-portal',
			)
		);

		self::register_calendar_rest_meta();
	}

	/**
	 * Expose event metadata through the WordPress REST API.
	 */
	private static function register_calendar_rest_meta() {
		$meta = array(
			'_sbcp_client_id'      => 'integer',
			'_sbcp_project_id'     => 'integer',
			'_sbcp_event_date'     => 'string',
			'_sbcp_event_end_date' => 'string',
			'_sbcp_status'         => 'string',
			'_sbcp_event_source'   => 'string',
			'_sbcp_last_synced_at' => 'string',
			'_sbcp_freshness_key'  => 'string',
		);

		foreach ( $meta as $key => $type ) {
			register_post_meta(
				'sbcp_calendar_event',
				$key,
				array(
					'type'         => $type,
					'single'       => true,
					'show_in_rest' => true,
					'auth_callback' => function () {
						return current_user_can( 'sbcp_view_projects' );
					},
				)
			);
		}
	}

	/**
	 * Create useful calendar feed buckets.
	 */
	private static function ensure_default_calendar_terms() {
		$terms = array(
			'deliverable-dates' => __( 'Important deliverable dates', 'sbc-client-portal' ),
			'client-meetings'   => __( 'Client meetings and updates', 'sbc-client-portal' ),
			'driver-time-off'   => __( 'Driver vacation/time off', 'sbc-client-portal' ),
			'project-milestones' => __( 'Project milestones', 'sbc-client-portal' ),
			'business-dates'    => __( 'Invoices, contracts, and proposal dates', 'sbc-client-portal' ),
		);

		foreach ( $terms as $slug => $name ) {
			if ( ! term_exists( $slug, 'sbcp_calendar_feed' ) ) {
				wp_insert_term( $name, 'sbcp_calendar_feed', array( 'slug' => $slug ) );
			}
		}
	}

	/**
	 * CPT labels.
	 *
	 * @param string $singular Singular label.
	 * @param string $plural   Plural label.
	 */
	private static function labels( $singular, $plural ) {
		return array(
			'name'               => $plural,
			'singular_name'      => $singular,
			'add_new_item'       => sprintf( __( 'Add New %s', 'sbc-client-portal' ), $singular ),
			'edit_item'          => sprintf( __( 'Edit %s', 'sbc-client-portal' ), $singular ),
			'new_item'           => sprintf( __( 'New %s', 'sbc-client-portal' ), $singular ),
			'view_item'          => sprintf( __( 'View %s', 'sbc-client-portal' ), $singular ),
			'search_items'       => sprintf( __( 'Search %s', 'sbc-client-portal' ), $plural ),
			'not_found'          => sprintf( __( 'No %s found', 'sbc-client-portal' ), strtolower( $plural ) ),
			'not_found_in_trash' => sprintf( __( 'No %s found in Trash', 'sbc-client-portal' ), strtolower( $plural ) ),
		);
	}

	/**
	 * Map all portal records to portal management caps.
	 */
	private static function post_type_caps() {
		return array(
			'edit_post'              => 'sbcp_manage_portal',
			'read_post'              => 'sbcp_view_projects',
			'delete_post'            => 'sbcp_manage_portal',
			'edit_posts'             => 'sbcp_manage_portal',
			'edit_others_posts'      => 'sbcp_manage_portal',
			'publish_posts'          => 'sbcp_manage_portal',
			'read_private_posts'     => 'sbcp_view_projects',
			'delete_posts'           => 'sbcp_manage_portal',
			'delete_private_posts'   => 'sbcp_manage_portal',
			'delete_published_posts' => 'sbcp_manage_portal',
			'delete_others_posts'    => 'sbcp_manage_portal',
			'edit_private_posts'     => 'sbcp_manage_portal',
			'edit_published_posts'   => 'sbcp_manage_portal',
			'create_posts'           => 'sbcp_manage_portal',
		);
	}

	/**
	 * Create a starter portal page.
	 */
	private static function maybe_create_portal_page() {
		$options = self::get_options();
		if ( ! empty( $options['portal_page_id'] ) && get_post( (int) $options['portal_page_id'] ) ) {
			return;
		}

		$existing = get_posts(
			array(
				'post_type'      => 'page',
				'post_status'    => array( 'publish', 'draft', 'private' ),
				's'              => '[sbc_portal]',
				'posts_per_page' => 1,
				'fields'         => 'ids',
			)
		);

		$page_id = $existing ? (int) $existing[0] : 0;
		if ( ! $page_id ) {
			$page_id = wp_insert_post(
				array(
					'post_type'    => 'page',
					'post_status'  => 'publish',
					'post_title'   => __( 'Portal', 'sbc-client-portal' ),
					'post_content' => '[sbc_portal]',
				)
			);
		}

		if ( $page_id && ! is_wp_error( $page_id ) ) {
			update_post_meta( $page_id, '_wp_page_template', self::FULL_WIDTH_TEMPLATE );
			$options['portal_page_id'] = $page_id;
			update_option( self::OPTION_KEY, $options );
		}
	}

	/**
	 * Register frontend CSS.
	 */
	public static function register_assets() {
		wp_register_style( 'sbcp-portal', SBCP_URL . 'assets/css/portal.css', array(), SBCP_VERSION );
	}

	/**
	 * Register plugin-owned page templates in the Page Attributes dropdown.
	 *
	 * @param array $templates Existing theme templates.
	 */
	public static function register_page_templates( $templates ) {
		$templates[ self::FULL_WIDTH_TEMPLATE ] = __( 'Client Portal Full Width', 'sbc-client-portal' );
		return $templates;
	}

	/**
	 * Load plugin or theme override template for portal pages.
	 *
	 * @param string $template Current template path.
	 */
	public static function load_page_template( $template ) {
		if ( ! is_singular( 'page' ) ) {
			return $template;
		}

		$selected = get_page_template_slug( get_queried_object_id() );
		if ( self::FULL_WIDTH_TEMPLATE !== $selected ) {
			return $template;
		}

		$located = self::locate_template( self::FULL_WIDTH_TEMPLATE );
		return $located ? $located : $template;
	}

	/**
	 * Add page state classes when the full-width portal template is active.
	 *
	 * @param array $classes Body classes.
	 */
	public static function body_classes( $classes ) {
		if ( is_singular( 'page' ) && self::FULL_WIDTH_TEMPLATE === get_page_template_slug( get_queried_object_id() ) ) {
			$classes[] = 'sbcp-full-width-page';
			$classes[] = 'sbcp-portal-template-active';
		}

		return $classes;
	}

	/**
	 * Locate a portal template, allowing theme overrides first.
	 *
	 * Themes can override plugin templates from:
	 * /wp-content/themes/current-theme/sbc-client-portal/{template-name}
	 *
	 * @param string $template_name Template file name.
	 */
	public static function locate_template( $template_name ) {
		$template_name = ltrim( $template_name, '/' );
		$theme_path    = locate_template( array( 'sbc-client-portal/' . $template_name ) );

		if ( $theme_path ) {
			return $theme_path;
		}

		$plugin_path = SBCP_PATH . 'templates/' . $template_name;
		return file_exists( $plugin_path ) ? $plugin_path : '';
	}

	/**
	 * Render an overrideable portal template part.
	 *
	 * @param string $template_name Template path relative to the plugin templates directory.
	 * @param array  $args          Variables made available to the template.
	 */
	public static function render_template_part( $template_name, $args = array() ) {
		echo self::get_template_html( $template_name, $args ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}

	/**
	 * Return an overrideable portal template part as HTML.
	 *
	 * @param string $template_name Template path relative to the plugin templates directory.
	 * @param array  $args          Variables made available to the template.
	 */
	public static function get_template_html( $template_name, $args = array() ) {
		$template = self::locate_template( $template_name );
		if ( ! $template ) {
			return '';
		}

		$args = apply_filters( 'sbcp_template_args', $args, $template_name );

		ob_start();
		extract( $args, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract

		/**
		 * Fires before a portal template part is included.
		 *
		 * @param string $template_name Template path.
		 * @param array  $args          Template args.
		 */
		do_action( 'sbcp_before_template_part', $template_name, $args );

		include $template;

		/**
		 * Fires after a portal template part is included.
		 *
		 * @param string $template_name Template path.
		 * @param array  $args          Template args.
		 */
		do_action( 'sbcp_after_template_part', $template_name, $args );

		return ob_get_clean();
	}

	/**
	 * Admin media uploader support.
	 *
	 * @param string $hook Current admin hook.
	 */
	public static function admin_assets( $hook ) {
		if ( false !== strpos( $hook, 'sbcp' ) || false !== strpos( $hook, 'sbc' ) ) {
			wp_enqueue_media();
		}
	}

	/**
	 * Add quick links to the portal app from the WordPress admin bar.
	 *
	 * @param WP_Admin_Bar $admin_bar Admin bar instance.
	 */
	public static function admin_bar_links( $admin_bar ) {
		if ( ! is_user_logged_in() || ! current_user_can( 'sbcp_view_projects' ) ) {
			return;
		}

		$admin_bar->add_node(
			array(
				'id'    => 'sbcp-portal-app',
				'title' => __( 'Portal App', 'sbc-client-portal' ),
				'href'  => self::portal_url(),
				'meta'  => array(
					'class' => 'sbcp-admin-bar-portal',
				),
			)
		);

		if ( current_user_can( 'sbcp_manage_portal' ) ) {
			$admin_bar->add_node(
				array(
					'id'     => 'sbcp-portal-operations',
					'parent' => 'sbcp-portal-app',
					'title'  => __( 'Operations', 'sbc-client-portal' ),
					'href'   => self::portal_url( array( 'sbcp_view' => 'operations' ) ),
				)
			);

			$admin_bar->add_node(
				array(
					'id'     => 'sbcp-portal-maintenance',
					'parent' => 'sbcp-portal-app',
					'title'  => __( 'WP Maintenance', 'sbc-client-portal' ),
					'href'   => admin_url( 'admin.php?page=sbcp-portal' ),
				)
			);
		}
	}

	/**
	 * Portal options.
	 */
	public static function defaults() {
		return array(
			'brand_name'           => get_bloginfo( 'name' ),
			'logo_id'              => 0,
			'logo_url'             => '',
			'theme_preset'         => 'struggle-bus',
			'primary_color'        => '#171514',
			'accent_color'         => '#f7bd2b',
			'welcome_blurb'        => __( 'A calm little operations room for work that refuses to stay tidy.', 'sbc-client-portal' ),
			'support_email'        => get_option( 'admin_email' ),
			'portal_page_id'       => 0,
			'intake_form_shortcode'=> '',
			'billing_url'          => '',
			'notifications_enabled'=> 1,
			'notify_subject_prefix'=> '[Portal]',
		);
	}

	/**
	 * Retrieve sanitized options merged with defaults.
	 */
	public static function get_options() {
		$options = get_option( self::OPTION_KEY, array() );
		return wp_parse_args( is_array( $options ) ? $options : array(), self::defaults() );
	}

	/**
	 * Built-in brand presets.
	 */
	public static function presets() {
		$presets = array(
			'struggle-bus' => array(
				'label'  => __( 'Struggle Bus', 'sbc-client-portal' ),
				'ink'    => '#171514',
				'paper'  => '#fff9ed',
				'cream'  => '#f8f1e4',
				'accent' => '#f7bd2b',
				'hot'    => '#d94132',
				'cool'   => '#0d8275',
				'muted'  => '#6e665d',
			),
			'clean-machine' => array(
				'label'  => __( 'Clean Machine', 'sbc-client-portal' ),
				'ink'    => '#202426',
				'paper'  => '#f7f8f4',
				'cream'  => '#e9eee6',
				'accent' => '#79a66f',
				'hot'    => '#c75d3b',
				'cool'   => '#2f7f8f',
				'muted'  => '#626a63',
			),
			'late-invoice' => array(
				'label'  => __( 'Late Invoice', 'sbc-client-portal' ),
				'ink'    => '#191716',
				'paper'  => '#fbf7f0',
				'cream'  => '#ece2d3',
				'accent' => '#e2ad24',
				'hot'    => '#b7442f',
				'cool'   => '#315d73',
				'muted'  => '#665f58',
			),
			'soft-studio' => array(
				'label'  => __( 'Soft Studio', 'sbc-client-portal' ),
				'ink'    => '#23201f',
				'paper'  => '#fcfbf7',
				'cream'  => '#efebe3',
				'accent' => '#d58a68',
				'hot'    => '#a84f5b',
				'cool'   => '#417b73',
				'muted'  => '#716c65',
			),
		);

		return apply_filters( 'sbcp_branding_presets', $presets );
	}

	/**
	 * Admin menu.
	 */
	public static function register_admin_menu() {
		add_menu_page(
			__( 'Client Portal', 'sbc-client-portal' ),
			__( 'Client Portal', 'sbc-client-portal' ),
			'sbcp_manage_portal',
			'sbcp-portal',
			array( __CLASS__, 'render_admin_dashboard' ),
			'dashicons-location-alt',
			28
		);

		add_submenu_page(
			'sbcp-portal',
			__( 'Maintenance: Access Manager', 'sbc-client-portal' ),
			__( 'Maintenance: Access', 'sbc-client-portal' ),
			'sbcp_assign_access',
			'sbcp-access-manager',
			array( __CLASS__, 'render_access_manager_page' )
		);

		add_submenu_page(
			'sbcp-portal',
			__( 'Maintenance: Portal Settings', 'sbc-client-portal' ),
			__( 'Maintenance: Settings', 'sbc-client-portal' ),
			'sbcp_manage_portal',
			'sbcp-settings',
			array( __CLASS__, 'render_settings_page' )
		);

		add_submenu_page(
			'sbcp-portal',
			__( 'Maintenance: Portal Tools', 'sbc-client-portal' ),
			__( 'Maintenance: Tools', 'sbc-client-portal' ),
			'sbcp_manage_portal',
			'sbcp-tools',
			array( __CLASS__, 'render_tools_page' )
		);
	}

	/**
	 * Register settings.
	 */
	public static function register_settings() {
		register_setting( 'sbcp_settings', self::OPTION_KEY, array( __CLASS__, 'sanitize_options' ) );
	}

	/**
	 * Sanitize settings.
	 *
	 * @param array $input Raw input.
	 */
	public static function sanitize_options( $input ) {
		$defaults = self::defaults();
		$input    = is_array( $input ) ? $input : array();

		return array(
			'brand_name'            => sanitize_text_field( $input['brand_name'] ?? $defaults['brand_name'] ),
			'logo_id'               => absint( $input['logo_id'] ?? 0 ),
			'logo_url'              => esc_url_raw( $input['logo_url'] ?? '' ),
			'theme_preset'          => sanitize_key( $input['theme_preset'] ?? $defaults['theme_preset'] ),
			'primary_color'         => sanitize_hex_color( $input['primary_color'] ?? $defaults['primary_color'] ) ?: $defaults['primary_color'],
			'accent_color'          => sanitize_hex_color( $input['accent_color'] ?? $defaults['accent_color'] ) ?: $defaults['accent_color'],
			'welcome_blurb'         => sanitize_textarea_field( $input['welcome_blurb'] ?? $defaults['welcome_blurb'] ),
			'support_email'         => sanitize_email( $input['support_email'] ?? $defaults['support_email'] ),
			'portal_page_id'        => absint( $input['portal_page_id'] ?? 0 ),
			'intake_form_shortcode' => wp_kses_post( $input['intake_form_shortcode'] ?? '' ),
			'billing_url'           => esc_url_raw( $input['billing_url'] ?? '' ),
			'notifications_enabled' => empty( $input['notifications_enabled'] ) ? 0 : 1,
			'notify_subject_prefix' => sanitize_text_field( $input['notify_subject_prefix'] ?? $defaults['notify_subject_prefix'] ),
		);
	}

	/**
	 * Keep the selected portal page on the plugin's full-width template.
	 *
	 * @param array  $old_value Previous option value.
	 * @param array  $value     New option value.
	 * @param string $option    Option name.
	 */
	public static function sync_portal_page_template( $old_value, $value, $option ) {
		unset( $old_value, $option );

		$page_id = absint( $value['portal_page_id'] ?? 0 );
		if ( $page_id ) {
			update_post_meta( $page_id, '_wp_page_template', self::FULL_WIDTH_TEMPLATE );
		}
	}

	/**
	 * Resolve the primary portal app URL.
	 */
	public static function portal_url( $args = array() ) {
		$options = self::get_options();
		$page_id = absint( $options['portal_page_id'] ?? 0 );
		$url     = $page_id ? get_permalink( $page_id ) : '';

		if ( ! $url ) {
			$url = home_url( '/' );
		}

		return add_query_arg( array_map( 'sanitize_text_field', (array) $args ), $url );
	}

	/**
	 * Render admin dashboard.
	 */
	public static function render_admin_dashboard() {
		$counts = array(
			'clients'      => wp_count_posts( 'sbcp_client' ),
			'projects'     => wp_count_posts( 'sbcp_project' ),
			'deliverables' => wp_count_posts( 'sbcp_deliverable' ),
			'messages'     => wp_count_posts( 'sbcp_message' ),
		);
		$portal_url = self::portal_url();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Client Portal Maintenance', 'sbc-client-portal' ); ?></h1>
			<p><?php esc_html_e( 'The portal app is the primary workspace. These wp-admin screens are the maintenance bay for raw records, recovery, and troubleshooting.', 'sbc-client-portal' ); ?></p>
			<p>
				<a class="button button-primary button-hero" href="<?php echo esc_url( $portal_url ); ?>"><?php esc_html_e( 'Open portal app', 'sbc-client-portal' ); ?></a>
				<a class="button button-hero" href="<?php echo esc_url( self::portal_url( array( 'sbcp_view' => 'operations' ) ) ); ?>"><?php esc_html_e( 'Open operations settings', 'sbc-client-portal' ); ?></a>
			</p>
			<div style="display:grid;grid-template-columns:repeat(4,minmax(160px,1fr));gap:12px;max-width:900px;margin:24px 0;">
				<?php foreach ( $counts as $label => $count ) : ?>
					<div style="background:#fff;border:1px solid #ccd0d4;padding:18px;">
						<strong style="display:block;font-size:28px;"><?php echo esc_html( (string) ( $count->publish ?? 0 ) ); ?></strong>
						<span><?php echo esc_html( ucwords( $label ) ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
			<h2><?php esc_html_e( 'Maintenance shortcuts', 'sbc-client-portal' ); ?></h2>
			<p><?php esc_html_e( 'Use these when you need low-level access. Day-to-day work should move through the portal app interface.', 'sbc-client-portal' ); ?></p>
			<p>
				<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=sbcp_client' ) ); ?>"><?php esc_html_e( 'Raw add client', 'sbc-client-portal' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=sbcp_project' ) ); ?>"><?php esc_html_e( 'Raw add project', 'sbc-client-portal' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=sbcp-access-manager' ) ); ?>"><?php esc_html_e( 'Maintenance access manager', 'sbc-client-portal' ); ?></a>
				<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=sbcp-settings' ) ); ?>"><?php esc_html_e( 'Maintenance settings', 'sbc-client-portal' ); ?></a>
			</p>
		</div>
		<?php
	}

	/**
	 * Render the controller access manager.
	 */
	public static function render_access_manager_page() {
		if ( ! current_user_can( 'sbcp_assign_access' ) ) {
			wp_die( esc_html__( 'You do not have permission to assign portal access.', 'sbc-client-portal' ) );
		}

		$clients       = self::get_all_clients();
		$selected_id   = absint( $_GET['client_id'] ?? ( $clients[0]->ID ?? 0 ) );
		$selected      = $selected_id ? get_post( $selected_id ) : null;
		$client_users  = $selected ? self::get_ids_meta( $selected_id, '_sbcp_client_user_ids' ) : array();
		$team_users    = $selected ? self::get_ids_meta( $selected_id, '_sbcp_team_user_ids' ) : array();
		$client_people = self::get_access_manager_users( array( 'sbcp_client', 'sbcp_observer', 'subscriber' ) );
		$team_people   = self::get_access_manager_users( array( 'sbcp_controller', 'sbcp_creative', 'administrator', 'editor' ) );
		$projects      = self::get_access_manager_projects();
		$linked        = $selected ? self::get_projects_for_client( $selected_id ) : array();
		$linked_ids    = wp_list_pluck( $linked, 'ID' );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Access Manager', 'sbc-client-portal' ); ?></h1>
			<p><?php esc_html_e( 'Assign client users, creative team members, and project access from one controller-friendly screen.', 'sbc-client-portal' ); ?></p>

			<?php if ( isset( $_GET['sbcp_access_saved'] ) ) : ?>
				<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Access updated.', 'sbc-client-portal' ); ?></p></div>
			<?php endif; ?>

			<?php if ( empty( $clients ) ) : ?>
				<div class="notice notice-info"><p><?php esc_html_e( 'Create a client first, then come back here to assign access.', 'sbc-client-portal' ); ?></p></div>
				<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'post-new.php?post_type=sbcp_client' ) ); ?>"><?php esc_html_e( 'Add client', 'sbc-client-portal' ); ?></a></p>
			<?php else : ?>
				<form method="get" style="margin:20px 0;">
					<input type="hidden" name="page" value="sbcp-access-manager">
					<label for="sbcp-access-client"><strong><?php esc_html_e( 'Client', 'sbc-client-portal' ); ?></strong></label>
					<select id="sbcp-access-client" name="client_id">
						<?php foreach ( $clients as $client ) : ?>
							<option value="<?php echo esc_attr( (string) $client->ID ); ?>" <?php selected( $selected_id, $client->ID ); ?>><?php echo esc_html( get_the_title( $client ) ); ?></option>
						<?php endforeach; ?>
					</select>
					<?php submit_button( __( 'Load client', 'sbc-client-portal' ), 'secondary', '', false ); ?>
				</form>

				<?php if ( $selected && 'sbcp_client' === $selected->post_type ) : ?>
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<input type="hidden" name="action" value="sbcp_save_access">
						<input type="hidden" name="client_id" value="<?php echo esc_attr( (string) $selected_id ); ?>">
						<?php wp_nonce_field( 'sbcp_save_access_' . $selected_id ); ?>

						<div style="display:grid;grid-template-columns:minmax(260px,1fr) minmax(260px,1fr);gap:18px;max-width:1180px;">
							<section class="card" style="max-width:none;">
								<h2><?php esc_html_e( 'Client Users', 'sbc-client-portal' ); ?></h2>
								<p><?php esc_html_e( 'These users can see this client and linked projects in the client-facing portal.', 'sbc-client-portal' ); ?></p>
								<?php self::render_access_user_checkboxes( 'client_user_ids', $client_people, $client_users ); ?>
								<p><a href="<?php echo esc_url( admin_url( 'user-new.php' ) ); ?>"><?php esc_html_e( 'Add a user', 'sbc-client-portal' ); ?></a></p>
							</section>

							<section class="card" style="max-width:none;">
								<h2><?php esc_html_e( 'Assigned Creative Team', 'sbc-client-portal' ); ?></h2>
								<p><?php esc_html_e( 'These users can see this client, join client/team threads, and work on linked projects.', 'sbc-client-portal' ); ?></p>
								<?php self::render_access_user_checkboxes( 'team_user_ids', $team_people, $team_users ); ?>
							</section>
						</div>

						<section class="card" style="max-width:1180px;margin-top:18px;">
							<h2><?php esc_html_e( 'Projects', 'sbc-client-portal' ); ?></h2>
							<p><?php esc_html_e( 'Checked projects are linked to this client. You can also copy the client team onto selected projects.', 'sbc-client-portal' ); ?></p>
							<label style="display:block;margin:10px 0 16px;">
								<input type="checkbox" name="sync_project_team" value="1" checked>
								<?php esc_html_e( 'Apply assigned creative team to selected projects', 'sbc-client-portal' ); ?>
							</label>
							<label style="display:block;margin:0 0 16px;">
								<input type="checkbox" name="unlink_removed_projects" value="1">
								<?php esc_html_e( 'Unlink currently assigned projects that are unchecked', 'sbc-client-portal' ); ?>
							</label>

							<?php if ( empty( $projects ) ) : ?>
								<p><?php esc_html_e( 'No projects exist yet.', 'sbc-client-portal' ); ?></p>
							<?php else : ?>
								<table class="widefat striped">
									<thead>
										<tr>
											<th scope="col"><?php esc_html_e( 'Link', 'sbc-client-portal' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Project', 'sbc-client-portal' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Current Client', 'sbc-client-portal' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Team', 'sbc-client-portal' ); ?></th>
											<th scope="col"><?php esc_html_e( 'Status', 'sbc-client-portal' ); ?></th>
										</tr>
									</thead>
									<tbody>
										<?php foreach ( $projects as $project ) : ?>
											<?php
											$current_client_id = (int) self::get_meta( $project->ID, '_sbcp_client_id', 0 );
											$project_team_ids  = self::get_ids_meta( $project->ID, '_sbcp_team_user_ids' );
											?>
											<tr>
												<td><input type="checkbox" name="project_ids[]" value="<?php echo esc_attr( (string) $project->ID ); ?>" <?php checked( in_array( (int) $project->ID, $linked_ids, true ) ); ?>></td>
												<td><a href="<?php echo esc_url( get_edit_post_link( $project->ID ) ); ?>"><?php echo esc_html( get_the_title( $project ) ); ?></a></td>
												<td><?php echo $current_client_id ? esc_html( get_the_title( $current_client_id ) ) : esc_html__( 'None', 'sbc-client-portal' ); ?></td>
												<td><?php echo esc_html( self::user_names_for_ids( $project_team_ids ) ?: __( 'None', 'sbc-client-portal' ) ); ?></td>
												<td><?php echo esc_html( self::pretty_status( self::get_meta( $project->ID, '_sbcp_status', 'queued' ) ) ); ?></td>
											</tr>
										<?php endforeach; ?>
									</tbody>
								</table>
							<?php endif; ?>
						</section>

						<section class="card" style="max-width:1180px;margin-top:18px;">
							<h2><?php esc_html_e( 'Access Summary', 'sbc-client-portal' ); ?></h2>
							<ul>
								<li><?php echo esc_html( sprintf( __( '%d client user(s) assigned.', 'sbc-client-portal' ), count( $client_users ) ) ); ?></li>
								<li><?php echo esc_html( sprintf( __( '%d creative team member(s) assigned.', 'sbc-client-portal' ), count( $team_users ) ) ); ?></li>
								<li><?php echo esc_html( sprintf( __( '%d linked project(s).', 'sbc-client-portal' ), count( $linked_ids ) ) ); ?></li>
							</ul>
						</section>

						<?php submit_button( __( 'Save access', 'sbc-client-portal' ), 'primary large' ); ?>
					</form>
				<?php endif; ?>
			<?php endif; ?>
		</div>
		<?php
	}

	/**
	 * Save access assignments from Access Manager.
	 */
	public static function handle_save_access() {
		$client_id = absint( $_POST['client_id'] ?? 0 );

		if ( ! current_user_can( 'sbcp_assign_access' ) || ! $client_id || ! check_admin_referer( 'sbcp_save_access_' . $client_id ) ) {
			wp_die( esc_html__( 'You do not have permission to update portal access.', 'sbc-client-portal' ) );
		}

		$client = get_post( $client_id );
		if ( ! $client || 'sbcp_client' !== $client->post_type ) {
			wp_die( esc_html__( 'Invalid portal client.', 'sbc-client-portal' ) );
		}

		$client_user_ids = self::sanitize_id_list( $_POST['client_user_ids'] ?? array() );
		$team_user_ids   = self::sanitize_id_list( $_POST['team_user_ids'] ?? array() );
		$project_ids     = self::sanitize_id_list( $_POST['project_ids'] ?? array() );

		update_post_meta( $client_id, '_sbcp_client_user_ids', $client_user_ids );
		update_post_meta( $client_id, '_sbcp_team_user_ids', $team_user_ids );

		foreach ( $project_ids as $project_id ) {
			if ( 'sbcp_project' !== get_post_type( $project_id ) ) {
				continue;
			}

			update_post_meta( $project_id, '_sbcp_client_id', $client_id );

			if ( ! empty( $_POST['sync_project_team'] ) ) {
				update_post_meta( $project_id, '_sbcp_team_user_ids', $team_user_ids );
			}
		}

		if ( ! empty( $_POST['unlink_removed_projects'] ) ) {
			foreach ( self::get_projects_for_client( $client_id ) as $project ) {
				if ( ! in_array( (int) $project->ID, $project_ids, true ) ) {
					delete_post_meta( $project->ID, '_sbcp_client_id' );
				}
			}
		}

		/**
		 * Fires after client access assignments are saved.
		 *
		 * @param int   $client_id       Client post ID.
		 * @param array $client_user_ids Assigned client-facing user IDs.
		 * @param array $team_user_ids   Assigned internal team user IDs.
		 * @param array $project_ids     Linked project IDs.
		 */
		do_action( 'sbcp_access_saved', $client_id, $client_user_ids, $team_user_ids, $project_ids );

		wp_safe_redirect(
			add_query_arg(
				array(
					'page'              => 'sbcp-access-manager',
					'client_id'         => $client_id,
					'sbcp_access_saved' => 1,
				),
				admin_url( 'admin.php' )
			)
		);
		exit;
	}

	/**
	 * Render a checkbox list for access-manager users.
	 */
	private static function render_access_user_checkboxes( $name, $users, $selected_ids ) {
		if ( empty( $users ) ) {
			echo '<p>' . esc_html__( 'No matching users found.', 'sbc-client-portal' ) . '</p>';
			return;
		}
		?>
		<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(220px,1fr));gap:8px 14px;max-height:320px;overflow:auto;padding:8px;border:1px solid #dcdcde;background:#fff;">
			<?php foreach ( $users as $user ) : ?>
				<label>
					<input type="checkbox" name="<?php echo esc_attr( $name ); ?>[]" value="<?php echo esc_attr( (string) $user->ID ); ?>" <?php checked( in_array( (int) $user->ID, $selected_ids, true ) ); ?>>
					<?php echo esc_html( $user->display_name ); ?>
					<small style="display:block;margin-left:24px;color:#646970;"><?php echo esc_html( $user->user_email ); ?></small>
				</label>
			<?php endforeach; ?>
		</div>
		<?php
	}

	/**
	 * Get all clients for admin selectors.
	 */
	private static function get_all_clients() {
		return get_posts(
			array(
				'post_type'      => 'sbcp_client',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);
	}

	/**
	 * Get users for access-manager panels.
	 */
	private static function get_access_manager_users( $roles ) {
		$users = get_users(
			array(
				'role__in' => $roles,
				'orderby'  => 'display_name',
				'order'    => 'ASC',
			)
		);

		return apply_filters( 'sbcp_access_manager_users', $users, $roles );
	}

	/**
	 * Get projects for access-manager project linking.
	 */
	private static function get_access_manager_projects() {
		$projects = get_posts(
			array(
				'post_type'      => 'sbcp_project',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
			)
		);

		return apply_filters( 'sbcp_access_manager_projects', $projects );
	}

	/**
	 * Get projects linked to a client.
	 */
	private static function get_projects_for_client( $client_id ) {
		return get_posts(
			array(
				'post_type'      => 'sbcp_project',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'meta_query'     => array(
					array(
						'key'   => '_sbcp_client_id',
						'value' => (int) $client_id,
					),
				),
			)
		);
	}

	/**
	 * Create readable user names from IDs.
	 */
	private static function user_names_for_ids( $user_ids ) {
		$names = array();
		foreach ( array_filter( array_map( 'absint', (array) $user_ids ) ) as $user_id ) {
			$user = get_userdata( $user_id );
			if ( $user ) {
				$names[] = $user->display_name;
			}
		}

		return implode( ', ', $names );
	}

	/**
	 * Sanitize submitted ID arrays.
	 */
	private static function sanitize_id_list( $value ) {
		$value = is_array( $value ) ? wp_unslash( $value ) : array();
		return array_values( array_unique( array_filter( array_map( 'absint', $value ) ) ) );
	}

	/**
	 * Render settings page.
	 */
	public static function render_settings_page() {
		$options = self::get_options();
		$presets = self::presets();
		$pages   = get_pages();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Portal Settings', 'sbc-client-portal' ); ?></h1>
			<form method="post" action="options.php">
				<?php settings_fields( 'sbcp_settings' ); ?>
				<table class="form-table" role="presentation">
					<tr>
						<th scope="row"><label for="sbcp-brand-name"><?php esc_html_e( 'Brand name', 'sbc-client-portal' ); ?></label></th>
						<td><input id="sbcp-brand-name" class="regular-text" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[brand_name]" value="<?php echo esc_attr( $options['brand_name'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-logo-url"><?php esc_html_e( 'Logo URL', 'sbc-client-portal' ); ?></label></th>
						<td>
							<input id="sbcp-logo-url" type="url" class="large-text" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[logo_url]" value="<?php echo esc_attr( $options['logo_url'] ); ?>" placeholder="https://">
							<p class="description"><?php esc_html_e( 'Optional. Leave blank to use the bold initials mark.', 'sbc-client-portal' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-theme-preset"><?php esc_html_e( 'Theme preset', 'sbc-client-portal' ); ?></label></th>
						<td>
							<select id="sbcp-theme-preset" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[theme_preset]">
								<?php foreach ( $presets as $key => $preset ) : ?>
									<option value="<?php echo esc_attr( $key ); ?>" <?php selected( $options['theme_preset'], $key ); ?>><?php echo esc_html( $preset['label'] ); ?></option>
								<?php endforeach; ?>
							</select>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-primary-color"><?php esc_html_e( 'Primary color override', 'sbc-client-portal' ); ?></label></th>
						<td><input id="sbcp-primary-color" type="color" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[primary_color]" value="<?php echo esc_attr( $options['primary_color'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-accent-color"><?php esc_html_e( 'Accent color override', 'sbc-client-portal' ); ?></label></th>
						<td><input id="sbcp-accent-color" type="color" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[accent_color]" value="<?php echo esc_attr( $options['accent_color'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-welcome-blurb"><?php esc_html_e( 'Welcome copy', 'sbc-client-portal' ); ?></label></th>
						<td><textarea id="sbcp-welcome-blurb" class="large-text" rows="3" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[welcome_blurb]"><?php echo esc_textarea( $options['welcome_blurb'] ); ?></textarea></td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-support-email"><?php esc_html_e( 'Support email', 'sbc-client-portal' ); ?></label></th>
						<td><input id="sbcp-support-email" type="email" class="regular-text" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[support_email]" value="<?php echo esc_attr( $options['support_email'] ); ?>"></td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-portal-page"><?php esc_html_e( 'Portal page', 'sbc-client-portal' ); ?></label></th>
						<td>
							<select id="sbcp-portal-page" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[portal_page_id]">
								<option value="0"><?php esc_html_e( 'Select a page', 'sbc-client-portal' ); ?></option>
								<?php foreach ( $pages as $page ) : ?>
									<option value="<?php echo esc_attr( (string) $page->ID ); ?>" <?php selected( (int) $options['portal_page_id'], (int) $page->ID ); ?>><?php echo esc_html( $page->post_title ); ?></option>
								<?php endforeach; ?>
							</select>
							<p class="description"><?php esc_html_e( 'Recommended: use the Client Portal Full Width page template. Saving this setting assigns that template automatically.', 'sbc-client-portal' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-intake-form"><?php esc_html_e( 'Intake form shortcode', 'sbc-client-portal' ); ?></label></th>
						<td>
							<input id="sbcp-intake-form" class="large-text" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[intake_form_shortcode]" value="<?php echo esc_attr( $options['intake_form_shortcode'] ); ?>" placeholder="[formidable id=1]">
							<p class="description"><?php esc_html_e( 'Optional. Works with Formidable Forms, Gravity Forms, WPForms, or any shortcode-based form plugin.', 'sbc-client-portal' ); ?></p>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-billing-url"><?php esc_html_e( 'Billing URL', 'sbc-client-portal' ); ?></label></th>
						<td><input id="sbcp-billing-url" type="url" class="large-text" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[billing_url]" value="<?php echo esc_attr( $options['billing_url'] ); ?>" placeholder="https://"></td>
					</tr>
					<tr>
						<th scope="row"><?php esc_html_e( 'Email notifications', 'sbc-client-portal' ); ?></th>
						<td>
							<label>
								<input type="checkbox" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[notifications_enabled]" value="1" <?php checked( ! empty( $options['notifications_enabled'] ) ); ?>>
								<?php esc_html_e( 'Send basic portal emails for new messages, uploads, and deliverable decisions.', 'sbc-client-portal' ); ?>
							</label>
						</td>
					</tr>
					<tr>
						<th scope="row"><label for="sbcp-notify-prefix"><?php esc_html_e( 'Email subject prefix', 'sbc-client-portal' ); ?></label></th>
						<td><input id="sbcp-notify-prefix" class="regular-text" name="<?php echo esc_attr( self::OPTION_KEY ); ?>[notify_subject_prefix]" value="<?php echo esc_attr( $options['notify_subject_prefix'] ); ?>"></td>
					</tr>
				</table>
				<?php submit_button(); ?>
			</form>
		</div>
		<?php
	}

	/**
	 * Available user notification channels.
	 */
	public static function notification_channels() {
		return array(
			'messages'          => __( 'Client/team messages', 'sbc-client-portal' ),
			'internal_messages' => __( 'Internal team messages', 'sbc-client-portal' ),
			'uploads'           => __( 'File uploads', 'sbc-client-portal' ),
			'approvals'         => __( 'Deliverable approvals and revision decisions', 'sbc-client-portal' ),
		);
	}

	/**
	 * Render user notification preferences on profile screens.
	 *
	 * @param WP_User $user User being edited.
	 */
	public static function render_user_notification_fields( $user ) {
		if ( ! current_user_can( 'edit_user', $user->ID ) ) {
			return;
		}

		$preferences = self::get_user_notification_preferences( $user->ID );
		?>
		<h2><?php esc_html_e( 'Client Portal Notifications', 'sbc-client-portal' ); ?></h2>
		<table class="form-table" role="presentation">
			<tr>
				<th scope="row"><?php esc_html_e( 'Email me about', 'sbc-client-portal' ); ?></th>
				<td>
					<?php foreach ( self::notification_channels() as $channel => $label ) : ?>
						<label style="display:block;margin:0 0 8px;">
							<input type="checkbox" name="sbcp_notification_preferences[<?php echo esc_attr( $channel ); ?>]" value="1" <?php checked( ! empty( $preferences[ $channel ] ) ); ?>>
							<?php echo esc_html( $label ); ?>
						</label>
					<?php endforeach; ?>
					<p class="description"><?php esc_html_e( 'These preferences only affect portal-generated emails. Access rules still apply inside the portal.', 'sbc-client-portal' ); ?></p>
				</td>
			</tr>
		</table>
		<?php
	}

	/**
	 * Save user notification preferences.
	 *
	 * @param int $user_id User ID.
	 */
	public static function save_user_notification_fields( $user_id ) {
		if ( ! current_user_can( 'edit_user', $user_id ) ) {
			return;
		}

		$input       = isset( $_POST['sbcp_notification_preferences'] ) && is_array( $_POST['sbcp_notification_preferences'] ) ? wp_unslash( $_POST['sbcp_notification_preferences'] ) : array();
		$preferences = array();

		foreach ( self::notification_channels() as $channel => $label ) {
			unset( $label );
			$preferences[ $channel ] = empty( $input[ $channel ] ) ? 0 : 1;
		}

		update_user_meta( $user_id, '_sbcp_notification_preferences', $preferences );
	}

	/**
	 * Get user notification preferences.
	 */
	public static function get_user_notification_preferences( $user_id ) {
		$preferences = get_user_meta( $user_id, '_sbcp_notification_preferences', true );
		$preferences = is_array( $preferences ) ? $preferences : array();

		return wp_parse_args( $preferences, array_fill_keys( array_keys( self::notification_channels() ), 1 ) );
	}

	/**
	 * Render lightweight tooling for demos and onboarding.
	 */
	public static function render_tools_page() {
		$seeded         = (int) get_option( 'sbcp_demo_seeded', 0 );
		$library_seeded = (int) get_option( 'sbcp_starter_library_seeded', 0 );
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'Portal Tools', 'sbc-client-portal' ); ?></h1>
			<p><?php esc_html_e( 'Use these helpers to get a new portal moving without hand-building every sample record.', 'sbc-client-portal' ); ?></p>

			<div class="card" style="max-width:760px;">
				<h2><?php esc_html_e( 'Demo data', 'sbc-client-portal' ); ?></h2>
				<p><?php esc_html_e( 'Creates one demo client, one project, two deliverables, and a couple of message threads assigned to your current admin user.', 'sbc-client-portal' ); ?></p>
				<?php if ( $seeded ) : ?>
					<p><strong><?php esc_html_e( 'Demo data has already been seeded once.', 'sbc-client-portal' ); ?></strong></p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="sbcp_seed_demo">
					<?php wp_nonce_field( 'sbcp_seed_demo' ); ?>
					<?php submit_button( __( 'Seed demo portal data', 'sbc-client-portal' ), 'primary', 'submit', false ); ?>
				</form>
			</div>

			<div class="card" style="max-width:760px;">
				<h2><?php esc_html_e( 'Starter proposal library', 'sbc-client-portal' ); ?></h2>
				<p><?php esc_html_e( 'Creates reusable proposal sections, contract terms, quote notes, and estimate blocks based on proven small-agency project patterns.', 'sbc-client-portal' ); ?></p>
				<p><?php esc_html_e( 'Starter contract language is plain-English scaffolding and should be reviewed for your business, state, and client relationship before use.', 'sbc-client-portal' ); ?></p>
				<?php if ( $library_seeded ) : ?>
					<p><strong><?php esc_html_e( 'Starter library content has already been seeded once.', 'sbc-client-portal' ); ?></strong></p>
				<?php endif; ?>
				<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
					<input type="hidden" name="action" value="sbcp_seed_starter_library">
					<?php wp_nonce_field( 'sbcp_seed_starter_library' ); ?>
					<?php submit_button( __( 'Seed starter proposal library', 'sbc-client-portal' ), 'primary', 'submit', false ); ?>
				</form>
			</div>
		</div>
		<?php
	}

	/**
	 * Seed demo content for a fresh portal.
	 */
	public static function handle_seed_demo() {
		if ( ! current_user_can( 'sbcp_manage_portal' ) || ! check_admin_referer( 'sbcp_seed_demo' ) ) {
			wp_die( esc_html__( 'You do not have permission to seed portal data.', 'sbc-client-portal' ) );
		}

		$user_id   = get_current_user_id();
		$client_id = wp_insert_post(
			array(
				'post_type'    => 'sbcp_client',
				'post_status'  => 'publish',
				'post_title'   => __( 'Demo Client: Better Bike Shop', 'sbc-client-portal' ),
				'post_content' => __( 'A friendly local business that needs cleaner campaign planning, launch assets, and a calmer approval path.', 'sbc-client-portal' ),
			)
		);

		if ( $client_id && ! is_wp_error( $client_id ) ) {
			update_post_meta( $client_id, '_sbcp_status', 'active' );
			update_post_meta( $client_id, '_sbcp_team_user_ids', array( $user_id ) );
		}

		$project_id = wp_insert_post(
			array(
				'post_type'    => 'sbcp_project',
				'post_status'  => 'publish',
				'post_title'   => __( 'Spring Tune-Up Campaign', 'sbc-client-portal' ),
				'post_content' => __( 'Build a compact campaign route: landing page copy, three social concepts, email copy, and a tidy launch checklist.', 'sbc-client-portal' ),
				'post_author'  => $user_id,
			)
		);

		if ( $project_id && ! is_wp_error( $project_id ) ) {
			update_post_meta( $project_id, '_sbcp_client_id', $client_id );
			update_post_meta( $project_id, '_sbcp_team_user_ids', array( $user_id ) );
			update_post_meta( $project_id, '_sbcp_status', 'in-motion' );
			update_post_meta( $project_id, '_sbcp_due_date', gmdate( 'Y-m-d', strtotime( '+21 days' ) ) );
		}

		$deliverables = array(
			array(
				'title'  => __( 'Landing page wire copy', 'sbc-client-portal' ),
				'status' => 'ready-review',
				'due'    => '+7 days',
			),
			array(
				'title'  => __( 'Social launch mini-kit', 'sbc-client-portal' ),
				'status' => 'drafting',
				'due'    => '+14 days',
			),
		);

		foreach ( $deliverables as $deliverable ) {
			$deliverable_id = wp_insert_post(
				array(
					'post_type'    => 'sbcp_deliverable',
					'post_status'  => 'publish',
					'post_title'   => $deliverable['title'],
					'post_content' => __( 'Demo deliverable record. Swap this with the real asset notes when the work is ready for review.', 'sbc-client-portal' ),
					'post_author'  => $user_id,
				)
			);

			if ( $deliverable_id && ! is_wp_error( $deliverable_id ) ) {
				update_post_meta( $deliverable_id, '_sbcp_project_id', $project_id );
				update_post_meta( $deliverable_id, '_sbcp_status', $deliverable['status'] );
				update_post_meta( $deliverable_id, '_sbcp_approval_status', 'pending' );
				update_post_meta( $deliverable_id, '_sbcp_due_date', gmdate( 'Y-m-d', strtotime( $deliverable['due'] ) ) );
			}
		}

		$message_id = wp_insert_post(
			array(
				'post_type'    => 'sbcp_message',
				'post_status'  => 'publish',
				'post_title'   => __( 'Welcome to the route', 'sbc-client-portal' ),
				'post_content' => __( 'Demo note: this thread is where the client and assigned team keep project context together.', 'sbc-client-portal' ),
				'post_author'  => $user_id,
			)
		);

		if ( $message_id && ! is_wp_error( $message_id ) ) {
			update_post_meta( $message_id, '_sbcp_context', 'client' );
			update_post_meta( $message_id, '_sbcp_client_id', $client_id );
			update_post_meta( $message_id, '_sbcp_project_id', $project_id );
		}

		$internal_id = wp_insert_post(
			array(
				'post_type'    => 'sbcp_message',
				'post_status'  => 'publish',
				'post_title'   => __( 'Internal capacity check', 'sbc-client-portal' ),
				'post_content' => __( 'Demo note: use internal threads for staffing, handoffs, and the stuff clients do not need to sort through.', 'sbc-client-portal' ),
				'post_author'  => $user_id,
			)
		);

		if ( $internal_id && ! is_wp_error( $internal_id ) ) {
			update_post_meta( $internal_id, '_sbcp_context', 'internal' );
		}

		update_option( 'sbcp_demo_seeded', 1 );

		wp_safe_redirect( add_query_arg( 'sbcp_seeded', '1', admin_url( 'admin.php?page=sbcp-tools' ) ) );
		exit;
	}

	/**
	 * Seed reusable proposal, contract, quote, and estimate starter content.
	 */
	public static function handle_seed_starter_library() {
		if ( ! current_user_can( 'sbcp_manage_portal' ) || ! check_admin_referer( 'sbcp_seed_starter_library' ) ) {
			wp_die( esc_html__( 'You do not have permission to seed starter library content.', 'sbc-client-portal' ) );
		}

		$user_id = get_current_user_id();

		foreach ( self::starter_library_items() as $item ) {
			$existing = self::seeded_post_id( 'sbcp_library_item', $item['key'] );
			$post_id  = $existing ? $existing : wp_insert_post(
				array(
					'post_type'    => 'sbcp_library_item',
					'post_status'  => 'publish',
					'post_title'   => $item['title'],
					'post_content' => $item['content'],
					'post_author'  => $user_id,
				)
			);

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_sbcp_seed_key', $item['key'] );
				update_post_meta( $post_id, '_sbcp_library_type', $item['type'] );
				update_post_meta( $post_id, '_sbcp_status', 'active' );
			}
		}

		foreach ( self::starter_estimate_blocks() as $block ) {
			$existing = self::seeded_post_id( 'sbcp_estimate_block', $block['key'] );
			$post_id  = $existing ? $existing : wp_insert_post(
				array(
					'post_type'    => 'sbcp_estimate_block',
					'post_status'  => 'publish',
					'post_title'   => $block['title'],
					'post_content' => $block['internal_notes'],
					'post_author'  => $user_id,
				)
			);

			if ( $post_id && ! is_wp_error( $post_id ) ) {
				update_post_meta( $post_id, '_sbcp_seed_key', $block['key'] );
				update_post_meta( $post_id, '_sbcp_category', $block['category'] );
				update_post_meta( $post_id, '_sbcp_client_label', $block['client_label'] );
				update_post_meta( $post_id, '_sbcp_rate', $block['rate'] );
				update_post_meta( $post_id, '_sbcp_simple_units', $block['simple_units'] );
				update_post_meta( $post_id, '_sbcp_standard_units', $block['standard_units'] );
				update_post_meta( $post_id, '_sbcp_custom_units', $block['custom_units'] );
				update_post_meta( $post_id, '_sbcp_status', 'active' );
			}
		}

		update_option( 'sbcp_starter_library_seeded', 1 );

		wp_safe_redirect( add_query_arg( 'sbcp_library_seeded', '1', admin_url( 'admin.php?page=sbcp-tools' ) ) );
		exit;
	}

	/**
	 * Find content that was previously created by a seed routine.
	 */
	private static function seeded_post_id( $post_type, $seed_key ) {
		$posts = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'any',
				'posts_per_page' => 1,
				'fields'         => 'ids',
				'meta_key'       => '_sbcp_seed_key',
				'meta_value'     => sanitize_key( $seed_key ),
			)
		);

		return ! empty( $posts ) ? (int) $posts[0] : 0;
	}

	/**
	 * Starter library copy distilled from prior proposal examples.
	 */
	public static function starter_library_items() {
		return array(
			array(
				'key'     => 'proposal-intro-calm-custom-web-project',
				'type'    => 'proposal-section',
				'title'   => __( 'Proposal Intro: Calm Custom Web Project', 'sbc-client-portal' ),
				'content' => '<p>Thank you for considering us for this project. This proposal outlines a custom website plan built around your goals, your audience, and the way your team actually works.</p><p>The goal is not just a polished launch. The goal is a site your team can maintain, extend, and trust after launch without needing a developer for every ordinary update.</p>',
			),
			array(
				'key'     => 'about-agency-expertise-without-fluff',
				'type'    => 'boilerplate',
				'title'   => __( 'About: Experienced, Collaborative, Plain-English', 'sbc-client-portal' ),
				'content' => '<p>We build thoughtful digital tools for organizations that need design, technology, and communication to work together. Our work combines strategy, user experience, accessible design, and practical WordPress development.</p><p>We listen closely, explain tradeoffs clearly, and design systems that can grow with your organization instead of locking you into one fragile version of a website.</p>',
			),
			array(
				'key'     => 'process-discovery-strategy',
				'type'    => 'process',
				'title'   => __( 'Process: Discovery and Strategy', 'sbc-client-portal' ),
				'content' => '<p>We begin by clarifying the audience, goals, current pain points, content needs, and success measures. Depending on scope, this may include stakeholder interviews, analytics review, content audit, user journeys, personas, or sitemap planning.</p><p>This phase keeps the project from solving the wrong problem beautifully.</p>',
			),
			array(
				'key'     => 'process-design-system-planning',
				'type'    => 'process',
				'title'   => __( 'Process: Design System and Planning', 'sbc-client-portal' ),
				'content' => '<p>Instead of designing only one page at a time, we define reusable layouts, patterns, styles, and rules. This creates a more flexible site and makes future pages, campaigns, and special initiatives easier to build.</p><p>Design decisions are documented so the system stays consistent after launch.</p>',
			),
			array(
				'key'     => 'process-development-accessible-wordpress',
				'type'    => 'process',
				'title'   => __( 'Process: Development', 'sbc-client-portal' ),
				'content' => '<p>Development happens in a staging environment so the team can review progress before launch. We build with maintainability, accessibility, performance, security, and responsive behavior in mind.</p><p>Where possible, we use WordPress-native structures so the site is easy to edit and extend without creating unnecessary technical debt.</p>',
			),
			array(
				'key'     => 'process-qa-launch-training',
				'type'    => 'process',
				'title'   => __( 'Process: QA, Launch, and Training', 'sbc-client-portal' ),
				'content' => '<p>Before launch, we test key pages, forms, responsive layouts, browser behavior, accessibility details, and editing workflows. After approval, we coordinate deployment and confirm the live site is working as expected.</p><p>Training and documentation are included so your team can manage the site with confidence.</p>',
			),
			array(
				'key'     => 'scope-custom-wordpress-website',
				'type'    => 'service',
				'title'   => __( 'Scope: Custom WordPress Website', 'sbc-client-portal' ),
				'content' => '<ul><li>Custom WordPress website tailored to project goals and audience needs.</li><li>Responsive layouts for modern desktop, tablet, and mobile screens.</li><li>Reusable content structures, patterns, or blocks as needed.</li><li>Core pages, navigation, forms, and content entry support as defined in the estimate.</li><li>Accessibility, performance, and security-minded implementation.</li><li>Training and handoff documentation.</li></ul>',
			),
			array(
				'key'     => 'quote-note-not-included',
				'type'    => 'quote-note',
				'title'   => __( 'Quote Note: Common Items Not Included', 'sbc-client-portal' ),
				'content' => '<p>Unless listed in the scope, this estimate does not include domain registration, hosting fees, paid plugin licenses, third-party subscriptions, copywriting, photography, video production, legal review, or ongoing maintenance after the included support period.</p>',
			),
			array(
				'key'     => 'payment-schedule-30-20-40-10',
				'type'    => 'payment-term',
				'title'   => __( 'Payment Schedule: 30 / 20 / 40 / 10', 'sbc-client-portal' ),
				'content' => '<p>A typical project payment schedule is 30% due at contract approval, 20% due at design approval, 40% due when development is substantially complete or training begins, and 10% due at launch. Alternate schedules can be agreed to in writing before the contract is signed.</p>',
			),
			array(
				'key'     => 'contract-scope-changes',
				'type'    => 'contract-term',
				'title'   => __( 'Contract Term: Scope Changes', 'sbc-client-portal' ),
				'content' => '<p>The agreed project scope is defined by the proposal, estimate, and any attached statement of work. Requests outside that scope may affect cost, timeline, or both. Additional work will be discussed and approved in writing before it is started.</p>',
			),
			array(
				'key'     => 'contract-client-responsibilities',
				'type'    => 'contract-term',
				'title'   => __( 'Contract Term: Client Responsibilities', 'sbc-client-portal' ),
				'content' => '<p>The client agrees to provide timely feedback, required content, account access, brand assets, approvals, and a primary point of contact. Delays in client-provided materials or approvals may shift the project timeline.</p>',
			),
			array(
				'key'     => 'contract-revisions-approvals',
				'type'    => 'contract-term',
				'title'   => __( 'Contract Term: Revisions and Approvals', 'sbc-client-portal' ),
				'content' => '<p>Reasonable revisions are included as described in the proposal. To keep the project moving, feedback should be consolidated when possible. Once a deliverable is approved, later changes may be treated as new work if they require rework of already-approved direction.</p>',
			),
			array(
				'key'     => 'contract-rights-portfolio',
				'type'    => 'contract-term',
				'title'   => __( 'Contract Term: Rights and Portfolio Use', 'sbc-client-portal' ),
				'content' => '<p>Client-provided materials remain the client\'s property. After full payment, the client receives rights to the final approved work created for the project, except for third-party tools, licenses, reusable internal methods, or pre-existing materials. The agency may reference the completed work in its portfolio unless otherwise agreed in writing.</p>',
			),
			array(
				'key'     => 'contract-cancellation',
				'type'    => 'contract-term',
				'title'   => __( 'Contract Term: Cancellation', 'sbc-client-portal' ),
				'content' => '<p>Either party may end the project in writing. If the project ends early, the client is responsible for approved work completed, work in progress, and non-cancelable expenses through the termination date. Any unused prepaid balance will be handled according to the agreed payment terms.</p>',
			),
			array(
				'key'     => 'contract-warranty-support',
				'type'    => 'contract-term',
				'title'   => __( 'Contract Term: Warranty and Support', 'sbc-client-portal' ),
				'content' => '<p>After launch, the included support period covers bug fixes for work delivered as part of this project. It does not include new features, content updates, third-party service changes, hosting problems, or issues caused by changes made outside the project team.</p>',
			),
			array(
				'key'     => 'contract-limitation-liability',
				'type'    => 'contract-term',
				'title'   => __( 'Contract Term: Limitation of Liability', 'sbc-client-portal' ),
				'content' => '<p>To the fullest extent allowed by law, the agency is not responsible for indirect, incidental, special, or consequential damages. The agency\'s total liability for the project is limited to the fees paid by the client for the services giving rise to the claim.</p>',
			),
		);
	}

	/**
	 * Starter estimate blocks distilled into half-day quote building blocks.
	 */
	public static function starter_estimate_blocks() {
		return array(
			array( 'key' => 'estimate-discovery-research', 'title' => __( 'Discovery research and synthesis', 'sbc-client-portal' ), 'category' => 'Strategy', 'client_label' => __( 'Discovery research and recommendations', 'sbc-client-portal' ), 'simple_units' => '2', 'standard_units' => '5', 'custom_units' => '10', 'rate' => '125', 'internal_notes' => 'Use for interviews, surveys, findings, and decision documentation.' ),
			array( 'key' => 'estimate-content-audit', 'title' => __( 'Content and analytics audit', 'sbc-client-portal' ), 'category' => 'Strategy', 'client_label' => __( 'Content and analytics review', 'sbc-client-portal' ), 'simple_units' => '1', 'standard_units' => '2', 'custom_units' => '4', 'rate' => '125', 'internal_notes' => 'Use for current-site analytics, content inventory, and cleanup recommendations.' ),
			array( 'key' => 'estimate-personas-journey', 'title' => __( 'Personas, sitemap, and user journey', 'sbc-client-portal' ), 'category' => 'Strategy', 'client_label' => __( 'Audience journey and site structure', 'sbc-client-portal' ), 'simple_units' => '1', 'standard_units' => '3', 'custom_units' => '6', 'rate' => '125', 'internal_notes' => 'Use for personas, journey maps, sitemap planning, and navigation decisions.' ),
			array( 'key' => 'estimate-design-system', 'title' => __( 'Design language system', 'sbc-client-portal' ), 'category' => 'Design', 'client_label' => __( 'Reusable design system', 'sbc-client-portal' ), 'simple_units' => '3', 'standard_units' => '8', 'custom_units' => '12', 'rate' => '125', 'internal_notes' => 'Use for visual rules, components, layout patterns, and documentation.' ),
			array( 'key' => 'estimate-global-layout-design', 'title' => __( 'Global layout and style design', 'sbc-client-portal' ), 'category' => 'Design', 'client_label' => __( 'Website layout and visual design', 'sbc-client-portal' ), 'simple_units' => '3', 'standard_units' => '5', 'custom_units' => '10', 'rate' => '125', 'internal_notes' => 'Use for page layouts, navigation direction, and responsive design decisions.' ),
			array( 'key' => 'estimate-wp-setup', 'title' => __( 'WordPress setup and staging workflow', 'sbc-client-portal' ), 'category' => 'Development', 'client_label' => __( 'Website setup and staging environment', 'sbc-client-portal' ), 'simple_units' => '1', 'standard_units' => '2', 'custom_units' => '4', 'rate' => '125', 'internal_notes' => 'Use for local setup, repository, staging, deployment path, and baseline configuration.' ),
			array( 'key' => 'estimate-theme-development', 'title' => __( 'Theme development and core templates', 'sbc-client-portal' ), 'category' => 'Development', 'client_label' => __( 'Custom website development', 'sbc-client-portal' ), 'simple_units' => '5', 'standard_units' => '10', 'custom_units' => '18', 'rate' => '125', 'internal_notes' => 'Use for theme build, global styles, menus, responsive templates, and interactions.' ),
			array( 'key' => 'estimate-custom-blocks', 'title' => __( 'Custom blocks and content structures', 'sbc-client-portal' ), 'category' => 'Development', 'client_label' => __( 'Custom editing tools and content sections', 'sbc-client-portal' ), 'simple_units' => '2', 'standard_units' => '5', 'custom_units' => '10', 'rate' => '125', 'internal_notes' => 'Use for custom blocks, custom post types, taxonomies, and editable content systems.' ),
			array( 'key' => 'estimate-members-area', 'title' => __( 'Members or client-only area', 'sbc-client-portal' ), 'category' => 'Development', 'client_label' => __( 'Private member/client area', 'sbc-client-portal' ), 'simple_units' => '3', 'standard_units' => '7', 'custom_units' => '14', 'rate' => '125', 'internal_notes' => 'Use for account access, restricted content, messages, groups, or portal-like workflows.' ),
			array( 'key' => 'estimate-forms-automation', 'title' => __( 'Forms, automations, and integrations', 'sbc-client-portal' ), 'category' => 'Development', 'client_label' => __( 'Forms and workflow integrations', 'sbc-client-portal' ), 'simple_units' => '1', 'standard_units' => '4', 'custom_units' => '8', 'rate' => '125', 'internal_notes' => 'Use for forms, notifications, CRM handoff, payment links, and basic automations.' ),
			array( 'key' => 'estimate-content-import', 'title' => __( 'Content import and cleanup', 'sbc-client-portal' ), 'category' => 'Content', 'client_label' => __( 'Content migration and cleanup', 'sbc-client-portal' ), 'simple_units' => '1', 'standard_units' => '4', 'custom_units' => '10', 'rate' => '125', 'internal_notes' => 'Use for core page entry, media cleanup, event/news imports, and content formatting.' ),
			array( 'key' => 'estimate-qa-accessibility', 'title' => __( 'QA, accessibility, and responsive testing', 'sbc-client-portal' ), 'category' => 'Launch', 'client_label' => __( 'Quality assurance and accessibility testing', 'sbc-client-portal' ), 'simple_units' => '2', 'standard_units' => '5', 'custom_units' => '10', 'rate' => '125', 'internal_notes' => 'Use for bug testing, browser checks, mobile review, accessibility passes, and refinements.' ),
			array( 'key' => 'estimate-launch-deployment', 'title' => __( 'Launch and deployment', 'sbc-client-portal' ), 'category' => 'Launch', 'client_label' => __( 'Launch coordination and deployment', 'sbc-client-portal' ), 'simple_units' => '1', 'standard_units' => '2', 'custom_units' => '4', 'rate' => '125', 'internal_notes' => 'Use for final backups, DNS/hosting handoff, deployment, and post-launch smoke testing.' ),
			array( 'key' => 'estimate-training-handoff', 'title' => __( 'Training and handoff documentation', 'sbc-client-portal' ), 'category' => 'Launch', 'client_label' => __( 'Training and handoff support', 'sbc-client-portal' ), 'simple_units' => '1', 'standard_units' => '2', 'custom_units' => '4', 'rate' => '125', 'internal_notes' => 'Use for live training, written notes, short video walkthroughs, and editor confidence-building.' ),
		);
	}

	/**
	 * Register portal meta boxes.
	 */
	public static function register_meta_boxes() {
		add_meta_box( 'sbcp-client-access', __( 'Portal Access', 'sbc-client-portal' ), array( __CLASS__, 'render_client_meta_box' ), 'sbcp_client', 'side', 'high' );
		add_meta_box( 'sbcp-project-details', __( 'Project Details', 'sbc-client-portal' ), array( __CLASS__, 'render_project_meta_box' ), 'sbcp_project', 'side', 'high' );
		add_meta_box( 'sbcp-deliverable-details', __( 'Deliverable Details', 'sbc-client-portal' ), array( __CLASS__, 'render_deliverable_meta_box' ), 'sbcp_deliverable', 'side', 'high' );
		add_meta_box( 'sbcp-message-details', __( 'Message Routing', 'sbc-client-portal' ), array( __CLASS__, 'render_message_meta_box' ), 'sbcp_message', 'side', 'high' );
		add_meta_box( 'sbcp-business-details', __( 'Client / Project Routing', 'sbc-client-portal' ), array( __CLASS__, 'render_business_meta_box' ), array( 'sbcp_invoice', 'sbcp_proposal', 'sbcp_contract' ), 'side', 'high' );
		add_meta_box( 'sbcp-time-details', __( 'Time Details', 'sbc-client-portal' ), array( __CLASS__, 'render_time_meta_box' ), 'sbcp_time_entry', 'side', 'high' );
		add_meta_box( 'sbcp-library-details', __( 'Library Details', 'sbc-client-portal' ), array( __CLASS__, 'render_library_meta_box' ), 'sbcp_library_item', 'side', 'high' );
		add_meta_box( 'sbcp-estimate-block-details', __( 'Estimate Block Details', 'sbc-client-portal' ), array( __CLASS__, 'render_estimate_block_meta_box' ), 'sbcp_estimate_block', 'side', 'high' );
		add_meta_box( 'sbcp-proposal-estimate', __( 'Estimate Lines', 'sbc-client-portal' ), array( __CLASS__, 'render_proposal_estimate_meta_box' ), 'sbcp_proposal', 'normal', 'default' );
		add_meta_box( 'sbcp-calendar-event-details', __( 'Calendar Event Details', 'sbc-client-portal' ), array( __CLASS__, 'render_calendar_event_meta_box' ), 'sbcp_calendar_event', 'side', 'high' );
	}

	/**
	 * Client meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_client_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::select_users_field( 'sbcp_client_user_ids', __( 'Client users', 'sbc-client-portal' ), self::get_ids_meta( $post->ID, '_sbcp_client_user_ids' ), array( 'sbcp_client', 'subscriber' ) );
		self::select_users_field( 'sbcp_team_user_ids', __( 'Assigned team', 'sbc-client-portal' ), self::get_ids_meta( $post->ID, '_sbcp_team_user_ids' ), array( 'sbcp_creative', 'sbcp_controller', 'administrator' ) );
		self::select_field( 'sbcp_communication_style', __( 'Communication style', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_communication_style', 'weekly_email' ), self::communication_styles() );
		self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'active' ), array( 'active', 'paused', 'archived' ) );
	}

	/**
	 * Project meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_project_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::client_select_field( 'sbcp_client_id', (int) self::get_meta( $post->ID, '_sbcp_client_id', 0 ) );
		self::select_users_field( 'sbcp_team_user_ids', __( 'Assigned team', 'sbc-client-portal' ), self::get_ids_meta( $post->ID, '_sbcp_team_user_ids' ), array( 'sbcp_creative', 'sbcp_controller', 'administrator' ) );
		self::select_field( 'sbcp_communication_style', __( 'Communication style', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_communication_style', '' ), array( '' => __( 'Use client default', 'sbc-client-portal' ) ) + self::communication_styles() );
		self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'in-motion' ), array( 'queued', 'in-motion', 'waiting', 'complete', 'parked' ) );
		self::date_field( 'sbcp_due_date', __( 'Due date', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_due_date', '' ) );
	}

	/**
	 * Deliverable meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_deliverable_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::project_select_field( 'sbcp_project_id', (int) self::get_meta( $post->ID, '_sbcp_project_id', 0 ) );
		self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'drafting' ), array( 'drafting', 'ready-review', 'revision', 'approved', 'delivered' ) );
		self::status_field( 'sbcp_approval_status', self::get_meta( $post->ID, '_sbcp_approval_status', 'pending' ), array( 'pending', 'approved', 'needs-revision' ) );
		self::date_field( 'sbcp_due_date', __( 'Due date', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_due_date', '' ) );
		self::text_field( 'sbcp_asset_url', __( 'Asset URL', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_asset_url', '' ), 'url' );
	}

	/**
	 * Message meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_message_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::status_field( 'sbcp_context', self::get_meta( $post->ID, '_sbcp_context', 'client' ), array( 'client', 'internal' ) );
		self::client_select_field( 'sbcp_client_id', (int) self::get_meta( $post->ID, '_sbcp_client_id', 0 ) );
		self::project_select_field( 'sbcp_project_id', (int) self::get_meta( $post->ID, '_sbcp_project_id', 0 ) );
	}

	/**
	 * Business document meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_business_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::client_select_field( 'sbcp_client_id', (int) self::get_meta( $post->ID, '_sbcp_client_id', 0 ) );
		self::project_select_field( 'sbcp_project_id', (int) self::get_meta( $post->ID, '_sbcp_project_id', 0 ) );

		if ( 'sbcp_invoice' === $post->post_type ) {
			self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'draft' ), array( 'draft', 'sent', 'overdue', 'paid', 'void' ) );
			self::text_field( 'sbcp_amount', __( 'Amount', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_amount', '' ), 'number', '0.01' );
			self::text_field( 'sbcp_payment_url', __( 'Payment URL', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_payment_url', '' ), 'url' );
		} elseif ( 'sbcp_proposal' === $post->post_type ) {
			self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'draft' ), array( 'draft', 'sent', 'accepted', 'declined', 'archived' ) );
			self::text_field( 'sbcp_amount', __( 'Proposed amount', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_amount', '' ), 'number', '0.01' );
		} else {
			self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'draft' ), array( 'draft', 'sent', 'signed', 'void' ) );
		}

		self::date_field( 'sbcp_due_date', __( 'Due date', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_due_date', '' ) );
	}

	/**
	 * Time entry meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_time_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::project_select_field( 'sbcp_project_id', (int) self::get_meta( $post->ID, '_sbcp_project_id', 0 ) );
		self::date_field( 'sbcp_work_date', __( 'Work date', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_work_date', gmdate( 'Y-m-d' ) ) );
		self::text_field( 'sbcp_minutes', __( 'Minutes', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_minutes', '' ), 'number', '1' );
		self::text_field( 'sbcp_service_type', __( 'Service type', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_service_type', '' ) );
		self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'logged' ), array( 'logged', 'reviewed', 'invoiced', 'non-billable' ) );
	}

	/**
	 * Content library meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_library_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::status_field( 'sbcp_library_type', self::get_meta( $post->ID, '_sbcp_library_type', 'case-study' ), array( 'case-study', 'service', 'process', 'team-profile', 'boilerplate', 'proposal-section', 'quote-note', 'payment-term', 'contract-term' ) );
		self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'active' ), array( 'active', 'draft', 'archived' ) );
	}

	/**
	 * Estimate block meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_estimate_block_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::text_field( 'sbcp_category', __( 'Category', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_category', '' ) );
		self::text_field( 'sbcp_client_label', __( 'Client-facing label', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_client_label', '' ) );
		self::text_field( 'sbcp_rate', __( 'Hourly rate', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_rate', '125' ), 'number', '0.01' );
		self::text_field( 'sbcp_simple_units', __( 'Simple half-days', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_simple_units', '1' ), 'number', '0.5' );
		self::text_field( 'sbcp_standard_units', __( 'Standard half-days', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_standard_units', '2' ), 'number', '0.5' );
		self::text_field( 'sbcp_custom_units', __( 'Custom half-days', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_custom_units', '4' ), 'number', '0.5' );
		?>
		<p class="description"><?php esc_html_e( 'Communication, meetings, and admin are auto-added to proposals from the client/project communication style. Estimate Blocks should stay focused on the feature or task itself.', 'sbc-client-portal' ); ?></p>
		<?php
		self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'active' ), array( 'active', 'draft', 'archived' ) );
	}

	/**
	 * Proposal estimate lines meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_proposal_estimate_meta_box( $post ) {
		$lines = self::get_proposal_estimate_lines( $post->ID );
		?>
		<p><?php esc_html_e( 'Estimate lines are generated from Estimate Blocks in the portal Business Desk. The client sees simplified labels and totals; the team keeps the half-day math.', 'sbc-client-portal' ); ?></p>
		<?php if ( empty( $lines ) ) : ?>
			<p><em><?php esc_html_e( 'No estimate lines yet.', 'sbc-client-portal' ); ?></em></p>
		<?php else : ?>
			<table class="widefat striped">
				<thead>
					<tr>
						<th><?php esc_html_e( 'Item', 'sbc-client-portal' ); ?></th>
						<th><?php esc_html_e( 'Complexity', 'sbc-client-portal' ); ?></th>
						<th><?php esc_html_e( 'Half-days', 'sbc-client-portal' ); ?></th>
						<th><?php esc_html_e( 'Total', 'sbc-client-portal' ); ?></th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $lines as $line ) : ?>
						<tr>
							<td><?php echo esc_html( $line['label'] ?? '' ); ?></td>
							<td><?php echo esc_html( self::pretty_status( $line['complexity'] ?? 'standard' ) ); ?></td>
							<td><?php echo esc_html( $line['units'] ?? 0 ); ?></td>
							<td><?php echo esc_html( self::format_money( $line['total'] ?? 0 ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
			<p><strong><?php esc_html_e( 'Estimate total:', 'sbc-client-portal' ); ?></strong> <?php echo esc_html( self::format_money( self::proposal_estimate_total( $post->ID ) ) ); ?></p>
		<?php endif; ?>
		<?php
	}

	/**
	 * Calendar event meta box.
	 *
	 * @param WP_Post $post Current post.
	 */
	public static function render_calendar_event_meta_box( $post ) {
		wp_nonce_field( 'sbcp_save_meta', 'sbcp_meta_nonce' );
		self::client_select_field( 'sbcp_client_id', (int) self::get_meta( $post->ID, '_sbcp_client_id', 0 ) );
		self::project_select_field( 'sbcp_project_id', (int) self::get_meta( $post->ID, '_sbcp_project_id', 0 ) );
		self::date_field( 'sbcp_event_date', __( 'Start date', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_event_date', '' ) );
		self::date_field( 'sbcp_event_end_date', __( 'End date', 'sbc-client-portal' ), self::get_meta( $post->ID, '_sbcp_event_end_date', '' ) );
		self::status_field( 'sbcp_status', self::get_meta( $post->ID, '_sbcp_status', 'confirmed' ), array( 'tentative', 'confirmed', 'done', 'cancelled' ) );
		?>
		<p class="description"><?php esc_html_e( 'Use Calendar Feeds taxonomy for buckets like deliverable dates, client meetings, or driver time off. Source/freshness metadata is updated automatically on save.', 'sbc-client-portal' ); ?></p>
		<?php
	}

	/**
	 * Save meta boxes.
	 *
	 * @param int     $post_id Post ID.
	 * @param WP_Post $post    Post object.
	 */
	public static function save_meta_boxes( $post_id, $post ) {
		if ( ! in_array( $post->post_type, array( 'sbcp_client', 'sbcp_project', 'sbcp_deliverable', 'sbcp_message', 'sbcp_invoice', 'sbcp_proposal', 'sbcp_contract', 'sbcp_time_entry', 'sbcp_library_item', 'sbcp_estimate_block', 'sbcp_calendar_event' ), true ) ) {
			return;
		}

		if ( ! isset( $_POST['sbcp_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['sbcp_meta_nonce'] ) ), 'sbcp_save_meta' ) ) {
			return;
		}

		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}

		if ( ! current_user_can( 'sbcp_manage_portal' ) ) {
			return;
		}

		if ( 'sbcp_client' === $post->post_type ) {
			self::save_ids_meta( $post_id, '_sbcp_client_user_ids', $_POST['sbcp_client_user_ids'] ?? array() );
			self::save_ids_meta( $post_id, '_sbcp_team_user_ids', $_POST['sbcp_team_user_ids'] ?? array() );
			self::save_text_meta( $post_id, '_sbcp_communication_style', $_POST['sbcp_communication_style'] ?? 'weekly_email' );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'active' );
		}

		if ( 'sbcp_project' === $post->post_type ) {
			self::save_int_meta( $post_id, '_sbcp_client_id', $_POST['sbcp_client_id'] ?? 0 );
			self::save_ids_meta( $post_id, '_sbcp_team_user_ids', $_POST['sbcp_team_user_ids'] ?? array() );
			self::save_text_meta( $post_id, '_sbcp_communication_style', $_POST['sbcp_communication_style'] ?? '' );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'in-motion' );
			self::save_text_meta( $post_id, '_sbcp_due_date', $_POST['sbcp_due_date'] ?? '' );
		}

		if ( 'sbcp_deliverable' === $post->post_type ) {
			self::save_int_meta( $post_id, '_sbcp_project_id', $_POST['sbcp_project_id'] ?? 0 );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'drafting' );
			self::save_text_meta( $post_id, '_sbcp_approval_status', $_POST['sbcp_approval_status'] ?? 'pending' );
			self::save_text_meta( $post_id, '_sbcp_due_date', $_POST['sbcp_due_date'] ?? '' );
			self::save_url_meta( $post_id, '_sbcp_asset_url', $_POST['sbcp_asset_url'] ?? '' );
		}

		if ( 'sbcp_message' === $post->post_type ) {
			self::save_text_meta( $post_id, '_sbcp_context', $_POST['sbcp_context'] ?? 'client' );
			self::save_int_meta( $post_id, '_sbcp_client_id', $_POST['sbcp_client_id'] ?? 0 );
			self::save_int_meta( $post_id, '_sbcp_project_id', $_POST['sbcp_project_id'] ?? 0 );
		}

		if ( in_array( $post->post_type, array( 'sbcp_invoice', 'sbcp_proposal', 'sbcp_contract' ), true ) ) {
			self::save_int_meta( $post_id, '_sbcp_client_id', $_POST['sbcp_client_id'] ?? 0 );
			self::save_int_meta( $post_id, '_sbcp_project_id', $_POST['sbcp_project_id'] ?? 0 );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'draft' );
			self::save_text_meta( $post_id, '_sbcp_due_date', $_POST['sbcp_due_date'] ?? '' );

			if ( in_array( $post->post_type, array( 'sbcp_invoice', 'sbcp_proposal' ), true ) ) {
				self::save_money_meta( $post_id, '_sbcp_amount', $_POST['sbcp_amount'] ?? '' );
			}

			if ( 'sbcp_invoice' === $post->post_type ) {
				self::save_url_meta( $post_id, '_sbcp_payment_url', $_POST['sbcp_payment_url'] ?? '' );
			}

			if ( 'sbcp_proposal' === $post->post_type ) {
				self::sync_proposal_communication_overhead( $post_id, absint( $_POST['sbcp_project_id'] ?? 0 ) );
			}
		}

		if ( 'sbcp_time_entry' === $post->post_type ) {
			self::save_int_meta( $post_id, '_sbcp_project_id', $_POST['sbcp_project_id'] ?? 0 );
			self::save_text_meta( $post_id, '_sbcp_work_date', $_POST['sbcp_work_date'] ?? '' );
			self::save_int_meta( $post_id, '_sbcp_minutes', $_POST['sbcp_minutes'] ?? 0 );
			self::save_text_meta( $post_id, '_sbcp_service_type', $_POST['sbcp_service_type'] ?? '' );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'logged' );
		}

		if ( 'sbcp_library_item' === $post->post_type ) {
			self::save_text_meta( $post_id, '_sbcp_library_type', $_POST['sbcp_library_type'] ?? 'case-study' );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'active' );
		}

		if ( 'sbcp_estimate_block' === $post->post_type ) {
			self::save_text_meta( $post_id, '_sbcp_category', $_POST['sbcp_category'] ?? '' );
			self::save_text_meta( $post_id, '_sbcp_client_label', $_POST['sbcp_client_label'] ?? '' );
			self::save_money_meta( $post_id, '_sbcp_rate', $_POST['sbcp_rate'] ?? '125' );
			self::save_money_meta( $post_id, '_sbcp_simple_units', $_POST['sbcp_simple_units'] ?? '1' );
			self::save_money_meta( $post_id, '_sbcp_standard_units', $_POST['sbcp_standard_units'] ?? '2' );
			self::save_money_meta( $post_id, '_sbcp_custom_units', $_POST['sbcp_custom_units'] ?? '4' );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'active' );
		}

		if ( 'sbcp_calendar_event' === $post->post_type ) {
			self::save_int_meta( $post_id, '_sbcp_client_id', $_POST['sbcp_client_id'] ?? 0 );
			self::save_int_meta( $post_id, '_sbcp_project_id', $_POST['sbcp_project_id'] ?? 0 );
			self::save_text_meta( $post_id, '_sbcp_event_date', $_POST['sbcp_event_date'] ?? '' );
			self::save_text_meta( $post_id, '_sbcp_event_end_date', $_POST['sbcp_event_end_date'] ?? '' );
			self::save_text_meta( $post_id, '_sbcp_status', $_POST['sbcp_status'] ?? 'confirmed' );
			update_post_meta( $post_id, '_sbcp_event_source', self::get_meta( $post_id, '_sbcp_event_source', 'manual' ) );
			update_post_meta( $post_id, '_sbcp_last_synced_at', current_time( 'mysql' ) );
			update_post_meta( $post_id, '_sbcp_freshness_key', md5( wp_json_encode( array( get_the_title( $post_id ), $_POST['sbcp_event_date'] ?? '', $_POST['sbcp_event_end_date'] ?? '', $_POST['sbcp_status'] ?? '' ) ) ) );
		}
	}

	/**
	 * Handle frontend message submissions.
	 */
	public static function handle_portal_actions() {
		$action = sanitize_key( $_POST['sbcp_action'] ?? '' );

		if ( empty( $action ) ) {
			return;
		}

		if ( ! is_user_logged_in() || ! isset( $_POST['_wpnonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), self::NONCE ) ) {
			return;
		}

		if ( 'upload_file' === $action ) {
			self::handle_file_upload();
			return;
		}

		if ( 'approve_deliverable' === $action ) {
			self::handle_deliverable_decision();
			return;
		}

		if ( 'send_deliverable' === $action ) {
			self::handle_send_deliverable();
			return;
		}

		if ( 'accept_proposal' === $action || 'sign_contract' === $action ) {
			self::handle_business_acceptance( $action );
			return;
		}

		if ( 'log_time' === $action ) {
			self::handle_time_entry();
			return;
		}

		if ( 'add_estimate_line' === $action ) {
			self::handle_add_estimate_line();
			return;
		}

		if ( 'add_library_to_proposal' === $action ) {
			self::handle_add_library_to_proposal();
			return;
		}

		if ( 'save_portal_settings' === $action ) {
			self::handle_save_portal_settings();
			return;
		}

		if ( 'save_client_access' === $action ) {
			self::handle_save_client_access();
			return;
		}

		if ( 'new_feedback' === $action ) {
			self::handle_deliverable_feedback();
			return;
		}

		if ( 'new_message' !== $action ) {
			return;
		}

		$user_id    = get_current_user_id();
		$context    = sanitize_key( $_POST['context'] ?? 'client' );
		$client_id  = absint( $_POST['client_id'] ?? 0 );
		$project_id = absint( $_POST['project_id'] ?? 0 );
		$title      = sanitize_text_field( $_POST['message_title'] ?? __( 'Portal update', 'sbc-client-portal' ) );
		$content    = wp_kses_post( wp_unslash( $_POST['message_body'] ?? '' ) );

		if ( ! in_array( $context, array( 'client', 'internal' ), true ) || ! $content ) {
			return;
		}

		if ( 'internal' === $context && ! current_user_can( 'sbcp_message_internal' ) ) {
			return;
		}

		if ( 'client' === $context && ! current_user_can( 'sbcp_message_clients' ) ) {
			return;
		}

		if ( 'client' === $context && ! self::can_access_client( $client_id, $user_id ) ) {
			return;
		}

		if ( $project_id && $client_id && (int) self::get_meta( $project_id, '_sbcp_client_id', 0 ) !== $client_id ) {
			return;
		}

		$message_id = wp_insert_post(
			array(
				'post_type'    => 'sbcp_message',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $content,
				'post_author'  => $user_id,
			)
		);

		if ( $message_id && ! is_wp_error( $message_id ) ) {
			update_post_meta( $message_id, '_sbcp_context', $context );
			update_post_meta( $message_id, '_sbcp_client_id', $client_id );
			update_post_meta( $message_id, '_sbcp_project_id', $project_id );
			do_action( 'sbcp_message_created', $message_id, $context, $client_id, $project_id );
		}

		$redirect = remove_query_arg( array( 'sbcp_status' ) );
		wp_safe_redirect( add_query_arg( 'sbcp_status', 'message-sent', $redirect ) );
		exit;
	}

	/**
	 * Handle frontend file uploads.
	 */
	private static function handle_file_upload() {
		$uploads = self::files_from_request( 'sbcp_files' );

		if ( empty( $uploads ) ) {
			$uploads = self::files_from_request( 'sbcp_file' );
		}

		if ( ! current_user_can( 'sbcp_upload_files' ) || empty( $uploads ) ) {
			return;
		}

		$user_id        = get_current_user_id();
		$project_id     = absint( $_POST['project_id'] ?? 0 );
		$deliverable_id = absint( $_POST['deliverable_id'] ?? 0 );
		$upload_note    = sanitize_textarea_field( wp_unslash( $_POST['upload_note'] ?? '' ) );

		if ( $deliverable_id ) {
			$project_id = (int) self::get_meta( $deliverable_id, '_sbcp_project_id', $project_id );
		}

		if ( ! $project_id || ! self::can_access_project( $project_id, $user_id ) ) {
			return;
		}

		if ( $deliverable_id && ! self::can_access_deliverable( $deliverable_id, $user_id ) ) {
			return;
		}

		if ( $deliverable_id && self::is_deliverable_locked_for_upload( $deliverable_id ) ) {
			self::portal_redirect( 'proof-locked' );
		}

		require_once ABSPATH . 'wp-admin/includes/file.php';
		require_once ABSPATH . 'wp-admin/includes/media.php';
		require_once ABSPATH . 'wp-admin/includes/image.php';

		$attachment_ids = array();

		foreach ( $uploads as $upload ) {
			$_FILES['sbcp_file_batch'] = $upload;
			$parent_id                 = $deliverable_id ? $deliverable_id : $project_id;
			$attachment_id             = media_handle_upload( 'sbcp_file_batch', $parent_id );
			unset( $_FILES['sbcp_file_batch'] );

			if ( is_wp_error( $attachment_id ) ) {
				continue;
			}

			if ( ! $deliverable_id ) {
				$deliverable_id = wp_insert_post(
					array(
						'post_type'    => 'sbcp_deliverable',
						'post_status'  => 'publish',
						'post_title'   => sprintf( __( 'Uploaded: %s', 'sbc-client-portal' ), get_the_title( $attachment_id ) ),
						'post_content' => $upload_note,
						'post_author'  => $user_id,
					)
				);

				if ( $deliverable_id && ! is_wp_error( $deliverable_id ) ) {
					update_post_meta( $deliverable_id, '_sbcp_project_id', $project_id );
					update_post_meta( $deliverable_id, '_sbcp_status', current_user_can( 'sbcp_view_internal' ) ? 'drafting' : 'ready-review' );
					update_post_meta( $deliverable_id, '_sbcp_approval_status', 'pending' );
				}
			}

			if ( $deliverable_id && ! is_wp_error( $deliverable_id ) ) {
				wp_update_post(
					array(
						'ID'          => $attachment_id,
						'post_parent' => $deliverable_id,
					)
				);
			}

			$attachment_ids[] = (int) $attachment_id;
		}

		if ( empty( $attachment_ids ) ) {
			self::portal_redirect( 'upload-error' );
		}

		if ( $deliverable_id && ! is_wp_error( $deliverable_id ) ) {
			$existing_ids   = self::get_ids_meta( $deliverable_id, '_sbcp_attachment_ids' );
			$attachment_ids = array_values( array_unique( array_merge( $existing_ids, $attachment_ids ) ) );
			$latest_id      = (int) end( $attachment_ids );

			update_post_meta( $deliverable_id, '_sbcp_attachment_ids', $attachment_ids );
			update_post_meta( $deliverable_id, '_sbcp_latest_attachment_id', $latest_id );
			update_post_meta( $deliverable_id, '_sbcp_status', current_user_can( 'sbcp_view_internal' ) ? 'drafting' : 'ready-review' );
			update_post_meta( $deliverable_id, '_sbcp_approval_status', 'pending' );
			delete_post_meta( $deliverable_id, '_sbcp_final_attachment_id' );

			if ( ! current_user_can( 'sbcp_view_internal' ) ) {
				update_post_meta( $deliverable_id, '_sbcp_sent_attachment_ids', $attachment_ids );
			}

			foreach ( array_diff( $attachment_ids, $existing_ids ) as $attachment_id ) {
				self::append_attachment_log( $deliverable_id, $attachment_id, $project_id, $user_id, $upload_note );
				do_action( 'sbcp_file_uploaded', $attachment_id, $deliverable_id, $project_id, $user_id );
			}
		}

		self::portal_redirect( 'file-uploaded' );
	}

	/**
	 * Normalize single or multiple file inputs.
	 */
	private static function files_from_request( $field ) {
		if ( empty( $_FILES[ $field ]['name'] ) ) {
			return array();
		}

		if ( is_array( $_FILES[ $field ]['name'] ) ) {
			$files = array();
			foreach ( $_FILES[ $field ]['name'] as $index => $name ) {
				if ( empty( $name ) ) {
					continue;
				}

				$files[] = array(
					'name'     => $name,
					'type'     => $_FILES[ $field ]['type'][ $index ] ?? '',
					'tmp_name' => $_FILES[ $field ]['tmp_name'][ $index ] ?? '',
					'error'    => $_FILES[ $field ]['error'][ $index ] ?? 0,
					'size'     => $_FILES[ $field ]['size'][ $index ] ?? 0,
				);
			}

			return $files;
		}

		return array( $_FILES[ $field ] );
	}

	/**
	 * Handle frontend deliverable approval decisions.
	 */
	private static function handle_deliverable_decision() {
		if ( ! current_user_can( 'sbcp_approve_deliverables' ) ) {
			return;
		}

		$user_id        = get_current_user_id();
		$deliverable_id = absint( $_POST['deliverable_id'] ?? 0 );
		$decision       = sanitize_key( $_POST['decision'] ?? '' );
		$note           = sanitize_textarea_field( wp_unslash( $_POST['approval_note'] ?? '' ) );

		if ( ! $deliverable_id || ! in_array( $decision, array( 'approved', 'needs-revision' ), true ) || ! self::can_access_deliverable( $deliverable_id, $user_id ) || ! self::is_deliverable_client_visible( $deliverable_id ) ) {
			return;
		}

		update_post_meta( $deliverable_id, '_sbcp_approval_status', $decision );
		update_post_meta( $deliverable_id, '_sbcp_approval_note', $note );
		update_post_meta( $deliverable_id, '_sbcp_approved_by', $user_id );
		update_post_meta( $deliverable_id, '_sbcp_approval_date', current_time( 'mysql' ) );
		update_post_meta( $deliverable_id, '_sbcp_status', 'approved' === $decision ? 'approved' : 'revision' );

		$sent_attachment_ids  = self::get_deliverable_attachment_ids( $deliverable_id, true );
		$latest_attachment_id = ! empty( $sent_attachment_ids ) ? (int) end( $sent_attachment_ids ) : (int) self::get_meta( $deliverable_id, '_sbcp_latest_attachment_id', 0 );
		if ( 'approved' === $decision && $latest_attachment_id ) {
			update_post_meta( $deliverable_id, '_sbcp_final_attachment_id', $latest_attachment_id );
		}

		if ( 'needs-revision' === $decision ) {
			delete_post_meta( $deliverable_id, '_sbcp_final_attachment_id' );
		}

		self::append_approval_history( $deliverable_id, $decision, $note, $user_id, $latest_attachment_id );

		do_action( 'sbcp_deliverable_status_changed', $deliverable_id, $decision, $note, $user_id );
		self::portal_redirect( 'deliverable-updated' );
	}

	/**
	 * Mark the current proof set as client-visible.
	 */
	private static function handle_send_deliverable() {
		if ( ! current_user_can( 'sbcp_view_internal' ) ) {
			return;
		}

		$user_id        = get_current_user_id();
		$deliverable_id = absint( $_POST['deliverable_id'] ?? 0 );

		if ( ! $deliverable_id || ! self::can_access_deliverable( $deliverable_id, $user_id ) ) {
			return;
		}

		$attachment_ids = self::get_deliverable_attachment_ids( $deliverable_id );
		$asset_url      = self::get_meta( $deliverable_id, '_sbcp_asset_url', '' );

		if ( empty( $attachment_ids ) && empty( $asset_url ) ) {
			self::portal_redirect( 'proof-empty' );
		}

		update_post_meta( $deliverable_id, '_sbcp_sent_attachment_ids', $attachment_ids );
		update_post_meta( $deliverable_id, '_sbcp_status', 'ready-review' );
		update_post_meta( $deliverable_id, '_sbcp_approval_status', 'pending' );
		delete_post_meta( $deliverable_id, '_sbcp_final_attachment_id' );

		do_action( 'sbcp_deliverable_sent', $deliverable_id, $attachment_ids, $user_id );
		self::portal_redirect( 'proof-sent' );
	}

	/**
	 * Handle focused deliverable feedback from project detail screens.
	 */
	private static function handle_deliverable_feedback() {
		if ( ! current_user_can( 'sbcp_message_clients' ) ) {
			return;
		}

		$user_id        = get_current_user_id();
		$project_id     = absint( $_POST['project_id'] ?? 0 );
		$deliverable_id = absint( $_POST['deliverable_id'] ?? 0 );
		$attachment_id  = absint( $_POST['attachment_id'] ?? 0 );
		$title          = sanitize_text_field( $_POST['feedback_title'] ?? __( 'Feedback', 'sbc-client-portal' ) );
		$content        = wp_kses_post( wp_unslash( $_POST['feedback_body'] ?? '' ) );

		if ( ! $project_id || ! $content || ! self::can_access_project( $project_id, $user_id ) ) {
			return;
		}

		if ( $deliverable_id && (int) self::get_meta( $deliverable_id, '_sbcp_project_id', 0 ) !== $project_id ) {
			return;
		}

		$client_id = (int) self::get_meta( $project_id, '_sbcp_client_id', 0 );
		if ( $client_id && ! self::can_access_client( $client_id, $user_id ) ) {
			return;
		}

		$message_id = wp_insert_post(
			array(
				'post_type'    => 'sbcp_message',
				'post_status'  => 'publish',
				'post_title'   => $title,
				'post_content' => $content,
				'post_author'  => $user_id,
			)
		);

		if ( $message_id && ! is_wp_error( $message_id ) ) {
			update_post_meta( $message_id, '_sbcp_context', 'client' );
			update_post_meta( $message_id, '_sbcp_client_id', $client_id );
			update_post_meta( $message_id, '_sbcp_project_id', $project_id );
			update_post_meta( $message_id, '_sbcp_deliverable_id', $deliverable_id );
			update_post_meta( $message_id, '_sbcp_attachment_id', $attachment_id );
			do_action( 'sbcp_feedback_created', $message_id, $project_id, $deliverable_id, $attachment_id );
			do_action( 'sbcp_message_created', $message_id, 'client', $client_id, $project_id );
		}

		self::portal_redirect( 'feedback-sent' );
	}

	/**
	 * Handle proposal acceptance and contract signatures.
	 */
	private static function handle_business_acceptance( $action ) {
		if ( ! current_user_can( 'sbcp_accept_documents' ) ) {
			return;
		}

		$user_id      = get_current_user_id();
		$post_type    = 'accept_proposal' === $action ? 'sbcp_proposal' : 'sbcp_contract';
		$document_id  = absint( $_POST['document_id'] ?? 0 );
		$signature    = sanitize_text_field( wp_unslash( $_POST['signature_name'] ?? '' ) );
		$next_status  = 'accept_proposal' === $action ? 'accepted' : 'signed';
		$status_flag  = 'accept_proposal' === $action ? 'proposal-accepted' : 'contract-signed';

		if ( ! $document_id || ! $signature || get_post_type( $document_id ) !== $post_type || ! self::can_access_business_record( $document_id, $user_id ) ) {
			return;
		}

		if ( ! in_array( self::get_meta( $document_id, '_sbcp_status', 'draft' ), array( 'sent', 'accepted', 'signed' ), true ) ) {
			return;
		}

		update_post_meta( $document_id, '_sbcp_status', $next_status );
		update_post_meta( $document_id, '_sbcp_signed_by', $signature );
		update_post_meta( $document_id, '_sbcp_signed_user_id', $user_id );
		update_post_meta( $document_id, '_sbcp_signed_at', current_time( 'mysql' ) );

		do_action( 'sbcp_business_document_accepted', $document_id, $post_type, $user_id, $signature );
		self::portal_redirect( $status_flag );
	}

	/**
	 * Handle internal time entry logging.
	 */
	private static function handle_time_entry() {
		if ( ! current_user_can( 'sbcp_track_time' ) ) {
			return;
		}

		$user_id      = get_current_user_id();
		$project_id   = absint( $_POST['project_id'] ?? 0 );
		$work_date    = sanitize_text_field( wp_unslash( $_POST['work_date'] ?? gmdate( 'Y-m-d' ) ) );
		$minutes      = absint( $_POST['minutes'] ?? 0 );
		$service_type = sanitize_text_field( wp_unslash( $_POST['service_type'] ?? '' ) );
		$notes        = wp_kses_post( wp_unslash( $_POST['time_notes'] ?? '' ) );

		if ( ! $project_id || ! $minutes || ! self::can_access_project( $project_id, $user_id ) ) {
			return;
		}

		$time_id = wp_insert_post(
			array(
				'post_type'    => 'sbcp_time_entry',
				'post_status'  => 'publish',
				'post_title'   => sprintf( __( '%1$s - %2$s', 'sbc-client-portal' ), get_the_title( $project_id ), date_i18n( get_option( 'date_format' ), strtotime( $work_date ) ) ),
				'post_content' => $notes,
				'post_author'  => $user_id,
			)
		);

		if ( $time_id && ! is_wp_error( $time_id ) ) {
			update_post_meta( $time_id, '_sbcp_project_id', $project_id );
			update_post_meta( $time_id, '_sbcp_client_id', (int) self::get_meta( $project_id, '_sbcp_client_id', 0 ) );
			update_post_meta( $time_id, '_sbcp_work_date', $work_date );
			update_post_meta( $time_id, '_sbcp_minutes', $minutes );
			update_post_meta( $time_id, '_sbcp_service_type', $service_type );
			update_post_meta( $time_id, '_sbcp_status', 'logged' );
			do_action( 'sbcp_time_entry_logged', $time_id, $project_id, $user_id );
		}

		self::portal_redirect( 'time-logged' );
	}

	/**
	 * Add an estimate block to a proposal.
	 */
	private static function handle_add_estimate_line() {
		if ( ! current_user_can( 'sbcp_manage_business' ) ) {
			return;
		}

		$user_id       = get_current_user_id();
		$project_id    = absint( $_POST['project_id'] ?? 0 );
		$proposal_id   = absint( $_POST['proposal_id'] ?? 0 );
		$block_id      = absint( $_POST['estimate_block_id'] ?? 0 );
		$complexity    = sanitize_key( $_POST['complexity'] ?? 'standard' );
		$quantity      = max( 1, absint( $_POST['quantity'] ?? 1 ) );
		$custom_label  = sanitize_text_field( wp_unslash( $_POST['custom_label'] ?? '' ) );
		$allowed_modes = array_keys( self::estimate_complexities() );

		if ( ! $project_id || ! self::can_access_project( $project_id, $user_id ) || ! $block_id || 'sbcp_estimate_block' !== get_post_type( $block_id ) || ! in_array( $complexity, $allowed_modes, true ) ) {
			return;
		}

		if ( $proposal_id && ( 'sbcp_proposal' !== get_post_type( $proposal_id ) || ! self::can_access_business_record( $proposal_id, $user_id ) ) ) {
			return;
		}

		if ( ! $proposal_id ) {
			$proposal_id = wp_insert_post(
				array(
					'post_type'    => 'sbcp_proposal',
					'post_status'  => 'publish',
					'post_title'   => sprintf( __( 'Proposal: %s', 'sbc-client-portal' ), get_the_title( $project_id ) ),
					'post_content' => __( 'Proposal draft generated from estimate blocks.', 'sbc-client-portal' ),
					'post_author'  => $user_id,
				)
			);

			if ( $proposal_id && ! is_wp_error( $proposal_id ) ) {
				update_post_meta( $proposal_id, '_sbcp_project_id', $project_id );
				update_post_meta( $proposal_id, '_sbcp_client_id', (int) self::get_meta( $project_id, '_sbcp_client_id', 0 ) );
				update_post_meta( $proposal_id, '_sbcp_status', 'draft' );
			}
		}

		if ( ! $proposal_id || is_wp_error( $proposal_id ) ) {
			return;
		}

		$line    = self::build_estimate_line( $block_id, $complexity, $quantity, $custom_label );
		$lines   = self::proposal_feature_lines( self::get_proposal_estimate_lines( $proposal_id ) );
		$lines[] = $line;

		update_post_meta( $proposal_id, '_sbcp_estimate_lines', $lines );
		self::sync_proposal_communication_overhead( $proposal_id, $project_id );

		do_action( 'sbcp_estimate_line_added', $proposal_id, $line, $user_id );
		self::portal_redirect( 'estimate-line-added' );
	}

	/**
	 * Append a reusable library section to a proposal draft.
	 */
	private static function handle_add_library_to_proposal() {
		if ( ! current_user_can( 'sbcp_manage_business' ) ) {
			return;
		}

		$user_id     = get_current_user_id();
		$proposal_id = absint( $_POST['proposal_id'] ?? 0 );
		$library_id  = absint( $_POST['library_item_id'] ?? 0 );

		if ( ! $proposal_id || ! $library_id || 'sbcp_proposal' !== get_post_type( $proposal_id ) || 'sbcp_library_item' !== get_post_type( $library_id ) ) {
			return;
		}

		if ( ! self::can_access_business_record( $proposal_id, $user_id ) || 'active' !== self::get_meta( $library_id, '_sbcp_status', 'active' ) ) {
			return;
		}

		if ( 'draft' !== self::get_meta( $proposal_id, '_sbcp_status', 'draft' ) ) {
			return;
		}

		$proposal = get_post( $proposal_id );
		$library  = get_post( $library_id );

		if ( ! $proposal || ! $library ) {
			return;
		}

		$section = sprintf(
			"\n\n<h2>%s</h2>\n%s",
			esc_html( get_the_title( $library ) ),
			wp_kses_post( $library->post_content )
		);

		wp_update_post(
			array(
				'ID'           => $proposal_id,
				'post_content' => trim( $proposal->post_content . $section ),
			)
		);

		do_action( 'sbcp_library_item_added_to_proposal', $proposal_id, $library_id, $user_id );
		self::portal_redirect( 'library-section-added' );
	}

	/**
	 * Save portal settings from the application operations view.
	 */
	private static function handle_save_portal_settings() {
		if ( ! current_user_can( 'sbcp_manage_portal' ) ) {
			return;
		}

		$raw     = isset( $_POST[ self::OPTION_KEY ] ) && is_array( $_POST[ self::OPTION_KEY ] ) ? wp_unslash( $_POST[ self::OPTION_KEY ] ) : array();
		$options = self::sanitize_options( $raw );

		update_option( self::OPTION_KEY, $options );
		self::portal_redirect( 'settings-saved' );
	}

	/**
	 * Save client/project access from the application operations view.
	 */
	private static function handle_save_client_access() {
		if ( ! current_user_can( 'sbcp_assign_access' ) ) {
			return;
		}

		$client_id = absint( $_POST['client_id'] ?? 0 );
		$client    = $client_id ? get_post( $client_id ) : null;

		if ( ! $client || 'sbcp_client' !== $client->post_type ) {
			return;
		}

		$client_user_ids = self::sanitize_id_list( $_POST['client_user_ids'] ?? array() );
		$team_user_ids   = self::sanitize_id_list( $_POST['team_user_ids'] ?? array() );
		$project_ids     = self::sanitize_id_list( $_POST['project_ids'] ?? array() );

		update_post_meta( $client_id, '_sbcp_client_user_ids', $client_user_ids );
		update_post_meta( $client_id, '_sbcp_team_user_ids', $team_user_ids );

		foreach ( $project_ids as $project_id ) {
			if ( 'sbcp_project' !== get_post_type( $project_id ) ) {
				continue;
			}

			update_post_meta( $project_id, '_sbcp_client_id', $client_id );

			if ( ! empty( $_POST['sync_project_team'] ) ) {
				update_post_meta( $project_id, '_sbcp_team_user_ids', $team_user_ids );
			}
		}

		if ( ! empty( $_POST['unlink_removed_projects'] ) ) {
			foreach ( self::get_projects_for_client( $client_id ) as $project ) {
				if ( ! in_array( (int) $project->ID, $project_ids, true ) ) {
					delete_post_meta( $project->ID, '_sbcp_client_id' );
				}
			}
		}

		do_action( 'sbcp_access_saved', $client_id, $client_user_ids, $team_user_ids, $project_ids );
		self::portal_redirect( 'access-saved' );
	}

	/**
	 * Redirect back to the portal with a status flag.
	 */
	private static function portal_redirect( $status ) {
		$redirect = remove_query_arg( array( 'sbcp_status' ) );
		wp_safe_redirect( add_query_arg( 'sbcp_status', sanitize_key( $status ), $redirect ) );
		exit;
	}

	/**
	 * Append an upload/version event to a deliverable.
	 */
	private static function append_attachment_log( $deliverable_id, $attachment_id, $project_id, $user_id, $note = '' ) {
		$log   = self::get_attachment_log( $deliverable_id );
		$log[] = array(
			'attachment_id' => (int) $attachment_id,
			'project_id'    => (int) $project_id,
			'user_id'       => (int) $user_id,
			'note'          => sanitize_textarea_field( $note ),
			'created_at'    => current_time( 'mysql' ),
		);

		update_post_meta( $deliverable_id, '_sbcp_attachment_log', $log );
	}

	/**
	 * Append an approval decision to a deliverable.
	 */
	private static function append_approval_history( $deliverable_id, $decision, $note, $user_id, $attachment_id = 0 ) {
		$history   = self::get_approval_history( $deliverable_id );
		$history[] = array(
			'decision'      => sanitize_key( $decision ),
			'note'          => sanitize_textarea_field( $note ),
			'user_id'       => (int) $user_id,
			'attachment_id' => (int) $attachment_id,
			'created_at'    => current_time( 'mysql' ),
		);

		update_post_meta( $deliverable_id, '_sbcp_approval_history', $history );
	}

	/**
	 * Get upload/version events for a deliverable.
	 */
	public static function get_attachment_log( $deliverable_id ) {
		$log = get_post_meta( $deliverable_id, '_sbcp_attachment_log', true );
		return is_array( $log ) ? $log : array();
	}

	/**
	 * Get proof files for a deliverable.
	 */
	public static function get_deliverable_attachment_ids( $deliverable_id, $client_visible_only = false ) {
		$attachment_ids = self::get_ids_meta( $deliverable_id, $client_visible_only ? '_sbcp_sent_attachment_ids' : '_sbcp_attachment_ids' );

		if ( $client_visible_only && empty( $attachment_ids ) && self::is_deliverable_client_visible( $deliverable_id ) ) {
			$attachment_ids = self::get_ids_meta( $deliverable_id, '_sbcp_attachment_ids' );
		}

		if ( empty( $attachment_ids ) ) {
			$latest_id = (int) self::get_meta( $deliverable_id, '_sbcp_latest_attachment_id', 0 );
			if ( $latest_id && ( ! $client_visible_only || self::is_deliverable_client_visible( $deliverable_id ) ) ) {
				$attachment_ids = array( $latest_id );
			}
		}

		return array_values( array_unique( array_map( 'absint', $attachment_ids ) ) );
	}

	/**
	 * Whether a deliverable is in a state where more draft files can be added.
	 */
	public static function is_deliverable_locked_for_upload( $deliverable_id ) {
		$status = self::get_meta( $deliverable_id, '_sbcp_status', 'drafting' );
		return in_array( $status, array( 'ready-review', 'approved', 'delivered' ), true );
	}

	/**
	 * Whether a deliverable should appear to client users.
	 */
	public static function is_deliverable_client_visible( $deliverable_id ) {
		$status = self::get_meta( $deliverable_id, '_sbcp_status', 'drafting' );

		if ( in_array( $status, array( 'ready-review', 'approved', 'delivered' ), true ) ) {
			return true;
		}

		return 'revision' === $status && ! empty( self::get_ids_meta( $deliverable_id, '_sbcp_sent_attachment_ids' ) );
	}

	/**
	 * Get approval history for a deliverable.
	 */
	public static function get_approval_history( $deliverable_id ) {
		$history = get_post_meta( $deliverable_id, '_sbcp_approval_history', true );
		return is_array( $history ) ? $history : array();
	}

	/**
	 * Main portal shortcode.
	 */
	public static function portal_shortcode() {
		wp_enqueue_style( 'sbcp-portal' );

		if ( ! is_user_logged_in() ) {
			return self::login_shortcode();
		}

		$options  = self::get_options();
		$preset   = self::active_preset();
		$user     = wp_get_current_user();
		$clients  = self::get_accessible_clients( $user->ID );
		$projects = self::get_accessible_projects( $user->ID, $clients );
		$is_team  = current_user_can( 'sbcp_view_internal' );
		$sections = apply_filters( 'sbcp_portal_sections', array( 'summary', 'business', 'projects', 'deliverables', 'messages', 'intake' ), $user, $clients, $projects );
		$portal_view = sanitize_key( $_GET['sbcp_view'] ?? 'dashboard' );
		$selected_project_id = absint( $_GET['sbcp_project'] ?? 0 );
		$selected_project    = $selected_project_id && self::can_access_project( $selected_project_id, $user->ID ) ? get_post( $selected_project_id ) : null;

		if ( ! $selected_project || 'sbcp_project' !== $selected_project->post_type ) {
			$selected_project = null;
		}

		$selected_deliverable_id = absint( $_GET['sbcp_deliverable'] ?? 0 );
		$selected_deliverable    = $selected_deliverable_id && self::can_access_deliverable( $selected_deliverable_id, $user->ID ) ? get_post( $selected_deliverable_id ) : null;

		if ( ! $selected_deliverable || 'sbcp_deliverable' !== $selected_deliverable->post_type || ( $selected_project && (int) self::get_meta( $selected_deliverable->ID, '_sbcp_project_id', 0 ) !== (int) $selected_project->ID ) ) {
			$selected_deliverable = null;
		}

		$stats = array(
			array(
				'label'   => __( 'Clients', 'sbc-client-portal' ),
				'value'   => count( $clients ),
				'caption' => __( 'on your board', 'sbc-client-portal' ),
			),
			array(
				'label'   => __( 'Projects', 'sbc-client-portal' ),
				'value'   => count( $projects ),
				'caption' => __( 'currently mapped', 'sbc-client-portal' ),
			),
			array(
				'label'   => __( 'Messages', 'sbc-client-portal' ),
				'value'   => self::message_count( $user->ID, $clients ),
				'caption' => __( 'latest dispatches', 'sbc-client-portal' ),
			),
		);

		return self::get_template_html(
			'partials/portal.php',
			array(
				'options'         => $options,
				'preset'          => $preset,
				'user'            => $user,
				'clients'         => $clients,
				'projects'        => $projects,
				'is_team'         => $is_team,
				'sections'        => $sections,
				'stats'           => $stats,
				'css_vars'        => self::css_vars( $preset, $options ),
				'theme_class'     => sanitize_html_class( $options['theme_preset'] ),
				'dashboard_title' => self::dashboard_title( $user ),
				'brand_initials'  => self::initials( $options['brand_name'] ),
				'portal_view'     => $portal_view,
				'selected_project' => $selected_project,
				'selected_deliverable' => $selected_deliverable,
			)
		);
	}

	/**
	 * Login shortcode.
	 */
	public static function login_shortcode() {
		wp_enqueue_style( 'sbcp-portal' );

		return self::get_template_html(
			'partials/login.php',
			array(
				'redirect' => esc_url( get_permalink() ),
			)
		);
	}

	/**
	 * Render stat card.
	 */
	public static function stat_card( $label, $value, $caption ) {
		self::render_template_part(
			'partials/stat-card.php',
			array(
				'label'   => $label,
				'value'   => $value,
				'caption' => $caption,
			)
		);
	}

	/**
	 * Render portal action notices.
	 */
	public static function render_portal_notice() {
		$status  = sanitize_key( $_GET['sbcp_status'] ?? '' );
		$notices = array(
			'message-sent'        => __( 'Message sent. The route has been updated.', 'sbc-client-portal' ),
			'feedback-sent'       => __( 'Feedback posted. Everyone can see the thread in the project overview.', 'sbc-client-portal' ),
			'file-uploaded'       => __( 'File uploaded. Fresh cargo on the board.', 'sbc-client-portal' ),
			'upload-error'        => __( 'The upload did not land. Try again or flag support.', 'sbc-client-portal' ),
			'proof-empty'         => __( 'Add at least one file before sending this proof to the client.', 'sbc-client-portal' ),
			'proof-locked'        => __( 'This proof has been sent to the client, so the file set is locked until a revision is requested.', 'sbc-client-portal' ),
			'proof-sent'          => __( 'Proof sent to the client. The review room is live.', 'sbc-client-portal' ),
			'deliverable-updated' => __( 'Deliverable decision saved.', 'sbc-client-portal' ),
			'proposal-accepted'   => __( 'Proposal accepted. Nice, the route is clearing up.', 'sbc-client-portal' ),
			'contract-signed'     => __( 'Contract signed. The paperwork seatbelt is clicked.', 'sbc-client-portal' ),
			'time-logged'         => __( 'Time logged. Tiny victory, officially counted.', 'sbc-client-portal' ),
			'estimate-line-added' => __( 'Estimate block added. The proposal math updated itself.', 'sbc-client-portal' ),
			'settings-saved'      => __( 'Portal settings saved.', 'sbc-client-portal' ),
			'access-saved'        => __( 'Client access saved.', 'sbc-client-portal' ),
		);

		if ( empty( $notices[ $status ] ) ) {
			return;
		}

		self::render_template_part(
			'partials/notice.php',
			array(
				'status'  => $status,
				'message' => $notices[ $status ],
			)
		);
	}

	/**
	 * Render client list.
	 *
	 * @param array $clients Client posts.
	 */
	public static function render_clients( $clients ) {
		self::render_template_part(
			'partials/clients.php',
			array(
				'clients' => $clients,
			)
		);
	}

	/**
	 * Render projects.
	 *
	 * @param array $projects Project posts.
	 */
	public static function render_projects( $projects ) {
		self::render_template_part(
			'partials/projects.php',
			array(
				'projects' => $projects,
			)
		);
	}

	/**
	 * Render the compact project timeline map.
	 */
	public static function render_project_timeline( $project, $events = array() ) {
		if ( empty( $events ) ) {
			$events = self::get_project_timeline_events( $project->ID );
		}

		self::render_template_part(
			'partials/project-timeline.php',
			array(
				'project' => $project,
				'events'  => $events,
			)
		);
	}

	/**
	 * Render the project current-focus panel.
	 */
	public static function render_project_focus( $project, $focus = array() ) {
		if ( empty( $focus ) ) {
			$focus = self::get_project_focus( $project );
		}

		self::render_template_part(
			'partials/project-focus.php',
			array(
				'project' => $project,
				'focus'  => $focus,
			)
		);
	}

	/**
	 * Render the app-first operations surface.
	 */
	public static function render_operations( $clients, $projects ) {
		$access_clients   = current_user_can( 'sbcp_assign_access' ) ? self::get_all_clients() : array();
		$selected_id      = current_user_can( 'sbcp_assign_access' ) ? absint( $_GET['ops_client_id'] ?? ( $access_clients[0]->ID ?? 0 ) ) : 0;
		$selected_client  = $selected_id ? get_post( $selected_id ) : null;
		$linked_projects  = $selected_client ? self::get_projects_for_client( $selected_id ) : array();

		self::render_template_part(
			'partials/operations.php',
			array(
				'options'          => self::get_options(),
				'presets'          => self::presets(),
				'clients'          => $clients,
				'projects'         => $projects,
				'portal_url'       => self::portal_url(),
				'maintenance_url'  => admin_url( 'admin.php?page=sbcp-portal' ),
				'access_clients'   => $access_clients,
				'access_projects'  => current_user_can( 'sbcp_assign_access' ) ? self::get_access_manager_projects() : array(),
				'client_people'    => current_user_can( 'sbcp_assign_access' ) ? self::get_access_manager_users( array( 'sbcp_client', 'sbcp_observer', 'subscriber' ) ) : array(),
				'team_people'      => current_user_can( 'sbcp_assign_access' ) ? self::get_access_manager_users( array( 'sbcp_controller', 'sbcp_creative', 'administrator', 'editor' ) ) : array(),
				'selected_client'  => $selected_client && 'sbcp_client' === $selected_client->post_type ? $selected_client : null,
				'selected_client_id' => $selected_client && 'sbcp_client' === $selected_client->post_type ? $selected_id : 0,
				'client_user_ids'  => $selected_client ? self::get_ids_meta( $selected_id, '_sbcp_client_user_ids' ) : array(),
				'team_user_ids'    => $selected_client ? self::get_ids_meta( $selected_id, '_sbcp_team_user_ids' ) : array(),
				'linked_project_ids' => wp_list_pluck( $linked_projects, 'ID' ),
			)
		);
	}

	/**
	 * Render a focused project review/detail screen.
	 */
	public static function render_project_detail( $project, $selected_deliverable = null ) {
		$deliverables = self::get_deliverables_for_projects( array( $project ) );

		if ( ! $selected_deliverable && ! empty( $deliverables ) ) {
			$selected_deliverable = $deliverables[0];
		}

		self::render_template_part(
			'partials/project-detail.php',
			array(
				'project'              => $project,
				'client_id'            => (int) self::get_meta( $project->ID, '_sbcp_client_id', 0 ),
				'deliverables'         => $deliverables,
				'selected_deliverable' => $selected_deliverable,
				'feedback'             => self::get_project_feedback( $project->ID ),
				'timeline_events'      => self::get_project_timeline_events( $project->ID, $deliverables ),
				'focus'                => self::get_project_focus( $project, $deliverables ),
			)
		);
	}

	/**
	 * Render deliverables attached to accessible projects.
	 *
	 * @param array $projects Project posts.
	 */
	public static function render_deliverables( $projects ) {
		self::render_template_part(
			'partials/deliverables.php',
			array(
				'items'    => self::get_deliverables_for_projects( $projects ),
				'projects' => $projects,
			)
		);
	}

	/**
	 * Render business operations desk.
	 */
	public static function render_business_desk( $clients, $projects ) {
		self::render_template_part(
			'partials/business-desk.php',
			array(
				'clients'     => $clients,
				'projects'    => $projects,
				'invoices'    => self::get_business_records( 'sbcp_invoice', $clients, $projects ),
				'proposals'   => self::get_business_records( 'sbcp_proposal', $clients, $projects ),
				'contracts'   => self::get_business_records( 'sbcp_contract', $clients, $projects ),
				'time_entries' => current_user_can( 'sbcp_view_internal' ) ? self::get_time_entries_for_projects( $projects ) : array(),
				'estimate_blocks' => current_user_can( 'sbcp_manage_business' ) ? self::get_estimate_blocks() : array(),
				'library_items' => current_user_can( 'sbcp_manage_business' ) ? self::get_library_items() : array(),
				'calendar_url' => self::calendar_feed_url( get_current_user_id() ),
				'calendar_terms' => self::calendar_feed_terms(),
			)
		);
	}

	/**
	 * Get active estimate blocks.
	 */
	public static function get_estimate_blocks() {
		return get_posts(
			array(
				'post_type'      => 'sbcp_estimate_block',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'meta_query'     => array(
					array(
						'key'   => '_sbcp_status',
						'value' => 'active',
					),
				),
			)
		);
	}

	/**
	 * Get active content library items.
	 */
	public static function get_library_items( $limit = 20 ) {
		return get_posts(
			array(
				'post_type'      => 'sbcp_library_item',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'orderby'        => 'title',
				'order'          => 'ASC',
				'meta_query'     => array(
					array(
						'key'   => '_sbcp_status',
						'value' => 'active',
					),
				),
			)
		);
	}

	/**
	 * Get invoices, proposals, or contracts visible to the current user.
	 */
	public static function get_business_records( $post_type, $clients, $projects ) {
		$client_ids  = wp_list_pluck( $clients, 'ID' );
		$project_ids = wp_list_pluck( $projects, 'ID' );
		$meta_query  = array( 'relation' => 'OR' );

		if ( $client_ids ) {
			$meta_query[] = array(
				'key'     => '_sbcp_client_id',
				'value'   => $client_ids,
				'compare' => 'IN',
			);
		}

		if ( $project_ids ) {
			$meta_query[] = array(
				'key'     => '_sbcp_project_id',
				'value'   => $project_ids,
				'compare' => 'IN',
			);
		}

		if ( 1 === count( $meta_query ) ) {
			return array();
		}

		$records = get_posts(
			array(
				'post_type'      => $post_type,
				'post_status'    => 'publish',
				'posts_per_page' => 10,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_query'     => $meta_query,
			)
		);

		if ( current_user_can( 'sbcp_manage_business' ) || current_user_can( 'sbcp_manage_portal' ) || current_user_can( 'sbcp_assign_access' ) ) {
			return $records;
		}

		return array_values(
			array_filter(
				$records,
				function ( $record ) {
					return ! in_array( self::get_meta( $record->ID, '_sbcp_status', 'draft' ), array( 'draft', 'archived', 'void' ), true );
				}
			)
		);
	}

	/**
	 * Get time entries for accessible projects.
	 */
	public static function get_time_entries_for_projects( $projects, $limit = 8 ) {
		$project_ids = wp_list_pluck( $projects, 'ID' );

		if ( empty( $project_ids ) ) {
			return array();
		}

		return get_posts(
			array(
				'post_type'      => 'sbcp_time_entry',
				'post_status'    => 'publish',
				'posts_per_page' => $limit,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_query'     => array(
					array(
						'key'     => '_sbcp_project_id',
						'value'   => $project_ids,
						'compare' => 'IN',
					),
				),
			)
		);
	}

	/**
	 * Build a plain-language focus state for a project.
	 *
	 * The data shape is reusable by templates, REST endpoints, and dashboard blocks.
	 */
	public static function get_project_focus( $project, $deliverables = array() ) {
		$project_id   = is_object( $project ) ? (int) $project->ID : (int) $project;
		$is_internal  = current_user_can( 'sbcp_view_internal' );
		$project_url  = add_query_arg( 'sbcp_project', $project_id );
		$status       = self::get_meta( $project_id, '_sbcp_status', 'in-motion' );
		$project_post = get_post( $project_id );
		$deliverables = empty( $deliverables ) && $project_post ? self::get_deliverables_for_projects( array( $project_post ) ) : $deliverables;
		$today        = current_time( 'Y-m-d' );

		foreach ( self::get_project_business_records( $project_id, array( 'sbcp_proposal', 'sbcp_contract' ) ) as $record ) {
			$record_status = self::get_meta( $record->ID, '_sbcp_status', 'draft' );

			if ( ! in_array( $record_status, array( 'sent', 'overdue' ), true ) ) {
				continue;
			}

			if ( 'sbcp_proposal' === $record->post_type ) {
				return apply_filters(
					'sbcp_project_focus',
					array(
						'state'        => 'proposal',
						'tone'         => 'action',
						'title'        => $is_internal ? __( 'Proposal is waiting for a decision', 'sbc-client-portal' ) : __( 'Ready to review', 'sbc-client-portal' ),
						'body'         => $is_internal ? __( 'The proposal has been sent and is waiting on the client.', 'sbc-client-portal' ) : __( 'Please review the proposal and accept it when you are ready.', 'sbc-client-portal' ),
						'action_label' => $is_internal ? __( 'Open proposal', 'sbc-client-portal' ) : __( 'Review proposal', 'sbc-client-portal' ),
						'action_url'   => $project_url . '#sbcp-business-record-' . (int) $record->ID,
						'meta'         => self::focus_due_label( self::get_meta( $record->ID, '_sbcp_due_date', '' ) ),
					),
					$project_id,
					$deliverables
				);
			}

			return apply_filters(
				'sbcp_project_focus',
				array(
					'state'        => 'contract',
					'tone'         => 'action',
					'title'        => $is_internal ? __( 'Contract is waiting for signature', 'sbc-client-portal' ) : __( 'Ready to sign', 'sbc-client-portal' ),
					'body'         => $is_internal ? __( 'The contract has been sent and is waiting on the client.', 'sbc-client-portal' ) : __( 'Please review and sign the contract so we can keep moving.', 'sbc-client-portal' ),
					'action_label' => $is_internal ? __( 'Open contract', 'sbc-client-portal' ) : __( 'Review contract', 'sbc-client-portal' ),
					'action_url'   => $project_url . '#sbcp-business-record-' . (int) $record->ID,
					'meta'         => self::focus_due_label( self::get_meta( $record->ID, '_sbcp_due_date', '' ) ),
				),
				$project_id,
				$deliverables
			);
		}

		foreach ( $deliverables as $deliverable ) {
			$deliverable_status = self::get_meta( $deliverable->ID, '_sbcp_status', 'drafting' );
			$approval_status    = self::get_meta( $deliverable->ID, '_sbcp_approval_status', 'pending' );

			if ( current_user_can( 'sbcp_approve_deliverables' ) && 'ready-review' === $deliverable_status && 'approved' !== $approval_status ) {
				return apply_filters(
					'sbcp_project_focus',
					array(
						'state'        => 'proof-review',
						'tone'         => 'action',
						'title'        => $is_internal ? __( 'Proof is waiting for review', 'sbc-client-portal' ) : __( 'Your proof is ready', 'sbc-client-portal' ),
						'body'         => $is_internal ? __( 'The client-facing proof is live and waiting for an approval or revision request.', 'sbc-client-portal' ) : __( 'Please review the proof and choose approve or request changes.', 'sbc-client-portal' ),
						'action_label' => __( 'Review proof', 'sbc-client-portal' ),
						'action_url'   => add_query_arg( array( 'sbcp_project' => $project_id, 'sbcp_deliverable' => $deliverable->ID ) ),
						'meta'         => self::focus_due_label( self::get_meta( $deliverable->ID, '_sbcp_due_date', '' ) ),
					),
					$project_id,
					$deliverables
				);
			}
		}

		if ( $is_internal ) {
			foreach ( $deliverables as $deliverable ) {
				$due = self::get_meta( $deliverable->ID, '_sbcp_due_date', '' );

				if ( $due && $due < $today && ! in_array( self::get_meta( $deliverable->ID, '_sbcp_status', 'drafting' ), array( 'approved', 'delivered' ), true ) ) {
					return apply_filters(
						'sbcp_project_focus',
						array(
							'state'        => 'late-deliverable',
							'tone'         => 'urgent',
							'title'        => __( 'A deliverable is overdue', 'sbc-client-portal' ),
							'body'         => sprintf( __( '%s needs attention before the schedule drifts further.', 'sbc-client-portal' ), get_the_title( $deliverable ) ),
							'action_label' => __( 'Open deliverable', 'sbc-client-portal' ),
							'action_url'   => add_query_arg( array( 'sbcp_project' => $project_id, 'sbcp_deliverable' => $deliverable->ID ) ),
							'meta'         => self::focus_due_label( $due ),
						),
						$project_id,
						$deliverables
					);
				}
			}
		}

		$focus = array(
			'state'        => 'steady',
			'tone'         => 'neutral',
			'title'        => __( 'We are working on this', 'sbc-client-portal' ),
			'body'         => __( 'No action is needed from you right now. The project room will update when the next step is ready.', 'sbc-client-portal' ),
			'action_label' => __( 'View project room', 'sbc-client-portal' ),
			'action_url'   => $project_url,
			'meta'         => self::focus_due_label( self::get_meta( $project_id, '_sbcp_due_date', '' ) ),
		);

		if ( 'waiting' === $status ) {
			$focus['state'] = 'waiting';
			$focus['tone']  = 'waiting';
			$focus['title'] = $is_internal ? __( 'Waiting on the next input', 'sbc-client-portal' ) : __( 'We are waiting on one thing', 'sbc-client-portal' );
			$focus['body']  = $is_internal ? __( 'Check the project messages or timeline to see what needs to move next.', 'sbc-client-portal' ) : __( 'The project is paused until the next needed item comes in.', 'sbc-client-portal' );
		}

		return apply_filters( 'sbcp_project_focus', $focus, $project_id, $deliverables );
	}

	/**
	 * Build compact project timeline events from existing portal records.
	 */
	public static function get_project_timeline_events( $project_id, $deliverables = array() ) {
		$project_id   = (int) $project_id;
		$project      = get_post( $project_id );
		$events       = array();
		$deliverables = empty( $deliverables ) && $project ? self::get_deliverables_for_projects( array( $project ) ) : $deliverables;

		if ( $project ) {
			$events[] = self::project_timeline_event( 'project-start', $project_id, get_the_date( 'Y-m-d', $project ), __( 'Project opened', 'sbc-client-portal' ), 'complete', $project_id, 'project' );

			$due = self::get_meta( $project_id, '_sbcp_due_date', '' );
			if ( $due ) {
				$events[] = self::project_timeline_event( 'project-due', $project_id, $due, __( 'Project due', 'sbc-client-portal' ), self::timeline_date_status( $due, self::get_meta( $project_id, '_sbcp_status', 'in-motion' ) ), $project_id, 'project' );
			}
		}

		foreach ( $deliverables as $deliverable ) {
			$due = self::get_meta( $deliverable->ID, '_sbcp_due_date', '' );
			if ( $due ) {
				$events[] = self::project_timeline_event( 'deliverable-due', $deliverable->ID, $due, get_the_title( $deliverable ), self::timeline_date_status( $due, self::get_meta( $deliverable->ID, '_sbcp_status', 'drafting' ) ), $deliverable->ID, 'deliverable' );
			}

			foreach ( self::get_approval_history( $deliverable->ID ) as $index => $entry ) {
				if ( empty( $entry['created_at'] ) ) {
					continue;
				}

				$events[] = self::project_timeline_event( 'approval', $deliverable->ID . '-' . $index, gmdate( 'Y-m-d', strtotime( $entry['created_at'] ) ), sprintf( __( '%s: %s', 'sbc-client-portal' ), get_the_title( $deliverable ), self::pretty_status( $entry['decision'] ?? '' ) ), 'complete', $deliverable->ID, 'deliverable' );
			}
		}

		foreach ( self::get_project_business_records( $project_id, array( 'sbcp_proposal', 'sbcp_contract', 'sbcp_invoice' ) ) as $record ) {
			$due = self::get_meta( $record->ID, '_sbcp_due_date', '' );
			if ( $due ) {
				$events[] = self::project_timeline_event( $record->post_type . '-due', $record->ID, $due, get_the_title( $record ), self::timeline_date_status( $due, self::get_meta( $record->ID, '_sbcp_status', 'draft' ) ), $record->ID, $record->post_type );
			}

			$signed_at = self::get_meta( $record->ID, '_sbcp_signed_at', '' );
			if ( $signed_at ) {
				$events[] = self::project_timeline_event( $record->post_type . '-signed', $record->ID, gmdate( 'Y-m-d', strtotime( $signed_at ) ), sprintf( __( '%s signed', 'sbc-client-portal' ), get_the_title( $record ) ), 'complete', $record->ID, $record->post_type );
			}
		}

		foreach ( self::get_project_calendar_events( $project_id ) as $event ) {
			$date = self::get_meta( $event->ID, '_sbcp_event_date', '' );
			if ( ! $date ) {
				continue;
			}

			$events[] = self::project_timeline_event( 'calendar-event', $event->ID, $date, get_the_title( $event ), self::timeline_date_status( $date, self::get_meta( $event->ID, '_sbcp_status', 'scheduled' ) ), $event->ID, 'calendar' );
		}

		usort(
			$events,
			function ( $a, $b ) {
				return strcmp( $a['date'], $b['date'] );
			}
		);

		return apply_filters( 'sbcp_project_timeline_events', $events, $project_id, $deliverables );
	}

	/**
	 * Format a short due-date label for focus panels.
	 */
	private static function focus_due_label( $date ) {
		if ( ! $date ) {
			return '';
		}

		$timestamp = strtotime( $date );
		if ( ! $timestamp ) {
			return '';
		}

		$prefix = $date < current_time( 'Y-m-d' ) ? __( 'Was due', 'sbc-client-portal' ) : __( 'Due', 'sbc-client-portal' );
		return sprintf( '%s %s', $prefix, date_i18n( get_option( 'date_format' ), $timestamp ) );
	}

	/**
	 * Return a normalized timeline event array.
	 */
	private static function project_timeline_event( $type, $id, $date, $label, $status, $source_id = 0, $source_type = '' ) {
		return array(
			'type'        => sanitize_key( $type ),
			'id'          => sanitize_key( (string) $id ),
			'date'        => sanitize_text_field( $date ),
			'label'       => sanitize_text_field( $label ),
			'status'      => sanitize_key( $status ),
			'source_id'   => (int) $source_id,
			'source_type' => sanitize_key( $source_type ),
		);
	}

	/**
	 * Resolve a date status for compact timeline display.
	 */
	private static function timeline_date_status( $date, $record_status = '' ) {
		if ( in_array( $record_status, array( 'complete', 'paid', 'approved', 'delivered', 'accepted', 'signed' ), true ) ) {
			return 'complete';
		}

		if ( $date && $date < current_time( 'Y-m-d' ) ) {
			return 'late';
		}

		return 'upcoming';
	}

	/**
	 * Business records attached to one project.
	 */
	private static function get_project_business_records( $project_id, $post_types ) {
		return get_posts(
			array(
				'post_type'      => $post_types,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_query'     => array(
					array(
						'key'     => '_sbcp_project_id',
						'value'   => (int) $project_id,
						'compare' => '=',
					),
				),
			)
		);
	}

	/**
	 * Manual calendar events attached to one project.
	 */
	private static function get_project_calendar_events( $project_id ) {
		return get_posts(
			array(
				'post_type'      => 'sbcp_calendar_event',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'meta_value',
				'order'          => 'ASC',
				'meta_key'       => '_sbcp_event_date',
				'meta_query'     => array(
					array(
						'key'     => '_sbcp_project_id',
						'value'   => (int) $project_id,
						'compare' => '=',
					),
				),
			)
		);
	}

	/**
	 * Build a secure subscription calendar URL for a user.
	 */
	public static function calendar_feed_url( $user_id, $args = array() ) {
		$user_id = absint( $user_id );
		if ( ! $user_id ) {
			return '';
		}

		$token = get_user_meta( $user_id, '_sbcp_calendar_token', true );
		if ( ! $token ) {
			$token = wp_generate_password( 32, false, false );
			update_user_meta( $user_id, '_sbcp_calendar_token', $token );
		}

		return add_query_arg(
			array_merge(
				array(
					'sbcp_calendar_feed' => 1,
					'token'              => $token,
				),
				array_filter( $args )
			),
			home_url( '/' )
		);
	}

	/**
	 * Calendar feed taxonomy terms for UI links.
	 */
	public static function calendar_feed_terms() {
		$terms = get_terms(
			array(
				'taxonomy'   => 'sbcp_calendar_feed',
				'hide_empty' => false,
			)
		);

		return is_wp_error( $terms ) ? array() : $terms;
	}

	/**
	 * Render an iCalendar feed for a subscribed user.
	 */
	public static function render_calendar_feed() {
		if ( empty( $_GET['sbcp_calendar_feed'] ) ) {
			return;
		}

		$token = sanitize_text_field( wp_unslash( $_GET['token'] ?? '' ) );
		$users = $token ? get_users(
			array(
				'meta_key'   => '_sbcp_calendar_token',
				'meta_value' => $token,
				'number'     => 1,
				'fields'     => array( 'ID', 'display_name' ),
			)
		) : array();

		if ( empty( $users ) ) {
			status_header( 403 );
			exit;
		}

		$user_id    = (int) $users[0]->ID;
		$project_id = absint( $_GET['project_id'] ?? 0 );
		$client_id  = absint( $_GET['client_id'] ?? 0 );
		$feed       = sanitize_key( $_GET['calendar_feed'] ?? '' );
		$events     = self::calendar_events_for_user( $user_id, $project_id, $client_id, $feed );
		$lines      = array(
			'BEGIN:VCALENDAR',
			'VERSION:2.0',
			'PRODID:-//Struggle Bus Client Portal//Calendar Feed//EN',
			'CALSCALE:GREGORIAN',
			'METHOD:PUBLISH',
			'X-WR-CALNAME:' . self::ics_escape( get_bloginfo( 'name' ) . ' Portal' ),
		);

		foreach ( $events as $event ) {
			$start = self::ics_date( $event['date'] ?? '' );
			if ( ! $start ) {
				continue;
			}

			$event_end     = ! empty( $event['end_date'] ) ? $event['end_date'] : $event['date'];
			$end_timestamp = strtotime( (string) $event_end );
			$end_timestamp = $end_timestamp ? $end_timestamp : strtotime( (string) $event['date'] );
			$end           = gmdate( 'Ymd', strtotime( '+1 day', $end_timestamp ) );
			$lines[] = 'BEGIN:VEVENT';
			$lines[] = 'UID:' . self::ics_escape( $event['uid'] ?? uniqid( 'sbcp-', true ) );
			$lines[] = 'DTSTAMP:' . gmdate( 'Ymd\THis\Z' );
			$lines[] = 'DTSTART;VALUE=DATE:' . $start;
			$lines[] = 'DTEND;VALUE=DATE:' . $end;
			$lines[] = 'SUMMARY:' . self::ics_escape( $event['summary'] ?? '' );
			$lines[] = 'DESCRIPTION:' . self::ics_escape( $event['description'] ?? '' );
			if ( ! empty( $event['feed'] ) ) {
				$lines[] = 'CATEGORIES:' . self::ics_escape( $event['feed'] );
			}
			if ( ! empty( $event['updated'] ) ) {
				$lines[] = 'LAST-MODIFIED:' . gmdate( 'Ymd\THis\Z', strtotime( $event['updated'] ) );
			}
			$lines[] = 'END:VEVENT';
		}

		$lines[] = 'END:VCALENDAR';

		nocache_headers();
		header( 'Content-Type: text/calendar; charset=utf-8' );
		header( 'Content-Disposition: inline; filename="strugglebus-portal.ics"' );
		echo implode( "\r\n", $lines ) . "\r\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		exit;
	}

	/**
	 * Calendar events visible to a user.
	 */
	public static function calendar_events_for_user( $user_id, $project_id = 0, $client_id = 0, $feed = '' ) {
		$clients  = self::calendar_clients_for_user( $user_id );
		$projects = self::calendar_projects_for_user( $user_id, $clients );
		$feed     = sanitize_key( $feed );

		if ( $client_id ) {
			$projects = array_values(
				array_filter(
					$projects,
					function ( $project ) use ( $client_id ) {
						return (int) self::get_meta( $project->ID, '_sbcp_client_id', 0 ) === (int) $client_id;
					}
				)
			);
		}

		if ( $project_id ) {
			$projects = array_values(
				array_filter(
					$projects,
					function ( $project ) use ( $project_id ) {
						return (int) $project->ID === (int) $project_id;
					}
				)
			);
		}

		$events      = array();
		$project_ids = wp_list_pluck( $projects, 'ID' );

		foreach ( $projects as $project ) {
			$due = self::get_meta( $project->ID, '_sbcp_due_date', '' );
			if ( $due ) {
				$events[] = self::calendar_event( 'project', $project->ID, $due, sprintf( __( 'Project due: %s', 'sbc-client-portal' ), get_the_title( $project ) ), wp_strip_all_tags( $project->post_content ), 'project-milestones' );
			}
		}

		if ( $project_ids ) {
			foreach ( self::calendar_deliverables_for_projects( $project_ids, $user_id ) as $deliverable ) {
				$due = self::get_meta( $deliverable->ID, '_sbcp_due_date', '' );
				if ( $due ) {
					$events[] = self::calendar_event( 'deliverable', $deliverable->ID, $due, sprintf( __( 'Deliverable due: %s', 'sbc-client-portal' ), get_the_title( $deliverable ) ), get_the_title( (int) self::get_meta( $deliverable->ID, '_sbcp_project_id', 0 ) ), 'deliverable-dates' );
				}
			}

			foreach ( self::calendar_business_records_for_projects( array( 'sbcp_invoice', 'sbcp_contract', 'sbcp_proposal' ), $project_ids, $user_id ) as $record ) {
				$due = self::get_meta( $record->ID, '_sbcp_due_date', '' );
				if ( $due ) {
					$events[] = self::calendar_event( $record->post_type, $record->ID, $due, sprintf( __( '%1$s due: %2$s', 'sbc-client-portal' ), self::pretty_status( str_replace( 'sbcp_', '', $record->post_type ) ), get_the_title( $record ) ), get_the_title( (int) self::get_meta( $record->ID, '_sbcp_project_id', 0 ) ), 'business-dates' );
				}

				if ( 'sbcp_proposal' === $record->post_type ) {
					$plan = get_post_meta( $record->ID, '_sbcp_communication_plan', true );
					foreach ( (array) ( $plan['items'] ?? array() ) as $index => $item ) {
						if ( ! empty( $item['date'] ) ) {
							$events[] = self::calendar_event( 'proposal-update', $record->ID . '-' . $index, $item['date'], sprintf( __( 'Client update: %s', 'sbc-client-portal' ), get_the_title( $record ) ), $item['label'] ?? '', 'client-meetings' );
						}
					}
				}
			}

		}

		if ( $project_ids || user_can( $user_id, 'sbcp_view_internal' ) || user_can( $user_id, 'sbcp_manage_portal' ) ) {
			$events = array_merge( $events, self::manual_calendar_events_for_projects( $project_ids, $user_id, $feed, $client_id, $project_id ) );
		}

		if ( $feed ) {
			$events = array_values(
				array_filter(
					$events,
					function ( $event ) use ( $feed ) {
						return $feed === ( $event['feed'] ?? '' );
					}
				)
			);
		}

		return apply_filters( 'sbcp_calendar_feed_events', $events, $user_id, $project_id, $client_id, $feed );
	}

	/**
	 * Clients visible to a calendar token user.
	 */
	private static function calendar_clients_for_user( $user_id ) {
		if ( user_can( $user_id, 'sbcp_manage_portal' ) || user_can( $user_id, 'sbcp_assign_access' ) ) {
			return get_posts( array( 'post_type' => 'sbcp_client', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
		}

		return get_posts(
			array(
				'post_type'      => 'sbcp_client',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'meta_query'     => array(
					'relation' => 'OR',
					array(
						'key'     => '_sbcp_client_user_ids',
						'value'   => '"' . (int) $user_id . '"',
						'compare' => 'LIKE',
					),
					array(
						'key'     => '_sbcp_team_user_ids',
						'value'   => '"' . (int) $user_id . '"',
						'compare' => 'LIKE',
					),
				),
			)
		);
	}

	/**
	 * Projects visible to a calendar token user.
	 */
	private static function calendar_projects_for_user( $user_id, $clients ) {
		$client_ids = wp_list_pluck( $clients, 'ID' );

		if ( user_can( $user_id, 'sbcp_manage_portal' ) || user_can( $user_id, 'sbcp_assign_access' ) ) {
			return get_posts( array( 'post_type' => 'sbcp_project', 'post_status' => 'publish', 'posts_per_page' => -1 ) );
		}

		$meta_query = array(
			'relation' => 'OR',
			array(
				'key'     => '_sbcp_team_user_ids',
				'value'   => '"' . (int) $user_id . '"',
				'compare' => 'LIKE',
			),
		);

		if ( $client_ids ) {
			$meta_query[] = array(
				'key'     => '_sbcp_client_id',
				'value'   => $client_ids,
				'compare' => 'IN',
			);
		}

		return get_posts(
			array(
				'post_type'      => 'sbcp_project',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'meta_query'     => $meta_query,
			)
		);
	}

	/**
	 * Deliverables visible to a calendar token user.
	 */
	private static function calendar_deliverables_for_projects( $project_ids, $user_id ) {
		$items = get_posts(
			array(
				'post_type'      => 'sbcp_deliverable',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'meta_query'     => array(
					array(
						'key'     => '_sbcp_project_id',
						'value'   => $project_ids,
						'compare' => 'IN',
					),
				),
			)
		);

		if ( user_can( $user_id, 'sbcp_view_internal' ) || user_can( $user_id, 'sbcp_manage_portal' ) ) {
			return $items;
		}

		return array_values(
			array_filter(
				$items,
				function ( $item ) {
					return self::is_deliverable_client_visible( $item->ID );
				}
			)
		);
	}

	/**
	 * Business records visible to a calendar token user.
	 */
	private static function calendar_business_records_for_projects( $post_types, $project_ids, $user_id ) {
		$records = get_posts(
			array(
				'post_type'      => $post_types,
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'meta_query'     => array(
					array(
						'key'     => '_sbcp_project_id',
						'value'   => $project_ids,
						'compare' => 'IN',
					),
				),
			)
		);

		if ( user_can( $user_id, 'sbcp_view_internal' ) || user_can( $user_id, 'sbcp_manage_business' ) || user_can( $user_id, 'sbcp_manage_portal' ) ) {
			return $records;
		}

		return array_values(
			array_filter(
				$records,
				function ( $record ) {
					return ! in_array( self::get_meta( $record->ID, '_sbcp_status', 'draft' ), array( 'draft', 'archived', 'void' ), true );
				}
			)
		);
	}

	/**
	 * Manual calendar event posts visible to a calendar token user.
	 */
	private static function manual_calendar_events_for_projects( $project_ids, $user_id, $feed = '', $client_id = 0, $project_scope = 0 ) {
		$args = array(
			'post_type'      => 'sbcp_calendar_event',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => 'meta_value',
			'meta_key'       => '_sbcp_event_date',
			'order'          => 'ASC',
			'meta_query'     => array(),
		);

		if ( user_can( $user_id, 'sbcp_manage_portal' ) || user_can( $user_id, 'sbcp_assign_access' ) ) {
			if ( $client_id ) {
				$args['meta_query'][] = array(
					'key'   => '_sbcp_client_id',
					'value' => (int) $client_id,
				);
			} elseif ( $project_scope ) {
				$args['meta_query'][] = array(
					'key'     => '_sbcp_project_id',
					'value'   => $project_ids,
					'compare' => 'IN',
				);
			}
		} elseif ( user_can( $user_id, 'sbcp_view_internal' ) ) {
			if ( $client_id ) {
				$args['meta_query'][] = array(
					'key'   => '_sbcp_client_id',
					'value' => (int) $client_id,
				);
			} elseif ( $project_scope ) {
				$args['meta_query'][] = array(
					'key'     => '_sbcp_project_id',
					'value'   => $project_ids,
					'compare' => 'IN',
				);
			} else {
				$internal_meta = array(
					'relation' => 'OR',
					array(
						'key'   => '_sbcp_project_id',
						'value' => 0,
					),
					array(
						'key'     => '_sbcp_project_id',
						'compare' => 'NOT EXISTS',
					),
				);

				if ( $project_ids ) {
					$internal_meta[] = array(
						'key'     => '_sbcp_project_id',
						'value'   => $project_ids,
						'compare' => 'IN',
					);
				}

				$args['meta_query'][] = $internal_meta;
			}
		} else {
			$restricted_meta = array(
				'relation' => 'OR',
				array(
					'key'     => '_sbcp_project_id',
					'value'   => $project_ids,
					'compare' => 'IN',
				),
			);

			if ( $client_id ) {
				$restricted_meta[] = array(
					'key'   => '_sbcp_client_id',
					'value' => (int) $client_id,
				);
			}

			$args['meta_query'][] = $restricted_meta;
		}

		if ( $feed ) {
			$args['tax_query'] = array(
				array(
					'taxonomy' => 'sbcp_calendar_feed',
					'field'    => 'slug',
					'terms'    => sanitize_key( $feed ),
				),
			);
		}

		$posts  = get_posts( $args );
		$events = array();

		foreach ( $posts as $post ) {
			if ( 'cancelled' === self::get_meta( $post->ID, '_sbcp_status', 'confirmed' ) ) {
				continue;
			}

			$date = self::get_meta( $post->ID, '_sbcp_event_date', '' );
			if ( ! $date ) {
				continue;
			}

			$terms             = wp_get_post_terms( $post->ID, 'sbcp_calendar_feed', array( 'fields' => 'slugs' ) );
			$feed_slug         = ! is_wp_error( $terms ) && ! empty( $terms ) ? $terms[0] : 'project-milestones';
			$event             = self::calendar_event( 'calendar-event', $post->ID, $date, get_the_title( $post ), wp_strip_all_tags( $post->post_content ), $feed_slug, self::get_meta( $post->ID, '_sbcp_last_synced_at', $post->post_modified_gmt ) );
			$event['end_date'] = self::get_meta( $post->ID, '_sbcp_event_end_date', '' );
			$events[]          = $event;
		}

		return $events;
	}

	/**
	 * Calendar event shape.
	 */
	private static function calendar_event( $type, $id, $date, $summary, $description = '', $feed = '', $updated = '' ) {
		return array(
			'uid'         => 'sbcp-' . sanitize_key( $type ) . '-' . sanitize_key( (string) $id ) . '@' . wp_parse_url( home_url(), PHP_URL_HOST ),
			'date'        => $date,
			'summary'     => $summary,
			'description' => $description,
			'feed'        => sanitize_key( $feed ),
			'updated'     => $updated,
		);
	}

	/**
	 * Escape iCalendar text.
	 */
	private static function ics_escape( $text ) {
		$text = wp_strip_all_tags( (string) $text );
		$text = str_replace( array( '\\', ';', ',', "\r", "\n" ), array( '\\\\', '\;', '\,', '', '\n' ), $text );
		return $text;
	}

	/**
	 * Format an all-day iCalendar date.
	 */
	private static function ics_date( $date ) {
		$timestamp = strtotime( (string) $date );
		return $timestamp ? gmdate( 'Ymd', $timestamp ) : '';
	}

	/**
	 * Estimate complexity map.
	 */
	public static function estimate_complexities() {
		return array(
			'simple'   => __( 'Simple / out of box', 'sbc-client-portal' ),
			'standard' => __( 'Standard / needs tuning', 'sbc-client-portal' ),
			'custom'   => __( 'Custom / complex', 'sbc-client-portal' ),
		);
	}

	/**
	 * Client communication style map.
	 */
	public static function communication_styles() {
		return array(
			'deliverables_only' => __( 'Deliverables only', 'sbc-client-portal' ),
			'weekly_email'      => __( 'Weekly email updates', 'sbc-client-portal' ),
			'weekly_checkin'    => __( 'Weekly check-in meetings', 'sbc-client-portal' ),
			'high_touch'        => __( 'High-touch collaboration', 'sbc-client-portal' ),
		);
	}

	/**
	 * Communication style settings used for auto-estimating.
	 */
	public static function communication_style_settings() {
		return array(
			'deliverables_only' => array(
				'label'            => __( 'Deliverables only', 'sbc-client-portal' ),
				'hours_per_week'   => 0.5,
				'admin_percentage' => 0.1,
				'cadence_days'     => 14,
			),
			'weekly_email'      => array(
				'label'            => __( 'Weekly email updates', 'sbc-client-portal' ),
				'hours_per_week'   => 1,
				'admin_percentage' => 0.12,
				'cadence_days'     => 7,
			),
			'weekly_checkin'    => array(
				'label'            => __( 'Weekly check-in meetings', 'sbc-client-portal' ),
				'hours_per_week'   => 2,
				'admin_percentage' => 0.15,
				'cadence_days'     => 7,
			),
			'high_touch'        => array(
				'label'            => __( 'High-touch collaboration', 'sbc-client-portal' ),
				'hours_per_week'   => 3.5,
				'admin_percentage' => 0.18,
				'cadence_days'     => 3,
			),
		);
	}

	/**
	 * Resolve a project's communication style, falling back to the client default.
	 */
	public static function project_communication_style( $project_id ) {
		$style = self::get_meta( $project_id, '_sbcp_communication_style', '' );

		if ( $style ) {
			return $style;
		}

		$client_id = (int) self::get_meta( $project_id, '_sbcp_client_id', 0 );
		return $client_id ? self::get_meta( $client_id, '_sbcp_communication_style', 'weekly_email' ) : 'weekly_email';
	}

	/**
	 * Build a normalized estimate line from a catalog block.
	 */
	public static function build_estimate_line( $block_id, $complexity = 'standard', $quantity = 1, $custom_label = '' ) {
		$complexity = array_key_exists( $complexity, self::estimate_complexities() ) ? $complexity : 'standard';
		$quantity   = max( 1, absint( $quantity ) );
		$units      = (float) self::get_meta( $block_id, '_sbcp_' . $complexity . '_units', self::get_meta( $block_id, '_sbcp_standard_units', 2 ) );
		$rate       = (float) self::get_meta( $block_id, '_sbcp_rate', 125 );
		$hours      = $units * 4 * $quantity;
		$label      = $custom_label ?: self::get_meta( $block_id, '_sbcp_client_label', get_the_title( $block_id ) );

		return array(
			'block_id'    => (int) $block_id,
			'label'       => sanitize_text_field( $label ),
			'internal'    => get_the_title( $block_id ),
			'complexity'  => sanitize_key( $complexity ),
			'quantity'    => $quantity,
			'units'       => $units * $quantity,
			'hours'       => $hours,
			'rate'        => $rate,
			'total'       => $hours * $rate,
			'category'    => self::get_meta( $block_id, '_sbcp_category', '' ),
			'created_at'  => current_time( 'mysql' ),
		);
	}

	/**
	 * Get proposal estimate lines.
	 */
	public static function get_proposal_estimate_lines( $proposal_id ) {
		$lines = get_post_meta( $proposal_id, '_sbcp_estimate_lines', true );
		return is_array( $lines ) ? $lines : array();
	}

	/**
	 * Return only scoped feature/task estimate lines.
	 */
	public static function proposal_feature_lines( $lines ) {
		return array_values(
			array_filter(
				(array) $lines,
				function ( $line ) {
					return 'communication_overhead' !== ( $line['type'] ?? '' );
				}
			)
		);
	}

	/**
	 * Build the automatic communication/admin overhead line.
	 */
	public static function build_communication_overhead_line( $project_id, $feature_lines ) {
		$style    = self::project_communication_style( $project_id );
		$settings = self::communication_style_settings();
		$config   = $settings[ $style ] ?? $settings['weekly_email'];
		$hours    = 0;
		$rate     = 0;

		foreach ( self::proposal_feature_lines( $feature_lines ) as $line ) {
			$hours += (float) ( $line['hours'] ?? 0 );
			$rate   = max( $rate, (float) ( $line['rate'] ?? 0 ) );
		}

		if ( ! $hours ) {
			return null;
		}

		$rate            = $rate ?: 125;
		$estimated_weeks = max( 1, (int) ceil( $hours / 20 ) );
		$overhead_hours  = ( $hours * (float) $config['admin_percentage'] ) + ( $estimated_weeks * (float) $config['hours_per_week'] );
		$units           = max( 0.5, ceil( ( $overhead_hours / 4 ) * 2 ) / 2 );
		$rounded_hours   = $units * 4;

		return array(
			'type'            => 'communication_overhead',
			'label'           => __( 'Project communication, meetings, and admin', 'sbc-client-portal' ),
			'internal'        => sprintf( __( '%s communication plan plus admin buffer', 'sbc-client-portal' ), $config['label'] ),
			'complexity'      => sanitize_key( $style ),
			'quantity'        => 1,
			'units'           => $units,
			'hours'           => $rounded_hours,
			'rate'            => $rate,
			'total'           => $rounded_hours * $rate,
			'category'        => __( 'Project operations', 'sbc-client-portal' ),
			'estimated_weeks' => $estimated_weeks,
			'cadence_days'    => (int) $config['cadence_days'],
			'created_at'      => current_time( 'mysql' ),
		);
	}

	/**
	 * Refresh proposal communication/admin overhead and totals.
	 */
	public static function sync_proposal_communication_overhead( $proposal_id, $project_id = 0 ) {
		$project_id = $project_id ?: (int) self::get_meta( $proposal_id, '_sbcp_project_id', 0 );
		$features   = self::proposal_feature_lines( self::get_proposal_estimate_lines( $proposal_id ) );
		$overhead   = $project_id ? self::build_communication_overhead_line( $project_id, $features ) : null;
		$lines      = $features;

		if ( $overhead ) {
			$lines[] = $overhead;
		}

		update_post_meta( $proposal_id, '_sbcp_estimate_lines', $lines );
		update_post_meta( $proposal_id, '_sbcp_amount', self::proposal_estimate_total_from_lines( $lines ) );

		if ( $overhead ) {
			update_post_meta( $proposal_id, '_sbcp_communication_plan', self::build_communication_plan( $project_id, $overhead ) );
		} else {
			delete_post_meta( $proposal_id, '_sbcp_communication_plan' );
		}
	}

	/**
	 * Build a lightweight update/check-in schedule for the proposal.
	 */
	public static function build_communication_plan( $project_id, $overhead_line ) {
		$events       = array();
		$cadence_days = max( 1, (int) ( $overhead_line['cadence_days'] ?? 7 ) );
		$weeks        = max( 1, (int) ( $overhead_line['estimated_weeks'] ?? 1 ) );
		$start        = strtotime( current_time( 'Y-m-d' ) );

		for ( $day = $cadence_days; $day <= $weeks * 7; $day += $cadence_days ) {
			$events[] = array(
				'label' => __( 'Client update/check-in', 'sbc-client-portal' ),
				'date'  => gmdate( 'Y-m-d', strtotime( '+' . $day . ' days', $start ) ),
			);
		}

		return array(
			'style' => self::project_communication_style( $project_id ),
			'items' => $events,
		);
	}

	/**
	 * Proposal estimate total.
	 */
	public static function proposal_estimate_total( $proposal_id ) {
		return self::proposal_estimate_total_from_lines( self::get_proposal_estimate_lines( $proposal_id ) );
	}

	/**
	 * Proposal estimate total from lines.
	 */
	public static function proposal_estimate_total_from_lines( $lines ) {
		$total = 0;
		foreach ( (array) $lines as $line ) {
			$total += (float) ( $line['total'] ?? 0 );
		}

		return $total;
	}

	/**
	 * Proposal estimate hours.
	 */
	public static function proposal_estimate_hours( $proposal_id ) {
		$total = 0;
		foreach ( self::get_proposal_estimate_lines( $proposal_id ) as $line ) {
			$total += (float) ( $line['hours'] ?? 0 );
		}

		return $total;
	}

	/**
	 * Get deliverables attached to accessible projects.
	 *
	 * @param array $projects Project posts.
	 */
	public static function get_deliverables_for_projects( $projects ) {
		$project_ids = wp_list_pluck( $projects, 'ID' );

		if ( empty( $project_ids ) ) {
			return array();
		}

		$deliverables = get_posts(
			array(
				'post_type'      => 'sbcp_deliverable',
				'post_status'    => 'publish',
				'posts_per_page' => 12,
				'meta_query'     => array(
					array(
						'key'     => '_sbcp_project_id',
						'value'   => $project_ids,
						'compare' => 'IN',
					),
				),
			)
		);

		if ( current_user_can( 'sbcp_view_internal' ) || current_user_can( 'sbcp_manage_portal' ) || current_user_can( 'sbcp_assign_access' ) ) {
			return $deliverables;
		}

		return array_values(
			array_filter(
				$deliverables,
				function ( $deliverable ) {
					return self::is_deliverable_client_visible( $deliverable->ID );
				}
			)
		);
	}

	/**
	 * Get collated project feedback/messages.
	 */
	public static function get_project_feedback( $project_id, $deliverable_id = 0 ) {
		$meta_query = array(
			array(
				'key'   => '_sbcp_context',
				'value' => 'client',
			),
			array(
				'key'   => '_sbcp_project_id',
				'value' => (int) $project_id,
			),
		);

		if ( $deliverable_id ) {
			$meta_query[] = array(
				'key'   => '_sbcp_deliverable_id',
				'value' => (int) $deliverable_id,
			);
		}

		return get_posts(
			array(
				'post_type'      => 'sbcp_message',
				'post_status'    => 'publish',
				'posts_per_page' => 50,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_query'     => $meta_query,
			)
		);
	}

	/**
	 * Render upload panel for accessible projects.
	 *
	 * @param array $projects Project posts.
	 */
	public static function render_upload_panel( $projects ) {
		if ( empty( $projects ) || ! current_user_can( 'sbcp_upload_files' ) ) {
			return;
		}

		self::render_template_part(
			'partials/upload-panel.php',
			array(
				'projects'     => $projects,
				'deliverables' => self::get_deliverables_for_projects( $projects ),
			)
		);
	}

	/**
	 * Render client message panels.
	 *
	 * @param array $clients  Client posts.
	 * @param array $projects Project posts.
	 */
	public static function render_client_message_panels( $clients, $projects ) {
		if ( empty( $clients ) ) {
			return;
		}

		foreach ( $clients as $client ) {
			$client_projects = array_values(
				array_filter(
					$projects,
					function ( $project ) use ( $client ) {
						return (int) self::get_meta( $project->ID, '_sbcp_client_id', 0 ) === (int) $client->ID;
					}
				)
			);

			self::render_message_panel(
				'client',
				$client->ID,
				0,
				sprintf( __( '%s team thread', 'sbc-client-portal' ), get_the_title( $client ) ),
				__( 'Messages here are visible to the client and their assigned creative team.', 'sbc-client-portal' ),
				array( $client ),
				$client_projects
			);
		}
	}

	/**
	 * Render a message board and composer.
	 */
	public static function render_message_panel( $context, $client_id, $project_id, $title, $description, $clients = array(), $projects = array() ) {
		self::render_template_part(
			'partials/message-panel.php',
			array(
				'context'     => $context,
				'client_id'   => $client_id,
				'project_id'  => $project_id,
				'title'       => $title,
				'description' => $description,
				'clients'     => $clients,
				'projects'    => $projects,
				'messages'    => self::get_messages( $context, $client_id, $project_id ),
				'can_message' => 'internal' === $context ? current_user_can( 'sbcp_message_internal' ) : current_user_can( 'sbcp_message_clients' ),
			)
		);
	}

	/**
	 * Get visible messages.
	 */
	public static function get_messages( $context, $client_id = 0, $project_id = 0 ) {
		$meta_query = array(
			array(
				'key'   => '_sbcp_context',
				'value' => $context,
			),
		);

		if ( 'client' === $context ) {
			$meta_query[] = array(
				'key'   => '_sbcp_client_id',
				'value' => (int) $client_id,
			);
		}

		if ( $project_id ) {
			$meta_query[] = array(
				'key'   => '_sbcp_project_id',
				'value' => (int) $project_id,
			);
		}

		return get_posts(
			array(
				'post_type'      => 'sbcp_message',
				'post_status'    => 'publish',
				'posts_per_page' => 8,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_query'     => $meta_query,
			)
		);
	}

	/**
	 * Count messages relevant to current user.
	 */
	public static function message_count( $user_id, $clients ) {
		$client_ids = wp_list_pluck( $clients, 'ID' );
		$count      = 0;

		if ( current_user_can( 'sbcp_view_internal' ) ) {
			$count += count( self::get_messages( 'internal' ) );
		}

		foreach ( $client_ids as $client_id ) {
			$count += count( self::get_messages( 'client', $client_id ) );
		}

		return apply_filters( 'sbcp_user_message_count', $count, $user_id, $client_ids );
	}

	/**
	 * Clients available to a user.
	 */
	public static function get_accessible_clients( $user_id ) {
		if ( current_user_can( 'sbcp_manage_portal' ) || current_user_can( 'sbcp_assign_access' ) ) {
			$clients = get_posts(
				array(
					'post_type'      => 'sbcp_client',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'orderby'        => 'title',
					'order'          => 'ASC',
				)
			);
		} else {
			$clients = get_posts(
				array(
					'post_type'      => 'sbcp_client',
					'post_status'    => 'publish',
					'posts_per_page' => -1,
					'orderby'        => 'title',
					'order'          => 'ASC',
					'meta_query'     => array(
						'relation' => 'OR',
						array(
							'key'     => '_sbcp_client_user_ids',
							'value'   => '"' . (int) $user_id . '"',
							'compare' => 'LIKE',
						),
						array(
							'key'     => '_sbcp_team_user_ids',
							'value'   => '"' . (int) $user_id . '"',
							'compare' => 'LIKE',
						),
					),
				)
			);
		}

		return apply_filters( 'sbcp_user_clients', $clients, $user_id );
	}

	/**
	 * Projects available to a user.
	 */
	public static function get_accessible_projects( $user_id, $clients ) {
		$client_ids = wp_list_pluck( $clients, 'ID' );

		if ( empty( $client_ids ) ) {
			return array();
		}

		$projects = get_posts(
			array(
				'post_type'      => 'sbcp_project',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'orderby'        => 'date',
				'order'          => 'DESC',
				'meta_query'     => array(
					array(
						'key'     => '_sbcp_client_id',
						'value'   => $client_ids,
						'compare' => 'IN',
					),
				),
			)
		);

		return apply_filters( 'sbcp_user_projects', $projects, $user_id, $client_ids );
	}

	/**
	 * Whether a user can access a client.
	 */
	public static function can_access_client( $client_id, $user_id ) {
		if ( ! $client_id ) {
			return current_user_can( 'sbcp_message_internal' );
		}

		if ( current_user_can( 'sbcp_manage_portal' ) || current_user_can( 'sbcp_assign_access' ) ) {
			return true;
		}

		$allowed = in_array( (int) $user_id, self::get_ids_meta( $client_id, '_sbcp_client_user_ids' ), true )
			|| in_array( (int) $user_id, self::get_ids_meta( $client_id, '_sbcp_team_user_ids' ), true );

		return (bool) apply_filters( 'sbcp_can_access_client', $allowed, $client_id, $user_id );
	}

	/**
	 * Whether a user can access a project.
	 */
	public static function can_access_project( $project_id, $user_id ) {
		if ( current_user_can( 'sbcp_manage_portal' ) || current_user_can( 'sbcp_assign_access' ) ) {
			return true;
		}

		$client_id = (int) self::get_meta( $project_id, '_sbcp_client_id', 0 );
		$allowed   = $client_id && self::can_access_client( $client_id, $user_id );

		if ( ! $allowed ) {
			$allowed = in_array( (int) $user_id, self::get_ids_meta( $project_id, '_sbcp_team_user_ids' ), true );
		}

		return (bool) apply_filters( 'sbcp_can_access_project', $allowed, $project_id, $user_id );
	}

	/**
	 * Whether a user can access a deliverable.
	 */
	public static function can_access_deliverable( $deliverable_id, $user_id ) {
		$project_id = (int) self::get_meta( $deliverable_id, '_sbcp_project_id', 0 );
		$allowed    = $project_id && self::can_access_project( $project_id, $user_id );

		if ( $allowed && ! current_user_can( 'sbcp_view_internal' ) && ! current_user_can( 'sbcp_manage_portal' ) && ! current_user_can( 'sbcp_assign_access' ) ) {
			$allowed = self::is_deliverable_client_visible( $deliverable_id );
		}

		return (bool) apply_filters( 'sbcp_can_access_deliverable', $allowed, $deliverable_id, $user_id );
	}

	/**
	 * Whether a user can access an invoice, proposal, or contract.
	 */
	public static function can_access_business_record( $record_id, $user_id ) {
		if ( current_user_can( 'sbcp_manage_portal' ) || current_user_can( 'sbcp_assign_access' ) ) {
			return true;
		}

		$project_id = (int) self::get_meta( $record_id, '_sbcp_project_id', 0 );
		$client_id  = (int) self::get_meta( $record_id, '_sbcp_client_id', 0 );
		$allowed    = $project_id ? self::can_access_project( $project_id, $user_id ) : false;

		if ( ! $allowed && $client_id ) {
			$allowed = self::can_access_client( $client_id, $user_id );
		}

		if ( $allowed && ! current_user_can( 'sbcp_view_internal' ) ) {
			$allowed = ! in_array( self::get_meta( $record_id, '_sbcp_status', 'draft' ), array( 'draft', 'archived', 'void' ), true );
		}

		return (bool) apply_filters( 'sbcp_can_access_business_record', $allowed, $record_id, $user_id );
	}

	/**
	 * Send notification for a new portal message.
	 */
	public static function send_message_notification( $message_id, $context, $client_id, $project_id ) {
		$message = get_post( $message_id );
		if ( ! $message || ! self::notifications_enabled() ) {
			return;
		}

		$recipients = 'internal' === $context ? self::internal_recipient_emails( 'internal_messages' ) : self::recipient_emails( $client_id, $project_id, 'messages' );
		$subject    = sprintf( __( 'New portal message: %s', 'sbc-client-portal' ), get_the_title( $message ) );
		$body       = sprintf(
			"%s\n\n%s\n\n%s",
			sprintf( __( 'From: %s', 'sbc-client-portal' ), get_the_author_meta( 'display_name', $message->post_author ) ),
			wp_strip_all_tags( $message->post_content ),
			home_url()
		);

		self::notify( $recipients, $subject, $body );
	}

	/**
	 * Send notification for a portal upload.
	 */
	public static function send_file_notification( $attachment_id, $deliverable_id, $project_id, $user_id ) {
		if ( ! self::notifications_enabled() ) {
			return;
		}

		$client_id  = (int) self::get_meta( $project_id, '_sbcp_client_id', 0 );
		$recipients = self::is_deliverable_client_visible( $deliverable_id ) ? self::recipient_emails( $client_id, $project_id, 'uploads' ) : self::internal_recipient_emails( 'uploads' );
		$subject    = sprintf( __( 'New portal upload: %s', 'sbc-client-portal' ), get_the_title( $attachment_id ) );
		$body       = sprintf(
			"%s\n\n%s\n%s",
			sprintf( __( 'Uploaded by: %s', 'sbc-client-portal' ), get_the_author_meta( 'display_name', $user_id ) ),
			sprintf( __( 'Project: %s', 'sbc-client-portal' ), get_the_title( $project_id ) ),
			wp_get_attachment_url( $attachment_id )
		);

		self::notify( $recipients, $subject, $body );
	}

	/**
	 * Send notification when a proof set is officially sent.
	 */
	public static function send_proof_notification( $deliverable_id, $attachment_ids, $user_id ) {
		if ( ! self::notifications_enabled() ) {
			return;
		}

		$project_id = (int) self::get_meta( $deliverable_id, '_sbcp_project_id', 0 );
		$client_id  = (int) self::get_meta( $project_id, '_sbcp_client_id', 0 );
		$subject    = sprintf( __( 'Proof ready for review: %s', 'sbc-client-portal' ), get_the_title( $deliverable_id ) );
		$body       = sprintf(
			"%s\n%s\n%s",
			sprintf( __( 'Sent by: %s', 'sbc-client-portal' ), get_the_author_meta( 'display_name', $user_id ) ),
			sprintf( __( 'Project: %s', 'sbc-client-portal' ), get_the_title( $project_id ) ),
			home_url()
		);

		self::notify( self::recipient_emails( $client_id, $project_id, 'uploads' ), $subject, $body );
	}

	/**
	 * Send notification for a deliverable decision.
	 */
	public static function send_deliverable_notification( $deliverable_id, $decision, $note, $user_id ) {
		if ( ! self::notifications_enabled() ) {
			return;
		}

		$project_id = (int) self::get_meta( $deliverable_id, '_sbcp_project_id', 0 );
		$client_id  = (int) self::get_meta( $project_id, '_sbcp_client_id', 0 );
		$subject    = sprintf( __( 'Deliverable %1$s: %2$s', 'sbc-client-portal' ), self::pretty_status( $decision ), get_the_title( $deliverable_id ) );
		$body       = sprintf(
			"%s\n%s\n\n%s",
			sprintf( __( 'Decision by: %s', 'sbc-client-portal' ), get_the_author_meta( 'display_name', $user_id ) ),
			sprintf( __( 'Project: %s', 'sbc-client-portal' ), get_the_title( $project_id ) ),
			$note ? $note : __( 'No note provided.', 'sbc-client-portal' )
		);

		self::notify( self::recipient_emails( $client_id, $project_id, 'approvals' ), $subject, $body );
	}

	/**
	 * Check notification setting.
	 */
	private static function notifications_enabled() {
		$options = self::get_options();
		return ! empty( $options['notifications_enabled'] );
	}

	/**
	 * Send one plain-text email to unique recipients.
	 */
	private static function notify( $recipients, $subject, $body ) {
		$recipients = array_values( array_unique( array_filter( array_map( 'sanitize_email', (array) $recipients ) ) ) );
		if ( empty( $recipients ) ) {
			return;
		}

		$options = self::get_options();
		$prefix  = trim( $options['notify_subject_prefix'] ?? '' );
		$subject = $prefix ? $prefix . ' ' . $subject : $subject;

		wp_mail( $recipients, $subject, $body );
	}

	/**
	 * Recipient emails for a client/project thread.
	 */
	private static function recipient_emails( $client_id = 0, $project_id = 0, $channel = 'messages' ) {
		$user_ids = array();

		if ( $client_id ) {
			$user_ids = array_merge(
				$user_ids,
				self::get_ids_meta( $client_id, '_sbcp_client_user_ids' ),
				self::get_ids_meta( $client_id, '_sbcp_team_user_ids' )
			);
		}

		if ( $project_id ) {
			$user_ids = array_merge( $user_ids, self::get_ids_meta( $project_id, '_sbcp_team_user_ids' ) );
		}

		$emails = array();
		foreach ( array_unique( array_filter( array_map( 'absint', $user_ids ) ) ) as $user_id ) {
			if ( ! self::user_allows_notification( $user_id, $channel ) ) {
				continue;
			}

			$user = get_userdata( $user_id );
			if ( $user && $user->user_email ) {
				$emails[] = $user->user_email;
			}
		}

		return apply_filters( 'sbcp_notification_recipients', $emails, $client_id, $project_id, $channel );
	}

	/**
	 * Internal team recipients.
	 */
	private static function internal_recipient_emails( $channel = 'internal_messages' ) {
		$users  = get_users( array( 'role__in' => array( 'sbcp_controller', 'sbcp_creative', 'administrator' ) ) );
		$emails = array();

		foreach ( $users as $user ) {
			if ( self::user_allows_notification( $user->ID, $channel ) ) {
				$emails[] = $user->user_email;
			}
		}

		return apply_filters( 'sbcp_internal_notification_recipients', $emails, $channel );
	}

	/**
	 * Check a user's notification preference for a channel.
	 */
	private static function user_allows_notification( $user_id, $channel ) {
		$preferences = self::get_user_notification_preferences( $user_id );

		return (bool) apply_filters( 'sbcp_user_allows_notification', ! empty( $preferences[ $channel ] ), $user_id, $channel, $preferences );
	}

	/**
	 * Add useful admin list columns.
	 */
	public static function admin_columns( $columns ) {
		$post_type = get_current_screen()->post_type ?? '';
		$insert    = array();

		if ( 'sbcp_client' === $post_type ) {
			$insert = array(
				'sbcp_status' => __( 'Status', 'sbc-client-portal' ),
				'sbcp_team'   => __( 'Team', 'sbc-client-portal' ),
			);
		}

		if ( 'sbcp_project' === $post_type ) {
			$insert = array(
				'sbcp_client' => __( 'Client', 'sbc-client-portal' ),
				'sbcp_status' => __( 'Status', 'sbc-client-portal' ),
				'sbcp_due'    => __( 'Due', 'sbc-client-portal' ),
			);
		}

		if ( 'sbcp_deliverable' === $post_type ) {
			$insert = array(
				'sbcp_project'  => __( 'Project', 'sbc-client-portal' ),
				'sbcp_status'   => __( 'Status', 'sbc-client-portal' ),
				'sbcp_approval' => __( 'Approval', 'sbc-client-portal' ),
				'sbcp_due'      => __( 'Due', 'sbc-client-portal' ),
			);
		}

		if ( 'sbcp_message' === $post_type ) {
			$insert = array(
				'sbcp_context' => __( 'Thread', 'sbc-client-portal' ),
				'sbcp_client'  => __( 'Client', 'sbc-client-portal' ),
				'sbcp_project' => __( 'Project', 'sbc-client-portal' ),
			);
		}

		if ( in_array( $post_type, array( 'sbcp_invoice', 'sbcp_proposal', 'sbcp_contract' ), true ) ) {
			$insert = array(
				'sbcp_client' => __( 'Client', 'sbc-client-portal' ),
				'sbcp_project' => __( 'Project', 'sbc-client-portal' ),
				'sbcp_status' => __( 'Status', 'sbc-client-portal' ),
				'sbcp_amount' => __( 'Amount', 'sbc-client-portal' ),
				'sbcp_due'    => __( 'Due', 'sbc-client-portal' ),
			);
		}

		if ( 'sbcp_time_entry' === $post_type ) {
			$insert = array(
				'sbcp_project' => __( 'Project', 'sbc-client-portal' ),
				'sbcp_time'    => __( 'Time', 'sbc-client-portal' ),
				'sbcp_due'     => __( 'Work Date', 'sbc-client-portal' ),
				'sbcp_status'  => __( 'Status', 'sbc-client-portal' ),
			);
		}

		if ( 'sbcp_library_item' === $post_type ) {
			$insert = array(
				'sbcp_context' => __( 'Type', 'sbc-client-portal' ),
				'sbcp_status'  => __( 'Status', 'sbc-client-portal' ),
			);
		}

		if ( 'sbcp_estimate_block' === $post_type ) {
			$insert = array(
				'sbcp_context' => __( 'Category', 'sbc-client-portal' ),
				'sbcp_time'    => __( 'Standard', 'sbc-client-portal' ),
				'sbcp_amount'  => __( 'Rate', 'sbc-client-portal' ),
				'sbcp_status'  => __( 'Status', 'sbc-client-portal' ),
			);
		}

		if ( 'sbcp_calendar_event' === $post_type ) {
			$insert = array(
				'sbcp_client'  => __( 'Client', 'sbc-client-portal' ),
				'sbcp_project' => __( 'Project', 'sbc-client-portal' ),
				'sbcp_due'     => __( 'Event Date', 'sbc-client-portal' ),
				'sbcp_context' => __( 'Source', 'sbc-client-portal' ),
				'sbcp_status'  => __( 'Status', 'sbc-client-portal' ),
			);
		}

		return array_slice( $columns, 0, 2, true ) + $insert + array_slice( $columns, 2, null, true );
	}

	/**
	 * Render admin list columns.
	 */
	public static function admin_column_content( $column, $post_id ) {
		if ( 'sbcp_client' === $column ) {
			$client_id = (int) self::get_meta( $post_id, '_sbcp_client_id', 0 );
			echo $client_id ? esc_html( get_the_title( $client_id ) ) : '&mdash;';
		}

		if ( 'sbcp_project' === $column ) {
			$project_id = (int) self::get_meta( $post_id, '_sbcp_project_id', 0 );
			echo $project_id ? esc_html( get_the_title( $project_id ) ) : '&mdash;';
		}

		if ( 'sbcp_status' === $column ) {
			echo esc_html( self::pretty_status( self::get_meta( $post_id, '_sbcp_status', 'active' ) ) );
		}

		if ( 'sbcp_approval' === $column ) {
			echo esc_html( self::pretty_status( self::get_meta( $post_id, '_sbcp_approval_status', 'pending' ) ) );
		}

		if ( 'sbcp_due' === $column ) {
			$due = 'sbcp_time_entry' === get_post_type( $post_id ) ? self::get_meta( $post_id, '_sbcp_work_date', '' ) : self::get_meta( $post_id, '_sbcp_due_date', '' );
			if ( 'sbcp_calendar_event' === get_post_type( $post_id ) ) {
				$due = self::get_meta( $post_id, '_sbcp_event_date', '' );
			}
			echo $due ? esc_html( date_i18n( get_option( 'date_format' ), strtotime( $due ) ) ) : '&mdash;';
		}

		if ( 'sbcp_context' === $column ) {
			$key = 'sbcp_library_item' === get_post_type( $post_id ) ? '_sbcp_library_type' : '_sbcp_context';
			if ( 'sbcp_estimate_block' === get_post_type( $post_id ) ) {
				$key = '_sbcp_category';
			}
			if ( 'sbcp_calendar_event' === get_post_type( $post_id ) ) {
				$key = '_sbcp_event_source';
			}
			echo esc_html( self::pretty_status( self::get_meta( $post_id, $key, 'client' ) ) );
		}

		if ( 'sbcp_amount' === $column ) {
			$amount = 'sbcp_estimate_block' === get_post_type( $post_id ) ? self::format_money( self::get_meta( $post_id, '_sbcp_rate', '' ) ) : self::format_money( self::get_meta( $post_id, '_sbcp_amount', '' ) );
			echo $amount ? esc_html( $amount ) : '&mdash;';
		}

		if ( 'sbcp_time' === $column ) {
			if ( 'sbcp_estimate_block' === get_post_type( $post_id ) ) {
				echo esc_html( sprintf( __( '%s half-days', 'sbc-client-portal' ), self::get_meta( $post_id, '_sbcp_standard_units', 0 ) ) );
			} else {
				echo esc_html( self::format_minutes( self::get_meta( $post_id, '_sbcp_minutes', 0 ) ) );
			}
		}

		if ( 'sbcp_team' === $column ) {
			$names = array();
			foreach ( self::get_ids_meta( $post_id, '_sbcp_team_user_ids' ) as $user_id ) {
				$user = get_userdata( $user_id );
				if ( $user ) {
					$names[] = $user->display_name;
				}
			}
			echo $names ? esc_html( implode( ', ', $names ) ) : '&mdash;';
		}
	}

	/**
	 * Register optional ACF local field hints when ACF Pro is active.
	 */
	public static function register_acf_fields() {
		if ( ! function_exists( 'acf_add_local_field_group' ) ) {
			return;
		}

		acf_add_local_field_group(
			array(
				'key'      => 'group_sbcp_extensions',
				'title'    => __( 'Portal Extension Notes', 'sbc-client-portal' ),
				'fields'   => array(
					array(
						'key'           => 'field_sbcp_private_notes',
						'label'         => __( 'Private production notes', 'sbc-client-portal' ),
						'name'          => 'sbcp_private_notes',
						'type'          => 'textarea',
						'instructions'  => __( 'Optional ACF-powered notes for teams that want richer project records without forking the portal plugin.', 'sbc-client-portal' ),
						'rows'          => 4,
					),
				),
				'location' => array(
					array(
						array(
							'param'    => 'post_type',
							'operator' => '==',
							'value'    => 'sbcp_project',
						),
					),
				),
			)
		);
	}

	/**
	 * Build inline CSS variables.
	 */
	public static function css_vars( $preset, $options ) {
		$ink    = $options['primary_color'] ?: $preset['ink'];
		$accent = $options['accent_color'] ?: $preset['accent'];

		return sprintf(
			'--sbcp-ink:%1$s;--sbcp-paper:%2$s;--sbcp-cream:%3$s;--sbcp-accent:%4$s;--sbcp-hot:%5$s;--sbcp-cool:%6$s;--sbcp-muted:%7$s;',
			esc_attr( $ink ),
			esc_attr( $preset['paper'] ),
			esc_attr( $preset['cream'] ),
			esc_attr( $accent ),
			esc_attr( $preset['hot'] ),
			esc_attr( $preset['cool'] ),
			esc_attr( $preset['muted'] )
		);
	}

	/**
	 * Active preset.
	 */
	public static function active_preset() {
		$options = self::get_options();
		$presets = self::presets();
		return $presets[ $options['theme_preset'] ] ?? reset( $presets );
	}

	/**
	 * Dashboard title for a user.
	 */
	public static function dashboard_title( $user ) {
		if ( current_user_can( 'sbcp_assign_access' ) ) {
			return __( 'controller dash', 'sbc-client-portal' );
		}

		if ( current_user_can( 'sbcp_view_internal' ) ) {
			return __( 'creative cab', 'sbc-client-portal' );
		}

		return sprintf( __( 'welcome, %s', 'sbc-client-portal' ), $user->display_name ?: $user->user_login );
	}

	/**
	 * Brand initials.
	 */
	public static function initials( $name ) {
		$parts = preg_split( '/\s+/', trim( wp_strip_all_tags( $name ) ) );
		$letters = '';

		foreach ( array_slice( $parts, 0, 3 ) as $part ) {
			$letters .= strtoupper( substr( $part, 0, 1 ) );
		}

		return $letters ?: 'SBC';
	}

	/**
	 * Pretty status label.
	 */
	public static function pretty_status( $status ) {
		return ucwords( str_replace( '-', ' ', (string) $status ) );
	}

	/**
	 * Format money for portal display.
	 */
	public static function format_money( $amount ) {
		if ( '' === (string) $amount ) {
			return '';
		}

		return '$' . number_format_i18n( (float) $amount, 2 );
	}

	/**
	 * Format minutes as hours/minutes.
	 */
	public static function format_minutes( $minutes ) {
		$minutes = absint( $minutes );
		$hours   = floor( $minutes / 60 );
		$rest    = $minutes % 60;

		if ( $hours && $rest ) {
			return sprintf( __( '%1$dh %2$dm', 'sbc-client-portal' ), $hours, $rest );
		}

		if ( $hours ) {
			return sprintf( __( '%dh', 'sbc-client-portal' ), $hours );
		}

		return sprintf( __( '%dm', 'sbc-client-portal' ), $rest );
	}

	/**
	 * Get post meta with default.
	 */
	public static function get_meta( $post_id, $key, $default = '' ) {
		$value = get_post_meta( $post_id, $key, true );
		return '' === $value || null === $value ? $default : $value;
	}

	/**
	 * Get ID array meta.
	 */
	public static function get_ids_meta( $post_id, $key ) {
		$value = get_post_meta( $post_id, $key, true );
		return array_values( array_filter( array_map( 'absint', is_array( $value ) ? $value : array() ) ) );
	}

	/**
	 * Save IDs.
	 */
	private static function save_ids_meta( $post_id, $key, $value ) {
		$value = is_array( $value ) ? $value : array();
		update_post_meta( $post_id, $key, array_values( array_unique( array_filter( array_map( 'absint', $value ) ) ) ) );
	}

	/**
	 * Save text.
	 */
	private static function save_text_meta( $post_id, $key, $value ) {
		update_post_meta( $post_id, $key, sanitize_text_field( wp_unslash( $value ) ) );
	}

	/**
	 * Save int.
	 */
	private static function save_int_meta( $post_id, $key, $value ) {
		update_post_meta( $post_id, $key, absint( $value ) );
	}

	/**
	 * Save money value.
	 */
	private static function save_money_meta( $post_id, $key, $value ) {
		update_post_meta( $post_id, $key, preg_replace( '/[^0-9.]/', '', (string) wp_unslash( $value ) ) );
	}

	/**
	 * Save URL.
	 */
	private static function save_url_meta( $post_id, $key, $value ) {
		update_post_meta( $post_id, $key, esc_url_raw( wp_unslash( $value ) ) );
	}

	/**
	 * User multiselect field.
	 */
	private static function select_users_field( $name, $label, $selected, $roles ) {
		$users = get_users( array( 'role__in' => $roles, 'orderby' => 'display_name' ) );
		?>
		<p><strong><?php echo esc_html( $label ); ?></strong></p>
		<select name="<?php echo esc_attr( $name ); ?>[]" multiple style="width:100%;min-height:120px;">
			<?php foreach ( $users as $user ) : ?>
				<option value="<?php echo esc_attr( (string) $user->ID ); ?>" <?php selected( in_array( (int) $user->ID, $selected, true ) ); ?>><?php echo esc_html( $user->display_name . ' (' . $user->user_email . ')' ); ?></option>
			<?php endforeach; ?>
		</select>
		<?php
	}

	/**
	 * Status select field.
	 */
	private static function status_field( $name, $selected, $statuses ) {
		?>
		<p>
			<label><strong><?php esc_html_e( 'Status', 'sbc-client-portal' ); ?></strong></label>
			<select name="<?php echo esc_attr( $name ); ?>" style="width:100%;">
				<?php foreach ( $statuses as $status ) : ?>
					<option value="<?php echo esc_attr( $status ); ?>" <?php selected( $selected, $status ); ?>><?php echo esc_html( self::pretty_status( $status ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
	}

	/**
	 * Generic select field.
	 */
	private static function select_field( $name, $label, $selected, $options ) {
		?>
		<p>
			<label><strong><?php echo esc_html( $label ); ?></strong></label>
			<select name="<?php echo esc_attr( $name ); ?>" style="width:100%;">
				<?php foreach ( $options as $value => $option_label ) : ?>
					<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $selected, $value ); ?>><?php echo esc_html( $option_label ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
	}

	/**
	 * Date field.
	 */
	private static function date_field( $name, $label, $value ) {
		?>
		<p>
			<label><strong><?php echo esc_html( $label ); ?></strong></label>
			<input type="date" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" style="width:100%;">
		</p>
		<?php
	}

	/**
	 * Text field.
	 */
	private static function text_field( $name, $label, $value, $type = 'text', $step = '' ) {
		?>
		<p>
			<label><strong><?php echo esc_html( $label ); ?></strong></label>
			<input type="<?php echo esc_attr( $type ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php echo $step ? 'step="' . esc_attr( $step ) . '"' : ''; ?> style="width:100%;">
		</p>
		<?php
	}

	/**
	 * Client select.
	 */
	private static function client_select_field( $name, $selected ) {
		$clients = get_posts( array( 'post_type' => 'sbcp_client', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
		?>
		<p>
			<label><strong><?php esc_html_e( 'Client', 'sbc-client-portal' ); ?></strong></label>
			<select name="<?php echo esc_attr( $name ); ?>" style="width:100%;">
				<option value="0"><?php esc_html_e( 'None', 'sbc-client-portal' ); ?></option>
				<?php foreach ( $clients as $client ) : ?>
					<option value="<?php echo esc_attr( (string) $client->ID ); ?>" <?php selected( $selected, $client->ID ); ?>><?php echo esc_html( get_the_title( $client ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
	}

	/**
	 * Project select.
	 */
	private static function project_select_field( $name, $selected ) {
		$projects = get_posts( array( 'post_type' => 'sbcp_project', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'title', 'order' => 'ASC' ) );
		?>
		<p>
			<label><strong><?php esc_html_e( 'Project', 'sbc-client-portal' ); ?></strong></label>
			<select name="<?php echo esc_attr( $name ); ?>" style="width:100%;">
				<option value="0"><?php esc_html_e( 'None', 'sbc-client-portal' ); ?></option>
				<?php foreach ( $projects as $project ) : ?>
					<option value="<?php echo esc_attr( (string) $project->ID ); ?>" <?php selected( $selected, $project->ID ); ?>><?php echo esc_html( get_the_title( $project ) ); ?></option>
				<?php endforeach; ?>
			</select>
		</p>
		<?php
	}
}

register_activation_hook( __FILE__, array( 'SBCP_Client_Portal', 'activate' ) );
register_deactivation_hook( __FILE__, array( 'SBCP_Client_Portal', 'deactivate' ) );
SBCP_Client_Portal::init();
