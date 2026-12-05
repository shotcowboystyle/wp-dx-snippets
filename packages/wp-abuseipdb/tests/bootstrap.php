<?php
/**
 * Test bootstrap.
 *
 * The library talks to an HTTP API, so the WordPress functions it uses are
 * stubbed rather than mocked at the object level: the transport is the seam.
 * A test says what the API returns, and the assertions are about what the
 * library does with it.
 *
 * @package Shotcowboystyle\AbuseIPDB
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

if ( ! defined( 'DAY_IN_SECONDS' ) ) {
	define( 'DAY_IN_SECONDS', 86400 );
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

/**
 * What the next HTTP call returns, and what has been asked so far.
 *
 * @var array
 */
$GLOBALS['aipdb'] = [
	'response'   => null,
	'requests'   => [],
	'transients' => [],
];

/**
 * Reset everything a test set up.
 */
function aipdb_reset(): void {
	$GLOBALS['aipdb'] = [
		'response'   => null,
		'requests'   => [],
		'transients' => [],
	];
}

/**
 * Queue the response the next request will receive.
 *
 * @param mixed $response A WP_Error, or an array with 'code' and 'body'.
 */
function aipdb_will_return( $response ): void {
	$GLOBALS['aipdb']['response'] = $response;
}

/**
 * Every URL requested so far.
 *
 * @return string[]
 */
function aipdb_requests(): array {
	return $GLOBALS['aipdb']['requests'];
}

/**
 * How many requests have been made.
 *
 * @return int
 */
function aipdb_request_count(): int {
	return count( $GLOBALS['aipdb']['requests'] );
}

if ( ! class_exists( 'WP_Error' ) ) {
	class WP_Error {

		public string $code;
		public string $message;
		public array $data;

		public function __construct( string $code = '', string $message = '', $data = [] ) {
			$this->code    = $code;
			$this->message = $message;
			$this->data    = (array) $data;
		}

		public function get_error_code(): string {
			return $this->code;
		}

		public function get_error_message(): string {
			return $this->message;
		}
	}
}

if ( ! function_exists( 'is_wp_error' ) ) {
	function is_wp_error( $thing ): bool {
		return $thing instanceof WP_Error;
	}
}

if ( ! function_exists( 'add_query_arg' ) ) {
	function add_query_arg( array $args, string $url ) {
		return $url . ( str_contains( $url, '?' ) ? '&' : '?' ) . http_build_query( $args );
	}
}

if ( ! function_exists( 'wp_remote_get' ) ) {
	function wp_remote_get( string $url, array $args = [] ) {
		$GLOBALS['aipdb']['requests'][] = $url;

		$response = $GLOBALS['aipdb']['response'];

		return $response ?? [ 'code' => 200, 'body' => '{"data":{}}' ];
	}
}

if ( ! function_exists( 'wp_remote_retrieve_response_code' ) ) {
	function wp_remote_retrieve_response_code( $response ) {
		return is_array( $response ) ? ( $response['code'] ?? 200 ) : 0;
	}
}

if ( ! function_exists( 'wp_remote_retrieve_body' ) ) {
	function wp_remote_retrieve_body( $response ) {
		return is_array( $response ) ? ( $response['body'] ?? '' ) : '';
	}
}

if ( ! function_exists( 'get_transient' ) ) {
	function get_transient( string $key ) {
		$entry = $GLOBALS['aipdb']['transients'][ $key ] ?? null;

		if ( $entry === null ) {
			return false;
		}

		if ( $entry['expires'] !== 0 && $entry['expires'] < time() ) {
			unset( $GLOBALS['aipdb']['transients'][ $key ] );

			return false;
		}

		return $entry['value'];
	}
}

if ( ! function_exists( 'set_transient' ) ) {
	function set_transient( string $key, $value, int $expiration = 0 ): bool {
		$GLOBALS['aipdb']['transients'][ $key ] = [
			'value'   => $value,
			'expires' => $expiration > 0 ? time() + $expiration : 0,
		];

		return true;
	}
}
