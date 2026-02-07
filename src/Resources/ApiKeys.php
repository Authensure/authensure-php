<?php

declare(strict_types=1);

namespace Authensure\Resources;

class ApiKeys extends BaseResource
{
    public function list(array $params = []): array
    {
        $response = $this->http->get('/api-keys', $params);
        return $response['apiKeys'] ?? $response;
    }

    public function get(string $apiKeyId): array
    {
        return $this->http->get("/api-keys/{$apiKeyId}");
    }

    public function create(array $data): array
    {
        return $this->http->post('/api-keys', $data);
    }

    public function update(string $apiKeyId, array $data): array
    {
        return $this->http->patch("/api-keys/{$apiKeyId}", $data);
    }

    public function delete(string $apiKeyId): array
    {
        return $this->http->delete("/api-keys/{$apiKeyId}");
    }

    public function regenerate(string $apiKeyId): array
    {
        return $this->http->post("/api-keys/{$apiKeyId}/regenerate");
    }

    public function getStats(string $apiKeyId, array $params = []): array
    {
        return $this->http->get("/api-keys/{$apiKeyId}/stats", $params);
    }
}
