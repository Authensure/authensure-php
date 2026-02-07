<?php

declare(strict_types=1);

namespace Authensure\Exceptions;

use Exception;
use Throwable;

class AuthensureException extends Exception
{
    protected ?string $errorCode;
    protected ?int $statusCode;
    protected ?array $details;

    public function __construct(
        string $message = '',
        ?string $errorCode = null,
        ?int $statusCode = null,
        ?array $details = null,
        ?Throwable $previous = null
    ) {
        parent::__construct($message, 0, $previous);
        $this->errorCode = $errorCode;
        $this->statusCode = $statusCode;
        $this->details = $details;
    }

    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    public function getStatusCode(): ?int
    {
        return $this->statusCode;
    }

    public function getDetails(): ?array
    {
        return $this->details;
    }

    public static function fromResponse(array $response, int $statusCode): self
    {
        $message = $response['message'] ?? $response['error'] ?? 'Unknown error';
        $code = $response['code'] ?? null;
        $details = $response['details'] ?? null;

        return match ($statusCode) {
            401 => new AuthenticationException($message, $code, $statusCode, $details),
            403 => new ForbiddenException($message, $code, $statusCode, $details),
            404 => new NotFoundException($message, $code, $statusCode, $details),
            422 => new ValidationException($message, $code, $statusCode, $details, $response['errors'] ?? []),
            429 => new RateLimitException($message, $code, $statusCode, $details, $response['retryAfter'] ?? null),
            500, 502, 503, 504 => new ServerException($message, $code, $statusCode, $details),
            default => new self($message, $code, $statusCode, $details),
        };
    }
}
