=== BeeLadybug ===
Contributors: antonioprosperi
Tags: debug, css, layout, inspector, developer
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 1.0.3
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Inspect DOM layout and CSS issues: overflow, blocked clicks, !important conflicts, DOM mutations, long tasks and slow resources. HTML or PDF report.
== Description ==

BeeLadybug inspects DOM layout and CSS on the front end of your site. It reports overflow, elements that block clicks, conflicting `!important` rules, elements with a high DOM mutation rate (ANT), and long tasks or slow resources (SPIDER). It can export a full HTML report or print a PDF, both generated in your browser.

On the public site, administrators (`manage_options`) always receive the inspector scripts, but the panel stays closed until they open it. Click BeeLadybug in the admin bar to open or close it. The click does not reload the page, does not change the URL, and leaves the scroll position where it is.

ANT and SPIDER are off by default. Turn them on with their buttons in the inspector panel. The browser remembers each choice for the next page, so a watcher only runs when you asked for it.

The open or closed state is stored in the browser too. Leave the inspector open and go to another page on the site: it opens there too.

Use F8 EXPORT for the HTML report and the PDF button beside it to print or save the same report as a PDF. Neither export makes an external request.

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

The bundled BeeLadybug library is released under the MIT license, which is compatible with the GPLv2 or later license of this plugin. The ANT, SPIDER and PDF code taken from [BeeLadybug-universal](https://github.com/antonioprosperi2-svg/BeeLadybug-universal) keeps its MIT credit.

BeeLadybug makes no external requests and collects no data. The HTML report and the PDF are generated in your browser, not on your server.

== Screenshots ==

1. The inspector panel on a page: live FPS graph, status values, and the !important rules found on the element under the pointer.
2. The wide panel with an Issues list that flags a possible blocked click, while the hovered element is outlined on the page.
3. The collapsed pill that shows the live frame rate while the page stays highlighted.
4. The exported HTML report, with error, warning and info counts and the event log.

== Changelog ==

= 1.0.3 =
* New ANT watcher: flags elements whose DOM mutation rate stays high in a one second window.
* New SPIDER watcher: reports long tasks and slow resources through the browser PerformanceObserver.
* ANT and SPIDER are off by default. Use their buttons in the inspector panel; the browser remembers each choice.
* New PDF button next to the HTML export. The browser prints or saves the report as a PDF, with no external requests.
* The plugin now has its own version numbers, independent from the BeeLadybug library. The changelog describes what changed for the user.

= 1.0.2 =
* Admin bar toggle now works with the Space key (role=button). Active state has an underline and adapts its color to light toolbars.

= 1.0.1 =
* Inspector update: sim-time rounding fix (the overlay no longer shows 00:60.0), the overlay panel no longer uses innerHTML, safer destroy/options/payload handling, keyboard fixes inside shadow DOM.

= 1.0.0 =
* Initial release.
