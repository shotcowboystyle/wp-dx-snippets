<?php
/**
 * IPQualityScore Conditions
 *
 * Proxy/VPN detection and email validation conditions.
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Integrations\Services
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\Services;

use Shotcowboystyle\Conditions\Clients\IPQualityScore as IPQSHelper;
use Shotcowboystyle\Conditions\Operators;
use Shotcowboystyle\Conditions\Helpers\Geo as GeoHelper;
use Shotcowboystyle\Conditions\Options\Network;

/**
 * Class IPQualityScore
 *
 * Provides IPQualityScore fraud detection conditions.
 */
class IPQualityScore {

	/**
	 * Get all IPQualityScore conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			// Risk Score
			'ipqs_fraud_score' => [
				'label' => __('Fraud Score', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g., 75', 'shotcowboystyle'),
				'min' => 0,
				'max' => 100,
				'step' => 1,
				'description' => __(
					'IPQS fraud score (0-100). IPQS publishes recommended thresholds: ≥75 high risk, ≥85 very high risk, ≥90 likely fraud. Score weighs proxy/VPN/Tor flags, abuse history, ASN reputation, and geo-IP signals.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::get_fraud_score(
					$args,
				),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_is_high_risk' => [
				'label' => __('High Risk', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Convenience boolean — true when IPQS fraud score is 75 or above. Equivalent to writing "Fraud Score >= 75".',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_high_risk($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],

			// Detection
			'ipqs_is_proxy' => [
				'label' => __('Proxy', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP is on IPQS\'s proxy list — datacentre, hosting, or public proxy IPs. Use "Is Suspicious" for the broader proxy + VPN + Tor + abuse check.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_proxy($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_is_vpn' => [
				'label' => __('VPN', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP is identified as a commercial VPN exit node. Privacy-conscious customers do use VPNs legitimately — pair with another signal (high cart total, new customer) before blocking outright.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_vpn($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_is_tor' => [
				'label' => __('Tor', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP is a Tor exit node. Stronger fraud signal than VPN — Tor traffic on commerce checkouts is rare for legitimate buyers.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_tor($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_is_bot' => [
				'label' => __('Bot/Automation', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the IP exhibits bot/automation traffic patterns (scraping, credential stuffing, automated checkout attempts). Strong block signal.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_bot($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_recent_abuse' => [
				'label' => __('Recent Abuse', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when IPQS has seen abuse reports for this IP in the recent past (typically last 90 days) — chargebacks, spam, account takeovers reported by other sites in their network.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::has_recent_abuse(
					$args,
				),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_is_suspicious' => [
				'label' => __('Suspicious', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Convenience boolean — true when ANY of: proxy / VPN / Tor / recent abuse. Catches the most common evasion techniques in one check.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_suspicious(
					$args,
				),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],

			// Location
			'ipqs_country' => [
				'label' => __('Country', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select countries...', 'shotcowboystyle'),
				'description' => __(
					'ISO-2 country code from the IP geolocation (e.g. US, GB, DE). Useful for blocking high-fraud regions or matching against the customer\'s billing country.',
					'shotcowboystyle',
				),
				'options' => fn() => GeoHelper::get_country_options(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => IPQSHelper::get_country($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],

			// Network
			'ipqs_asn' => [
				'label' => __('ASN', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'tags',
				'placeholder' => __('e.g., 15169, 13335', 'shotcowboystyle'),
				'description' => __(
					'Autonomous System Number — uniquely identifies the network the IP belongs to (e.g. 15169 = Google, 16509 = AWS, 13335 = Cloudflare). IPQS returns the bare number without an "AS" prefix. Useful for blocking entire hosting networks at once.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags_exact(),
				'compare_value' => fn( $args ) => IPQSHelper::get_asn($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_connection_type' => [
				'label' => __('Connection Type', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select connection types...',
					'shotcowboystyle',
				),
				'description' => __(
					'How the IP connects to the internet — Residential, Mobile, Corporate, Data Center, etc. "Data Center" on a checkout request is a strong fraud signal: legitimate customers don\'t buy from AWS or DigitalOcean IPs.',
					'shotcowboystyle',
				),
				'options' => Network::get_connection_types(),
				'operators' => Operators::collection_any_none(),
				'compare_value' => fn( $args ) => IPQSHelper::get_connection_type(
					$args,
				),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],
			'ipqs_isp' => [
				'label' => __('ISP', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'tags',
				'placeholder' => __(
					'e.g., Comcast, Verizon',
					'shotcowboystyle',
				),
				'description' => __(
					'ISP / network provider name. Match against a watchlist of known-fraudulent or hosting-only providers. For blocking entire hosting networks, ASN is more precise.',
					'shotcowboystyle',
				),
				'operators' => Operators::tags_exact(),
				'compare_value' => fn( $args ) => IPQSHelper::get_isp($args),
				'required_args' => [ 'ip', 'ipqs_api_key' ],
			],

			// Email Validation
			'ipqs_is_disposable_email' => [
				'label' => __('Disposable Email', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the email domain is on IPQS\'s disposable-provider list (Mailinator, 10MinuteMail, Guerrilla Mail, etc.). Strong fraud signal — legitimate customers rarely use throwaway addresses.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_disposable_email(
					$args,
				),
				'required_args' => [ 'email', 'ipqs_api_key' ],
			],
			'ipqs_is_valid_email' => [
				'label' => __('Valid Email', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the email passes IPQS validation (good MX records, deliverable mailbox, not a syntax error). Combine with the boolean operator "no" to catch malformed/undeliverable addresses.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_valid_email(
					$args,
				),
				'required_args' => [ 'email', 'ipqs_api_key' ],
			],
			'ipqs_is_leaked_email' => [
				'label' => __('Leaked Email', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the email has appeared in known data breaches (HaveIBeenPwned-style). Useful for ATO (account takeover) detection — leaked emails on new high-value orders deserve extra scrutiny.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_leaked_email(
					$args,
				),
				'required_args' => [ 'email', 'ipqs_api_key' ],
			],
			'ipqs_is_risky_email' => [
				'label' => __('Risky Email', 'shotcowboystyle'),
				'group' => __('IPQualityScore', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Convenience boolean — true when ANY of: disposable, invalid, or leaked. Catches the broadest set of bad-email signals in one check.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => IPQSHelper::is_risky_email(
					$args,
				),
				'required_args' => [ 'email', 'ipqs_api_key' ],
			],
		];
	}
}
