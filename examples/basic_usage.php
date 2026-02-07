<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Authensure\Client;
use Authensure\Exceptions\AuthensureException;
use Authensure\Exceptions\NotFoundException;

$apiKey = getenv('AUTHENSURE_API_KEY');
if (!$apiKey) {
    echo "Error: AUTHENSURE_API_KEY environment variable not set\n";
    echo "Set it with: export AUTHENSURE_API_KEY='your_api_key_here'\n";
    exit(1);
}

$client = Client::withApiKey($apiKey);

echo "=== Authensure PHP SDK Basic Usage ===\n\n";

try {
    echo "Creating envelope...\n";
    $envelope = $client->envelopes->create([
        'name' => 'Contract Agreement',
        'message' => 'Please review and sign this contract at your earliest convenience.',
    ]);
    echo "Created envelope: {$envelope['id']}\n";
    echo "  Name: {$envelope['name']}\n";
    echo "  Status: {$envelope['status']}\n";

    echo "\nAdding recipient...\n";
    $recipient = $client->envelopes->addRecipient($envelope['id'], [
        'email' => 'signer@example.com',
        'name' => 'John Doe',
        'role' => 'signer',
    ]);
    echo "Added recipient: {$recipient['id']}\n";
    echo "  Email: {$recipient['email']}\n";
    echo "  Name: {$recipient['name']}\n";

    echo "\nFetching envelope details...\n";
    $envelope = $client->envelopes->get($envelope['id']);
    $recipientCount = count($envelope['recipients'] ?? []);
    echo "Envelope has {$recipientCount} recipient(s)\n";

    echo "\nListing all envelopes...\n";
    $envelopes = $client->envelopes->list();
    $count = count($envelopes);
    echo "Found {$count} envelope(s)\n";

    echo "\nCleaning up...\n";
    $client->envelopes->delete($envelope['id']);
    echo "Deleted test envelope\n";

} catch (NotFoundException $e) {
    echo "Resource not found: {$e->getMessage()}\n";
} catch (AuthensureException $e) {
    echo "API error: {$e->getMessage()}\n";
    if ($e->getErrorCode()) {
        echo "Error code: {$e->getErrorCode()}\n";
    }
}

echo "\n=== Example Complete ===\n";
