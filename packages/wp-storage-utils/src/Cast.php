<?php
/**
 * Reading a stored value as the type it is meant to be.
 *
 * @package   Shotcowboystyle\StorageUtils
 * @copyright Copyright (c) 2026, Shotcowboystyle Limited
 * @license   GPL-2.0-or-later
 * @since     1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\StorageUtils;

/**
 * Class Cast
 *
 * Options and meta come back as strings, because that is how they went into
 * the database. A checkbox saved as `1` reads back as `"1"`, and a setting
 * that has been through JSON somewhere carries `"false"` -- which PHP reads as
 * true, being a non-empty string.
 *
 * @since 1.0.0
 */
final class Cast {

	/**
	 * As a boolean.
	 *
	 * Wider than PHP's own cast: `"false"`, `"no"` and `"off"` are all false
	 * here and all true to PHP.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $value The stored value.
	 *
	 * @return bool
	 */
	public static function bool( mixed $value ): bool {
		if ( is_string( $value ) ) {
			$value = strtolower( trim( $value ) );

			if ( in_array( $value, array( 'false', 'no', 'off', 'null', '' ), true ) ) {
				return false;
			}
		}

		return (bool) $value;
	}

	/**
	 * As an integer.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $value    The stored value.
	 * @param int   $fallback What to use when it is not a number.
	 *
	 * @return int
	 */
	public static function int( mixed $value, int $fallback = 0 ): int {
		return is_numeric( $value ) ? (int) $value : $fallback;
	}

	/**
	 * As a float.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $value    The stored value.
	 * @param float $fallback What to use when it is not a number.
	 *
	 * @return float
	 */
	public static function float( mixed $value, float $fallback = 0.0 ): float {
		return is_numeric( $value ) ? (float) $value : $fallback;
	}

	/**
	 * As a list.
	 *
	 * A stored list arrives as an array, as a serialised array core has
	 * already unserialised, or as a comma-separated string somebody typed
	 * into a text field.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $value The stored value.
	 *
	 * @return array<int, mixed>
	 */
	public static function array( mixed $value ): array {
		if ( is_array( $value ) ) {
			return array_values( $value );
		}

		if ( null === $value || '' === $value || false === $value ) {
			return array();
		}

		if ( is_string( $value ) ) {
			return array_values(
				array_filter( array_map( 'trim', explode( ',', $value ) ), static fn( $one ) => '' !== $one )
			);
		}

		return array( $value );
	}

	/**
	 * As a list of positive integers.
	 *
	 * What an "which products" setting holds, and the shape a meta query
	 * wants. Zeroes and duplicates are dropped, because neither is an id.
	 *
	 * @since 1.0.0
	 *
	 * @param mixed $value The stored value.
	 *
	 * @return array<int, int>
	 */
	public static function ids( mixed $value ): array {
		$ids = array_map( 'absint', self::array( $value ) );

		return array_values( array_unique( array_filter( $ids ) ) );
	}
}
