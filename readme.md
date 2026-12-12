# BeeLadybug for WordPress 🐞
![BEELADYBUG](promo-1400x560-dark.png)
[![License: GPL v2](https://img.shields.io/badge/license-GPLv2%20or%20later-blue)](https://www.gnu.org/licenses/gpl-2.0.html)
[![WordPress](https://img.shields.io/badge/WordPress-6.0%2B-21759b?logo=wordpress)](https://wordpress.org)
[![PHP](https://img.shields.io/badge/PHP-7.4%2B-777bb4?logo=php&logoColor=white)](https://www.php.net)
[![GitHub release](https://img.shields.io/github/v/release/antonioprosperi2-svg/beeladybug-wordpress)](https://github.com/antonioprosperi2-svg/beeladybug-wordpress/releases)
[![Chrome Web Store](https://img.shields.io/badge/Chrome-Web%20Store-4285f4?logo=googlechrome&logoColor=white)](https://chromewebstore.google.com/detail/beeladybug/hoeblomajmbdbgkklcggiiolhigfkpak)
[![Firefox Add-ons](https://img.shields.io/amo/v/beeladybug-inspector?label=Firefox%20Add-ons&logo=firefox-browser)](https://addons.mozilla.org/it/firefox/addon/beeladybug-inspector/)
[![Download on itch.io](https://img.shields.io/badge/itch.io-BeeLadybug-fa5c5c?the-badge&logo=itchdotio&logoColor=white)](https://antonioprosperi.itch.io/beeladybug)

🎮 Also on itch.io: download BeeLadybug and see my other projects on [my itch.io page](https://antonioprosperi.itch.io/).

Inspect DOM layout and CSS issues on your own WordPress site, right from the admin bar. Overflow, blocked clicks, `!important` conflicts, stacking contexts, high DOM mutation rates, long tasks and slow resources. Export a full HTML report or print a PDF.

Same inspector as the BeeLadybug browser extension, packaged as a WordPress plugin. No extension needed.

## Description

BeeLadybug is a layout and CSS inspector for your own WordPress site. It works on the public pages, opens from the admin bar, and shows what is wrong on the page you are looking at: content that overflows its container, elements that cover a button or a link and block the click, `!important` rules that fight each other, and stacking contexts.

It also carries two optional watchers. ANT reports elements whose DOM mutation rate stays high in a one second window. SPIDER reports long tasks and slow resources through the browser `PerformanceObserver`. Both are off by default: turn them on with their buttons in the panel, and the browser remembers each choice for the next page.

While it is open it also shows live FPS, DOM node count, DOM mutations and details about the element under the pointer. When you are done, one click (or `F8`) exports a full HTML report that downloads to your computer. The PDF button beside it opens the same report in the browser print dialog, so you can save it as a PDF without an external request.

Only administrators (users with the `manage_options` capability) can use it. Visitors and other roles never receive the scripts, and the panel stays closed until an administrator opens it. Opening and closing does not reload the page, does not change the URL, and keeps the scroll position. The choice is remembered in the browser, so if you leave it open and go to another page of the site, it opens there too.

BeeLadybug makes no external requests and collects no data. The HTML report and the PDF are generated in your browser and saved to your Downloads folder, not to your server.

It is open source under the GPLv2 or later. Documentation and screenshots: [beeenginejs.com/ladybug/plugin](https://beeenginejs.com/ladybug/plugin/).

## Features

- **BeeLadybug** button in the admin bar on the public site
- Opens and closes without reloading the page
- Visible only to administrators (`manage_options`). Visitors never load the scripts
- Live FPS, DOM nodes, mutations and pointer info
- Finds layout issues: overflow, blocked clicks, `!important` conflicts, stacking contexts
- ANT: high DOM mutation rate, off by default and remembered in the browser
- SPIDER: long tasks and slow resources, off by default and remembered in the browser
- Exports a full HTML report to your Downloads folder
- PDF button next to the HTML export, generated in the browser with no external requests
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

The plugin has its own version numbers and does not follow the library releases. When a feature is useful, the plugin takes its code from the library and decides what and when to ship.

The code taken from BeeLadybug-universal (including ANT, SPIDER and the report exporter) is released under the MIT license, which is compatible with the GPLv2 or later license of this plugin.

## Also available as a browser extension

- [Chrome Web Store](https://chromewebstore.google.com/detail/beeladybug/hoeblomajmbdbgkklcggiiolhigfkpak)
- [Firefox Add-ons](https://addons.mozilla.org/it/firefox/addon/beeladybug-inspector/)
- Microsoft Edge Add-ons: in review

## License

[GPLv2 or later](LICENSE).

Made by [Antonio Prosperi](https://beeenginejs.com), factory worker by day, developer by night. 🐝