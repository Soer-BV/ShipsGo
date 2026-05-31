<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data;

final class Country
{
    public function __construct(
        public readonly string $code,
        public readonly string $name,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) ($data['code'] ?? ''),
            name: (string) ($data['name'] ?? ''),
        );
    }
}
