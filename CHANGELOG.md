# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/).

> This is a fork of the [original plugin](https://github.com/cconard96/glpi-screenshot-plugin) by Curtis Conard, maintained by [Michael Rodrigues](https://github.com/MichaelRodriguesOficial).

## [4.0.0] - 2026-11-27

### Changed
- **GLPI 12 compatibility**: the plugin now targets GLPI 12.0.x exclusively (GLPI 11 users should stay on 3.0.0).
- Minimum PHP version raised to 8.3, the minimum required by GLPI 12 (`composer.json` and the plugin requirements).
- JavaScript is now registered as `js/screenshot.js` and served at `/plugins/screenshot/js/screenshot.js`; plugin URLs containing `/public` are deprecated in GLPI 12.
- Timeline buttons use Tabler icons (`ti ti-camera`, `ti ti-video`), like the rest of the GLPI 12 interface.
- `ajax/config.php` now only returns the screenshot format instead of every value stored for the plugin.

### Fixed
- **Fatal error on GLPI 12**: `GlpiPlugin\Screenshot\Profile::$rightname` is now declared as `string`, matching the native type GLPI 12 added to `CommonGLPI::$rightname`.
- `Html::displayNotFoundError()` (removed in GLPI 12) replaced with `Glpi\Exception\Http\NotFoundHttpException`.
- Error paths threw `ForbiddenHttpException` and `MethodNotAllowedHttpException`, which do not exist in GLPI; they now use `AccessDeniedHttpException` and `HttpException(405)`.
- Saving the settings form stored `update` and `config_class` as plugin configuration values. A `Config::configUpdate()` whitelist now keeps only a valid `screenshot_format`.
- Settings form markup fixed (missing table row, untranslated "Screenshot Format" label).

### Removed
- `csrf_compliant` hook declaration: GLPI 12 removed token-based CSRF and now validates the browser `Sec-Fetch-Site`/`Origin` headers, so plugins declare nothing.
- Manual GLPI version check in `plugin_screenshot_check_prerequisites()`; GLPI checks the declared requirements itself.

## [3.0.0] GLPI 11 fork fixes - 2026-09-01

### Fixed
- **Screenshot upload was completely broken**: the base64 `data:image/png;base64,...`
  string produced by `canvas.toDataURL()` was passed straight to `file_get_contents()`
  and to `exif_imagetype()`/`finfo_file()`, all of which expect a real file path (PHP's
  `data://` stream wrapper needs a double slash and different syntax and does not accept
  browser-style data URIs). This meant validation always failed silently and, even when
  it didn't, the saved file only ever contained the literal data-URI text instead of the
  actual image bytes. Added `Screenshot::decodeDataUri()` and rewrote
  `Screenshot::isValidScreenshot()` and `ajax/screenshot.php` to decode the base64 payload
  in PHP and validate the resulting bytes with `getimagesizefromstring()`/`finfo_buffer()`.
- **JavaScript was calling the wrong plugin URL**: `screenshot.js` hardcoded
  `/marketplace/screenshot/...` for its AJAX calls. GLPI serves plugin `ajax/`/`front/`
  scripts at `/plugins/<key>/...` regardless of whether the plugin folder lives under
  `plugins/` or `marketplace/` on disk; the `/marketplace/...` alias is legacy/deprecated.
  Fixed to `/plugins/screenshot/...`.
- **Missing authorization check on upload**: `ajax/screenshot.php` accepted any
  `itemtype`/`items_id` posted to it without checking that the current user is actually
  allowed to attach a document to that specific item, letting any authenticated user
  attach a screenshot/recording to *any* ticket, change or problem. Added a check that
  the target item exists and that the user can add a `Document` to it.
- Removed the `\Profile::$helpdesk_rights[] = 'plugin_screenshot_recording';` registration
  in `setup.php`. The plugin already exposes a dedicated "Screenshot" tab on `Profile`
  (for both central and self-service profiles) where this right can be granted; pushing
  it into GLPI's built-in Helpdesk rights block as well tried to render it with metadata
  that block doesn't have for custom rights, producing a broken/inconsistent entry there.

## [3.0.0] - 2024-08-31

### Changed
- **GLPI 11 compatibility**: Plugin now targets GLPI 11.0.x exclusively.
- **PSR-4 autoloading**: All PHP classes migrated to `src/` directory with `GlpiPlugin\Screenshot` namespace.
- **Composer required**: `composer install --no-dev` is now required for autoloading.
- **Capture UI restored**: Plugin adds screenshot/screen recording buttons to ticket timelines via `timeline_actions` hook.
- **JS capture logic**: Reimplemented client-side capture using `getDisplayMedia`/`MediaRecorder` APIs.

### Added
- **CSRF compliance**: Plugin is marked as CSRF compliant.
- **Config tab**: Dedicated Screenshot tab under Setup > General for screenshot format settings.
- **Profile rights tab**: Dedicated Screenshot tab under Administration > Profiles for screen recording permissions.

### Removed
- **Legacy `inc/` classes**: Old `PluginScreenshot*` classes removed in favor of PSR-4 namespaced classes.

### Fixed
- Screenshot format constant aligned from `image/jpg` to `image/jpeg` to match PHP exif constants.
- Restored timeline hook registrations that were accidentally removed in previous migration attempt.

## [2.0.5] - 2022-08-11
### Added
- Portuguese (Brazil) locale

## [2.0.4] - 2022-03-02
### Fixed
- Compatibility with GLPI 10.0.4

## [2.0.3] - 2022-01-10
### Added
- Japanese locale

## [2.0.2] - 2021-11-15
### Changed
- Updated codebase to GLPI 10 compatibility

## [2.0.1] - 2021-09-22
### Fixed
- Screen recording upload for GLPI 10.0.3+

## [2.0.0] - 2021-09-03
### Added
- Screen recording feature
- GLPI 10 compatibility

## [1.1.7] - 2021-03-15
### Fixed
- Compatibility with GLPI 9.5.5

## [1.1.6] - 2021-02-02
### Changed
- Minimum GLPI version to 9.5.0
- Minimum PHP version to 7.3

## [1.1.5] - 2021-01-19
### Fixed
- CSS styling for screenshot button

## [1.1.4] - 2021-01-04
### Fixed
- Compatibility with GLPI 9.5.3

## [1.1.3] - 2020-10-29
### Fixed
- Screenshot format dropdown not saving value

## [1.1.2] - 2020-10-26
### Added
- Italian locale
- Turkish locale

## [1.1.1] - 2020-09-22
### Fixed
- Screenshot upload failure when file size is zero

## [1.1.0] - 2020-09-08
### Added
- Screenshot format configuration (PNG or JPEG)
- Screen recording support with profile rights
- French locale
- Spanish locale
- Russian locale
- Portuguese locale

## [1.0.0] - 2020-08-31
### Added
- Initial release
