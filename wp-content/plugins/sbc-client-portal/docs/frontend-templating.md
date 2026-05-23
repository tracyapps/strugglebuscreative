# Frontend Templating and Styling

Struggle Bus Client Portal supports two frontend install patterns:

1. Shortcode method: add `[sbc_portal]` to any page.
2. Template method: assign the page template `Client Portal Full Width`.

The shortcode method is fast and portable. The template method is the recommended production path for agencies because it avoids narrow theme content columns and gives you a clean full-width shell for white-label portal work.

## Recommended Setup

1. Create or open the WordPress page that should host the portal.
2. In Page Attributes, set Template to `Client Portal Full Width`.
3. Leave the page content empty, or use it only for internal editor notes. The template renders the portal directly.
4. Open `Client Portal > Settings` and set that page as the Portal page.

On activation, the plugin-created starter Portal page is automatically assigned the full-width template.

## Theme Overrides

Plugin templates live in:

```text
wp-content/plugins/sbc-client-portal/templates/
```

To override a template, copy it into your active theme at:

```text
wp-content/themes/your-theme/sbc-client-portal/
```

For example:

```text
wp-content/themes/your-theme/sbc-client-portal/sbcp-portal-full-width.php
```

The plugin checks the theme override folder first, then falls back to its bundled template.

## Bundled Templates

### `sbcp-portal-full-width.php`

Registers as the WordPress page template `Client Portal Full Width`.

It calls:

```php
echo SBCP_Client_Portal::portal_shortcode();
```

This means the template method and shortcode method share the same portal UI and capabilities.

Available hooks:

```php
do_action( 'sbcp_before_portal_page_template', $page_id );
do_action( 'sbcp_after_portal_page_template', $page_id );
```

Use these hooks to add agency-specific notices, dashboards, help links, or onboarding panels without editing plugin core.

## Frontend Partials

The portal UI is split into overrideable partials:

```text
partials/portal.php
partials/hero.php
partials/operations.php
partials/notice.php
partials/stats.php
partials/stat-card.php
partials/clients.php
partials/projects.php
partials/project-detail.php
partials/project-focus.php
partials/project-timeline.php
partials/deliverables.php
partials/business-desk.php
partials/message-panel.php
partials/upload-panel.php
partials/intake.php
partials/login.php
```

Override any partial by copying it to:

```text
wp-content/themes/your-theme/sbc-client-portal/partials/{partial-name}.php
```

For example:

```text
wp-content/themes/your-theme/sbc-client-portal/partials/hero.php
```

The shortcode and full-width page template both use the same partials. Customize once, and both rendering methods inherit the change.

## Template Part Hooks

Every template part is wrapped with:

```php
do_action( 'sbcp_before_template_part', $template_name, $args );
do_action( 'sbcp_after_template_part', $template_name, $args );
```

You can also filter variables before a template is loaded:

```php
add_filter( 'sbcp_template_args', function ( $args, $template_name ) {
	if ( 'partials/hero.php' === $template_name ) {
		$args['dashboard_title'] = 'client command center';
	}

	return $args;
}, 10, 2 );
```

Use the filter for small copy/data adjustments. Use theme overrides when the markup or layout needs to change.

## Partial Data

Common partial variables:

```text
portal.php: options, user, clients, projects, is_team, sections, stats, css_vars, theme_class, dashboard_title, brand_initials
hero.php: options, user, dashboard_title, brand_initials
operations.php: options, presets, clients, projects, portal_url, maintenance_url, access_clients, access_projects, client_people, team_people, selected_client, selected_client_id, client_user_ids, team_user_ids, linked_project_ids
stats.php: stats
stat-card.php: label, value, caption
clients.php: clients
projects.php: projects
project-detail.php: project, client_id, deliverables, selected_deliverable, feedback
project-focus.php: project, focus
project-timeline.php: project, events
deliverables.php: items, projects
business-desk.php: clients, projects, invoices, proposals, contracts, time_entries, estimate_blocks, calendar_url
message-panel.php: context, client_id, project_id, title, description, clients, projects, messages, can_message
upload-panel.php: projects
intake.php: options
login.php: redirect
```

Useful public helpers inside overrides:

