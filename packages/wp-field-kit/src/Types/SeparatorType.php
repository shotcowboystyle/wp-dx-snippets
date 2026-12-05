<?php
/**
 * Separator Field Type
 *
 * @package Shotcowboystyle\FieldKit
 */

declare( strict_types=1 );

namespace Shotcowboystyle\FieldKit\Types;

use Shotcowboystyle\FieldKit\Attributes;
use Shotcowboystyle\FieldKit\Field;

/**
 * A horizontal rule between groups of fields.
 *
 * Decorative, so it is hidden from assistive technology: announcing
 * "separator" between every group is noise, and the grouping is already
 * carried by headings and fieldsets.
 */
final class SeparatorType extends AbstractLayoutType {

	/**
	 * Render the rule.
	 *
	 * @param Field      $field      The field.
	 * @param Attributes $attributes Prepared attributes.
	 *
	 * @return string
	 */
	public function render( Field $field, Attributes $attributes ): string {
		return '<hr class="field-kit__separator" aria-hidden="true" />';
	}
}
