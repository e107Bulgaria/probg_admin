# Stage 9 — Technical audit and hardening (2026-12-10)

## Release blocker: upstream API

Inspected official [v2.3.14 header](https://github.com/e107inc/e107/blob/v2.3.14/e107_admin/header.php): the admin header/modal calls use `getCoreTemplate('admin', ..., false)`, so theme overrides are disabled. The release also lacks the new `hasAdminSide()` selection contract. The custom theme is not supported on that release. Do not edit core or force stored admin theme values to work around this.

Inspected [master commit 8e098c9c](https://github.com/e107inc/e107/tree/8e098c9c378225c8e0d1685e8f28fe4a89684258): header and modal call the explicit 'admin' override, and e_theme::hasAdminSide()/getAdminCss() support the admin-scoped manifest. This is a source-level compatibility prerequisite, not proof of working integration. Test against a pinned disposable build and subsequently the first official release containing the required APIs.

## Changes and findings

| Finding | Resolution |
|---|---|
| Branding endpoint could be used on older unsupported core | Check admin-theme API and active administrative theme before handling requests |
| Refresh after a successful save repeated POST and could retain previous inline palette for one response | 303 redirect after successful save; fresh GET |
| Branding endpoint accepts non-GET/POST requests | 405 with Allow header |
| Unknown posted keys | Reject payloads outside the exact field set |
| Logo check previously relied on file extension and existence | Check canonical location, file size, image type and dimensions, reject symlinks |
| Test PHP entry points were directly executable from HTTP | CLI guard on all executable PHP tests; exclude tests from distribution |
| Navigation lacked an explicit keyboard bypass | Unique main landmark and skip link on supported layouts only; focus and forced-colors styles |
| Layout transformation could be repeated | Idempotence guard |
| No explicit asset budgets | PHP gate checks theme CSS <= 64 KiB raw / 16 KiB gzip, JS <= 8 KiB raw / 4 KiB gzip (estimates, excluding core) |

## Modern Web Guidance

Reviewed the [GoogleChrome/modern-web-guidance](https://github.com/GoogleChrome/modern-web-guidance) README and navigation-drawer guidance. Applied its principles of native controls, keyboard discoverability and lightweight compatibility fallbacks. Retain the native details/summary sidebar and Bootstrap modal behavior: changing them to top-layer drawers/dialogs would alter core and plugin behavior, so is deferred. The full CLI legacy scan and real-browser accessibility audit have not been performed.

## Remaining release gates

- Actual e107 installation with supported APIs; confirm theme selection, fallback and rollback; independent public theme.
- Real database/session tests for branding and restricted/impersonated admin access, including malicious payload rejection and CSRF.
- All module scenarios in MODULE-INTEGRATION.md; PHP 8.3/8.4, mobile devices, Chromium, Safari.
- Core header on both inspected refs emits a viewport with maximum-scale=1; this theme cannot replace the core HTML head via its current API. Track upstream correction; do not claim WCAG 2.2 AA compliance. Validate 200% zoom, 320px reflow, screen reader, visible focus, contrast and keyboard paths on installed CMS.
- Actual load performance and cache behavior, core/plugin CSS order, editor and media picker. Asset budgets only constrain theme-owned files.
- Keep original icon contracts; replacement SVG sprite deferred until integration proves icon overrides safe.
- Production package must exclude tests, workflows, .git, and development artifacts; preserve client logos on upgrade. No stable tag/release until acceptance gates pass and owner approves.

The endpoint test runs the real PHP entry point against a disposable stub, not a live e107 database. No core, plugin or production changes in this PR.
