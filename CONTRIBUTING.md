# Contributing to BeeLadybug

Thanks for contributing. BeeLadybug is licensed under the GNU General Public License, version 2 or later. Contributions are accepted under the same license.

## Reporting bugs and ideas

Open a public issue for bugs, compatibility problems, and feature ideas. Include:

* WordPress version, PHP version, and BeeLadybug version
* The theme, and any plugin that changes the front end
* What you expected and what happened
* Steps to repeat it

Do not include passwords, private site data, or vulnerability details. Security reports go through [SECURITY.md](SECURITY.md).

Questions about how to use the plugin are answered at https://beeenginejs.com.

## What to change

* Plugin behavior lives in `beeladybug.php`. Follow the [WordPress PHP Coding Standards](https://developer.wordpress.org/coding-standards/wordpress-coding-standards/php/).
* `assets/content.js` and `assets/entity-bridge.js` are the inspector bundle. Replace those files as a whole when the bundle changes. Do not edit them by hand inside this plugin.
* `assets/icons/` holds the plugin icons.

## Releasing a version

Update these together so they stay on the same version:

1. The `Version` header and `BEELADYBUG_VERSION` in `beeladybug.php`
2. `Stable tag` and the Changelog section in `readme.txt`
3. [CHANGELOG.md](CHANGELOG.md)

WordPress.org reads `readme.txt`, not `CHANGELOG.md`.

## Pull requests

Keep a pull request to one change. Describe what it fixes and how you checked it. The front end is the part that matters: log in as an administrator, open a public page, and use the BeeLadybug item in the admin bar. Confirm the page does not reload and the scroll position stays where it was.
