<?php
/**
 * Transaction builder allowlist tests.
 *
 * @package Shotcowboystyle\IPQualityScore
 */

declare( strict_types=1 );

namespace Shotcowboystyle\IPQualityScore\Tests;

use Shotcowboystyle\IPQualityScore\Transaction;
use PHPUnit\Framework\TestCase;

/**
 * The setters are allowlists: whatever a caller passes, only named fields
 * reach the payload sent to IPQualityScore. A full card number or a raw
 * password must never leave the site.
 */
final class TransactionTest extends TestCase {

	/**
	 * Card fields outside the allowlist are dropped; allowed ones are prefixed.
	 *
	 * @return void
	 */
	public function test_payment_keeps_only_allowlisted_card_fields(): void {
		$data = ( new Transaction() )->set_payment(
			array(
				'card'   => array(
					'number' => '4111111111111111',
					'cvv'    => '123',
					'bin'    => '411111',
					'last4'  => '1111',
				),
				'amount' => '49.00',
				'secret' => 'nope',
			)
		)->get_data();

		$this->assertSame(
			array(
				'credit_card_bin'    => '411111',
				'credit_card_last4'  => '1111',
				'transaction_amount' => '49.00',
			),
			$data
		);
	}

	/**
	 * User context passes the hash, never a raw password.
	 *
	 * @return void
	 */
	public function test_user_context_drops_unknown_fields(): void {
		$data = ( new Transaction() )->set_user_context(
			array(
				'password'      => 'hunter2',
				'password_hash' => 'abc123',
				'user_email'    => 'a@example.com',
				'total_logins'  => 3,
			)
		)->get_data();

		$this->assertArrayNotHasKey( 'password', $data );
		$this->assertSame(
			array(
				'user_email'    => 'a@example.com',
				'password_hash' => 'abc123',
				'total_logins'  => 3,
			),
			$data
		);
	}

	/**
	 * Custom variables nest under "variables" instead of overwriting fields.
	 *
	 * @return void
	 */
	public function test_variables_cannot_overwrite_top_level_fields(): void {
		$data = ( new Transaction() )
			->set_ip_address( '203.0.113.7' )
			->add_variables( array( 'ip_address' => '1.1.1.1' ) )
			->get_data();

		$this->assertSame( '203.0.113.7', $data['ip_address'] );
		$this->assertSame( array( 'ip_address' => '1.1.1.1' ), $data['variables'] );
	}
}
