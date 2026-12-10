<?php
/**
 * Extend native admin templates without duplicating their shortcodes.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
if (!defined('e107_INIT')) {
    exit;
}

// Direct include avoids recursive getCoreTemplate('admin') resolution.
require e_CORE . 'templates/admin_template.php';
require_once dirname(__DIR__) . '/components/layout.php';

$probgNavLabel = defined('LAN_NAVIGATION') ? LAN_NAVIGATION
    : ((defined('e_LANGUAGE') && e_LANGUAGE === 'Bulgarian') ? 'Навигация' : 'Navigation');
$probgAllowSidebar = !(defined('e_IFRAME') && e_IFRAME)
    && !(defined('e_PAGE') && e_PAGE === 'menus.php');

$ADMIN_TEMPLATE = ProbgAdminLayout::decorate($ADMIN_TEMPLATE, $probgNavLabel, $probgAllowSidebar,
    (defined('e_LANGUAGE') && e_LANGUAGE === 'Bulgarian') ? 'Към основното съдържание' : 'Skip to content');
unset($probgNavLabel, $probgAllowSidebar);

// The native modal is outside the admin content wrapper; give it its own scope.
if (isset($ADMIN_TEMPLATE['modal']) && is_string($ADMIN_TEMPLATE['modal'])) {
    $ADMIN_TEMPLATE['modal'] = str_replace(
        'id="uiModal" class="modal fade"',
        'id="uiModal" class="modal fade probg-admin-modal"',
        $ADMIN_TEMPLATE['modal']
    );
}

// Mark normal dashboard views only; never change the customization form.
require_once dirname(__DIR__) . '/components/dashboard.php';
$ADMIN_TEMPLATE = ProbgAdminDashboard::decorate(
    $ADMIN_TEMPLATE,
    defined('e_PAGE') ? e_PAGE : '',
    $_GET['mode'] ?? '',
    defined('ADMIN') && ADMIN,
    defined('e_IFRAME') && e_IFRAME
);

// The selector stays visible even when the global navigation is collapsed.
require_once dirname(__DIR__) . '/components/color-scheme.php';
if (!(defined('e_IFRAME') && e_IFRAME)) {
    $ADMIN_TEMPLATE = ProbgAdminColorScheme::decorate(
        $ADMIN_TEMPLATE,
        defined('e_LANGUAGE') && e_LANGUAGE === 'Bulgarian'
    );
}

// Decorate only authenticated, supported layouts after the scheme selector.
require_once dirname(__DIR__) . '/components/branding.php';
if (defined('ADMIN') && ADMIN && !(defined('e_IFRAME') && e_IFRAME)) {
    $ADMIN_TEMPLATE = ProbgAdminBranding::decorate(
        $ADMIN_TEMPLATE, ProbgAdminBranding::read(), e_THEME_ABS . 'probg_admin/',
        ProbgAdminBranding::canManage(ADMIN, getperms('0'), (bool) e107::getUser()->getSessionDataAs()),
        defined('e_LANGUAGE') && e_LANGUAGE === 'Bulgarian'
    );
}
