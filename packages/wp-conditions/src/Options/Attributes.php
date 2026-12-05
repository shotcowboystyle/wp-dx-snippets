<?php
/**
 * Attributes Options Helper
 *
 * Provides standardized product/item attribute options for select fields.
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
 * Class Attributes
 *
 * Standardized attribute definitions for condition fields.
 */
class Attributes {

	/**
	 * Get clothing/product sizes.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_sizes(): array {
		return [
			[
				'value' => 'xs',
				'label' => __( 'Extra Small (XS)', 'shotcowboystyle' ),
			],
			[
				'value' => 's',
				'label' => __( 'Small (S)', 'shotcowboystyle' ),
			],
			[
				'value' => 'm',
				'label' => __( 'Medium (M)', 'shotcowboystyle' ),
			],
			[
				'value' => 'l',
				'label' => __( 'Large (L)', 'shotcowboystyle' ),
			],
			[
				'value' => 'xl',
				'label' => __( 'Extra Large (XL)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get extended clothing/product sizes.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_sizes_extended(): array {
		return [
			[
				'value' => 'xxs',
				'label' => __( 'Extra Extra Small (XXS)', 'shotcowboystyle' ),
			],
			[
				'value' => 'xs',
				'label' => __( 'Extra Small (XS)', 'shotcowboystyle' ),
			],
			[
				'value' => 's',
				'label' => __( 'Small (S)', 'shotcowboystyle' ),
			],
			[
				'value' => 'm',
				'label' => __( 'Medium (M)', 'shotcowboystyle' ),
			],
			[
				'value' => 'l',
				'label' => __( 'Large (L)', 'shotcowboystyle' ),
			],
			[
				'value' => 'xl',
				'label' => __( 'Extra Large (XL)', 'shotcowboystyle' ),
			],
			[
				'value' => 'xxl',
				'label' => __( 'Extra Extra Large (XXL)', 'shotcowboystyle' ),
			],
			[
				'value' => 'xxxl',
				'label' => __( 'Extra Extra Extra Large (XXXL)', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get product condition options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_conditions(): array {
		return [
			[
				'value' => 'new',
				'label' => __( 'New', 'shotcowboystyle' ),
			],
			[
				'value' => 'like_new',
				'label' => __( 'Like New', 'shotcowboystyle' ),
			],
			[
				'value' => 'refurbished',
				'label' => __( 'Refurbished', 'shotcowboystyle' ),
			],
			[
				'value' => 'used',
				'label' => __( 'Used', 'shotcowboystyle' ),
			],
		];
	}
}
