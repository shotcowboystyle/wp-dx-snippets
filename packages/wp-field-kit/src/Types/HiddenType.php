<?php
/**
 * Hidden Field Type
 *
 * @package Shotcowboystyle\FieldKit
 */

declare( strict_types=1 );

namespace Shotcowboystyle\FieldKit\Types;

use Shotcowboystyle\FieldKit\Field;

/**
 * A hidden input.
 */
final class HiddenType extends AbstractInputType {

	/**
	 * The HTML input type.
	 *
	 * @return string
	 */
	protected function input_type(): string {
		return 'hidden';
	}

	/**
	 * Coerce a submitted value.
	 *
	 * @param mixed $value Raw submitted value.
	 * @param Field $field The field.
	 *
	 * @return mixed
	 */
	public function sanitize( mixed $value, Field $field ): mixed {
		return sanitize_text_field( $this->scalar( $value ) );
	}

	/**
	 * Does not fit an inline row.
	 *
	 * Nothing to edit, and a hidden input in a bulk edit would write the same value to every selected object.
	 *
	 * @return bool
	 */
	public function supports_inline(): bool {
		return false;
	}
}
