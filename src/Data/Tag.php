<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data;

final class Tag
{
    public function __construct(
        public readonly int $id,
        public readonly string $name,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            name: (string) $data['name'],
        );
    }
}
