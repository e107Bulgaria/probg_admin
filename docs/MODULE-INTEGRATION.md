# Stage 8 — module integration

Source review on 2026-12-10, main branch of the indicated repositories. The SHA column is the Git blob of the inspected administration entry point, not the module release or commit SHA. Source review is not certification of runtime compatibility.

| Module repository | Entry point | Blob SHA (first 12) | Observed integration |
|---|---|---|---|
| sdelkisimoti-bg/services | services_admin.php | 4d0faff696ac | Native dispatcher/UI, editor, image, dropdown, FAQ |
| sdelkisimoti-bg/estate | estate_admin.php | f651b2dc3b44 | Legacy bootstrap, iframe, dispatcher runPage |
| ProBG-e107-Plugins/team | team_admin.php | a70896e33b64 | Native dispatcher/UI, image, editor, categories |
| ProBG-e107-Plugins/egallery | egallery_admin.php | a864bc16e5d7 | Native dispatcher/UI, images, album modes |
| ProBG-e107-Plugins/econtact | econtact_admin.php | b127c8cd6f1b | Legacy bootstrap, iframe, dispatcher runPage |
| ProBG-e107-Plugins/healthcare | healthcare_admin.php | 53ba09dd8d07 | Native dispatcher/UI, custom assignment JavaScript |
| ProBG-e107-Plugins/procedures | procedures_admin.php | 46742508e3ce | Native dispatcher/UI, tabs, image, editor |
| ProBG-e107-Plugins/courses | courses_admin.php | 601041305333 | Native dispatcher/UI, custom form UI |
| ProBG-e107-Plugins/reviews | reviews_admin.php | 6e847f6ce302 | Native dispatcher/UI, pending/rejected modes |
| ProBG-e107-Plugins/appointments | appointments_admin.php | f61d54bfb42f | Native dispatcher/UI, custom form UI |
| ProBG-e107-Plugins/signals | signals_admin.php | 0f305386a506 | Native dispatcher/UI, custom form UI |
| ProBG-e107-Plugins/pbgfaq | pbgfaq_admin.php | dc1a15a24613 | Native dispatcher/UI, categories |
| ProBG-e107-Plugins/pbgupdater | pbgupdater_admin.php | 7a650507e2c8 | Custom form and responsive tables |
| ProBG-e107-Plugins/aiassistant | aiassistant_admin.php | cb5174e98266 | Custom form, native auth/footer |

Services, Team, Procedures, Courses and Appointments ship identical CSS blob 9587e4a729741a9ff97dfd176e2068fe792cfc46 with fixed max-width and float on input-group cell inputs. Signals CSS blob f535a256e3e380e67fb1642a7f2ac4e73c6d68b0 adds width:100% on the cell. The theme fixes the common wide-field conflict using scoped selectors with higher specificity, without changing plugins or their DOM. Native iframe renderer keeps its block/block-text markup, adds skin markers and does not add menus.

Estate and eContact review is limited to the entry points; their delegated controller implementations and other module modes have not been comprehensively audited. The integration fixtures exercise a representative legacy table, input sizing, form data and scope, not the modules themselves.

## Installed CMS acceptance gate (all pending)

- Core: theme selection and rollback, main and limited admins, content CRUD, user permissions, media picker, WYSIWYG, tabs, list sorting, pagination, AJAX filtering, inline editing, batch actions and modal focus.
- Services, Team, Procedures, Courses, Reviews, FAQ: categories, edit/create, wide fields, multi-language, editor and media picker.
- Estate: listing filters, broker links, image management, legacy controller and iframe routes.
- eGallery: upload, ordering, album modes and media picker.
- eContact and Signals: forms, inquiry settings, attachments and authorization; use test submissions.
- Healthcare: hospital/department/office/doctor relations and assignment JS.
- Appointments: date/time controls, status and custom form UI.
- Updater: dry-run/read-only review of responsive tables and forms; do not execute updates without approval.
- AI Assistant: settings display and save with dummy values; do not expose credentials or trigger paid API requests.
- Repeat on PHP 8.3/8.4 with a supported e107 build and installed test modules; desktop/mobile, light/dark, Chromium/Safari. Verify public theme unchanged.

No production deployments, changes to module repositories, live CRUD tests, or database migrations in Stage 8.
