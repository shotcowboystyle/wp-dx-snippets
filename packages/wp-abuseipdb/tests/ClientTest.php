<?php
/**
 * The Check API client.
 *
 * This runs on a checkout. Two things therefore matter as much as the score
 * itself: that a cached answer is an answer to the question actually asked,
 * and that an outage costs one visitor a timeout rather than all of them.
 *
 * @package Shotcowboystyle\AbuseIPDB
 */

declare( strict_types=1 );

namespace Shotcowboystyle\AbuseIPDB\Tests;

use Shotcowboystyle\AbuseIPDB\Client;
use Shotcowboystyle\AbuseIPDB\Response\Check;
use PHPUnit\Framework\TestCase;
use WP_Error;

/**
 * Class ClientTest
 */
final class ClientTest extends TestCase {

	protected function setUp(): void {
		parent::setUp();

		aipdb_reset();
	}

	protected function tearDown(): void {
		aipdb_reset();

		parent::tearDown();
	}

	/**
	 * A successful API response.
	 *
	 * @param array $data The data block.
	 *
	 * @return array
	 */
	private function ok( array $data ): array {
		return [ 'code' => 200, 'body' => wp_json_encode_compat( [ 'data' => $data ] ) ];
	}

	public function test_a_lookup_returns_a_check(): void {
		aipdb_will_return( $this->ok( [ 'abuseConfidenceScore' => 42 ] ) );

		$check = ( new Client( 'key' ) )->check_ip( '1.2.3.4' );

		$this->assertInstanceOf( Check::class, $check );
		$this->assertSame( 42, $check->get_confidence_score() );
	}

	public function test_an_empty_ip_is_refused_without_a_request(): void {
		$result = ( new Client( 'key' ) )->check_ip( '   ' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'abuseipdb_missing_ip', $result->get_error_code() );
		$this->assertSame( 0, aipdb_request_count(), 'nothing should reach the network' );
	}

	public function test_a_missing_key_is_refused_without_a_request(): void {
		$result = ( new Client( '' ) )->check_ip( '1.2.3.4' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'abuseipdb_missing_key', $result->get_error_code() );
		$this->assertSame( 0, aipdb_request_count() );
	}

	public function test_a_repeat_lookup_is_served_from_cache(): void {
		aipdb_will_return( $this->ok( [ 'abuseConfidenceScore' => 42 ] ) );

		$client = new Client( 'key' );
		$client->check_ip( '1.2.3.4' );
		$client->check_ip( '1.2.3.4' );

		$this->assertSame( 1, aipdb_request_count() );
	}

	/**
	 * The regression this file is really for.
	 *
	 * The confidence score is computed over the max-age window, so a client
	 * asking about 365 days and one asking about 90 are asking different
	 * questions. Keying the cache on the IP alone hands the second one an
	 * answer that was never true for its window -- and nothing about the
	 * returned score says which window produced it.
	 */
	public function test_a_different_max_age_is_a_different_question(): void {
		aipdb_will_return( $this->ok( [ 'abuseConfidenceScore' => 10 ] ) );
		$ninety = new Client( 'key', [ 'max_age_days' => 90 ] );
		$this->assertSame( 10, $ninety->check_ip( '1.2.3.4' )->get_confidence_score() );

		aipdb_will_return( $this->ok( [ 'abuseConfidenceScore' => 90 ] ) );
		$year = new Client( 'key', [ 'max_age_days' => 365 ] );

		$this->assertSame(
			90,
			$year->check_ip( '1.2.3.4' )->get_confidence_score(),
			'a 365-day client must not be served the 90-day client\'s score'
		);
		$this->assertSame( 2, aipdb_request_count(), 'both windows have to be asked' );
	}

	public function test_the_max_age_is_sent_and_clamped_to_the_documented_range(): void {
		aipdb_will_return( $this->ok( [] ) );
		( new Client( 'key', [ 'max_age_days' => 5000 ] ) )->check_ip( '1.2.3.4' );

		$this->assertStringContainsString( 'maxAgeInDays=365', aipdb_requests()[0], 'AbuseIPDB caps this at 365' );

		aipdb_reset();
		aipdb_will_return( $this->ok( [] ) );
		( new Client( 'key', [ 'max_age_days' => 0 ] ) )->check_ip( '1.2.3.4' );

		$this->assertStringContainsString( 'maxAgeInDays=1', aipdb_requests()[0] );
	}

