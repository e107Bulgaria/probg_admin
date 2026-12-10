# Changelog

## 1.0.0-beta.1 — 2026-12-10
- Add an allowlisted, reproducible installation ZIP and SHA-256 checksum build.
- Include illustrative Theme Manager preview PNG in the package.
- Add read-only upstream source preflight and staging installation/upgrade/rollback instructions.
- Beta only: real installed-CMS acceptance and a compatible e107 build remain mandatory.

## 0.9.0-dev — 2026-12-10
- Harden branding endpoint (active supported theme, allowed methods, no-store, exact fields, redirect after save).
- Validate actual local raster type, size, dimensions and canonical location; reject symlinks.
- Keyboard skip link, focus and forced-colors styles; template idempotence.
- CLI-only PHP tests, endpoint security fixture, asset budgets and browser keyboard test.
- Document the official v2.3.14 compatibility blocker and installed-CMS release gates.

## 0.8.0-dev — 2026-12-10
- Review 14 module administration entry points and six legacy stylesheets.
- Fix common legacy input-group cell and wide input sizing within admin scope.
- Scope the iframe renderer without adding navigation or changing submitted data.
- Add Chromium/WebKit regression fixtures and module integration checklist.

## 0.7.0-dev — 2026-12-10
- Main-admin-only branding settings page with CSRF checks and separate e107 theme preference row.
- Optional sidebar name and local raster logo, primary color, secondary accent, default scheme, sidebar width, font size and HTTPS support link.
- Strict input validation and white-text contrast check; browser preference overrides site default.
- Isolated validation and browser default-mode tests.

## 0.6.0-dev — 2026-12-10
- Light, dark and system color preference with local browser storage.
- Accessible Bulgarian/English selector in the administrative sidebar.
- Dark scoped components and semantic color contrast checks.
- Browser tests for switching, persistence, system changes and blocked storage.

## 0.5.0-dev — 2026-12-10
- Responsive header and stacked module panels on smaller viewports.
- Local horizontal scrolling for native admin table containers, wrapping filters and pagination.
- Touch-sized actions, iOS-friendly form font size and responsive native modal/media grid.
- Browser fixture checks for Chromium and WebKit; preserve native markup and handlers.

## 0.4.0-dev — 2026-12-10
- Scoped dashboard presentation for native infopanel and flexpanel.
- Responsive quick-link cards and native latest/status counter rows.
- Styling for available add-on update notices and e107 news.
- Preserve native widget IDs, content, permissions and dashboard customization.
- Add isolated dashboard contract tests and integration checklist.

## 0.3.0-dev — 2026-12-10
- Scoped light design tokens and native admin component styles.
- Panels, tables, controls, semantic buttons, tabs, pagination, alerts and core modal.
- Focus-visible and reduced-motion styles; token contrast tests.
- Preserve native form markup, modal events and editor/plugin behavior.

## 0.2.0-dev — 2026-12-10
- Responsive global navigation sidebar with native dropdown behavior and keyboard-operable disclosure.
- Preserve native top-bar actions, local module menus, modal templates and all shortcodes.
- Fallback to native layout on Menu Manager, iframe or incompatible template markup.
- Layout contract tests for standard, flexpanel and fallback layouts.

## 0.1.0-dev — 2026-12-10
- Initial standalone admin theme manifest and discovery marker.
- Native Bootstrap 3 render contract and core-backed admin template override.
- Additive local admin CSS skin.
- Isolated PHP smoke tests and PHP 8.3/8.4 quality workflow.
- Installation, compatibility limits and manual test checklist.
