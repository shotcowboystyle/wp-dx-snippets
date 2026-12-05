<?php
/**
 * Schedules
 *
 * @package     Shotcowboystyle\RegisterCron
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL2+
 * @since       2.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterCron;

/**
 * Recurrences beyond the four WordPress ships.
 *
 * Core offers hourly, twicedaily, daily and weekly, and anything else has to
 * be added through the `cron_schedules` filter — which is a filter every
 * plugin writes the same three lines for.
 *
 * Registered rather than filtered so that two plugins asking for the same
 * five-minute schedule get one, and so that a schedule can be looked up
 * before it is used: scheduling an event against a recurrence that does not
 * exist gives you an event that never runs again after the first time, with
 * nothing to say so.
 */
final class Schedules {

	/**
	 * Everything registered, by name.
	 *
	 * @var array<string, array{interval: int, display: string}>
	 */
	private static array $schedules = [];

	/**
	 * Whether the filter is attached.
	 *
	 * @var bool
	 */
	private static bool $hooked = false;

	/**
	 * Add a recurrence.
	 *
	 * @param string $name     How events refer to it.
	 * @param int    $interval Seconds between runs.
	 * @param string $display  What the reader sees, translated by the caller.
	 *
	 * @return bool False if the interval is not a positive number of seconds.
	 */
	public static function add( string $name, int $interval, string $display = '' ): bool {
		if ( '' === $name || $interval < 1 ) {
			return false;
		}

		self::$schedules[ $name ] = [
			'interval' => $interval,
			'display'  => '' === $display ? $name : $display,
		];

		if ( ! self::$hooked ) {
			self::$hooked = true;

			add_filter( 'cron_schedules', [ self::class, 'apply' ] ); // phpcs:ignore WordPress.WP.CronInterval.ChangeDetected
		}

		return true;
	}

	/**
	 * Hand WordPress the schedules.
	 *
	 * Existing ones are not replaced: core's own four, and anything another
	 * plugin registered first, stay as they are. A plugin quietly changing
	 * what `daily` means for the whole site is the thing this avoids.
	 *
	 * @param array<string, mixed> $schedules What WordPress has so far.
	 *
	 * @return array<string, mixed>
	 */
	public static function apply( $schedules ): array {
		$schedules = (array) $schedules;

		foreach ( self::$schedules as $name => $schedule ) {
			if ( ! isset( $schedules[ $name ] ) ) {
				$schedules[ $name ] = $schedule;
			}
		}

		return $schedules;
	}

	/**
	 * Whether a recurrence exists, core's or anybody's.
	 *
	 * @param string $name The recurrence.
	 *
	 * @return bool
	 */
	public static function exists( string $name ): bool {
		if ( isset( self::$schedules[ $name ] ) ) {
			return true;
		}

		return function_exists( 'wp_get_schedules' ) && isset( wp_get_schedules()[ $name ] );
	}

	/**
	 * Everything this library registered.
	 *
	 * @return array<string, array{interval: int, display: string}>
	 */
	public static function all(): array {
		return self::$schedules;
	}
}
