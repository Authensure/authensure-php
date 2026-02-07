<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Signatures extends BaseResource
{
    public function list(): array
    {
        $response = $this->http->get('/signatures');
        return $response['signatures'] ?? $response;
    }

    public function get(string $signatureId): array
    {
        return $this->http->get("/signatures/{$signatureId}");
    }

    public function create(array $data): array
    {
        return $this->http->post('/signatures', $data);
    }

    public function upload(string $imageContent, string $filename, array $data = []): array
    {
        return $this->http->upload('/signatures', $imageContent, $filename, $data);
    }

    public function update(string $signatureId, array $data): array
    {
        return $this->http->patch("/signatures/{$signatureId}", $data);
    }

    public function delete(string $signatureId): array
    {
        return $this->http->delete("/signatures/{$signatureId}");
    }

    public function setDefault(string $signatureId): array
    {
        return $this->http->post("/signatures/{$signatureId}/default");
    }

    public function getDefault(): array
    {
        return $this->http->get('/signatures/default');
    }
}
