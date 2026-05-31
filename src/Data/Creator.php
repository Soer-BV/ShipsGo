<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data;

final class Creator
{
    public function __construct(
        public readonly string $name,
        public readonly string $email,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            name: (string) ($data['name'] ?? ''),
            email: (string) ($data['email'] ?? ''),
        );
    }
}
