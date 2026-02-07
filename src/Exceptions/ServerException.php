<?php

declare(strict_types=1);

namespace Authensure\Exceptions;

class ServerException extends AuthensureException
{
    public function __construct(
        string $message = 'Server error',
        ?string $errorCode = null,
        ?int $statusCode = 500,
        ?array $details = null
    ) {
        parent::__construct($message, $errorCode, $statusCode, $details);
    }
}
