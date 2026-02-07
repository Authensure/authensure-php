<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Teams extends BaseResource
{
    public function getMembers(array $params = []): array
    {
        $response = $this->http->get('/teams/members', $params);
        return $response['members'] ?? $response;
    }

    public function getMember(string $memberId): array
    {
        return $this->http->get("/teams/members/{$memberId}");
    }

    public function updateMember(string $memberId, array $data): array
    {
        return $this->http->patch("/teams/members/{$memberId}", $data);
    }

    public function removeMember(string $memberId): array
    {
        return $this->http->delete("/teams/members/{$memberId}");
    }

    public function getInvitations(array $params = []): array
    {
        $response = $this->http->get('/teams/invitations', $params);
        return $response['invitations'] ?? $response;
    }

    public function invite(array $data): array
    {
        return $this->http->post('/teams/invitations', $data);
    }

    public function cancelInvitation(string $invitationId): array
    {
        return $this->http->delete("/teams/invitations/{$invitationId}");
    }

    public function resendInvitation(string $invitationId): array
    {
        return $this->http->post("/teams/invitations/{$invitationId}/resend");
    }

    public function getRoles(): array
    {
        $response = $this->http->get('/teams/roles');
        return $response['roles'] ?? $response;
    }

    public function getRole(string $roleId): array
    {
        return $this->http->get("/teams/roles/{$roleId}");
    }

    public function createRole(array $data): array
    {
        return $this->http->post('/teams/roles', $data);
    }

    public function updateRole(string $roleId, array $data): array
    {
        return $this->http->patch("/teams/roles/{$roleId}", $data);
    }

    public function deleteRole(string $roleId): array
    {
        return $this->http->delete("/teams/roles/{$roleId}");
    }
}
