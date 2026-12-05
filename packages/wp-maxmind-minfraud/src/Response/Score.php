<?php
/**
 * minFraud Score Response Wrapper
 *
 * Thin getter-friendly wrapper around the JSON returned by the
 * minFraud Score endpoint. Exposes the fields a rules engine
 * actually cares about (`risk_score`, `is_high_risk`, `id`,
 * `funds_remaining`, `queries_remaining`) without exposing the
 * raw decoded JSON shape — keeps the dependent code stable across
 * MaxMind response-format changes.
 *
 * The Score API returns just the headline 0-99 risk score plus a
 * unique query id. For richer data (IP location subscores, email
 * subscores, etc.) callers should hit Insights or Factors — those
 * cost more per query and aren't covered by this library yet.
 *
 * @package     Shotcowboystyle\MaxMind\MinFraud\Response
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\MaxMind\MinFraud\Response;

class Score {

	/**
	 * The raw decoded response.
	 *
	 * @var array
	 */
	private array $data;

	/**
	 * Constructor.
	 *
	 * @param array $data Decoded response body.
	 */
	public function __construct( array $data ) {
		$this->data = $data;
	}

	/**
	 * The 0-99 risk score (decimal, often integer-like — `0.01` to `99`).
	 *
	 * MaxMind documents thresholds: ≥0.5 elevated, ≥75 high risk,
	 * ≥85 very high. Higher = more likely fraud.
	 *
	 * @return float
	 */
	public function get_risk_score(): float {
		return (float) ( $this->data['risk_score'] ?? 0 );
	}

	/**
	 * Convenience boolean — true when the risk score meets or exceeds
	 * the supplied threshold (default 75, matching MaxMind's
	 * documented "high risk" cutoff).
	 *
	 * @param float $threshold Risk-score threshold to test against.
	 *
	 * @return bool
	 */
	public function is_high_risk( float $threshold = 75.0 ): bool {
		return $this->get_risk_score() >= $threshold;
	}

	/**
	 * The unique query ID returned by minFraud — useful for cross-
	 * referencing in their dashboard / dispute workflow.
	 *
	 * @return string
	 */
	public function get_query_id(): string {
		return (string) ( $this->data['id'] ?? '' );
	}

	/**
	 * Account funds remaining (USD), reported on every successful
	 * call. Useful for budget alerts.
	 *
	 * @return float
	 */
	public function get_funds_remaining(): float {
		return (float) ( $this->data['funds_remaining'] ?? 0 );
	}

	/**
	 * Number of queries remaining on the current account, when
	 * MaxMind reports it.
	 *
	 * @return int
	 */
	public function get_queries_remaining(): int {
		return (int) ( $this->data['queries_remaining'] ?? 0 );
	}

	/**
	 * Any non-fatal warnings MaxMind included in the response. Each
	 * warning is an associative array with `code`, `warning`, and
	 * `input_pointer` fields. Worth surfacing for ops debugging.
	 *
	 * @return array
	 */
	public function get_warnings(): array {
		return (array) ( $this->data['warnings'] ?? [] );
	}

	/**
	 * Raw decoded body — escape hatch for callers that need a field
	 * we haven't exposed via a method yet.
	 *
	 * @return array
	 */
	public function to_array(): array {
		return $this->data;
	}
}
