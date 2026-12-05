<?php
/**
 * Client tests.
 *
 * @package Shotcowboystyle\MaxMind\MinFraud
 */

declare( strict_types=1 );

namespace Shotcowboystyle\MaxMind\MinFraud\Tests;

use Shotcowboystyle\MaxMind\MinFraud\Client;
use Shotcowboystyle\MaxMind\MinFraud\Response\Score;
use PHPUnit\Framework\TestCase;
use WP_Error;

/**
 * Covers Client::check_score().
 */
final class ClientTest extends TestCase {

	/**
	 * @return void
	 */
	protected function setUp(): void {
		parent::setUp();
		mm_reset();
	}

	/**
	 * A payload worth sending.
	 *
	 * @return array
	 */
	private function payload(): array {
		return [
			'device' => [ 'ip_address' => '8.8.8.8' ],
			'email'  => [ 'address' => 'buyer@example.com' ],
		];
	}

	/**
	 * A successful call returns a Score carrying the response fields.
	 *
	 * @return void
	 */
	public function test_successful_call_returns_score(): void {
		mm_will_return( mm_ok( [ 'risk_score' => 12.5 ] ) );

		$score = ( new Client( 'acct', 'key' ) )->check_score( $this->payload() );

		$this->assertInstanceOf( Score::class, $score );
		$this->assertSame( 12.5, $score->get_risk_score() );
		$this->assertSame( '27ac89c6-a4b0-4b6a-a0f6-0b1f4ba1c2b1', $score->get_query_id() );
		$this->assertSame( 42.0, $score->get_funds_remaining() );
		$this->assertSame( 1000, $score->get_queries_remaining() );
	}

	/**
	 * Missing credentials fail before any request is made.
	 *
	 * @return void
	 */
	public function test_missing_credentials_makes_no_request(): void {
		foreach ( [ [ '', 'key' ], [ 'acct', '' ], [ '', '' ] ] as $pair ) {
			mm_reset();

			$result = ( new Client( $pair[0], $pair[1] ) )->check_score( $this->payload() );

			$this->assertInstanceOf( WP_Error::class, $result );
			$this->assertSame( 'minfraud_missing_credentials', $result->get_error_code() );
			$this->assertSame( 0, mm_request_count() );
		}
	}

	/**
	 * The account id and licence key go out as HTTP basic auth.
	 *
	 * @return void
	 */
	public function test_sends_basic_authentication(): void {
		mm_will_return( mm_ok() );

		( new Client( 'acct', 'key' ) )->check_score( $this->payload() );

		$request = mm_last_request();

		$this->assertSame(
			'Basic ' . base64_encode( 'acct:key' ),
			$request['headers']['Authorization']
		);
		$this->assertSame( 'application/json', $request['headers']['Content-Type'] );
		$this->assertSame( $this->payload(), json_decode( $request['body'], true ) );
	}

	/**
	 * A transport failure is returned untouched.
	 *
	 * The caller needs the original code to tell a timeout from a DNS failure;
	 * replacing it with a generic one throws that away.
	 *
	 * @return void
	 */
	public function test_transport_error_is_passed_through(): void {
		$error = new WP_Error( 'http_request_failed', 'Connection timed out' );
		mm_will_return( $error );

		$result = ( new Client( 'acct', 'key' ) )->check_score( $this->payload() );

		$this->assertSame( $error, $result );
	}

