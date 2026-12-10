/* Admin-only. Local browser preference; no cookies, requests or user identifiers. */
(function () {
    'use strict';
    var key = 'probg_admin.color_scheme.v1';
    var root = document.documentElement;
    var media = window.matchMedia('(prefers-color-scheme: dark)');
    var preference = 'system';
    function valid(value) {
        return value === 'light' || value === 'dark' || value === 'system';
    }
    try {
        var saved = window.localStorage.getItem(key);
        if (valid(saved)) preference = saved;
    } catch (error) { /* Storage can be blocked; use in-page state. */ }

    function apply() {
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
        try { window.localStorage.setItem(key, preference); } catch (error) { /* Keep in-page preference. */ }
        apply();
    });
    if (media.addEventListener) media.addEventListener('change', onMediaChange);
    else if (media.addListener) media.addListener(onMediaChange);
    window.addEventListener('storage', function (event) {
        if (event.key !== key && event.key !== null) return;
        preference = valid(event.newValue) ? event.newValue : 'system';
        apply();
    });
}());
