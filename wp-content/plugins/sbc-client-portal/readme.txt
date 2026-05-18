=== Struggle Bus Client Portal ===
Contributors: struggle bus creative
Requires at least: 6.0
Requires PHP: 7.4
Tested up to: 6.9
Stable tag: 0.1.13
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

A standalone client portal and internal creative dispatch room for small agencies, collectives, and service businesses.

== Description ==

Struggle Bus Client Portal gives small service teams a private place to manage clients, projects, deliverables, internal messages, and client/team threads without committing to a large subscription platform.

It works on its own, but it is designed to play nicely with stronger tools when they are available:

* ACF Pro can add richer project/client fields.
* Formidable Forms Pro, Gravity Forms, WPForms, or any shortcode form can power intake.
* AAM or other membership/capability plugins can refine access using the plugin's roles and capabilities.

== User Levels ==

* Portal Controller: full portal management, access assignment, client/team messaging, and internal messaging.
* Creative Team Member: internal member area, assigned clients/projects, internal messaging, and assigned client/team messaging.
* Client: assigned client/project access and client/team messaging.
* Client Observer: read-only assigned client/project access.

== Shortcodes ==

* [sbc_portal] renders the full portal.
* [sbc_portal_login] renders the portal login panel.

== Templates ==

The plugin includes a WordPress page template called Client Portal Full Width. This is the recommended production method for app-style portals because it avoids narrow theme content columns.

Theme overrides are supported from:

* wp-content/themes/your-theme/sbc-client-portal/sbcp-portal-full-width.php
* wp-content/themes/your-theme/sbc-client-portal/partials/portal.php
* wp-content/themes/your-theme/sbc-client-portal/partials/hero.php
* wp-content/themes/your-theme/sbc-client-portal/partials/stats.php
* wp-content/themes/your-theme/sbc-client-portal/partials/projects.php
* wp-content/themes/your-theme/sbc-client-portal/partials/project-detail.php
* wp-content/themes/your-theme/sbc-client-portal/partials/deliverables.php
* wp-content/themes/your-theme/sbc-client-portal/partials/business-desk.php
* wp-content/themes/your-theme/sbc-client-portal/partials/message-panel.php
* wp-content/themes/your-theme/sbc-client-portal/partials/upload-panel.php
* wp-content/themes/your-theme/sbc-client-portal/partials/login.php

Frontend styling documentation ships in:

* docs/frontend-templating.md
* docs/operations-sprints.md
* docs/starter-proposal-library.md

== Current Features ==

* Client, project, deliverable, and message records.
* Assigned client and assigned team access.
* Controller Access Manager for assigning client users, creative teams, and linked projects.
* Internal company-wide messaging for creatives.
* Client/team message threads.
* Project and deliverable file uploads from the portal, including multi-file proof sets.
* Focused project review/detail screens.
* Embedded proof previews for images, PDFs, video, audio, and linked files.
* Collated project feedback across deliverables and proof files.
* Uploads can create a deliverable or attach additional files/versions to an existing editable deliverable.
* Internal draft proof assembly with an explicit send-to-client step.
* Deliverable approval and revision decisions.
* Business desk for invoices, proposals, contracts, and internal time logging.
* Estimate Blocks for half-day quoting with simple, standard, and custom complexity levels.
* Proposal estimate lines with automatic hours and cost totals.
* Client/project communication preferences that auto-add meetings, updates, and admin time to proposal estimates.
* Secure calendar subscription feeds for all portal dates, client dates, or project dates.
* WordPress calendar event records with REST-visible freshness metadata and Calendar Feed taxonomy buckets.
* Client proposal acceptance and contract signature actions.
* Reusable library items for case studies, services, process notes, team profiles, boilerplate, proposal sections, quote notes, payment terms, and contract terms.
* Starter proposal library seeding for reusable proposal copy, contract language, and estimate blocks.
* Business Desk proposal library tools for appending reusable sections to proposal drafts.
* Deliverable approval history and version history.
* Final approved file tracking.
* Basic email notifications for messages, uploads, and deliverable decisions.
* Per-user portal notification preferences.
* Built-in theme presets with brand name, logo URL, color, and copy options.
* Demo data seeding from Client Portal > Tools.

== Extension Hooks ==

Filters:

