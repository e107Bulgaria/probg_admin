<?php
/** SPDX-License-Identifier: GPL-3.0-or-later */
if (!defined('e107_INIT')) {
    exit;
}

final class ProbgAdminColorScheme
{
    public static function decorate(array $templates, $bulgarian)
    {
        $marker = '<aside class="probg-admin-sidebar hidden-print">';
        if (!isset($templates['header']) || !is_string($templates['header'])
            || substr_count($templates['header'], $marker) !== 1
            || strpos($templates['header'], 'data-probg-scheme-select') !== false) {
            return $templates;
        }
        $labels = $bulgarian
            ? array('Цветова схема', 'Системна', 'Светла', 'Тъмна')
            : array('Color scheme', 'System', 'Light', 'Dark');
        $control = '<div class="probg-scheme-control" hidden>'
            . '<label for="probg-scheme-select">' . $labels[0] . '</label>'
            . '<select id="probg-scheme-select" data-probg-scheme-select>'
            . '<option value="system">' . $labels[1] . '</option>'
            . '<option value="light">' . $labels[2] . '</option>'
            . '<option value="dark">' . $labels[3] . '</option>'
            . '</select></div>';
        $templates['header'] = str_replace($marker, $marker . $control, $templates['header']);
        return $templates;
    }
}
