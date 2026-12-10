<?php
/** SPDX-License-Identifier: GPL-3.0-or-later */
if (!defined('e_ADMIN_AREA')) {
    define('e_ADMIN_AREA', true);
}
require_once __DIR__ . '/../../class2.php';
require_once __DIR__ . '/components/branding.php';

// No settings writes through the public theme or an impersonated account.
if (!defined('ADMIN') || !ADMIN || !ProbgAdminBranding::canManage(
    ADMIN, getperms('0'), (bool) e107::getUser()->getSessionDataAs()
) || !method_exists('e_theme', 'hasAdminSide') || e107::getThemeInfo('admin') !== ProbgAdminBranding::THEME
    || !defined('THEME') || basename(rtrim(THEME, '/\\')) !== ProbgAdminBranding::THEME) {
    http_response_code(403);
    exit;
}
header('Cache-Control: no-store');
header('Referrer-Policy: same-origin');
$method = $_SERVER['REQUEST_METHOD'] ?? '';
if (!in_array($method, array('GET', 'POST'), true)) {
    header('Allow: GET, POST');
    http_response_code(405);
    exit;
}
$bg = defined('e_LANGUAGE') && e_LANGUAGE === 'Bulgarian';
$lan = function ($en, $bgText) use ($bg) { return $bg ? $bgText : $en; };
$esc = array('ProbgAdminBranding', 'escape');
$token = defined('e_TOKEN') ? e_TOKEN : '';
$notice = '';
$ok = false;
if ($method === 'GET' && ($_GET['saved'] ?? '') === '1') {
    $notice = $lan('Settings saved or unchanged.', 'Настройките са запазени или непроменени.');
    $ok = true;
}

if ($method === 'POST') {
    if (!ProbgAdminBranding::validToken($token, $_POST['e-token'] ?? null)) {
        http_response_code(403);
        exit;
    }
    $posted = $_POST['branding'] ?? null;
    if (!is_array($posted)) {
        http_response_code(400);
        exit;
    }
    $values = ProbgAdminBranding::normalize($posted);
    $invalid = count($posted) !== count(ProbgAdminBranding::defaults());
    foreach (ProbgAdminBranding::defaults() as $key => $default) {
        if (!isset($posted[$key]) || !is_string($posted[$key])
            || trim($posted[$key]) !== $values[$key]) {
            $invalid = true;
        }
    }
    if ($invalid) {
        $notice = $lan('Invalid field. Use an existing local logo filename, an HTTPS support URL and a primary color with at least 4.5:1 white-text contrast.', 'Невалидно поле. Използвайте съществуващ локален файл за лого, HTTPS адрес за поддръжка и основен цвят с контраст поне 4.5:1 спрямо бял текст.');
    } else {
        $config = ProbgAdminBranding::config();
        foreach ($values as $key => $value) $config->set($key, $value);
        // Explicit values only; never merge arbitrary POST data.
        $result = $config->save(false);
        $ok = $result !== false;
        if ($ok) {
            // Reload the renderer and preferences; avoid duplicate POST on refresh.
            header('Location: ' . e_THEME_ABS . 'probg_admin/branding_admin.php?saved=1', true, 303);
            exit;
        }
        $notice = $lan('Settings could not be saved.', 'Настройките не могат да бъдат запазени.');
    }
}
$values = ProbgAdminBranding::read();
$title = $lan('ProBG Admin — Branding', 'ProBG Admin — Брандиране');
require_once e_ADMIN . 'auth.php';
$text = '<p>' . $lan('Site-wide administration settings. The public theme is not affected.', 'Общи настройки за администрацията. Публичната тема не се променя.') . '</p>';
if ($notice !== '') $text .= '<div class="alert alert-' . ($ok ? 'success' : 'danger') . '" role="status">' . $esc($notice) . '</div>';
$text .= '<form method="post" action="' . $esc(e_THEME_ABS . 'probg_admin/branding_admin.php') . '"><input type="hidden" name="e-token" value="' . $esc($token) . '">';
$fields = array(
    'name' => array($lan('Administration name','Име на администрацията'), 'text'),
    'logo' => array($lan('Local logo filename','Локален файл за лого'), 'text'),
    'primary' => array($lan('Primary color','Основен цвят'), 'color'),
    'secondary' => array($lan('Secondary accent','Вторичен акцент'), 'color'),
    'scheme' => array($lan('Default scheme','Цветова схема по подразбиране'), array('system'=>$lan('System','Системна'),'light'=>$lan('Light','Светла'),'dark'=>$lan('Dark','Тъмна'))),
    'sidebar' => array($lan('Sidebar width','Ширина на навигацията'), array('220'=>'220 px','250'=>'250 px','280'=>'280 px','300'=>'300 px')),
    'font' => array($lan('Base font size','Основен размер на шрифта'), array('14'=>'14 px','15'=>'15 px','16'=>'16 px')),
    'support' => array($lan('HTTPS support URL','HTTPS адрес за поддръжка'), 'url'),
);
foreach ($fields as $key => $field) {
    $id = 'probg-brand-' . $key;
    $text .= '<div class="form-group"><label for="' . $id . '">' . $esc($field[0]) . '</label>';
    if (is_array($field[1])) {
        $text .= '<select class="form-control" id="' . $id . '" name="branding[' . $key . ']">';
        foreach ($field[1] as $value => $label) {
            $text .= '<option value="' . $esc($value) . '"' . ((string) $value === $values[$key] ? ' selected' : '') . '>' . $esc($label) . '</option>';
        }
        $text .= '</select>';
    } else {
        $text .= '<input class="form-control" type="' . $field[1] . '" id="' . $id . '" name="branding[' . $key . ']" value="' . $esc($values[$key]) . '">';
    }
    if ($key === 'logo') $text .= '<p class="help-block">assets/images/branding/ — PNG, JPEG, WebP (2 MB, 2048 × 2048)</p>';
    $text .= '</div>';
}
$text .= '<div class="buttons-bar"><button type="submit" class="btn btn-primary"' . ($token === '' ? ' disabled' : '') . '>' . $lan('Save','Запази') . '</button></div></form>';
e107::getRender()->tablerender($title, $text);
require_once e_ADMIN . 'footer.php';
