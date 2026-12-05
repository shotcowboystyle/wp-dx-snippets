<?php
/**
 * Time Periods Options Helper
 *
 * Provides standardized time period units and options for condition fields.
 *
 * @package     Shotcowboystyle\Conditions\Options
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Conditions\Options;

/**
 * Class Periods
 *
 * Standardized time period definitions for number_unit fields and select options.
 */
class Periods {

	/** Time Units ****************************************************************/

	/**
	 * The window a velocity rule counts within: the last one of each unit.
	 *
	 * Used for conditions like "Orders in last X hours/days/weeks".
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_window_units(): array {
		$windows = [
			'minute'     => __( 'in the last minute', 'shotcowboystyle' ),
			'5_minutes'  => __( 'in the last 5 minutes', 'shotcowboystyle' ),
			'10_minutes' => __( 'in the last 10 minutes', 'shotcowboystyle' ),
			'15_minutes' => __( 'in the last 15 minutes', 'shotcowboystyle' ),
			'30_minutes' => __( 'in the last 30 minutes', 'shotcowboystyle' ),
			'hour'       => __( 'in the last hour', 'shotcowboystyle' ),
			'6_hours'    => __( 'in the last 6 hours', 'shotcowboystyle' ),
			'12_hours'   => __( 'in the last 12 hours', 'shotcowboystyle' ),
			'day'        => __( 'in the last 24 hours', 'shotcowboystyle' ),
			'week'       => __( 'in the last 7 days', 'shotcowboystyle' ),
			'month'      => __( 'in the last 30 days', 'shotcowboystyle' ),
			'year'       => __( 'in the last year', 'shotcowboystyle' ),
		];

		$options = [];

		foreach ( $windows as $value => $label ) {
			$options[] = [
				'value' => $value,
				'label' => $label,
			];
		}

		return $options;
	}

	/**
	 * Get time unit options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_units(): array {
		return [
			[
				'value' => 'minute',
				'label' => __( 'Minute(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'hour',
				'label' => __( 'Hour(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'day',
				'label' => __( 'Day(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'week',
				'label' => __( 'Week(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'month',
				'label' => __( 'Month(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'year',
				'label' => __( 'Year(s)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get age units (excludes minutes/hours).
	 *
	 * Used for conditions like "Account age > X days".
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_age_units(): array {
		return [
			[
				'value' => 'day',
				'label' => __( 'Day(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'week',
				'label' => __( 'Week(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'month',
				'label' => __( 'Month(s)', 'shotcowboystyle' ),
			],
			[
				'value' => 'year',
				'label' => __( 'Year(s)', 'shotcowboystyle' ),
			],
		];
	}

	/** Billing/Subscription Periods **********************************************/

	/**
	 * Get billing period options.
	 *
	 * Used for subscription/recurring billing cycle conditions.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_billing_periods(): array {
		return [
			[
				'value' => 'day',
				'label' => __( 'Daily', 'shotcowboystyle' ),
			],
			[
				'value' => 'week',
				'label' => __( 'Weekly', 'shotcowboystyle' ),
			],
			[
				'value' => 'month',
				'label' => __( 'Monthly', 'shotcowboystyle' ),
			],
			[
				'value' => 'quarter',
				'label' => __( 'Quarterly', 'shotcowboystyle' ),
			],
			[
				'value' => 'semi-year',
				'label' => __( 'Semi-Yearly', 'shotcowboystyle' ),
			],
			[
				'value' => 'year',
				'label' => __( 'Yearly', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get license expiration units.
	 *
	 * Used for software license expiration conditions.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_license_exp_units(): array {
		return [
			[
				'value' => 'days',
				'label' => __( 'Days', 'shotcowboystyle' ),
			],
			[
				'value' => 'weeks',
				'label' => __( 'Weeks', 'shotcowboystyle' ),
			],
			[
				'value' => 'months',
				'label' => __( 'Months', 'shotcowboystyle' ),
			],
			[
				'value' => 'years',
				'label' => __( 'Years', 'shotcowboystyle' ),
			],
		];
	}

	/** Calendar Options **********************************************************/

	/**
	 * Get month options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_months(): array {
		return [
			[
				'value' => '1',
				'label' => __( 'January', 'shotcowboystyle' ),
			],
			[
				'value' => '2',
				'label' => __( 'February', 'shotcowboystyle' ),
			],
			[
				'value' => '3',
				'label' => __( 'March', 'shotcowboystyle' ),
			],
			[
				'value' => '4',
				'label' => __( 'April', 'shotcowboystyle' ),
			],
			[
				'value' => '5',
				'label' => __( 'May', 'shotcowboystyle' ),
			],
			[
				'value' => '6',
				'label' => __( 'June', 'shotcowboystyle' ),
			],
			[
				'value' => '7',
				'label' => __( 'July', 'shotcowboystyle' ),
			],
			[
				'value' => '8',
				'label' => __( 'August', 'shotcowboystyle' ),
			],
			[
				'value' => '9',
				'label' => __( 'September', 'shotcowboystyle' ),
			],
			[
				'value' => '10',
				'label' => __( 'October', 'shotcowboystyle' ),
			],
			[
				'value' => '11',
				'label' => __( 'November', 'shotcowboystyle' ),
			],
			[
				'value' => '12',
				'label' => __( 'December', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get quarter options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_quarters(): array {
		return [
			[
				'value' => '1',
				'label' => __( 'Q1 (Jan - Mar)', 'shotcowboystyle' ),
			],
			[
				'value' => '2',
				'label' => __( 'Q2 (Apr - Jun)', 'shotcowboystyle' ),
			],
			[
				'value' => '3',
				'label' => __( 'Q3 (Jul - Sep)', 'shotcowboystyle' ),
			],
			[
				'value' => '4',
				'label' => __( 'Q4 (Oct - Dec)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get day of week options.
	 *
	 * Values use ISO-8601 numeric representation (1 = Monday, 7 = Sunday).
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_days_of_week(): array {
		return [
			[
				'value' => '1',
				'label' => __( 'Monday', 'shotcowboystyle' ),
			],
			[
				'value' => '2',
				'label' => __( 'Tuesday', 'shotcowboystyle' ),
			],
			[
				'value' => '3',
				'label' => __( 'Wednesday', 'shotcowboystyle' ),
			],
			[
				'value' => '4',
				'label' => __( 'Thursday', 'shotcowboystyle' ),
			],
			[
				'value' => '5',
				'label' => __( 'Friday', 'shotcowboystyle' ),
			],
			[
				'value' => '6',
				'label' => __( 'Saturday', 'shotcowboystyle' ),
			],
			[
				'value' => '7',
				'label' => __( 'Sunday', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get time of day options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_times_of_day(): array {
		return [
			[
				'value' => 'early_morning',
				'label' => __( 'Early Morning (5am - 8am)', 'shotcowboystyle' ),
			],
			[
				'value' => 'morning',
				'label' => __( 'Morning (8am - 12pm)', 'shotcowboystyle' ),
			],
			[
				'value' => 'afternoon',
				'label' => __( 'Afternoon (12pm - 5pm)', 'shotcowboystyle' ),
			],
			[
				'value' => 'evening',
				'label' => __( 'Evening (5pm - 9pm)', 'shotcowboystyle' ),
			],
			[
				'value' => 'night',
				'label' => __( 'Night (9pm - 12am)', 'shotcowboystyle' ),
			],
			[
				'value' => 'late_night',
				'label' => __( 'Late Night (12am - 5am)', 'shotcowboystyle' ),
			],
		];
	}
}
