<?php
/**
 * EDD Checkout Conditions
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Integrations\EDD
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\EDD;

use Shotcowboystyle\Conditions\Helpers\CartClock;
use Shotcowboystyle\Conditions\Integrations\EDD\Checkout as CheckoutHelper;
use Shotcowboystyle\Conditions\Integrations\EDD\Options;
use Shotcowboystyle\Conditions\Operators;

/**
 * Class Checkout
 *
 * Provides EDD checkout-related conditions.
 */
class Checkout {

	/**
	 * Get all checkout conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			// Payment
			'edd_checkout_gateway' => [
				'label' => __('Gateway', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select gateway...', 'shotcowboystyle'),
				'description' => __(
					'The payment gateway selected at checkout.',
					'shotcowboystyle',
				),
				'options' => fn() => Options::get_gateways(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => CheckoutHelper::get_gateway(
					$args,
				),
				'required_args' => [],
			],

			// Customer
			'edd_checkout_email' => [
				'label' => __('Email', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'email',
				'placeholder' => __(
					'e.g. john@test.com, @gmail.com, .edu',
					'shotcowboystyle',
				),
				'description' => __(
					'Match checkout email against patterns. Supports: full email, @domain, .tld, or domain.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CheckoutHelper::get_email(
					$args,
				),
				'required_args' => [],
			],
			'edd_checkout_first_name' => [
				'label' => __('First Name', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. John', 'shotcowboystyle'),
				'description' => __(
					'The first name entered at checkout.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CheckoutHelper::get_first_name(
					$args,
				),
				'required_args' => [],
			],
			'edd_checkout_last_name' => [
				'label' => __('Last Name', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. Doe', 'shotcowboystyle'),
				'description' => __(
					'The last name entered at checkout.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CheckoutHelper::get_last_name(
					$args,
				),
				'required_args' => [],
			],

			// Address
			'edd_checkout_country' => [
				'label' => __('Country', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select countries...', 'shotcowboystyle'),
				'description' => __(
					'The billing country entered at checkout.',
					'shotcowboystyle',
				),
				'options' => fn() => Options::get_countries(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => CheckoutHelper::get_country(
					$args,
				),
				'required_args' => [],
			],
			'edd_checkout_region' => [
				'label' => __('Region/State', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'tags',
				'placeholder' => __('e.g. CA, NY, TX', 'shotcowboystyle'),
				'description' => __(
					'The billing region/state entered at checkout.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags_exact(),
				'compare_value' => fn( $args ) => CheckoutHelper::get_region(
					$args,
				),
				'required_args' => [],
			],
			'edd_checkout_city' => [
				'label' => __('City', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'tags',
				'placeholder' => __(
					'e.g. Los Angeles, New York',
					'shotcowboystyle',
				),
				'description' => __(
					'The billing city entered at checkout.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags_exact(),
				'compare_value' => fn( $args ) => CheckoutHelper::get_city($args),
				'required_args' => [],
			],
			'edd_checkout_postcode' => [
				'label' => __('Postal Code', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'tags',
				'placeholder' => __('e.g. 90210, SW1A, 902', 'shotcowboystyle'),
				'description' => __(
					'The billing postal/zip code. Supports prefix matching (e.g., 902 matches 90210).',
					'shotcowboystyle',
				),
				'operators' => Operators::tags(),
				'compare_value' => fn( $args ) => CheckoutHelper::get_postcode(
					$args,
				),
				'required_args' => [],
			],

			'edd_checkout_address' => [
				'label' => __('Address', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. PO Box', 'shotcowboystyle'),
				'description' => __(
					'The first line of the billing address entered at checkout.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => CheckoutHelper::get_address(
					$args,
				),
				'required_args' => [],
			],
			'edd_checkout_address_2' => [
				'label' => __('Address Line 2', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. Apt', 'shotcowboystyle'),
				'description' => __(
					'The second line of the billing address entered at checkout.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => CheckoutHelper::get_address_2(
					$args,
				),
				'required_args' => [],
			],
			'edd_checkout_discount_code' => [
				'label' => __('Discount Code', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. SAVE10', 'shotcowboystyle'),
				'description' => __(
					'The discount code entered at checkout, before it has been validated or applied.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn(
					$args,
				) => CheckoutHelper::get_discount_code($args),
				'required_args' => [],
			],
			'edd_checkout_has_discount' => [
				'label' => __('Discount Entered', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether any discount code was entered at checkout.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => CheckoutHelper::has_discount_code($args),
				'required_args' => [],
			],

			'edd_checkout_address_is_po_box' => [
				'label' => __('Address Is PO Box', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the billing address typed is a post office box rather than a door.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CheckoutHelper::is_po_box(
					$args,
				),
				'required_args' => [ 'posted' ],
			],
			'edd_checkout_address_has_street_number' => [
				'label' => __('Address Has Street Number', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the billing address typed carries a number. An address with no number is usually a form filled in a hurry, by a script or a person who does not mean it.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => CheckoutHelper::has_street_number($args),
				'required_args' => [ 'posted' ],
			],
			'edd_checkout_names_identical' => [
				'label' => __(
					'First and Last Name Identical',
					'shotcowboystyle',
				),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the first and last names typed are the same word. "John John" is what a form filler produces.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CheckoutHelper::names_identical(
					$args,
				),
				'required_args' => [ 'posted' ],
			],
			'edd_checkout_name_matches_email' => [
				'label' => __('Name Appears in Email', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the name typed appears in the email typed: "jane.doe", "jdoe", "doej". A real person\'s address tends to carry their name and a generated one does not. A legitimacy signal, so "is no" is the one to pair with other flags.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => CheckoutHelper::name_matches_email($args),
				'required_args' => [ 'posted' ],
			],
			'edd_checkout_seconds_since_cart_started' => [
				'label' => __('Seconds Since Cart Started', 'shotcowboystyle'),
				'group' => __('Checkout', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 20', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many seconds passed between the first item going into the cart and this checkout. A bot fills a cart and pays in seconds; a person takes minutes. The start is noted in the shopper\'s session the moment something is added, or passed by the host as cart_started_at; when neither knows, the rule does not apply.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CartClock::seconds_since_start(
					$args,
				),
				'required_args' => [],
			],
		];
	}
}
