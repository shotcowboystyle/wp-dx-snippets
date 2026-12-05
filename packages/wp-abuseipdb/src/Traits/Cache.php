<?php
/**
 * Transient Cache Trait
 *
 * AbuseIPDB lookups are keyed by IP, so cache keys are simple
 * `prefix + ip` strings. Default TTL is one hour — long enough to
 * deduplicate burst checkout traffic but short enough to pick up
 * fresh abuse reports.
 *
 * @package     Shotcowboystyle\AbuseIPDB
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\AbuseIPDB\Traits;

trait Cache {

	/**
	 * Whether response caching is enabled.
	 *
	 * @var bool
	 */
	protected bool $cache_enabled = true;

	/**
	 * Cache TTL in seconds.
	 *
	 * @var int
	 */
	protected int $cache_ttl = 3600;

	/**
	 * Cache key prefix.
	 *
	 * @var string
	 */
	protected string $cache_prefix = 'abuseipdb_';

	/**
	 * How long a failed lookup is remembered.
	 *
	 * Short on purpose. Long enough that an outage does not cost every
	 * visitor a full timeout, short enough that a recovered API is picked up
	 * within a minute.
	 *
	 * @var int
	 */
	protected int $failure_ttl = 60;

	/**
	 * Build the transient key for a lookup.
	 *
	 * The key covers the request, not just the IP. The confidence score is
	 * computed over the max-age window, so two clients configured with
	 * different windows ask different questions and must not share an answer
	 * -- a 365-day client reading a 90-day client's cached score gets a
	 * number that was never true for its own window.
	 *
	 * @param string $ip    IP address.
	 * @param string $scope Cache scope, 'response' or 'failure'.
	 *
	 * @return string
	 */
	protected function cache_key( string $ip, string $scope = 'response' ): string {
		return $this->cache_prefix . $scope . '_' . md5( $ip . '|' . $this->max_age_days );
	}

	/**
	 * Read a cached lookup for the given IP.
	 *
	 * @param string $ip IP address.
	 *
	 * @return array|null
	 */
	protected function cache_get( string $ip ): ?array {
		if ( ! $this->cache_enabled ) {
			return null;
		}

		$cached = get_transient( $this->cache_key( $ip ) );

		return is_array( $cached ) ? $cached : null;
	}

	/**
	 * Store a lookup response.
	 *
	 * @param string $ip   IP address.
	 * @param array  $data Response payload.
	 *
	 * @return void
	 */
	protected function cache_set( string $ip, array $data ): void {
		if ( ! $this->cache_enabled ) {
			return;
		}

		set_transient( $this->cache_key( $ip ), $data, $this->cache_ttl );
	}

	/**
	 * Whether a recent lookup for this IP failed.
	 *
	 * @param string $ip IP address.
	 *
	 * @return bool
	 */
	protected function recently_failed( string $ip ): bool {
		if ( ! $this->cache_enabled ) {
			return false;
		}

		return (bool) get_transient( $this->cache_key( $ip, 'failure' ) );
	}

	/**
	 * Remember that a lookup failed.
	 *
	 * Without this an outage costs every single visitor the full HTTP
	 * timeout, one after another, on whatever page the lookup runs on. For a
	 * checkout that is the difference between a slow page and an abandoned
	 * basket.
	 *
	 * @param string $ip IP address.
	 *
	 * @return void
	 */
	protected function cache_failure( string $ip ): void {
		if ( ! $this->cache_enabled || $this->failure_ttl <= 0 ) {
			return;
		}

		set_transient( $this->cache_key( $ip, 'failure' ), 1, $this->failure_ttl );
	}
}
