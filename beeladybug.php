<?php
/**
 * Plugin Name: BeeLadybug
 * Description: Inspect DOM layout and CSS issues on your pages: overflow, blocked clicks, !important conflicts. Export a full HTML report.
 * Version: 1.0.0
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

define( 'BEELADYBUG_VERSION', '1.0.0' );
define( 'BEELADYBUG_QUERY_ARG', 'beeladybug' );

/**
 * Whether this front-end request should run the inspector.
 *
 * Requires an administrator and the exact query parameter ?beeladybug=1.
 * The parameter is a read-only view flag, so it is not nonce-protected.
 *
 * @return bool
 */
function beeladybug_request_is_enabled() {
	if ( is_admin() || ! current_user_can( 'manage_options' ) ) {
		return false;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only view flag, no stored state.
	if ( ! isset( $_GET[ BEELADYBUG_QUERY_ARG ] ) ) {
		return false;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only view flag, no stored state.
	$raw = wp_unslash( $_GET[ BEELADYBUG_QUERY_ARG ] );

	return is_string( $raw ) && '1' === $raw;
}

/**
 * Current front-end URL with ?beeladybug=1 added or removed.
 *
 * @return string
 */
function beeladybug_toggle_url() {
	if ( beeladybug_request_is_enabled() ) {
		return remove_query_arg( BEELADYBUG_QUERY_ARG );
	}

	return add_query_arg( BEELADYBUG_QUERY_ARG, '1' );
}

/**
 * Add the BeeLadybug admin bar item on the front end for administrators.
 *
 * @param WP_Admin_Bar $wp_admin_bar Admin bar instance.
 */
function beeladybug_admin_bar_menu( $wp_admin_bar ) {
	if ( is_admin() || ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$enabled = beeladybug_request_is_enabled();
	$meta    = array(
		'title' => $enabled
			? __( 'Hide BeeLadybug on this page', 'beeladybug' )
			: __( 'Inspect this page with BeeLadybug', 'beeladybug' ),
	);

	if ( $enabled ) {
		$meta['class'] = 'beeladybug-is-active';
	}

	$wp_admin_bar->add_node(
		array(
			'id'    => 'beeladybug',
			'title' => 'BeeLadybug',
			'href'  => beeladybug_toggle_url(),
			'meta'  => $meta,
		)
	);
}
add_action( 'admin_bar_menu', 'beeladybug_admin_bar_menu', 100 );

/**
 * Mark the admin bar item while the inspector is active.
 */
function beeladybug_admin_bar_styles() {
	if ( ! beeladybug_request_is_enabled() || ! is_admin_bar_showing() ) {
		return;
	}

	wp_add_inline_style(
		'admin-bar',
		'#wp-admin-bar-beeladybug.beeladybug-is-active > .ab-item{color:#ffd36a;}'
	);
}
add_action( 'wp_enqueue_scripts', 'beeladybug_admin_bar_styles', 20 );

/**
 * Load entity-bridge.js and then content.js for an enabled front-end request.
 */
function beeladybug_enqueue_scripts() {
	if ( ! beeladybug_request_is_enabled() ) {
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
