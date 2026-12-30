<?php
/**
 * WPC Core — Logging & Lifecycle Hooks.
 *
 * Provides a shared wpc_log() function and automatically registers
 * activation/deactivation/upgrade hooks for ALL registered WPC plugins.
 *
 * @package WPC_Core
 */

defined( 'ABSPATH' ) || exit;

// phpcs:disable WordPress.NamingConventions.PrefixAllGlobals -- Shared wpc_log() helper loaded across all WPClever plugins.

// Shared log function
if ( ! function_exists( 'wpc_log' ) ) {
	/**
	 * Write a log entry for a WPC plugin.
	 *
	 * @param string $prefix Plugin log prefix (e.g. 'wpcpr_premium').
	 * @param string $action Action description (e.g. 'installed', 'upgraded').
	 */
	function wpc_log( $prefix, $action ) {
		$prefix = sanitize_key( (string) $prefix );
		$action = sanitize_text_field( (string) $action );

		if ( '' === $prefix ) {
			return;
		}

		$logs = (array) get_option( 'wpc_logs', [] );
		$user = wp_get_current_user();

		if ( ! isset( $logs[ $prefix ] ) || ! is_array( $logs[ $prefix ] ) ) {
			$logs[ $prefix ] = [];
		}

		$logs[ $prefix ][] = [
			'time'   => current_time( 'mysql' ),
			'user'   => sanitize_text_field( (string) $user->display_name ) . ' (ID: ' . absint( $user->ID ) . ')',
			'action' => $action,
		];

		if ( count( $logs[ $prefix ] ) > 50 ) {
			$logs[ $prefix ] = array_slice( $logs[ $prefix ], -50 );
		}

		update_option( 'wpc_logs', $logs, false );
	}
}

// Register lifecycle hooks immediately as each plugin registers with WPC Core
add_action( 'wpc_core_plugin_registered', function ( $plugin ) {
	if ( empty( $plugin['file'] ) || empty( $plugin['prefix'] ) ) {
		return;
	}

	$prefix  = sanitize_key( (string) $plugin['prefix'] );
	$file    = $plugin['file'];
	$version = sanitize_text_field( (string) ( $plugin['version'] ?? '1.0.0' ) );

	// Activation hook
	register_activation_hook( $file, function () use ( $prefix, $version ) {
		wpc_log( $prefix, 'installed' );
		update_option( $prefix . '_version', $version, false );
	} );

	// Deactivation hook
	register_deactivation_hook( $file, function () use ( $prefix ) {
		wpc_log( $prefix, 'deactivated' );
	} );
} );

// Version upgrade check
add_action( 'admin_init', function () {
	$plugins = WPC_Core_Registry::instance()->get_plugins();

	foreach ( $plugins as $prefix => $plugin ) {
		$stored  = get_option( $prefix . '_version', '' );
		$current = $plugin['version'];

		if ( ! empty( $stored ) && version_compare( $stored, $current, '<' ) ) {
			wpc_log( $prefix, 'upgraded' );
			update_option( $prefix . '_version', $current, false );
		}
	}
} );