```php
SBCP_Client_Portal::render_template_part( $template_name, $args );
SBCP_Client_Portal::get_template_html( $template_name, $args );
SBCP_Client_Portal::portal_url( $args );
SBCP_Client_Portal::get_meta( $post_id, $key, $default );
SBCP_Client_Portal::get_ids_meta( $post_id, $key );
SBCP_Client_Portal::pretty_status( $status );
SBCP_Client_Portal::get_messages( $context, $client_id, $project_id );
SBCP_Client_Portal::get_project_feedback( $project_id, $deliverable_id );
SBCP_Client_Portal::get_deliverables_for_projects( $projects );
SBCP_Client_Portal::get_project_focus( $project, $deliverables );
SBCP_Client_Portal::get_project_timeline_events( $project_id, $deliverables );
SBCP_Client_Portal::get_business_records( $post_type, $clients, $projects );
SBCP_Client_Portal::get_time_entries_for_projects( $projects, $limit );
SBCP_Client_Portal::can_access_business_record( $record_id, $user_id );
SBCP_Client_Portal::format_money( $amount );
SBCP_Client_Portal::format_minutes( $minutes );
SBCP_Client_Portal::get_deliverable_attachment_ids( $deliverable_id, $client_visible_only );
SBCP_Client_Portal::is_deliverable_locked_for_upload( $deliverable_id );
SBCP_Client_Portal::is_deliverable_client_visible( $deliverable_id );
SBCP_Client_Portal::get_attachment_log( $deliverable_id );
SBCP_Client_Portal::get_approval_history( $deliverable_id );
```

## Deliverable Lifecycle

Deliverables support a simple production lifecycle:

```text
Upload proof file(s)
Assemble internal draft proof
Send proof to client
Review deliverable
Approve or request revision
Upload revised proof file(s) when needed
Approve final version
```

When a user uploads files, they can either create a new upload deliverable or attach the files to an existing editable deliverable. Attached files are stored in `_sbcp_attachment_ids`, and upload events are stored in `_sbcp_attachment_log`.

Creative team members can keep adding files while a deliverable is in `drafting` or `revision`. Sending the proof snapshots the current file set into `_sbcp_sent_attachment_ids`, changes the deliverable to `ready-review`, and locks additional uploads until a revision is requested.

Client-facing users only see deliverables that have been sent to the client. Approval decisions are stored in `_sbcp_approval_history`. When a deliverable is approved, the latest sent attachment is stored as `_sbcp_final_attachment_id`.

Useful deliverable meta:

```text
_sbcp_attachment_ids
_sbcp_sent_attachment_ids
_sbcp_attachment_log
_sbcp_latest_attachment_id
_sbcp_final_attachment_id
_sbcp_approval_status
_sbcp_approval_note
_sbcp_approval_history
_sbcp_approved_by
_sbcp_approval_date
```

## Project Review Screens

Project cards link into a focused review room using query args:

```text
?sbcp_project=123
?sbcp_project=123&sbcp_deliverable=456
```

The review room shows:

```text
Project summary
All attached deliverables
Selected deliverable proof/review panel
Embedded proof files
Internal multi-file upload controls for editable proof sets
Send-to-client controls for creative teams
Approve/request revision controls
Feedback composer
Collated feedback across all deliverables and proof files
Version and approval history
```

The focused project UI is powered by reusable PHP helpers and a matching REST endpoint:

```text
GET /wp-json/sbc-client-portal/v1/projects/{id}/overview
```

The response includes:

```text
id
title
focus
timeline
```

The endpoint uses the same project access checks as the portal, so future dynamic dashboard blocks can reuse the same source of truth without duplicating permission logic.

Feedback created from the review room is stored as `sbcp_message` with:

```text
_sbcp_context = client
_sbcp_client_id
_sbcp_project_id
_sbcp_deliverable_id
_sbcp_attachment_id
```

This keeps individual proof comments tied to a file/deliverable while still allowing the project screen to show every thread in one overview.

The bundled project detail template embeds common proof formats directly:

```text
Images
PDFs
Video
Audio
Fallback file cards for other file types
```

## Notification Preferences

Users can manage portal email preferences from their WordPress profile screen.

