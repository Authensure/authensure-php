<?php

declare(strict_types=1);

namespace Authensure\Tests;

use Authensure\Exceptions\AuthensureException;
use Authensure\Resources\Webhooks;
use PHPUnit\Framework\TestCase;

class WebhooksTest extends TestCase
{
    public function testVerifySignatureValid(): void
    {
        $payload = '{"event":"envelope.signed","data":{}}';
        $secret = 'whsec_test_secret';
        $expectedSig = hash_hmac('sha256', $payload, $secret);
        $signature = 'sha256=' . $expectedSig;

        $this->assertTrue(Webhooks::verifySignature($payload, $signature, $secret));
    }

    public function testVerifySignatureInvalid(): void
    {
        $payload = '{"event":"envelope.signed","data":{}}';
        $secret = 'whsec_test_secret';
        $signature = 'sha256=invalid_signature';

        $this->assertFalse(Webhooks::verifySignature($payload, $signature, $secret));
    }

    public function testVerifySignatureWithoutPrefix(): void
    {
        $payload = '{"event":"envelope.signed","data":{}}';
        $secret = 'whsec_test_secret';
        $signature = hash_hmac('sha256', $payload, $secret);

        $this->assertTrue(Webhooks::verifySignature($payload, $signature, $secret));
    }

    public function testConstructEventValid(): void
    {
        $payload = '{"event":"envelope.signed","data":{"envelopeId":"env_123"}}';
        $secret = 'whsec_test_secret';
        $signature = 'sha256=' . hash_hmac('sha256', $payload, $secret);

        $event = Webhooks::constructEvent($payload, $signature, $secret);

        $this->assertEquals('envelope.signed', $event['event']);
        $this->assertEquals('env_123', $event['data']['envelopeId']);
    }

    public function testConstructEventInvalidSignature(): void
    {
        $payload = '{"event":"envelope.signed","data":{}}';
        $secret = 'whsec_test_secret';
        $signature = 'sha256=invalid';

        $this->expectException(AuthensureException::class);
        $this->expectExceptionMessage('Invalid webhook signature');

        Webhooks::constructEvent($payload, $signature, $secret);
    }
}
