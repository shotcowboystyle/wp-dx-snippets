<?php
/**
 * Response tests.
 *
 * @package Shotcowboystyle\Google\AddressValidation
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Google\AddressValidation\Tests;

use Shotcowboystyle\Google\AddressValidation\Response;
use PHPUnit\Framework\TestCase;

/**
 * Covers Response.
 *
 * These are the signals a checkout actually acts on, so each one is pinned
 * against Google's documented response shape.
 */
final class ResponseTest extends TestCase {

	/**
	 * A decoded successful body.
	 *
	 * @param array $overrides Merged over the defaults.
	 *
	 * @return array
	 */
	private function body( array $overrides = [] ): array {
		return json_decode( av_ok( $overrides )['body'], true );
	}

	/**
	 * The verdict flags are read out.
	 *
	 * @return void
	 */
	public function test_verdict(): void {
		$response = new Response( $this->body() );

		$this->assertTrue( $response->is_address_complete() );
		$this->assertFalse( $response->has_unconfirmed_components() );
		$this->assertFalse( $response->has_inferred_components() );
		$this->assertSame( 'PREMISE', $response->get_validation_granularity() );
	}

	/**
	 * An incomplete address is reported as incomplete.
	 *
	 * @return void
	 */
	public function test_incomplete_address(): void {
		$response = new Response( $this->body( [
			'result' => [
				'verdict' => [ 'addressComplete' => false, 'hasUnconfirmedComponents' => true ],
				'address' => [ 'missingComponentTypes' => [ 'street_number' ] ],
			],
		] ) );

		$this->assertFalse( $response->is_address_complete() );
		$this->assertTrue( $response->has_unconfirmed_components() );
		$this->assertSame( [ 'street_number' ], $response->get_missing_component_types() );
	}

	/**
	 * Every valid address is classified by Google's metadata, not as a landmark.
	 *
	 * get_address_type() used to test an is_valid_landmark() that was true for
	 * any address resolving cleanly with a geocode and a place id -- nearly
	 * every successful validation -- so 'residential' and 'business' were
	 * unreachable. Google's AddressMetadata carries exactly three booleans
	 * (business, poBox, residential) and no landmark field at all.
	 *
	 * @return void
	 */
	public function test_address_type_uses_google_metadata_only(): void {
		$this->assertContains(
			( new Response( $this->body() ) )->get_address_type(),
			[ 'po_box', 'residential', 'business', 'unknown' ]
		);

		$this->assertFalse( method_exists( Response::class, 'is_valid_landmark' ) );
	}

	/**
	 * A PO box is flagged, and wins over business/residential.
	 *
	 * A PO box on a physical-goods order is a standard fraud signal, so the
	 * classification must not be shadowed by the metadata flags.
	 *
	 * @return void
	 */
	public function test_po_box_is_detected(): void {
		$response = new Response( $this->body( [
			'result' => [ 'metadata' => [ 'poBox' => true, 'business' => true ] ],
		] ) );

		$this->assertTrue( $response->is_po_box() );
		$this->assertSame( 'po_box', $response->get_address_type() );
	}

	/**
	 * Residential and business are distinguished.
	 *
	 * @return void
	 */
	public function test_residential_and_business(): void {
		$business = new Response( $this->body() );

		$this->assertTrue( $business->is_business() );
		$this->assertFalse( $business->is_residential() );
		$this->assertSame( 'business', $business->get_address_type() );

		$residential = new Response( $this->body( [
			'result' => [ 'metadata' => [ 'business' => false, 'residential' => true ] ],
		] ) );

		$this->assertTrue( $residential->is_residential() );
		$this->assertSame( 'residential', $residential->get_address_type() );
	}

	/**
	 * With no metadata at all the type is unknown rather than a false negative.
	 *
	 * @return void
	 */
	public function test_unknown_address_type(): void {
		$response = new Response( [ 'result' => [] ] );

		$this->assertSame( 'unknown', $response->get_address_type() );
		$this->assertFalse( $response->is_po_box() );
		$this->assertFalse( $response->is_business() );
		$this->assertFalse( $response->is_residential() );
	}

	/**
	 * The USPS block is exposed, including the DPV confirmation.
	 *
	 * @return void
	 */
	public function test_usps_data(): void {
		$response = new Response( $this->body() );

		$this->assertSame( 'Y', $response->get_dpv_confirmation() );
		$this->assertSame( 'C909', $response->get_carrier_route() );
		$this->assertSame(
			[ 'firstAddressLine' => '1600 AMPHITHEATRE PKWY' ],
			$response->get_usps_standardized_address()
		);
	}

