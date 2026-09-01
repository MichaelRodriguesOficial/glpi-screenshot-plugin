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
use GlpiPlugin\Screenshot\Screenshot;
use Glpi\Exception\Http\BadRequestHttpException;
use Glpi\Exception\Http\ForbiddenHttpException;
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

Session::checkLoginUser();

// NB: as of GLPI 11.0, calling http_response_code() directly in a legacy
// script can produce inconsistent results (see the GLPI 11.0 upgrade guide,
// "Handling of response codes and early script exit"). We throw GLPI's own
// HTTP exceptions instead, which the framework turns into a proper response
// even after other work (like adding the document) already happened.
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
   throw new MethodNotAllowedHttpException();
}
if (
   !isset($_POST['itemtype'], $_POST['items_id'], $_POST['format'])
   || (!isset($_POST['img']) && !isset($_FILES['blob']))
) {
   throw new BadRequestHttpException('Missing required data');
}

// Make sure the target itemtype is a real, known GLPI item and that the current
// user is actually allowed to attach a document to it. Without this check, any
// authenticated user could attach a screenshot/recording to any ticket, change
// or problem in the instance simply by posting a different items_id.
$itemtype = $_POST['itemtype'];
$items_id = (int) $_POST['items_id'];
if (!is_a($itemtype, CommonDBTM::class, true)) {
   throw new BadRequestHttpException('Invalid itemtype');
}
$target_item = new $itemtype();
if (
   !$target_item->getFromDB($items_id)
   || !(method_exists($target_item, 'canAddItem') ? $target_item->canAddItem(Document::class) : $target_item->can($items_id, UPDATE))
) {
   throw new ForbiddenHttpException();
}

$config = Config::getConfig(true);
$format = $_POST['format'] ?? '';

if (isset($_POST['img'])) {
   // Handle screenshot upload
   if ($format !== ($config['screenshot_format'] ?? 'image/png')) {
      throw new BadRequestHttpException('Unexpected screenshot format');
   }
   if (Screenshot::isValidScreenshot($_POST['img']) === false) {
      Session::addMessageAfterRedirect('Unauthorized screenshot format', false, ERROR);
      throw new ForbiddenHttpException();
   }

   // Name format: Screenshot + Timestamp + random 5 character hex + extension
   $filename_timestamp = str_replace(':', '-', $_SESSION['glpi_currenttime']);
   $ext = Screenshot::getExtensionForMime($format);
   $file_name = 'Screenshot ' . $filename_timestamp . ' ' . sprintf('%05X', random_int(0, 1048575)) . '.' . $ext;
   if (!Document::isValidDoc($file_name)) {
      Session::addMessageAfterRedirect('Unauthorized file type', false, ERROR);
      throw new ForbiddenHttpException();
   }
   // $_POST['img'] is a "data:image/png;base64,...." URI produced by canvas.toDataURL().
   // This is NOT something file_get_contents() can read directly (PHP's data:// stream
   // wrapper requires a double slash and a different syntax), so decode the base64
   // payload ourselves.
   $decoded = Screenshot::decodeDataUri($_POST['img']);
   if ($decoded === null) {
      Session::addMessageAfterRedirect('Invalid screenshot data', false, ERROR);
      throw new BadRequestHttpException('Invalid screenshot data');
   }
   $data = $decoded['data'];
   // Save image to tmp
   if (!is_writable(GLPI_TMP_DIR)) {
      Session::addMessageAfterRedirect('GLPI temp folder is not writable', false, ERROR);
      throw new \RuntimeException('GLPI temp folder is not writable');
   }
   $bytes_written = file_put_contents(GLPI_TMP_DIR . '/' . $file_name, $data);
   if ($bytes_written === false) {
      Session::addMessageAfterRedirect('Screenshot upload failed', false, ERROR);
      throw new \RuntimeException('Screenshot upload failed');
   }

   // Add document and link. Adding the document will cleanup the temp file for us.
   $doc = new Document();
   $doc_id = $doc->add([
      'name'         => $file_name,
      '_filename'    => [$file_name]
   ]);
   $doc_item = new Document_Item();
   $doc_item->add([
      'documents_id' => $doc_id,
      'itemtype'     => $_POST['itemtype'],
      'items_id'     => $_POST['items_id'],
   ]);

   // In case something fails and the temp file remains, remove it
   if (file_exists(GLPI_TMP_DIR . '/' . $file_name)) {
      unlink(GLPI_TMP_DIR . '/' . $file_name);
   }
} elseif (isset($_FILES['blob'])) {
   // Handle screen recording upload
   Session::checkRight('plugin_screenshot_recording', CREATE);

   if ($format !== 'video/webm') {
      throw new BadRequestHttpException('Unexpected recording format');
   }

   if (!Screenshot::isValidScreenRecording($_FILES['blob']['tmp_name'])) {
      Session::addMessageAfterRedirect('Unauthorized screen recording format', false, ERROR);
      throw new ForbiddenHttpException();
   }

   // Name format: Screen Recording + Timestamp + random 5 character hex + extension
   $filename_timestamp = str_replace(':', '-', $_SESSION['glpi_currenttime']);
   $ext = Screenshot::getExtensionForMime($format);
   $file_name = 'Screen Recording ' . $filename_timestamp . ' ' . sprintf('%05X', random_int(0, 1048575)) . '.' . $ext;
   if (!Document::isValidDoc($file_name)) {
      Session::addMessageAfterRedirect('Unauthorized file type', false, ERROR);
      throw new ForbiddenHttpException();
   }

   $data = $_FILES['blob'];

   if ($data['error'] === UPLOAD_ERR_OK) {
      move_uploaded_file($data['tmp_name'], GLPI_TMP_DIR . '/' . $file_name);

      // Add document and link. Adding the document will cleanup the temp file for us.
      $doc = new Document();
      $doc_id = $doc->add([
         'name'         => $file_name,
         '_filename'    => [$file_name]
      ]);
      $doc_item = new Document_Item();
      $doc_item->add([
         'documents_id' => $doc_id,
         'itemtype'     => $_POST['itemtype'],
         'items_id'     => $_POST['items_id'],
      ]);

      // In case something fails and the temp file remains, remove it
      if (file_exists($data['tmp_name'])) {
         unlink($data['tmp_name']);
      }
      if (file_exists(GLPI_TMP_DIR . '/' . $file_name)) {
         unlink(GLPI_TMP_DIR . '/' . $file_name);
      }
   } else {
      throw new \RuntimeException('Upload error: ' . $data['error']);
   }
}
