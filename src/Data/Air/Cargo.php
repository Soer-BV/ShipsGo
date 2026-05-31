<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Air;

final class Cargo
{
    public function __construct(
        public readonly ?int $pieces,
        public readonly ?float $weight,
        public readonly ?float $volume,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            pieces: isset($data['pieces']) ? (int) $data['pieces'] : null,
            weight: isset($data['weight']) ? (float) $data['weight'] : null,
            volume: isset($data['volume']) ? (float) $data['volume'] : null,
        );
    }
}
