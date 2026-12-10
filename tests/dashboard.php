<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Isolated dashboard scope and native payload preservation tests.
define('e107_INIT', true);
define('e_THEME_ABS', '/e107_themes/');
interface e_theme_render {
    public function init();
    public function tablestyle($caption, $text, $mode = '', $data = array());
}
class e107 {
    public static function css($type, $path) {}
    public static function js($type, $path, $parm = null, $zone = null) {}
}
require dirname(__DIR__) . '/admin_theme.php';

function check($condition, $message) {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
$native = array(
    'header' => '<div class="admin-container container-fluid probg-admin-container {ADMIN_CONTAINER_LEGACY}">{ADMIN_STATUS=infopanel}{ADMIN_LATEST=infopanel}{ADMIN_ADDON_UPDATES}',
    'footer' => '</div>',
    'modal' => 'native',
);
$decorated = ProbgAdminDashboard::decorate($native, 'admin.php', '', true, false);
check(strpos($decorated['header'], 'probg-admin-dashboard') !== false, 'Mark dashboard home');
check(str_replace(' probg-admin-dashboard', '', $decorated['header']) === $native['header'], 'No shortcode or markup changes beyond marker');
check($decorated['footer'] === $native['footer'] && $decorated['modal'] === $native['modal'], 'Leave other templates intact');
check(ProbgAdminDashboard::decorate($decorated, 'admin.php', '', true, false) === $decorated, 'Idempotent decoration');
foreach (array(
    array('admin.php', 'customize', true, false),
    array('admin.php', 'core', true, false),
    array('admin.php', array('customize'), true, false),
    array('admin.php', '', false, false),
    array('admin.php', '', true, true),
    array('users.php', '', true, false),
) as $case) {
    check(ProbgAdminDashboard::decorate($native, ...$case) === $native, 'Non-dashboard or unauthorized view unchanged');
}
check(ProbgAdminDashboard::decorate(array('header' => 'unknown upstream'), 'admin.php', '', true, false) === array('header' => 'unknown upstream'), 'Unknown template fallback');

$renderer = new probg_admin_admintheme();
$body = '<ul id="e-status"><li><a href="users.php">Users <span class="badge">12</span></a></li></ul>';
foreach (array(
    array('core-infopanel_mye107', 'shortcuts', 'shortcut-id'),
    array('core-infopanel_news', 'news', 'news-id'),
    array('', 'latest', 'e-latest-list'),
    array('', 'status', 'e-status-list'),
    array('', 'updates', 'e-addon-updates'),
) as $case) {
    foreach (array('core-infopanel', 'flexpanel') as $style) {
        ob_start();
        $renderer->tablestyle('Native caption', $body, $case[0], array('setStyle' => $style, 'uniqueId' => $case[2]));
        $html = ob_get_clean();
        check(strpos($html, 'probg-dashboard-' . $case[1]) !== false, 'Panel class for ' . $case[1]);
        check(strpos($html, $body) !== false, 'Preserve native links and actual counts');
        check(strpos($html, 'id="' . $case[2] . '"') !== false, 'Preserve existing panel ID');
    }
}
check(ProbgAdminDashboard::panelClass('"><script>', 'arbitrary') === '', 'Do not interpolate plugin-controlled values');
echo "ProBG Admin dashboard contract checks passed.\n";
