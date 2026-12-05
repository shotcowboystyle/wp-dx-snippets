<?php
/**
 * Client tests.
 *
 * @package Shotcowboystyle\MapsCo\Geocoding
 */

declare( strict_types=1 );

namespace Shotcowboystyle\MapsCo\Geocoding\Tests;

use Shotcowboystyle\MapsCo\Geocoding\Client;
use Shotcowboystyle\MapsCo\Geocoding\Response;
use PHPUnit\Framework\TestCase;
use WP_Error;

/**
 * Covers Client.
 */
final class ClientTest extends TestCase {

	/**
	 * @return void
	 */
	protected function setUp(): void {
		parent::setUp();
		mc_reset();
	}

	/**
	 * A geocode returns a Response.
	 *
	 * @return void
	 */
	public function test_geocode_returns_a_response(): void {
		mc_will_return( mc_ok() );

		$result = ( new Client( 'key' ) )->geocode( '10 Downing Street' );

		$this->assertInstanceOf( Response::class, $result );
		$this->assertSame( 51.5033635, $result->get_latitude() );
	}

	/**
	 * An empty address fails before any request is made.
	 *
	 * @return void
	 */
	public function test_empty_address_makes_no_request(): void {
		$result = ( new Client( 'key' ) )->geocode( '' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'invalid_address', $result->get_error_code() );
		$this->assertSame( 0, mc_request_count() );
	}

	/**
	 * The query and key reach the search endpoint.
	 *
	 * @return void
	 */
	public function test_geocode_request(): void {
		mc_will_return( mc_ok() );

		( new Client( 'secret-key' ) )->geocode( '10 Downing Street' );

		$url = mc_last_url();

		$this->assertStringStartsWith( 'https://geocode.maps.co/search?', $url );
		$this->assertStringContainsString( 'api_key=secret-key', $url );
	}

	/**
	 * Maps.co returns candidates; the most important one wins.
	 *
	 * Nominatim orders by its own relevance, not importance, so taking the
	 * first result blindly can pick a village over a capital city.
	 *
	 * @return void
	 */
	public function test_most_important_candidate_wins(): void {
		mc_will_return( mc_ok( [
			[ 'lat' => '1.0', 'lon' => '1.0', 'display_name' => 'Somewhere minor', 'importance' => 0.10 ],
			[ 'lat' => '2.0', 'lon' => '2.0', 'display_name' => 'The famous one', 'importance' => 0.90 ],
			[ 'lat' => '3.0', 'lon' => '3.0', 'display_name' => 'Middling', 'importance' => 0.50 ],
		] ) );

		$result = ( new Client( 'key' ) )->geocode( 'ambiguous place' );

		$this->assertSame( 'The famous one', $result->get_display_name() );
	}

	/**
	 * A candidate with no importance score does not beat one that has it.
	 *
	 * @return void
	 */
	public function test_missing_importance_sorts_last(): void {
		mc_will_return( mc_ok( [
			[ 'lat' => '1.0', 'lon' => '1.0', 'display_name' => 'No score' ],
			[ 'lat' => '2.0', 'lon' => '2.0', 'display_name' => 'Scored', 'importance' => 0.4 ],
		] ) );

		$result = ( new Client( 'key' ) )->geocode( 'somewhere' );

		$this->assertSame( 'Scored', $result->get_display_name() );
	}

	/**
	 * No candidates is an explicit error rather than an empty Response.
	 *
	 * @return void
	 */
	public function test_no_results(): void {
		mc_will_return( [ 'code' => 200, 'body' => '[]' ] );

		$result = ( new Client( 'key' ) )->geocode( 'nowhere at all' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'no_results', $result->get_error_code() );
	}

	/**
	 * A reverse geocode sends the coordinates and returns the single object.
	 *
	 * @return void
	 */
	public function test_reverse_geocode(): void {
		mc_will_return( mc_ok_reverse() );

		$result = ( new Client( 'key' ) )->reverse_geocode( 51.5033635, -0.1276248 );

		$this->assertInstanceOf( Response::class, $result );
		$this->assertStringContainsString( 'Downing Street', (string) $result->get_display_name() );
		$this->assertStringStartsWith( 'https://geocode.maps.co/reverse?', mc_last_url() );
		$this->assertStringContainsString( 'lat=51.5033635', mc_last_url() );
	}

	/**
	 * Out-of-range coordinates fail before any request is made.
	 *
	 * @return void
	 */
	public function test_invalid_coordinates(): void {
		$client = new Client( 'key' );

		foreach ( [ [ 91.0, 0.0 ], [ -91.0, 0.0 ], [ 0.0, 181.0 ], [ 0.0, -181.0 ] ] as $pair ) {
			$result = $client->reverse_geocode( $pair[0], $pair[1] );

			$this->assertInstanceOf( WP_Error::class, $result );
			$this->assertSame( 'invalid_coordinates', $result->get_error_code() );
		}

		$this->assertSame( 0, mc_request_count() );
	}

