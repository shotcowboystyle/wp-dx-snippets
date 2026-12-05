<?php
/**
 * Transient Cache Trait
 *
 * Provides per-request response caching keyed by a hash of the
 * request payload, so repeated lookups for the same IP/email tuple
 * during one rule-evaluation pass don't cost multiple API calls.
 *
 * Cache lives in WP transients — TTL defaults to 10 minutes which
 * is enough to deduplicate a busy checkout request without holding
 * stale fraud scores past their useful life.
 *
 * @package     Shotcowboystyle\MaxMind\MinFraud
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\MaxMind\MinFraud\Traits;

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
	protected int $cache_ttl = 600;

	/**
	 * Cache key prefix.
	 *
	 * @var string
	 */
	protected string $cache_prefix = 'mm_minfraud_';

	/**
	 * Read a cached response by request payload.
	 *
	 * Returns null when caching is disabled or there's no hit.
	 *
	 * @param array $payload The request payload that uniquely identifies the call.
	 *
	 * @return array|null
	 */
	protected function cache_get( array $payload ): ?array {
		if ( ! $this->cache_enabled ) {
			return null;
		}

		$cached = get_transient( $this->cache_key( $payload ) );

		return is_array( $cached ) ? $cached : null;
	}

	/**
	 * Persist a response to the cache.
	 *
	 * @param array $payload  Request payload.
	 * @param array $response Response data to cache.
	 *
	 * @return void
	 */
	protected function cache_set( array $payload, array $response ): void {
		if ( ! $this->cache_enabled ) {
			return;
		}

		set_transient( $this->cache_key( $payload ), $response, $this->cache_ttl );
	}

	/**
	 * Build a stable cache key from the payload.
	 *
	 * @param array $payload Request payload.
	 *
	 * @return string
	 */
	private function cache_key( array $payload ): string {
		ksort( $payload );

		return $this->cache_prefix . md5( wp_json_encode( $payload ) );
	}
}
