<?php
/** SPDX-License-Identifier: GPL-3.0-or-later */
if (!defined('e107_INIT')) {
    exit;
}

final class ProbgAdminBranding
{
    const THEME = 'probg_admin';
    const ROW = 'branding';

    public static function defaults()
    {
        return array(
            'name' => '', 'logo' => '', 'primary' => '#2355a6',
            'secondary' => '#526179', 'scheme' => 'system',
            'sidebar' => '250', 'font' => '14', 'support' => '',
        );
    }

    private static function stringValue($value)
    {
        return is_string($value) ? trim($value) : '';
    }

    public static function color($value, $fallback, $requireContrast = false)
    {
        if (!is_string($value) || !preg_match('/^#[0-9a-f]{6}$/iD', $value)) {
            return $fallback;
        }
        $value = strtolower($value);
        if ($requireContrast) {
            $rgb = array_map('hexdec', str_split(substr($value, 1), 2));
            $linear = array_map(function ($v) {
                $v /= 255;
                return $v <= 0.04045 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4;
            }, $rgb);
            $luminance = $linear[0] * .2126 + $linear[1] * .7152 + $linear[2] * .0722;
            if (1.05 / ($luminance + .05) < 4.5) {
                return $fallback;
            }
        }
        return $value;
    }

    public static function normalize($input)
    {
        $d = self::defaults();
        $input = is_array($input) ? $input : array();
        $name = self::stringValue($input['name'] ?? '');
        // Braces are reserved by the e107 shortcode parser.
        if (strlen($name) <= 160 && preg_match('/^[^<>{}\x00-\x1f\x7f]*$/uD', $name)) {
            $d['name'] = $name;
        }
        $logo = self::stringValue($input['logo'] ?? '');
        // Only a raster file inside the dedicated theme directory; no uploads.
        if (self::validLogo($logo)) {
            $d['logo'] = $logo;
        }
        $d['primary'] = self::color($input['primary'] ?? null, $d['primary'], true);
        $d['secondary'] = self::color($input['secondary'] ?? null, $d['secondary']);
        foreach (array('scheme' => array('system','light','dark'), 'sidebar' => array('220','250','280','300'), 'font' => array('14','15','16')) as $key => $allowed) {
            $value = self::stringValue($input[$key] ?? '');
            if (in_array($value, $allowed, true)) $d[$key] = $value;
        }
        $support = self::stringValue($input['support'] ?? '');
        if (strlen($support) <= 300 && filter_var($support, FILTER_VALIDATE_URL)
            && parse_url($support, PHP_URL_SCHEME) === 'https'
            && !preg_match('/[{}<>"\x00-\x20\x7f]/', $support)
            && parse_url($support, PHP_URL_USER) === null
            && parse_url($support, PHP_URL_PASS) === null) {
            $d['support'] = $support;
        }
        return $d;
    }

    public static function validLogo($name, $directory = null)
    {
        if (!is_string($name) || !preg_match('/^[a-z0-9][a-z0-9_-]{0,80}\.(png|jpe?g|webp)$/iD', $name)) return false;
        $directory = $directory ?? dirname(__DIR__) . '/assets/images/branding';
        $base = realpath($directory);
        if ($base === false || is_link($directory)) return false;
        $path = $directory . '/' . $name;
        $real = realpath($path);
        if ($real === false || dirname($real) !== $base || is_link($path) || !is_file($real) || !is_readable($real)) return false;
        $size = filesize($real);
        if ($size === false || $size < 1 || $size > 2 * 1024 * 1024) return false;
        $info = @getimagesize($real);
        $types = array('png'=>IMAGETYPE_PNG, 'jpg'=>IMAGETYPE_JPEG, 'jpeg'=>IMAGETYPE_JPEG, 'webp'=>IMAGETYPE_WEBP);
        $ext = strtolower(pathinfo($name, PATHINFO_EXTENSION));
        return is_array($info) && $info[2] === $types[$ext]
            && $info[0] > 0 && $info[1] > 0 && $info[0] <= 2048 && $info[1] <= 2048;
    }

    public static function config()
    {
        return e107::getThemeConfig(self::THEME, self::ROW);
    }

    public static function read()
    {
        return self::normalize(self::config()->getPref());
    }

    public static function canManage($admin, $main, $impersonating)
    {
        return $admin && $main && !$impersonating;
    }

    public static function validToken($expected, $provided)
    {
        return is_string($expected) && $expected !== '' && is_string($provided)
            && hash_equals($expected, $provided);
    }

    public static function escape($value)
    {
        return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }

    public static function css($input)
    {
        $p = self::normalize($input);
        $hover = $p['primary'] === '#2355a6' ? '#19427f' : '#' . implode('', array_map(function ($v) {
            return sprintf('%02x', (int) round(hexdec($v) * .78));
        }, str_split(substr($p['primary'], 1), 2)));
        return ':root{--pbg-brand-primary:' . $p['primary']
            . ';--pbg-brand-hover:' . $hover
            . ';--pbg-brand-secondary:' . $p['secondary']
            . ';--pbg-brand-sidebar:' . $p['sidebar'] . 'px'
            . ';--pbg-brand-font:' . $p['font'] . 'px}';
    }

    public static function decorate(array $templates, $input, $themeUrl, $manage, $bg)
    {
        $p = self::normalize($input);
        if (!isset($templates['header']) || !is_string($templates['header'])) return $templates;
        $header = $templates['header'];
        $marker = '<aside class="probg-admin-sidebar hidden-print">';
        if (substr_count($header, $marker) !== 1) return $templates;
        $header = str_replace($marker, '<aside class="probg-admin-sidebar hidden-print" data-probg-default-scheme="' . $p['scheme'] . '">', $header);
        $brand = '';
        if ($p['name'] !== '') $brand .= '<span class="probg-brand-name">' . self::escape($p['name']) . '</span>';
        if ($p['logo'] !== '') $brand .= '<img class="probg-brand-logo" src="' . self::escape($themeUrl . 'assets/images/branding/' . $p['logo']) . '" alt="' . self::escape($p['name'] ?: 'Logo') . '">';
        if ($brand !== '') $header = str_replace('<aside class="probg-admin-sidebar hidden-print" data-probg-default-scheme="' . $p['scheme'] . '">', '<aside class="probg-admin-sidebar hidden-print" data-probg-default-scheme="' . $p['scheme'] . '"><div class="probg-brand">' . $brand . '</div>', $header);
        $links = '';
        if ($manage) $links .= '<a class="probg-brand-link" href="' . self::escape($themeUrl . 'branding_admin.php') . '">' . ($bg ? 'Настройки на темата' : 'Theme settings') . '</a>';
        if ($p['support'] !== '') $links .= '<a class="probg-brand-link" href="' . self::escape($p['support']) . '" target="_blank" rel="noopener noreferrer">' . ($bg ? 'Техническа поддръжка' : 'Technical support') . '</a>';
        if ($links !== '') $header = str_replace('</details></aside>', '</details><div class="probg-brand-links">' . $links . '</div></aside>', $header);
        $templates['header'] = $header;
        return $templates;
    }
}
