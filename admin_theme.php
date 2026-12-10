<?php
/**
 * ProBG Admin Theme.
 * Administrative render modes based on the e107 Bootstrap 3 admin renderer.
 * Original copyright (C) 2008-2017 e107 Inc (e107.org).
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
if (!defined('e107_INIT')) {
    exit;
}

require_once __DIR__ . '/components/dashboard.php';
require_once __DIR__ . '/components/branding.php';

if (!defined('SEP')) {
    define('SEP', " <span class='fa fa-angle-double-right e-breadcrumb'></span> ");
}

// Preserve the standard e107 admin component and icon styles. Use the actual
// installed theme URL, not a path relative to the selected ProBG theme.
e107::css('url', e_THEME_ABS . 'bootstrap3/admin_style.css');
// Load the local script in the admin header; it never depends on the public theme.
e107::js('url', e_THEME_ABS . 'probg_admin/assets/js/color-scheme.js', null, 2);
$no_core_css = true;

class probg_admin_admintheme implements e_theme_render
{
    public function init()
    {
        // Native e107 owns authorization, navigation and form initialization.
        if (defined('ADMIN') && ADMIN) {
            e107::css('inline', ProbgAdminBranding::css(ProbgAdminBranding::read()));
        }
    }

    public function tablestyle($caption, $text, $mode = '', $data = array())
    {
        $style = isset($data['setStyle']) ? $data['setStyle'] : 'admin_content';
        $id = isset($data['uniqueId']) ? (string) $data['uniqueId'] : '';
        $idAttribute = $id !== '' ? ' id="' . htmlspecialchars($id, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '"' : '';

        $dashboardClass = ProbgAdminDashboard::panelClass($mode, $id);

        // e107 passes already-rendered, trusted caption and body HTML.
        // Never re-encode native form markup or mutate permission checks.
        if ($mode === 'core-infopanel_latest' || $mode === 'core-infopanel_status') {
            echo '<div class="well probg-admin-panel' . $dashboardClass . '"><div class="nav-header">' . $caption . '</div>' . $text . '</div>';
            return;
        }

        if (defined('e_IFRAME') && e_IFRAME) {
            echo '<div class="block probg-admin-iframe probg-admin-container"><div class="block-text">' . $text . '</div></div>';
            return;
        }

        if ($mode === 'personalize') {
            $style = 'admin_menu';
        }
        if (trim((string) $caption) === '') {
            $style = 'no_caption';
        }
        if ($id === 'e-latest-list' || $id === 'e-status-list') {
            $style = 'lists';
        }

        $heading = '<div class="panel-heading"><h3 class="panel-title">' . $caption . '</h3></div>';
        switch ($style) {
            case 'admin_menu':
                echo '<div class="admin-menu admin-ui-nav-menu panel panel-default probg-admin-panel' . $dashboardClass . '">' . $heading . $text . '</div>';
                return;
            case 'lists':
                echo '<div class="panel panel-default probg-admin-panel' . $dashboardClass . '"' . $idAttribute . '>' . $heading . $text . '</div>';
                return;
            case 'warning':
            case 'flexpanel':
            case 'core-infopanel':
            case 'site_info':
                $panelClass = $style === 'warning' ? 'panel-warning' : 'panel-default';
                echo '<div class="panel ' . $panelClass . ' probg-admin-panel' . $dashboardClass . '"' . $idAttribute . '>' . $heading . '<div class="panel-body">' . $text . '</div></div>';
                return;
            case 'no_caption':
                echo '<div class="block probg-admin-panel' . $dashboardClass . '"><div class="block-text">' . $text . '</div></div>';
                return;
            default:
                echo '<div class="block probg-admin-panel' . $dashboardClass . '"><h4 class="caption">' . $caption . '</h4><div class="block-text">' . $text . '</div></div>';
        }
    }
}

$HEADER = '';
$FOOTER = '';
