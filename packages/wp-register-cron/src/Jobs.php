<?php
/**
 * Jobs
 *
 * @package     Shotcowboystyle\RegisterCron
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL2+
 * @since       2.0.0
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterCron;

/**
 * A scheduled job: a hook, a recurrence and something to run.
 *
 * Two halves that have to happen at different times and are easy to get
 * wrong separately. The callback has to be attached on *every* request,
 * because WP-Cron fires the hook on some later request than the one that
 * scheduled it — a callback attached only at activation means an event that
 * fires into an empty room for ever, and nothing reports it. The scheduling
 * has to happen only once, because scheduling the same hook twice runs the
 * job twice.
 *
 * So registering does both: attaches now, schedules only if nothing already
 * has.
 */
final class Jobs {

	/**
	 * Everything registered, by hook.
	 *
	 * @var array<string, array<string, mixed>>
	 */
	private static array $jobs = [];

	/**
	 * Register a job.
	 *
	 * @param string               $hook   The action WP-Cron will fire.
	 * @param array<string, mixed> $config Its configuration.
	 *
	 * @return bool False if the job cannot run as described.
	 */
	public static function add( string $hook, array $config ): bool {
		$config = array_merge(
			[
				'callback' => null,
				'schedule' => '',
				'args'     => [],
				'start'    => 0,
			],
			$config
		);

		if ( '' === $hook || ! is_callable( $config['callback'] ) ) {
			return false;
		}

		// A recurrence nothing has registered gives an event that runs once
		// and never again, with nothing to say why. Better to refuse it than
		// to schedule something that quietly stops.
		if ( '' !== $config['schedule'] && ! Schedules::exists( (string) $config['schedule'] ) ) {
			return false;
		}

		self::$jobs[ $hook ] = $config;

		add_action( $hook, $config['callback'] );

		self::schedule( $hook, $config );

		return true;
	}

	/**
	 * Put it in the queue, if it is not there already.
	 *
	 * @param string               $hook   The action.
	 * @param array<string, mixed> $config Its configuration.
	 *
	 * @return void
	 */
	private static function schedule( string $hook, array $config ): void {
		$args = (array) $config['args'];

		if ( wp_next_scheduled( $hook, $args ) ) {
			return;
		}

		// Now, unless a first run was named. Not a moment in the past: core
		// refuses a non-positive timestamp, and a start time that has been
		// and gone is the commonest way a job is scheduled and never runs.
		$start = (int) $config['start'];
		$start = $start > 0 ? $start : time();

		if ( '' === $config['schedule'] ) {
			wp_schedule_single_event( $start, $hook, $args );

			return;
		}

		wp_schedule_event( $start, (string) $config['schedule'], $hook, $args );
	}

	/**
	 * Take a job out of the queue.
	 *
	 * What a plugin calls on uninstall, and the reason this library is worth
	 * having: an orphaned cron event outlives the plugin that made it and
	 * fires into code that is no longer there, on somebody else's site, for
	 * ever.
	 *
	 * wp_clear_scheduled_hook(), not wp_unschedule_event(), because the
	 * latter removes one occurrence at one timestamp — and a hook scheduled
	 * twice by accident is exactly the mess uninstall is supposed to tidy.
	 *
	 * @param string            $hook The action.
	 * @param array<int, mixed> $args The arguments it was scheduled with.
	 *
	 * @return bool
	 */
	public static function remove( string $hook, array $args = [] ): bool {
		unset( self::$jobs[ $hook ] );

		return false !== wp_clear_scheduled_hook( $hook, $args );
	}

	/**
	 * Take every job this plugin registered out of the queue.
	 *
	 * @return int How many hooks were cleared.
	 */
	public static function remove_all(): int {
		$cleared = 0;

		foreach ( self::$jobs as $hook => $config ) {
			if ( self::remove( $hook, (array) $config['args'] ) ) {
				++$cleared;
			}
		}

		return $cleared;
	}

	/**
	 * When a job next runs, or null if it is not queued.
	 *
	 * @param string            $hook The action.
	 * @param array<int, mixed> $args The arguments it was scheduled with.
	 *
	 * @return int|null
	 */
	public static function next_run( string $hook, array $args = [] ): ?int {
		$timestamp = wp_next_scheduled( $hook, $args );

		return false === $timestamp ? null : (int) $timestamp;
	}

	/**
	 * Everything registered.
	 *
	 * @return array<string, array<string, mixed>>
	 */
	public static function all(): array {
		return self::$jobs;
	}
}
