<?php
/**
 * AbuseIPDB Check Response Wrapper
 *
 * Wraps the JSON returned by AbuseIPDB's `/api/v2/check` endpoint.
 * Exposes the fields most useful for fraud rules — `confidence_score`
 * (0-100), `total_reports`, `country_code`, and the convenience
 * `is_abusive()` boolean — without leaking the raw shape.
 *
 * AbuseIPDB documents threshold guidance: ≥75 high confidence of
 * abuse, ≥90 very high. Most production deployments use ≥75 as the
 * block threshold.
 *
 * @package     Shotcowboystyle\AbuseIPDB\Response
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\AbuseIPDB\Response;

class Check {

	/**
	 * Decoded response data.
	 *
	 * @var array
	 */
	private array $data;

	/**
	 * Constructor.
	 *
	 * @param array $data Decoded `data` block from AbuseIPDB response.
	 */
	public function __construct( array $data ) {
		$this->data = $data;
	}

	/**
	 * The 0-100 abuse confidence score.
	 *
	 * @return int
	 */
	public function get_confidence_score(): int {
		return (int) ( $this->data['abuseConfidenceScore'] ?? 0 );
	}

	/**
	 * Convenience boolean — true when the confidence score meets or
	 * exceeds the supplied threshold (default 75, AbuseIPDB's
	 * documented "high confidence" cutoff).
	 *
	 * @param int $threshold Confidence threshold to test against.
	 *
	 * @return bool
	 */
	public function is_abusive( int $threshold = 75 ): bool {
		return $this->get_confidence_score() >= $threshold;
	}

	/**
	 * Total number of distinct reports across the AbuseIPDB
	 * community for this IP.
	 *
	 * @return int
	 */
	public function get_total_reports(): int {
		return (int) ( $this->data['totalReports'] ?? 0 );
	}

	/**
	 * Number of distinct users who have reported this IP.
	 *
	 * @return int
	 */
	public function get_distinct_reporters(): int {
		return (int) ( $this->data['numDistinctUsers'] ?? 0 );
	}

	/**
	 * ISO-2 country code for the IP.
	 *
	 * @return string
	 */
	public function get_country_code(): string {
		return strtoupper( (string) ( $this->data['countryCode'] ?? '' ) );
	}

	/**
	 * AbuseIPDB's "usage type" classification — "Data Center/Web
	 * Hosting/Transit" for hosting IPs, "Fixed Line ISP" for
	 * residential, etc. Useful as a coarser hosting/datacenter
	 * signal.
	 *
	 * @return string
	 */
	public function get_usage_type(): string {
		return (string) ( $this->data['usageType'] ?? '' );
	}

	/**
	 * Whether AbuseIPDB classifies the IP as on a public allowlist
	 * (Google, Cloudflare, etc.) — handy as an inverse signal so
	 * legitimate crawler traffic doesn't trip rules.
	 *
	 * @return bool
	 */
	public function is_whitelisted(): bool {
		return (bool) ( $this->data['isWhitelisted'] ?? false );
	}

	/**
	 * Whether the IP is hosted in an AbuseIPDB-known Tor exit
	 * relay.
	 *
	 * @return bool
	 */
	public function is_tor(): bool {
		return (bool) ( $this->data['isTor'] ?? false );
	}

	/**
	 * Days since the most recent report for this IP, or null when
	 * there are no reports.
	 *
	 * @return int|null
	 */
	public function get_last_reported_days(): ?int {
		$last = (string) ( $this->data['lastReportedAt'] ?? '' );
		if ( $last === '' ) {
			return null;
		}

		$ts = strtotime( $last );
		if ( $ts === false ) {
			return null;
		}

		return (int) floor( ( time() - $ts ) / DAY_IN_SECONDS );
	}

	/**
	 * Raw decoded data — escape hatch.
	 *
	 * @return array
	 */
	public function to_array(): array {
		return $this->data;
	}
}