Supported channels:

```text
messages
internal_messages
uploads
approvals
```

Developers can override delivery decisions with:

```php
add_filter( 'sbcp_user_allows_notification', function ( $allowed, $user_id, $channel, $preferences ) {
	return $allowed;
}, 10, 4 );
```

## Business Desk

The `business` portal section renders `partials/business-desk.php`.

Business Desk records:

```text
sbcp_invoice
sbcp_proposal
sbcp_contract
sbcp_time_entry
sbcp_library_item
sbcp_estimate_block
```

Invoices, proposals, and contracts are routed with:

```text
_sbcp_client_id
_sbcp_project_id
_sbcp_status
_sbcp_due_date
_sbcp_amount
_sbcp_payment_url
```

Proposal acceptance and contract signing store:

```text
_sbcp_signed_by
_sbcp_signed_user_id
_sbcp_signed_at
```

Time entries are internal-first and store:

```text
_sbcp_project_id
_sbcp_client_id
_sbcp_work_date
_sbcp_minutes
_sbcp_service_type
_sbcp_status
```

Library items use `_sbcp_library_type` for:

```text
case-study
service
process
team-profile
boilerplate
proposal-section
quote-note
payment-term
contract-term
```

Internal users with business permissions can append active Library Items to proposal drafts from the Business Desk. This is an intentionally simple first pass so the portal can keep collecting useful proposal language before a fuller document-builder architecture is designed.

Seed starter proposal language and quote blocks from:

```text
Client Portal > Tools > Starter proposal library
```

The first pass intentionally supports external payment links instead of owning payment processing. That keeps the standalone plugin useful now and leaves a clean path for Stripe, WooCommerce, or accounting integrations later.

## Estimate Blocks

Estimate Blocks are reusable quote Lego pieces. Each block stores simple, standard, and custom half-day values. One half-day equals 4 hours.

Estimate Block meta:

```text
_sbcp_category
_sbcp_client_label
_sbcp_rate
_sbcp_simple_units
_sbcp_standard_units
_sbcp_custom_units
_sbcp_status
```

Proposal estimate lines are stored in `_sbcp_estimate_lines` and include:

```text
block_id
label
internal
complexity
quantity
units
hours
rate
total
category
created_at
```

Useful helpers:

```php
SBCP_Client_Portal::estimate_complexities();
SBCP_Client_Portal::build_estimate_line( $block_id, $complexity, $quantity, $custom_label );
SBCP_Client_Portal::get_proposal_estimate_lines( $proposal_id );
SBCP_Client_Portal::proposal_estimate_total( $proposal_id );
SBCP_Client_Portal::proposal_estimate_hours( $proposal_id );
SBCP_Client_Portal::get_estimate_blocks();
```

The Business Desk quote builder defaults to `standard` complexity so the team starts from the middle and adjusts down or up only when the scope actually calls for it.

## Communication and Admin Overhead

Clients and projects can store a communication preference:

```text
_sbcp_communication_style
```

Supported values:

```text
deliverables_only
weekly_email
weekly_checkin
high_touch
```

When estimate blocks are added to a proposal, the plugin automatically rebuilds one special estimate line:

```text
type = communication_overhead
label = Project communication, meetings, and admin
```

That line covers the work that is easy to forget:

```text
meetings
update emails
client communication
project admin
coordination buffer
```

The calculation uses the proposal's feature/task hours, a communication-hours-per-week value, and a baseline admin percentage. It rounds up to the nearest half-day so the quote stays aligned to the same estimating model as the feature blocks.

The proposal also stores `_sbcp_communication_plan`, a lightweight schedule of future update/check-in dates. This is intentionally local data first; Google Calendar/Outlook automation can be added later through an extension layer.

Useful helpers:

```php
SBCP_Client_Portal::communication_styles();
SBCP_Client_Portal::communication_style_settings();
SBCP_Client_Portal::project_communication_style( $project_id );
SBCP_Client_Portal::build_communication_overhead_line( $project_id, $feature_lines );
SBCP_Client_Portal::sync_proposal_communication_overhead( $proposal_id, $project_id );
SBCP_Client_Portal::build_communication_plan( $project_id, $overhead_line );
```

