# WordPress Webhooks

Send webhooks that receivers can verify, and retry the ones worth retrying.

## What it does

A webhook that anyone can forge is not a webhook. The signature has to cover a
timestamp as well as the body, or an attacker can capture one request and
replay it forever.

This uses Stripe's scheme, so receivers already know how to check it and can
often reuse code they have. It signs `timestamp.payload`, sends both in the
header, and rejects anything outside a tolerance window on the way back in.

The other half is delivery. Not every failure is worth retrying — a 404 or a
422 will fail identically next time — so the retry policy distinguishes them
and backs off on the ones that might recover.

## Features

- Stripe-compatible signatures, so receivers can verify with familiar code
- Timestamp inside the signed payload, so a captured request cannot be replayed
- Constant-time comparison, so signatures cannot be brute-forced by timing
- Supports several active secrets at once, for zero-downtime key rotation
- Retries only what might succeed — no retry on a 4xx that will never change
- Exponential backoff that honours a `Retry-After` header when one is sent
- Explains why verification failed, without leaking that to the sender

## Installation

```bash
composer require shotcowboystyle/wp-webhooks
```

## Quick start

```php
use Shotcowboystyle\Webhooks\RetryPolicy;
use Shotcowboystyle\Webhooks\Signature;

// Sending.
$payload   = wp_json_encode( [ 'event' => 'order.completed', 'id' => 1001 ] );
$signature = Signature::sign( $payload, $endpoint_secret );

wp_remote_post( $endpoint_url, [
    'headers' => [ 'Webhook-Signature' => $signature ],
    'body'    => $payload,
] );

// Receiving.
$result = Signature::verify( $raw_body, $header, $secret );

if ( ! $result->valid ) {
    status_header( 400 );
    exit;
}

// Failed delivery: worth another go?
if ( RetryPolicy::should_retry( $status, $attempt ) ) {
    $seconds = RetryPolicy::delay( $attempt );
}
```

## Requirements

- PHP 8.3 or later
- WordPress 7.1 or later

## License

GPL-2.0-or-later
