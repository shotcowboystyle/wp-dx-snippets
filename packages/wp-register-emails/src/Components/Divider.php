<?php
/**
 * Divider Component
 *
 * @package     Shotcowboystyle\RegisterEmails
 * @copyright   Copyright (c) 2025, Shotcowboystyle Limited
 * @license     GPL2+
 * @version     1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\RegisterEmails\Components;

use Shotcowboystyle\RegisterEmails\Abstracts\Component;

/**
 * Divider Component
 *
 * Simple horizontal rule for content separation.
 *
 * @since 1.0.0
 */
class Divider extends Component {

	/**
	 * Render divider component
	 *
	 * @param array $args Not used, kept for consistency
	 *
	 * @return string Divider HTML
	 * @since 1.0.0
	 */
	public static function render( array $args = [] ): string {
		return '<hr class="component component-divider" style="border: 0; border-top: 1px solid #e5e7eb; margin: 32px 0;">';
	}


	/**
	 * What a tag's callback is understood to be giving when it returns a
	 * string rather than an array.
	 *
	 * Declared here rather than in a table somewhere else: this class is the
	 * only thing that knows, and a table of twenty-one of these is twenty-one
	 * chances to add a component and forget one of them.
	 *
	 * @return string
	 */
	public static function primary_key(): string {
		return 'style';
	}
}
