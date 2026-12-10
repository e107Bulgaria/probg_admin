<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
$root = dirname(__DIR__);
foreach (array('assets/css/admin.css' => array(65536, 16384), 'assets/js/color-scheme.js' => array(8192, 4096)) as $path => $limits) {
    $data = file_get_contents($root . '/' . $path);
    if ($data === false || strlen($data) > $limits[0] || strlen(gzencode($data, 9)) > $limits[1]) {
        throw new RuntimeException('Theme asset exceeds budget: ' . $path);
    }
    echo $path . ': ' . strlen($data) . ' bytes, gzip estimate ' . strlen(gzencode($data, 9)) . " bytes\n";
}
