<?php
/**
 * S3 API Client
 *
 * Core implementation of AWS Signature Version 4 for S3-compatible storage.
 *
 * @package     Shotcowboystyle\S3
 * @copyright   Copyright (c) 2025, Shotcowboystyle Limited
 * @license     GPL2+
 * @version     1.0.0
 * @author      Curtis Blanton
 */

declare( strict_types=1 );

namespace Shotcowboystyle\S3;

use Shotcowboystyle\S3\Provider;
use Shotcowboystyle\S3\Interfaces\Api as ApiInterface;
use Shotcowboystyle\S3\Traits\Api\Signing;
use Shotcowboystyle\S3\Traits\Api\Buckets;
use Shotcowboystyle\S3\Traits\Api\Bucket;
use Shotcowboystyle\S3\Traits\Api\Files;
use Shotcowboystyle\S3\Traits\Api\File;
use Shotcowboystyle\S3\Traits\Api\PresignedUrls;
use Shotcowboystyle\S3\Traits\Api\Batch;
use Shotcowboystyle\S3\Traits\Api\Headers;
use Shotcowboystyle\S3\Traits\Api\Cors;
use Shotcowboystyle\S3\Traits\Shared\Debug;
use Shotcowboystyle\S3\Traits\Shared\Timeouts;

/**
 * Class Api
 */
class Api implements ApiInterface {
	use Signing;
	use Buckets;
	use Bucket;
	use Files;
	use File;
	use PresignedUrls;
	use Batch;
	use Headers;
	use Debug;
	use Timeouts;
	use Cors;

	/**
	 * Provider instance
	 *
	 * @var Provider
	 */
	private Provider $provider;

	/**
	 * Access key ID
	 *
	 * @var string
	 */
	private string $access_key;

	/**
	 * Secret access key
	 *
	 * @var string
	 */
	private string $secret_key;

	/**
	 * Constructor
	 *
	 * @param Provider $provider   Provider instance
	 * @param string   $access_key Access key ID
	 * @param string   $secret_key Secret access key
	 */
	public function __construct(
		Provider $provider,
		string $access_key,
		string $secret_key
	) {
		$this->provider   = $provider;
		$this->access_key = trim( $access_key );
		$this->secret_key = trim( $secret_key );
	}
}
