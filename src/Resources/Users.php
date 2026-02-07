<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Users extends BaseResource
{
    public function getProfile(): array
    {
        return $this->http->get('/users/me');
    }

    public function updateProfile(array $data): array
    {
        return $this->http->patch('/users/me', $data);
    }

    public function changePassword(string $currentPassword, string $newPassword): array
    {
        return $this->http->post('/users/me/password', [
            'currentPassword' => $currentPassword,
            'newPassword' => $newPassword,
        ]);
    }

    public function uploadAvatar(string $imageContent, string $filename): array
    {
        return $this->http->upload('/users/me/avatar', $imageContent, $filename);
    }

    public function deleteAvatar(): array
    {
        return $this->http->delete('/users/me/avatar');
    }

    public function getPreferences(): array
    {
        return $this->http->get('/users/me/preferences');
    }

    public function updatePreferences(array $preferences): array
    {
        return $this->http->patch('/users/me/preferences', $preferences);
    }

    public function getNotificationSettings(): array
    {
        return $this->http->get('/users/me/notifications');
    }

    public function updateNotificationSettings(array $settings): array
    {
        return $this->http->patch('/users/me/notifications', $settings);
    }

    public function getSessions(): array
    {
        $response = $this->http->get('/users/me/sessions');
        return $response['sessions'] ?? $response;
    }

    public function revokeSession(string $sessionId): array
    {
        return $this->http->delete("/users/me/sessions/{$sessionId}");
    }

    public function revokeAllSessions(): array
    {
        return $this->http->delete('/users/me/sessions');
    }

    public function enableMfa(string $type = 'totp'): array
    {
        return $this->http->post('/users/me/mfa/enable', [
            'type' => $type,
        ]);
    }

    public function verifyMfa(string $code): array
    {
        return $this->http->post('/users/me/mfa/verify', [
            'code' => $code,
        ]);
    }

    public function disableMfa(string $code): array
    {
        return $this->http->post('/users/me/mfa/disable', [
            'code' => $code,
        ]);
    }
}
