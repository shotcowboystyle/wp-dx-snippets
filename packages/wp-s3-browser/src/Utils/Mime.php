<?php
/**
 * Mime Utility Class
 *
 * Simple MIME type and extension handling for S3 uploads.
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
 * Class Mime
 *
 * Simple MIME type operations
 */
class Mime {

	/**
	 * Get WordPress allowed MIME types
	 *
	 * @param string|null $context Optional context for filtering (e.g., 'woocommerce', 'edd')
	 *
	 * @return array Array of allowed MIME types
	 */
	public static function get_allowed_types( ?string $context = null ): array {
		$wp_mime_types = get_allowed_mime_types();

		// Apply context-specific filter if context provided
		if ( $context ) {
			$wp_mime_types = apply_filters(
				"s3_browser_allowed_mime_types_{$context}",
				$wp_mime_types
			);
		}

		return $wp_mime_types;
	}

	/**
	 * Get allowed file extensions (derived from MIME types)
	 *
	 * @param string|null $context Optional context for filtering
	 *
	 * @return array Array of allowed file extensions
	 */
	public static function get_allowed_extensions( ?string $context = null ): array {
		$mime_types = self::get_allowed_types( $context );
		$extensions = [];

		foreach ( array_keys( $mime_types ) as $ext ) {
			// Handle multiple extensions (e.g., "jpg|jpeg|jpe")
			$ext_parts = explode( '|', $ext );
			foreach ( $ext_parts as $extension ) {
				$extensions[] = strtolower( trim( $extension ) );
			}
		}

		return array_unique( $extensions );
	}

	/**
	 * Check if a filename has an allowed extension
	 *
	 * @param string      $filename Filename to check
	 * @param string|null $context  Optional context for filtering
	 *
	 * @return bool True if extension is allowed
	 */
	public static function is_allowed_extension( string $filename, ?string $context = null ): bool {
		$allowed_extensions = self::get_allowed_extensions( $context );
		$extension          = strtolower( pathinfo( $filename, PATHINFO_EXTENSION ) );

		return in_array( $extension, $allowed_extensions, true );
	}
}
