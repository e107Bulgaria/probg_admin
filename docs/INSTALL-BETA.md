# ProBG Admin Theme 1.0.0-beta.1 — staging only

## Preconditions

This beta is not supported on official e107 v2.3.14. Do not select or force it there. Use a disposable separate staging CMS based on the inspected compatible upstream master commit 8e098c9c378225c8e0d1685e8f28fe4a89684258, or a later verified compatible build. This is a source prerequisite, not a guarantee of runtime compatibility. Keep production unchanged.

- PHP 8.3 or 8.4 with the extensions required by your e107 build.
- The bundled bootstrap3 theme and its administrative assets must stay installed.
- Record the current frontend theme, admin theme and CSS selection.
- Take a verified restorable database and files snapshot, including site configuration. Use a test database and non-production credentials.
- From the development repository run `python3 tools/preflight.py /path/to/staging/public_html`. It reads source files only; failure means do not activate. The script is intentionally not in the installation ZIP.

## Installation

1. Download the CI artifact from the relevant commit's successful Admin theme quality workflow. Unzip the outer GitHub artifact to obtain the inner installation ZIP and its checksum.
2. Run `sha256sum -c probg_admin-1.0.0-beta.1.zip.sha256` in the same folder. A mismatch means stop.
3. Inspect the inner ZIP. It contains one top-level folder `probg_admin/`. Extract into the site's actual themes directory (normally `e107_themes/`), not into the site root or an extra nested theme folder.
4. Sign in as main administrator, clear the theme/system cache through the native administration and open Theme Manager.
5. Select ProBG Admin Theme as the administrative theme only. Do not activate it as the frontend/site theme. Select the administrative stylesheet if required.
6. Confirm the standard public theme remains active and the administration shows the ProBG navigation and settings link. Check header, sidebar, dashboard, native modal, editor and media picker.
7. Follow TESTING.md, MODULE-INTEGRATION.md and TECHNICAL-AUDIT.md. Record exact e107 commit, PHP version, browser, module versions and pass/fail for each scenario.

The preview.png in the archive is an illustrative render of sample markup, not a screenshot of a live e107 installation.

## Upgrade on staging

Return to bootstrap3 before replacing theme files. Back up the entire existing probg_admin directory and database. Extract the new archive to a separate directory and verify its checksum first; replace only the ProBG theme directory, preserving previously validated client logo files under assets/images/branding/. Do not overwrite or delete the core bootstrap3 theme. Clear e107 caches and activate ProBG Admin again only after preflight. Existing branding preferences are stored independently.

## Rollback

If the administration remains usable, choose bootstrap3 as the admin theme in Theme Manager, restore its previous admin stylesheet, and clear caches. Confirm frontend and administrative access before removing any ProBG files.

If the administration is inaccessible, use the hosting control panel or SSH to restore the verified pre-installation staging database and files snapshot together. Do not delete the active theme directory or manually edit serialized preference data as a first recovery step. Preserve logs and the failing snapshot separately for diagnosis. If backup recovery is unavailable, stop and request a recovery plan for the exact CMS build.

## Release gate

Do not publish 1.0.0 stable or deploy on production until installed-CMS acceptance scenarios, rollback, access permissions, actual persistence, mobile, editors, media manager and module tests pass and the owner approves. CI fixture results alone are insufficient.
