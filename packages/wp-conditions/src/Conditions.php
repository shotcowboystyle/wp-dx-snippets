<?php
/**
 * Core Conditions
 *
 * Registry of pre-configured conditions that can be referenced by name.
 *
 * @package     Shotcowboystyle\Conditions\Conditions
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\Conditions;

use Shotcowboystyle\Conditions\Conditions\Core;
use Shotcowboystyle\Conditions\Conditions\Services;
use Shotcowboystyle\Conditions\Conditions\EDD;
use Shotcowboystyle\Conditions\Conditions\WooCommerce;

/**
 * Class Conditions
 *
 * Provides access to core and integration condition configurations.
 */
class Conditions {

	/**
	 * Get a condition configuration by name.
	 *
	 * @param string $name The condition name.
	 *
	 * @return array|null
	 */
	public static function get( string $name ): ?array {
		$conditions = self::get_all();

		return $conditions[ $name ] ?? null;
	}

	/**
	 * Get all available conditions (core + active integrations).
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return array_merge(
			self::get_core(),
			self::get_services(),
			self::get_integrations()
		);
	}

	/**
	 * Get core WordPress conditions only.
	 *
	 * @return array<string, array>
	 */
	public static function get_core(): array {
		return array_merge(
			Core\DateTime::get_all(),
			Core\User::get_all(),
			Core\Post::get_all(),
			Core\Request::get_all(),
			Core\Context::get_all(),
			Core\Email::get_all(),
			Core\Geo::get_all(),
			Core\Velocity::get_all(),
			Core\Payment::get_all()
		);
	}

	/**
	 * Get core service conditions only.
	 *
	 * @return array<string, array>
	 */
	public static function get_services(): array {
		return array_merge(
			Services\ProxyCheck::get_all(),
			Services\IPInfo::get_all(),
			Services\IPQualityScore::get_all()
		);
	}

	/**
	 * Get conditions from active integrations.
	 *
	 * @return array<string, array>
	 */
	public static function get_integrations(): array {
		$conditions = [];

		// Easy Digital Downloads
		if ( function_exists( 'EDD' ) || class_exists( 'Easy_Digital_Downloads' ) ) {
			$conditions = array_merge( $conditions, EDD\Conditions::get_all() );
		}

		// WooCommerce
		if ( class_exists( 'WooCommerce' ) ) {
			$conditions = array_merge( $conditions, WooCommerce\Conditions::get_all() );
		}

		// AffiliateWP (future)
		// if ( class_exists( 'Affiliate_WP' ) ) {
		//     $conditions = array_merge( $conditions, AffiliateWP::get_all() );
		// }

		return $conditions;
	}
}
