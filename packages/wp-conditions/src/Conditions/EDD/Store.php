<?php
/**
 * EDD Store Conditions
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Integrations\EDD
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\EDD;

use Shotcowboystyle\Conditions\Helpers\Parse;
use Shotcowboystyle\Conditions\Integrations\EDD\Options;
use Shotcowboystyle\Conditions\Integrations\EDD\Store as StoreHelper;
use Shotcowboystyle\Conditions\Operators;

/**
 * Class Store
 *
 * Provides EDD store-wide conditions.
 */
class Store {

	/**
	 * Get all store conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			// Revenue
			'edd_store_earnings' => [
				'label' => __('Earnings', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 5000.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Total store earnings within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => StoreHelper::get_earnings_in_period($args),
				'required_args' => [],
			],
			'edd_store_refunds' => [
				'label' => __('Refund Amount', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 500.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Total refund amount within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => StoreHelper::get_refunds_in_period($args),
				'required_args' => [],
			],
			'edd_store_refund_rate' => [
				'label' => __('Refund Rate (%)', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 5', 'shotcowboystyle'),
				'min' => 0,
				'max' => 100,
				'step' => 0.1,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Store refund rate percentage within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => StoreHelper::get_refund_rate(
					$args,
				),
				'required_args' => [],
			],
			'edd_store_avg_order_value' => [
				'label' => __('Average Order Value', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 50.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Average order value within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => StoreHelper::get_avg_order_value($args),
				'required_args' => [],
			],
			'edd_store_discount_savings' => [
				'label' => __('Discount Savings', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 500.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Total discount savings given within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => StoreHelper::get_discount_savings($args),
				'required_args' => [],
			],

			// Orders
			'edd_store_sales' => [
				'label' => __('Sales Count', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 50', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Total sales count within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => StoreHelper::get_sales_in_period($args),
				'required_args' => [],
			],
			'edd_store_refund_count' => [
				'label' => __('Refund Count', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 5', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Total number of refunds within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => StoreHelper::get_refund_count(
					$args,
				),
				'required_args' => [],
			],

			// Tax
			'edd_store_tax' => [
				'label' => __('Tax Collected', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 500.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Total tax collected within a time period.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => StoreHelper::get_tax_in_period(
					$args,
				),
				'required_args' => [],
			],

			// Settings.
			'edd_store_currency' => [
				'label' => __('Currency', 'shotcowboystyle'),
				'group' => __('Store: Settings', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select currency...', 'shotcowboystyle'),
				'description' => __(
					'The store\'s configured currency.',
					'shotcowboystyle',
				),
				'options' => Options::get_currencies(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => StoreHelper::get_currency(),
				'required_args' => [],
			],
			'edd_store_base_country' => [
				'label' => __('Base Country', 'shotcowboystyle'),
				'group' => __('Store: Settings', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select country...', 'shotcowboystyle'),
				'description' => __(
					'The store\'s base country.',
					'shotcowboystyle',
				),
				'options' => Options::get_countries(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => StoreHelper::get_base_country(),
				'required_args' => [],
			],
			'edd_store_taxes_enabled' => [
				'label' => __('Taxes Enabled', 'shotcowboystyle'),
				'group' => __('Store: Settings', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether tax calculation is switched on.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => StoreHelper::is_taxes_enabled(),
				'required_args' => [],
			],
			'edd_store_test_mode' => [
				'label' => __('Test Mode', 'shotcowboystyle'),
				'group' => __('Store: Settings', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the store is in test mode. Worth a guard on any blocking rule — a store in test mode is not taking real money, and a rule that refuses customers there is refusing the owner\'s own smoke test.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => StoreHelper::is_test_mode(),
				'required_args' => [],
			],
			'edd_store_guest_checkout' => [
				'label' => __('Guest Checkout Enabled', 'shotcowboystyle'),
				'group' => __('Store: Settings', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether customers may check out without an account.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => StoreHelper::is_guest_checkout_enabled(),
				'required_args' => [],
			],
			'edd_store_item_quantities' => [
				'label' => __('Item Quantities Enabled', 'shotcowboystyle'),
				'group' => __('Store: Settings', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether customers may buy more than one of an item.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => StoreHelper::is_item_quantities_enabled(),
				'required_args' => [],
			],

			// Activity.
			'edd_store_gateway_sales' => [
				'label' => __('Gateway Sales', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'text_unit',
				'compare_as' => 'number',
				'operators' => Operators::numeric(),
				'placeholder' => __('stripe:100', 'shotcowboystyle'),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Sales through one gateway within a period. Format: gateway:count — for example `stripe:100`. The gateway is the ID, not its display name. The count is what is compared.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
					$value,
				) => StoreHelper::get_gateway_sales($args, $value),
				'required_args' => [],
			],
			'edd_store_gateway_earnings' => [
				'label' => __('Gateway Earnings', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'text_unit',
				'compare_as' => 'number',
				'operators' => Operators::numeric(),
				'placeholder' => __('stripe:5000.00', 'shotcowboystyle'),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'Earnings through one gateway within a period. Format: gateway:amount — for example `stripe:5000.00`.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
					$value,
				) => StoreHelper::get_gateway_earnings($args, $value),
				'required_args' => [],
			],
			'edd_store_discount_usage' => [
				'label' => __('Discount Usage', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'text_unit',
				'compare_as' => 'number',
				'operators' => Operators::numeric(),
				'placeholder' => __(
					'e.g. 100 or SAVE10:100',
					'shotcowboystyle',
				),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'How many times discounts were used within a period. Prefix with a code to narrow it to one — `SAVE10:100` — or leave the code off to count every discount, which is what a store-wide rule about coupon abuse is asking for.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
					$value,
				) => StoreHelper::get_discount_usage($args, $value),
				'required_args' => [],
			],
			'edd_store_file_downloads' => [
				'label' => __('File Downloads', 'shotcowboystyle'),
				'group' => __('Store', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 1000', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'units' => fn() => Options::get_date_ranges(),
				'description' => __(
					'File downloads recorded across the store within a period. A spike here without a matching spike in sales is the shape of a leaked download link.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => StoreHelper::get_file_downloads(
					$args,
				),
				'required_args' => [],
			],
		];
	}
}
