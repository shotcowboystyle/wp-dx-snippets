<?php
declare( strict_types=1 );

namespace Shotcowboystyle\S3\Tests\Utils;

use PHPUnit\Framework\Attributes\DataProvider;
use Shotcowboystyle\S3\Utils\Validate;
use PHPUnit\Framework\TestCase;

/**
 * Folder names typed by an admin become S3 key prefixes.
 *
 * The character check once used \s and $, so a tab, an embedded newline or a
 * trailing newline passed validation and ended up inside an object key.
 */
final class ValidateFolderNameTest extends TestCase {

	/**
	 * @return array<string, array{string}>
	 */
	public static function valid_names(): array {
		return array(
			'plain'      => array( 'invoices' ),
			'spaces'     => array( 'Q3 reports' ),
			'punctuated' => array( 'v1.2_final-cut' ),
		);
	}

	/**
	 * @return array<string, array{string}>
	 */
	public static function invalid_names(): array {
		return array(
			'empty'             => array( '' ),
			'too long'          => array( str_repeat( 'a', 64 ) ),
			'slash'             => array( 'a/b' ),
			'traversal'         => array( 'a..b' ),
			'leading dot'       => array( '.hidden' ),
			'trailing hyphen'   => array( 'name-' ),
			'double space'      => array( 'a  b' ),
			'reserved'          => array( 'con' ),
			'tab'               => array( "a\tb" ),
			'embedded newline'  => array( "a\nb" ),
			'trailing newline'  => array( "name\n" ),
			'carriage return'   => array( "a\rb" ),
		);
	}

	#[DataProvider( 'valid_names' )]
	public function test_accepts( string $name ): void {
		$this->assertTrue( Validate::folder_name( $name )['valid'] );
	}

	#[DataProvider( 'invalid_names' )]
	public function test_rejects( string $name ): void {
		$this->assertFalse( Validate::folder_name( $name )['valid'] );
	}
}
