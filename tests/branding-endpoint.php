<?php
// CLI only. Execute the actual endpoint in a disposable, stubbed CMS directory.
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = sys_get_temp_dir() . '/pbg-admin-test-' . bin2hex(random_bytes(8));
$theme = $root . '/e107_themes/probg_admin';
mkdir($theme . '/components', 0700, true);
mkdir($root . '/e107_admin', 0700, true);
copy(dirname(__DIR__) . '/branding_admin.php', $theme . '/branding_admin.php');
copy(dirname(__DIR__) . '/components/branding.php', $theme . '/components/branding.php');
file_put_contents($root . '/e107_admin/auth.php', '<?php');
file_put_contents($root . '/e107_admin/footer.php', '<?php');
$boot = <<<'BOOT'
<?php
$case = json_decode(getenv('PBG_CASE'), true);
define('e107_INIT', true);
define('ADMIN', $case['admin']);
define('THEME', __DIR__ . '/e107_themes/' . $case['theme'] . '/');
define('e_THEME_ABS', '/e107_themes/');
define('e_ADMIN', __DIR__ . '/e107_admin/');
define('e_TOKEN', 'test-token');
$_SERVER['REQUEST_METHOD'] = $case['method'];
$_POST = $case['post'];
$_GET = array();
if ($case['api']) { class e_theme { function hasAdminSide($folder) {} } }
function getperms($permission) { return $GLOBALS['case']['main']; }
class e107 {
    public static function getThemeInfo($scope) { return $GLOBALS['case']['theme']; }
    public static function getUser() { return new class {
        function getSessionDataAs() { return $GLOBALS['case']['impersonating']; }
    }; }
    public static function getThemeConfig($theme, $row) {
        if ($theme !== 'probg_admin' || $row !== 'branding') throw new RuntimeException('Unexpected preference row');
        static $config;
        return $config ??= new class {
            public $values = array();
            function getPref() { return $this->values; }
            function set($k,$v) { $this->values[$k] = $v; }
            function save($post) {
                if ($post !== false) throw new RuntimeException('Unexpected POST merge');
                file_put_contents(getenv('PBG_WRITES'), json_encode($this->values));
                return 1;
            }
        };
    }
    public static function getRender() { return new class {
        function tablerender($caption,$text) { echo $text; }
    }; }
}
register_shutdown_function(function () { echo "\n@@STATUS:" . (http_response_code() ?: 200); });
BOOT;
file_put_contents($root . '/class2.php', $boot);
function check($condition, $message) {
    if (!$condition) throw new RuntimeException($message);
}
function scenario($root, $theme, $label, $case, $status, $writes = false) {
    $target = $root . '/writes.json';
    if (is_file($target)) unlink($target);
    $default = array('admin'=>true,'main'=>true,'impersonating'=>false,'api'=>true,
        'theme'=>'probg_admin','method'=>'GET','post'=>array());
    $case = array_replace($default,$case);
    $process = proc_open(array(PHP_BINARY, '-d', 'display_errors=1', '-d', 'error_reporting=E_ALL', $theme . '/branding_admin.php'),
        array(0=>array('pipe','r'),1=>array('pipe','w'),2=>array('pipe','w')), $pipes, null,
        array('PBG_CASE'=>json_encode($case),'PBG_WRITES'=>$target));
    check(is_resource($process), 'Start endpoint fixture');
    fclose($pipes[0]);
    $out = stream_get_contents($pipes[1]); fclose($pipes[1]);
    $err = stream_get_contents($pipes[2]); fclose($pipes[2]);
    $exit = proc_close($process);
    check($exit === 0 && $err === '', $label . ': ' . $err . $out);
    check(str_contains($out, '@@STATUS:' . $status), $label . ': status mismatch ' . $out);
    check(is_file($target) === $writes, $label . ': unexpected database write');
    return $out;
}
try {
    $data = array('name'=>'Client','logo'=>'','primary'=>'#2355a6','secondary'=>'#526179',
        'scheme'=>'dark','sidebar'=>'250','font'=>'14','support'=>'');
    $post = array('e-token'=>'test-token','branding'=>$data);
    $submit = array('method'=>'POST','post'=>$post);
    foreach (array('admin'=>false,'main'=>false,'impersonating'=>true,'api'=>false,'theme'=>'bootstrap3') as $key=>$value) {
        scenario($root,$theme,'Denied ' . $key,array_replace($submit,array($key=>$value)),403);
    }
    scenario($root,$theme,'Wrong token',array('method'=>'POST','post'=>array_replace($post,array('e-token'=>'bad'))),403);
    scenario($root,$theme,'Array token',array('method'=>'POST','post'=>array_replace($post,array('e-token'=>array('test-token')))),403);
    scenario($root,$theme,'Wrong method',array('method'=>'PUT','post'=>$post),405);
    scenario($root,$theme,'Malformed payload',array('method'=>'POST','post'=>array('e-token'=>'test-token','branding'=>'bad')),400);
    $extra = $data + array('unexpected'=>'x');
    scenario($root,$theme,'Extra field',array('method'=>'POST','post'=>array('e-token'=>'test-token','branding'=>$extra)),200);
    $invalid = array_replace($data,array('primary'=>'#ffffff'));
    scenario($root,$theme,'Invalid color',array('method'=>'POST','post'=>array('e-token'=>'test-token','branding'=>$invalid)),200);
    $output = scenario($root,$theme,'GET',array(),200);
    check(str_contains($output,'name="e-token"') && str_contains($output,'name="branding[name]"'), 'Render protected form');
    scenario($root,$theme,'Valid POST',$submit,303,true);
    check(json_decode(file_get_contents($root . '/writes.json'),true) === $data,'Only allowlisted fields persisted');
    echo "Branding endpoint contract checks passed.\n";
} finally {
    $items = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root, FilesystemIterator::SKIP_DOTS), RecursiveIteratorIterator::CHILD_FIRST);
    foreach ($items as $item) {
        if ($item->isDir()) rmdir($item->getPathname());
        else unlink($item->getPathname());
    }
    rmdir($root);
}
