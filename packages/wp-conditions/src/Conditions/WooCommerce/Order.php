<?php
/**
 * WooCommerce Order Conditions
 *
 * @package     Shotcowboystyle\Conditions\Conditions\WooCommerce
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\WooCommerce;

use Shotcowboystyle\Conditions\Integrations\WooCommerce\Options;
use Shotcowboystyle\Conditions\Integrations\WooCommerce\Order as OrderHelper;
use Shotcowboystyle\Conditions\Operators;
use Shotcowboystyle\Conditions\Options\Periods;

/**
 * Class Order
 *
 * Provides WooCommerce order conditions.
 */
class Order {

	/**
	 * Get all order conditions.
	 *
	 * @return array<string, array>
	 *
	 * @since 1.0.0
	 */
	public static function get_all(): array {
		$money = __('Order: Money', 'shotcowboystyle');
		$state = __('Order: State', 'shotcowboystyle');
		$items = __('Order: Items', 'shotcowboystyle');
		$customer = __('Order: Customer', 'shotcowboystyle');

		return [
			// Money.
			'wc_order_total' => [
				'label' => __('Total', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 100.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __('The order total.', 'shotcowboystyle'),
				'compare_value' => fn( $args ) => OrderHelper::get_total($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_subtotal' => [
				'label' => __('Subtotal', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 100.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The order subtotal, before discounts, tax and shipping.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_subtotal(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_tax' => [
				'label' => __('Tax Amount', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 20.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Total tax on the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_tax($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_shipping_total' => [
				'label' => __('Shipping Cost', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 4.95', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Shipping charged on the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_shipping_total(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_discount' => [
				'label' => __('Discount Amount', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 10.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Total discount applied to the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_discount(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_discount_percentage' => [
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
			],
			'wc_order_refunded_total' => [
				'label' => __('Refunded Amount', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 25.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'How much has been refunded against the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_refunded_total(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_currency' => [
				'label' => __('Currency', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select currency...', 'shotcowboystyle'),
				'description' => __(
					'The currency the order was placed in.',
					'shotcowboystyle',
				),
				'options' => Options::get_currencies(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_currency(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],

			// State.
			'wc_order_status' => [
				'label' => __('Status', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select status...', 'shotcowboystyle'),
				'description' => __(
					'The order status. Stored with a wc- prefix but compared without it, which is what WooCommerce returns.',
					'shotcowboystyle',
				),
				'options' => Options::get_order_statuses(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_status($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_gateway' => [
				'label' => __('Payment Method', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select gateway...', 'shotcowboystyle'),
				'description' => __(
					'The gateway the order was paid through.',
					'shotcowboystyle',
				),
				'options' => Options::get_gateways(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_gateway($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_is_paid' => [
				'label' => __('Paid', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'boolean',
				'description' => __(
					'Whether the order has reached a paid status.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::is_paid($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_date_created' => [
				'label' => __('Date Created', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'date',
				'description' => __(
					'The date the order was placed.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_date_created(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_date_paid' => [
				'label' => __('Date Paid', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'date',
				'description' => __(
					'The date the order was paid.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_date_paid(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_age' => [
				'label' => __('Age', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'number_unit',
				'placeholder' => __('e.g. 7', 'shotcowboystyle'),
				'min' => 0,
				'units' => Periods::get_age_units(),
				'description' => __(
					'How long ago the order was placed.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_age($args),
				'required_args' => [ 'order_id' ],
			],

			// Items.
			'wc_order_item_count' => [
				'label' => __('Total Items', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'number',
				'placeholder' => __('e.g. 5', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'Total quantity across every line on the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_item_count(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_unique_products' => [
				'label' => __('Distinct Products', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'number',
				'placeholder' => __('e.g. 3', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'Number of distinct products on the order, ignoring quantities.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_unique_product_count($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_products' => [
				'label' => __('Products', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'ajax',
				'multiple' => true,
				'placeholder' => __('Search products...', 'shotcowboystyle'),
				'description' => __(
					'Whether specific products are on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'ajax' => fn(
					?string $search,
					?array $ids,
				): array => Options::get_product_options($search, $ids),
				'compare_value' => fn( $args ) => OrderHelper::get_product_ids(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_categories' => [
				'label' => __('Categories', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'term',
				'taxonomy' => 'product_cat',
				'multiple' => true,
				'placeholder' => __('Search categories...', 'shotcowboystyle'),
				'description' => __(
					'Categories of the products on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => OrderHelper::get_term_ids(
					$args,
					'product_cat',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_tags' => [
				'label' => __('Tags', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'term',
				'taxonomy' => 'product_tag',
				'multiple' => true,
				'placeholder' => __('Search tags...', 'shotcowboystyle'),
				'description' => __(
					'Tags of the products on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => OrderHelper::get_term_ids(
					$args,
					'product_tag',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_coupons' => [
				'label' => __('Coupons', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'ajax',
				'multiple' => true,
				'placeholder' => __('Search coupons...', 'shotcowboystyle'),
				'description' => __(
					'Coupon codes used on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'ajax' => fn(
					?string $search,
					?array $ids,
				): array => Options::get_coupon_options($search, $ids),
				'compare_value' => fn( $args ) => OrderHelper::get_coupons($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_shipping_method' => [
				'label' => __('Shipping Method', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select shipping method...',
					'shotcowboystyle',
				),
				'description' => __(
					'The shipping methods used on the order.',
					'shotcowboystyle',
				),
				'options' => Options::get_shipping_methods(),
				'operators' => Operators::collection(),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_shipping_methods($args),
				'required_args' => [ 'order_id' ],
			],

			// Customer.
			'wc_order_email' => [
				'label' => __('Email', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'email',
				'placeholder' => __(
					'e.g. john@test.com, @gmail.com, .edu',
					'shotcowboystyle',
				),
				'description' => __(
					'The billing email on the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_email($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_is_guest' => [
				'label' => __('Guest Order', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'boolean',
				'description' => __(
					'Whether the order was placed without an account.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::is_guest($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_user' => [
				'label' => __('User', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'user',
				'multiple' => true,
				'placeholder' => __('Search users...', 'shotcowboystyle'),
				'description' => __(
					'The user account the order belongs to.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_customer_id(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_ip' => [
				'label' => __('IP Address', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'ip',
				'placeholder' => __(
					'e.g. 192.168.1.1, 192.168.1.0/24',
					'shotcowboystyle',
				),
				'description' => __(
					'The IP address recorded when the order was placed. Supports exact addresses, CIDR ranges, and wildcards.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_ip($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_country' => [
				'label' => __('Billing Country', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select country...', 'shotcowboystyle'),
				'description' => __(
					'The billing country on the order.',
					'shotcowboystyle',
				),
				'options' => Options::get_countries(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_country($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_shipping_country' => [
				'label' => __('Shipping Country', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select country...', 'shotcowboystyle'),
				'description' => __(
					'The shipping country on the order.',
					'shotcowboystyle',
				),
				'options' => Options::get_countries(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_shipping_country($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_country_mismatch' => [
				'label' => __(
					'Billing/Shipping Country Mismatch',
					'shotcowboystyle',
				),
				'group' => $customer,
				'type' => 'boolean',
				'description' => __(
					'Whether the billing and shipping countries differ. An order with no shipping country is not a mismatch — a virtual order never collects one.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::has_country_mismatch($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_region' => [
				'label' => __('Billing State/Region', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. CA', 'shotcowboystyle'),
				'description' => __(
					'The billing state or region on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_region($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_city' => [
				'label' => __('Billing City', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. London', 'shotcowboystyle'),
				'description' => __(
					'The billing city on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_city($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_postcode' => [
				'label' => __('Billing Postcode', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. SW1A', 'shotcowboystyle'),
				'description' => __(
					'The billing postcode on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_postcode(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_customer_note' => [
				'label' => __('Customer Note', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. urgent', 'shotcowboystyle'),
				'description' => __(
					'The note the customer left with the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_customer_note(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],

			// State — how the order came to exist, and what happened after.
			'wc_order_created_via' => [
				'label' => __('Created Via', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select source...', 'shotcowboystyle'),
				'description' => __(
					'How the order was created — checkout, the blocks Store API, the REST API, or the admin. An order created through the REST API on a store that only sells through its own checkout did not come from a customer.',
					'shotcowboystyle',
				),
				'options' => Options::get_created_via_options(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => OrderHelper::get_created_via(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_gateway_title' => [
				'label' => __('Payment Method Title', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'text',
				'placeholder' => __('e.g. Credit Card', 'shotcowboystyle'),
				'description' => __(
					'The payment method as shown to the customer, rather than its gateway ID.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_gateway_title(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_transaction_id' => [
				'label' => __('Transaction ID', 'shotcowboystyle'),
				'group' => $state,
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
			],
			'wc_order_refund_count' => [
				'label' => __('Refund Count', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'number',
				'placeholder' => __('e.g. 1', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many refunds have been recorded against the order. Several partial refunds is a different pattern from one full one.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_refund_count(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],

			// Items — fulfilment shape.
			'wc_order_needs_shipping_address' => [
				'label' => __('Needs Shipping Address', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'boolean',
				'description' => __(
					'Whether the order collects a shipping address at all.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::needs_shipping_address($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_has_downloadable_item' => [
				'label' => __('Contains Downloadable Item', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'boolean',
				'description' => __(
					'Whether anything on the order is downloadable. Instant delivery leaves no window to cancel, so these orders carry more risk than physical ones.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::has_downloadable_item($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_shipping_classes' => [
				'label' => __('Shipping Classes', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select shipping class...',
					'shotcowboystyle',
				),
				'description' => __(
					'Shipping classes across the order\'s products.',
					'shotcowboystyle',
				),
				'options' => Options::get_shipping_class_slugs(),
				'operators' => Operators::collection(),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_shipping_classes($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_tax_classes' => [
				'label' => __('Tax Classes', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select tax class...', 'shotcowboystyle'),
				'description' => __(
					'Tax classes across the order\'s products. WooCommerce stores the standard class as a blank slug; it is reported here as "standard" so a rule can name it.',
					'shotcowboystyle',
				),
				'options' => Options::get_tax_class_slugs(),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => OrderHelper::get_tax_classes(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],

			// Customer — the rest of the address and the client behind it.
			'wc_order_user_agent' => [
				'label' => __('User Agent', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. curl', 'shotcowboystyle'),
				'description' => __(
					'The user agent recorded when the order was placed. Empty or scripted agents on a checkout order are worth a look.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_user_agent(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_phone' => [
				'label' => __('Billing Phone', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. +44', 'shotcowboystyle'),
				'description' => __(
					'The billing phone on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_phone($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_company' => [
				'label' => __('Billing Company', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. Acme Ltd', 'shotcowboystyle'),
				'description' => __(
					'The billing company on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_company($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_address' => [
				'label' => __('Billing Address', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. PO Box', 'shotcowboystyle'),
				'description' => __(
					'The first line of the billing address.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_address($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_shipping_region' => [
				'label' => __('Shipping State/Region', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. CA', 'shotcowboystyle'),
				'description' => __(
					'The shipping state or region on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_shipping_region($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_shipping_city' => [
				'label' => __('Shipping City', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. London', 'shotcowboystyle'),
				'description' => __(
					'The shipping city on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => OrderHelper::get_shipping_city(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_shipping_postcode' => [
				'label' => __('Shipping Postcode', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'text',
				'placeholder' => __('e.g. SW1A', 'shotcowboystyle'),
				'description' => __(
					'The shipping postcode on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_shipping_postcode($args),
				'required_args' => [ 'order_id' ],
			],

			'wc_order_is_renewal' => [
				'label' => __('Is Renewal', 'shotcowboystyle'),
				'group' => __('Order: Subscriptions', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the order is a subscription renewal. Renewals are placed by the scheduler, not a person, and belong outside every fraud rule. Requires WooCommerce Subscriptions; without it the rule does not apply.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::is_renewal($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_contains_subscription' => [
				'label' => __('Starts Subscription', 'shotcowboystyle'),
				'group' => __('Order: Subscriptions', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the order starts a subscription. Requires WooCommerce Subscriptions.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::contains_subscription($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_total_vs_average' => [
				'label' => __('Total vs Customer Average', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 3', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.1,
				'description' => __(
					'The order total as a multiple of the customer\'s average paid order, leaving this one out. "Greater than 3" is an order three times their usual. A first order has no usual, so the rule does not apply to it.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_total_to_average_ratio($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_address_is_po_box' => [
				'label' => __('Address Is PO Box', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'boolean',
				'description' => __(
					'Whether the billing address is a post office box rather than a door.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::is_po_box($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_address_has_street_number' => [
				'label' => __('Address Has Street Number', 'shotcowboystyle'),
				'group' => $customer,
				'type' => 'boolean',
				'description' => __(
					'Whether the billing address carries a number. An address with no number is usually a form filled in a hurry, by a script or a person who does not mean it.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::has_street_number(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_names_identical' => [
				'label' => __(
					'First and Last Name Identical',
					'shotcowboystyle',
				),
				'group' => $customer,
				'type' => 'boolean',
				'description' => __(
					'Whether the first and last names are the same word. "John John" is what a form filler produces.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::names_identical(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_name_matches_email' => [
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
			],

			'wc_order_weight' => [
				'label' => __('Weight', 'shotcowboystyle'),
				'group' => __('Order: Shipping', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 20', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Total weight of the order with quantities counted, in the store\'s configured weight unit. Read from the products as they are now; virtual lines weigh nothing.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_weight($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_volume' => [
				'label' => __('Volume', 'shotcowboystyle'),
				'group' => __('Order: Shipping', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 50000', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Total volume of the order with quantities counted, in the store\'s dimension unit cubed. Lines missing a dimension contribute nothing rather than collapsing the figure to zero.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_volume($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_max_dimension' => [
				'label' => __('Longest Dimension', 'shotcowboystyle'),
				'group' => __('Order: Shipping', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 120', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The longest single side anywhere in the order. Carriers price oversize on one item\'s longest side, not on the total.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_max_dimension(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_max_weight' => [
				'label' => __('Heaviest Item', 'shotcowboystyle'),
				'group' => __('Order: Shipping', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Per-unit weight of the heaviest item in the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_max_weight(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_brands' => [
				'label' => __('Brands', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'term',
				'taxonomy' => 'product_brand',
				'multiple' => true,
				'placeholder' => __('Search categories...', 'shotcowboystyle'),
				'description' => __(
					'Brands of the products in the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => OrderHelper::get_term_ids(
					$args,
					'product_brand',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_date_completed' => [
				'label' => __('Date Completed', 'shotcowboystyle'),
				'group' => $state,
				'type' => 'date',
				'description' => __(
					'The date the order was completed. Until it is, the rule does not match.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_date_completed(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_has_attribution' => [
				'label' => __('Has Attribution', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether WooCommerce recorded where the order came from. Attribution is collected by a script on the storefront, so an order with none was placed by something that did not run scripts, or from outside the storefront altogether.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::has_attribution(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_source_type' => [
				'label' => __('Source Type', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select sources...', 'shotcowboystyle'),
				'description' => __(
					'How the visitor arrived, as WooCommerce classified it: direct, organic search, referral, a campaign, the admin, or the mobile app.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => Options::get_attribution_source_types(),
				'compare_value' => fn( $args ) => strtolower(
					OrderHelper::get_attribution($args, 'source_type'),
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_utm_source' => [
				'label' => __('UTM Source', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. newsletter', 'shotcowboystyle'),
				'description' => __(
					'The utm_source of the visit that led to the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_attribution(
					$args,
					'utm_source',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_utm_medium' => [
				'label' => __('UTM Medium', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. email', 'shotcowboystyle'),
				'description' => __(
					'The utm_medium of the visit that led to the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_attribution(
					$args,
					'utm_medium',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_utm_campaign' => [
				'label' => __('UTM Campaign', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. spring_sale', 'shotcowboystyle'),
				'description' => __(
					'The utm_campaign of the visit that led to the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_attribution(
					$args,
					'utm_campaign',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_referrer' => [
				'label' => __('Referrer', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. facebook.com', 'shotcowboystyle'),
				'description' => __(
					'The referring URL of the visit that led to the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_attribution(
					$args,
					'referrer',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_device_type' => [
				'label' => __('Device Type', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select devices...', 'shotcowboystyle'),
				'description' => __(
					'The device the order was placed from, as WooCommerce classified it.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => Options::get_attribution_device_types(),
				'compare_value' => fn( $args ) => strtolower(
					OrderHelper::get_attribution($args, 'device_type'),
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_entry_page' => [
				'label' => __('Entry Page', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. /checkout/', 'shotcowboystyle'),
				'description' => __(
					'The first page of the visit that led to the order. A visit that starts on the checkout page did not browse.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_attribution(
					$args,
					'session_entry',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_session_pages' => [
				'label' => __('Pages Viewed', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 2', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many pages the visit viewed before the order. One or two is a visitor who came to buy one thing, or a script that came to buy nothing. Without attribution the rule does not apply.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_attribution_number(
					$args,
					'session_pages',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_attribution_session_count' => [
				'label' => __('Visit Count', 'shotcowboystyle'),
				'group' => __('Order: Attribution', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 1', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many times this browser had visited the store, this order\'s visit included. Without attribution the rule does not apply.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_attribution_number(
					$args,
					'session_count',
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_card_brand' => [
				'label' => __('Card Brand', 'shotcowboystyle'),
				'group' => __('Order: Payment', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select brands...', 'shotcowboystyle'),
				'description' => __(
					'The brand of the card the order was paid with, as far as the gateway told WooCommerce. WooPayments reports it; other gateways only if they implement WooCommerce\'s card info filter.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => Options::get_card_brands(),
				'compare_value' => fn( $args ) => OrderHelper::get_card_brand(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_card_last4' => [
				'label' => __('Card Last Four', 'shotcowboystyle'),
				'group' => __('Order: Payment', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. 4242', 'shotcowboystyle'),
				'description' => __(
					'The last four digits of the card the order was paid with, as far as the gateway told WooCommerce.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_card_last4(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_used_saved_payment_method' => [
				'label' => __('Paid With Saved Method', 'shotcowboystyle'),
				'group' => __('Order: Payment', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the order was paid with a payment method saved to the account. A stolen card is not saved to an account, so this is a legitimacy signal.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::used_saved_payment_method($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_min_item_price' => [
				'label' => __('Cheapest Item Price', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 5', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The lowest unit price in the order, as charged before discounts.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_min_item_price(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_max_item_price' => [
				'label' => __('Dearest Item Price', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 500', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The highest unit price in the order, as charged before discounts.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_max_item_price(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_fee_total' => [
				'label' => __('Fee Total', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 5', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'Total of the fees on the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_fee_total(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_refunded_item_count' => [
				'label' => __('Refunded Items', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 1', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'How many units have been refunded from the order.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_refunded_item_count($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_cost_total' => [
				'label' => __('Cost of Goods', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 40', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'What the order\'s contents cost the store. Requires WooCommerce\'s cost of goods feature; without it the rule does not apply.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => OrderHelper::get_cost_total(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_margin_percentage' => [
				'label' => __('Margin (%)', 'shotcowboystyle'),
				'group' => $money,
				'type' => 'number',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'step' => 0.01,
				'description' => __(
					'The order\'s margin after discounts, as a percentage of the item revenue. Requires the cost of goods feature.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::get_margin_percentage($args),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_coupon_types' => [
				'label' => __('Coupon Types', 'shotcowboystyle'),
				'group' => $items,
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select types...', 'shotcowboystyle'),
				'description' => __(
					'The discount types of the coupons used on the order.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => Options::get_coupon_types(),
				'compare_value' => fn( $args ) => OrderHelper::get_coupon_types(
					$args,
				),
				'required_args' => [ 'order_id' ],
			],
			'wc_order_coupon_email_mismatch' => [
				'label' => __(
					'Coupon Meant For Someone Else',
					'shotcowboystyle',
				),
				'group' => $items,
				'type' => 'boolean',
				'description' => __(
					'Whether a coupon on the order was restricted to emails that are not the customer\'s.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => OrderHelper::has_coupon_email_mismatch($args),
				'required_args' => [ 'order_id' ],
			],
		];
	}
}
