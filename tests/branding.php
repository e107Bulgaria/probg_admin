<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
define('e107_INIT', true);
require dirname(__DIR__) . '/components/branding.php';
function check($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
$d = ProbgAdminBranding::defaults();
check(ProbgAdminBranding::normalize(null) === $d, 'Invalid input defaults');
$bad = array('name'=>'{ADMIN_MENU}', 'logo'=>'../../config.php', 'primary'=>'#ffffff',
    'secondary'=>'red;}</style>', 'scheme'=>array('dark'), 'sidebar'=>'9999', 'font'=>'0',
    'support'=>'javascript:alert(1)');
check(ProbgAdminBranding::normalize($bad) === $d, 'Reject unsafe or invalid values');
check(ProbgAdminBranding::normalize(array('support'=>'https://user:pass@example.org'))['support'] === '', 'Reject credentials in URL');
$good = array('name'=>'Клиент & партньори', 'logo'=>'', 'primary'=>'#123456',
    'secondary'=>'#abcdef', 'scheme'=>'dark', 'sidebar'=>'280', 'font'=>'16',
    'support'=>'https://example.org/help?a=1&b=2');
check(ProbgAdminBranding::normalize($good) === $good, 'Accept allowed preferences');
check(ProbgAdminBranding::canManage(true,true,false), 'Main admin');
check(!ProbgAdminBranding::canManage(false,true,false), 'No guest access');
check(!ProbgAdminBranding::canManage(true,false,false), 'No limited admin access');
check(!ProbgAdminBranding::canManage(true,true,true), 'No impersonation');
check(ProbgAdminBranding::validToken('token','token'), 'Valid CSRF token');
foreach (array(null, '', 'wrong', array('token')) as $badToken) {
    check(!ProbgAdminBranding::validToken('token',$badToken), 'Invalid CSRF token');
}
check(!ProbgAdminBranding::validToken('',''), 'Empty tokens forbidden');
$css = ProbgAdminBranding::css($good);
check(strpos($css,'--pbg-brand-primary:#123456') !== false && strpos($css,'--pbg-brand-sidebar:280px') !== false, 'Validated CSS');
check(strpos(ProbgAdminBranding::css($bad),'red;') === false, 'No CSS injection');
$native = array('header'=>'<aside class="probg-admin-sidebar hidden-print"><details>{ADMIN_NAVIGATION=no-main}</details></aside>', 'footer'=>'native');
$render = ProbgAdminBranding::decorate($native,$good,'/theme/',true,true);
check(strpos($render['header'],'Клиент &amp; партньори') !== false, 'Escape label');
check(strpos($render['header'],'data-probg-default-scheme="dark"') !== false, 'Default mode');
check(strpos($render['header'],'branding_admin.php') !== false, 'Main admin settings link');
check(strpos($render['header'],'a=1&amp;b=2') !== false, 'Escape URL');
check(strpos($render['header'],'{ADMIN_NAVIGATION=no-main}') !== false, 'Native shortcode unchanged');
check($render['footer'] === $native['footer'], 'Footer unchanged');
check(strpos(ProbgAdminBranding::decorate($native,$good,'/theme/',false,false)['header'],'branding_admin.php') === false, 'No settings link for limited admin');
check(ProbgAdminBranding::decorate(array('header'=>'unknown'),$good,'/theme/',true,true) === array('header'=>'unknown'), 'Unknown layout untouched');
echo "ProBG Admin branding contract checks passed.\n";

$dir = sys_get_temp_dir() . '/pbg-logo-test-' . bin2hex(random_bytes(6));
mkdir($dir, 0700);
try {
    file_put_contents($dir . '/valid.png', base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+jf5sAAAAASUVORK5CYII='));
    file_put_contents($dir . '/fake.png', 'not an image');
    copy($dir . '/valid.png', $dir . '/mismatch.jpg');
    symlink($dir . '/valid.png', $dir . '/alias.png');
    check(ProbgAdminBranding::validLogo('valid.png', $dir), 'Valid raster image');
    foreach (array('fake.png','mismatch.jpg','alias.png','../valid.png','missing.png') as $badLogo) {
        check(!ProbgAdminBranding::validLogo($badLogo, $dir), 'Reject unsafe logo: ' . $badLogo);
    }
} finally {
    foreach (glob($dir . '/*') as $file) unlink($file);
    rmdir($dir);
}