	/**
	 * An unparseable body is an error, not an empty Score.
	 *
	 * @return void
	 */
	public function test_unparseable_body_is_an_error(): void {
		mm_will_return( [ 'code' => 200, 'body' => '<html>502</html>' ] );

		$result = ( new Client( 'acct', 'key' ) )->check_score( $this->payload() );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'minfraud_bad_response', $result->get_error_code() );
		$this->assertSame( '<html>502</html>', $result->get_error_data()['body'] );
	}

	/**
	 * A minFraud error body becomes a WP_Error carrying MaxMind's own code.
	 *
	 * An error response has no risk_score, so treating it as a Score would read
	 * as a score of 0 -- the safest possible answer, for a request that failed.
	 *
	 * @return void
	 */
	public function test_api_error_is_not_a_zero_score(): void {
		mm_will_return( [
			'code' => 401,
			'body' => wp_json_encode( [
				'code'  => 'AUTHORIZATION_INVALID',
				'error' => 'You have supplied an invalid MaxMind user ID and/or license key.',
			] ),
		] );

		$result = ( new Client( 'acct', 'key' ) )->check_score( $this->payload() );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'minfraud_api_error', $result->get_error_code() );
		$this->assertSame( 'AUTHORIZATION_INVALID', $result->get_error_data()['code'] );
		$this->assertSame( 401, $result->get_error_data()['status'] );
	}

	/**
	 * MaxMind returns some errors with a 200, flagged only by a `code` field.
	 *
	 * @return void
	 */
	public function test_error_code_in_a_200_body_is_still_an_error(): void {
		mm_will_return( [
			'code' => 200,
			'body' => wp_json_encode( [ 'code' => 'INSUFFICIENT_FUNDS', 'error' => 'Out of credit.' ] ),
		] );

		$result = ( new Client( 'acct', 'key' ) )->check_score( $this->payload() );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'INSUFFICIENT_FUNDS', $result->get_error_data()['code'] );
	}

	/**
	 * A second identical call is served from the cache.
	 *
	 * @return void
	 */
	public function test_repeat_call_is_cached(): void {
		mm_will_return( mm_ok( [ 'risk_score' => 30.0 ] ) );

		$client = new Client( 'acct', 'key' );

		$first  = $client->check_score( $this->payload() );
		$second = $client->check_score( $this->payload() );

		$this->assertSame( 1, mm_request_count() );
		$this->assertSame( $first->get_risk_score(), $second->get_risk_score() );
	}

	/**
	 * Key order in the payload does not produce a second cache entry.
	 *
	 * @return void
	 */
	public function test_cache_key_ignores_payload_order(): void {
		mm_will_return( mm_ok() );

		$client = new Client( 'acct', 'key' );
		$client->check_score( [ 'a' => 1, 'b' => 2 ] );
		$client->check_score( [ 'b' => 2, 'a' => 1 ] );

		$this->assertSame( 1, mm_request_count() );
	}

	/**
	 * A different payload is a different request.
	 *
	 * @return void
	 */
	public function test_different_payload_is_not_cached(): void {
		mm_will_return( mm_ok() );

		$client = new Client( 'acct', 'key' );
		$client->check_score( [ 'device' => [ 'ip_address' => '8.8.8.8' ] ] );
		$client->check_score( [ 'device' => [ 'ip_address' => '1.1.1.1' ] ] );

		$this->assertSame( 2, mm_request_count() );
	}

	/**
	 * Caching can be switched off.
	 *
	 * @return void
	 */
	public function test_cache_can_be_disabled(): void {
		mm_will_return( mm_ok() );

		$client = new Client( 'acct', 'key', [ 'cache_enabled' => false ] );
		$client->check_score( $this->payload() );
		$client->check_score( $this->payload() );

		$this->assertSame( 2, mm_request_count() );
	}

	/**
	 * A failed call is not cached, so a retry actually retries.
	 *
	 * @return void
	 */
	public function test_errors_are_not_cached(): void {
		mm_will_return( [ 'code' => 500, 'body' => wp_json_encode( [ 'code' => 'SERVER_ERROR' ] ) ] );

		$client = new Client( 'acct', 'key' );
		$this->assertInstanceOf( WP_Error::class, $client->check_score( $this->payload() ) );

		mm_will_return( mm_ok( [ 'risk_score' => 5.0 ] ) );

		$this->assertInstanceOf( Score::class, $client->check_score( $this->payload() ) );
		$this->assertSame( 2, mm_request_count() );
	}

	/**
	 * A custom cache prefix separates two clients' entries.
	 *
	 * @return void
	 */
	public function test_cache_prefix_separates_clients(): void {
		mm_will_return( mm_ok() );

		( new Client( 'acct', 'key', [ 'cache_prefix' => 'a_' ] ) )->check_score( $this->payload() );
		( new Client( 'acct', 'key', [ 'cache_prefix' => 'b_' ] ) )->check_score( $this->payload() );

		$this->assertSame( 2, mm_request_count() );
	}

	/**
	 * A negative TTL is clamped rather than stored as a past expiry.
	 *
	 * @return void
	 */
	public function test_negative_ttl_is_clamped(): void {
		mm_will_return( mm_ok() );

		$client = new Client( 'acct', 'key', [ 'cache_ttl' => -100 ] );
		$client->check_score( $this->payload() );
		$client->check_score( $this->payload() );

		$this->assertSame( 1, mm_request_count() );
	}

}
