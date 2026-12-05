<?php
/**
 * Test bootstrap.
 *
 * The transport is the seam: a test says what Google returns, and the
 * assertions are about what the library does with it.
 *
 * @package Shotcowboystyle\Google\AddressValidation
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

foreach ( [ 'MINUTE_IN_SECONDS' => 60, 'HOUR_IN_SECONDS' => 3600, 'DAY_IN_SECONDS' => 86400, 'WEEK_IN_SECONDS' => 604800 ] as $name => $value ) {
	if ( ! defined( $name ) ) {
		define( $name, $value );
	}
}

/**
 * What the next request returns, what was asked, and what is cached.
 *
 * @var array
 */
$GLOBALS['av'] = [
	'response' => null,
	'requests' => [],
	'bodies'   => [],
	'options'  => [],
];

/**
 * Reset everything a test set up.
 *
 * @return void
 */
function av_reset(): void {
	$GLOBALS['av'] = [
		'response' => null,
		'requests' => [],
		'bodies'   => [],
		'options'  => [],
	];
}

/**
 * Queue the response the next request receives.
 *
 * @param mixed $response A WP_Error, or an array with 'body'.
 *
 * @return void
 */
function av_will_return( $response ): void {
	$GLOBALS['av']['response'] = $response;
}


/**
 * How many HTTP requests were made.
 *
 * @return int
 */
function av_request_count(): int {
	return count( $GLOBALS['av']['requests'] );
}

/**
 * The URL of the most recent request.
 *
 * @return string
 */
function av_last_url(): string {
	$requests = $GLOBALS['av']['requests'];

	return end( $requests ) ?: '';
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

		/**
		 * @param string $code    Error code.
		 * @param string $message Error message.
		 */
		public function __construct( string $code = '', string $message = '' ) {
			$this->code    = $code;
			$this->message = $message;
		}

		/** @return string */
		public function get_error_code(): string {
			return $this->code;
		}

		/** @return string */
		public function get_error_message(): string {
			return $this->message;
		}
	}
}

if ( ! function_exists( 'is_wp_error' ) ) {
	/**
	 * @param mixed $thing Value.
	 *
	 * @return bool
	 */
	function is_wp_error( $thing ): bool {
		return $thing instanceof WP_Error;
	}
}

if ( ! function_exists( '__' ) ) {
	/**
	 * @param string $text   Text.
	 * @param string $domain Domain.
	 *
	 * @return string
	 */
	function __( $text, $domain = null ) {
		return $text;
	}
}

if ( ! function_exists( 'wp_json_encode' ) ) {
	/**
	 * @param mixed $value Value.
	 *
	 * @return string|false
	 */
	function wp_json_encode( $value ) {
		return json_encode( $value );
	}
}

if ( ! function_exists( 'wp_remote_post' ) ) {
	/**
	 * @param string $url  URL.
	 * @param array  $args Arguments.
	 *
	 * @return mixed
	 */
	function wp_remote_post( string $url, array $args = [] ) {
		$GLOBALS['av']['bodies'][] = $args['body'] ?? '';
		$GLOBALS['av']['requests'][] = $url;

		return $GLOBALS['av']['response'] ?? [ 'body' => '{}' ];
	}
}

if ( ! function_exists( 'wp_remote_retrieve_body' ) ) {
	/**
	 * @param mixed $response Response.
	 *
	 * @return string
	 */
	function wp_remote_retrieve_body( $response ): string {
		return (string) ( $response['body'] ?? '' );
	}
}

if ( ! function_exists( 'get_transient' ) ) {
	/**
	 * @param string $key Key.
	 *
	 * @return mixed
	 */
	function get_transient( string $key ) {
		$options = &$GLOBALS['av']['options'];

		if ( ! array_key_exists( '_transient_' . $key, $options ) ) {
			return false;
		}

		$timeout = $options[ '_transient_timeout_' . $key ] ?? 0;

		if ( $timeout && $timeout < time() ) {
			unset( $options[ '_transient_' . $key ], $options[ '_transient_timeout_' . $key ] );

			return false;
		}

		return $options[ '_transient_' . $key ];
	}
}

if ( ! function_exists( 'set_transient' ) ) {
	/**
	 * @param string $key        Key.
	 * @param mixed  $value      Value.
	 * @param int    $expiration Lifetime.
	 *
	 * @return bool
	 */
	function set_transient( string $key, $value, int $expiration = 0 ): bool {
		$GLOBALS['av']['options'][ '_transient_' . $key ] = $value;

		if ( $expiration ) {
			$GLOBALS['av']['options'][ '_transient_timeout_' . $key ] = time() + $expiration;
		}

		return true;
	}
}

if ( ! function_exists( 'delete_transient' ) ) {
	/**
	 * Core removes both rows. A stub that removes one cannot show the
	 * orphaned-timeout bug a raw DELETE leaves behind.
	 *
	 * @param string $key Key.
	 *
	 * @return bool
	 */
	function delete_transient( string $key ): bool {
		unset(
			$GLOBALS['av']['options'][ '_transient_' . $key ],
			$GLOBALS['av']['options'][ '_transient_timeout_' . $key ]
		);

		return true;
	}
}

if ( ! function_exists( 'add_query_arg' ) ) {
	/**
	 * Enough of core's behaviour for a bare URL with an array of args.
	 *
	 * @param array  $args Arguments.
	 * @param string $url  URL.
	 *
	 * @return string
	 */
	function add_query_arg( array $args, string $url ): string {
		return $url . ( str_contains( $url, '?' ) ? '&' : '?' ) . http_build_query( $args );
	}
}


