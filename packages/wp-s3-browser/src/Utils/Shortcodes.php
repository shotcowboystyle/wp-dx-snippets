<?php
/**
 * Shortcodes Utility Class
 *
 * @package     Shotcowboystyle\S3\Utils
 * @copyright   Copyright (c) 2025, Shotcowboystyle Limited
 * @license     GPL2+
 * @version     1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\S3\Utils;

/**
 * Class Shortcodes
 */
class Shortcodes {

	/**
	 * Check if a path contains shortcodes
	 *
	 * @param string $path Path to check
	 *
	 * @return bool
	 */
	public static function has( string $path ): bool {
		return str_contains( $path, '[' ) && str_contains( $path, ']' );
	}
}
