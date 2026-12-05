<?php
/**
 * Score tests.
 *
 * @package Shotcowboystyle\MaxMind\MinFraud
 */

declare( strict_types=1 );

namespace Shotcowboystyle\MaxMind\MinFraud\Tests;

use Shotcowboystyle\MaxMind\MinFraud\Response\Score;
use PHPUnit\Framework\TestCase;

/**
 * Covers Score.
 */
final class ScoreTest extends TestCase {

	/**
	 * Fields are read out with their documented types.
	 *
	 * @return void
	 */
	public function test_reads_fields(): void {
		$score = new Score( [
			'id'                => 'abc-123',
			'risk_score'        => 88.25,
			'funds_remaining'   => 3.5,
			'queries_remaining' => 17,
		] );

		$this->assertSame( 88.25, $score->get_risk_score() );
		$this->assertSame( 'abc-123', $score->get_query_id() );
		$this->assertSame( 3.5, $score->get_funds_remaining() );
		$this->assertSame( 17, $score->get_queries_remaining() );
	}

	/**
	 * An empty response reads as zeroes rather than throwing.
	 *
	 * @return void
	 */
	public function test_missing_fields_default(): void {
		$score = new Score( [] );

		$this->assertSame( 0.0, $score->get_risk_score() );
		$this->assertSame( '', $score->get_query_id() );
		$this->assertSame( 0.0, $score->get_funds_remaining() );
		$this->assertSame( 0, $score->get_queries_remaining() );
		$this->assertSame( [], $score->get_warnings() );
	}

	/**
	 * The threshold is inclusive, and defaults to 75.
	 *
	 * @return void
	 */
	public function test_is_high_risk_threshold(): void {
		$this->assertTrue( ( new Score( [ 'risk_score' => 75.0 ] ) )->is_high_risk() );
		$this->assertFalse( ( new Score( [ 'risk_score' => 74.9 ] ) )->is_high_risk() );
		$this->assertTrue( ( new Score( [ 'risk_score' => 10.0 ] ) )->is_high_risk( 10.0 ) );
		$this->assertFalse( ( new Score( [ 'risk_score' => 10.0 ] ) )->is_high_risk( 10.1 ) );
	}

	/**
	 * minFraud sends the score as a JSON number; a string still reads as a float.
	 *
	 * @return void
	 */
	public function test_numeric_string_score(): void {
		$this->assertSame( 42.0, ( new Score( [ 'risk_score' => '42' ] ) )->get_risk_score() );
	}

	/**
	 * Warnings come back as given.
	 *
	 * @return void
	 */
	public function test_warnings(): void {
		$warnings = [ [ 'code' => 'INPUT_INVALID', 'warning' => 'Encountered value at /email/address' ] ];

		$this->assertSame( $warnings, ( new Score( [ 'warnings' => $warnings ] ) )->get_warnings() );
	}

	/**
	 * to_array() returns the decoded response.
	 *
	 * @return void
	 */
	public function test_to_array(): void {
		$data = [ 'id' => 'x', 'risk_score' => 1.0 ];

		$this->assertSame( $data, ( new Score( $data ) )->to_array() );
	}

}
