# Operations Expansion Sprints

This roadmap keeps the portal useful without turning it into a wall of buttons. Each sprint should leave the dashboard calmer than it found it.

## Current Session Handoff

Status: app-first portal shell and first operations workflows are in progress.

Shipped this session:

```text
App-first operations route at ?sbcp_view=operations.
Operations button for portal managers in the portal hero.
Portal App admin-bar shortcut with Operations and WP Maintenance links.
wp-admin dashboard reframed as Client Portal Maintenance.
Portal settings form moved into the Operations surface.
Client/project access manager moved into the Operations surface.
Compact project timeline map partial.
Project current-focus resolver and partial.
Project overview REST endpoint for focus/timeline data.
```

Verification done:

```text
PHP lint passed for touched plugin and partial files.
Manual route visibility confirmed by user for Operations.
```

Still needs browser/manual verification next session:

```text
Operations: save settings, confirm values persist and hero updates.
Operations: select a client, change access, save, confirm assignments persist.
Operations: test client with no users/projects and large user/project lists.
Project detail: confirm timeline map and focus panel render cleanly on desktop/mobile.
Project cards: confirm focus summary does not crowd card content.
Admin bar: confirm Portal App, Operations, and WP Maintenance links appear for portal managers only.
Client role: confirm Operations is hidden from users without sbcp_manage_portal.
```

Recommended next implementation steps:

```text
1. Split Operations into internal tabs/sections: Access, Settings, Maintenance.
2. Add app-native create/edit flows for Client and Project basics.
3. Add a simple Client Record view with linked projects, users, notes, and next action.
4. Move starter library/demo seeding into Operations as maintenance cards.
5. Add app-native notification preferences beyond the WP user profile screen.
6. Begin timeline event records rather than generated-only timeline data.
```

## Sprint 1: Business Desk Foundation

Status: started in `0.1.8`.

Goals:

```text
Create core records for invoices, proposals, contracts, time entries, and reusable library items.
Tie every business record to existing clients/projects/users.
Add one simple portal panel for attention items, invoices, proposals, contracts, and internal time logging.
Let clients accept proposals and sign contracts from the portal.
Keep draft business records team-only until they are sent.
```

Shipped:

```text
sbcp_invoice
sbcp_proposal
sbcp_contract
sbcp_time_entry
sbcp_library_item
partials/business-desk.php
accept_proposal portal action
sign_contract portal action
log_time portal action
```

## Sprint 1.5: ADHD-Friendly Estimating

Status: started in `0.1.9`.

Goals:

```text
Quote from reusable feature/task blocks instead of blank-page guessing.
Use half-day increments as the default mental model.
Default estimates to the middle complexity level.
Let the team adjust scope down to simple or up to custom.
Keep internal technical details available without forcing them into the client-facing proposal.
Use accepted proposal lines later to generate tasks, deadlines, and scheduling views.
```

Shipped:

```text
sbcp_estimate_block
simple / standard / custom half-day units
hourly rate per block
client-facing label per block
proposal estimate line storage
Business Desk quote builder
proposal estimate totals
client/project communication style settings
auto-added meetings, communication, and admin estimate line
lightweight proposal communication plan dates
```

## Sprint 2: Proposal Builder

Status: started in `0.1.13`.

Goal: make proposals easy to assemble without starting from a blank page.

Scope:

```text
Proposal sections pulled from library items.
Selectable case studies.
Selectable services/process blocks.
Assigned team/driver profile blocks.
Proposal preview screen.
Convert accepted proposal into project milestones, deliverables, and contract draft.
```

Shipped:

```text
Starter proposal library seeding
Reusable proposal-section, quote-note, payment-term, and contract-term library types
Plain-English starter contract language
Starter half-day estimate blocks distilled from prior proposal examples
Business Desk action to append reusable library sections to proposal drafts
Business Desk architecture comments for future document-builder planning
```

## Sprint 3: Invoicing and Payments

Goal: make the invoice workflow useful before adding payment-provider complexity.

Scope:

```text
Invoice line items.
Time-to-invoice review queue.
Partial payment and payment status tracking.
External payment links first.
Stripe/WooCommerce/other payment extension hooks later.
```

## Sprint 4: Contracts and Signatures

Goal: improve signing while keeping the standalone path simple.

Scope:

```text
Contract templates.
Signature audit log.
Client IP/user-agent capture.
Signed PDF export or print view.
Countersignature support.
Optional integration path for dedicated e-signature tools.
```

## Sprint 5: Client CRM Layer

Goal: make clients easier to organize without replacing every CRM feature.

Scope:

```text
Client contacts.
Client health/status notes.
Internal account notes.
Client tags/segments.
Next action and follow-up reminders.
```

## Sprint 6: White Label Product Hardening

Goal: prepare the portal to ship as a reusable agency product.

Scope:

```text
Role/capability documentation.
Template override map.
Import/export of presets and proposal libraries.
Onboarding wizard.
Extensibility hooks for ACF Pro, AAM, Formidable Forms, Stripe, and accounting tools.
```

## Sprint 6.5: Shared Calendar Without Workspace Sprawl

Status: started in `0.1.11`.

Goals:

```text
Avoid paying for workspace accounts for every part-time driver.
Let each creative subscribe with their existing calendar app.
Support all-dates, client-scoped, and project-scoped calendar feeds.
Keep feeds one-way so the portal remains the source of truth.
Reserve direct Google/Outlook API integrations for a later paid-client phase.
```

Shipped:

```text
Secure per-user iCalendar token
All portal dates feed
Client-specific feed links
Project-specific feed links
Project/deliverable/business due date events
Proposal communication plan events
WordPress-native calendar event records
Calendar Feed taxonomy buckets
Manual client meetings, driver time off, and custom milestone events
REST-visible calendar freshness/source metadata
Feed-type subscription links
```
