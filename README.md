# ProBG Admin Theme

Standalone administration theme for e107 CMS. No frontend design, plugin or core patch.

**Status:** 1.0.0-beta.1 / Stage 10 installation candidate. Not for production.

## Requirements

- e107 build with custom admin theme selection and admin template overrides (upstream master API: `e_theme::hasAdminSide()`, `e107::getThemeInfo('admin')`, `e107::getCoreTemplate('admin', ..., 'admin')`).
- Standard bundled `bootstrap3` theme and its administrative assets must remain installed.
- PHP 8.3 or 8.4 (target test matrix).
- Existing frontend theme remains active.

**Compatibility blocker:** official e107 v2.3.14 calls the core admin template with overrides disabled. It does not support this theme's complete layout. The required API exists in inspected upstream master commit `8e098c9c378225c8e0d1685e8f28fe4a89684258`. Use a disposable staging installation of a compatible build only; do not force the theme on v2.3.14. See [audit](docs/TECHNICAL-AUDIT.md).

## Installation on a staging site

Use the verified CI installation ZIP and follow the [beta installation, upgrade and rollback guide](docs/INSTALL-BETA.md). The archive excludes tests, development scripts and workflows.

1. Place this repository at `e107_themes/probg_admin/` (exact folder name).
2. Clear the e107 theme cache and open Theme Manager.
3. Select ProBG Admin Theme for the **administration only**, never as Site Theme. Choose the ProBG Light administrative stylesheet.
4. Verify the public theme has not changed. Inspect the admin page for `probg-admin-container` and `probg-admin-navbar` and the local admin CSS.
5. Follow the [manual smoke checklist](docs/TESTING.md). If any check fails, revert to the standard bootstrap3 admin theme.

The mandatory `theme.php` is a discovery marker, not a frontend theme. Do not select this package for public pages.

## Architecture

The manifest declares admin-scoped assets only. `admin_theme.php` implements the native rendering contract, retains Bootstrap 3 classes and uses the installed core bootstrap3 administrative stylesheet. The admin template loads native defaults and moves the existing global navigation shortcode to a responsive sidebar; the local module sidebar, account controls, notifications, permissions and native forms stay intact. On smaller screens the global menu is stacked and collapsible using native details/summary. Menu Manager, iframes and unfamiliar upstream template structures retain the native layout. No database changes, authentication overrides or external asset URLs.

## Design system

Scoped CSS tokens cover panels, tables, form controls, native buttons, tabs, pagination, alerts and the native admin modal. Native markup, editor scripts, plugin dialogs and Bootstrap 3 events remain unchanged. See [component guidelines](docs/DESIGN-SYSTEM.md).

## Dashboard

The normal admin home supports native infopanel and flexpanel widgets, personalized quick links, latest/status counters and existing update notices. This is a presentation layer only: e107 controls data, permissions, outbound update policy and preferences. Customization forms and native drag/drop areas remain intact. See [Dashboard](docs/DASHBOARD.md).

## Mobile administration

The mobile-ready layout uses a normal-flow header on narrower screens, stacked navigation and module panels, local table scrolling, wrapping filters and native modal sizing. No runtime JS or DOM reparenting is added. Browser fixture checks exercise Chromium and WebKit; see [mobile testing](docs/TESTING.md) for the installed-CMS gate.

## Color schemes

The administrative sidebar offers System, Light and Dark. System follows the operating-system/browser preference. Explicit selection is stored in localStorage per origin and browser, not in an e107 account or database. It may be shared by administrators using the same browser profile. With storage blocked, changes apply for the current page; without JavaScript, the light skin remains usable. The local script is registered only by the admin renderer. Special iframe and fallback layouts do not add a selector; third-party editor/dialog colors still need integration testing.

## Branding settings

Main administrators can open Theme settings in the ProBG sidebar. Settings use the independent e107 theme preference row `theme_probg_admin_branding`. The public theme is not modified. Site defaults are overridden by an explicitly selected browser scheme. Logo files must already exist in `assets/images/branding/`; no upload or arbitrary CSS editor is provided. See [branding](docs/BRANDING.md) for security and integration limits.

## Module integration

The theme retains native e_admin_ui and legacy dispatcher contracts. Stage 8 adds scoped compatibility for common plugin form widths and native iframe content. See [module review and integration checklist](docs/MODULE-INTEGRATION.md). Source inspection and browser fixtures are not a real installed-CMS test.

## Packaging

Install the pinned Playwright test dependency and Chromium as in CI, then run `node tools/preview.cjs preview.png` and `python3 tools/package.py --preview preview.png`. The preview is illustrative. The resulting ZIP and SHA-256 checksum are uploaded as a CI artifact, not a GitHub Release.

## Development

Run `php tests/smoke.php` and `php tests/layout.php` and `php tests/design-system.php` and `php tests/dashboard.php` and `php tests/branding.php` and `php tests/branding-endpoint.php` and `php tests/asset-budget.php` and lint all PHP files. CI covers isolated PHP smoke tests for 8.3/8.4 and synthetic CSS fixture tests in Chromium and WebKit. These tests are not a substitute for an installed CMS and browser testing.

See [roadmap](docs/ROADMAP.md) and [manual testing](docs/TESTING.md). GPL-3.0; see LICENSE. Administrative renderer behavior is based on upstream e107 Bootstrap 3 (copyright e107 Inc).
