<?php

/*
 -------------------------------------------------------------------------
 Screenshot
 Copyright (C) 2020-2021 by Curtis Conard
 https://github.com/cconard96/glpi-screenshot-plugin
 -------------------------------------------------------------------------
 LICENSE
 This file is part of Screenshot.
 Screenshot is free software; you can redistribute it and/or modify
 it under the terms of the GNU General Public License as published by
 the Free Software Foundation; either version 2 of the License, or
 (at your option) any later version.
 Screenshot is distributed in the hope that it will be useful,
 but WITHOUT ANY WARRANTY; without even the implied warranty of
 MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 GNU General Public License for more details.
 You should have received a copy of the GNU General Public License
 along with Screenshot. If not, see <http://www.gnu.org/licenses/>.
 --------------------------------------------------------------------------
 */

define('PLUGIN_SCREENSHOT_VERSION', '4.0.0');
define('PLUGIN_SCREENSHOT_MIN_GLPI', '12.0.0');
define('PLUGIN_SCREENSHOT_MAX_GLPI', '12.0.99');
define('PLUGIN_SCREENSHOT_MIN_PHP', '8.3');

use GlpiPlugin\Screenshot\Config;
use GlpiPlugin\Screenshot\Profile;
use GlpiPlugin\Screenshot\Screenshot;
use Glpi\Plugin\Hooks;

function plugin_init_screenshot()
{
    global $PLUGIN_HOOKS;

    // NB: GLPI 12 removed the `csrf_compliant` hook. CSRF protection is now done
    // by the core through the browser-native `Sec-Fetch-Site`/`Origin` headers,
    // so plugins no longer declare anything nor send CSRF tokens.

    if (Plugin::isPluginActive('screenshot')) {
        // Register Config tab on Config
        Plugin::registerClass(Config::class, ['addtabon' => 'Config']);
        // Register Profile tab on Profile
        Plugin::registerClass(Profile::class, ['addtabon' => 'Profile']);
        // Register timeline actions for screenshot and screen recording buttons
        $PLUGIN_HOOKS[Hooks::TIMELINE_ACTIONS]['screenshot'] = [Screenshot::class, 'timelineActions'];
        // Add JavaScript for capture functionality
        // Path is relative to the plugin's `public/` directory: GLPI serves it at
        // /plugins/screenshot/js/screenshot.js (URLs containing `/public` are deprecated).
        $PLUGIN_HOOKS[Hooks::ADD_JAVASCRIPT]['screenshot'] = 'js/screenshot.js';
    }
}

function plugin_version_screenshot()
{
    return [
        'name'         => __('Screenshot', 'screenshot'),
        'version'      => PLUGIN_SCREENSHOT_VERSION,
        'author'       => 'Michael Rodrigues (fork of the original by Curtis Conard)',
        'license'      => 'GPLv2+',
        'homepage'     => 'https://github.com/MichaelRodriguesOficial/glpi-screenshot-plugin',
        'requirements' => [
            'glpi'   => [
                'min' => PLUGIN_SCREENSHOT_MIN_GLPI,
                'max' => PLUGIN_SCREENSHOT_MAX_GLPI,
            ],
            'php'    => [
                'min' => PLUGIN_SCREENSHOT_MIN_PHP,
            ],
        ]
    ];
}

function plugin_screenshot_check_prerequisites()
{
    // GLPI and PHP version requirements are declared in plugin_version_screenshot()
    // and checked by GLPI itself.
    return true;
}

function plugin_screenshot_check_config()
{
    return true;
}