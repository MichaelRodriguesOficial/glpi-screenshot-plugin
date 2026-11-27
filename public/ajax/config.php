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

use GlpiPlugin\Screenshot\Config;
use Glpi\Exception\Http\HttpException;
use Glpi\Exception\Http\NotFoundHttpException;

// NB: GLPI bootstraps itself before running this legacy script (since 11.0), so
// no include of `inc/includes.php` is needed (deprecated in GLPI 12).

if (!Plugin::isPluginActive('screenshot')) {
   // `Html::displayNotFoundError()` was removed in GLPI 12.
   throw new NotFoundHttpException();
}

Html::header_nocache();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
   throw new HttpException(405, 'Method not allowed');
}

$config = Config::getConfig(true);
header("Content-Type: application/json; charset=UTF-8", true);
// Only expose what the browser actually needs.
echo json_encode([
   'screenshot_format' => $config['screenshot_format'] ?? 'image/png',
], JSON_FORCE_OBJECT | JSON_UNESCAPED_SLASHES);