<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Exceptions;

class ApiException extends ShipsgoException
{
    /**
     * @param array<string, list<string>> $headers
     * @param array<string, mixed>|null $body
     */
    public function __construct(
        public readonly int $statusCode,
        public readonly array $headers,
        public readonly ?array $body,
        public readonly string $rawBody,
        string $message,
    ) {
        parent::__construct($message, $statusCode);
    }

    /**
     * @param array<string, list<string>> $headers
     * @param array<string, mixed>|null $body
     */
    public static function fromStatus(int $statusCode, array $headers, ?array $body, string $rawBody): self
    {
        $message = self::extractMessage($body, $statusCode);

        $class = match (true) {
            $statusCode === 401 => AuthenticationException::class,
            $statusCode === 402 => InsufficientCreditsException::class,
            $statusCode === 403 => PermissionException::class,
            $statusCode === 404 => NotFoundException::class,
            $statusCode === 409 => ConflictException::class,
            $statusCode === 422 => ValidationException::class,
            $statusCode === 429 => RateLimitException::class,
            $statusCode >= 500 => ServerException::class,
            default => self::class,
        };

        return new $class($statusCode, $headers, $body, $rawBody, $message);
    }

    /**
     * @param array<string, mixed>|null $body
     */
    private static function extractMessage(?array $body, int $statusCode): string
    {
        if (is_array($body)) {
            foreach (['message', 'error', 'detail'] as $key) {
                if (isset($body[$key]) && is_string($body[$key]) && $body[$key] !== '') {
                    return $body[$key];
                }
            }
        }

        return "Shipsgo API error (HTTP {$statusCode})";
    }
}