## Calendar Feeds

The portal publishes secure one-way iCalendar feeds. This avoids paid workspace accounts for every contractor while still letting drivers subscribe from the calendar app they already use.

Feed URL patterns:

```text
All accessible dates: ?sbcp_calendar_feed=1&token=...
Client-scoped dates: ?sbcp_calendar_feed=1&token=...&client_id=123
Project-scoped dates: ?sbcp_calendar_feed=1&token=...&project_id=456
```

Each user receives a private token stored in:

```text
_sbcp_calendar_token
```

Calendar feeds can include:

```text
Project due dates
Deliverable due dates
Invoice due dates
Proposal due dates
Contract due dates
Proposal communication/check-in plan dates
```

Useful helpers:

```php
SBCP_Client_Portal::calendar_feed_url( $user_id, $args );
SBCP_Client_Portal::calendar_events_for_user( $user_id, $project_id, $client_id );
```

Calendar subscriptions are intentionally one-way. Editing still happens in the portal, then the subscribed calendar refreshes from the feed. Feed refresh timing depends on the calendar app.

### WordPress Calendar Events

The portal also supports real WordPress calendar event records:

```text
sbcp_calendar_event
```

These records are useful for items that are not generated from existing project objects:

```text
Client meetings
Internal production check-ins
Driver vacation/time off
Tentative hold dates
Custom milestones
```

Calendar events use the `sbcp_calendar_feed` taxonomy. Default feed buckets:

```text
deliverable-dates
client-meetings
driver-time-off
project-milestones
business-dates
```

Calendar Event meta is REST-visible:

```text
_sbcp_client_id
_sbcp_project_id
_sbcp_event_date
_sbcp_event_end_date
_sbcp_status
_sbcp_event_source
_sbcp_last_synced_at
_sbcp_freshness_key
```

Freshness notes:

```text
_sbcp_event_source = manual or generated/integration source
_sbcp_last_synced_at = last local save/sync timestamp
_sbcp_freshness_key = hash of the important event fields
```

The `.ics` renderer can mix generated events and Calendar Event posts. Passing `calendar_feed={term-slug}` filters the subscription to that feed bucket.

Manual Calendar Event records can use `_sbcp_event_end_date` for multi-day all-day entries such as hold dates or driver time off.

## Access Manager

Controllers can manage access from:

```text
Client Portal > Access Manager
```

The Access Manager edits the same meta used by the portal runtime:

```text
_sbcp_client_user_ids
_sbcp_team_user_ids
_sbcp_client_id
```

Current workflow:

```text
Choose a client
Assign client-facing users
Assign creative team members
Link projects to the client
Optionally copy the selected creative team onto linked projects
Optionally unlink unchecked projects currently assigned to that client
```

Useful hooks:

```php
add_filter( 'sbcp_access_manager_users', function ( $users, $roles ) {
	return $users;
}, 10, 2 );

add_filter( 'sbcp_access_manager_projects', function ( $projects ) {
	return $projects;
} );

add_action( 'sbcp_access_saved', function ( $client_id, $client_user_ids, $team_user_ids, $project_ids ) {
	// Sync to CRM, audit log, Slack, etc.
}, 10, 4 );
```

## Body Classes

When the full-width template is active, the plugin adds:

```text
sbcp-full-width-page
sbcp-portal-template-active
```

Use these for page-level overrides:

```css
.sbcp-full-width-page .site-content {
	max-width: none;
}
```

## Stable Frontend Classes

These classes are intended to be stable styling targets:

```text
.sbcp-page-template
.sbcp-page-template--full-width
.sbcp-page-template__content
.sbcp-portal
.sbcp-hero
.sbcp-brand
.sbcp-brand-mark
.sbcp-actions
.sbcp-button
.sbcp-stats
.sbcp-stat
.sbcp-layout
.sbcp-main
.sbcp-side
.sbcp-panel
.sbcp-project-grid
.sbcp-project
.sbcp-deliverables
.sbcp-message-panel
.sbcp-composer
.sbcp-messages
.sbcp-message
.sbcp-login
```

Avoid targeting generated WordPress IDs or deeply nested element selectors. Prefer these classes and CSS variables.

