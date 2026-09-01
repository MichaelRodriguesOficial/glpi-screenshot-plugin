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
use Glpi\Exception\Http\MethodNotAllowedHttpException;

// NB: as of GLPI 11.0, GLPI's bootstrap is done automatically before this
// legacy script runs; include('../../../inc/includes.php') is no longer
// necessary (and its relative path would be wrong now that this file lives
// under public/ajax/ rather than ajax/ directly).

$plugin = new Plugin();
if (!$plugin->isActivated('screenshot')) {
   Html::displayNotFoundError();
}

Html::header_nocache();

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
   throw new MethodNotAllowedHttpException();
}

$config = Config::getConfig(true);
header("Content-Type: application/json; charset=UTF-8", true);
echo json_encode($config, JSON_FORCE_OBJECT | JSON_UNESCAPED_SLASHES);