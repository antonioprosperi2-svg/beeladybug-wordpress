<?php
/**
 * Plugin Name: BeeLadybug
 * Description: Inspect DOM layout and CSS issues on your pages: overflow, blocked clicks, !important conflicts, high mutation rates, long tasks and slow resources. Export a full HTML report or a PDF.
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
 */
function beeladybug_enqueue_styles() {
	if ( ! beeladybug_can_inspect() ) {
		return;
	}

	wp_register_style( 'beeladybug', false, array(), BEELADYBUG_VERSION );
	wp_enqueue_style( 'beeladybug' );
	wp_add_inline_style(
		'beeladybug',
		'bee-ladybug-overlay{visibility:hidden !important}'
		. 'html.beeladybug-open bee-ladybug-overlay{visibility:visible !important}'
		. 'html:not(.beeladybug-open) [data-bee-ladybug-dom],'
		. 'html:not(.beeladybug-open) [data-bee-ladybug-canvas],'
		. 'html:not(.beeladybug-open) [data-bee-ladybug-css]{display:none !important}'
		. '#wp-admin-bar-beeladybug.beeladybug-is-active > .ab-item{color:#ffd36a}'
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
	$config = array(
		'storageKey'    => 'beeladybug.open',
		'adapterPrefix' => 'beeladybug.',
		'adapters'      => array( 'ant', 'spider' ),
		'stateKey'      => '__BEE_LADYBUG_EXTENSION__',
		'openLabel'     => __( 'Hide BeeLadybug on this page', 'beeladybug' ),
		'closedLabel'   => __( 'Inspect this page with BeeLadybug', 'beeladybug' ),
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
        if (adapterNames.indexOf(name) !== -1) writeAdapter(name, adapterOn(this, name));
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

  function paint(open) {
    document.documentElement.classList.toggle("beeladybug-open", !!open);
    var item = document.getElementById("wp-admin-bar-beeladybug");
    if (!item) return;
    item.classList.toggle("beeladybug-is-active", !!open);
    var link = item.querySelector("a");
    if (!link) return;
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

  document.addEventListener("click", function (event) {
    if (!toggleLink(event.target)) return;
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
