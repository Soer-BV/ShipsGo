<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Air;

/**
 * Minimal airline reference embedded inside a shipment.
 */
final class AirlineRef
{
    public function __construct(
        public readonly string $iata,
        public readonly string $name,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            iata: (string) ($data['iata'] ?? ''),
            name: (string) ($data['name'] ?? ''),
        );
    }
}
