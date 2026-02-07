<?php

declare(strict_types=1);

namespace Authensure\Exceptions;

class ValidationException extends AuthensureException
{
    protected array $validationErrors;

    public function __construct(
        string $message = 'Validation failed',
        ?string $errorCode = null,
        ?int $statusCode = 422,
        ?array $details = null,
        array $validationErrors = []
    ) {
        parent::__construct($message, $errorCode, $statusCode, $details);
        $this->validationErrors = $validationErrors;
    }

    public function getValidationErrors(): array
    {
        return $this->validationErrors;
    }
}
