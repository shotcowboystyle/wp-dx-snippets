<?php
/**
 * Enough WordPress to store things in.
 *
 * @package Shotcowboystyle\StorageUtils
 */

declare( strict_types=1 );

// phpcs:disable

if ( ! defined( 'HOUR_IN_SECONDS' ) ) {
	define( 'HOUR_IN_SECONDS', 3600 );
}

/**
 * Empty the stubbed store.
 */
function su_reset(): void {
	$GLOBALS['su_options']    = array();
	$GLOBALS['su_transients'] = array();
	$GLOBALS['su_meta']       = array();
	$GLOBALS['su_calls']      = 0;
	$GLOBALS['wpdb']          = new SU_WPDB();
}

class SU_WPDB {
	public string $options = 'wp_options';
	public string $postmeta = 'wp_postmeta';

	public function esc_like( $text ) {
		return addcslashes( (string) $text, '_%\\' );
	}

	public function prepare( $query, ...$args ) {
		// The backslashes esc_like() added are kept, so the LIKE above can
		// tell an escaped underscore from a wildcard one.
		foreach ( $args as $arg ) {
			$query = preg_replace( '/%s/', "'" . (string) $arg . "'", (string) $query, 1 );
		}
		return $query;
	}

	public function get_col( $query ) {
		if ( ! preg_match( "/LIKE '([^']*)'/", (string) $query, $m ) ) {
			return array();
		}

		$source = str_contains( (string) $query, 'meta_key' ) ? 'su_meta' : 'su_options';
		$found  = array();

		foreach ( array_keys( $GLOBALS[ $source ] ) as $name ) {
			if ( self::like( (string) $name, $m[1] ) ) {
				$found[] = $name;
			}
		}

		return $found;
	}

	/**
	 * SQL LIKE, including the part that matters.
	 *
	 * `%` is any run of characters and `_` is any single one. Modelling the
	 * underscore is the whole point: without it a stub cannot tell an escaped
	 * prefix from an unescaped one, and the test that exists to catch
	 * "myplugin_" also matching "mypluginX" passes either way.
	 */
	private static function like( string $subject, string $pattern ): bool {
		$regex = '';

		for ( $i = 0; $i < strlen( $pattern ); $i++ ) {
			$char = $pattern[ $i ];

			if ( '\\' === $char && isset( $pattern[ $i + 1 ] ) ) {
				// An escaped wildcard is a literal one.
				$regex .= preg_quote( $pattern[ ++$i ], '#' );
				continue;
			}

			$regex .= match ( $char ) {
				'%'     => '.*',
				'_'     => '.',
				default => preg_quote( $char, '#' ),
			};
		}

		return 1 === preg_match( '#^' . $regex . '$#', $subject );
	}
}

su_reset();

function get_option( $name, $default = false ) { return $GLOBALS['su_options'][ $name ] ?? $default; }
function update_option( $name, $value ) { $GLOBALS['su_options'][ $name ] = $value; return true; }
function delete_option( $name ) {
	if ( ! array_key_exists( $name, $GLOBALS['su_options'] ) ) { return false; }
	unset( $GLOBALS['su_options'][ $name ] );
	return true;
}

function get_transient( $key ) { return $GLOBALS['su_transients'][ $key ] ?? false; }
function set_transient( $key, $value, $ttl = 0 ) {
	$GLOBALS['su_transients'][ $key ] = $value;
	$GLOBALS['su_options'][ '_transient_' . $key ] = $value;
	return true;
}
function delete_transient( $key ) {
	if ( ! array_key_exists( $key, $GLOBALS['su_transients'] ) ) { return false; }
	unset( $GLOBALS['su_transients'][ $key ], $GLOBALS['su_options'][ '_transient_' . $key ] );
	return true;
}

function _get_meta_table( $type ) {
	// Core's shape: $wpdb->{$type}meta, or false when there is no such
	// property. This is the real guard against an arbitrary type reaching an
	// interpolated table name.
	return in_array( $type, array( 'post', 'user', 'term', 'comment' ), true ) ? 'wp_' . $type . 'meta' : false;
}
function delete_metadata( $type, $id, $key, $value = '', $all = false ) {
	if ( ! array_key_exists( $key, $GLOBALS['su_meta'] ) ) { return false; }
	unset( $GLOBALS['su_meta'][ $key ] );
	return true;
}

if ( ! function_exists( 'absint' ) ) {
	function absint( $maybeint ) { return abs( (int) $maybeint ); }
}
