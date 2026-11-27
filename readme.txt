=== BeeLadybug ===
Contributors: antonioprosperi
Tags: debug, css, layout, inspector, developer
Requires at least: 6.0
Tested up to: 7.1
Stable tag: 1.0.0
Requires PHP: 7.4
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Inspect DOM layout and CSS issues on your pages: overflow, blocked clicks, !important conflicts. Export a full HTML report.

== Description ==

BeeLadybug inspects DOM layout and CSS on the front end of your site. It reports overflow, elements that block clicks, and conflicting `!important` rules, and it can export a full HTML report.

The inspector stays off until an administrator turns it on. On any front-end page, click BeeLadybug in the admin bar. The same page reloads with `?beeladybug=1`, and only then are the inspector scripts loaded. Click the menu item again to remove the parameter and stop the inspector.

Scripts are enqueued in this order:

1. `assets/entity-bridge.js`
2. `assets/content.js`

They are printed only when both of these are true:

* The current user has the `manage_options` capability.
* The URL contains the query parameter `beeladybug` set to `1`.

The admin bar item is shown on the front end only. It does not appear in wp-admin, and it does not appear for other roles. Visitors who add `?beeladybug=1` themselves do not receive the scripts.

Documentation: https://beeenginejs.com

== Installation ==

1. Upload the `beeladybug-wordpress` folder to `/wp-content/plugins/`, or install the plugin zip from Plugins, Add New, Upload Plugin.
2. Activate BeeLadybug through the Plugins screen.
3. Open the front end of the site while logged in as an administrator.
4. Click BeeLadybug in the admin bar to turn the inspector on or off for the current page.

== Frequently Asked Questions ==

= Who can open BeeLadybug? =

Only logged-in users with the `manage_options` capability. On a standard WordPress site that is the Administrator role. Other roles do not see the admin bar item, and the scripts are not printed for them.

= How do I start and stop the inspector? =

Visit a front-end page and click BeeLadybug in the admin bar. WordPress adds `?beeladybug=1` and loads the inspector. Click BeeLadybug again to remove that parameter. Other query parameters on the URL are left as they are.

= Will visitors see the inspector? =

No. The scripts load only for an administrator who turned BeeLadybug on for that request.

= Where is the documentation? =

https://beeenginejs.com

The Plugins list also shows a Documentation link beside Deactivate.

== Changelog ==

= 1.0.0 =
* Initial release.
