<?php
/**
 * Operators Class
 *
 * Provides operator definitions for different field types.
 *
 * @package     Shotcowboystyle\Conditions
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Conditions;

/**
 * Class Operators
 *
 * Manages operators for different condition types.
 */
class Operators {

	/** -------------------------------------------------------------------------
	 * Core Comparison Operators
	 * ------------------------------------------------------------------------ */

	/**
	 * Equality operators (single value).
	 *
	 * @return array<string, string>
	 */
	public static function equality(): array {
		return [
			'==' => __( 'Is', 'shotcowboystyle' ),
			'!=' => __( 'Is not', 'shotcowboystyle' ),
		];
	}

	/**
	 * Numeric comparison operators.
	 *
	 * @return array<string, string>
	 */
	public static function numeric(): array {
		return [
			'==' => __( 'Equal to', 'shotcowboystyle' ),
			'!=' => __( 'Not equal to', 'shotcowboystyle' ),
			'>'  => __( 'Greater than', 'shotcowboystyle' ),
			'<'  => __( 'Less than', 'shotcowboystyle' ),
			'>=' => __( 'Greater than or equal to', 'shotcowboystyle' ),
			'<=' => __( 'Less than or equal to', 'shotcowboystyle' ),
		];
	}

	/**
	 * Boolean operators.
	 *
	 * @return array<string, string>
	 */
	public static function boolean(): array {
		return [
			'yes' => __( 'Yes', 'shotcowboystyle' ),
			'no'  => __( 'No', 'shotcowboystyle' ),
		];
	}

	/** -------------------------------------------------------------------------
	 * Text Operators
	 * ------------------------------------------------------------------------ */

	/**
	 * Text comparison operators.
	 *
	 * @return array<string, string>
	 */
	public static function text(): array {
		return [
			'=='           => __( 'Equals', 'shotcowboystyle' ),
			'!='           => __( 'Does not equal', 'shotcowboystyle' ),
			'contains'     => __( 'Contains', 'shotcowboystyle' ),
			'not_contains' => __( 'Does not contain', 'shotcowboystyle' ),
			'starts_with'  => __( 'Starts with', 'shotcowboystyle' ),
			'ends_with'    => __( 'Ends with', 'shotcowboystyle' ),
		];
	}

	/**
	 * Text comparison operators with regex support.
	 *
	 * @return array<string, string>
	 */
	public static function text_advanced(): array {
		return array_merge( self::text(), [
			'regex' => __( 'Matches pattern', 'shotcowboystyle' ),
		] );
	}

	/** -------------------------------------------------------------------------
	 * Collection Operators (Arrays/Multi-select)
	 * ------------------------------------------------------------------------ */

	/**
	 * Collection operators for checking membership.
	 *
	 * Used for: select (multiple), post, term, ajax types.
	 *
	 * @return array<string, string>
	 */
	public static function collection(): array {
		return [
			'any'  => __( 'Is any of', 'shotcowboystyle' ),
			'none' => __( 'Is none of', 'shotcowboystyle' ),
			'all'  => __( 'Is all of', 'shotcowboystyle' ),
		];
	}

	/**
	 * Collection operators without "all" option.
	 *
	 * Used when "all" doesn't make logical sense (e.g., user type).
	 *
	 * @return array<string, string>
	 */
	public static function collection_any_none(): array {
		return [
			'any'  => __( 'Is any of', 'shotcowboystyle' ),
			'none' => __( 'Is none of', 'shotcowboystyle' ),
		];
	}

	/**
	 * Contains operators for presence checking.
	 *
	 * Used for checking if something contains/has a value.
	 * Example: "Has shortcode", "Has block", "Contains tag".
	 *
	 * @return array<string, string>
	 */
	public static function contains(): array {
		return [
			'==' => __( 'Contains', 'shotcowboystyle' ),
			'!=' => __( 'Does not contain', 'shotcowboystyle' ),
		];
	}

	/** -------------------------------------------------------------------------
	 * Date/Time Operators
	 * ------------------------------------------------------------------------ */

	/**
	 * Date comparison operators.
	 *
	 * @return array<string, string>
	 */
	public static function date(): array {
		return [
			'==' => __( 'Is', 'shotcowboystyle' ),
			'!=' => __( 'Is not', 'shotcowboystyle' ),
			'>'  => __( 'Is after', 'shotcowboystyle' ),
			'<'  => __( 'Is before', 'shotcowboystyle' ),
			'>=' => __( 'Is on or after', 'shotcowboystyle' ),
			'<=' => __( 'Is on or before', 'shotcowboystyle' ),
		];
	}

