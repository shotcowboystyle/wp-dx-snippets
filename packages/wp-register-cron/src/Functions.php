<?php
/**
 * Registration
 *
 * @package     Shotcowboystyle\RegisterCron
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL2+
 * @since       2.0.0
 */

declare( strict_types=1 );

use Shotcowboystyle\RegisterCron\Jobs;
use Shotcowboystyle\RegisterCron\Schedules;

if ( ! function_exists( 'register_cron_schedule' ) ) {
	/**
	 * Add a recurrence beyond the four WordPress ships.
	 *
	 *     register_cron_schedule( 'every_five_minutes', 5 * MINUTE_IN_SECONDS, __( 'Every five minutes', 'my-plugin' ) );
	 *
	 * @param string $name     How events refer to it.
	 * @param int    $interval Seconds between runs.
	 * @param string $display  What the reader sees.
	 *
	 * @return bool
	 */
	function register_cron_schedule( string $name, int $interval, string $display = '' ): bool {
		return Schedules::add( $name, $interval, $display );
	}
}

if ( ! function_exists( 'register_cron_job' ) ) {
	/**
	 * Register a scheduled job.
	 *
	 *     register_cron_job( 'myplugin_sync', [
	 *         'schedule' => 'daily',
	 *         'callback' => 'myplugin_run_sync',
	 *     ] );
	 *
	 * Call it on every request — on `init` or `plugins_loaded`, not on
	 * activation. Attaching the callback is what has to happen every time;
	 * the scheduling only happens once and this works out which.
	 *
	 * @param string               $hook   The action WP-Cron will fire.
	 * @param array<string, mixed> $config schedule, callback, args, start.
	 *
	 * @return bool
	 */
	function register_cron_job( string $hook, array $config ): bool {
		return Jobs::add( $hook, $config );
	}
}

if ( ! function_exists( 'unregister_cron_job' ) ) {
	/**
	 * Take a job out of the queue. For uninstall.
	 *
	 * @param string            $hook The action.
	 * @param array<int, mixed> $args The arguments it was scheduled with.
	 *
	 * @return bool
	 */
	function unregister_cron_job( string $hook, array $args = [] ): bool {
		return Jobs::remove( $hook, $args );
	}
}

if ( ! function_exists( 'unregister_cron_jobs' ) ) {
	/**
	 * Take every job this plugin registered out of the queue.
	 *
	 * @return int How many hooks were cleared.
	 */
	function unregister_cron_jobs(): int {
		return Jobs::remove_all();
	}
}

if ( ! function_exists( 'cron_job_next_run' ) ) {
	/**
	 * When a job next runs, or null if it is not queued.
	 *
	 * @param string            $hook The action.
	 * @param array<int, mixed> $args The arguments it was scheduled with.
	 *
	 * @return int|null
	 */
	function cron_job_next_run( string $hook, array $args = [] ): ?int {
		return Jobs::next_run( $hook, $args );
	}
}
