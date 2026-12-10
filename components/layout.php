<?php
/**
 * Admin layout composition; preserves upstream navigation and permission logic.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
if (!defined('e107_INIT')) {
    exit;
}

final class ProbgAdminLayout
{
    public static function decorate(array $templates, $label, $allowSidebar = true, $skipLabel = 'Skip to content')
    {
        if (!isset($templates['header'], $templates['footer'])
            || !is_string($templates['header']) || !is_string($templates['footer'])) {
            return $templates;
        }

        if (strpos($templates['header'], 'probg-admin-navbar') !== false) return $templates;

        $header = str_replace(
            array('class="navbar navbar-default navbar-fixed-top"', 'class="admin-container container-fluid'),
            array('class="navbar navbar-default navbar-fixed-top probg-admin-navbar"', 'class="admin-container container-fluid probg-admin-container'),
            $templates['header']
        );
        $footer = str_replace('class="admin-build"', 'class="admin-build probg-admin-build"', $templates['footer']);

        $navigation = '{ADMIN_NAVIGATION=no-main}';
        $container = '<div class="admin-container container-fluid probg-admin-container';
        // Never discard navigation on an unfamiliar upstream template.
        // Keep the native menu-manager and iframe layouts intact.
        if ($allowSidebar && substr_count($header, $navigation) === 1
            && substr_count($header, $container) === 1
            && strpos($header, 'probg-admin-navbar') !== false
            && strpos($footer, 'probg-admin-build') !== false) {
            $label = htmlspecialchars((string) $label, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
            $sidebar = '<div class="probg-admin-shell">'
                . '<aside class="probg-admin-sidebar hidden-print">'
                . '<details class="probg-admin-sidebar-menu" open>'
                . '<summary>' . $label . '</summary>'
                . '<nav aria-label="' . $label . '">' . $navigation . '</nav>'
                . '</details></aside>';

            // Only enable responsive header changes after successful menu relocation.
            $header = str_replace('probg-admin-navbar"', 'probg-admin-navbar probg-admin-mobile-ready"', $header);
            $header = str_replace($navigation, '', $header);
            $header = str_replace($container, $sidebar . $container, $header);
            $footer .= '</div><!-- /.probg-admin-shell -->';
            // Add a keyboard bypass only when the native main-content target is unique.
            $target = '<div class="admin-main-content';
            if (substr_count($header, $target) === 1 && strpos($header, 'id="probg-admin-main"') === false) {
                $header = str_replace($target, '<div id="probg-admin-main" tabindex="-1" role="main" class="admin-main-content', $header);
                $header = '<a class="probg-admin-skip" href="#probg-admin-main">' . htmlspecialchars((string) $skipLabel, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</a>' . $header;
            }
        }

        $templates['header'] = $header;
        $templates['footer'] = $footer;
        return $templates;
    }
}
