<?php
/**
 * Response tests.
 *
 * @package Shotcowboystyle\MapsCo\Geocoding
 */

declare( strict_types=1 );

namespace Shotcowboystyle\MapsCo\Geocoding\Tests;

use Shotcowboystyle\MapsCo\Geocoding\Response;
use PHPUnit\Framework\TestCase;

/**
 * Covers Response.
 */
final class ResponseTest extends TestCase {

	/**
	 * One decoded Maps.co result.
	 *
	 * Named record(), not result(): TestCase::result() is final.
	 *
	 * @param array $overrides Merged over the defaults.
	 *
	 * @return array
	 */
	private function record( array $overrides = [] ): array {
		return $overrides + json_decode( mc_ok_reverse()['body'], true ) + [
			'boundingbox' => [ '51.5032', '51.5035', '-0.1278', '-0.1274' ],
			'class'       => 'office',
			'type'        => 'government',
			'importance'  => 0.85,
		];
	}

	/**
	 * Nominatim sends lat and lon as strings; they come back as floats.
	 *
	 * A string latitude silently breaks any arithmetic done on it downstream.
	 *
	 * @return void
	 */
	public function test_coordinates_are_floats(): void {
		$response = new Response( $this->record() );

		$this->assertSame( 51.5033635, $response->get_latitude() );
		$this->assertSame( -0.1276248, $response->get_longitude() );
		$this->assertSame(
			[ 'latitude' => 51.5033635, 'longitude' => -0.1276248 ],
			$response->get_coordinates()
		);
	}

	/**
	 * A result with no coordinates yields null rather than zeroes.
	 *
	 * Zeroes would place the address in the Gulf of Guinea, and a distance
	 * check against it would read as thousands of miles out.
	 *
	 * @return void
	 */
	public function test_missing_coordinates(): void {
		$response = new Response( [ 'display_name' => 'Somewhere' ] );

		$this->assertNull( $response->get_latitude() );
		$this->assertNull( $response->get_longitude() );
		$this->assertNull( $response->get_coordinates() );
	}

	/**
	 * The OSM identifiers and display name are exposed.
	 *
	 * @return void
	 */
	public function test_osm_fields(): void {
		$response = new Response( $this->record() );

		$this->assertSame( 331726558, $response->get_place_id() );
		$this->assertSame( 'way', $response->get_osm_type() );
		$this->assertSame( 1234567, $response->get_osm_id() );
		$this->assertStringContainsString( 'Downing Street', (string) $response->get_display_name() );
	}

	/**
	 * The bounding box is parsed from Nominatim's four strings.
	 *
	 * @return void
	 */
	public function test_bounding_box(): void {
		$response = new Response( $this->record() );

		$this->assertTrue( $response->has_bounding_box() );

		$box = $response->get_bounding_box();

		$this->assertEqualsWithDelta( 51.5032, $box['min_lat'], 0.0001 );
		$this->assertEqualsWithDelta( 51.5035, $box['max_lat'], 0.0001 );
	}

	/**
	 * No bounding box is reported as absent, not as a zero-sized one.
	 *
	 * @return void
	 */
	public function test_missing_bounding_box(): void {
		$response = new Response( [ 'lat' => '1', 'lon' => '1' ] );

		$this->assertFalse( $response->has_bounding_box() );
		$this->assertNull( $response->get_bounding_box() );
		$this->assertNull( $response->get_bounding_box_dimensions() );
	}

	/**
	 * Bounding box dimensions come out in the requested unit.
	 *
	 * @return void
	 */
	public function test_bounding_box_dimensions(): void {
		$response = new Response( $this->record() );

		$km = $response->get_bounding_box_dimensions( 'km' );

		$this->assertIsArray( $km );
		$this->assertGreaterThan( 0.0, $km['width'] );
		$this->assertGreaterThan( 0.0, $km['height'] );
	}

	/**
	 * Map links are built for each provider, and carry the coordinates.
	 *
	 * @return void
	 */
	public function test_map_urls(): void {
		$response = new Response( $this->record() );
		$urls     = $response->get_map_urls();

		$this->assertNotEmpty( $urls );

		foreach ( $urls as $provider => $url ) {
			$this->assertStringContainsString( '51.5033635', (string) $url, $provider );
		}

		$this->assertStringContainsString( 'google.com', (string) $response->get_google_maps_url() );
		$this->assertStringContainsString( 'openstreetmap.org', (string) $response->get_openstreetmap_url() );
	}

	/**
	 * With no coordinates there are no map links to build.
	 *
	 * @return void
	 */
	public function test_map_urls_without_coordinates(): void {
		$response = new Response( [ 'display_name' => 'Somewhere' ] );

		$this->assertNull( $response->get_google_maps_url() );
	}

	/**
	 * The OSM classification is exposed.
	 *
	 * @return void
	 */
	public function test_classification(): void {
		$response = new Response( $this->record() );

		$this->assertSame( 'office', $response->get_class() );
		$this->assertSame( 'government', $response->get_type() );
		$this->assertSame( 0.85, $response->get_importance() );
	}

	/**
	 * An empty result reads as empty rather than throwing.
	 *
	 * @return void
	 */
	public function test_empty_result(): void {
		$response = new Response( [] );

		$this->assertNull( $response->get_display_name() );
		$this->assertNull( $response->get_place_id() );
		$this->assertNull( $response->get_coordinates() );
		$this->assertFalse( $response->has_bounding_box() );
	}

}
