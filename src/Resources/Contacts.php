<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Contacts extends BaseResource
{
    public function list(array $params = []): array
    {
        $response = $this->http->get('/contacts', $params);
        return $response['contacts'] ?? $response;
    }

    public function get(string $contactId): array
    {
        return $this->http->get("/contacts/{$contactId}");
    }

    public function create(array $data): array
    {
        return $this->http->post('/contacts', $data);
    }

    public function update(string $contactId, array $data): array
    {
        return $this->http->patch("/contacts/{$contactId}", $data);
    }

    public function delete(string $contactId): array
    {
        return $this->http->delete("/contacts/{$contactId}");
    }

    public function getStats(string $contactId): array
    {
        return $this->http->get("/contacts/{$contactId}/stats");
    }

    public function search(string $query, array $params = []): array
    {
        $params['q'] = $query;
        $response = $this->http->get('/contacts/search', $params);
        return $response['contacts'] ?? $response;
    }

    public function import(array $contacts): array
    {
        return $this->http->post('/contacts/import', [
            'contacts' => $contacts,
        ]);
    }

    public function export(array $params = []): array
    {
        return $this->http->get('/contacts/export', $params);
    }
}
