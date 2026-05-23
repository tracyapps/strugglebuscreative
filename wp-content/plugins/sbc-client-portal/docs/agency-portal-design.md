# Agency Portal Product Design

This portal should feel like a calm dispatcher, not another project-management system. The core product promise is simple:

```text
Show each person what matters now, why it matters, and what to do next.
Keep the full record available without making people live inside the record.
```

## Design Principles

### 1. One Clear Next Step

The client-facing portal should almost always center one current action:

```text
Review and sign the proposal.
Upload the content we need.
Approve this design proof.
Pick a meeting time.
Answer this question.
```

Secondary information can exist, but it should stay visually quiet. Clients who are already overwhelmed should never land on a command center full of agency language, abstract statuses, or competing panels.

Recommended client copy:

```text
Here is what we are working on.
What we need from you.
Your next step.
Due by Friday.
We are waiting on content.
We sent a revised proof.
Approved. We are moving to development.
```

Avoid client-facing copy like:

```text
Sprint status
Dependency blocker
Async approval workflow
Stakeholder feedback loop
Asset ingestion
```

### 2. Focus Rooms, Not Feature Rooms

Portal sections should be designed around the user's current job, not around database objects.

Good rooms:

```text
Today's Focus
Review Proof
Send an Update
Upload Content
Project Timeline
Client Record
Proposal Review
```

Risky rooms:

```text
Messages
Files
Tasks
Invoices
Deliverables
```

The underlying records still exist, but the user should experience them as part of a focused flow.

### 3. The Timeline Is the Spine

Every project should have a live timeline map directly under the header on project-aware screens. It answers:

```text
Where are we?
What just happened?
What is next?
What changed?
What is late?
What needs a decision?
```

The timeline is not decorative. It is a compact project truth layer generated from proposal dates, deliverables, contract/proposal status, calendar events, uploads, approvals, messages, and manual schedule changes.

### 4. Cross-Links Prevent Silos

Clients, projects, contacts, proposals, contracts, deliverables, messages, and timeline events should link laterally.

The interface should support any creation order:

```text
Create client, then create project.
Create project, then attach or create client.
Create proposal, then turn it into a project.
Create message, then associate it with a client/project/deliverable.
```

A user should be able to jump:

```text
Client -> active projects
Project -> client
Project -> proposal/contract
Deliverable -> project timeline
Message -> related deliverable
Timeline event -> source record
```

## Primary Surfaces

### App-First Administration

The portal application should be the primary interface for setup, management, and daily work. WordPress admin should remain available, but it should feel like a maintenance bay rather than the product.

Current implementation checkpoint:

```text
Portal app route: ?sbcp_view=operations
Portal manager hero action: Operations
Admin bar shortcut: Portal App
wp-admin dashboard: Client Portal Maintenance
Maintenance fallback: raw CPT screens, Settings, Tools, and Access Manager remain reachable.
```

WP admin is for:

```text
Raw record recovery.
Troubleshooting.
Bulk inspection.
Emergency edits.
Developer/plugin maintenance.
```

The portal app is for:

```text
Agency dashboards.
Client work.
Project operations.
Settings.
Access management.
Proposal and document workflows.
Communication.
```

Access management should be app-native:

```text
Select a client.
Assign client-facing users.
Assign internal team users.
Link or unlink projects.
Optionally copy the assigned team to linked projects.
Leave the wp-admin access screen available as a raw maintenance fallback.
```

Next app-first workflows to move out of wp-admin:

```text
Create/edit client basics.
Create/edit project basics.
Client contacts.
Notification preferences.
Starter library/demo seed tools.
Proposal/document builder controls.
```

Shortcodes and page templates can remain as compatibility layers, but the production posture should be:

```text
Create/resolve the portal app URL.
Point wp-admin launch buttons into the app.
Move settings and workflows into app surfaces.
Leave raw CPT screens reachable as maintenance tools.
```

### Client Home

The client home should be a single-action screen by default.

Layout:

```text
Header
Compact timeline map
Primary focus panel
Small "What we are working on" panel
Small "Need anything?" communication entry
Quiet history link
```

Primary focus examples:

```text
Proposal unsigned:
Title: Ready to review
Body: Here is the proposal for your project. Please review it and sign when you are ready.
Action: Review proposal

Content missing:
Title: We need your content
Body: Please upload your logo, photos, and copy so we can stay on schedule.
Action: Upload files

Proof ready:
Title: Your design proof is ready
Body: Please review the proof and choose approve or request changes.
Action: Review proof

Waiting on agency:
Title: We are working on design
Body: No action needed from you right now. The next update is scheduled for May 29.
Action: Send a question
```

### Agency Home

The agency home can be more flexible, but it should still be task-first.

Default dashboards:

```text
Today: overdue items, due soon, messages needing reply, active approvals.
Production: projects by current phase, deliverables in progress, workload.
Client Care: follow-ups, waiting-on-client items, client health notes.
Money Desk: unsigned proposals, contracts, invoices, payment status.
My Work: assigned projects, assigned deliverables, mentions, upcoming dates.
```

Saved dashboards should be user-owned views with a small set of configurable blocks. Start with useful presets so nobody faces a blank canvas.

### Project Room

The project room is the main shared context.

Layout:

```text
Project header
Compact timeline map
Current phase / current focus
Primary work area
Related records rail
Project communication panel
```

The work area changes based on state:

```text
Proposal stage -> proposal/contract review
Content stage -> content request and upload status
Design stage -> deliverable proof review
Development stage -> progress summary and questions
QA stage -> testing checklist and approval
Launch stage -> launch checklist and handoff
Wrap stage -> final files, invoice, archive
```

### Full Timeline

The full timeline is the receipts page.

It should be a long vertical diary with a sticky side mini-map.

Timeline event types:

```text
Proposal sent
Proposal accepted
Contract signed
Project phase started
Milestone date changed
Deliverable uploaded
Deliverable sent to client
Deliverable approved
Revision requested
File uploaded
Meeting requested
Meeting completed
Message sent
Internal note added
Invoice sent
Payment received
Manual calendar event
```

Filters:

```text
All
Client-visible
Internal
Messages
Files
Approvals
Meetings
Money
Milestones
Changes
```

Export modes:

```text
Minimal: date, event title, source record, author.
Detailed: includes summaries, decisions, notes, and links.
```

### Communication Center

Communication should feel like messaging, not like forcing clients to understand a ticket system.

Modes:

```text
Quick message: short chat-style message tied to a client/project/deliverable.
Email-style message: subject, body, related-to selector, recipients.
Meeting request: uses the Meet With Me booking flow when available.
Internal note: threaded in context, clearly marked internal, never client-visible.
```

Important rule: internal notes should appear in the same contextual thread for agency users, but with a strong visual treatment:

```text
Private note
Internal only
Visible to assigned team
```

This keeps management context close to the client conversation without risking accidental disclosure.

## Timeline Map Model

### Compact Map

Placement: directly below the header on project-aware screens.

Height: compact by default, expandable.

Elements:

```text
Phase bands: research, design, development, QA, launch.
Milestone dots: accepted proposal deadlines, deliverables, meetings, approvals.
Today marker: "today" or current date.
Status highlights: late, changed, blocked, waiting on client, waiting on agency.
Expandable control: opens full timeline.
```

The compact map should read like a bus route:

```text
Start -> Research -> Design -> Dev -> QA -> Launch
                 today
              Proof due
```

### Schedule Adjustment Rules

Schedule changes should be traceable, not magical.

When a client misses a required input date:

```text
Mark the missed event as late.
Create a schedule-change event.
Move dependent milestones according to project rules.
Show the next affected milestone.
Keep the original date visible in the detailed timeline.
```

When the agency misses a deliverable date:

```text
Mark the deliverable as delayed.
Create an internal/accountability event.
Adjust downstream milestones.
Notify the right users.
Keep client-facing language calm and plain.
```

