<?php
/**
 * Plugin Name: BeeLadybug
 * Description: Inspect DOM layout and CSS issues on your pages: overflow, blocked clicks, !important conflicts, high mutation rates. Export a full HTML report.
 * Version: 1.0.3
 * Author: Antonio Prosperi
 * Author URI: https://beeenginejs.com
 * License: GPLv2 or later
 * License URI: https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain: beeladybug
 * Requires at least: 6.0
 * Requires PHP: 7.4
 *
 * @package BeeLadybug
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'BEELADYBUG_VERSION', '1.0.3' );

/**
 * Colors of the active admin bar item.
 *
 * `gold` is for dark toolbars and `dark_gold` is for light ones. Both the
 * stylesheet and the toggle script read these, so they cannot drift apart.
 * Contrast on #1d2327: gold 11.18:1. Contrast on #e5e5e5: dark_gold 5.17:1.
 *
 * @return string[]
 */
function beeladybug_colors() {
	return array(
		'gold'      => '#ffd36a',
		'dark_gold' => '#7a5800',
	);
}

/**
 * Whether the current user may use the inspector on this public page.
 *
 * @return bool
 */
function beeladybug_can_inspect() {
	return ! is_admin() && current_user_can( 'manage_options' );
}

/**
 * Add the BeeLadybug admin bar item on the front end for administrators.
 *
 * The item is a control, not a navigation link. The click handler opens and
 * closes the inspector without changing the URL.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
 */
function beeladybug_admin_bar_menu( $wp_admin_bar ) {
	if ( ! beeladybug_can_inspect() ) {
		return;
	}

	$wp_admin_bar->add_node(
		array(
			'id'    => 'beeladybug',
			'title' => 'BeeLadybug',
			'href'  => '#beeladybug',
			'meta'  => array(
				'title' => __( 'Inspect this page with BeeLadybug', 'beeladybug' ),
				'class' => 'beeladybug-toggle',
			),
		)
	);
}
add_action( 'admin_bar_menu', 'beeladybug_admin_bar_menu', 100 );

/**
 * Front-end styles for the closed inspector and the active admin bar item.
 *
 * The inspector bundle shows itself as soon as it loads. These rules keep
 * that first paint closed until the toggle script adds `beeladybug-open`.
 *
 * The active item has an underline that follows the text color, so it does not
 * rely on color alone. Its selectors start with `#wpadminbar #wp-admin-bar-...`
 * (two IDs) so they win over the core admin bar hover, focus, and
 * `li:last-child` rules, which would otherwise reset the color and the shadow.
 */
function beeladybug_enqueue_styles() {
	if ( ! beeladybug_can_inspect() ) {
		return;
	}

	$colors = beeladybug_colors();
	$item   = '#wpadminbar #wp-admin-bar-beeladybug.beeladybug-is-active';

	wp_register_style( 'beeladybug', false, array(), BEELADYBUG_VERSION );
	wp_enqueue_style( 'beeladybug' );
	wp_add_inline_style(
		'beeladybug',
		'bee-ladybug-overlay{visibility:hidden !important}'
		. 'html.beeladybug-open bee-ladybug-overlay{visibility:visible !important}'
		. 'html:not(.beeladybug-open) [data-bee-ladybug-dom],'
		. 'html:not(.beeladybug-open) [data-bee-ladybug-canvas],'
		. 'html:not(.beeladybug-open) [data-bee-ladybug-css]{display:none !important}'
		. $item . ' > .ab-item{color:' . $colors['gold'] . ';box-shadow:inset 0 -3px 0 currentColor}'
		. $item . '.beeladybug-light-bar > .ab-item{color:' . $colors['dark_gold'] . '}'
		. '@media (forced-colors:active){' . $item . ' > .ab-item{text-decoration:underline}}'
	);
}
add_action( 'wp_enqueue_scripts', 'beeladybug_enqueue_styles' );

/**
 * Script that toggles the inspector already started by content.js.
 *
 * content.js is not modified. It publishes the running instance on
 * globalThis.__BEE_LADYBUG_EXTENSION__.core, which exposes show, hide, and toggle.
 *
 * @return string
 */
