# ProBG Admin — Design System

Light skin, 0.3.0-dev. Native Bootstrap 3 remains the behavior layer. The theme does not replace form actions, event handlers, CSRF fields, validation or permissions.

| Token | Purpose |
| --- | --- |
| --pbg-admin-primary | Links and primary actions |
| --pbg-admin-text / --pbg-admin-muted | Text hierarchy |
| --pbg-admin-border / --pbg-admin-control-border | Decorative and control borders |
| --pbg-admin-surface / --pbg-admin-subtle | Surface and alternate rows |
| --pbg-admin-success / danger / warning / info | Semantic status |
| --pbg-admin-radius / --pbg-admin-control-radius | Panel and control radii |

Use native e107 APIs and Bootstrap classes for tables, form controls, buttons, tabs, pagination and alerts. Keep unique IDs, names, data attributes and native icon classes. Do not wrap or restyle WYSIWYG internals or switch widgets as ordinary inputs. Native modal is scoped separately because it is outside the content container. Plugin-specific dialogs and full dark-mode/white-label settings remain outside Stage 3.

All component styling is local. No frontend assets. Token contrast checks are static, not a browser or accessibility audit.
