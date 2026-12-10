# Administration branding (Stage 7)

The inspected e107 theme handler renders custom theme configuration fields only for site theme preferences. ProBG Admin therefore uses a separate settings page and explicitly names its preference row through e107::getThemeConfig('probg_admin', 'branding'). No core patch or additional plugin is required.

Open Theme settings in the ProBG Admin sidebar. The page requires an authenticated main administrator, no impersonation, an active ProBG Admin theme, and a valid e107 CSRF token for POST. Settings are normalized against a fixed allowlist before explicit writes. No arbitrary posted keys are merged.

Settings: administration name, local logo filename, primary button color (minimum 4.5:1 against white), secondary accent, default scheme, desktop sidebar width, base font size, and optional HTTPS support URL. Name and logo appear in the sidebar; the core header logo remains intact. The browser's explicit scheme preference has priority over the site default.

Deploy raster logo files manually into assets/images/branding/ and preserve them when updating the theme. Maximum 2 MiB and 2048 × 2048 pixels; the image type must match its extension. Symlinks and paths outside the dedicated directory are rejected. No uploads, SVG, remote logos or arbitrary CSS editor. The theme does not remove core credits or copyright information.

The isolated tests cover the pure validation/authorization/template contracts. Real CMS testing must verify session and permission checks, token handling, persistence, rendering, cache behavior and public-theme independence before production use.