## CSS Variables

The portal sets theme colors on `.sbcp-portal`:

```css
--sbcp-ink
--sbcp-paper
--sbcp-cream
--sbcp-accent
--sbcp-hot
--sbcp-cool
--sbcp-muted
--sbcp-line
--sbcp-shadow
```

Example white-label override:

```css
.sbcp-portal {
	--sbcp-ink: #202426;
	--sbcp-paper: #f8faf7;
	--sbcp-cream: #edf1ea;
	--sbcp-accent: #5f9f86;
	--sbcp-hot: #be5a44;
	--sbcp-cool: #2f6f88;
	--sbcp-muted: #626a63;
}
```

For most agencies, start by changing variables before rewriting component CSS.

## App Operations Settings

The preferred setup surface is the portal app Operations view:

```text
{portal page URL}?sbcp_view=operations
```

Users with `sbcp_manage_portal` see an Operations action in the portal hero. Logged-in portal users also get a `Portal App` admin-bar shortcut; portal managers see Operations and WP Maintenance links below it.

The Operations view currently includes:

```text
Portal branding/settings.
Client and project access management.
Workspace counts.
Maintenance links back to raw wp-admin tools.
```

Manual verification checklist after changes:

```text
Save settings and confirm values persist.
Save client access and confirm users/projects persist.
Confirm Operations is hidden from non-manager users.
Confirm wp-admin maintenance links still work.
```

## Maintenance Settings

`Client Portal > Maintenance: Settings` remains available as a raw service-bay fallback. The app Operations view should be the day-to-day path for:

```text
Brand name
Logo URL
Theme preset
Primary color
Accent color
Welcome copy
Support email
Billing URL
Email notification settings
Intake form shortcode
```

These settings are intentionally simple. Future white-label work should expand them into typography, border radius, layout density, labels, and login screen controls without changing the portal data model.

## Shortcode Method

Use this when you want to embed the portal inside an existing page layout:

```text
[sbc_portal]
```

Use this for a standalone login block:

```text
[sbc_portal_login]
```

If your theme constrains page content, the shortcode may look cramped. In that case, use the full-width template instead.

## Template Method

Use the full-width template when:

```text
The portal should feel like an app.
The theme page content column is too narrow.
You need cleaner white-label styling.
You want future custom panels around the portal.
You want to avoid page builder wrappers.
```

## Plugin Hooks for Frontend Customization

Filters:

```php
sbcp_branding_presets
sbcp_portal_sections
sbcp_user_clients
sbcp_user_projects
sbcp_can_access_client
sbcp_can_access_project
sbcp_can_access_deliverable
sbcp_can_access_business_record
sbcp_user_message_count
sbcp_notification_recipients
sbcp_internal_notification_recipients
sbcp_template_args
sbcp_user_allows_notification
sbcp_access_manager_users
sbcp_access_manager_projects
```

Actions:

```php
sbcp_loaded
sbcp_access_saved
sbcp_before_portal_page_template
sbcp_after_portal_page_template
sbcp_before_template_part
sbcp_after_template_part
sbcp_message_created
sbcp_feedback_created
sbcp_file_uploaded
sbcp_deliverable_sent
sbcp_deliverable_status_changed
sbcp_business_document_accepted
sbcp_time_entry_logged
sbcp_estimate_line_added
```

## Safe Customization Rules

Do:

```text
Use a theme override for template markup.
Use CSS variables for colors.
Use stable `.sbcp-*` classes.
Use hooks for extra panels or notices.
Keep plugin updates clean by avoiding direct edits to plugin files.
```

Avoid:

```text
Editing bundled plugin templates directly.
Depending on theme-specific content wrappers.
Targeting fragile nested selectors.
Removing nonce fields from forms.
Removing capability checks from templates.
```

## Future White-Label Direction

The current template system is the foundation for deeper white-labeling. The next theming layer should likely add:

```text
Typography controls
Layout density controls
Button radius and shadow controls
Login screen copy/image controls
Role label customization
Portal section label customization
Theme export/import JSON
Per-client brand overrides
```

Those can be added as settings and template variables while preserving the shortcode/template split introduced here.