if ( ! class_exists( 'AV_Test_wpdb' ) ) {
	/**
	 * Enough of $wpdb for clear_cache().
	 *
	 * LIKE is implemented properly rather than with str_starts_with: in SQL an
	 * unescaped `_` matches any single character, so a prefix built without
	 * esc_like() returns more rows than intended. A stub that ignores that
	 * cannot catch the bug it exists to catch.
	 */
	class AV_Test_wpdb {

		/** @var string */
		public string $options = 'wp_options';

		/**
		 * @param string $text Text.
		 *
		 * @return string
		 */
		public function esc_like( string $text ): string {
			return addcslashes( $text, '_%\\' );
		}

		/**
		 * @param string $query   Query.
		 * @param mixed  ...$args Values.
		 *
		 * @return string
		 */
		public function prepare( string $query, ...$args ): string {
			foreach ( $args as $arg ) {
				$query = preg_replace(
					'/%[sd]/',
					is_int( $arg ) ? (string) $arg : "'" . str_replace( "'", "''", (string) $arg ) . "'",
					$query,
					1
				);
			}

			return $query;
		}

		/**
		 * @param string $query Query.
		 *
		 * @return array
		 */
		public function get_col( string $query ): array {
			if ( ! preg_match( "/option_name LIKE '(.*)'\s*$/", trim( $query ), $m ) ) {
				return [];
			}

			$pattern = str_replace( "''", "'", $m[1] );

			return array_values(
				array_filter(
					array_keys( $GLOBALS['av']['options'] ),
					static fn( $name ) => (bool) preg_match( av_like_to_regex( $pattern ), $name )
				)
			);
		}
	}
}

if ( ! function_exists( 'av_like_to_regex' ) ) {
	/**
	 * Translate a SQL LIKE pattern into a regex, honouring backslash escapes.
	 *
	 * @param string $pattern LIKE pattern.
	 *
	 * @return string
	 */
	function av_like_to_regex( string $pattern ): string {
		$out    = '';
		$length = strlen( $pattern );

		for ( $i = 0; $i < $length; $i++ ) {
			$char = $pattern[ $i ];

			if ( '\\' === $char && $i + 1 < $length ) {
				$out .= preg_quote( $pattern[ ++$i ], '#' );
				continue;
			}

			$out .= match ( $char ) {
				'%'     => '.*',
				'_'     => '.',
				default => preg_quote( $char, '#' ),
			};
		}

		return '#^' . $out . '$#';
	}
}

$GLOBALS['wpdb'] = new AV_Test_wpdb();


if ( ! function_exists( 'wp_remote_retrieve_response_code' ) ) {
	/**
	 * @param mixed $response Response.
	 *
	 * @return int
	 */
	function wp_remote_retrieve_response_code( $response ): int {
		return (int) ( $response['code'] ?? 200 );
	}
}

/**
 * A successful validateAddress body.
 *
 * Shaped after Google's documented response: a verdict, address components,
 * geocode, metadata and the USPS block.
 *
 * @param array $overrides Merged over the defaults.
 *
 * @return array
 */
function av_ok( array $overrides = [] ): array {
	return [
		'code' => 200,
		'body' => wp_json_encode( array_replace_recursive( [
			'result' => [
				'verdict' => [
					'inputGranularity'          => 'PREMISE',
					'validationGranularity'     => 'PREMISE',
					'geocodeGranularity'        => 'PREMISE',
					'addressComplete'           => true,
					'hasUnconfirmedComponents'  => false,
					'hasInferredComponents'     => false,
					'hasReplacedComponents'     => false,
				],
				'address' => [
					'formattedAddress' => '1600 Amphitheatre Pkwy, Mountain View, CA 94043-1351, USA',
					'postalAddress'    => [
						'regionCode'  => 'US',
						'postalCode'  => '94043-1351',
						'locality'    => 'Mountain View',
						'addressLines' => [ '1600 Amphitheatre Pkwy' ],
					],
					'addressComponents'      => [],
					'missingComponentTypes'  => [],
					'unconfirmedComponentTypes' => [],
				],
				'geocode' => [
					'location'  => [ 'latitude' => 37.4223878, 'longitude' => -122.0841877 ],
					'placeId'   => 'ChIJj61dQgK6j4AR4GeTYWZsKWw',
					'placeTypes' => [ 'premise' ],
				],
				'metadata' => [
					'business'    => true,
					'poBox'       => false,
					'residential' => false,
				],
				'uspsData' => [
					'standardizedAddress' => [ 'firstAddressLine' => '1600 AMPHITHEATRE PKWY' ],
					'dpvConfirmation'     => 'Y',
					'carrierRoute'        => 'C909',
				],
			],
			'responseId' => 'de22bfeb-8b1e-4b0c-9f5a-6f2f5f7ab3c1',
		], $overrides ) ),
	];
}

/**
 * The JSON body of the most recent request.
 *
 * @return array
 */
function av_last_body(): array {
	$bodies = $GLOBALS['av']['bodies'];
	$last   = end( $bodies ) ?: '{}';

	return json_decode( (string) $last, true ) ?: [];
}

$GLOBALS['wpdb'] = new AV_Test_wpdb();

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
