<?php
if (PHP_SAPI !== 'cli') { http_response_code(404); exit; }
// Static token and scope checks. Browser rendering is a separate manual gate.
$css = file_get_contents(dirname(__DIR__) . '/assets/css/admin.css');

function check($condition, $message) {
    if (!$condition) {
        throw new RuntimeException($message);
    }
}
function luminance($hex) {
    $hex = ltrim($hex, '#');
    $values = array_map('hexdec', str_split($hex, 2));
    $values = array_map(function ($value) {
        $v = $value / 255;
        return $v <= 0.04045 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
    }, $values);
    return 0.2126 * $values[0] + 0.7152 * $values[1] + 0.0722 * $values[2];
}
function ratio($a, $b) {
    $a = luminance($a);
    $b = luminance($b);
    return (max($a, $b) + 0.05) / (min($a, $b) + 0.05);
}
$lightCss = explode('/* DARK TOKENS:', $css, 2)[0];
preg_match_all('/(--pbg-admin-[a-z-]+):\s*(#[0-9a-f]{6})\s*;/i', $lightCss, $matches);
$tokens = array_combine($matches[1], $matches[2]);
foreach (array('primary', 'primary-hover', 'text', 'muted', 'success', 'danger', 'warning', 'info') as $name) {
    $key = '--pbg-admin-' . $name;
    check(isset($tokens[$key]), 'Missing token: ' . $key);
    check(ratio($tokens[$key], '#ffffff') >= 4.5, 'Text contrast on white: ' . $key);
}
foreach (array('success' => '#eaf6ed', 'danger' => '#fff0f1', 'warning' => '#fff6df', 'info' => '#eaf5fb') as $name => $bg) {
    check(ratio($tokens['--pbg-admin-' . $name], $bg) >= 4.5, 'Alert contrast: ' . $name);
}
check(ratio($tokens['--pbg-admin-control-border'], '#ffffff') >= 3, 'Control border contrast');
foreach (array('.table', '.form-control', '.btn', '.nav-tabs', '.pagination', '.alert', '#uiModal.probg-admin-modal', ':focus-visible') as $selector) {
    check(strpos($css, $selector) !== false, 'Missing component contract: ' . $selector);
}
check(!preg_match('/@import|url\s*\(/i', $css), 'No remote or imported assets');
check(strpos($css, 'prefers-reduced-motion') !== false, 'Reduced motion support');
$darkCss = explode('/* DARK TOKENS:', $css, 2)[1];
preg_match_all('/(--pbg-(?:admin|dark)-[a-z-]+):\s*(#[0-9a-f]{6})\s*;/i', $darkCss, $matches);
$dark = array_combine($matches[1], $matches[2]);
foreach (array('text','muted','link','link-hover') as $name) {
    foreach (array('surface','bg','subtle','active') as $bg) {
        check(ratio($dark['--pbg-admin-' . $name], $dark['--pbg-admin-' . $bg]) >= 4.5, 'Dark text contrast: ' . $name . ' / ' . $bg);
    }
}
foreach (array('primary','primary-hover','success','danger','warning','info') as $name) {
    check(ratio($dark['--pbg-admin-' . $name], '#ffffff') >= 4.5, 'Dark action contrast: ' . $name);
}
foreach (array('success','danger','warning','info') as $name) {
    check(ratio($dark['--pbg-dark-' . $name . '-text'], $dark['--pbg-dark-' . $name . '-bg']) >= 4.5, 'Dark alert contrast: ' . $name);
}
check(ratio($dark['--pbg-admin-control-border'], $dark['--pbg-admin-surface']) >= 3, 'Dark control border contrast');
echo "ProBG Admin light and dark token checks passed.\n";
