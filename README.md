# Authensure PHP SDK

[![Packagist Version](https://img.shields.io/packagist/v/authensure/authensure-php.svg)](https://packagist.org/packages/authensure/authensure-php)
[![PHP Version](https://img.shields.io/badge/php-%3E%3D%208.1-8892BF.svg)](https://www.php.net/)
[![License: MIT](https://img.shields.io/badge/License-MIT-yellow.svg)](https://opensource.org/licenses/MIT)

Official PHP SDK for [Authensure](https://authensure.app) - the electronic signature and document authentication platform.

## Features

- **Full API Coverage** - Access all Authensure API endpoints
- **PHP 8.1+** - Modern PHP with strict typing
- **Automatic Retries** - Built-in exponential backoff for transient errors
- **Rate Limit Handling** - Automatic rate limit detection and backoff
- **Webhook Verification** - Easy webhook signature verification
- **File Uploads** - Simplified document upload handling with Guzzle
- **PSR Compliant** - Built on PSR-7 HTTP message interfaces

## Installation

```bash
composer require authensure/authensure-php
```

## Quick Start

```php
<?php

require_once 'vendor/autoload.php';

use Authensure\Client;

$client = Client::withApiKey('your_api_key');

// Create an envelope
$envelope = $client->envelopes->create([
    'name' => 'Contract Agreement',
    'message' => 'Please review and sign this document',
]);

echo "Created envelope: " . $envelope['id'];
```

## Configuration

### Global Configuration

```php
use Authensure\Authensure;

Authensure::configure()
    ->setApiKey('your_api_key')
    ->setBaseUrl('https://api.authensure.app/api')
    ->setTimeout(30)
    ->setDebug(false);

$client = Authensure::client();
```

### Per-Client Configuration

```php
use Authensure\Client;
use Authensure\Configuration;

$config = new Configuration();
$config->setApiKey('your_api_key')
       ->setTimeout(30)
       ->setRetryAttempts(3);

$client = new Client($config);
```

## API Reference

### Envelopes

```php
// List envelopes
$envelopes = $client->envelopes->list(['status' => 'DRAFT']);

// Get an envelope
$envelope = $client->envelopes->get('envelope_id');

// Create an envelope
$envelope = $client->envelopes->create([
    'name' => 'My Contract',
    'message' => 'Please sign',
]);

// Add a recipient
$recipient = $client->envelopes->addRecipient('envelope_id', [
    'email' => 'signer@example.com',
    'name' => 'John Doe',
    'role' => 'signer',
]);

// Send for signing
$envelope = $client->envelopes->send('envelope_id');

// Void an envelope
$envelope = $client->envelopes->void('envelope_id', 'Contract cancelled');
```

### Documents

```php
// Upload a document
$document = $client->documents->upload(
    'envelope_id',
    file_get_contents('contract.pdf'),
    'contract.pdf'
);

// Download a document
$content = $client->documents->download('document_id');
file_put_contents('signed_contract.pdf', $content);
```

### Templates

```php
// Use a template
$envelope = $client->templates->use('template_id', [
    'name' => 'New Contract',
    'recipients' => [
        ['roleId' => 'role_1', 'email' => 'signer@example.com', 'name' => 'John Doe'],
    ],
]);
```

### Webhooks

```php
// Create a webhook
$webhook = $client->webhooks->create([
    'url' => 'https://your-app.com/webhooks/authensure',
    'events' => ['envelope.signed', 'envelope.completed'],
]);

// Verify webhook signature
use Authensure\Resources\Webhooks;

$isValid = Webhooks::verifySignature($payload, $signature, 'your_webhook_secret');

// Construct verified event
$event = Webhooks::constructEvent($payload, $signature, 'your_webhook_secret');
echo "Event type: " . $event['event'];
```

## Error Handling

```php
use Authensure\Exceptions\AuthensureException;
use Authensure\Exceptions\NotFoundException;
use Authensure\Exceptions\AuthenticationException;
use Authensure\Exceptions\RateLimitException;
use Authensure\Exceptions\ValidationException;

try {
    $envelope = $client->envelopes->get('invalid_id');
} catch (NotFoundException $e) {
    echo "Envelope not found";
} catch (AuthenticationException $e) {
    echo "Invalid API key";
} catch (RateLimitException $e) {
    echo "Rate limited, retry after: " . $e->getRetryAfter() . " seconds";
} catch (ValidationException $e) {
    echo "Validation errors: " . print_r($e->getValidationErrors(), true);
} catch (AuthensureException $e) {
    echo "API error: " . $e->getMessage() . " (code: " . $e->getErrorCode() . ")";
}
```

## Laravel Integration

Add to your `config/services.php`:

```php
'authensure' => [
    'api_key' => env('AUTHENSURE_API_KEY'),
],
```

Create a service provider or use in your controller:

```php
use Authensure\Client;

class EnvelopeController extends Controller
{
    private Client $authensure;

    public function __construct()
    {
        $this->authensure = Client::withApiKey(config('services.authensure.api_key'));
    }

    public function store(Request $request)
    {
        $envelope = $this->authensure->envelopes->create([
            'name' => $request->name,
            'message' => $request->message,
        ]);

        return response()->json($envelope);
    }
}
```

## Development

```bash
# Install dependencies
composer install

# Run tests
composer test

# Run static analysis
composer phpstan

# Check code style
composer cs-check
```

## Resources

- [Documentation](https://authensure.app/docs/sdk/php)
- [API Reference](https://authensure.app/dashboard/developers)
- [GitHub Repository](https://github.com/Authensure/authensure-php)
- [Packagist](https://packagist.org/packages/authensure/authensure-php)
- [Report Issues](https://github.com/Authensure/authensure-php/issues)

## License

This package is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
