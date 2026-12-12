=== BeeLadybug ===
Contributors: antonioprosperi
Tags: debug, css, layout, inspector, developer
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.0.2
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Inspect DOM layout and CSS issues on your pages: overflow, blocked clicks, !important conflicts. Export a full HTML report.

== Description ==

BeeLadybug inspects DOM layout and CSS on the front end of your site. It reports overflow, elements that block clicks, and conflicting `!important` rules, and it can export a full HTML report.

On the public site, administrators (`manage_options`) always receive the inspector scripts, but the panel stays closed until they open it. Click BeeLadybug in the admin bar to open or close it. The click does not reload the page, does not change the URL, and leaves the scroll position where it is.

The choice is stored in the browser. Leave the inspector open and go to another page on the site: it opens there too.

Scripts are printed in this order:

1. `assets/entity-bridge.js`
2. `assets/content.js`

They are printed only for a logged-in user with the `manage_options` capability, and only on the front end. The admin bar item follows the same rule. Visitors do not receive the scripts.

Documentation: https://beeenginejs.com

== Installation ==

1. Upload the `beeladybug` folder to `/wp-content/plugins/`, or install the plugin zip from Plugins, Add New, Upload Plugin.
2. Activate BeeLadybug through the Plugins screen.
3. Open the front end of the site while logged in as an administrator.
4. Click BeeLadybug in the admin bar to open or close the inspector. The page does not reload.

== Frequently Asked Questions ==

= Who can open BeeLadybug? =

Only logged-in users with the `manage_options` capability. On a standard WordPress site that is the Administrator role. Other roles do not see the admin bar item, and the scripts are not printed for them.

= How do I start and stop the inspector? =

Visit a front-end page and click BeeLadybug in the admin bar. The inspector opens on the page you are already viewing. Click again to close it. The page does not reload, the address does not change, and the scroll position stays where it is. Leave it open, then open another page on the site: it stays open.

= Will visitors see the inspector? =

No. The scripts are added only for administrators. The panel stays closed until an administrator opens it.

= Where is the documentation? =

https://beeenginejs.com

The Plugins list also shows a Documentation link beside Deactivate.
== Source Code ==

The file assets/content.js is a built bundle. The full, human-readable source code is available on GitHub:

* Plugin: https://github.com/antonioprosperi2-svg/beeladybug-wordpress
* Inspector source: https://github.com/antonioprosperi2-svg/BeeLadybug-universal

The bundled BeeLadybug library is released under the MIT license, which is compatible with the GPLv2 or later license of this plugin.

BeeLadybug makes no external requests and collects no data. The HTML report is generated in your browser and downloaded to your computer.

== Changelog ==

= 1.0.2 =
* Admin bar toggle now works with the Space key (role=button). Active state has an underline and adapts its color to light toolbars.

= 1.0.1 =
* Bundled BeeLadybug library updated from 0.6.14 to 0.6.19: sim-time rounding (the overlay no longer shows 00:60.0), overlay panel no longer uses innerHTML, safer destroy/options/payload handling, keyboard fixes inside shadow DOM.

= 1.0.0 =
* Initial release.
