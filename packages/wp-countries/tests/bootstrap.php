<?php
/**
 * PHPUnit bootstrap.
 *
 * @package Shotcowboystyle\Countries
 */

declare( strict_types=1 );

if ( ! defined( 'ABSPATH' ) ) {
	define( 'ABSPATH', dirname( __DIR__ ) . '/' );
}

if ( ! function_exists( 'esc_html' ) ) {
	/**
	 * Core's HTML escaper, near enough.
	 *
	 * @param string $text Text.
	 *
	 * @return string
	 */
	function esc_html( string $text ): string {
		return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
	}
}

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

/*
 * And src/Functions.php again, deliberately.
 *
 * It is a Composer `files` entry, so it already ran when PHPUnit loaded the
 * autoloader -- before this bootstrap, when ABSPATH was not yet defined, so it
 * returned without declaring anything. `require` rather than `require_once`,
 * because Composer already included this path and the _once form would match
 * it and do nothing. Everything in there is guarded by function_exists().
 */
require dirname( __DIR__ ) . '/src/Functions.php';
