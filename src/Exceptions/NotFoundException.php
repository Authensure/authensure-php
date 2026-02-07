<?php

declare(strict_types=1);

namespace Authensure\Exceptions;

class NotFoundException extends AuthensureException
{
    public function __construct(
        string $message = 'Resource not found',
        ?string $errorCode = null,
        ?int $statusCode = 404,
        ?array $details = null
    ) {
        parent::__construct($message, $errorCode, $statusCode, $details);
    }
}
