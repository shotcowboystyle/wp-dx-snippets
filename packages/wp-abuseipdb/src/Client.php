<?php
/**
 * AbuseIPDB Client
 *
 * Wraps the AbuseIPDB Check API (https://docs.abuseipdb.com/) — a
 * community-sourced IP-abuse database with a generous free tier
 * (~1k checks/day without a paid plan). Exposes a single
 * `check_ip()` method that returns a confidence score (0-100) plus
 * supplementary fields (report count, country, usage type, etc.).
 *
 * Auth is via the `Key` header — set up in the AbuseIPDB account
 * dashboard. No account ID required.
 *
 * Caching is via WP transients keyed by IP, default TTL 1 hour.
 *
 * @package     Shotcowboystyle\AbuseIPDB
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\AbuseIPDB;

use Shotcowboystyle\AbuseIPDB\Response\Check;
use Shotcowboystyle\AbuseIPDB\Traits\Cache;
use WP_Error;

class Client {
	use Cache;

	/**
	 * Check endpoint URL.
	 */
	private const CHECK_ENDPOINT = 'https://api.abuseipdb.com/api/v2/check';

	/**
	 * AbuseIPDB API key.
	 *
	 * @var string
	 */
	private string $api_key;

	/**
	 * Maximum age (in days) of reports to consider when computing
	 * the confidence score. AbuseIPDB caps this at 365.
	 *
	 * @var int
	 */
	protected int $max_age_days;

	/**
	 * Constructor.
	 *
	 * @param string $api_key      AbuseIPDB API key.
	 * @param array  $args         Optional config.
	 *                             - max_age_days  (int)    default 90 (3 months)
	 *                             - cache_enabled (bool)   default true
	 *                             - cache_ttl     (int)    default 3600 (1 hour)
	 *                             - cache_prefix  (string) default 'abuseipdb_'
	 *                             - failure_ttl   (int)    default 60, how long a
	 *                               failed lookup is remembered so an outage does
	 *                               not cost every visitor a full timeout
	 */
	public function __construct( string $api_key, array $args = [] ) {
		$this->api_key      = $api_key;
		$this->max_age_days = isset( $args['max_age_days'] ) ? max( 1, min( 365, (int) $args['max_age_days'] ) ) : 90;

		if ( isset( $args['cache_enabled'] ) ) {
			$this->cache_enabled = (bool) $args['cache_enabled'];
		}
		if ( isset( $args['cache_ttl'] ) ) {
			$this->cache_ttl = max( 0, (int) $args['cache_ttl'] );
		}
		if ( isset( $args['cache_prefix'] ) ) {
			$this->cache_prefix = (string) $args['cache_prefix'];
		}
		if ( isset( $args['failure_ttl'] ) ) {
			$this->failure_ttl = max( 0, (int) $args['failure_ttl'] );
		}
	}

	/**
	 * Look up an IP's abuse confidence and reports.
	 *
	 * Returns a Check response wrapper on success, WP_Error on
	 * transport / auth / quota failure.
	 *
	 * @since 1.0.0
	 *
	 * @param string $ip IP address to check.
	 *
	 * @return Check|WP_Error
	 */
	public function check_ip( string $ip ) {
		$ip = trim( $ip );
		if ( $ip === '' ) {
			return new WP_Error( 'abuseipdb_missing_ip', 'AbuseIPDB requires an IP address.' );
		}

		if ( $this->api_key === '' ) {
			return new WP_Error( 'abuseipdb_missing_key', 'AbuseIPDB requires an API key.' );
		}

		$cached = $this->cache_get( $ip );
		if ( $cached !== null ) {
			return new Check( $cached );
		}

		// A lookup that just failed will almost certainly fail again. Answer
		// immediately rather than making this visitor wait out the timeout too.
		if ( $this->recently_failed( $ip ) ) {
			return new WP_Error(
				'abuseipdb_recent_failure',
				'AbuseIPDB lookup failed recently; not retrying yet.'
			);
		}

		$url = add_query_arg( [
			'ipAddress'    => $ip,
			'maxAgeInDays' => $this->max_age_days,
			'verbose'      => '',
		], self::CHECK_ENDPOINT );

		$response = wp_remote_get( $url, [
			'headers' => [
				'Key'    => $this->api_key,
				'Accept' => 'application/json',
			],
			'timeout' => 10,
		] );

		if ( is_wp_error( $response ) ) {
			$this->cache_failure( $ip );

			return $response;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = (string) wp_remote_retrieve_body( $response );
		$json = json_decode( $body, true );

		if ( ! is_array( $json ) ) {
			$this->cache_failure( $ip );

			return new WP_Error(
				'abuseipdb_bad_response',
				'AbuseIPDB returned an unparseable response.',
				[
					'status' => $code,
					'body' => $body,
				]
			);
		}

		// AbuseIPDB error responses have an `errors` array at the top
		// level rather than a `data` block. Surface them as WP_Errors.
		if ( $code >= 400 || isset( $json['errors'] ) ) {
			$first = (array) ( $json['errors'][0] ?? [] );

			$this->cache_failure( $ip );

			return new WP_Error(
				'abuseipdb_api_error',
				(string) ( $first['detail'] ?? 'AbuseIPDB API error.' ),
				[ 'status' => $code ]
			);
		}

		$data = (array) ( $json['data'] ?? [] );
		$this->cache_set( $ip, $data );

		return new Check( $data );
	}
}
