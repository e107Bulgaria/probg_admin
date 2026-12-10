# ProBG Admin — Dashboard

Stage 4 supports the presentation of the existing e107 infopanel and flexpanel implementations. It does not replace admin.php, core shortcodes, dashboard add-on contracts or query logic.

- Personalized quick links: native permission-filtered renderAdminButton output, displayed in an adaptive grid.
- Latest/status: native ADMIN_LATEST and ADMIN_STATUS entries with actual counts and links, styled as compact rows.
- Add-on updates: retain native notices, download actions and outbound policy; no additional network request.
- News, comments, warnings, plugin panels: native data and events; existing panel styles.
- Flexpanel: original menu-area IDs and native layout selection retained. No reordering or removal of draggable zones.
- Customization, iframe, non-admin requests and unknown markup: no dashboard-specific scope.

No independent statistics database, custom update checker or fabricated metrics. Available panels vary by permissions, installed plugins, dashboard preferences and e107 build. Isolated tests verify marker scope and payload preservation, not actual database results, drag/drop or browser appearance.
