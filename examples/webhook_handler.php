<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Authensure\Resources\Webhooks;
use Authensure\Exceptions\AuthensureException;

$webhookSecret = getenv('AUTHENSURE_WEBHOOK_SECRET') ?: '';

$payload = file_get_contents('php://input');
$signature = $_SERVER['HTTP_X_AUTHENSURE_SIGNATURE'] ?? '';

header('Content-Type: application/json');

try {
    $event = Webhooks::constructEvent($payload, $signature, $webhookSecret);
} catch (AuthensureException $e) {
    error_log("Webhook signature verification failed: {$e->getMessage()}");
    http_response_code(401);
    echo json_encode(['error' => 'Invalid signature']);
    exit;
}

error_log("Received webhook event: {$event['event']}");
error_log("Timestamp: " . ($event['timestamp'] ?? 'N/A'));

switch ($event['event']) {
    case 'envelope.created':
        error_log("Envelope created: {$event['data']['envelopeId']}");
        break;

    case 'envelope.sent':
        error_log("Envelope sent: {$event['data']['envelopeId']}");
        break;

    case 'envelope.viewed':
        error_log("Envelope viewed by: {$event['data']['recipientEmail']}");
        break;

    case 'envelope.signed':
        error_log("Envelope signed by: {$event['data']['recipientName']}");
        break;

    case 'envelope.completed':
        error_log("Envelope completed: {$event['data']['envelopeId']}");
        break;

    case 'envelope.declined':
        error_log("Envelope declined by: {$event['data']['recipientEmail']}");
        error_log("Reason: {$event['data']['declineReason']}");
        break;

    case 'envelope.voided':
        error_log("Envelope voided: {$event['data']['envelopeId']}");
        break;

    default:
        error_log("Unhandled event type: {$event['event']}");
        error_log("Data: " . json_encode($event['data']));
}

echo json_encode(['received' => true]);