	/**
	 * Without USPS enabled the block is absent, not empty strings.
	 *
	 * @return void
	 */
	public function test_missing_usps_data(): void {
		$body = $this->body();
		unset( $body['result']['uspsData'] );

		$response = new Response( $body );

		$this->assertNull( $response->get_usps_data() );
		$this->assertNull( $response->get_dpv_confirmation() );
	}

	/**
	 * The formatted address and postal fields are read out.
	 *
	 * @return void
	 */
	public function test_address_fields(): void {
		$response = new Response( $this->body() );

		$this->assertSame(
			'1600 Amphitheatre Pkwy, Mountain View, CA 94043-1351, USA',
			$response->get_formatted_address()
		);
		$this->assertSame( 'US', $response->get_region_code() );
		$this->assertSame( '94043-1351', $response->get_postal_code() );
		$this->assertSame( 'Mountain View', $response->get_locality() );
	}

	/**
	 * Coordinates come back keyed lat/lng.
	 *
	 * @return void
	 */
	public function test_coordinates(): void {
		$response = new Response( $this->body() );

		$this->assertSame(
			[ 'lat' => 37.4223878, 'lng' => -122.0841877 ],
			$response->get_coordinates()
		);
		$this->assertSame( 'ChIJj61dQgK6j4AR4GeTYWZsKWw', $response->get_place_id() );
	}

	/**
	 * With no geocode the coordinates are nulls, not zeroes.
	 *
	 * Zeroes would place the address in the Gulf of Guinea, and any distance
	 * check against it would read as thousands of miles out.
	 *
	 * @return void
	 */
	public function test_missing_geocode(): void {
		$response = new Response( [ 'result' => [] ] );

		$this->assertSame( [ 'lat' => null, 'lng' => null ], $response->get_coordinates() );
		$this->assertNull( $response->get_geocode() );
	}

	/**
	 * check_validity() summarises the verdict.
	 *
	 * @return void
	 */
	public function test_check_validity(): void {
		$valid = ( new Response( $this->body() ) )->check_validity();

		$this->assertTrue( $valid['is_valid'] );

		$incomplete = ( new Response( $this->body( [
			'result' => [ 'verdict' => [ 'addressComplete' => false, 'hasUnconfirmedComponents' => false ] ],
		] ) ) )->check_validity();

		$this->assertFalse( $incomplete['is_valid'] );

		/*
		 * Complete, but with parts Google could not confirm. This is the case
		 * that matters at checkout: the address exists and looks whole, and
		 * Google is still telling you it could not verify some of it. Treating
		 * it as valid because addressComplete is true is how a bad address gets
		 * waved through.
		 */
		$unconfirmed = ( new Response( $this->body( [
			'result' => [ 'verdict' => [ 'addressComplete' => true, 'hasUnconfirmedComponents' => true ] ],
		] ) ) )->check_validity();

		$this->assertFalse( $unconfirmed['is_valid'] );
	}

	/**
	 * check_validity() is memoised, and the memo does not leak between objects.
	 *
	 * @return void
	 */
	public function test_check_validity_memo_is_per_instance(): void {
		$valid   = new Response( $this->body() );
		$invalid = new Response( $this->body( [
			'result' => [ 'verdict' => [ 'addressComplete' => false, 'hasUnconfirmedComponents' => true ] ],
		] ) );

		$this->assertSame( $valid->check_validity(), $valid->check_validity() );
		$this->assertTrue( $valid->check_validity()['is_valid'] );
		$this->assertFalse( $invalid->check_validity()['is_valid'] );
	}

	/**
	 * The response id is exposed, for Google's follow-up-request discount.
	 *
	 * @return void
	 */
	public function test_response_id(): void {
		$this->assertSame(
			'de22bfeb-8b1e-4b0c-9f5a-6f2f5f7ab3c1',
			( new Response( $this->body() ) )->get_response_id()
		);
	}

	/**
	 * An empty response reads as empty rather than throwing.
	 *
	 * @return void
	 */
	public function test_empty_response(): void {
		$response = new Response( [] );

		$this->assertNull( $response->get_verdict() );
		$this->assertNull( $response->get_formatted_address() );
		$this->assertNull( $response->get_response_id() );
		$this->assertFalse( $response->is_address_complete() );
		$this->assertSame( [], $response->get_missing_component_types() );
	}

}
