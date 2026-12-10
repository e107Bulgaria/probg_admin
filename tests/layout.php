<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Template contract test with structural fixture; no real e107 boot.
define('e107_INIT', true);
require dirname(__DIR__) . '/components/layout.php';

function check($condition, $message) {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
function shortcodes($html) {
    preg_match_all('/\{[A-Z_]+(?:=[^}]+)?\}/', $html, $matches);
    sort($matches[0]);
    return $matches[0];
}

$native = array(
    'header' => '<div class="navbar navbar-default navbar-fixed-top"><div class="navbar-collapse collapse">{ADMIN_NAVIGATION=no-main}{ADMIN_NAVIGATION=enav_popover}{ADMIN_NAVIGATION=enav_logout}{ADMIN_NOTIFICATIONS}</div></div><div class="admin-container container-fluid {ADMIN_CONTAINER_LEGACY}"><div class="row"><div class="admin-left-panel">{ADMIN_MENU}{ADMIN_HELP}</div><div class="admin-right-panel"><div class="admin-main-content">',
    'footer' => '</div><div class="admin-build">{ADMIN_SITEINFO=build}</div></div></div></div>',
    'modal' => '<div id="uiModal">native</div>',
    'nav' => array('start' => '<ul>'),
);
$label = 'Навигация & "Модули"';
$layout = ProbgAdminLayout::decorate($native, $label);
$header = $layout['header'];
check(strpos($header, 'probg-admin-shell') !== false, 'Create layout shell');
check(strpos($header, 'probg-admin-mobile-ready') !== false, 'Mobile header marker');
check(strpos($header, 'probg-admin-sidebar') < strpos($header, 'probg-admin-container'), 'Sidebar before content');
check(strpos($header, '{ADMIN_NAVIGATION=no-main}') > strpos($header, '<nav aria-label='), 'Move native navigation to sidebar');
check(strpos($header, '{ADMIN_NAVIGATION=enav_logout}') < strpos($header, 'probg-admin-shell'), 'Account navigation remains in header');
check(strpos($header, 'Навигация &amp; &quot;Модули&quot;') !== false, 'Escape label');
check(shortcodes($native['header']) === shortcodes($header), 'Preserve every native header shortcode exactly once');
check(shortcodes($native['footer']) === shortcodes($layout['footer']), 'Preserve every native footer shortcode');
check(substr($layout['footer'], -strlen('</div><!-- /.probg-admin-shell -->')) === '</div><!-- /.probg-admin-shell -->', 'Close shell after native footer');
check($layout['nav'] === $native['nav'] && $layout['modal'] === $native['modal'], 'Leave native nav and modal templates untouched');

$flex = $native;
$flex['header'] = str_replace('<div class="admin-left-panel">{ADMIN_MENU}{ADMIN_HELP}</div><div class="admin-right-panel">', '<div class="col-sm-12">', $flex['header']);
check(strpos(ProbgAdminLayout::decorate($flex, 'Navigation')['header'], 'probg-admin-sidebar') !== false, 'Flexpanel still has global navigation');

$disabled = ProbgAdminLayout::decorate($native, 'Navigation', false);
check(strpos($disabled['header'], 'probg-admin-shell') === false, 'Special page retains native layout');
check(strpos($disabled['header'], 'probg-admin-mobile-ready') === false, 'Special pages keep native header');
check(shortcodes($disabled['header']) === shortcodes($native['header']), 'Special page keeps navigation');
check(strpos($disabled['footer'], '/.probg-admin-shell') === false, 'No unmatched closing wrapper');

$unknown = $native;
$unknown['header'] = str_replace('admin-container container-fluid', 'upstream-new-container', $unknown['header']);
$unknownLayout = ProbgAdminLayout::decorate($unknown, 'Navigation');
check(strpos($unknownLayout['header'], 'probg-admin-sidebar') === false, 'Fail closed on incompatible upstream markup');
check(strpos($unknownLayout['header'], 'probg-admin-mobile-ready') === false, 'Unknown markup keeps native header');
check(shortcodes($unknownLayout['header']) === shortcodes($unknown['header']), 'Never lose navigation on fallback');
check(strpos($unknownLayout['footer'], '/.probg-admin-shell') === false, 'Fallback footer stays balanced');
check(ProbgAdminLayout::decorate(array('nav' => array()), 'Navigation') === array('nav' => array()), 'Missing templates remain untouched');
echo "ProBG Admin layout contract checks passed.\n";

require_once dirname(__DIR__) . '/components/color-scheme.php';
$scheme = ProbgAdminColorScheme::decorate($layout, true);
check(strpos($scheme['header'], 'Цветова схема') !== false, 'Bulgarian scheme label');
check(substr_count($scheme['header'], 'data-probg-scheme-select') === 1, 'One scheme selector');
check(shortcodes($scheme['header']) === shortcodes($layout['header']), 'Scheme preserves native shortcodes');
check(ProbgAdminColorScheme::decorate($scheme, false) === $scheme, 'Idempotent selector');
check(ProbgAdminColorScheme::decorate($disabled, false) === $disabled, 'Unknown layout unchanged');
check(strpos(ProbgAdminColorScheme::decorate($layout, false)['header'], 'Color scheme') !== false, 'English label');

check(strpos($header,'href="#probg-admin-main"') !== false, 'Keyboard bypass link');
check(substr_count($header,'id="probg-admin-main"') === 1, 'Unique focusable main landmark');
check(strpos($disabled['header'],'probg-admin-skip') === false, 'No bypass for native fallback layout');
check(ProbgAdminLayout::decorate($layout, 'Navigation') === $layout, 'Layout is idempotent');
$duplicate = $native;
$duplicate['header'] .= '<div class="admin-main-content">';
check(strpos(ProbgAdminLayout::decorate($duplicate, 'Navigation')['header'], 'probg-admin-skip') === false, 'Ambiguous target does not get bypass');