## Notifications

Notification preferences should separate event type from delivery channel.

Event types:

```text
Direct messages
Internal mentions
Client replies
Approvals
Revision requests
File uploads
Upcoming deadlines
Overdue deadlines
Follow-up needed
Schedule changes
Invoices/contracts/proposals
```

Delivery channels:

```text
Portal bell
Email
Discord
SMS
Push notification
Calendar feed
```

Recommended architecture:

```text
1. Log every meaningful event as a timeline/notification event.
2. Decide who should know based on access, assignment, and relationship.
3. Decide how to deliver based on each user's preferences.
4. Mark delivery attempts separately from the source event.
```

Discord integration should be project-aware:

```text
Auto-create or map a project channel/feed.
Post timeline events and approaching deadline notices.
Limit visibility to assigned creatives/managers.
Let users choose Discord notifications without requiring email.
```

## Data Architecture Direction

The current plugin already has useful foundations:

```text
sbcp_client
sbcp_project
sbcp_deliverable
sbcp_message
sbcp_invoice
sbcp_proposal
sbcp_contract
sbcp_time_entry
sbcp_calendar_event
calendar feeds
notification hooks
```

Next model additions:

```text
Project phases with start/end dates.
Milestone records or milestone-shaped calendar events.
Timeline event records generated from portal actions.
Dashboard view records stored per user.
Contact records related to clients.
Notification delivery preferences by event type and channel.
Integration settings for Discord/SMS/push providers.
Internal note visibility and recipient rules.
```

Relationship rules:

```text
A client can have many contacts.
A client can have many projects.
A project can change clients, but history should record the change.
A project can have many agency users.
A project can have many client-visible users.
A contact can change roles or leave without deleting history.
A message can relate to a client, project, deliverable, proposal, contract, or invoice.
```

## Visual Direction

The agency side can keep the Struggle Bus personality, but the client side should be calmer and more utilitarian.

Client UI:

```text
Plain language.
Single obvious action.
Low visual density.
Large enough touch targets.
No jargon.
No decorative stats unless they answer a client question.
```

Agency UI:

```text
Denser, but still organized.
Saved views.
Fast filters.
Status chips.
Keyboard-friendly forms later.
Compact tables and timelines where scanning matters.
```

Mobile priorities:

```text
Check project status.
Reply to a message.
Approve or request changes.
See workload.
View upcoming/overdue dates.
Send a quick note.
```

Dark mode should be designed as a first-class theme, not an inverted afterthought.

## Implementation Roadmap

### Phase 1: Product Shell and Copy

```text
Rename client-facing panels to plain-language jobs.
Add a project-aware "current focus" resolver.
Add a compact timeline map partial under project headers.
Add client/agency visual variants where needed.
```

### Phase 2: Timeline Truth Layer

```text
Create timeline event records.
Generate events from existing actions: proposal accepted, contract signed, message sent, file uploaded, deliverable sent, approval/revision.
Build the full vertical timeline view with filters.
Add print/export modes.
```

### Phase 3: Dashboard Views

```text
Create starter agency dashboards.
Add saved dashboard view records per user.
Add configurable blocks from known query types.
Keep the client dashboard state-driven instead of user-configurable.
```

### Phase 4: Communications

```text
Split quick message, email-style message, meeting request, and internal note flows.
Add related-to selectors.
Thread internal notes in agency context only.
Add better notification categories.
```

### Phase 5: Integrations

```text
Discord project feed mapping.
SMS provider hooks.
Push notification provider hooks.
Meet With Me integration entry points.
Calendar feed refinements.
```

### Phase 6: Schedule Automation

```text
Generate project phases/milestones from accepted proposals.
Detect missed client input dates and delayed deliverables.
Adjust dependent milestones.
Record schedule changes as timeline events.
Notify affected users.
```

## North Star

The client should think:

```text
I know what is happening, and I know exactly what to do.
```

The agency should think:

```text
I can see where the work is, what needs attention, and the full story if I need it.
```
