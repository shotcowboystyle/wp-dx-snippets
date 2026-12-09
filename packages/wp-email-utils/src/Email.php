<?php
/**
 * Email Value Object
 *
 * An immutable value object for working with email addresses. Provides both
 * static convenience methods for quick operations and object methods for
 * comprehensive email analysis.
 *
 * @package     Shotcowboystyle\EmailUtils
 * @copyright   Copyright (c) 2025, Shotcowboystyle Limited
 * @license     GPL-2.0-or-later
 * @since       1.0.0
 * @author      Shotcowboystyle
 */

declare( strict_types=1 );

namespace Shotcowboystyle\EmailUtils;

use Shotcowboystyle\EmailUtils\Traits\Comparison;
use Shotcowboystyle\EmailUtils\Traits\Core;
use Shotcowboystyle\EmailUtils\Traits\Detection;
use Shotcowboystyle\EmailUtils\Traits\Matching;
use Shotcowboystyle\EmailUtils\Traits\Sanitize;
use Shotcowboystyle\EmailUtils\Traits\Transformation;
use Shotcowboystyle\EmailUtils\Traits\Utilities;
use JsonSerializable;
use Stringable;

/**
 * Class Email
 *
 * Immutable value object representing an email address with comprehensive
 * validation, analysis, and transformation capabilities.
 *
 * @phpstan-consistent-constructor
 */
class Email implements JsonSerializable, Stringable {

	/**
	 * The standard anonymized email placeholder.
	 */
	public const ANONYMIZED_PLACEHOLDER = 'deleted@site.invalid';

	use Core;
	use Detection;
	use Transformation;
	use Comparison;
	use Matching;
	use Sanitize;
	use Utilities;

	/**
	 * String representation.
	 *
	 * @return string The normalized email.
	 */
	public function __toString(): string {
		return $this->normalized;
	}

	/**
	 * JSON serialization.
	 *
	 * @return array Data for JSON encoding.
	 */
	public function jsonSerialize(): array {
		return $this->to_array();
	}
}
