<?php
/**
 * EDD Order Conditions
 *
 * Sub-grouped under "Order: Money / Identity / Items / Address /
 * Customer / Dates / Subscriptions" so the rule editor's group
 * dropdown stays scannable. 31 conditions under a single "Order"
 * header was overwhelming.
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Integrations\EDD
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\EDD;

use Shotcowboystyle\Conditions\Integrations\EDD\Options;
use Shotcowboystyle\Conditions\Integrations\EDD\Order as OrderHelper;
use Shotcowboystyle\Conditions\Options\Periods;
use Shotcowboystyle\Conditions\Operators;

/**
 * Class Order
 *
 * Provides EDD order-related conditions.
 */
class Order {

	/**
	 * Get all order conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		$money = __('Order: Money', 'shotcowboystyle');
		$identity = __('Order: Details', 'shotcowboystyle');
		$items = __('Order: Items', 'shotcowboystyle');
		$address = __('Order: Address', 'shotcowboystyle');
		$customer = __('Order: Customer', 'shotcowboystyle');
		$dates = __('Order: Dates', 'shotcowboystyle');
		$subscriptions = __('Order: Subscriptions', 'shotcowboystyle');

		$conditions = [
			// Money — totals + discounts.
			'edd_order_total' => [
				'label' => __('Total', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 100.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Final order total in the order\'s currency. The Review-pass equivalent of cart total — most fraud-relevant order signal. Use with thresholds to escalate scrutiny: high-total + payment-gateway-flag is a typical review trigger.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_total($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_subtotal' => [
				'label' => __('Subtotal', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 100.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The order subtotal before tax.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_subtotal(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_tax' => [
				'label' => __('Tax', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 10.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __('The order tax amount.', 'shotcowboystyle'),
				'compare_value' => fn( $args ) => OrderHelper::get_tax($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_discount' => [
				'label' => __('Discount Amount', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 10.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The order discount amount.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_discount(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_discounts' => [
				'label' => __('Discounts', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'ajax',
				'multiple' => true,
				'placeholder' => __('Search discounts...', 'shotcowboystyle'),
				'description' => __(
					'Check if specific discounts were applied to the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'ajax' => fn(
					?string $search,
					?array $ids,
				): array => Options::get_discount_options($search, $ids),
				'compare_value' => fn( $args ) => OrderHelper::get_discount_ids(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_has_discount' => [
				'label' => __('Discount Applied', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'boolean',
				'description' => __(
					'Check if the order has any discount applied.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::has_discount(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],

			// Identity — status / gateway / mode / IP.
			'edd_order_status' => [
				'label' => __('Status', 'shotcowboystyle'),
				'group' => $identity,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select status...', 'shotcowboystyle'),
				'description' => __('The order status.', 'shotcowboystyle'),
				'options' => fn() => Options::get_order_statuses(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_status($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_gateway' => [
				'label' => __('Gateway', 'shotcowboystyle'),
				'group' => $identity,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select gateway...', 'shotcowboystyle'),
				'description' => __(
					'Which payment gateway processed the order (Stripe, PayPal, manual, etc.). Useful for gateway-specific rules — e.g. "Manual Gateway + cart total > 100 → review" since manual orders skip processor fraud checks.',
					'shotcowboystyle',
				),
				'options' => fn() => Options::get_gateways(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_gateway($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_currency' => [
				'label' => __('Currency', 'shotcowboystyle'),
				'group' => $identity,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select currency...', 'shotcowboystyle'),
				'description' => __('The order currency.', 'shotcowboystyle'),
				'options' => fn() => Options::get_currencies(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_currency(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_mode' => [
				'label' => __('Live/Test Mode', 'shotcowboystyle'),
				'group' => $identity,
				'type' => 'select',
				'multiple' => false,
				'placeholder' => __('Select mode...', 'shotcowboystyle'),
				'description' => __(
					'Whether the order was placed in live or test mode.',
					'shotcowboystyle',
				),
				'options' => OrderHelper::get_mode_options(),
				'compare_value' => fn( $args ) => OrderHelper::get_mode($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_ip' => [
				'label' => __('IP Address', 'shotcowboystyle'),
				'group' => $identity,
				'type' => 'ip',
				'placeholder' => __(
					'e.g. 192.168.1.1 or 192.168.1.0/24',
					'shotcowboystyle',
				),
				'description' => __(
					'IP address captured when the order was placed. Supports exact match, CIDR notation (192.168.1.0/24), and wildcards. Useful for blocking known-bad IP ranges or matching the order against an external blocklist.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_ip($args),
				'required_args' => [ 'order_id' ],
			],

			// Items — contents + counts.
			'edd_order_products' => [
				'label' => __('Products', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'post',
				'post_type' => 'download',
				'multiple' => true,
				'placeholder' => __('Search products...', 'shotcowboystyle'),
				'description' => __(
					'Check if the order contains specific products.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => OrderHelper::get_product_ids(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_categories' => [
				'label' => __('Categories', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'term',
				'taxonomy' => 'download_category',
				'multiple' => true,
				'placeholder' => __('Search categories...', 'shotcowboystyle'),
				'description' => __(
					'Check if the order contains products from specific categories.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => OrderHelper::get_category_ids(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_tags' => [
				'label' => __('Tags', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'term',
				'taxonomy' => 'download_tag',
				'multiple' => true,
				'placeholder' => __('Search tags...', 'shotcowboystyle'),
				'description' => __(
					'Check if the order contains products with specific tags.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => OrderHelper::get_tag_ids($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_item_count' => [
				'label' => __('Total Items', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'number',
				'placeholder' => __('e.g. 3', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The total number of items in the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_item_count(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_unique_products' => [
				'label' => __('Distinct Products', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'number',
				'placeholder' => __('e.g. 3', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The number of unique products (ignoring quantities).',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_unique_product_count($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_bundle_count' => [
				'label' => __('Bundle Count', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'number',
				'placeholder' => __('e.g. 1', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The number of bundle products in the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::count_by_type(
					$args,
					'bundle',
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_service_count' => [
				'label' => __('Service Count', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'number',
				'placeholder' => __('e.g. 1', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The number of service products in the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::count_by_type(
					$args,
					'service',
				),
				'required_args' => [ 'order_id' ],
			],

			// Address — billing fields.
			'edd_order_country' => [
				'label' => __('Country', 'shotcowboystyle'),
				'group' => $address,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select countries...', 'shotcowboystyle'),
				'description' => __(
					'The billing country for the order.',
					'shotcowboystyle',
				),
				'options' => fn() => Options::get_countries(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_country($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_region' => [
				'label' => __('Region/State', 'shotcowboystyle'),
				'group' => $address,
				'type' => 'tags',
				'placeholder' => __('e.g. CA, NY, TX', 'shotcowboystyle'),
				'description' => __(
					'The billing region/state for the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags_exact(),
				'compare_value' => fn( $args ) => OrderHelper::get_region($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_city' => [
				'label' => __('City', 'shotcowboystyle'),
				'group' => $address,
				'type' => 'tags',
				'placeholder' => __(
					'e.g. Los Angeles, New York',
					'shotcowboystyle',
				),
				'description' => __(
					'The billing city for the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags_exact(),
				'compare_value' => fn( $args ) => OrderHelper::get_city($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_postcode' => [
				'label' => __('Postal Code', 'shotcowboystyle'),
				'group' => $address,
				'type' => 'tags',
				'placeholder' => __('e.g. 90210, SW1A, 902', 'shotcowboystyle'),
				'description' => __(
					'The billing postal/zip code. Supports prefix matching.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags(),
				'compare_value' => fn( $args ) => OrderHelper::get_postcode(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],

			// Customer — buyer identifiers.
			'edd_order_email' => [
				'label' => __('Email', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'email',
				'placeholder' => __(
					'e.g. john@test.com, @gmail.com, .edu',
					'shotcowboystyle',
				),
				'description' => __(
					'Match order email against patterns.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_email($args),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_customer_id' => [
				'label' => __('Customer', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'ajax',
				'multiple' => true,
				'placeholder' => __('Search customers...', 'shotcowboystyle'),
				'description' => __(
					'The customer who placed the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'ajax' => fn(
					?string $search,
					?array $ids,
				): array => Options::get_customer_options($search, $ids),
				'compare_value' => fn( $args ) => OrderHelper::get_customer_id(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_user_id' => [
				'label' => __('User', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'user',
				'multiple' => true,
				'placeholder' => __('Search users...', 'shotcowboystyle'),
				'description' => __(
					'The WordPress user who placed the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_user_id($args),
				'required_args' => [ 'order_id' ],
			],

			// Dates — when it happened.
			'edd_order_date_created' => [
				'label' => __('Date Created', 'shotcowboystyle'),
				'group' => $dates,
				'type' => 'date',
				'description' => __(
					'The date the order was created.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_date_created(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_date_completed' => [
				'label' => __('Date Completed', 'shotcowboystyle'),
				'group' => $dates,
				'type' => 'date',
				'description' => __(
					'The date the order was completed.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_date_completed(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'edd_order_age' => [
				'label' => __('Age', 'shotcowboystyle'),
				'group' => $dates,
				'type' => 'number_unit',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'min' => 0,
				'units' => Periods::get_age_units(),
				'description' => __(
					'How long ago the order was placed.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_age($args),
				'required_args' => [ 'order_id' ],
			],
		];

		// Subscription conditions (requires EDD Recurring).
		if (
			function_exists('edd_recurring') ||
			class_exists('EDD_Subscriptions_DB')
		) {
			$conditions['edd_order_is_renewal'] = [
				'label' => __('Renewal', 'shotcowboystyle'),
				'group' => $subscriptions,
				'type' => 'boolean',
				'description' => __(
					'Check if the order is a subscription renewal.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::is_renewal($args),
				'required_args' => [ 'order_id' ],
			];
			$conditions['edd_order_is_subscription'] = [
				'label' => __('First Subscription Payment', 'shotcowboystyle'),
				'group' => $subscriptions,
				'type' => 'boolean',
				'description' => __(
					'Check if the order is an initial subscription payment.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::is_subscription(
					$args,
				),
				'required_args' => [ 'order_id' ],
			];
			$conditions['edd_order_subscription_count'] = [
				'label' => __('Subscription Count', 'shotcowboystyle'),
				'group' => $subscriptions,
				'type' => 'number',
				'placeholder' => __('e.g. 1', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'Number of subscriptions created from this order.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_subscription_count($args),
				'required_args' => [ 'order_id' ],
			];
		}

		$conditions['edd_order_type'] = [
			'label' => __('Type', 'shotcowboystyle'),
			'group' => $identity,
			'type' => 'select',
			'multiple' => true,
			'placeholder' => __('Select type...', 'shotcowboystyle'),
			'description' => __(
				'Whether the record is a sale or a refund. EDD 3 stores refunds as orders in their own right, so a rule that does not check the type will happily evaluate against a refund as though it were a purchase.',
				'shotcowboystyle',
			),
			'options' => [
				[
					'value' => 'sale',
					'label' => __('Sale', 'shotcowboystyle'),
				],
				[
					'value' => 'refund',
					'label' => __('Refund', 'shotcowboystyle'),
				],
			],
			'operators' => Operators::collection_any_none(),
			'compare_value' => fn( $args ) => OrderHelper::get_type($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_number'] = [
			'label' => __('Order Number', 'shotcowboystyle'),
			'group' => $identity,
			'type' => 'text',
			'placeholder' => __('e.g. EDD-', 'shotcowboystyle'),
			'description' => __(
				'The order number, which differs from the ID when sequential numbering is switched on.',
				'shotcowboystyle',
			),
			'operators' => Operators::text_advanced(),
			'compare_value' => fn( $args ) => OrderHelper::get_number($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_transaction_id'] = [
			'label' => __('Transaction ID', 'shotcowboystyle'),
			'group' => $identity,
			'type' => 'text',
			'placeholder' => __('e.g. ch_', 'shotcowboystyle'),
			'description' => __(
				'The gateway\'s transaction reference. Empty until the order is paid.',
				'shotcowboystyle',
			),
			'operators' => Operators::text_advanced(),
			'compare_value' => fn( $args ) => OrderHelper::get_transaction_id(
				$args,
			),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_is_recoverable'] = [
			'label' => __('Recoverable', 'shotcowboystyle'),
			'group' => $identity,
			'type' => 'boolean',
			'description' => __(
				'Whether the order is an abandoned one that can still be recovered.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::is_recoverable($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_unlimited_downloads'] = [
			'label' => __('Unlimited Downloads', 'shotcowboystyle'),
			'group' => $identity,
			'type' => 'boolean',
			'description' => __(
				'Whether the order carries unlimited download access.',
				'shotcowboystyle',
			),
			'compare_value' => fn(
				$args,
			) => OrderHelper::has_unlimited_downloads($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_fee_total'] = [
			'label' => __('Fee Total', 'shotcowboystyle'),
			'group' => $money,
			'type' => 'number',
			'placeholder' => __('e.g. 5.00', 'shotcowboystyle'),
			'min' => 0,
			'step' => 0.01,
			'description' => __(
				'Total of the fees on the order.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::get_fee_total($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_fee_count'] = [
			'label' => __('Fee Count', 'shotcowboystyle'),
			'group' => $money,
			'type' => 'number',
			'placeholder' => __('e.g. 1', 'shotcowboystyle'),
			'min' => 0,
			'step' => 1,
			'description' => __(
				'How many fees are on the order.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::get_fee_count($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_discount_percentage'] = [
			'label' => __('Discount (%)', 'shotcowboystyle'),
			'group' => $money,
			'type' => 'number',
			'placeholder' => __('e.g. 50', 'shotcowboystyle'),
			'min' => 0,
			'max' => 100,
			'step' => 0.1,
			'description' => __(
				'Discount as a share of the subtotal.',
				'shotcowboystyle',
			),
			'compare_value' => fn(
				$args,
			) => OrderHelper::get_discount_percentage($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_refund_count'] = [
			'label' => __('Refund Count', 'shotcowboystyle'),
			'group' => $money,
			'type' => 'number',
			'placeholder' => __('e.g. 1', 'shotcowboystyle'),
			'min' => 0,
			'step' => 1,
			'description' => __(
				'How many refunds have been issued against the order. Several partial refunds is a different pattern from one full one.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::get_refund_count(
				$args,
			),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_refunded_total'] = [
			'label' => __('Refunded Amount', 'shotcowboystyle'),
			'group' => $money,
			'type' => 'number',
			'placeholder' => __('e.g. 25.00', 'shotcowboystyle'),
			'min' => 0,
			'step' => 0.01,
			'description' => __(
				'How much has been refunded against the order. EDD holds refunds as negative totals; this reports the positive figure a rule would be written against.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::get_refunded_total(
				$args,
			),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_price_ids'] = [
			'label' => __('Price Options', 'shotcowboystyle'),
			'group' => $items,
			'type' => 'tags',
			'placeholder' => __('e.g. 1', 'shotcowboystyle'),
			'description' => __(
				'The price option IDs across the order\'s items.',
				'shotcowboystyle',
			),
			'operators' => Operators::tags_exact(),
			'compare_value' => fn( $args ) => OrderHelper::get_price_ids($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_first_name'] = [
			'label' => __('First Name', 'shotcowboystyle'),
			'group' => $address,
			'type' => 'text',
			'placeholder' => __('e.g. John', 'shotcowboystyle'),
			'description' => __(
				'The first name on the order.',
				'shotcowboystyle',
			),
			'operators' => Operators::text_advanced(),
			'compare_value' => fn( $args ) => OrderHelper::get_first_name($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_last_name'] = [
			'label' => __('Last Name', 'shotcowboystyle'),
			'group' => $address,
			'type' => 'text',
			'placeholder' => __('e.g. Smith', 'shotcowboystyle'),
			'description' => __(
				'The last name on the order.',
				'shotcowboystyle',
			),
			'operators' => Operators::text_advanced(),
			'compare_value' => fn( $args ) => OrderHelper::get_last_name($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_address'] = [
			'label' => __('Address', 'shotcowboystyle'),
			'group' => $address,
			'type' => 'text',
			'placeholder' => __('e.g. PO Box', 'shotcowboystyle'),
			'description' => __(
				'The first line of the address on the order.',
				'shotcowboystyle',
			),
			'operators' => Operators::text_advanced(),
			'compare_value' => fn( $args ) => OrderHelper::get_address($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_address_2'] = [
			'label' => __('Address Line 2', 'shotcowboystyle'),
			'group' => $address,
			'type' => 'text',
			'placeholder' => __('e.g. Apt', 'shotcowboystyle'),
			'description' => __(
				'The second line of the address on the order.',
				'shotcowboystyle',
			),
			'operators' => Operators::text_advanced(),
			'compare_value' => fn( $args ) => OrderHelper::get_address_2($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_is_upgrade'] = [
			'label' => __('Is Licence Upgrade', 'shotcowboystyle'),
			'group' => $subscriptions,
			'type' => 'boolean',
			'description' => __(
				'Whether the order upgrades an existing licence rather than buying a new one. Requires Software Licensing.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::is_upgrade($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_total_vs_average'] = [
			'label' => __('Total vs Customer Average', 'shotcowboystyle'),
			'group' => $money,
			'type' => 'number',
			'placeholder' => __('e.g. 3', 'shotcowboystyle'),
			'min' => 0,
			'step' => 0.1,
			'description' => __(
				'The order total as a multiple of the customer\'s average order before this one. "Greater than 3" is an order three times their usual. A first order has no usual, so the rule does not apply to it.',
				'shotcowboystyle',
			),
			'compare_value' => fn(
				$args,
			) => OrderHelper::get_total_to_average_ratio($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_address_is_po_box'] = [
			'label' => __('Address Is PO Box', 'shotcowboystyle'),
			'group' => $address,
			'type' => 'boolean',
			'description' => __(
				'Whether the billing address is a post office box rather than a door.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::is_po_box($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_address_has_street_number'] = [
			'label' => __('Address Has Street Number', 'shotcowboystyle'),
			'group' => $address,
			'type' => 'boolean',
			'description' => __(
				'Whether the billing address carries a number. An address with no number is usually a form filled in a hurry, by a script or a person who does not mean it.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::has_street_number(
				$args,
			),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_names_identical'] = [
			'label' => __('First and Last Name Identical', 'shotcowboystyle'),
			'group' => $customer,
			'type' => 'boolean',
			'description' => __(
				'Whether the first and last names are the same word. "John John" is what a form filler produces.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::names_identical($args),
			'required_args' => [ 'order_id' ],
		];

		$conditions['edd_order_name_matches_email'] = [
			'label' => __('Name Appears in Email', 'shotcowboystyle'),
			'group' => $customer,
			'type' => 'boolean',
			'description' => __(
				'Whether the customer\'s name appears in their email address: "jane.doe", "jdoe", "doej". A real person\'s address tends to carry their name and a generated one does not. A legitimacy signal, so "is no" is the one to pair with other flags.',
				'shotcowboystyle',
			),
			'compare_value' => fn( $args ) => OrderHelper::name_matches_email(
				$args,
			),
			'required_args' => [ 'order_id' ],
		];

		return $conditions;
	}
}
