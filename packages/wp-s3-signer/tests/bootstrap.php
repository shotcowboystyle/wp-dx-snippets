<?php
/**
 * Test bootstrap.
 *
 * The suite runs without WordPress: signing, addressing and validation are
 * pure PHP. The one WordPress function the code under test reaches is
 * esc_html(), which the exception messages run their interpolated values
 * through, so it is stubbed here with the same behaviour.
 */

declare( strict_types=1 );

require_once dirname( __DIR__ ) . '/vendor/autoload.php';

if ( ! function_exists( 'esc_html' ) ) {
	/**
	 * Stand-in for WordPress's esc_html().
	 *
	 * @param mixed $text Value to escape.
	 *
	 * @return string
	 */
	function esc_html( $text ): string {
		return htmlspecialchars( (string) $text, ENT_QUOTES, 'UTF-8' );
	}
}
