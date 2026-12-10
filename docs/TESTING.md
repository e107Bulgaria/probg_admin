# Реални тестове преди production

Това са предстоящи проверки върху отделна staging инсталация, а не преминати тестове.

- Запиши активната публична тема, административната тема и admin CSS преди инсталация.
- Провери дали конкретният e107 build има custom admin theme selection и admin override API.
- Инсталирай в e107_themes/probg_admin; изчисти theme cache; избери само администрация.
- Провери видимост на маркерите probg-admin-navbar, probg-admin-container, зареждане на Bootstrap 3 и CSS без HTTP 404.
- Публичният сайт трябва да остане с оригиналната тема и без ProBG admin CSS.
- Вход/изход, сесии, главен администратор, ограничен администратор, смяна на език, списъци, CRUD, сортиране, филтри, странициране, табове, dropdowns, modals, WYSIWYG, media manager и iframe.
- Провери dashboard (вкл. flexpanel), налични updates, plugin manager и Theme Manager.
- Провери модули Services, Team, Estate, Reviews, Courses, Signals и други налични модули.
- Провери на PHP 8.3 и 8.4, Chrome/Firefox/Safari и мобилен viewport; без PHP warnings, JS errors и хоризонтален overflow извън таблиците.
- Върни bootstrap3 от Theme Manager, провери публичния сайт и изчисти кеша. Ако админът е недостъпен, използвай резервно копие на конфигурацията/базата или временно преименувай папката само след проверка, че build-ът има автоматичен fallback към bootstrap3; не променяй core файлове.

## Stage 2 — layout
- Desktop (1200px+): global vertical navigation on the left, native content and module-specific sidebar on the right.
- Tablet/mobile: global menu above content; keyboard and touch open/close of summary and native category dropdowns. Header account controls, update notifications, language and logout remain accessible.
- Test admin_navbar_labels both enabled and disabled; category names should be legible and not duplicated.
- Test menu with many plugin entries, oversized dropdowns, non-main administrators, active categories, tab navigation and submenu links.
- Check normal and flexpanel dashboard, Menu Manager (native layout), popup/iframe (native layout), printing and narrow tables. No duplicate or missing shortcode output.
- Visual tests are pending on the actual CMS.

## Stage 3 — design system
- Check native table CRUD, sort, filter, pagination, selected rows, action groups and status colors.
- Check normal, disabled, readonly, invalid and focused input fields, selects, textareas, switches, Selectize and WYSIWYG.
- Check all button variants and hover/focus/active/disabled states, keyboard navigation, tabs and alerts.
- Open and close the native UI modal; verify save, cancel, Escape, keyboard focus, media picker and plugin dialogs on desktop and mobile.
- Check contrast and layout in actual browsers, including overridden plugin CSS, reduced motion and 200% zoom. Static token tests do not certify WCAG compliance.

## Stage 4 — dashboard
- Test native infopanel and all configured flexpanel layouts, including drag/drop and save.
- Test both main and restricted administrators; no additional links, counters or update information beyond the native dashboard.
- Verify quick links, current latest/status numbers and links, plugin e_dashboard.php panels, system warnings, update notice loading, news tabs and AJAX.
- Test dashboard customization and saving preferences; no dashboard marker on customize, iframe or non-admin pages.
- Test outbound update checks disabled/enabled in core; theme never initiates additional requests.
- Check empty data, long translated labels, zero counts, many shortcuts, narrow mobile widths and 200% zoom.

## Stage 5 — mobile
Automated synthetic fixtures at 360, 390, 768 and 1440 CSS pixels in Chromium and WebKit verify the responsive shell, native details disclosure, local table scrolling and native-modal geometry. They do not load e107, Bootstrap JS or real plugin markup.

- On an installed CMS: test widths 320, 360, 390, 768, 991 and 1200 px, iOS Safari and Android Chrome, portrait/landscape, 200% zoom.
- Verify global menu, language, notifications, profile, logout and native dropdowns; the mobile header remains in normal flow only when global navigation relocation succeeded.
- Verify list sorting, pagination, AJAX filtering, inline editing, batch actions and form submission. Wide tables must scroll locally; check action dropdowns/popovers are not clipped by the scroll container.
- Check keyboard navigation, large labels and touch targets. Verify editor, media manager, native modal focus, Escape, file uploads, save and cancel.
- Verify special Menu Manager/iframe views and plugin-specific dialogs retain their native layout. Those dialogs and unusual plugin markup may need separate integration fixes.
- Verify desktop layout and frontend unchanged. No body-wide overflow hiding and no runtime DOM reparenting.

## Stage 6 — color schemes
- Verify light, dark and system modes, OS preference changes, reload, tab synchronization, blocked storage and disabled JavaScript.
- Test both languages and the sidebar collapsed/expanded, normal and fallback layouts.
- Inspect forms, table states, links, focus rings, badges, notices, dropdowns, modal, dashboard, editor and media manager on real CMS in both schemes. Third-party widgets can retain their own styling.
- Check browser preference is scoped to the origin and public theme remains unchanged. Account-specific server-side persistence is not implemented.
- Token contrast and synthetic browser tests do not certify WCAG or installed-CMS behavior.

## Stage 7 — branding
- Verify settings page is accessible only to the non-impersonating main administrator while ProBG Admin is active; deny guests, restricted admins, invalid CSRF and malformed POST.
- Save each valid field and reload; confirm only the independent branding preference row changes, including when frontend theme is different.
- Test local PNG/JPEG/WebP logo, missing file, unsafe names, contrast rejection, unsupported URL, reset to defaults, long BG/EN labels, mobile layout and both color modes.
- Verify browser preference overrides site default. Test real e107 preference persistence, cache refresh, and no leakage into frontend. The automated tests are isolated and do not boot e107 or use its database.

## Stage 8 — modules
Follow [module integration](MODULE-INTEGRATION.md). Synthetic browser tests cover common legacy CSS, iframe styling, native form payload and frontend scope. All installed-CMS acceptance scenarios are pending.

## Stage 9 — hardening
Run the CLI-only endpoint fixture and asset-budget checks in addition to the prior tests. Verify the real e107 session, preference persistence, CSRF, permission emulation and HTTP response behavior on staging. Test keyboard bypass and native focus in both browsers. Follow [technical audit](TECHNICAL-AUDIT.md) before any stable release; do not test installation on unsupported v2.3.14.
