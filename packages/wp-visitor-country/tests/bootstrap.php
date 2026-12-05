<?php
/**
 * PHPUnit bootstrap.
 *
 * @package Shotcowboystyle\VisitorCountry
 */

declare( strict_types=1 );

/**
 * Registered filter callbacks, by hook.
 *
 * @var array<string, array<int, callable>>
 */
$GLOBALS['vc_filters'] = [];

if ( ! function_exists( 'add_filter' ) ) {
	/**
	 * Register a filter callback.
	 *
	 * @param string   $hook     Hook name.
	 * @param callable $callback Callback.
	 *
	 * @return bool
	 */
	function add_filter( string $hook, callable $callback ): bool {
		$GLOBALS['vc_filters'][ $hook ][] = $callback;

		return true;
	}
}

if ( ! function_exists( 'apply_filters' ) ) {
	/**
	 * Run a value through the callbacks registered for a hook.
	 *
	 * @param string $hook  Hook name.
	 * @param mixed  $value Value.
	 * @param mixed  ...$args Further arguments.
	 *
	 * @return mixed
	 */
	function apply_filters( string $hook, $value, ...$args ) {
		foreach ( $GLOBALS['vc_filters'][ $hook ] ?? [] as $callback ) {
			$value = $callback( $value, ...$args );
		}

		return $value;
	}
}

if ( ! function_exists( 'wp_unslash' ) ) {
	/**
	 * Core strips the slashes it added to the superglobals on load.
	 *
	 * @param mixed $value Value.
	 *
	 * @return mixed
	 */
	function wp_unslash( $value ) {
		if ( is_array( $value ) ) {
			return array_map( 'wp_unslash', $value );
		}

		return is_string( $value ) ? stripslashes( $value ) : $value;
	}
}

/**
 * Forget every registered filter.
 *
 * The hook registry is a global, so a test that adds a filter would otherwise
 * be visible to every test that runs after it.
 *
 * @return void
 */
function vc_reset_filters(): void {
	$GLOBALS['vc_filters'] = [];
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';
