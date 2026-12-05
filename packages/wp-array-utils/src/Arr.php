<?php
/**
 * Array Helper Utilities
 *
 * Essential array manipulation utilities for WordPress development.
 * Focuses on the most commonly needed operations that speed up daily workflow.
 *
 * Pure PHP: nothing here calls a WordPress function, so it can be used and
 * tested anywhere.
 *
 * @package Shotcowboystyle\ArrayUtils
 * @since   1.0.0
 * @author  Shotcowboystyle
 * @license GPL-2.0-or-later
 */

declare( strict_types=1 );

namespace Shotcowboystyle\ArrayUtils;

/**
 * Arr Class
 *
 * Core operations for working with arrays.
 */
class Arr {

	/** Selection Operations ******************************************************/

	/**
	 * Get the first element of an array.
	 *
	 * @param array $items The input array.
	 *
	 * @return mixed|null The first element or null if the array is empty.
	 */
	public static function first( array $items ) {
		return empty( $items ) ? null : reset( $items );
	}

	/**
	 * Get the last element of an array.
	 *
	 * @param array $items The input array.
	 *
	 * @return mixed|null The last element or null if the array is empty.
	 */
	public static function last( array $items ) {
		return empty( $items ) ? null : end( $items );
	}

	/**
	 * Filter an array by an array of allowed keys.
	 *
	 * @param array $items        The array to filter.
	 * @param array $allowed_keys The allowed keys.
	 *
	 * @return array The filtered array.
	 */
	public static function only( array $items, array $allowed_keys ): array {
		return array_intersect_key( $items, array_flip( $allowed_keys ) );
	}

	/**
	 * Exclude specified keys from an array.
	 *
	 * @param array $items The input array.
	 * @param array $keys  The keys to exclude.
	 *
	 * @return array The filtered array.
	 */
	public static function except( array $items, array $keys ): array {
		return array_diff_key( $items, array_flip( $keys ) );
	}

	/** Dot Notation Access *******************************************************/

	/**
	 * Get a value from an array using "dot" notation.
	 *
	 * @param array  $items    The array to retrieve from.
	 * @param string $path     The path to retrieve using dot notation.
	 * @param mixed  $fallback The default value to return if the path doesn't exist.
	 *
	 * @return mixed The retrieved value or default.
	 */
	public static function get( array $items, string $path, $fallback = null ) {
		if ( isset( $items[ $path ] ) ) {
			return $items[ $path ];
		}

		foreach ( explode( '.', $path ) as $segment ) {
			if ( ! is_array( $items ) || ! array_key_exists( $segment, $items ) ) {
				return $fallback;
			}
			$items = $items[ $segment ];
		}

		return $items;
	}

	/**
	 * Set a nested value in an array using "dot" notation.
	 *
	 * @param array  $items The array to modify.
	 * @param string $path  Path using dot notation.
	 * @param mixed  $value Value to set.
	 *
	 * @return array The modified array.
	 */
	public static function set( array $items, string $path, $value ): array {
		$keys    = explode( '.', $path );
		$current = &$items;

		foreach ( $keys as $key ) {
			if ( ! is_array( $current ) ) {
				$current = [];
			}
			$current = &$current[ $key ];
		}

		$current = $value;

		return $items;
	}

	/**
	 * Check if a nested key exists in an array using "dot" notation.
	 *
	 * @param array  $items The array to check.
	 * @param string $path  Path using dot notation.
	 *
	 * @return bool True if the nested key exists, false otherwise.
	 */
	public static function has( array $items, string $path ): bool {
		if ( isset( $items[ $path ] ) ) {
			return true;
		}

		$keys = explode( '.', $path );
		foreach ( $keys as $key ) {
			if ( ! is_array( $items ) || ! array_key_exists( $key, $items ) ) {
				return false;
			}
			$items = $items[ $key ];
		}

		return true;
	}

