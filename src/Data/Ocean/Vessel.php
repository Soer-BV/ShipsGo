<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

final class Vessel
{
    public function __construct(
        public readonly ?int $imo,
        public readonly string $name,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            imo: isset($data['imo']) ? (int) $data['imo'] : null,
            name: (string) ($data['name'] ?? ''),
        );
    }
}
