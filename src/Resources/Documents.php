<?php

declare(strict_types=1);

namespace Authensure\Resources;

class Documents extends BaseResource
{
    public function upload(string $envelopeId, string $fileContent, string $filename, array $data = []): array
    {
        return $this->http->upload("/envelopes/{$envelopeId}/documents", $fileContent, $filename, $data);
    }

    public function get(string $documentId): array
    {
        return $this->http->get("/documents/{$documentId}");
    }

    public function download(string $documentId): string
    {
        return $this->http->downloadRaw("/documents/{$documentId}/download");
    }

    public function delete(string $envelopeId, string $documentId): array
    {
        return $this->http->delete("/envelopes/{$envelopeId}/documents/{$documentId}");
    }

    public function getSignedUrl(string $documentId): array
    {
        return $this->http->get("/documents/{$documentId}/signed-url");
    }

    public function getFields(string $documentId): array
    {
        $response = $this->http->get("/documents/{$documentId}/fields");
        return $response['fields'] ?? $response;
    }

    public function addField(string $documentId, array $field): array
    {
        return $this->http->post("/documents/{$documentId}/fields", $field);
    }

    public function updateField(string $documentId, string $fieldId, array $data): array
    {
        return $this->http->patch("/documents/{$documentId}/fields/{$fieldId}", $data);
    }

    public function deleteField(string $documentId, string $fieldId): array
    {
        return $this->http->delete("/documents/{$documentId}/fields/{$fieldId}");
    }

    public function reorder(string $envelopeId, array $documentIds): array
    {
        return $this->http->post("/envelopes/{$envelopeId}/documents/reorder", [
            'documentIds' => $documentIds,
        ]);
    }
}