	/**
	 * Get a value from an array trying multiple keys in order.
	 *
	 * Supports dot notation for nested arrays.
	 *
	 * @param array $items    The array to search.
	 * @param array $keys     Keys to try in order (supports dot notation).
	 * @param mixed $fallback Default value if no key is found.
	 *
	 * @return mixed The first found value or default.
	 */
	public static function get_first( array $items, array $keys, $fallback = null ) {
		foreach ( $keys as $key ) {
			$value = self::get( $items, $key );
			if ( $value !== null ) {
				return $value;
			}
		}

		return $fallback;
	}

	/** Sorting Operations ********************************************************/

	/**
	 * Sort an array of numeric values, dropping anything that is not a number.
	 *
	 * Numeric strings are kept and converted. Zero and negatives are numbers
	 * too: an earlier version ran everything through absint(), which turned
	 * -2 into 2 and threw 0 away -- and was a WordPress function in a library
	 * that otherwise has no such dependency.
	 *
	 * @param array $items      The array to sort and filter.
	 * @param bool  $descending Whether to sort in descending order. Default false.
	 *
	 * @return array<int|float> The sorted numbers, as a list.
	 */
	public static function sort_numeric( array $items, bool $descending = false ): array {
		$items = array_map(
			static fn( $item ) => $item + 0,
			array_filter( $items, 'is_numeric' )
		);

		if ( $descending ) {
			rsort( $items, SORT_NUMERIC );
		} else {
			sort( $items, SORT_NUMERIC );
		}

		return $items;
	}

	/**
	 * Sort an array alphabetically.
	 *
	 * @param array $items      The array to sort.
	 * @param bool  $descending Whether to sort in descending order. Default false.
	 * @param int   $flags      Sorting flags. Default is SORT_REGULAR.
	 *
	 * @return array The sorted array.
	 */
	public static function sort_alphabetic( array $items, bool $descending = false, int $flags = SORT_REGULAR ): array {
		if ( $descending ) {
			arsort( $items, $flags );
		} else {
			asort( $items, $flags );
		}

		return array_values( $items );
	}

	/**
	 * Sort an array by key.
	 *
	 * @param array $items      The array to sort.
	 * @param bool  $descending Whether to sort in descending order. Default false.
	 * @param int   $flags      Sorting flags. Default is SORT_REGULAR.
	 *
	 * @return array The sorted array.
	 */
	public static function sort_by_key( array $items, bool $descending = false, int $flags = SORT_REGULAR ): array {
		if ( $descending ) {
			krsort( $items, $flags );
		} else {
			ksort( $items, $flags );
		}

		return $items;
	}

	/**
	 * Sort a multidimensional array by a specific key.
	 *
	 * A row without the key sorts as null, which is before everything.
	 * array_column() was used to build the sort column, and it skips rows
	 * that lack the key -- leaving a column shorter than the array, which
	 * array_multisort() rejects with a ValueError.
	 *
	 * @param array  $items      The array to sort.
	 * @param string $key        The key to sort by.
	 * @param bool   $descending Whether to sort in descending order. Default false.
	 *
	 * @return array The sorted array.
	 */
	public static function sort_by_column( array $items, string $key, bool $descending = false ): array {
		if ( [] === $items ) {
			return [];
		}

		$column = array_map( static fn( $row ) => self::column( $row, $key ), $items );

		array_multisort( $column, $descending ? SORT_DESC : SORT_ASC, $items );

		return $items;
	}

	/** Data Processing ************************************************************/

	/**
	 * Group an array of associative arrays (or objects) by a specified key.
	 *
	 * Rows without the key, or whose value cannot be an array key, are
	 * grouped together under ''.
	 *
	 * @param array  $items The rows to group.
	 * @param string $key   The key to group by.
	 *
	 * @return array The grouped array.
	 */
	public static function group_by( array $items, string $key ): array {
		$groups = [];

		foreach ( $items as $item ) {
			$value = self::column( $item, $key );
			$group = is_scalar( $value ) ? (string) $value : '';

			$groups[ $group ][] = $item;
		}

		return $groups;
	}

