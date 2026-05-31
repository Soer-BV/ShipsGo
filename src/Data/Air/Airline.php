<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Air;

use SoerBV\Shipsgo\Enums\EntityStatus;

final class Airline
{
    /**
     * @param list<string> $prefixes
     */
    public function __construct(
        public readonly string $iata,
        public readonly string $name,
        public readonly EntityStatus $status,
        public readonly array $prefixes,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            iata: (string) $data['iata'],
            name: (string) $data['name'],
            status: EntityStatus::from((string) $data['status']),
            prefixes: array_values(array_map('strval', (array) ($data['prefixes'] ?? []))),
        );
    }
}
