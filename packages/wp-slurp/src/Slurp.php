<?php
/**
 * Slurp
 *
 * Includes every PHP file in a directory, in a fixed order.
 *
 * @package     Shotcowboystyle\Slurp
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Slurp;

/**
 * Class Slurp
 *
 * A plugin that grows past a handful of files ends up with a bootstrap listing
 * every one of them by hand. This replaces that list with the directory.
 */
class Slurp {

	/**
	 * Filenames never included.
	 *
	 * index.php is the silence-is-golden stub that sits in every directory to
	 * stop the server listing it. Including it is harmless but pointless.
	 *
	 * @since 1.0.0
	 * @var array
	 */
	public const SKIP = [ 'index.php' ];

	/**
	 * Include every PHP file in a directory.
	 *
	 * Files are sorted by name before being required, which is the whole point.
	 * Directory order is whatever the filesystem hands back -- creation order on
	 * ext4, hashed on others -- so a class that extends another in the same
	 * directory loads cleanly on one machine and fatals on the next. Sorting
	 * makes the order a property of the names, which you control.
	 *
	 * Files are required, so anything with side effects at file scope runs at
	 * the moment this is called. Declare classes and functions here, and hook
	 * from a bootstrap that runs afterwards.
	 *
	 * @param string $dir       Absolute path to the directory.
	 * @param bool   $recursive Descend into subdirectories. Each directory's
	 *                          own files are still loaded in name order.
	 *
	 * @return array Absolute paths of the files that were included, in order.
	 * @since 1.0.0
	 */
	public static function dir( string $dir, bool $recursive = false ): array {
		$loaded = [];

		foreach ( self::files( $dir, $recursive ) as $file ) {
			require_once $file;
			$loaded[] = $file;
		}

		return $loaded;
	}

	/**
	 * Include every PHP file in several directories, in the order given.
	 *
	 * @param array $dirs      Absolute paths.
	 * @param bool  $recursive Descend into subdirectories.
	 *
	 * @return array Absolute paths of the files that were included, in order.
	 * @since 1.0.0
	 */
	public static function dirs( array $dirs, bool $recursive = false ): array {
		$loaded = [];

		foreach ( $dirs as $dir ) {
			$loaded = array_merge( $loaded, self::dir( (string) $dir, $recursive ) );
		}

		return $loaded;
	}

	/**
	 * The PHP files a directory would contribute, sorted, without including them.
	 *
	 * Useful for asserting what a bootstrap will load without running it.
	 *
	 * @param string $dir       Absolute path to the directory.
	 * @param bool   $recursive Descend into subdirectories.
	 *
	 * @return array Absolute paths, sorted.
	 * @since 1.0.0
	 */
	public static function files( string $dir, bool $recursive = false ): array {
		$dir = rtrim( $dir, '/\\' );

		if ( '' === $dir || ! is_dir( $dir ) || ! is_readable( $dir ) ) {
			return [];
		}

		/*
		 * scandir(), not glob(). glob() reads its pattern, and the directory
		 * is part of the pattern: a path with a bracket in it -- "Sites [old]"
		 * -- becomes a character class, matches nothing, and the plugin
		 * silently loads no files at all. scandir() takes the path literally.
		 */
		$entries = scandir( $dir, SCANDIR_SORT_NONE );

		if ( false === $entries ) {
			return [];
		}

		$files          = [];
		$subdirectories = [];

		foreach ( $entries as $entry ) {
			// Dot entries: '.', '..', and hidden files, which glob() also skipped.
			if ( '' === $entry || '.' === $entry[0] ) {
				continue;
			}

			$path = $dir . '/' . $entry;

			if ( is_dir( $path ) ) {
				$subdirectories[] = $path;
				continue;
			}

			if ( str_ends_with( $entry, '.php' ) && ! in_array( $entry, self::SKIP, true ) && is_file( $path ) ) {
				$files[] = $path;
			}
		}

		/*
		 * The ordering is the one guarantee this class makes, so it is stated
		 * rather than inherited from whatever the directory listing returns.
		 * The original implementation used DirectoryIterator, which does not
		 * sort: on APFS it returns creation order, so files loaded in whatever
		 * order they happened to be written.
		 */
		sort( $files, SORT_STRING );

		if ( ! $recursive ) {
			return $files;
		}

		sort( $subdirectories, SORT_STRING );

		foreach ( $subdirectories as $subdirectory ) {
			$files = array_merge( $files, self::files( $subdirectory, true ) );
		}

		return $files;
	}
}