	/**
	 * Pluck an array of values from an array.
	 *
	 * A row without the key contributes null, rather than a warning.
	 *
	 * @param array  $items The array to pluck from.
	 * @param string $key   The key to pluck.
	 *
	 * @return array The plucked values.
	 */
	public static function pluck( array $items, string $key ): array {
		return array_map( static fn( $item ) => self::column( $item, $key ), $items );
	}

	/**
	 * Flatten a multidimensional array.
	 *
	 * @param array $items  The multidimensional array.
	 * @param bool  $unique Whether to return unique values. Default false.
	 *
	 * @return array The flattened values, as a list.
	 */
	public static function flatten( array $items, bool $unique = false ): array {
		$flat_array = [];
		array_walk_recursive( $items, function ( $item ) use ( &$flat_array ) {
			$flat_array[] = $item;
		} );

		// array_unique() keeps the keys of the survivors, so the result had
		// gaps in it and json_encode() turned it into an object.
		return $unique ? array_values( array_unique( $flat_array ) ) : $flat_array;
	}

	/** Array Manipulation ********************************************************/

	/**
	 * Insert elements after a specific key in an array.
	 *
	 * For string-keyed arrays. The addition is merged by key, so an element
	 * whose key already exists in the array replaces nothing and is dropped.
	 *
	 * @param array  $items    The original array.
	 * @param string $key      The key to insert after.
	 * @param array  $addition The new element(s) to insert.
	 *
	 * @return array The updated array.
	 */
	public static function insert_after( array $items, string $key, array $addition ): array {
		$position = array_search( self::normalize_key( $key ), array_keys( $items ), true );

		if ( $position === false ) {
			$position = count( $items );
		} else {
			$position += 1;
		}

		return array_slice( $items, 0, $position, true ) +
				$addition +
				array_slice( $items, $position, null, true );
	}

	/**
	 * Insert elements before a specific key in an array.
	 *
	 * For string-keyed arrays. The addition is merged by key, so an element
	 * whose key already exists in the array replaces nothing and is dropped.
	 *
	 * @param array  $items    The original array.
	 * @param string $key      The key to insert before.
	 * @param array  $addition The new element(s) to insert.
	 *
	 * @return array The updated array.
	 */
	public static function insert_before( array $items, string $key, array $addition ): array {
		$position = array_search( self::normalize_key( $key ), array_keys( $items ), true );

		if ( $position === false ) {
			$position = 0;
		}

		return array_slice( $items, 0, $position, true ) +
				$addition +
				array_slice( $items, $position, null, true );
	}

	/**
	 * Shuffle an array.
	 *
	 * @param array $items The array to shuffle.
	 *
	 * @return array The shuffled array.
	 */
	public static function shuffle( array $items ): array {
		shuffle( $items );

		return $items;
	}

	/** Array Comparison ***********************************************************/

	/**
	 * Check if elements in array1 exist in array2 with configurable matching criteria.
	 *
	 * @param array $array1    The first array to compare.
	 * @param array $array2    The second array to compare against.
	 * @param bool  $match_all Whether to check if ALL elements match (true) or ANY elements match (false). Default
	 *                         true.
	 *
	 * @return bool True if the matching criteria is met, false otherwise.
	 */
	public static function has_matches( array $array1, array $array2, bool $match_all = true ): bool {
		$intersection = array_intersect( $array1, $array2 );

		if ( $match_all ) {
			return count( $array1 ) === count( $intersection );
		}

		return ! empty( $intersection );
	}

	/**
	 * Check if all elements in array1 exist in array2.
	 *
	 * @param array $array1 The first array to compare.
	 * @param array $array2 The second array to compare against.
	 *
	 * @return bool True if all elements in array1 exist in array2.
	 */
	public static function has_all_matches( array $array1, array $array2 ): bool {
		return count( $array1 ) === count( array_intersect( $array1, $array2 ) );
	}

	/**
	 * Check if any elements in array1 exist in array2.
	 *
	 * @param array $array1 The first array to compare.
	 * @param array $array2 The second array to compare against.
	 *
	 * @return bool True if any elements match between the arrays.
	 */
	public static function has_any_matches( array $array1, array $array2 ): bool {
		return ! empty( array_intersect( $array1, $array2 ) );
	}

