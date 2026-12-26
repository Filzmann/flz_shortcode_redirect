<?php
/**
 * PHPUnit-Bootstrap: lädt das Plugin ohne laufende WordPress-Instanz.
 *
 * @package flz_shortcode_redirect
 */

error_reporting( E_ALL & ~E_DEPRECATED & ~E_USER_DEPRECATED );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', '/tmp/' );
}

if ( ! function_exists( 'wp_salt' ) ) {
	function wp_salt( $scheme = 'auth' ) {
		return 'test-salt-' . $scheme;
	}
}
if ( ! function_exists( 'esc_url_raw' ) ) {
	function esc_url_raw( $url ) {
		$url = (string) $url;
		return preg_match( '#^https?://#i', $url ) ? $url : '';
	}
}
if ( ! function_exists( 'add_query_arg' ) ) {
	function add_query_arg( array $args, string $url ): string {
		$sep = str_contains( $url, '?' ) ? '&' : '?';
		$pairs = array();
		foreach ( $args as $k => $v ) {
			$pairs[] = rawurlencode( (string) $k ) . '=' . rawurlencode( (string) $v );
		}
		return $url . $sep . implode( '&', $pairs );
	}
}
if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $value ) {
		return is_scalar( $value ) ? trim( strip_tags( (string) $value ) ) : '';
	}
}
if ( ! function_exists( 'add_shortcode' ) ) {
	function add_shortcode() {}
}
if ( ! function_exists( 'add_action' ) ) {
	function add_action(): void {}
}
if ( ! function_exists( 'add_filter' ) ) {
	function add_filter(): void {}
}
if ( ! function_exists( 'register_activation_hook' ) ) {
	function register_activation_hook(): void {}
}
if ( ! function_exists( 'register_deactivation_hook' ) ) {
	function register_deactivation_hook(): void {}
}
if ( ! function_exists( 'wp_unslash' ) ) {
	function wp_unslash( $value ) {
		return $value;
	}
}
if ( ! function_exists( 'wp_validate_redirect' ) ) {
	// Nur Same-Host und relative Pfade erlaubt, wie in WP üblich.
	function wp_validate_redirect( $location, $default = '' ) {
		$location = (string) $location;
		if ( '' === $location ) {
			return $default;
		}
		if ( str_starts_with( $location, '/' ) && ! str_starts_with( $location, '//' ) ) {
			return $location;
		}
		if ( preg_match( '#^https?://example\.test(/|$)#i', $location ) ) {
			return $location;
		}
		return $default;
	}
}

require_once dirname( __DIR__ ) . '/flz_shortcode_redirect.php';
