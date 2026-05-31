<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

use SoerBV\Shipsgo\Enums\EntityStatus;

final class Carrier
{
    public function __construct(
        public readonly string $scac,
        public readonly string $name,
        public readonly EntityStatus $status,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            scac: (string) $data['scac'],
            name: (string) $data['name'],
            status: EntityStatus::from((string) $data['status']),
        );
    }
}