	/** Conversion Operations *****************************************************/

	/**
	 * Convert an array to a delimited string.
	 *
	 * Numbers and booleans are cast; a nested array is JSON-encoded rather
	 * than rendered as the word "Array".
	 *
	 * @param array  $items     The input array.
	 * @param string $delimiter The delimiter to use between array elements. Default is ','.
	 * @param string $wrapper   Optional wrapper for each element. Default is empty.
	 * @param bool   $trim      Whether to trim each element. Default is true.
	 *
	 * @return string The resulting delimited string.
	 */
	public static function to_string( array $items, string $delimiter = ',', string $wrapper = '', bool $trim = true ): string {
		$result = array_map( function ( $item ) use ( $wrapper, $trim ) {
			$item = is_scalar( $item ) || null === $item ? (string) $item : (string) json_encode( $item );
			$item = $trim ? trim( $item ) : $item;

			return $wrapper . $item . $wrapper;
		}, $items );

		return implode( $delimiter, $result );
	}

	/** WordPress-Specific Helpers ************************************************/

	/**
	 * Convert a key-value array to options format (value/label pairs).
	 *
	 * Supports nested arrays when a label_key is provided. A nested array
	 * with no usable label falls back to its key rather than the word
	 * "Array".
	 *
	 * @param array  $items     The key-value array to convert.
	 * @param string $label_key The key to use for the label when values are arrays.
	 *
	 * @return array<array{value: string, label: string}> Array of value/label pairs for select fields.
	 */
	public static function to_options( array $items, string $label_key = '' ): array {
		$options = [];

		foreach ( $items as $key => $value ) {
			if ( is_array( $value ) ) {
				$value = $value[ $label_key ] ?? $key;
			}
			$options[] = [
				'value' => (string) $key,
				'label' => (string) $value,
			];
		}

		return $options;
	}

	/**
	 * Convert options format (value/label pairs) to key-value array.
	 *
	 * @param array $options Array of value/label pairs from select fields.
	 *
	 * @return array The converted key-value array.
	 */
	public static function from_options( array $options ): array {
		$items = [];
		foreach ( $options as $option ) {
			if ( isset( $option['value'] ) && isset( $option['label'] ) ) {
				$items[ $option['value'] ] = $option['label'];
			}
		}

		return $items;
	}

	/**
	 * Check if a value exists in an array, compared strictly.
	 *
	 * This used to flip the array and look the needle up as a key, which was
	 * described as O(1) but flips the whole array first, and only works for
	 * values that can be keys: a float, a bool, null or an array as either
	 * the needle or an element was a warning, a deprecation or a TypeError.
	 *
	 * @param array $items  The array to search.
	 * @param mixed $needle The value to search for.
	 *
	 * @return bool True if the value exists in the array.
	 */
	public static function contains( array $items, mixed $needle ): bool {
		return in_array( $needle, $items, true );
	}

	/**
	 * Read one column from a row that may be an array or an object.
	 *
	 * @param mixed  $row The row.
	 * @param string $key The column.
	 *
	 * @return mixed The value, or null if the row has no such column.
	 */
	private static function column( $row, string $key ) {
		if ( is_array( $row ) ) {
			return $row[ $key ] ?? null;
		}

		if ( is_object( $row ) ) {
			return $row->$key ?? null;
		}

		return null;
	}

	/**
	 * Normalise an array key the way PHP itself does.
	 *
	 * A numeric string key becomes an integer when it is stored, so
	 * array_keys() answers with an int for a key written as '0'. Searching
	 * strictly for the string would miss it; searching loosely would match
	 * things it should not. Converting the needle the same way PHP converted
	 * the key gives a strict search the right thing to look for.
	 *
	 * @param string $key The key.
	 *
	 * @return int|string
	 */
	private static function normalize_key( string $key ) {
		return ( (string) (int) $key === $key ) ? (int) $key : $key;
	}
}
