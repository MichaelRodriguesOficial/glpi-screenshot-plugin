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
use Config;
use Html;
use Session;

class Screenshot extends CommonGLPI
{
    public static function getScreenshotFormats(): array
    {
        return [
            'image/png'    => 'PNG',
            'image/jpeg'   => 'JPEG',
        ];
    }

    /**
     * @return array<string, string>
     */
    public static function getScreenRecordingFormats(): array
    {
        return [
            'video/webm'   => 'WEBm',
            //'video/mp4'    => 'MP4',
        ];
    }

    public static function getExtensionForMime(string $mime): ?string
    {
        $mappings = [
            'image/png'    => 'png',
            'image/jpeg'   => 'jpg',
            'video/webm'   => 'webm',
            //'video/mp4'    => 'mp4',
        ];
        return $mappings[$mime] ?? null;
    }

    /**
     * Decode a "data:<mime>;base64,<payload>" URI (as produced by canvas.toDataURL())
     * into its raw binary content.
     *
     * NB: PHP's own "data://" stream wrapper requires a double slash and will NOT
     * accept the standard single-colon data URI format produced by browsers, so we
     * must not pass this string directly to file_get_contents()/exif_imagetype()/
     * finfo_file(): those expect a real file path or a supported stream, not a data URI.
     *
     * @return array{mime: string, data: string}|null
     */
    public static function decodeDataUri(string $data_uri): ?array
    {
        if (!preg_match('/^data:([a-zA-Z0-9\/.+-]+);base64,(.+)$/s', $data_uri, $matches)) {
            return null;
        }
        $binary = base64_decode($matches[2], true);
        if ($binary === false || $binary === '') {
            return null;
        }
        return [
            'mime' => $matches[1],
            'data' => $binary,
        ];
    }

    public static function isValidScreenshot(string $file): bool
    {
        $decoded = self::decodeDataUri($file);
        if ($decoded === null) {
            return false;
        }

        $config = Config::getConfigurationValues('plugin:screenshot');
        $screenshot_format = $config['screenshot_format'] ?? 'image/png';

        // Security check: make sure the decoded binary payload is really an image
        // of the configured type. We validate the in-memory bytes directly, we
        // never had (and don't need) a real file on disk at this point.
        $exif_types = [
            'image/jpeg' => IMAGETYPE_JPEG,
            'image/png'  => IMAGETYPE_PNG,
            'image/webp' => IMAGETYPE_WEBP,
        ];
        if (!isset($exif_types[$screenshot_format])) {
            return false;
        }

        $image_info = @getimagesizefromstring($decoded['data']);
        if ($image_info === false || ($image_info[2] ?? null) !== $exif_types[$screenshot_format]) {
            return false;
        }

        // Double-check the declared mime of the payload matches what's configured
        $fileinfo = finfo_open(FILEINFO_MIME_TYPE);
        if (finfo_buffer($fileinfo, $decoded['data']) !== $screenshot_format) {
            return false;
        }

        return true;
    }

    public static function isValidScreenRecording(string $file_path): bool
    {
        $fileinfo = finfo_open(FILEINFO_MIME_TYPE);
        return finfo_file($fileinfo, $file_path) === 'video/webm';
    }

    /**
     * @param array{rand: string, item: CommonITILObject} $params
     * @return false|void
     */
    public static function timelineActions(array $params)
    {
        $rand   = $params['rand'];
        $itilitem = $params['item'];

        $fup = new \ITILFollowup();
        $fup->getEmpty();
        $fup->fields['itemtype'] = $itilitem::getType();
        $fup->fields['items_id'] = $itilitem->getID();
        $canadd_fup = $fup->can(-1, CREATE, $tmp) &&
            !in_array($itilitem->fields["status"], array_merge($itilitem::getSolvedStatusArray(), $itilitem::getClosedStatusArray()), true);
        $canadd_document = $canadd_fup || ($itilitem->canAddItem('Document') &&
            !in_array($itilitem->fields["status"], array_merge($itilitem::getSolvedStatusArray(), $itilitem::getClosedStatusArray()), true));

        if (!$canadd_document) {
            return false;
        }

        $edit_panel = "#viewitem".$itilitem->fields['id'].$rand;

        echo "<li id='attach_screenshot_timeline' data-editpanel='$edit_panel' data-itemtype='{$itilitem::getType()}' data-items_id='{$itilitem->getID()}'>
              <button type='button' class='btn btn-sm btn-ghost-secondary'>
                 <i class='fas fa-camera'></i> " . __("Screenshot", 'screenshot') . "
              </button>
           </li>";
        if (Session::haveRight('plugin_screenshot_recording', CREATE)) {
            echo "<li id='attach_screenrecording_timeline' data-editpanel='$edit_panel' data-itemtype='{$itilitem::getType()}' data-items_id='{$itilitem->getID()}'>
               <button type='button' class='btn btn-sm btn-ghost-secondary'>
                  <i class='fas fa-video'></i> " . __("Screen Recording", 'screenshot') . "
               </button>
            </li>";
        }
        echo Html::scriptBlock('if (window.GLPIMediaCapture && typeof window.GLPIMediaCapture.evalTimelineAction === "function") { window.GLPIMediaCapture.evalTimelineAction(); }');
    }
}
