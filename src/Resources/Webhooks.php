<?php

declare(strict_types=1);

namespace Authensure\Resources;

use Authensure\Exceptions\AuthensureException;

class Webhooks extends BaseResource
{
    public function list(array $params = []): array
    {
        $response = $this->http->get('/webhooks', $params);
        return $response['webhooks'] ?? $response;
    }

    public function get(string $webhookId): array
    {
        return $this->http->get("/webhooks/{$webhookId}");
    }

    public function create(array $data): array
    {
        return $this->http->post('/webhooks', $data);
    }

    public function update(string $webhookId, array $data): array
    {
        return $this->http->patch("/webhooks/{$webhookId}", $data);
    }

    public function delete(string $webhookId): array
    {
        return $this->http->delete("/webhooks/{$webhookId}");
    }

    public function test(string $webhookId): array
    {
        return $this->http->post("/webhooks/{$webhookId}/test");
    }

    public function getDeliveries(string $webhookId, array $params = []): array
    {
        $response = $this->http->get("/webhooks/{$webhookId}/deliveries", $params);
        return $response['deliveries'] ?? $response;
    }

    public function retryDelivery(string $webhookId, string $deliveryId): array
    {
        return $this->http->post("/webhooks/{$webhookId}/deliveries/{$deliveryId}/retry");
    }

    public function enable(string $webhookId): array
    {
        return $this->http->post("/webhooks/{$webhookId}/enable");
    }

    public function disable(string $webhookId): array
    {
        return $this->http->post("/webhooks/{$webhookId}/disable");
    }

    public static function verifySignature(string $payload, string $signature, string $secret): bool
    {
        $sig = str_starts_with($signature, 'sha256=') 
            ? substr($signature, 7) 
            : $signature;
        
        $expected = hash_hmac('sha256', $payload, $secret);
        return hash_equals($expected, $sig);
    }

    public static function constructEvent(string $payload, string $signature, string $secret): array
    {
        if (!self::verifySignature($payload, $signature, $secret)) {
            throw new AuthensureException('Invalid webhook signature');
        }

        $event = json_decode($payload, true);
        
        if ($event === null) {
            throw new AuthensureException('Invalid webhook payload');
        }

        return $event;
    }
}
