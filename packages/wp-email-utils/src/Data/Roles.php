<?php
/**
 * Role-Based Email Data
 *
 * Constants for role-based email prefixes and related patterns.
 *
 * @package     Shotcowboystyle\EmailUtils
 * @subpackage  Data
 * @copyright   Copyright (c) 2025, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Shotcowboystyle
 */

declare( strict_types=1 );

namespace Shotcowboystyle\EmailUtils\Data;

/**
 * Class Roles
 *
 * Role-based email constants.
 */
final class Roles {

	/**
	 * Role-based email prefixes.
	 */
	public const PREFIXES = [
		'admin',
		'administrator',
		'info',
		'support',
		'sales',
		'contact',
		'hello',
		'help',
		'marketing',
		'noreply',
		'no-reply',
		'postmaster',
		'webmaster',
		'abuse',
		'billing',
	];
}
