<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

/**
 * Raw GeoJSON FeatureCollection for an ocean shipment's route.
 * Features are kept as associative arrays — they are well-formed GeoJSON
 * and can be consumed directly by any GeoJSON-aware library or map renderer.
 */
final class GeoJson
{
    /**
     * @param list<array<string, mixed>> $features
     */
    public function __construct(
        public readonly string $type,
        public readonly array $features,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            type: (string) ($data['type'] ?? 'FeatureCollection'),
            features: array_values((array) ($data['features'] ?? [])),
        );
    }
}
