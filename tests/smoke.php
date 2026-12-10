<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Isolated contract checks; does not boot e107 or connect to a database.
define('e107_INIT', true);
define('e_THEME_ABS', '/e107_themes/');
define('e_CORE', __DIR__ . '/fixtures/');

interface e_theme_render {
    public function init();
    public function tablestyle($caption, $text, $mode = '', $data = array());
}
class e107 {
    public static $styles = array();
    public static $scripts = array();
    public static function js($type, $path, $parm = null, $zone = null) {
        self::$scripts[] = array($type, $path, $zone);
    }
    public static function css($type, $path) {
        self::$styles[] = array($type, $path);
    }
}
function check($condition, $message) {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
function rendered($renderer, $caption, $text, $mode, $data) {
    ob_start();
    $renderer->tablestyle($caption, $text, $mode, $data);
    return ob_get_clean();
}

$root = dirname(__DIR__);
require $root . '/theme.php';
check(!class_exists('theme', false), 'No public renderer must be declared');
require $root . '/admin_theme.php';
check(e107::$styles === array(array('url', '/e107_themes/bootstrap3/admin_style.css')), 'Use the installed core admin CSS');
check(e107::$scripts === array(array('url', '/e107_themes/probg_admin/assets/js/color-scheme.js', 2)), 'Use local admin script in header');
check($no_core_css === true, 'Keep native Bootstrap 3 admin renderer flag');
$renderer = new probg_admin_admintheme();
$renderer->init();
check($renderer instanceof e_theme_render, 'Native render interface');
foreach (array('admin_menu', 'warning', 'flexpanel', 'core-infopanel', 'site_info', 'lists', 'default', 'no_caption') as $style) {
    $html = rendered($renderer, 'Caption', '<input name="field">', '', array('setStyle' => $style, 'uniqueId' => 'example'));
    check(strpos($html, '<input name="field">') !== false, 'Preserve native form markup: ' . $style);
}
$html = rendered($renderer, 'Caption', 'Body', '', array('setStyle' => 'warning', 'uniqueId' => 'x" onclick="bad'));
check(strpos($html, 'panel-warning') !== false && strpos($html, 'x&quot; onclick=&quot;bad') !== false, 'Escape the ID attribute');
$html = rendered($renderer, '', 'Body', '', array());
check(strpos($html, 'block-text') !== false, 'Missing data and caption are safe');
$html = rendered($renderer, 'Caption', 'Body', 'personalize', array());
check(strpos($html, 'admin-ui-nav-menu') !== false, 'Personalize uses native admin menu style');
$html = rendered($renderer, 'Caption', 'Body', 'core-infopanel_latest', array());
check(strpos($html, 'nav-header') !== false, 'Dashboard mode');
define('e_IFRAME', true);
$html = rendered($renderer, 'Caption', 'Body', '', array());
check(strpos($html, 'block-text') !== false && strpos($html, 'Caption') === false, 'Native iframe rendering');
check(strpos($html, 'probg-admin-iframe probg-admin-container') !== false, 'Scope iframe theme without navigation');

require $root . '/templates/admin_template.php';
check(strpos($ADMIN_TEMPLATE['header'], 'probg-admin-navbar') !== false, 'Header marker');
check(strpos($ADMIN_TEMPLATE['header'], 'probg-admin-container') !== false, 'Container marker');
check(strpos($ADMIN_TEMPLATE['header'], '{ADMIN_MENU}') !== false, 'Keep native menu shortcode');
check(strpos($ADMIN_TEMPLATE['footer'], '{ADMIN_SITEINFO=build}') !== false, 'Keep native build shortcode');
check(isset($ADMIN_TEMPLATE['modal'], $ADMIN_TEMPLATE['nav']), 'Keep native template keys');
check(strpos($ADMIN_TEMPLATE['modal'], 'modal fade probg-admin-modal') !== false, 'Scope native modal styling');
check(strpos($ADMIN_TEMPLATE['modal'], 'data-dismiss="modal"') !== false, 'Preserve native modal dismissal');

$xml = simplexml_load_file($root . '/theme.xml');
check($xml !== false, 'Valid manifest');
foreach ($xml->stylesheets->css as $css) {
    check((string) $css['scope'] === 'admin', 'Admin-only stylesheet scope');
    check(is_file($root . '/' . (string) $css['file']), 'Local CSS exists');
}
foreach ($xml->libraries->library as $library) {
    check(!in_array('front', explode(',', (string) $library['scope']), true), 'No frontend library scope');
}
check(!isset($xml->layouts), 'No frontend layouts');
echo "ProBG Admin isolated smoke checks passed.\n";
