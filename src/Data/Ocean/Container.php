<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

use SoerBV\Shipsgo\Enums\Ocean\ContainerStatus;

final class Container
{
    /**
     * @param list<Movement> $movements
     */
    public function __construct(
        public readonly string $number,
        public readonly ContainerStatus $status,
        public readonly ?int $size,
        public readonly ?string $type,
        public readonly array $movements,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            number: (string) $data['number'],
            status: ContainerStatus::tryFrom((string) ($data['status'] ?? '')) ?? ContainerStatus::Unknown,
            size: isset($data['size']) ? (int) $data['size'] : null,
            type: isset($data['type']) ? (string) $data['type'] : null,
            movements: array_map(fn ($m) => Movement::fromArray((array) $m), (array) ($data['movements'] ?? [])),
        );
    }
}
