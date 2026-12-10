/* Admin-only. Local browser preference; no cookies, requests or user identifiers. */
(function () {
    'use strict';
    var key = 'probg_admin.color_scheme.v1';
    var root = document.documentElement;
    var media = window.matchMedia('(prefers-color-scheme: dark)');
    var preference = 'system';
    var explicit = false;
    function defaultScheme() {
        var element = document.querySelector('[data-probg-default-scheme]');
        var value = element && element.getAttribute('data-probg-default-scheme');
        return valid(value) ? value : 'system';
    }
    function valid(value) {
        return value === 'light' || value === 'dark' || value === 'system';
    }
    try {
        var saved = window.localStorage.getItem(key);
        if (valid(saved)) { preference = saved; explicit = true; }
    } catch (error) { /* Storage can be blocked; use in-page state. */ }

    function apply() {
        if (!explicit) preference = defaultScheme();
        var resolved = preference === 'system' ? (media.matches ? 'dark' : 'light') : preference;
        root.setAttribute('data-probg-admin-scheme', resolved);
        root.setAttribute('data-probg-admin-preference', preference);
        document.querySelectorAll('[data-probg-scheme-select]').forEach(function (select) {
            select.value = preference;
            if (select.parentElement) select.parentElement.hidden = false;
        });
    }
    function onMediaChange() {
        if (preference === 'system') apply();
    }
    apply();
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', apply, { once: true });
    }
    document.addEventListener('change', function (event) {
        var select = event.target;
        if (!select.matches || !select.matches('[data-probg-scheme-select]') || !valid(select.value)) return;
        preference = select.value;
        explicit = true;
        try { window.localStorage.setItem(key, preference); } catch (error) { /* Keep in-page preference. */ }
        apply();
    });
    if (media.addEventListener) media.addEventListener('change', onMediaChange);
    else if (media.addListener) media.addListener(onMediaChange);
    window.addEventListener('storage', function (event) {
        if (event.key !== key && event.key !== null) return;
        explicit = valid(event.newValue);
        preference = explicit ? event.newValue : defaultScheme();
        apply();
    });
}());
