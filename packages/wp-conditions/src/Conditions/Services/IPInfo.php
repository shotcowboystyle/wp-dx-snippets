<?php
/**
 * IPInfo Conditions
 *
 * Geolocation and privacy detection conditions.
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Integrations\Services
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\Services;

use Shotcowboystyle\Conditions\Options\Network;
use Shotcowboystyle\Conditions\Clients\IPInfo as IPInfoHelper;
use Shotcowboystyle\Conditions\Operators;
use Shotcowboystyle\Conditions\Helpers\Geo as GeoHelper;

/**
 * Class IPInfo
 *
 * Provides IPInfo.io geolocation and fraud detection conditions.
 */
class IPInfo {

	/**
	 * Get all IPInfo conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			// Location
			'ipinfo_country' => [
				'label' => __('Country', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select countries...', 'shotcowboystyle'),
				'description' => __(
					'ISO-2 country code from the IP geolocation (e.g. US, GB, DE). Useful for blocking high-fraud regions or matching against the customer\'s billing country.',
					'shotcowboystyle',
				),
				'options' => fn() => GeoHelper::get_country_options(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => IPInfoHelper::get_country(
					$args,
				),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_region' => [
				'label' => __('Region/State', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __(
					'e.g., California, Texas, England',
					'shotcowboystyle',
				),
				'description' => __(
					'Region/state name from the IP geolocation. Names vary by country (US states, UK home nations, German Länder, etc.). Geo-IP region data is approximate — usually accurate to the metro area.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::get_region($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_is_eu' => [
				'label' => __('EU Country', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP geolocates to an EU member state. Convenience for GDPR-aware rules or EU-only fulfilment.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::is_eu($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],

			// Network
			'ipinfo_asn' => [
				'label' => __('ASN', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'tags',
				'placeholder' => __(
					'e.g., AS15169, AS13335',
					'shotcowboystyle',
				),
				'description' => __(
					'Autonomous System Number — uniquely identifies the network the IP belongs to (e.g. AS15169 = Google, AS16509 = AWS, AS13335 = Cloudflare). IPInfo returns the AS-prefixed format. Useful for blocking entire hosting networks at once.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags_exact(),
				'compare_value' => fn( $args ) => IPInfoHelper::get_asn($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_asn_type' => [
				'label' => __('Network Type', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select types...', 'shotcowboystyle'),
				'description' => __(
					'Coarse classification of the network — ISP (residential), Hosting (datacentre), Business (corporate), Education. "Hosting" on a checkout request is a strong fraud signal: legitimate customers don\'t buy from AWS / DigitalOcean.',
					'shotcowboystyle',
				),
				'options' => Network::get_types(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => IPInfoHelper::get_asn_type(
					$args,
				),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],

			// Privacy Detection
			'ipinfo_is_vpn' => [
				'label' => __('VPN', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP is identified as a commercial VPN exit node. Privacy-conscious customers do use VPNs legitimately — pair with another signal (high cart total, new customer) before blocking outright.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::is_vpn($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_is_proxy' => [
				'label' => __('Proxy', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP is on IPInfo\'s proxy list — public web proxies, anonymising relays, residential-proxy networks. Use "Is Suspicious" for the broader privacy/anonymity check.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::is_proxy($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_is_tor' => [
				'label' => __('Tor', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP is a Tor exit node. Stronger fraud signal than VPN — Tor traffic on commerce checkouts is rare for legitimate buyers.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::is_tor($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_is_relay' => [
				'label' => __('Privacy Relay', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP is part of an anonymising relay service — most commonly iCloud Private Relay used by Apple devices. Many legitimate iOS/macOS customers route through Private Relay; treat this as a soft signal, not a block trigger.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::is_relay($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_is_hosting' => [
				'label' => __('Hosting/Datacenter', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP belongs to a hosting provider or datacentre (AWS, Google Cloud, OVH, DigitalOcean, etc.). Strong fraud signal on a checkout — legitimate customers don\'t buy from server IPs.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::is_hosting($args),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
			'ipinfo_is_suspicious' => [
				'label' => __('Suspicious', 'shotcowboystyle'),
				'group' => __('IPInfo', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Convenience boolean — true when ANY of: VPN / proxy / Tor / hosting. Catches the most common evasion techniques in one check.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPInfoHelper::is_suspicious(
					$args,
				),
				'required_args' => [ 'ip', 'ipinfo_api_key' ],
			],
		];
	}
}
