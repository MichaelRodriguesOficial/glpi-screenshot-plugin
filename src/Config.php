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

namespace GlpiPlugin\Screenshot;

use CommonGLPI;
use Config as GlpiConfig;
use Dropdown;
use Html;
use Session;
use Toolbox;

/**
 * @phpstan-type ConfigFields array{screenshot_format?: string}
 */
class Config extends CommonGLPI
{
    public function getTabNameForItem(CommonGLPI $item, $withtemplate = false)
    {
        if (!$withtemplate && $item->getType() === GlpiConfig::class) {
            return __('Screenshot', 'screenshot');
        }
        return '';
    }

    /**
     * @return false|void
     */
    public function showForm()
    {
        if (!Session::haveRight('config', UPDATE)) {
            return false;
        }
        $config = self::getConfig(true);

        echo "<form name='form' action=\"" . Toolbox::getItemTypeFormURL(GlpiConfig::class) . "\" method='post'>";
        echo "<div class='center' id='tabsbody'>";
        echo "<table class='tab_cadre_fixe'>";
        echo "<thead><tr><th colspan='2'>" . __('Screenshot Settings', 'screenshot') . '</th></tr></thead>';
        echo "<tr class='tab_bg_1'><td>";
        echo "<input type='hidden' name='config_class' value='" . __CLASS__ . "'>";
        echo "<input type='hidden' name='config_context' value='plugin:screenshot'>";
        echo __('Screenshot Format', 'screenshot') . '</td>';
        echo '<td>';
        Dropdown::showFromArray('screenshot_format', Screenshot::getScreenshotFormats(), [
            'value' => $config['screenshot_format'] ?? 'image/png'
        ]);
        echo '</td></tr>';
        echo "<tr class='tab_bg_2'><td colspan='2' class='center'>";
        echo "<button type='submit' name='update' value='1' class='btn btn-primary'>" . _sx('button', 'Save') . '</button>';
        echo '</td></tr>';
        echo '</table>';
        echo '</div>';
        Html::closeForm();
    }

    public static function displayTabContentForItem(CommonGLPI $item, $tabnum = 1, $withtemplate = false)
    {
        if ($item->getType() === GlpiConfig::class) {
            $config = new self();
            $config->showForm();
        }
        return true;
    }

    /**
     * Called by core `Config::prepareInputForUpdate()` when the settings form is saved
     * (because the form posts `config_class`). Only known keys with valid values are
     * kept, so form plumbing (`update`, `config_class`, ...) is never stored as
     * plugin configuration.
     *
     * @param array<string, mixed> $input
     * @return ConfigFields
     */
    public static function configUpdate(array $input): array
    {
        $values = [];
        if (
            isset($input['screenshot_format'])
            && array_key_exists($input['screenshot_format'], Screenshot::getScreenshotFormats())
        ) {
            $values['screenshot_format'] = $input['screenshot_format'];
        }
        return $values;
    }

    /**
     * @param ConfigFields $fields
     * @return ConfigFields
     */
    public static function undiscloseConfigValue(array $fields): array
    {
        return $fields;
    }

    /**
     * @param bool $force_all
     * @return ConfigFields
     */
    public static function getConfig(bool $force_all = false): array
    {
        static $config = null;
        if ($config === null) {
            $config = \Config::getConfigurationValues('plugin:screenshot');
        }
        if (!$force_all) {
            return self::undiscloseConfigValue($config);
        }

        return $config;
    }
}
