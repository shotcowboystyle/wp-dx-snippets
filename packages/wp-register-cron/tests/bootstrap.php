<?php
/**
 * PHPUnit bootstrap.
 *
 * A library, not a plugin. WordPress's cron functions are stubbed over a
 * queue held in a global, so a test can schedule, look, and unschedule
 * exactly as the real ones would — including the part that matters most,
 * which is that a hook may be in the queue more than once.
 *
 * @package Shotcowboystyle\RegisterCron
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', __DIR__ . '/' );
}

if ( ! defined( 'MINUTE_IN_SECONDS' ) ) {
	define( 'MINUTE_IN_SECONDS', 60 );
	define( 'HOUR_IN_SECONDS', 3600 );
	define( 'DAY_IN_SECONDS', 86400 );
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! function_exists( 'add_action' ) ) {
	function add_action( $hook, $callback, $priority = 10, $args = 1 ) {
		$GLOBALS['cron_hooks'][ $hook ][] = $callback;

		return true;
	}
}

if ( ! function_exists( 'add_filter' ) ) {
	function add_filter( $hook, $callback, $priority = 10, $args = 1 ) {
		$GLOBALS['cron_hooks'][ $hook ][] = $callback;

		return true;
	}
}

/*
 * The queue. Each entry is a hook, its arguments and when it next runs —
 * which is all wp_next_scheduled() and wp_clear_scheduled_hook() look at.
 */
if ( ! function_exists( 'wp_schedule_event' ) ) {
	function wp_schedule_event( $timestamp, $recurrence, $hook, $args = [], $wp_error = false ) {
		if ( ! is_numeric( $timestamp ) || $timestamp <= 0 ) {
			return false;
		}

		$GLOBALS['cron_queue'][] = [
			'hook'       => $hook,
			'args'       => $args,
			'timestamp'  => (int) $timestamp,
			'recurrence' => $recurrence,
		];

		return true;
	}
}

if ( ! function_exists( 'wp_schedule_single_event' ) ) {
	function wp_schedule_single_event( $timestamp, $hook, $args = [], $wp_error = false ) {
		return wp_schedule_event( $timestamp, '', $hook, $args );
	}
}

if ( ! function_exists( 'wp_next_scheduled' ) ) {
	function wp_next_scheduled( $hook, $args = [] ) {
		$times = [];

		foreach ( $GLOBALS['cron_queue'] ?? [] as $event ) {
			if ( $event['hook'] === $hook && $event['args'] === $args ) {
				$times[] = $event['timestamp'];
			}
		}

		return $times ? min( $times ) : false;
	}
}

if ( ! function_exists( 'wp_clear_scheduled_hook' ) ) {
	function wp_clear_scheduled_hook( $hook, $args = [], $wp_error = false ) {
		$before = count( $GLOBALS['cron_queue'] ?? [] );

		$GLOBALS['cron_queue'] = array_values(
			array_filter(
				$GLOBALS['cron_queue'] ?? [],
				static fn( array $event ): bool => ! ( $event['hook'] === $hook && $event['args'] === $args )
			)
		);

		return $before - count( $GLOBALS['cron_queue'] );
	}
}

if ( ! function_exists( 'wp_get_schedules' ) ) {
	function wp_get_schedules() {
		// Core's own four, plus whatever the filter adds.
		$schedules = [
			'hourly'     => [ 'interval' => HOUR_IN_SECONDS, 'display' => 'Once Hourly' ],
			'twicedaily' => [ 'interval' => 12 * HOUR_IN_SECONDS, 'display' => 'Twice Daily' ],
			'daily'      => [ 'interval' => DAY_IN_SECONDS, 'display' => 'Once Daily' ],
			'weekly'     => [ 'interval' => 7 * DAY_IN_SECONDS, 'display' => 'Once Weekly' ],
		];

		foreach ( $GLOBALS['cron_hooks']['cron_schedules'] ?? [] as $callback ) {
			$schedules = array_merge( $schedules, (array) $callback( [] ) );
		}

		return $schedules;
	}
}

/**
 * Forget everything a previous test set up.
 *
 * @return void
 */
function cron_reset_globals(): void {
	$GLOBALS['cron_hooks'] = [];
	$GLOBALS['cron_queue'] = [];

	foreach ( [ 'Shotcowboystyle\RegisterCron\Jobs' => 'jobs', 'Shotcowboystyle\RegisterCron\Schedules' => 'schedules' ] as $class => $property ) {
		( new ReflectionProperty( $class, $property ) )->setValue( null, [] );
	}

	( new ReflectionProperty( 'Shotcowboystyle\RegisterCron\Schedules', 'hooked' ) )->setValue( null, false );
}
