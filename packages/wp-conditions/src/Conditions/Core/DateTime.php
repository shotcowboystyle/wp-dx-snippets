<?php
/**
 * DateTime Built-in Conditions
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Core
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\Core;

use Shotcowboystyle\Conditions\Helpers\DateTime as DateTimeHelper;
use Shotcowboystyle\Conditions\Options\Periods;
use Shotcowboystyle\Conditions\Operators;

/**
 * Class DateTime
 *
 * Provides date and time related conditions.
 */
class DateTime {

	/**
	 * Get all datetime conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			'current_date' => [
				'label' => __('Date', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'date',
				'description' => __(
					'Match against the current date.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::get_current_date($args),
				'required_args' => [],
			],
			'current_time' => [
				'label' => __('Time', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'time',
				'description' => __(
					'Match against the current time.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::get_current_time($args),
				'required_args' => [],
			],
			'current_year' => [
				'label' => __('Year', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 2026', 'shotcowboystyle'),
				'description' => __(
					'Match against the current year.',
					'shotcowboystyle',
				),
				'min' => 2000,
				'max' => 2100,
				'step' => 1,
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::get_current_year($args),
				'required_args' => [],
			],
			'current_month' => [
				'label' => __('Month', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select months...', 'shotcowboystyle'),
				'description' => __(
					'Match against the current month.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => Periods::get_months(),
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::get_current_month($args),
				'required_args' => [],
			],
			'quarter' => [
				'label' => __('Quarter', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select quarters...', 'shotcowboystyle'),
				'description' => __(
					'Match against the current quarter.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => Periods::get_quarters(),
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::get_current_quarter($args),
				'required_args' => [],
			],
			'week_of_year' => [
				'label' => __('Week of Year', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 1-52', 'shotcowboystyle'),
				'description' => __(
					'Match against the current week number (1-53).',
					'shotcowboystyle',
				),
				'min' => 1,
				'max' => 53,
				'step' => 1,
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::get_current_week($args),
				'required_args' => [],
			],
			'day_of_week' => [
				'label' => __('Day of Week', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select days...', 'shotcowboystyle'),
				'description' => __(
					'Match against the current day of the week.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => Periods::get_days_of_week(),
				'compare_value' => fn( $args ) => DateTimeHelper::get_day_of_week(
					$args,
				),
				'required_args' => [],
			],
			'day_of_month' => [
				'label' => __('Day of Month', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 1-31', 'shotcowboystyle'),
				'description' => __(
					'Match against the current day of the month (1-31).',
					'shotcowboystyle',
				),
				'min' => 1,
				'max' => 31,
				'step' => 1,
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::get_day_of_month($args),
				'required_args' => [],
			],
			'day_of_year' => [
				'label' => __('Day of Year', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 1-365', 'shotcowboystyle'),
				'description' => __(
					'Match against the current day of the year (1-365).',
					'shotcowboystyle',
				),
				'min' => 1,
				'max' => 366,
				'step' => 1,
				'compare_value' => fn( $args ) => DateTimeHelper::get_day_of_year(
					$args,
				),
				'required_args' => [],
			],
			'time_of_day' => [
				'label' => __('Time of Day', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select time of day...', 'shotcowboystyle'),
				'description' => __(
					'Match against the current part of the day.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => Periods::get_times_of_day(),
				'compare_value' => fn( $args ) => DateTimeHelper::get_time_of_day(
					$args,
				),
				'required_args' => [],
			],
			'is_weekend' => [
				'label' => __('Weekend', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if today is Saturday or Sunday.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => DateTimeHelper::is_weekend(
					$args,
				),
				'required_args' => [],
			],
			'is_weekday' => [
				'label' => __('Weekday', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if today is Monday through Friday.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => DateTimeHelper::is_weekday(
					$args,
				),
				'required_args' => [],
			],
			'is_business_hours' => [
				'label' => __('Business Hours', 'shotcowboystyle'),
				'group' => __('Date & Time', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if current time is Monday-Friday 9am-5pm.',
					'shotcowboystyle',
				),
				'compare_value' => fn(
					$args,
				) => DateTimeHelper::is_business_hours($args),
				'required_args' => [],
			],
		];
	}
}
