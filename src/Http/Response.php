<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Http;

/**
 * Internal HTTP response. Resource classes consume this and return DTOs.
 *
 * @internal
 */
final class Response
{
    /**
     * @param array<string, mixed> $body
     * @param array<string, list<string>> $headers
     */
    public function __construct(
        public readonly int $statusCode,
        public readonly array $body,
        public readonly array $headers,
        public readonly Credits $credits,
    ) {}
}
