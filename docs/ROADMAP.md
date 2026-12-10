# План за разработка

Цел: независима административна тема за e107 без публичен дизайн, без задължителен допълнителен модул и без редакции в ядрото.

1. Foundation – manifest, админ renderer, override на native admin template, CSS skin и изолирани тестове. Реалната инсталация остава за проверка.
2. Layout – реализирана развойна основа: глобален sidebar, native header/footer, адаптивен layout и запазени shortcodes. Реалните браузърни тестове предстоят.
3. Design system – локални CSS variables, бутони, форми, таблици, икони, съобщения; без принудително преминаване на Bootstrap 5.
4. Dashboard – системни панели и информация от модулите.
5. Настройки – светла/тъмна схема, индивидуално брандиране и BG/EN, ако e107 API поддържа съответния admin scope.
6. Integration – core admin, ProBG modules, WYSIWYG, media manager, AJAX, permissions и mobile browsers.
7. Стабилна версия – документация, инсталационен пакет и одобрени тестове.

Не променяме production сайтове, не правим merge или release без одобрение.
