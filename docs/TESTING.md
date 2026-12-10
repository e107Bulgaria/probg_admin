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
