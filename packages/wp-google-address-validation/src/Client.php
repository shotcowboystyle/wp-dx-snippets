<?php
/**
 * Google Address Validation API Client Class
 *
 * @package     Shotcowboystyle\Google\AddressValidation
 * @copyright   Copyright (c) 2024, Shotcowboystyle Limited
 * @license     GPL2+
 * @version     1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Google\AddressValidation;

use Shotcowboystyle\Google\AddressValidation\Traits\FailureCache;
use Shotcowboystyle\Google\AddressValidation\Traits\Parameters;
use WP_Error;

/**
 * Class Client
 *
 * A comprehensive utility class for interacting with the Google Address Validation API.
 */
class Client {
	use FailureCache;
	use Parameters;

	/**
	 * Base URL for the Address Validation API
	 *
	 * @var string
	 */
	private const API_ENDPOINT = 'https://addressvalidation.googleapis.com/v1:validateAddress';

	/**
	 * Initialize the Address Validation client
	 *
	 * @param string $api_key          API key for Google Address Validation
	 * @param bool   $enable_cache     Whether to enable caching (default: true)
	 * @param int    $cache_expiration Cache expiration in seconds (default: 24 hours)
	 */
	public function __construct( string $api_key, bool $enable_cache = true, int $cache_expiration = DAY_IN_SECONDS ) {
		$this->set_api_key( $api_key );
		$this->set_cache_enabled( $enable_cache );
		$this->set_cache_expiration( $cache_expiration );
	}

	/**
	 * Validate an address
	 *
	 * @param string|array $address Address to validate (string or array of components)
	 * @param array        $options Additional options for validation (optional, overrides instance options)
	 *
	 * @return Response|WP_Error Response object or WP_Error on failure
	 */
	public function validate( $address, array $options = [] ) {
		// Merge instance options with provided options
		$final_options = array_merge( $this->get_all_options(), $options );

		// Prepare the request body
		$body = [
			'address' => $this->prepare_address( $address ),
		];

		// Add optional parameters
		if ( ! empty( $final_options['previous_response'] ) ) {
			$body['previousResponseId'] = $final_options['previous_response'];
		}

		if ( isset( $final_options['enable_usps'] ) ) {
			$body['enableUspsCass'] = (bool) $final_options['enable_usps'];
		}

		if ( ! empty( $final_options['language_options'] ) ) {
			$body['languageOptions'] = $final_options['language_options'];
		}

		if ( ! empty( $final_options['session_token'] ) ) {
			$body['sessionToken'] = $final_options['session_token'];
		}

		$cache_key = $this->get_cache_key( wp_json_encode( $body ) );

		if ( $this->is_cache_enabled() ) {
			$cached_data = get_transient( $cache_key );
			if ( false !== $cached_data ) {
				return new Response( $cached_data );
			}
		}

		if ( $this->recently_failed( $cache_key ) ) {
			return $this->recent_failure_error();
		}

		$response = $this->make_request( $body );

		if ( is_wp_error( $response ) ) {
			$this->cache_failure( $cache_key );

			return $response;
		}

		// Cache the response if caching is enabled
		if ( $this->is_cache_enabled() ) {
			set_transient( $cache_key, $response, $this->get_cache_expiration() );
		}

		return new Response( $response );
	}

	/**
	 * Prepare address data for API request
	 *
	 * @param string|array $address Address data
	 *
	 * @return array Formatted address data
	 */
	private function prepare_address( $address ): array {
		if ( is_string( $address ) ) {
			return [
				'addressLines' => [ $address ],
			];
		}

		$formatted    = [];
		$valid_fields = [
			'revision',
			'regionCode',
			'languageCode',
			'postalCode',
			'sortingCode',
			'administrativeArea',
			'locality',
			'sublocality',
			'addressLines',
		];

		foreach ( $valid_fields as $field ) {
			if ( isset( $address[ $field ] ) ) {
				if ( $field === 'addressLines' && is_string( $address[ $field ] ) ) {
					$formatted[ $field ] = [ $address[ $field ] ];
				} else {
					$formatted[ $field ] = $address[ $field ];
				}
			}
		}

		return $formatted;
	}

	/**
	 * Make a request to the Address Validation API
	 *
	 * @param array $body Request body parameters
	 *
	 * @return array|WP_Error Response array or WP_Error on failure
	 */
	private function make_request( array $body ) {
		$url = add_query_arg( [ 'key' => $this->get_api_key() ], self::API_ENDPOINT );

		$response = wp_remote_post( $url, [
			'timeout' => 15,
			'headers' => [
				'Content-Type' => 'application/json',
				'Accept'       => 'application/json',
			],
			'body'    => wp_json_encode( $body ),
		] );

		if ( is_wp_error( $response ) ) {
			return new WP_Error(
				'api_error',
				sprintf(
					/* translators: %s: the error message returned by WP_Http. */
					__( 'Address Validation API request failed: %s', 'shotcowboystyle' ),
					$response->get_error_message()
				)
			);
		}

		$response_code = wp_remote_retrieve_response_code( $response );
		if ( $response_code !== 200 ) {
			return new WP_Error(
				'api_error',
				sprintf(
					/* translators: %d: the HTTP status code Google returned. */
					__( 'Address Validation API returned error code: %d', 'shotcowboystyle' ),
					$response_code
				)
			);
		}

		$body = wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( json_last_error() !== JSON_ERROR_NONE ) {
			return new WP_Error(
				'json_error',
				__( 'Failed to parse Address Validation API response', 'shotcowboystyle' )
			);
		}

		if ( ! is_array( $data ) ) {
			return new WP_Error(
				'json_error',
				__( 'Address Validation API response was not in the expected shape.', 'shotcowboystyle' )
			);
		}

		if ( isset( $data['error'] ) ) {
			return new WP_Error(
				'api_error',
				sprintf(
					/* translators: %s: the message from Google's error object. */
					__( 'Address Validation API returned error: %s', 'shotcowboystyle' ),
					$data['error']['message'] ?? 'Unknown error'
				)
			);
		}

		return $data;
	}

	/**
	 * Generate cache key
	 *
	 * @param string $identifier Cache identifier
	 *
	 * @return string Cache key
	 */
	private function get_cache_key( string $identifier ): string {
		return 'google_address_validation_' . md5( $identifier . $this->api_key );
	}

	/**
	 * Clear cached data
	 *
	 * @param string|null $identifier Optional specific cache to clear
	 *
	 * @return bool True on success, false on failure
	 */
	public function clear_cache( ?string $identifier = null ): bool {
		if ( $identifier !== null ) {
			return delete_transient( $this->get_cache_key( $identifier ) );
		}

		global $wpdb;

		/*
		 * Find the names, then let delete_transient() do the deleting.
		 *
		 * A raw DELETE on _transient_google_address_validation_% leaves every
		 * matching _transient_timeout_% row behind -- those do not carry the
		 * prefix, so the LIKE never sees them and each cached validation
		 * orphans one options row, permanently. delete_transient() removes both
		 * halves, fires the delete_transient_* hooks, and clears the entry from
		 * an external object cache, none of which a raw DELETE does.
		 */
		$like = $wpdb->esc_like( '_transient_google_address_validation_' ) . '%';

		// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery,WordPress.DB.DirectDatabaseQuery.NoCaching
		$names = $wpdb->get_col(
			$wpdb->prepare( "SELECT option_name FROM {$wpdb->options} WHERE option_name LIKE %s", $like )
		);

		foreach ( (array) $names as $name ) {
			delete_transient( substr( (string) $name, strlen( '_transient_' ) ) );
		}

		return true;
	}
}
