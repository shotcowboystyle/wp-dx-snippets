<?php
/**
 * PHPUnit bootstrap.
 *
 * This library assumes WordPress rather than guarding for it, so the handful
 * of core functions it calls are stubbed here with core's real behaviour --
 * is_email() in particular, because it disagrees with filter_var() in both
 * directions and the library's answers depend on which one it gets.
 *
 * @package Shotcowboystyle\EmailUtils
 */

declare( strict_types=1 );

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! function_exists( 'is_email' ) ) {
	/**
	 * A faithful port of WordPress's is_email().
	 *
	 * Copied rather than approximated: the library's validity answers are
	 * core's answers, and filter_var() is not a substitute. Core accepts
	 * a..b@example.com and rejects a@b.c; filter_var does the opposite on
	 * both.
	 *
	 * @param string $email The address.
	 *
	 * @return string|false
	 */
	function is_email( $email ) {
		if ( strlen( $email ) < 6 ) {
			return false;
		}

		if ( ! str_contains( $email, '@' ) ) {
			return false;
		}

		if ( 2 !== count( explode( '@', $email ) ) ) {
			return false;
		}

		[ $local, $domain ] = explode( '@', $email, 2 );

		if ( '' === $local || preg_match( '/[^a-zA-Z0-9!#$%&\'*+\/=?^_`{|}~\.-]/', $local ) ) {
			return false;
		}

		if ( '' === $domain || str_contains( $domain, '..' ) || str_starts_with( $domain, '.' ) || str_ends_with( $domain, '.' ) ) {
			return false;
		}

		$subs = explode( '.', $domain );

		if ( count( $subs ) < 2 ) {
			return false;
		}

		foreach ( $subs as $sub ) {
			if ( '' === trim( $sub, " \t\n\r\0\x0B-" ) || preg_match( '/[^a-z0-9-]/i', $sub ) ) {
				return false;
			}
		}

		return $email;
	}
}

if ( ! function_exists( 'sanitize_email' ) ) {
	function sanitize_email( $email ) {
		return is_email( $email ) ? $email : '';
	}
}

if ( ! function_exists( 'sanitize_text_field' ) ) {
	function sanitize_text_field( $str ) {
		return trim( strip_tags( (string) $str ) );
	}
}

if ( ! function_exists( 'wp_salt' ) ) {
	function wp_salt( $scheme = 'auth' ) {
		return 'test-salt-' . $scheme;
	}
}

if ( ! function_exists( 'apply_filters' ) ) {
	function apply_filters( $tag, $value, ...$args ) {
		return $value;
	}
}

if ( ! function_exists( 'wp_date' ) ) {
	function wp_date( $format, $timestamp = null, $timezone = null ) {
		return gmdate( $format, $timestamp ?? time() );
	}
}