function beeladybug_toggle_script() {
	$colors = beeladybug_colors();
	$config = array(
		'storageKey'    => 'beeladybug.open',
		'adapterPrefix' => 'beeladybug.',
		'adapters'      => array( 'ant', 'spider' ),
		'stateKey'      => '__BEE_LADYBUG_EXTENSION__',
		'openLabel'     => __( 'Hide BeeLadybug on this page', 'beeladybug' ),
		'closedLabel'   => __( 'Inspect this page with BeeLadybug', 'beeladybug' ),
		'gold'          => $colors['gold'],
		'darkGold'      => $colors['dark_gold'],
	);

	$script = <<<'JS'
(function (config) {
  function readOpen() {
    try {
      return window.localStorage.getItem(config.storageKey) === "1";
    } catch (err) {
      return false;
    }
  }

  function writeOpen(open) {
    try {
      window.localStorage.setItem(config.storageKey, open ? "1" : "0");
    } catch (err) {}
  }

  var adapterNames = Array.isArray(config.adapters) ? config.adapters : [];

  function readAdapter(name) {
    try {
      return window.localStorage.getItem(config.adapterPrefix + name) === "1";
    } catch (err) {
      return false;
    }
  }

  function writeAdapter(name, enabled) {
    try {
      window.localStorage.setItem(config.adapterPrefix + name, enabled ? "1" : "0");
    } catch (err) {}
  }

  function adapterOn(core, name) {
    if (!core || typeof core.getAdapters !== "function") return false;
    var list = core.getAdapters();
    for (var i = 0; i < list.length; i++) {
      if (list[i] && list[i].name === name) return list[i].enabled === true;
    }
    return false;
  }

  function bindAdapters(core) {
    if (!core || core.__beeladybugAdaptersBound) return;
    core.__beeladybugAdaptersBound = true;
    if (typeof core.setAdapterEnabled === "function") {
      var setEnabled = core.setAdapterEnabled;
      core.setAdapterEnabled = function (name, enabled) {
        var result = setEnabled.call(this, name, enabled);
        if (name !== "spider" && adapterNames.indexOf(name) !== -1) writeAdapter(name, adapterOn(this, name));
        return result;
      };
    }
    if (typeof core.toggleAdapter === "function") {
      var toggleAdapter = core.toggleAdapter;
      core.toggleAdapter = function (name) {
        var result = toggleAdapter.call(this, name);
        if (adapterNames.indexOf(name) !== -1) writeAdapter(name, adapterOn(this, name));
        return result;
      };
    }
  }

  function applyAdapters(core) {
    bindAdapters(core);
    if (!core || typeof core.setAdapterEnabled !== "function" || typeof core.getAdapters !== "function") return;
    var present = {};
    var list = core.getAdapters();
    for (var i = 0; i < list.length; i++) {
      if (list[i]) present[list[i].name] = true;
    }
    for (var j = 0; j < adapterNames.length; j++) {
      var name = adapterNames[j];
      if (!present[name]) continue;
      if (name === "spider") {
        core.setAdapterEnabled("spider", false);
        continue;
      }
      core.setAdapterEnabled(name, readAdapter(name));
    }
  }

  function getCore() {
    var state = window[config.stateKey];
    if (!state || !state.core) return null;
    var core = state.core;
    if (typeof core.show !== "function" || typeof core.hide !== "function") return null;
    return core;
  }

  function hexToRgb(hex) {
    var value = String(hex).replace("#", "");
    return [
      parseInt(value.substr(0, 2), 16),
      parseInt(value.substr(2, 2), 16),
      parseInt(value.substr(4, 2), 16)
    ];
  }

  function luminance(rgb) {
    function channel(v) {
      v = v / 255;
      return v <= 0.03928 ? v / 12.92 : Math.pow((v + 0.055) / 1.055, 2.4);
    }
    return 0.2126 * channel(rgb[0]) + 0.7152 * channel(rgb[1]) + 0.0722 * channel(rgb[2]);
  }

  function contrast(a, b) {
    return (Math.max(a, b) + 0.05) / (Math.min(a, b) + 0.05);
  }

  function parseColor(value) {
    var text = String(value || "");
    if (!/^rgba?\(/i.test(text)) return null;
    var nums = text.match(/[\d.]+/g);
    if (!nums || nums.length < 3) return null;
    var alpha = nums.length > 3 ? parseFloat(nums[3]) : 1;
    if (/%\s*\)$/.test(text)) alpha = alpha / 100;
    if (!(alpha > 0)) return null;
    var rgb = [];
    for (var i = 0; i < 3; i++) {
      rgb.push(parseFloat(nums[i]) * alpha + 255 * (1 - alpha));
    }
    return rgb;
  }

  // True when the toolbar is light enough that the dark gold reads better than the gold.
  function barIsLight() {
    var bar = document.getElementById("wpadminbar");
    if (!bar) return false;
    var rgb = parseColor(window.getComputedStyle(bar).backgroundColor);
    if (!rgb) return false;
    var bg = luminance(rgb);
    return contrast(bg, luminance(hexToRgb(config.darkGold))) >
      contrast(bg, luminance(hexToRgb(config.gold)));
  }

  function paint(open) {
    document.documentElement.classList.toggle("beeladybug-open", !!open);
    var item = document.getElementById("wp-admin-bar-beeladybug");
    if (!item) return;
    item.classList.toggle("beeladybug-is-active", !!open);
    item.classList.toggle("beeladybug-light-bar", barIsLight());
    var link = item.querySelector("a");
    if (!link) return;
    link.setAttribute("role", "button");
    link.setAttribute("aria-pressed", open ? "true" : "false");
    link.setAttribute("title", open ? config.openLabel : config.closedLabel);
  }

  function remember(open) {
    writeOpen(open);
    paint(open);
  }

  function bind(core) {
    if (core.__beeladybugBound) return;
    var show = core.show;
    var hide = core.hide;
    core.show = function () {
      var result = show.call(this);
      remember(true);
      return result;
    };
    core.hide = function () {
      var result = hide.call(this);
      remember(false);
      return result;
    };
    core.__beeladybugBound = true;
  }

  function applyStored() {
    var core = getCore();
    if (!core) return false;
    bind(core);
    applyAdapters(core);
    if (readOpen()) core.show();
    else core.hide();
    return true;
  }

  function scroll() {
    return {
      left: window.pageXOffset || document.documentElement.scrollLeft || 0,
      top: window.pageYOffset || document.documentElement.scrollTop || 0
    };
  }

  function keepScroll(position) {
    var left = window.pageXOffset || document.documentElement.scrollLeft || 0;
    var top = window.pageYOffset || document.documentElement.scrollTop || 0;
    if (left !== position.left || top !== position.top) {
      window.scrollTo(position.left, position.top);
    }
  }

  function toggleLink(target) {
    var node = target;
    if (!node) return null;
    if (node.nodeType !== 1) node = node.parentElement;
    if (!node || typeof node.closest !== "function") return null;
    return node.closest("#wp-admin-bar-beeladybug a");
  }

  function doToggle(event) {
    event.preventDefault();
    var position = scroll();
    var core = getCore();
    if (core && typeof core.toggle === "function") {
      bind(core);
      core.toggle();
    }
    keepScroll(position);
    window.requestAnimationFrame(function () {
      keepScroll(position);
    });
  }

  document.addEventListener("click", function (event) {
    if (!toggleLink(event.target)) return;
    doToggle(event);
  }, true);

  document.addEventListener("keydown", function (event) {
    if (event.key !== " " && event.key !== "Spacebar") return;
    if (!toggleLink(event.target)) return;
    event.preventDefault();
    if (event.repeat) return;
    doToggle(event);
  }, true);

  document.addEventListener("auxclick", function (event) {
    if (!toggleLink(event.target)) return;
    event.preventDefault();
  }, true);

  function watchCore() {
    if (applyStored()) return;
    var frames = 0;
    function step() {
      frames += 1;
      if (applyStored() || frames >= 60) return;
      window.requestAnimationFrame(step);
    }
    window.requestAnimationFrame(step);
  }

  watchCore();

  function paintBar() {
    var core = getCore();
    paint(!!(core && core.visible));
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", paintBar);
  } else {
    paintBar();
  }
})(
JS;

	return $script . wp_json_encode( $config ) . ');';
}

/**
 * Load entity-bridge.js and then content.js for administrators on the public site.
 *
 * The bundle starts visible. The inline script closes it unless localStorage
 * says the administrator left it open.
 */
function beeladybug_enqueue_scripts() {
	if ( ! beeladybug_can_inspect() ) {
		return;
	}

	wp_enqueue_script(
		'beeladybug-entity-bridge',
		plugins_url( 'assets/entity-bridge.js', __FILE__ ),
		array(),
		BEELADYBUG_VERSION,
		true
	);

	wp_enqueue_script(
		'beeladybug-content',
		plugins_url( 'assets/content.js', __FILE__ ),
		array( 'beeladybug-entity-bridge' ),
		BEELADYBUG_VERSION,
		true
	);

	wp_add_inline_script( 'beeladybug-content', beeladybug_toggle_script(), 'after' );
}
add_action( 'wp_enqueue_scripts', 'beeladybug_enqueue_scripts' );

/**
 * Add a Documentation link immediately after Deactivate.
 *
 * @param string[] $links Plugin action links.
 * @return string[]
 */
function beeladybug_plugin_action_links( $links ) {
	$documentation = sprintf(
		'<a href="%1$s" target="_blank" rel="noopener noreferrer">%2$s</a>',
		esc_url( 'https://beeenginejs.com' ),
		esc_html__( 'Documentation', 'beeladybug' )
	);

	$updated = array();
	$placed  = false;

	foreach ( $links as $key => $link ) {
		$updated[ $key ] = $link;

		if ( 'deactivate' === $key ) {
			$updated['beeladybug-documentation'] = $documentation;
			$placed                              = true;
		}
	}

	if ( ! $placed ) {
		$updated['beeladybug-documentation'] = $documentation;
	}

	return $updated;
}

$beeladybug_plugin_basename = plugin_basename( __FILE__ );
add_filter( 'plugin_action_links_' . $beeladybug_plugin_basename, 'beeladybug_plugin_action_links' );
add_filter( 'network_admin_plugin_action_links_' . $beeladybug_plugin_basename, 'beeladybug_plugin_action_links' );
