<?php
/**
 * Global helper tests.
 *
 * @package Shotcowboystyle\Countries
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Countries\Tests;

use PHPUnit\Framework\TestCase;

/**
 * The ten global functions, which are what a theme template actually calls.
 *
 * They are declared in a Composer `files` entry that returns early without
 * ABSPATH, and each one forwards to a static method. A wrapper pointing at the
 * wrong method still returns a country, just not the right sort of answer.
 */
final class FunctionsTest extends TestCase {

	/**
	 * All ten are declared.
	 */
	public function test_the_helpers_are_declared(): void {
		foreach (
			[
				'get_country_name',
				'get_country_flag',
				'get_country_continent',
				'sanitize_country_code',
				'get_country_options',
				'render_country',
				'get_regions',
				'get_region_name',
				'country_has_regions',
				'sanitize_region_code',
			] as $function
		) {
			$this->assertTrue( function_exists( $function ), sprintf( '%s() was never declared.', $function ) );
		}
	}

	/**
	 * Each one forwards to the method it names.
	 */
	public function test_each_helper_forwards_correctly(): void {
		$this->assertSame( 'United Kingdom', get_country_name( 'GB' ) );
		$this->assertSame( "\u{1F1EC}\u{1F1E7}", get_country_flag( 'GB' ) );
		$this->assertSame( 'Europe', get_country_continent( 'GB' ) );
		$this->assertSame( 'GB', sanitize_country_code( ' gb ' ) );
		$this->assertNull( sanitize_country_code( 'ZZ' ) );
	}

	/**
	 * The options helper hands back the whole table, for a dropdown.
	 */
	public function test_the_options_helper_returns_the_table(): void {
		$options = get_country_options();

		$this->assertCount( 250, $options );
		$this->assertSame( 'United Kingdom', $options['GB'] );
	}

	/**
	 * The render helper passes its flags through.
	 */
	public function test_the_render_helper_passes_its_arguments(): void {
		$this->assertSame( "\u{1F1EC}\u{1F1E7} United Kingdom", render_country( 'GB' ) );
		$this->assertSame( 'United Kingdom', render_country( 'GB', false ) );
		$this->assertSame( "\u{1F1EC}\u{1F1E7}", render_country( 'GB', true, false ) );
		$this->assertNull( render_country( '' ) );
	}

	/**
	 * The region helpers forward, and carry both codes through.
	 */
	public function test_the_region_helpers_forward_correctly(): void {
		$this->assertSame( 'Ontario', get_region_name( 'CA', 'on' ) );
		$this->assertSame( 'Ontario', get_regions( 'ca' )['ON'] );
		$this->assertSame( [], get_regions( 'GB' ) );
		$this->assertTrue( country_has_regions( 'CA' ) );
		$this->assertFalse( country_has_regions( 'GB' ) );
		$this->assertSame( 'ON', sanitize_region_code( 'CA', ' on ' ) );
		$this->assertNull( sanitize_region_code( 'CA', 'ZZ' ) );
	}
}
