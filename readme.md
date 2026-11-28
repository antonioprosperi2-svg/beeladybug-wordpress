# BeeLadybug for WordPress 🐞
![BEELADYBUG](promo-1400x560-dark.png)
[![License: GPL v2](https://img.shields.io/badge/license-GPLv2%20or%20later-blue)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b?logo=wordpress)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)](https://www.php.net)
[![GitHub release](https://img.shields.io/github/v/release/antonioprosperi2-svg/beeladybug-wordpress)](https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases)
[![Chrome Web Store](https://img.shields.io/badge/Chrome-Web%20Store-4285f4?logo=googlechrome&logoColor=white)](https://chromewebstore.google.com/detail/beeladybug/hoeblomajmbdbgkklcggiiolhigfkpak)
[![Firefox Add-ons](https://img.shields.io/amo/v/beeladybug-inspector?label=Firefox%20Add-ons&logo=firefox-browser)](https://addons.mozilla.org/it/firefox/addon/beeladybug-inspector/)

Inspect DOM layout and CSS issues on your own WordPress site, right from the admin bar. Overflow, blocked clicks, `!important` conflicts, stacking contexts. Export a full HTML report.

Same inspector as the BeeLadybug browser extension, packaged as a WordPress plugin. No extension needed.

## Features

- **BeeLadybug** button in the admin bar on the public site
- Opens and closes without reloading the page
- Visible only to administrators (`manage_options`). Visitors never load the scripts
- Live FPS, DOM nodes, mutations and pointer info
- Finds layout issues: overflow, blocked clicks, `!important` conflicts, stacking contexts
- Exports a full HTML report to your Downloads folder
- No external requests, no tracking, no data stored on your server

## Installation

1. Download the zip from [Releases](https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases).
2. In WordPress go to **Plugins → Add New → Upload Plugin**.
3. Choose the zip, click **Install Now**, then **Activate**.
4. Open your public site while logged in as an administrator and click **BeeLadybug** in the admin bar.

## Keyboard shortcuts

| Key | Action |
|-----|--------|
| F2 | Show or hide the overlay |
| F3 | Slow motion (simulated clock 0.25x) |
| F4 | Freeze the simulated clock |
| F6 | Turn the CSS hunt on or off |
| F8 | Export the HTML report |

## Files

```
beeladybug-wordpress/
├── beeladybug.php        Plugin bootstrap and admin bar button
├── readme.txt            WordPress.org readme
├── LICENSE               GPLv2
└── assets/
    ├── content.js        Inspector bundle
    ├── entity-bridge.js  Page bridge
    └── icons/
```

## Source code

`assets/content.js` is a built bundle. The human-readable source is in [BeeLadybug-universal](https://github.com/antonioprosperi2-svg/BeeLadybug-universal).

## Also available as a browser extension

- [Chrome Web Store](https://chromewebstore.google.com/detail/beeladybug/hoeblomajmbdbgkklcggiiolhigfkpak)
- [Firefox Add-ons](https://addons.mozilla.org/it/firefox/addon/beeladybug-inspector/)
- Microsoft Edge Add-ons: in review

## License

[GPLv2 or later](LICENSE).

Made by [Antonio Prosperi](https://beeenginejs.com), factory worker by day, developer by night. 🐝