	/**
	 * Time comparison operators.
	 *
	 * @return array<string, string>
	 */
	public static function time(): array {
		return [
			'==' => __( 'Is', 'shotcowboystyle' ),
			'!=' => __( 'Is not', 'shotcowboystyle' ),
			'>'  => __( 'Is after', 'shotcowboystyle' ),
			'<'  => __( 'Is before', 'shotcowboystyle' ),
		];
	}

	/** -------------------------------------------------------------------------
	 * Pattern Matching Operators
	 * ------------------------------------------------------------------------ */

	/**
	 * IP address operators.
	 *
	 * Supports exact match, CIDR notation, and wildcards.
	 *
	 * @return array<string, string>
	 */
	public static function ip(): array {
		return [
			'ip_match'     => __( 'Matches', 'shotcowboystyle' ),
			'ip_not_match' => __( 'Does not match', 'shotcowboystyle' ),
		];
	}

	/**
	 * Email address operators.
	 *
	 * Supports full email, @domain.com, .tld, and partial domain matching.
	 *
	 * @return array<string, string>
	 */
	public static function email(): array {
		return [
			'email_match'     => __( 'Matches', 'shotcowboystyle' ),
			'email_not_match' => __( 'Does not match', 'shotcowboystyle' ),
		];
	}

	/**
	 * Tags/pattern operators - all matching modes.
	 *
	 * @return array<string, string>
	 */
	public static function tags(): array {
		return [
			'any_exact'     => __( 'Is any of', 'shotcowboystyle' ),
			'none_exact'    => __( 'Is none of', 'shotcowboystyle' ),
			'any_contains'  => __( 'Contains any of', 'shotcowboystyle' ),
			'none_contains' => __( 'Contains none of', 'shotcowboystyle' ),
			'any_starts'    => __( 'Starts with any of', 'shotcowboystyle' ),
			'none_starts'   => __( 'Starts with none of', 'shotcowboystyle' ),
			'any_ends'      => __( 'Ends with any of', 'shotcowboystyle' ),
			'none_ends'     => __( 'Ends with none of', 'shotcowboystyle' ),
		];
	}

	/**
	 * Tags operators - suffix matching only (ends with).
	 *
	 * Common use case for domain matching.
	 *
	 * @return array<string, string>
	 */
	public static function tags_ends(): array {
		return [
			'any_ends'  => __( 'Ends with any of', 'shotcowboystyle' ),
			'none_ends' => __( 'Ends with none of', 'shotcowboystyle' ),
		];
	}

	/**
	 * Tags operators - exact matching only.
	 *
	 * Used for identifiers (ASN, codes, IDs) where partial matching doesn't apply.
	 *
	 * Convince helper method, not passed in the JS
	 *
	 * @return array<string, string>
	 */
	public static function tags_exact(): array {
		return [
			'any_exact'  => __( 'Is any of', 'shotcowboystyle' ),
			'none_exact' => __( 'Is none of', 'shotcowboystyle' ),
		];
	}

	/** -------------------------------------------------------------------------
	 * Type Resolution
	 * ------------------------------------------------------------------------ */

	/**
	 * Get operators for a specific field type.
	 *
	 * @param string $type     The field type.
	 * @param bool   $multiple Whether multiple selection is enabled.
	 *
	 * @return array<string, string>
	 */
	public static function for_type( string $type, bool $multiple = false ): array {
		return match ( $type ) {
			'number', 'number_unit' => self::numeric(),
			'text_unit' => self::text(),
			'boolean' => self::boolean(),
			'date' => self::date(),
			'time' => self::time(),
			'ip' => self::ip(),
			'email' => self::email(),
			'tags' => self::tags(),
			'select', 'post', 'term', 'ajax' => $multiple ? self::collection() : self::equality(),
			'user' => $multiple ? self::collection_any_none() : self::equality(),
			default => self::text(),
		};
	}

	/**
	 * Get all operators grouped by type.
	 *
	 * Used for passing to JavaScript.
	 *
	 * @return array<string, array<string, string>>
	 */
	public static function get_all(): array {
		return [
			'text'             => self::text(),
			'text_advanced'    => self::text_advanced(),
			'number'           => self::numeric(),
			'boolean'          => self::boolean(),
			'date'             => self::date(),
			'time'             => self::time(),
			'ip'               => self::ip(),
			'email'            => self::email(),
			'tags'             => self::tags(),
			'tags_ends'        => self::tags_ends(),
			'equality'         => self::equality(),
			'contains'         => self::contains(),
			'collection'       => self::collection(),
			'collection_basic' => self::collection_any_none(),
		];
	}
}
