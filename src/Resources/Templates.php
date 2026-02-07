<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Templates extends BaseResource
{
    public function list(array $params = []): array
    {
        $response = $this->http->get('/templates', $params);
        return $response['templates'] ?? $response;
    }

    public function get(string $templateId): array
    {
        return $this->http->get("/templates/{$templateId}");
    }

    public function create(array $data): array
    {
        return $this->http->post('/templates', $data);
    }

    public function update(string $templateId, array $data): array
    {
        return $this->http->patch("/templates/{$templateId}", $data);
    }

    public function delete(string $templateId): array
    {
        return $this->http->delete("/templates/{$templateId}");
    }

    public function addRole(string $templateId, array $role): array
    {
        return $this->http->post("/templates/{$templateId}/roles", $role);
    }

    public function updateRole(string $templateId, string $roleId, array $data): array
    {
        return $this->http->patch("/templates/{$templateId}/roles/{$roleId}", $data);
    }

    public function deleteRole(string $templateId, string $roleId): array
    {
        return $this->http->delete("/templates/{$templateId}/roles/{$roleId}");
    }

    public function addDocument(string $templateId, string $fileContent, string $filename, array $data = []): array
    {
        return $this->http->upload("/templates/{$templateId}/documents", $fileContent, $filename, $data);
    }

    public function use(string $templateId, array $data): array
    {
        return $this->http->post("/templates/{$templateId}/use", $data);
    }

    public function duplicate(string $templateId, ?string $name = null): array
    {
        $data = $name !== null ? ['name' => $name] : [];
        return $this->http->post("/templates/{$templateId}/duplicate", $data);
    }

    public function share(string $templateId, array $userIds): array
    {
        return $this->http->post("/templates/{$templateId}/share", [
            'userIds' => $userIds,
        ]);
    }

    public function unshare(string $templateId, array $userIds): array
    {
        return $this->http->post("/templates/{$templateId}/unshare", [
            'userIds' => $userIds,
        ]);
    }
}
