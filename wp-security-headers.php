<?php
/**
 * Plugin Name: WP Security Headers
 * Description: Adds sensible HTTP security headers to every response. Drop into wp-content/mu-plugins/.
 * Version: 1.0.0
 * Author: MD. Ariful Islam (Nibir)
 * Author URI: https://spiderits.com
 * License: MIT
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Send security headers on front-end and admin requests.
 *
 * Optional constants (define in wp-config.php before this file loads):
 *   WPSH_ENABLE_HSTS         true to send Strict-Transport-Security (HTTPS sites only).
 *   WPSH_HSTS_MAX_AGE        Seconds for HSTS max-age. Default 31536000 (one year).
 *   WPSH_PERMISSIONS_POLICY  Override the default Permissions-Policy value.
 */
add_action(
	'send_headers',
	function () {
		header( 'X-Content-Type-Options: nosniff' );
		header( 'X-Frame-Options: SAMEORIGIN' );
		header( 'Referrer-Policy: strict-origin-when-cross-origin' );

		$permissions = defined( 'WPSH_PERMISSIONS_POLICY' )
			? WPSH_PERMISSIONS_POLICY
			: 'camera=(), microphone=(), geolocation=()';
		header( 'Permissions-Policy: ' . $permissions );

		// HSTS is opt-in: once a browser sees it, it will refuse plain HTTP for the whole period.
		if ( defined( 'WPSH_ENABLE_HSTS' ) && WPSH_ENABLE_HSTS && is_ssl() ) {
			$max_age = defined( 'WPSH_HSTS_MAX_AGE' ) ? (int) WPSH_HSTS_MAX_AGE : 31536000;
			header( 'Strict-Transport-Security: max-age=' . $max_age );
		}

		// Do not advertise the PHP version.
		header_remove( 'X-Powered-By' );
	}
);
