<?php
/**
 * Network Options Helper
 *
 * Provides standardized network-related options for select fields.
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
 * Class Network
 *
 * Standardized network definitions for condition fields.
 */
class Network {

	/** HTTP *********************************************************************/

	/**
	 * Get HTTP request method options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_request_methods(): array {
		return [
			[
				'value' => 'GET',
				'label' => 'GET',
			],
			[
				'value' => 'POST',
				'label' => 'POST',
			],
			[
				'value' => 'PUT',
				'label' => 'PUT',
			],
			[
				'value' => 'PATCH',
				'label' => 'PATCH',
			],
			[
				'value' => 'DELETE',
				'label' => 'DELETE',
			],
			[
				'value' => 'HEAD',
				'label' => 'HEAD',
			],
			[
				'value' => 'OPTIONS',
				'label' => 'OPTIONS',
			],
		];
	}

	/** Network Types ************************************************************/

	/**
	 * Get network/ASN type options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_types(): array {
		return [
			[
				'value' => 'isp',
				'label' => __( 'ISP', 'shotcowboystyle' ),
			],
			[
				'value' => 'hosting',
				'label' => __( 'Hosting', 'shotcowboystyle' ),
			],
			[
				'value' => 'business',
				'label' => __( 'Business', 'shotcowboystyle' ),
			],
			[
				'value' => 'education',
				'label' => __( 'Education', 'shotcowboystyle' ),
			],
		];
	}

	/**
	 * Get connection type options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_connection_types(): array {
		return [
			[
				'value' => 'residential',
				'label' => __( 'Residential', 'shotcowboystyle' ),
			],
			[
				'value' => 'corporate',
				'label' => __( 'Corporate', 'shotcowboystyle' ),
			],
			[
				'value' => 'education',
				'label' => __( 'Education', 'shotcowboystyle' ),
			],
			[
				'value' => 'mobile',
				'label' => __( 'Mobile', 'shotcowboystyle' ),
			],
			[
				'value' => 'datacenter',
				'label' => __( 'Data Center', 'shotcowboystyle' ),
			],
		];
	}

	/** Proxy Types **************************************************************/

	/**
	 * Get proxy type options.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_proxy_types(): array {
		return [
			[
				'value' => 'VPN',
				'label' => __( 'VPN', 'shotcowboystyle' ),
			],
			[
				'value' => 'TOR',
				'label' => __( 'Tor', 'shotcowboystyle' ),
			],
			[
				'value' => 'SOCKS',
				'label' => __( 'SOCKS', 'shotcowboystyle' ),
			],
			[
				'value' => 'SOCKS4',
				'label' => __( 'SOCKS4', 'shotcowboystyle' ),
			],
			[
				'value' => 'SOCKS4A',
				'label' => __( 'SOCKS4A', 'shotcowboystyle' ),
			],
			[
				'value' => 'SOCKS5',
				'label' => __( 'SOCKS5', 'shotcowboystyle' ),
			],
			[
				'value' => 'SOCKS5H',
				'label' => __( 'SOCKS5H', 'shotcowboystyle' ),
			],
			[
				'value' => 'Shadowsocks',
				'label' => __( 'Shadowsocks', 'shotcowboystyle' ),
			],
			[
				'value' => 'HTTP',
				'label' => __( 'HTTP', 'shotcowboystyle' ),
			],
			[
				'value' => 'HTTPS',
				'label' => __( 'HTTPS', 'shotcowboystyle' ),
			],
			[
				'value' => 'Compromised Server',
				'label' => __( 'Compromised Server', 'shotcowboystyle' ),
			],
			[
				'value' => 'Inference Engine',
				'label' => __( 'Inference Engine', 'shotcowboystyle' ),
			],
			[
				'value' => 'OpenVPN',
				'label' => __( 'OpenVPN', 'shotcowboystyle' ),
			],
			[
				'value' => 'WireGuard',
				'label' => __( 'WireGuard', 'shotcowboystyle' ),
			],
		];
	}

	/** Security *****************************************************************/

	/**
	 * Get abuse velocity options.
	 *
	 * Used by IPQualityScore.
	 *
	 * @return array<array{value: string, label: string}>
	 */
	public static function get_abuse_velocities(): array {
		return [
			[
				'value' => 'none',
				'label' => __( 'None', 'shotcowboystyle' ),
			],
			[
				'value' => 'low',
				'label' => __( 'Low', 'shotcowboystyle' ),
			],
			[
				'value' => 'medium',
				'label' => __( 'Medium', 'shotcowboystyle' ),
			],
			[
				'value' => 'high',
				'label' => __( 'High', 'shotcowboystyle' ),
			],
		];
	}
}
