<?php
/**
 * Country helpers on a lookup response.
 *
 * @package Shotcowboystyle\IPInfo
 */

declare( strict_types=1 );

namespace Shotcowboystyle\IPInfo\Tests;

use Shotcowboystyle\IPInfo\Response;
use PHPUnit\Framework\TestCase;

/**
 * Response called Locations:: without importing it from Utils, so every
 * country helper resolved to the nonexistent Shotcowboystyle\IPInfo\Locations
 * and fataled on first use.
 */
final class ResponseTest extends TestCase {

	public function test_country_helpers_resolve_through_locations(): void {
		$response = new Response( array( 'ip' => '81.2.69.142', 'country' => 'GB' ) );

		$this->assertSame( 'United Kingdom', $response->get_country_name() );
		$this->assertNotNull( $response->get_country_flag() );
		$this->assertNotNull( $response->get_country_currency() );
		$this->assertNotNull( $response->get_continent() );
		$this->assertFalse( $response->is_eu() );

		$this->assertTrue( ( new Response( array( 'country' => 'DE' ) ) )->is_eu() );
	}

	public function test_no_country_means_no_lookup(): void {
		$response = new Response( array( 'ip' => '81.2.69.142' ) );

		$this->assertNull( $response->get_country_name() );
		$this->assertFalse( $response->is_eu() );
	}
}
