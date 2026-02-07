<?php

declare(strict_types=1);

namespace Authensure\Exceptions;

class AuthenticationException extends AuthensureException
{
    public function __construct(
        string $message = 'Authentication failed',
        ?string $errorCode = null,
        ?int $statusCode = 401,
        ?array $details = null
    ) {
        parent::__construct($message, $errorCode, $statusCode, $details);
    }
}
