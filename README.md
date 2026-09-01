# Screenshot Plugin for GLPI

Take a screenshot or screen recording directly from GLPI and attach it to a ticket, change or problem. Only works from the timeline for now.

This plugin should work on any modern desktop browser, but it won't work on mobile browsers.

Additionally, browsers only expose this feature when it is being used over HTTPS (or running over localhost). If your GLPI server doesn't use HTTPS yet, this plugin will not work.

> **This fork only supports GLPI 11.x.** It is not compatible with GLPI 9.5.x or 10.0.x — use the original plugin (linked below) for those versions.

![Preview](https://raw.githubusercontent.com/cconard96/glpi-screenshot-plugin/master/Screenshot%20Plugin%20Preview.gif)

## About this fork

This is a fork of the original [Screenshot Plugin for GLPI](https://github.com/cconard96/glpi-screenshot-plugin) by **Curtis Conard**, updated and maintained for **GLPI 11** by:

- **Michael Rodrigues** — [github.com/MichaelRodriguesOficial](https://github.com/MichaelRodriguesOficial)

Repository: [github.com/MichaelRodriguesOficial/glpi-screenshot-plugin](https://github.com/MichaelRodriguesOficial/glpi-screenshot-plugin) *(update this link if your repository is named differently)*

All credit for the original plugin design and implementation goes to Curtis Conard. This fork focuses on GLPI 11 compatibility fixes (bootstrap changes, `/public` directory conventions, HTTP exception handling, asset versioning) and a few bug fixes on top of the original codebase.

## Installation

### Requirements
- **GLPI 11.0.x only**
- PHP 8.2+
- HTTPS (or localhost) — required by browser APIs (`getDisplayMedia`)

### Steps
1. Place the plugin folder (named `screenshot`) inside your GLPI `plugins/` (or `marketplace/`) directory
2. Run `composer install --no-dev` inside the plugin directory (for PSR-4 autoloading)
3. Go to **Setup > Plugins > Screenshot** and install/activate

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
5. Click **Upload** to attach the capture to the ticket

---

## Locale Support
- Locale files (`.po`/`.mo`) live under `locales/`.
- Contribute to existing localizations on [POEditor](https://poeditor.com/join/project?hash=FBDufdxixj) (original project's translation page — reach out if you'd like a dedicated one for this fork).
- To request new languages, please open a GitHub issue on this fork's repository.

---

## Version Support

| Plugin Version | GLPI Versions | Status |
|----------------|---------------|--------|
| 1.x | 9.5.x | EOL (original project only) |
| 2.x | 10.0.x | EOL (original project only) |
| **3.x** | **11.0.x** | **Active — this fork** |

Only GLPI 11.0.x is supported by this fork. Only the latest minor version of the plugin is supported.

---

## Credits

- Original author: **Curtis Conard** — [github.com/cconard96/glpi-screenshot-plugin](https://github.com/cconard96/glpi-screenshot-plugin)
- GLPI 11 fork maintained by: **Michael Rodrigues** — [github.com/MichaelRodriguesOficial](https://github.com/MichaelRodriguesOficial)

## License
GPLv2+
