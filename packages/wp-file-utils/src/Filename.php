<?php
/**
 * Filename
 *
 * @package     Shotcowboystyle\FileUtils
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL2+
 * @since       2.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\FileUtils;

/**
 * The name on the end of a path.
 *
 * Small on purpose. `sanitize_file_name()` and `wp_unique_filename()` are
 * core's and are better than anything here would be; what is left is the two
 * operations they do not cover, both of which come up when a store lets
 * somebody rename a download without re-uploading it.
 */
final class Filename {

	/**
	 * Swap a file's extension.
	 *
	 * @param string $filename  The name.
	 * @param string $extension The new extension, with or without its dot.
	 *
	 * @return string
	 */
	public static function with_extension( string $filename, string $extension ): string {
		$extension = ltrim( trim( $extension ), '.' );
		$base      = pathinfo( $filename, PATHINFO_FILENAME );

		return '' === $extension ? $base : $base . '.' . $extension;
	}

	/**
	 * Rename a file, keeping the extension it already had.
	 *
	 * Which is the whole point: a store letting somebody rename a download
	 * must not let them rename `invoice.pdf` to `invoice.php`, and must not
	 * make them retype `.pdf` either.
	 *
	 * The new name goes through sanitize_file_name(), so a name carrying a
	 * slash or a null byte comes back as a name.
	 *
	 * @param string $name     What to call it.
	 * @param string $original The file it is being renamed from.
	 * @param bool   $lower    Whether to lower-case the result.
	 *
	 * @return string
	 */
	public static function rename( string $name, string $original, bool $lower = false ): string {
		$extension = strtolower( (string) pathinfo( $original, PATHINFO_EXTENSION ) );
		$name      = sanitize_file_name( self::with_extension( $name, '' ) );

		if ( '' === $name ) {
			$name = (string) pathinfo( $original, PATHINFO_FILENAME );
		}

		if ( $lower ) {
			$name = strtolower( $name );
		}

		return '' === $extension ? $name : $name . '.' . $extension;
	}

	/**
	 * A file's extension, lower-cased.
	 *
	 * @param string $filename The name or path.
	 *
	 * @return string
	 */
	public static function extension( string $filename ): string {
		// Off the path, not the URL: a query string is not part of the name,
		// and `image.jpg?v=2` has an extension of `jpg?v=2` without this.
		return strtolower( (string) pathinfo( (string) strtok( $filename, '?#' ), PATHINFO_EXTENSION ) );
	}
}
