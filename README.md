# Screenshot Plugin for GLPI

Take a screenshot or screen recording directly from GLPI and attach it to a ticket, change or problem. Only works from the timeline for now.

This plugin should work on any modern desktop browser, but it won't work on mobile browsers.

Additionally, browsers only expose this feature when it is being used over HTTPS (or running over localhost). If your GLPI server doesn't use HTTPS yet, this plugin will not work.

> **This fork only supports GLPI 12.0.x.** It is not compatible with GLPI 9.5.x, 10.0.x or 11.0.x. For GLPI 11, use release `3.0.0` of this fork; for older versions, use the original plugin (linked below).

![Preview](https://raw.githubusercontent.com/MichaelRodriguesOficial/glpi-screenshot-plugin/master/Screenshot%20Plugin%20Preview.gif)

## About this fork

This is a fork of the original [Screenshot Plugin for GLPI](https://github.com/cconard96/glpi-screenshot-plugin) by **Curtis Conard**, updated and maintained by:

- **Michael Rodrigues** — [github.com/MichaelRodriguesOficial](https://github.com/MichaelRodriguesOficial)

Repository: [github.com/MichaelRodriguesOficial/glpi-screenshot-plugin](https://github.com/MichaelRodriguesOficial/glpi-screenshot-plugin)

All credit for the original plugin design and implementation goes to Curtis Conard. This fork carries the GLPI 11 and GLPI 12 compatibility work (bootstrap and `/public` directory conventions, HTTP exception handling, the GLPI 12 header-based CSRF protection and native property types, asset versioning) plus several bug fixes on top of the original codebase. See [CHANGELOG.md](CHANGELOG.md) for details.

## Installation

### Requirements
- **GLPI 12.0.x only**
- PHP 8.3+ (the minimum required by GLPI 12)
- HTTPS (or localhost) — required by the browser API `getDisplayMedia`

### Steps
1. Place the plugin folder (named `screenshot`) inside your GLPI `plugins/` (or `marketplace/`) directory
2. Run `composer install --no-dev` inside the plugin directory (for PSR-4 autoloading)
3. Go to **Setup > Plugins > Screenshot** and install/activate

### Upgrading from the GLPI 11 version (3.x)
1. Upgrade GLPI itself to 12.0 first. GLPI suspends plugins after a major upgrade.
2. Replace the whole `screenshot` folder with this version and run `composer install --no-dev` again.
3. In **Setup > Plugins**, update/activate the plugin. To refresh the author and version shown on the plugin card, uninstall and install it again (GLPI only rewrites that information on install).
4. Clear your browser cache (or test in a private window) so the new JavaScript is loaded.

---

## Configuration

After activation:
1. Go to **Setup > General > Screenshot** to set the default screenshot format (PNG or JPEG)
2. Go to **Administration > Profiles > [Your Profile] > Screenshot** to grant the "Screen recordings" right to users who need it

---

## How to Use

1. Open a ticket, change, or problem
2. In the timeline, click **Screenshot** or **Screen Recording**
3. Select the screen/window to capture
4. For recordings: click **Start recording**, then **Stop recording**
5. Click **Upload** to attach the capture to the ticket. The page reloads and the capture appears in the timeline.

---

## Locale Support
- Locale files (`.po`/`.mo`) live under `locales/`. GLPI loads them automatically for both PHP and JavaScript strings.
- Available languages: en_GB, en_US, es_AR, es_ES, fr_FR, it_IT, ja_JP, pt_BR, pt_PT, ru_RU, tr_TR.
- To request new languages or report a translation problem, open an issue on this fork's repository.

---

## Version Support

| Plugin Version | GLPI Versions | Status |
|----------------|---------------|--------|
| 1.x | 9.5.x | EOL (original project only) |
| 2.x | 10.0.x | EOL (original project only) |
| 3.x | 11.0.x | No longer maintained in this fork |
| **4.x** | **12.0.x** | **Active — this fork** |

Only GLPI 12.0.x is supported. Only the latest minor version of the plugin is supported.

---

## Credits

- Original author: **Curtis Conard** — [github.com/cconard96/glpi-screenshot-plugin](https://github.com/cconard96/glpi-screenshot-plugin)
- Fork maintained by: **Michael Rodrigues** — [github.com/MichaelRodriguesOficial](https://github.com/MichaelRodriguesOficial)

## License
GPLv2+