	/** ---------------------------------------------------------------------
	 * Failure handling
	 * -------------------------------------------------------------------- */

	public function test_a_transport_failure_is_returned_as_an_error(): void {
		aipdb_will_return( new WP_Error( 'http_request_failed', 'Connection timed out' ) );

		$result = ( new Client( 'key' ) )->check_ip( '1.2.3.4' );

		$this->assertInstanceOf( WP_Error::class, $result );
	}

	/**
	 * The other half of what this file is for.
	 *
	 * Without a negative cache an outage costs *every* visitor the full HTTP
	 * timeout, one after another, on the checkout. The second lookup must
	 * answer immediately instead of queueing behind the same dead endpoint.
	 */
	public function test_a_failure_is_not_immediately_retried(): void {
		aipdb_will_return( new WP_Error( 'http_request_failed', 'Connection timed out' ) );

		$client = new Client( 'key' );
		$client->check_ip( '1.2.3.4' );
		$second = $client->check_ip( '1.2.3.4' );

		$this->assertSame( 1, aipdb_request_count(), 'the dead endpoint must not be hit twice' );
		$this->assertInstanceOf( WP_Error::class, $second );
		$this->assertSame( 'abuseipdb_recent_failure', $second->get_error_code() );
	}

	/**
	 * The negative cache must not outlive the outage, and it must not bleed
	 * across addresses -- one bad lookup should not blind the store to every
	 * other IP.
	 */
	public function test_a_failure_is_remembered_per_address(): void {
		aipdb_will_return( new WP_Error( 'http_request_failed', 'Connection timed out' ) );
		$client = new Client( 'key' );
		$client->check_ip( '1.2.3.4' );

		aipdb_will_return( $this->ok( [ 'abuseConfidenceScore' => 5 ] ) );

		$this->assertInstanceOf(
			Check::class,
			$client->check_ip( '5.6.7.8' ),
			'a different address must still be looked up'
		);
	}

	public function test_failure_caching_can_be_switched_off(): void {
		aipdb_will_return( new WP_Error( 'http_request_failed', 'Connection timed out' ) );

		$client = new Client( 'key', [ 'failure_ttl' => 0 ] );
		$client->check_ip( '1.2.3.4' );
		$client->check_ip( '1.2.3.4' );

		$this->assertSame( 2, aipdb_request_count() );
	}

	public function test_an_api_error_body_is_surfaced_with_its_detail(): void {
		aipdb_will_return( [
			'code' => 429,
			'body' => wp_json_encode_compat( [ 'errors' => [ [ 'detail' => 'Daily rate limit exceeded.' ] ] ] ),
		] );

		$result = ( new Client( 'key' ) )->check_ip( '1.2.3.4' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'abuseipdb_api_error', $result->get_error_code() );
		$this->assertSame( 'Daily rate limit exceeded.', $result->get_error_message() );
	}

	/**
	 * A quota error is a failure too. Retrying it on every checkout burns the
	 * next day's quota as fast as it is granted.
	 */
	public function test_an_api_error_is_not_immediately_retried(): void {
		aipdb_will_return( [
			'code' => 429,
			'body' => wp_json_encode_compat( [ 'errors' => [ [ 'detail' => 'Daily rate limit exceeded.' ] ] ] ),
		] );

		$client = new Client( 'key' );
		$client->check_ip( '1.2.3.4' );
		$client->check_ip( '1.2.3.4' );

		$this->assertSame( 1, aipdb_request_count() );
	}

	public function test_an_unparseable_body_is_an_error_not_an_empty_check(): void {
		aipdb_will_return( [ 'code' => 200, 'body' => 'not json' ] );

		$result = ( new Client( 'key' ) )->check_ip( '1.2.3.4' );

		$this->assertInstanceOf( WP_Error::class, $result );
		$this->assertSame( 'abuseipdb_bad_response', $result->get_error_code() );
	}

	public function test_caching_can_be_switched_off(): void {
		aipdb_will_return( $this->ok( [ 'abuseConfidenceScore' => 42 ] ) );

		$client = new Client( 'key', [ 'cache_enabled' => false ] );
		$client->check_ip( '1.2.3.4' );
		$client->check_ip( '1.2.3.4' );

		$this->assertSame( 2, aipdb_request_count() );
	}
}

/**
 * json_encode without depending on WordPress' wrapper.
 *
 * @param mixed $value Value to encode.
 *
 * @return string
 */
function wp_json_encode_compat( $value ): string {
	return (string) json_encode( $value );
}
