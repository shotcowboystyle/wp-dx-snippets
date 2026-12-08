<?php
/**
 * EDD Commission Conditions
 *
 * Provides conditions for the EDD Commissions add-on.
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Integrations\EDD
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\EDD;

use Shotcowboystyle\Conditions\Integrations\EDD\Commission as CommissionHelper;
use Shotcowboystyle\Conditions\Options\Periods;
use Shotcowboystyle\Conditions\Operators;

/**
 * Class Commission
 *
 * Provides EDD commission-related conditions.
 */
class Commission {

	/**
	 * Get all commission conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			// Amounts
			'edd_commission_amount' => [
				'label' => __('Amount', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 50.00', 'shotcowboystyle'),
				'min' => 0,
				'step' => 0.01,
				'description' => __(
					'The commission amount.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CommissionHelper::get_amount(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],
			'edd_commission_rate' => [
				'label' => __('Rate (%)', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'min' => 0,
				'max' => 100,
				'step' => 0.1,
				'description' => __(
					'The commission rate percentage.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CommissionHelper::get_rate(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],

			// Details
			'edd_commission_status' => [
				'label' => __('Status', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select status...', 'shotcowboystyle'),
				'description' => __(
					'The commission status.',
					'shotcowboystyle',
				),
				'options' => CommissionHelper::get_status_options(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => CommissionHelper::get_status(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],
			'edd_commission_type' => [
				'label' => __('Type', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select type...', 'shotcowboystyle'),
				'description' => __(
					'The commission type (flat or percentage).',
					'shotcowboystyle',
				),
				'options' => CommissionHelper::get_type_options(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => CommissionHelper::get_type(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],

			// Dates
			'edd_commission_date' => [
				'label' => __('Date Created', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'date',
				'description' => __(
					'The date the commission was created.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => CommissionHelper::get_date_created($args),
				'required_args' => [ 'commission_id' ],
			],
			'edd_commission_date_paid' => [
				'label' => __('Date Paid', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'date',
				'description' => __(
					'The date the commission was paid.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => CommissionHelper::get_date_paid(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],
			'edd_commission_age' => [
				'label' => __('Age', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'description' => __(
					'How long since the commission was created.',
					'shotcowboystyle',
				),
				'min' => 0,
				'units' => Periods::get_age_units(),
				'compare_value' => fn( $args ) => CommissionHelper::get_age(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],

			// Product
			'edd_commission_product' => [
				'label' => __('Product', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'post',
				'post_type' => 'download',
				'multiple' => true,
				'placeholder' => __('Search products...', 'shotcowboystyle'),
				'description' => __(
					'The product the commission is for.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn(
					$args,
				) => CommissionHelper::get_product_id($args),
				'required_args' => [ 'commission_id' ],
			],
			'edd_commission_categories' => [
				'label' => __('Product Categories', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'term',
				'taxonomy' => 'download_category',
				'multiple' => true,
				'placeholder' => __('Search categories...', 'shotcowboystyle'),
				'description' => __(
					'The categories of the commission product.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn(
					$args,
				) => CommissionHelper::get_category_ids($args),
				'required_args' => [ 'commission_id' ],
			],
			'edd_commission_tags' => [
				'label' => __('Product Tags', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'term',
				'taxonomy' => 'download_tag',
				'multiple' => true,
				'placeholder' => __('Search tags...', 'shotcowboystyle'),
				'description' => __(
					'The tags of the commission product.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'compare_value' => fn( $args ) => CommissionHelper::get_tag_ids(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],

			// Recipient
			'edd_commission_user' => [
				'label' => __('Recipient', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'user',
				'multiple' => true,
				'placeholder' => __('Search users...', 'shotcowboystyle'),
				'description' => __(
					'The user receiving the commission.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => CommissionHelper::get_user_id(
					$args,
				),
				'required_args' => [ 'commission_id' ],
			],
			'edd_commission_user_email' => [
				'label' => __('Recipient Email', 'shotcowboystyle'),
				'group' => __('Commission', 'shotcowboystyle'),
				'type' => 'email',
				'placeholder' => __('e.g. @gmail.com, .edu', 'shotcowboystyle'),
				'description' => __(
					'The email of the user receiving the commission.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => CommissionHelper::get_user_email($args),
				'required_args' => [ 'commission_id' ],
			],
		];
	}
}
