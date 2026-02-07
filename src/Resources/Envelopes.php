<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Envelopes extends BaseResource
{
    public function list(array $params = []): array
    {
        $response = $this->http->get('/envelopes', $params);
        return $response['envelopes'] ?? $response;
    }

    public function get(string $envelopeId): array
    {
        return $this->http->get("/envelopes/{$envelopeId}");
    }

    public function create(array $data): array
    {
        return $this->http->post('/envelopes', $data);
    }

    public function update(string $envelopeId, array $data): array
    {
        return $this->http->patch("/envelopes/{$envelopeId}", $data);
    }

    public function delete(string $envelopeId): array
    {
        return $this->http->delete("/envelopes/{$envelopeId}");
    }

    public function send(string $envelopeId): array
    {
        return $this->http->post("/envelopes/{$envelopeId}/send");
    }

    public function void(string $envelopeId, string $reason): array
    {
        return $this->http->post("/envelopes/{$envelopeId}/void", [
            'reason' => $reason,
        ]);
    }

    public function getRecipients(string $envelopeId): array
    {
        $response = $this->http->get("/envelopes/{$envelopeId}/recipients");
        return $response['recipients'] ?? $response;
    }

    public function addRecipient(string $envelopeId, array $data): array
    {
        return $this->http->post("/envelopes/{$envelopeId}/recipients", $data);
    }

    public function updateRecipient(string $envelopeId, string $recipientId, array $data): array
    {
        return $this->http->patch("/envelopes/{$envelopeId}/recipients/{$recipientId}", $data);
    }

    public function removeRecipient(string $envelopeId, string $recipientId): array
    {
        return $this->http->delete("/envelopes/{$envelopeId}/recipients/{$recipientId}");
    }

    public function resendToRecipient(string $envelopeId, string $recipientId): array
    {
        return $this->http->post("/envelopes/{$envelopeId}/recipients/{$recipientId}/resend");
    }

    public function getSigningUrl(string $envelopeId, string $recipientId): array
    {
        return $this->http->get("/envelopes/{$envelopeId}/recipients/{$recipientId}/signing-url");
    }

    public function getAuditTrail(string $envelopeId): array
    {
        return $this->http->get("/envelopes/{$envelopeId}/audit-trail");
    }

    public function downloadCombined(string $envelopeId): string
    {
        return $this->http->downloadRaw("/envelopes/{$envelopeId}/download");
    }

    public function downloadCertificate(string $envelopeId): string
    {
        return $this->http->downloadRaw("/envelopes/{$envelopeId}/certificate");
    }

    public function remind(string $envelopeId): array
    {
        return $this->http->post("/envelopes/{$envelopeId}/remind");
    }

    public function correct(string $envelopeId, array $data): array
    {
        return $this->http->post("/envelopes/{$envelopeId}/correct", $data);
    }
}
