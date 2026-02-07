<?php

declare(strict_types=1);

namespace Authensure\Tests;

use Authensure\Client;
use Authensure\Configuration;
use Authensure\Resources\Envelopes;
use Authensure\Resources\Documents;
use Authensure\Resources\Webhooks;
use PHPUnit\Framework\TestCase;

class ClientTest extends TestCase
{
    public function testClientWithApiKey(): void
    {
        $client = Client::withApiKey('test_api_key');
        
        $this->assertInstanceOf(Client::class, $client);
        $this->assertEquals('test_api_key', $client->getConfig()->getApiKey());
    }

    public function testClientWithAccessToken(): void
    {
        $client = Client::withAccessToken('test_token');
        
        $this->assertInstanceOf(Client::class, $client);
        $this->assertEquals('test_token', $client->getConfig()->getAccessToken());
    }

    public function testClientHasEnvelopesResource(): void
    {
        $client = Client::withApiKey('test_api_key');
        
        $this->assertInstanceOf(Envelopes::class, $client->envelopes);
    }

    public function testClientHasDocumentsResource(): void
    {
        $client = Client::withApiKey('test_api_key');
        
        $this->assertInstanceOf(Documents::class, $client->documents);
    }

    public function testClientHasWebhooksResource(): void
    {
        $client = Client::withApiKey('test_api_key');
        
        $this->assertInstanceOf(Webhooks::class, $client->webhooks);
    }
}
