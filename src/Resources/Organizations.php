<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Organizations extends BaseResource
{
    public function get(): array
    {
        return $this->http->get('/organizations/current');
    }

    public function update(array $data): array
    {
        return $this->http->patch('/organizations/current', $data);
    }

    public function uploadLogo(string $imageContent, string $filename): array
    {
        return $this->http->upload('/organizations/current/logo', $imageContent, $filename);
    }

    public function deleteLogo(): array
    {
        return $this->http->delete('/organizations/current/logo');
    }

    public function getSettings(): array
    {
        return $this->http->get('/organizations/current/settings');
    }

    public function updateSettings(array $settings): array
    {
        return $this->http->patch('/organizations/current/settings', $settings);
    }

    public function getBranding(): array
    {
        return $this->http->get('/organizations/current/branding');
    }

    public function updateBranding(array $branding): array
    {
        return $this->http->patch('/organizations/current/branding', $branding);
    }

    public function getUsage(array $params = []): array
    {
        return $this->http->get('/organizations/current/usage', $params);
    }

    public function getBilling(): array
    {
        return $this->http->get('/organizations/current/billing');
    }

    public function getInvoices(array $params = []): array
    {
        $response = $this->http->get('/organizations/current/invoices', $params);
        return $response['invoices'] ?? $response;
    }
}
