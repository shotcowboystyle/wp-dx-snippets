<?php
/**
 * Client tests.
 *
 * @package Shotcowboystyle\Google\AddressValidation
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Google\AddressValidation\Tests;

use Shotcowboystyle\Google\AddressValidation\Client;
use Shotcowboystyle\Google\AddressValidation\Response;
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
		av_reset();
	}

	/**
	 * A validation returns a Response.
	 *
	 * @return void
	 */
	public function test_validate_returns_a_response(): void {
		av_will_return( av_ok() );

		$result = ( new Client( 'key' ) )->validate( '1600 Amphitheatre Pkwy' );

		$this->assertInstanceOf( Response::class, $result );
		$this->assertTrue( $result->is_address_complete() );
	}

	/**
	 * A plain string is sent as a single address line.
	 *
	 * @return void
	 */
	public function test_string_address_becomes_an_address_line(): void {
		av_will_return( av_ok() );

		( new Client( 'key' ) )->validate( '1600 Amphitheatre Pkwy' );

		$this->assertSame(
			[ '1600 Amphitheatre Pkwy' ],
			av_last_body()['address']['addressLines']
		);
	}

	/**
	 * A structured address is passed through.
	 *
	 * @return void
	 */
	public function test_structured_address(): void {
		av_will_return( av_ok() );

		( new Client( 'key' ) )->validate( [
			'regionCode'   => 'US',
			'postalCode'   => '94043',
			'addressLines' => [ '1600 Amphitheatre Pkwy' ],
		] );

		$address = av_last_body()['address'];

		$this->assertSame( 'US', $address['regionCode'] );
		$this->assertSame( '94043', $address['postalCode'] );
	}

	/**
	 * The key goes in the query string, and the address in the body.
	 *
	 * @return void
	 */
	public function test_key_is_a_query_parameter(): void {
		av_will_return( av_ok() );

		( new Client( 'secret-key' ) )->validate( 'somewhere' );

		$this->assertStringStartsWith(
			'https://addressvalidation.googleapis.com/v1:validateAddress?',
			av_last_url()
		);
		$this->assertStringContainsString( 'key=secret-key', av_last_url() );
		$this->assertArrayNotHasKey( 'key', av_last_body() );
	}

	/**
	 * USPS validation is requested when asked for.
	 *
	 * @return void
	 */
	public function test_usps_option(): void {
		av_will_return( av_ok() );

		( new Client( 'key' ) )->validate( 'somewhere', [ 'enable_usps' => true ] );

		$this->assertTrue( av_last_body()['enableUspsCass'] );
	}

	/**
	 * A non-200 becomes an error naming the code.
	 *
	 * @return void
	 */
	public function test_http_error_code(): void {
		av_will_return( [ 'code' => 403, 'body' => '{}' ] );

		$result = ( new Client( 'key' ) )->validate( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertStringContainsString( '403', $result->get_error_message() );
	}

	/**
	 * Google's error object becomes a WP_Error carrying its message.
	 *
	 * @return void
	 */
	public function test_google_error_object(): void {
		av_will_return( [
			'code' => 200,
			'body' => wp_json_encode( [ 'error' => [ 'code' => 400, 'message' => 'Invalid region code.' ] ] ),
		] );

		$result = ( new Client( 'key' ) )->validate( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertStringContainsString( 'Invalid region code.', $result->get_error_message() );
	}

	/**
	 * A transport failure names the underlying reason.
	 *
	 * @return void
	 */
	public function test_transport_error(): void {
		av_will_return( new WP_Error( 'http_request_failed', 'Connection timed out' ) );

		$result = ( new Client( 'key' ) )->validate( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertStringContainsString( 'Connection timed out', $result->get_error_message() );
	}

	/**
	 * A body that is not JSON is an error.
	 *
	 * @return void
	 */
	public function test_unparseable_body(): void {
		av_will_return( [ 'code' => 200, 'body' => '<html>502</html>' ] );

		$result = ( new Client( 'key' ) )->validate( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'json_error', $result->get_error_code() );
	}

	/**
	 * JSON that decodes to a scalar is an error, not a Response over nothing.
	 *
	 * @return void
	 */
	public function test_json_that_is_not_an_object(): void {
		av_will_return( [ 'code' => 200, 'body' => '"just a string"' ] );

		$result = ( new Client( 'key' ) )->validate( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'json_error', $result->get_error_code() );
	}

	/**
	 * The same address is validated once.
	 *
	 * Each call costs money, so this is the difference between one charge and
	 * one per page load.
	 *
	 * @return void
	 */
	public function test_repeat_validation_is_cached(): void {
		av_will_return( av_ok() );

		$client = new Client( 'key' );
		$client->validate( '1600 Amphitheatre Pkwy' );
		$client->validate( '1600 Amphitheatre Pkwy' );

		$this->assertSame( 1, av_request_count() );
	}

	/**
	 * A different address is a different request.
	 *
	 * @return void
	 */
	public function test_different_address_is_not_cached(): void {
		av_will_return( av_ok() );

		$client = new Client( 'key' );
		$client->validate( 'one place' );
		$client->validate( 'another place' );

		$this->assertSame( 2, av_request_count() );
	}

	/**
	 * Options are part of the cache key, so a USPS run is not served a non-USPS answer.
	 *
	 * @return void
	 */
	public function test_options_change_the_cache_key(): void {
		av_will_return( av_ok() );

		$client = new Client( 'key' );
		$client->validate( 'somewhere' );
		$client->validate( 'somewhere', [ 'enable_usps' => true ] );

		$this->assertSame( 2, av_request_count() );
	}

	/**
	 * Two keys do not share cached answers.
	 *
	 * @return void
	 */
	public function test_cache_key_includes_the_api_key(): void {
		av_will_return( av_ok() );

		( new Client( 'key-one' ) )->validate( 'somewhere' );
		( new Client( 'key-two' ) )->validate( 'somewhere' );

		$this->assertSame( 2, av_request_count() );
	}

	/**
	 * Caching can be switched off.
	 *
	 * @return void
	 */
	public function test_cache_can_be_disabled(): void {
		av_will_return( av_ok() );

		$client = new Client( 'key', false );
		$client->validate( 'somewhere' );
		$client->validate( 'somewhere' );

		$this->assertSame( 2, av_request_count() );
	}

	/**
	 * A failure is remembered briefly rather than re-asked on every request.
	 *
	 * @return void
	 */
	public function test_failures_are_not_retried_immediately(): void {
		av_will_return( new WP_Error( 'http_request_failed', 'down' ) );

		$client = new Client( 'key' );
		$this->assertInstanceOf( WP_Error::class, $client->validate( 'somewhere' ) );

		$second = $client->validate( 'somewhere' );

		$this->assertInstanceOf( WP_Error::class, $second );
		$this->assertSame( 'address_validation_recent_failure', $second->get_error_code() );
		$this->assertSame( 1, av_request_count() );
	}

	/**
	 * One failing address does not block every other one.
	 *
	 * @return void
	 */
	public function test_failure_is_remembered_per_address(): void {
		av_will_return( new WP_Error( 'http_request_failed', 'down' ) );

		$client = new Client( 'key' );
		$client->validate( 'bad address' );

		av_will_return( av_ok() );

		$this->assertInstanceOf( Response::class, $client->validate( 'good address' ) );
	}

	/**
	 * With the failure memory off, a recovered endpoint is picked up at once.
	 *
	 * @return void
	 */
	public function test_failure_ttl_can_be_disabled(): void {
		av_will_return( new WP_Error( 'http_request_failed', 'down' ) );

		$client = new Client( 'key' );
		$client->set_failure_ttl( 0 );
		$client->validate( 'somewhere' );

		av_will_return( av_ok() );

		$this->assertInstanceOf( Response::class, $client->validate( 'somewhere' ) );
		$this->assertSame( 2, av_request_count() );
	}

	/**
	 * clear_cache() removes the timeout rows as well as the values.
	 *
	 * @return void
	 */
	public function test_clear_cache_leaves_nothing_behind(): void {
		av_will_return( av_ok() );

		$client = new Client( 'key' );
		$client->validate( 'somewhere' );

		$this->assertNotEmpty( $GLOBALS['av']['options'] );

		$client->clear_cache();

		$this->assertSame( [], $GLOBALS['av']['options'] );
	}

	/**
	 * A failed validation is not cached as an answer.
	 *
	 * @return void
	 */
	public function test_errors_are_not_cached_as_results(): void {
		av_will_return( [ 'code' => 500, 'body' => '{}' ] );

		$client = new Client( 'key' );
		$client->set_failure_ttl( 0 );
		$this->assertInstanceOf( WP_Error::class, $client->validate( 'somewhere' ) );

		av_will_return( av_ok() );

		$this->assertInstanceOf( Response::class, $client->validate( 'somewhere' ) );
	}

}