	/**
	 * The exact bounds are accepted.
	 *
	 * @return void
	 */
	public function test_boundary_coordinates_are_valid(): void {
		mc_will_return( mc_ok_reverse() );

		$this->assertInstanceOf(
			Response::class,
			( new Client( 'key' ) )->reverse_geocode( 90.0, 180.0 )
		);
	}

	/**
	 * A non-200 becomes an error naming the code.
	 *
	 * @return void
	 */
	public function test_http_error_code(): void {
		mc_will_return( [ 'code' => 429, 'body' => '' ] );

		$result = ( new Client( 'key' ) )->geocode( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertStringContainsString( '429', $result->get_error_message() );
	}

	/**
	 * A transport failure names the underlying reason.
	 *
	 * @return void
	 */
	public function test_transport_error(): void {
		mc_will_return( new WP_Error( 'http_request_failed', 'Connection timed out' ) );

		$result = ( new Client( 'key' ) )->geocode( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertStringContainsString( 'Connection timed out', $result->get_error_message() );
	}

	/**
	 * A body that is not JSON is an error.
	 *
	 * @return void
	 */
	public function test_unparseable_body(): void {
		mc_will_return( [ 'code' => 200, 'body' => '<html>502</html>' ] );

		$result = ( new Client( 'key' ) )->geocode( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'json_error', $result->get_error_code() );
	}

	/**
	 * A repeat lookup is served from cache.
	 *
	 * @return void
	 */
	public function test_repeat_lookup_is_cached(): void {
		mc_will_return( mc_ok() );

		$client = new Client( 'key' );
		$client->geocode( '10 Downing Street' );
		$client->geocode( '10 Downing Street' );

		$this->assertSame( 1, mc_request_count() );
	}

	/**
	 * Forward and reverse lookups do not share a cache entry.
	 *
	 * @return void
	 */
	public function test_forward_and_reverse_have_separate_keys(): void {
		mc_will_return( mc_ok() );
		( new Client( 'key' ) )->geocode( '51.5,-0.1' );

		mc_will_return( mc_ok_reverse() );
		( new Client( 'key' ) )->reverse_geocode( 51.5, -0.1 );

		$this->assertSame( 2, mc_request_count() );
	}

	/**
	 * Two keys do not share cached answers.
	 *
	 * @return void
	 */
	public function test_cache_key_includes_the_api_key(): void {
		mc_will_return( mc_ok() );

		( new Client( 'key-one' ) )->geocode( 'somewhere' );
		( new Client( 'key-two' ) )->geocode( 'somewhere' );

		$this->assertSame( 2, mc_request_count() );
	}

	/**
	 * Caching can be switched off.
	 *
	 * @return void
	 */
	public function test_cache_can_be_disabled(): void {
		mc_will_return( mc_ok() );

		$client = new Client( 'key', false );
		$client->geocode( 'somewhere' );
		$client->geocode( 'somewhere' );

		$this->assertSame( 2, mc_request_count() );
	}

	/**
	 * A failure is remembered briefly rather than re-asked every request.
	 *
	 * Maps.co rate-limits the free tier hard, so retrying a 429 on every page
	 * load is the fastest way to stay rate-limited.
	 *
	 * @return void
	 */
	public function test_failures_are_not_retried_immediately(): void {
		mc_will_return( [ 'code' => 429, 'body' => '' ] );

		$client = new Client( 'key' );
		$this->assertInstanceOf( WP_Error::class, $client->geocode( 'somewhere' ) );

		$second = $client->geocode( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $second );
		$this->assertSame( 'mapsco_recent_failure', $second->get_error_code() );
		$this->assertSame( 1, mc_request_count() );
	}

	/**
	 * One failing address does not block every other one.
	 *
	 * @return void
	 */
	public function test_failure_is_remembered_per_address(): void {
		mc_will_return( new WP_Error( 'http_request_failed', 'down' ) );

		$client = new Client( 'key' );
		$client->geocode( 'bad address' );

		mc_will_return( mc_ok() );

		$this->assertInstanceOf( Response::class, $client->geocode( 'good address' ) );
	}

	/**
	 * With the failure memory off, a recovered endpoint is picked up at once.
	 *
	 * @return void
	 */
	public function test_failure_ttl_can_be_disabled(): void {
		mc_will_return( new WP_Error( 'http_request_failed', 'down' ) );

		$client = new Client( 'key' );
		$client->set_failure_ttl( 0 );
		$client->geocode( 'somewhere' );

		mc_will_return( mc_ok() );

		$this->assertInstanceOf( Response::class, $client->geocode( 'somewhere' ) );
		$this->assertSame( 2, mc_request_count() );
	}

	/**
	 * clear_cache() removes the timeout rows as well as the values.
	 *
	 * @return void
	 */
	public function test_clear_cache_leaves_nothing_behind(): void {
		mc_will_return( mc_ok() );

		$client = new Client( 'key' );
		$client->geocode( 'somewhere' );

		$this->assertNotEmpty( $GLOBALS['mc']['options'] );

		$client->clear_cache();

		$this->assertSame( [], $GLOBALS['mc']['options'] );
	}

}