* sbcp_branding_presets
* sbcp_portal_sections
* sbcp_user_clients
* sbcp_user_projects
* sbcp_can_access_client
* sbcp_can_access_project
* sbcp_can_access_deliverable
* sbcp_can_access_business_record
* sbcp_user_message_count
* sbcp_notification_recipients
* sbcp_internal_notification_recipients
* sbcp_user_allows_notification
* sbcp_template_args
* sbcp_access_manager_users
* sbcp_access_manager_projects

Actions:

* sbcp_loaded
* sbcp_access_saved
* sbcp_before_portal_page_template
* sbcp_after_portal_page_template
* sbcp_before_template_part
* sbcp_after_template_part
* sbcp_message_created
* sbcp_feedback_created
* sbcp_file_uploaded
* sbcp_deliverable_sent
* sbcp_deliverable_status_changed
* sbcp_business_document_accepted
* sbcp_time_entry_logged
* sbcp_estimate_line_added
* sbcp_library_item_added_to_proposal

== First Setup ==

1. Activate the plugin.
2. Open Client Portal > Settings.
3. Pick a theme preset and set brand basics.
4. Create clients, projects, and deliverables.
5. Assign client users and creative team users in each client/project record.
6. Add [sbc_portal] to a page, or use the starter Portal page created on activation.

== Changelog ==

= 0.1.13 =
* Added starter proposal library seeding from Client Portal > Tools.
* Added polished starter proposal sections, quote notes, payment terms, contract terms, and half-day estimate blocks.
* Added Business Desk tools for appending reusable library sections to proposal drafts.
* Added architecture comments around the Business Desk sections for future portal planning.
* Tightened dark button and visited-link contrast.

= 0.1.12 =
* Added Calendar Event records for WordPress-native scheduling.
* Added Calendar Feeds taxonomy for buckets like deliverable dates, client meetings, and driver time off.
* Added REST-visible calendar event metadata for date, source, freshness, client, and project fields.
* Added feed-type subscription links and calendar-feed filtering.

= 0.1.11 =
* Added secure iCalendar subscription feeds for portal users.
* Added all-dates, client-scoped, and project-scoped calendar feed links in the Business Desk.
* Added feed events for project due dates, deliverable due dates, business document due dates, and proposal communication plans.

= 0.1.10 =
* Added client and project communication preference settings.
* Added automatic proposal overhead for meetings, communication, and admin time.
* Added lightweight communication plan dates to proposal estimates.
* Updated the Business Desk estimate breakdown to show baked-in operations time.

= 0.1.9 =
* Added Estimate Blocks for reusable feature/task quoting.
* Added half-day complexity presets for simple, standard, and custom scopes.
* Added an internal quote builder in the Business Desk.
* Added proposal estimate line totals for client-facing breakdowns and internal planning math.

= 0.1.8 =
* Added business records for invoices, proposals, contracts, time entries, and reusable library items.
* Added the Business Desk portal panel.
* Added proposal acceptance and contract signature actions.
* Added internal time logging from the portal.
* Added an operations sprint roadmap.

= 0.1.7 =
* Added multi-file proof uploads for deliverables.
* Added embedded proof previews inside the project review screen.
* Added internal draft proof assembly with client-visible sent proof snapshots.
* Added a send-to-client action that locks proof files until revision is requested.

= 0.1.6 =
* Added focused project review/detail screens.
* Added deliverable review routing from project cards.
* Added collated project feedback across deliverables and proof files.
* Added focused deliverable feedback posts linked to project, deliverable, and current file.

= 0.1.5 =
* Added the Access Manager admin screen.
* Added client user and creative team assignment from one controller workflow.
* Added project linking and optional project-team syncing from Access Manager.
* Added access manager extension hooks.

= 0.1.4 =
* Added upload/version history for deliverables.
* Added approval decision history for deliverables.
* Added final approved file tracking.
* Added upload-to-existing-deliverable support.
* Added per-user portal email notification preferences.

= 0.1.3 =
* Split the frontend portal UI into overrideable partial templates.
* Added template part rendering hooks and args filtering.
* Added theme override support for portal shell, hero, stats, clients, projects, deliverables, messages, uploads, intake, and login markup.

= 0.1.2 =
* Added the Client Portal Full Width page template.
* Added theme override support for portal templates.
* Automatically assigns the starter Portal page to the full-width template.
* Added page-level body classes for template styling.
* Added frontend templating and styling documentation.

= 0.1.1 =
* Added frontend file uploads.
* Added deliverable approval/revision decisions.
* Added basic email notifications.
* Added demo data seeding tools.
* Added useful admin list columns.
* Improved multi-client message thread rendering.

= 0.1.0 =
* Initial standalone portal build.
