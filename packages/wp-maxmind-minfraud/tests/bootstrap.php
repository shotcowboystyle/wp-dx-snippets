<?php
/**
 * Test bootstrap.
 *
 * The transport is the seam: a test says what minFraud returns, and the
 * assertions are about what the library does with it.
 *
 * @package Shotcowboystyle\MaxMind\MinFraud
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

/**
 * What the next request returns, what was asked, and what is cached.
 *
 * @var array
 */
$GLOBALS['mm'] = [
	'response'   => null,
	'requests'   => [],
	'transients' => [],
];

/**
 * Reset everything a test set up.
 *
 * @return void
 */
function mm_reset(): void {
	$GLOBALS['mm'] = [
		'response'   => null,
		'requests'   => [],
		'transients' => [],
	];
}

/**
 * Queue the response the next request receives.
 *
 * @param mixed $response A WP_Error, or an array with 'code' and 'body'.
 *
 * @return void
 */
function mm_will_return( $response ): void {
	$GLOBALS['mm']['response'] = $response;
}

/**
 * Build a successful minFraud Score body.
 *
 * @param array $data Fields to merge over the defaults.
 *
 * @return array
 */
function mm_ok( array $data = [] ): array {
	return [
		'code' => 200,
		'body' => wp_json_encode( $data + [
			'id'                => '27ac89c6-a4b0-4b6a-a0f6-0b1f4ba1c2b1',
			'risk_score'        => 12.5,
			'funds_remaining'   => 42.0,
			'queries_remaining' => 1000,
		] ),
	];
}

/**
 * How many HTTP requests were made.
 *
 * @return int
 */
function mm_request_count(): int {
	return count( $GLOBALS['mm']['requests'] );
}

/**
 * The most recent request's arguments.
 *
 * @return array
 */
function mm_last_request(): array {
	$requests = $GLOBALS['mm']['requests'];

	return end( $requests ) ?: [];
}

if ( ! class_exists( 'WP_Error' ) ) {
	/**
	 * Minimal stand-in for core's error object.
	 */
	class WP_Error {

		/** @var string */
		private string $code;

		/** @var string */
		private string $message;

		/** @var mixed */
		private $data;

		/**
		 * @param string $code    Error code.
		 * @param string $message Error message.
		 * @param mixed  $data    Error data.
		 */
		public function __construct( string $code = '', string $message = '', $data = [] ) {
			$this->code    = $code;
			$this->message = $message;
			$this->data    = $data;
		}

		/** @return string */
		public function get_error_code(): string {
			return $this->code;
		}

		/** @return string */
		public function get_error_message(): string {
			return $this->message;
		}

		/** @return mixed */
		public function get_error_data() {
			return $this->data;
		}
	}
}

if ( ! function_exists( 'is_wp_error' ) ) {
	/**
	 * @param mixed $thing Value to test.
	 *
	 * @return bool
	 */
	function is_wp_error( $thing ): bool {
		return $thing instanceof WP_Error;
	}
}

if ( ! function_exists( 'wp_json_encode' ) ) {
	/**
	 * @param mixed $value Value to encode.
	 *
	 * @return string|false
	 */
	function wp_json_encode( $value ) {
		return json_encode( $value );
	}
}

if ( ! function_exists( 'wp_remote_post' ) ) {
	/**
	 * @param string $url  Endpoint.
	 * @param array  $args Request arguments.
	 *
	 * @return mixed
	 */
	function wp_remote_post( string $url, array $args = [] ) {
		$GLOBALS['mm']['requests'][] = [ 'url' => $url ] + $args;

		return $GLOBALS['mm']['response'] ?? [ 'code' => 200, 'body' => '{}' ];
	}
}

if ( ! function_exists( 'wp_remote_retrieve_response_code' ) ) {
	/**
	 * @param mixed $response The response.
	 *
	 * @return int
	 */
	function wp_remote_retrieve_response_code( $response ): int {
		return (int) ( $response['code'] ?? 0 );
	}
}

if ( ! function_exists( 'wp_remote_retrieve_body' ) ) {
	/**
	 * @param mixed $response The response.
	 *
	 * @return string
	 */
	function wp_remote_retrieve_body( $response ): string {
		return (string) ( $response['body'] ?? '' );
	}
}

if ( ! function_exists( 'get_transient' ) ) {
	/**
	 * @param string $key Transient key.
	 *
	 * @return mixed
	 */
	function get_transient( string $key ) {
		$entry = $GLOBALS['mm']['transients'][ $key ] ?? null;

		if ( null === $entry ) {
			return false;
		}

		if ( 0 !== $entry['expires'] && $entry['expires'] < time() ) {
			unset( $GLOBALS['mm']['transients'][ $key ] );

			return false;
		}

		return $entry['value'];
	}
}

if ( ! function_exists( 'set_transient' ) ) {
	/**
	 * @param string $key        Transient key.
	 * @param mixed  $value      Value.
	 * @param int    $expiration Lifetime in seconds.
	 *
	 * @return bool
	 */
	function set_transient( string $key, $value, int $expiration = 0 ): bool {
		$GLOBALS['mm']['transients'][ $key ] = [
			'value'   => $value,
			'expires' => $expiration ? time() + $expiration : 0,
		];

		return true;
	}
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
