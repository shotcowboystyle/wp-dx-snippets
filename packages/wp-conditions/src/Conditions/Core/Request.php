<?php
/**
 * Request Built-in Conditions
 *
 * @package     Shotcowboystyle\Conditions\Conditions\Core
 * @copyright   Copyright (c) 2026, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\Conditions\Conditions\Core;

use Shotcowboystyle\Conditions\Helpers\Parse;
use Shotcowboystyle\AcceptLanguageUtils\AcceptLanguage;
use Shotcowboystyle\Conditions\Helpers\Request as RequestHelper;
use Shotcowboystyle\Conditions\Operators;
use Shotcowboystyle\Conditions\Options\Network;
use Shotcowboystyle\Conditions\Options\UserAgents;
use Shotcowboystyle\IPUtils\IP;
use Shotcowboystyle\ReferrerUtils\Referrer;
use Shotcowboystyle\UserAgentUtils\Request as UserAgentRequest;
use Shotcowboystyle\UserAgentUtils\UserAgent;

/**
 * Class Request
 *
 * Provides request/environment related conditions.
 */
class Request {

	/**
	 * Get all request conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			// URL
			'current_url' => [
				'label' => __('Current URL', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. /checkout/', 'shotcowboystyle'),
				'description' => __(
					'Match against the current URL.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => RequestHelper::get_current_url(
					$args,
				),
				'required_args' => [],
			],
			'query_var' => [
				'label' => __('Query Parameter', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. utm_source', 'shotcowboystyle'),
				'description' => __(
					'Match against a URL query parameter value.',
					'shotcowboystyle',
				),
				'arg' => 'query_var_value',
				'required_args' => [ 'query_var_name', 'query_var_value' ],
			],

			// Connection
			'request_method' => [
				'label' => __('Request Method', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select methods...', 'shotcowboystyle'),
				'description' => __(
					'The HTTP request method.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => Network::get_request_methods(),
				'compare_value' => fn( $args ) => RequestHelper::get_method(
					$args,
				),
				'required_args' => [],
			],
			'cookie_exists' => [
				'label' => __('Cookie Exists', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. my_cookie_name', 'shotcowboystyle'),
				'description' => __(
					'Check if a specific cookie exists.',
					'shotcowboystyle',
				),
				'operators' => Operators::contains(),
				'compare_value' => fn(
					$args,
					$user_value,
				) => RequestHelper::cookie_exists($args, $user_value)
					? $user_value
					: '',
				'required_args' => [],
			],
			'cookie_value' => [
				'label' => __('Cookie Value', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __(
					'cookie_name:expected_value',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against a cookie value. Format: cookie_name:value',
					'shotcowboystyle',
				),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'compare_value' => fn(
					$args,
					$user_value,
				) => RequestHelper::get_cookie_value($args, $user_value),
				'required_args' => [],
			],
			'header_value' => [
				'label' => __('HTTP Header', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __(
					'Header-Name:expected_value',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against an HTTP header value. Format: Header-Name:value',
					'shotcowboystyle',
				),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'compare_value' => fn(
					$args,
					$user_value,
				) => RequestHelper::get_header_value($args, $user_value),
				'required_args' => [],
			],

			// Visitor
			'ip_address' => [
				'label' => __('IP Address', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'ip',
				'placeholder' => __('e.g. 192.168.1.0/24', 'shotcowboystyle'),
				'description' => __(
					'Match against the visitor IP address. Supports exact match, CIDR notation, and wildcards.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['ip_address'] ??
					IP::get(),
				'required_args' => [],
			],
			'country' => [
				'label' => __('Country', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select countries...', 'shotcowboystyle'),
				'description' => __(
					'Match against the visitor country (requires Cloudflare or geo-IP service).',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => function_exists('get_country_options')
					? get_country_options()
					: [],
				'compare_value' => fn( $args ) => RequestHelper::get_country(
					$args,
				),
				'required_args' => [],
			],
			'accept_language' => [
				'label' => __('Browser Language', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select languages...', 'shotcowboystyle'),
				'description' => __(
					'Match against the browser\'s preferred language.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => AcceptLanguage::get_common_languages(true),
				'compare_value' => fn( $args ) => $args['accept_language'] ??
					AcceptLanguage::get_primary(),
				'required_args' => [],
			],

			// Device
			'device_type' => [
				'label' => __('Device Type', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select device types...',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against the visitor device type.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => UserAgents::get_device_types(),
				'compare_value' => fn( $args ) => $args['device_type'] ??
					UserAgentRequest::device_type(),
				'required_args' => [],
			],
			'browser' => [
				'label' => __('Browser', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select browsers...', 'shotcowboystyle'),
				'description' => __(
					'Match against the visitor browser.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => UserAgents::get_browsers(),
				'compare_value' => fn( $args ) => $args['browser'] ??
					UserAgent::browser(UserAgentRequest::agent()),
				'required_args' => [],
			],
			'operating_system' => [
				'label' => __('Operating System', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select operating systems...',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against the visitor operating system.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => UserAgents::get_operating_systems(),
				'compare_value' => fn( $args ) => $args['operating_system'] ??
					UserAgent::os(UserAgentRequest::agent()),
				'required_args' => [],
			],
			'is_bot' => [
				'label' => __('Bot/Crawler', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the User-Agent matches a known bot or crawler (Googlebot, Bingbot, Ahrefs, etc.). Bots don\'t generally make checkout submissions, but if one does it\'s either scraping or fraud automation.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['is_bot'] ??
					UserAgent::is_bot(UserAgentRequest::agent()),
				'required_args' => [],
			],
			'is_ai_bot' => [
				'label' => __('AI Crawler', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the User-Agent is a known AI crawler or training bot (GPTBot, ClaudeBot, CCBot, PerplexityBot, etc.).',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['is_ai_bot'] ??
					UserAgentRequest::is_ai_bot(),
				'required_args' => [],
			],
			'user_agent_is_headless' => [
				'label' => __('Headless Browser', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the User-Agent contains a known automation-framework signature (HeadlessChrome, Puppeteer, Selenium, Playwright, PhantomJS, Cypress, etc). Real human checkouts almost never use a headless browser. Strong block signal — sophisticated fraudsters spoof the UA, but most don\'t bother.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['user_agent_is_headless'] ?? RequestHelper::is_user_agent_headless($args),
				'required_args' => [],
			],
			'user_agent_is_empty' => [
				'label' => __('Empty User-Agent', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the User-Agent header is missing or empty. Legitimate browsers always send one — a checkout request without one is almost certainly a script. Strong block signal.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['user_agent_is_empty'] ??
					RequestHelper::is_user_agent_empty($args),
				'required_args' => [],
			],
			'user_agent_is_outdated_browser' => [
				'label' => __('Outdated Browser', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'True when the User-Agent advertises a browser version that\'s years out of date (any IE, Chrome <90, Firefox <78, Safari <13). Common for bots that pin to old UA strings to evade detection. Heuristic — some legit users on locked-down enterprise systems will trip this.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['user_agent_is_outdated_browser'] ?? RequestHelper::is_user_agent_outdated_browser($args),
				'required_args' => [],
			],

			// Referrer
			'referrer_url' => [
				'label' => __('Referrer URL', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. example.com/page', 'shotcowboystyle'),
				'description' => __(
					'Match against the full HTTP referrer URL.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['referrer_url'] ??
					Referrer::get(),
				'required_args' => [],
			],
			'referrer_domain' => [
				'label' => __('Referrer Domain', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. google.com', 'shotcowboystyle'),
				'description' => __(
					'Match against the referrer root domain.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['referrer_domain'] ??
					Referrer::get_root_domain(),
				'required_args' => [],
			],
			'traffic_source' => [
				'label' => __('Traffic Source', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select traffic sources...',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against the type of traffic source.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => Referrer::get_traffic_source_options(true),
				'compare_value' => fn( $args ) => $args['traffic_source'] ??
					Referrer::get_traffic_source(),
				'required_args' => [],
			],
			'search_engine' => [
				'label' => __('Search Engine', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select search engines...',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against the search engine the visitor came from.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => Referrer::get_search_engine_options(true),
				'compare_value' => fn( $args ) => $args['search_engine'] ??
					Referrer::get_search_engine(),
				'required_args' => [],
			],
			'social_platform' => [
				'label' => __('Social Platform', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select social platforms...',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against the social media platform the visitor came from.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => Referrer::get_social_platform_options(
					true,
				),
				'compare_value' => fn( $args ) => $args['social_platform'] ??
					Referrer::get_social_platform(),
				'required_args' => [],
			],
			'search_terms' => [
				'label' => __('Search Terms', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __(
					'e.g. wordpress plugins',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against the search terms used to find your site.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['search_terms'] ??
					Referrer::get_search_terms(),
				'required_args' => [],
			],
			'has_referrer' => [
				'label' => __('Referrer Present', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if the visitor has any referrer (not direct traffic).',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['has_referrer'] ??
					Referrer::is_valid(),
				'required_args' => [],
			],
			'is_external_referrer' => [
				'label' => __('External Referrer', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if the visitor came from an external website.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['is_external_referrer'] ??
					Referrer::is_external(),
				'required_args' => [],
			],

			// UTM
			'utm_parameter' => [
				'label' => __('UTM Parameter', 'shotcowboystyle'),
				'group' => __('Request', 'shotcowboystyle'),
				'type' => 'text_unit',
				'placeholder' => __(
					'e.g. newsletter, google, spring_sale',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against a UTM parameter value.',
					'shotcowboystyle',
				),
				'units' => fn() => Referrer::get_utm_parameter_options(true),
				'compare_value' => fn(
					$args,
				) => RequestHelper::get_utm_parameter($args),
				'required_args' => [],
			],
		];
	}
}
