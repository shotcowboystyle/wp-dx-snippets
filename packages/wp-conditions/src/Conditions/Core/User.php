<?php
/**
 * User Built-in Conditions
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
use Shotcowboystyle\Conditions\Helpers\User as UserHelper;
use Shotcowboystyle\Conditions\Options\WordPress;
use Shotcowboystyle\Conditions\Options\Periods;
use Shotcowboystyle\Conditions\Operators;

/**
 * Class User
 *
 * Provides user related conditions.
 */
class User {

	/**
	 * Get all user conditions.
	 *
	 * @return array<string, array>
	 */
	public static function get_all(): array {
		return [
			// Identity
			'is_logged_in' => [
				'label' => __('Logged In', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Check if the user is logged in.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => $args['is_logged_in'] ??
					is_user_logged_in(),
				'required_args' => [],
			],
			'user_id' => [
				'label' => __('Specific User', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'user',
				'multiple' => true,
				'placeholder' => __('Search users...', 'shotcowboystyle'),
				'description' => __(
					'Match against specific user(s).',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_id($args),
				'required_args' => [],
			],
			'user_role' => [
				'label' => __('Role', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __('Select roles...', 'shotcowboystyle'),
				'description' => __(
					'Match against the user\'s role(s).',
					'shotcowboystyle',
				),
				'operators' => Operators::collection_any_none(),
				'options' => fn() => WordPress::get_roles(),
				'compare_value' => fn( $args ) => UserHelper::get_roles($args),
				'required_args' => [],
			],
			'has_capability' => [
				'label' => __('Has Capability', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'select',
				'multiple' => true,
				'placeholder' => __(
					'Select capabilities...',
					'shotcowboystyle',
				),
				'description' => __(
					'Check if the user has specific capabilities.',
					'shotcowboystyle',
				),
				'operators' => Operators::collection(),
				'options' => fn() => WordPress::get_capabilities(),
				'compare_value' => fn( $args ) => UserHelper::get_capabilities(
					$args,
				),
				'required_args' => [],
			],

			// Profile
			'user_email' => [
				'label' => __('Email', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'email',
				'placeholder' => __(
					'e.g. john@test.com, @gmail.com, .edu',
					'shotcowboystyle',
				),
				'description' => __(
					'Match against email patterns. Supports: full email, @domain, .tld, or domain.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_email($args),
				'required_args' => [],
			],
			'user_username' => [
				'label' => __('Username', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. johndoe', 'shotcowboystyle'),
				'description' => __(
					'Match against the user\'s login username.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_username($args),
				'required_args' => [],
			],
			'user_display_name' => [
				'label' => __('Display Name', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. John Doe', 'shotcowboystyle'),
				'description' => __(
					'Match against the user\'s display name.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_display_name(
					$args,
				),
				'required_args' => [],
			],

			'user_first_name' => [
				'label' => __('First Name', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. John', 'shotcowboystyle'),
				'description' => __(
					'Match against the first name on the user\'s profile.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_first_name(
					$args,
				),
				'required_args' => [],
			],
			'user_last_name' => [
				'label' => __('Last Name', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. Doe', 'shotcowboystyle'),
				'description' => __(
					'Match against the last name on the user\'s profile.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_last_name(
					$args,
				),
				'required_args' => [],
			],
			'user_nicename' => [
				'label' => __('Nicename (Slug)', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. john-doe', 'shotcowboystyle'),
				'description' => __(
					'The URL-safe slug WordPress derives from the username. Distinct from the login, which is what the Username condition matches.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_nicename($args),
				'required_args' => [],
			],
			'user_website' => [
				'label' => __('Website', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. example.com', 'shotcowboystyle'),
				'description' => __(
					'The website URL on the user\'s profile. Spam registrations fill this in far more often than real ones leave it blank.',
					'shotcowboystyle',
				),
				'operators' => Operators::text_advanced(),
				'compare_value' => fn( $args ) => UserHelper::get_website($args),
				'required_args' => [],
			],
			'user_locale' => [
				'label' => __('Locale', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('e.g. en_GB', 'shotcowboystyle'),
				'description' => __(
					'The user\'s admin language, falling back to the site locale when they have not chosen one.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_locale($args),
				'required_args' => [],
			],
			'is_super_admin' => [
				'label' => __('Super Admin', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'boolean',
				'description' => __(
					'Whether the user is a network super admin. Always false on a single site — use the Role condition there.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::is_super_admin(
					$args,
				),
				'required_args' => [],
			],

			// Dates
			'user_date_registered' => [
				'label' => __('Date Registered', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'date',
				'description' => __(
					'Match against the user registration date.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_date_registered(
					$args,
				),
				'required_args' => [],
			],
			'user_registered' => [
				'label' => __('Account Age', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'number_unit',
				'placeholder' => __('e.g. 30', 'shotcowboystyle'),
				'description' => __(
					'How long the user has been registered.',
					'shotcowboystyle',
				),
				'min' => 0,
				'units' => Periods::get_age_units(),
				'compare_value' => fn( $args ) => UserHelper::get_age($args),
				'required_args' => [],
			],

			// Activity
			'user_post_count' => [
				'label' => __('Post Count', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 10', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The number of posts authored by the user.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_post_count(
					$args,
				),
				'required_args' => [],
			],
			'user_comment_count' => [
				'label' => __('Comment Count', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'number',
				'placeholder' => __('e.g. 25', 'shotcowboystyle'),
				'min' => 0,
				'step' => 1,
				'description' => __(
					'The number of approved comments by the user.',
					'shotcowboystyle',
				),
				'compare_value' => fn( $args ) => UserHelper::get_comment_count(
					$args,
				),
				'required_args' => [],
			],

			// Meta
			'user_meta_text' => [
				'label' => __('User Meta (Text)', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'placeholder' => __('meta_key:value', 'shotcowboystyle'),
				'description' => __(
					'Format: meta_key:value_to_match',
					'shotcowboystyle',
				),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'compare_value' => fn(
					$args,
					$user_value,
				) => UserHelper::get_meta_text($args, $user_value),
				'required_args' => [],
			],
			'user_meta_number' => [
				'label' => __('User Meta (Number)', 'shotcowboystyle'),
				'group' => __('User', 'shotcowboystyle'),
				'type' => 'text',
				'compare_as' => 'number',
				'operators' => Operators::numeric(),
				'placeholder' => __('meta_key:value', 'shotcowboystyle'),
				'description' => __(
					'Match against a numeric user meta field. Format: meta_key:value',
					'shotcowboystyle',
				),
				'user_value' => fn( $value ) => Parse::meta( (string) $value)['value'],
				'compare_value' => fn(
					$args,
					$user_value,
				) => UserHelper::get_meta_number($args, $user_value),
				'required_args' => [],
			],
		];
	}
}
