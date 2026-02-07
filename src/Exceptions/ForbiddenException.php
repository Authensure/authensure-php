<?php

declare(strict_types=1);

namespace Authensure\Exceptions;

class ForbiddenException extends AuthensureException
{
    public function __construct(
        string $message = 'Access forbidden',
        ?string $errorCode = null,
        ?int $statusCode = 403,
        ?array $details = null
    ) {
        parent::__construct($message, $errorCode, $statusCode, $details);
    }
}
