<?php
/**
 * Page Relational Type
 *
 * @package Shotcowboystyle\FieldKit
 */

declare( strict_types=1 );

namespace Shotcowboystyle\FieldKit\Types;

use Shotcowboystyle\FieldKit\Field;

/**
 * A searchable page reference — a post reference fixed to the page type.
 */
final class PageType extends PostType {

	/**
	 * Always pages.
	 *
	 * @param Field $field The field.
	 *
	 * @return array<string, scalar>
	 */
	protected function search_args( Field $field ): array {
		return [ 'post_type' => 'page' ];
	}
}
