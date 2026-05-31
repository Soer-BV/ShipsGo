<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

/**
 * Minimal carrier reference embedded inside a shipment.
 */
final class CarrierRef
{
    public function __construct(
        public readonly string $scac,
        public readonly string $name,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            scac: (string) ($data['scac'] ?? ''),
            name: (string) ($data['name'] ?? ''),
        );
    }
}
