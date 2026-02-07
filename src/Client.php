<?php

declare(strict_types=1);

namespace Authensure;

use Authensure\Resources\Auth;
use Authensure\Resources\Envelopes;
use Authensure\Resources\Documents;
use Authensure\Resources\Templates;
use Authensure\Resources\Contacts;
use Authensure\Resources\Webhooks;
use Authensure\Resources\Users;
use Authensure\Resources\Organizations;
use Authensure\Resources\ApiKeys;
use Authensure\Resources\Teams;
use Authensure\Resources\Signatures;

class Client
{
    private Configuration $config;
    private HttpClient $httpClient;

    public readonly Auth $auth;
    public readonly Envelopes $envelopes;
    public readonly Documents $documents;
    public readonly Templates $templates;
    public readonly Contacts $contacts;
    public readonly Webhooks $webhooks;
    public readonly Users $users;
    public readonly Organizations $organizations;
    public readonly ApiKeys $apiKeys;
    public readonly Teams $teams;
    public readonly Signatures $signatures;

    public function __construct(?Configuration $config = null)
    {
        $this->config = $config ?? Authensure::getConfiguration();
        $this->httpClient = new HttpClient($this->config);
        $this->initializeResources();
    }

    public static function withApiKey(string $apiKey): self
    {
        $config = new Configuration();
        $config->setApiKey($apiKey);
        return new self($config);
    }

    public static function withAccessToken(string $accessToken): self
    {
        $config = new Configuration();
        $config->setAccessToken($accessToken);
        return new self($config);
    }

    private function initializeResources(): void
    {
        $this->auth = new Auth($this->httpClient);
        $this->envelopes = new Envelopes($this->httpClient);
        $this->documents = new Documents($this->httpClient);
        $this->templates = new Templates($this->httpClient);
        $this->contacts = new Contacts($this->httpClient);
        $this->webhooks = new Webhooks($this->httpClient);
        $this->users = new Users($this->httpClient);
        $this->organizations = new Organizations($this->httpClient);
        $this->apiKeys = new ApiKeys($this->httpClient);
        $this->teams = new Teams($this->httpClient);
        $this->signatures = new Signatures($this->httpClient);
    }

    public function getConfig(): Configuration
    {
        return $this->config;
    }

    public function getHttpClient(): HttpClient
    {
        return $this->httpClient;
    }
}
