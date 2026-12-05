<?php
/**
 * MaxMind minFraud Client
 *
 * Thin wrapper around the minFraud Score REST endpoint. Score is the
 * cheapest of MaxMind's three minFraud tiers (Score / Insights /
 * Factors) and returns just the 0-99 risk score — which is the
 * primary signal a rules engine cares about. Insights and Factors
 * give richer subscores at higher cost; out of scope for v1.
 *
 * Authentication is HTTP Basic with the account ID as the username
 * and the license key as the password — same shape as cURL examples
 * in MaxMind's docs.
 *
 * Caching is via WP transients keyed by a hash of the request
 * payload, so back-to-back calls in the same rule-evaluation pass
 * for the same IP/email tuple don't incur duplicate API calls.
 *
 * @package     Shotcowboystyle\MaxMind\MinFraud
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\MaxMind\MinFraud;

use Shotcowboystyle\MaxMind\MinFraud\Response\Score;
use Shotcowboystyle\MaxMind\MinFraud\Traits\Cache;
use WP_Error;

class Client {
	use Cache;

	/**
	 * Score endpoint URL.
	 */
	private const SCORE_ENDPOINT = 'https://minfraud.maxmind.com/minfraud/v2.0/score';

	/**
	 * MaxMind account ID.
	 *
	 * @var string
	 */
	private string $account_id;

	/**
	 * MaxMind license key.
	 *
	 * @var string
	 */
	private string $license_key;

	/**
	 * Constructor.
	 *
	 * @param string $account_id  Numeric account ID (find in MaxMind dashboard).
	 * @param string $license_key minFraud license key.
	 * @param array  $args        Optional config.
	 *                            - cache_enabled (bool)   default true
	 *                            - cache_ttl     (int)    default 600
	 *                            - cache_prefix  (string) default 'mm_minfraud_'
	 */
	public function __construct( string $account_id, string $license_key, array $args = [] ) {
		$this->account_id  = $account_id;
		$this->license_key = $license_key;

		if ( isset( $args['cache_enabled'] ) ) {
			$this->cache_enabled = (bool) $args['cache_enabled'];
		}
		if ( isset( $args['cache_ttl'] ) ) {
			$this->cache_ttl = max( 0, (int) $args['cache_ttl'] );
		}
		if ( isset( $args['cache_prefix'] ) ) {
			$this->cache_prefix = (string) $args['cache_prefix'];
		}
	}

	/**
	 * Hit the Score endpoint with a request payload.
	 *
	 * Payload shape mirrors MaxMind's spec — minimal version is just
	 * `device.ip_address`, but callers SHOULD include `email.address`,
	 * `account.user_id`, `billing.*`, `payment.*`, `event.*` etc.
	 * when available for higher-quality scoring. See
	 * https://dev.maxmind.com/minfraud/api-documentation/requests
	 *
	 * Returns a Score response wrapper on success, WP_Error on
	 * transport / auth / quota failure.
	 *
	 * @since 1.0.0
	 *
	 * @param array $payload Request body (see MaxMind docs).
	 *
	 * @return Score|WP_Error
	 */
	public function check_score( array $payload ) {
		if ( $this->account_id === '' || $this->license_key === '' ) {
			return new WP_Error(
				'minfraud_missing_credentials',
				'MaxMind minFraud requires an account ID and license key.'
			);
		}

		$cached = $this->cache_get( $payload );
		if ( $cached !== null ) {
			return new Score( $cached );
		}

		$response = wp_remote_post( self::SCORE_ENDPOINT, [
			'headers' => [
				'Content-Type'  => 'application/json',
				'Accept'        => 'application/json',
				'Authorization' => 'Basic ' . base64_encode( $this->account_id . ':' . $this->license_key ),
			],
			'body'    => wp_json_encode( $payload ),
			'timeout' => 10,
		] );

		if ( is_wp_error( $response ) ) {
			return $response;
		}

		$code = (int) wp_remote_retrieve_response_code( $response );
		$body = (string) wp_remote_retrieve_body( $response );
		$data = json_decode( $body, true );

		if ( ! is_array( $data ) ) {
			return new WP_Error(
				'minfraud_bad_response',
				'MaxMind minFraud returned an unparseable response.',
				[
					'status' => $code,
					'body' => $body,
				]
			);
		}

		// MaxMind error responses include `code` and `error` fields
		// rather than score data — surface them as WP_Errors so
		// callers don't accidentally treat an error like a 0 score.
		if ( $code >= 400 || isset( $data['code'] ) ) {
			return new WP_Error(
				'minfraud_api_error',
				(string) ( $data['error'] ?? 'minFraud API error.' ),
				[
					'status' => $code,
					'code' => (string) ( $data['code'] ?? '' ),
				]
			);
		}

		$this->cache_set( $payload, $data );

		return new Score( $data );
	}
}
