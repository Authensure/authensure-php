<?php

declare(strict_types=1);

namespace Authensure\Exceptions;

class RateLimitException extends AuthensureException
{
    protected ?int $retryAfter;

    public function __construct(
        string $message = 'Rate limit exceeded',
        ?string $errorCode = null,
        ?int $statusCode = 429,
        ?array $details = null,
        ?int $retryAfter = null
    ) {
        parent::__construct($message, $errorCode, $statusCode, $details);
        $this->retryAfter = $retryAfter;
    }

    public function getRetryAfter(): ?int
    {
        return $this->retryAfter;
    }
}
