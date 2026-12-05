<?php
/**
 * Units Options Helper
 *
 * Provides standardized unit definitions for number_unit fields.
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
 * Class Units
 *
 * Standardized unit definitions for number_unit condition fields.
 */
class Units {

	/** Measurement Units *********************************************************/

	/**
	 * Get weight units.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_weight(): array {
		return [
			[
				'value' => 'g',
				'label' => __( 'Grams (g)', 'shotcowboystyle' ),
			],
			[
				'value' => 'kg',
				'label' => __( 'Kilograms (kg)', 'shotcowboystyle' ),
			],
			[
				'value' => 'oz',
				'label' => __( 'Ounces (oz)', 'shotcowboystyle' ),
			],
			[
				'value' => 'lb',
				'label' => __( 'Pounds (lb)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get length/dimension units.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_length(): array {
		return [
			[
				'value' => 'mm',
				'label' => __( 'Millimeters (mm)', 'shotcowboystyle' ),
			],
			[
				'value' => 'cm',
				'label' => __( 'Centimeters (cm)', 'shotcowboystyle' ),
			],
			[
				'value' => 'm',
				'label' => __( 'Meters (m)', 'shotcowboystyle' ),
			],
			[
				'value' => 'in',
				'label' => __( 'Inches (in)', 'shotcowboystyle' ),
			],
			[
				'value' => 'ft',
				'label' => __( 'Feet (ft)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get distance units.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_distance(): array {
		return [
			[
				'value' => 'm',
				'label' => __( 'Meters (m)', 'shotcowboystyle' ),
			],
			[
				'value' => 'km',
				'label' => __( 'Kilometers (km)', 'shotcowboystyle' ),
			],
			[
				'value' => 'mi',
				'label' => __( 'Miles (mi)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get volume units.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_volume(): array {
		return [
			[
				'value' => 'ml',
				'label' => __( 'Milliliters (ml)', 'shotcowboystyle' ),
			],
			[
				'value' => 'l',
				'label' => __( 'Liters (L)', 'shotcowboystyle' ),
			],
			[
				'value' => 'fl_oz',
				'label' => __( 'Fluid Ounces (fl oz)', 'shotcowboystyle' ),
			],
			[
				'value' => 'gal',
				'label' => __( 'Gallons (gal)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get temperature units.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_temperature(): array {
		return [
			[
				'value' => 'c',
				'label' => __( 'Celsius (°C)', 'shotcowboystyle' ),
			],
			[
				'value' => 'f',
				'label' => __( 'Fahrenheit (°F)', 'shotcowboystyle' ),
			],
		];
	}

	/** Digital Units *************************************************************/

	/**
	 * Get data storage units.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_data(): array {
		return [
			[
				'value' => 'kb',
				'label' => __( 'Kilobytes (KB)', 'shotcowboystyle' ),
			],
			[
				'value' => 'mb',
				'label' => __( 'Megabytes (MB)', 'shotcowboystyle' ),
			],
			[
				'value' => 'gb',
				'label' => __( 'Gigabytes (GB)', 'shotcowboystyle' ),
			],
			[
				'value' => 'tb',
				'label' => __( 'Terabytes (TB)', 'shotcowboystyle' ),
			],
		];
	}

	/** Quantity Units ************************************************************/

	/**
	 * Get quantity/count units.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_quantity(): array {
		return [
			[
				'value' => 'unit',
				'label' => __( 'Units', 'shotcowboystyle' ),
			],
			[
				'value' => 'piece',
				'label' => __( 'Pieces', 'shotcowboystyle' ),
			],
			[
				'value' => 'item',
				'label' => __( 'Items', 'shotcowboystyle' ),
			],
		];
	}

	/** Currency Units ************************************************************/

	/**
	 * Get currency units (common).
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_currency(): array {
		return [
			[
				'value' => 'usd',
				'label' => __( 'US Dollars ($)', 'shotcowboystyle' ),
			],
			[
				'value' => 'eur',
				'label' => __( 'Euros (€)', 'shotcowboystyle' ),
			],
			[
				'value' => 'gbp',
				'label' => __( 'British Pounds (£)', 'shotcowboystyle' ),
			],
			[
				'value' => 'cad',
				'label' => __( 'Canadian Dollars (C$)', 'shotcowboystyle' ),
			],
			[
				'value' => 'aud',
				'label' => __( 'Australian Dollars (A$)', 'shotcowboystyle' ),
			],
		];
	}
}
