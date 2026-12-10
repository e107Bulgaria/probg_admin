<?php
/**
 * Dashboard presentation only. e107 supplies all data, permissions and preferences.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
if (!defined('e107_INIT')) {
    exit;
}

final class ProbgAdminDashboard
{
    public static function isHome($page, $mode, $isAdmin, $isIframe)
    {
        return $isAdmin && !$isIframe && $page === 'admin.php'
            && ($mode === '' || $mode === null);
    }

    public static function decorate(array $templates, $page, $mode, $isAdmin, $isIframe)
    {
        if (!self::isHome($page, $mode, $isAdmin, $isIframe)
            || !isset($templates['header']) || !is_string($templates['header'])) {
            return $templates;
        }
        $marker = '<div class="admin-container container-fluid probg-admin-container';
        if (substr_count($templates['header'], $marker) === 1
            && strpos($templates['header'], 'probg-admin-dashboard') === false) {
            $templates['header'] = str_replace($marker, $marker . ' probg-admin-dashboard', $templates['header']);
        }
        return $templates;
    }

    // Only fixed class names; no interpolation of plugin-controlled modes or IDs.
    public static function panelClass($mode, $id)
    {
        if ($mode === 'core-infopanel_mye107') {
            return ' probg-dashboard-shortcuts';
        }
        if ($mode === 'core-infopanel_news') {
            return ' probg-dashboard-news';
        }
        if ($mode === 'core-infopanel_latest' || $id === 'e-latest-list') {
            return ' probg-dashboard-latest';
        }
        if ($mode === 'core-infopanel_status' || $id === 'e-status-list') {
            return ' probg-dashboard-status';
        }
        if ($id === 'e-addon-updates') {
            return ' probg-dashboard-updates';
        }
        return '';
    }
}
