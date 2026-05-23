# Portal Templates

These templates are loaded by Struggle Bus Client Portal.

To override a template in a theme, copy it to:

```text
wp-content/themes/your-theme/sbc-client-portal/
```

For example:

```text
wp-content/themes/your-theme/sbc-client-portal/sbcp-portal-full-width.php
```

Frontend partials can also be overridden:

```text
wp-content/themes/your-theme/sbc-client-portal/partials/portal.php
wp-content/themes/your-theme/sbc-client-portal/partials/hero.php
wp-content/themes/your-theme/sbc-client-portal/partials/operations.php
wp-content/themes/your-theme/sbc-client-portal/partials/stats.php
wp-content/themes/your-theme/sbc-client-portal/partials/stat-card.php
wp-content/themes/your-theme/sbc-client-portal/partials/clients.php
wp-content/themes/your-theme/sbc-client-portal/partials/projects.php
wp-content/themes/your-theme/sbc-client-portal/partials/project-detail.php
wp-content/themes/your-theme/sbc-client-portal/partials/project-focus.php
wp-content/themes/your-theme/sbc-client-portal/partials/project-timeline.php
wp-content/themes/your-theme/sbc-client-portal/partials/deliverables.php
wp-content/themes/your-theme/sbc-client-portal/partials/business-desk.php
wp-content/themes/your-theme/sbc-client-portal/partials/message-panel.php
wp-content/themes/your-theme/sbc-client-portal/partials/upload-panel.php
wp-content/themes/your-theme/sbc-client-portal/partials/intake.php
wp-content/themes/your-theme/sbc-client-portal/partials/login.php
```

Do not edit bundled plugin templates directly unless you are developing the plugin itself. See `docs/frontend-templating.md` for frontend styling and white-label guidance.
