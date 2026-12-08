<?php
/**
 * Global helper names.
 *
 * @package Shotcowboystyle\RegisterImporters
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterImporters\Tests;

use PHPUnit\Framework\TestCase;

/**
 * The helpers are global functions, so their names share a namespace with
 * WordPress core. This library once declared get_importers(), which core
 * also declares without a function_exists() guard in
 * wp-admin/includes/import.php: whichever loaded second fatals, and on
 * Tools > Import it was core.
 */
final class FunctionsTest extends TestCase {

	public function test_helpers_avoid_core_function_names(): void {
		$this->assertTrue( function_exists( 'get_importer' ) );
		$this->assertTrue( function_exists( 'register_importers' ) );
		$this->assertTrue( function_exists( 'get_importers_url' ) );

		// Core-owned names this library must never declare.
		$this->assertFalse( function_exists( 'get_importers' ) );
		$this->assertFalse( function_exists( 'register_importer' ) );
	}
}
