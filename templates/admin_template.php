<?php
/**
 * Preserve all core admin template keys and decorate the header/footer.
 * SPDX-License-Identifier: GPL-3.0-or-later
 */
if (!defined('e107_INIT')) {
    exit;
}

// Direct include avoids recursive getCoreTemplate('admin') resolution.
require e_CORE . 'templates/admin_template.php';

if (isset($ADMIN_TEMPLATE['header']) && is_string($ADMIN_TEMPLATE['header'])) {
    $ADMIN_TEMPLATE['header'] = str_replace(
        array('class="navbar navbar-default navbar-fixed-top"', 'class="admin-container container-fluid'),
        array('class="navbar navbar-default navbar-fixed-top probg-admin-navbar"', 'class="admin-container container-fluid probg-admin-container'),
        $ADMIN_TEMPLATE['header']
    );
}
if (isset($ADMIN_TEMPLATE['footer']) && is_string($ADMIN_TEMPLATE['footer'])) {
    $ADMIN_TEMPLATE['footer'] = str_replace('class="admin-build"', 'class="admin-build probg-admin-build"', $ADMIN_TEMPLATE['footer']);
}
