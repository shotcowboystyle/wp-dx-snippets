<?php
/**
 * ProxyCheck.io Disposable Email Response Class
 *
 * @package     Shotcowboystyle\ProxyCheck
 * @copyright   Copyright (c) 2024, Shotcowboystyle Limited
 * @license     GPL2+
 * @version     1.0.0
 * @author      Curtis Blanton
 */

declare(strict_types=1);

namespace Shotcowboystyle\ProxyCheck\Response\Client;

/**
 * Class DisposableEmailResponse
 *
 * Handles response data from the ProxyCheck.io API for disposable email checks.
 */
class DisposableEmail extends Base {

	/**
	 * Get the email address that was checked
	 *
	 * @return string|null
	 */
	public function get_email(): ?string {
		return $this->identifier ?? null;
	}

	/**
	 * Check if the email is from a disposable service
	 *
	 * @return bool
	 */
	public function is_disposable(): bool {
		return ( $this->data[ $this->identifier ]['disposable'] ?? null ) === 'yes';
	}
}
