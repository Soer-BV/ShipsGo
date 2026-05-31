<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Air;

final class Route
{
    public function __construct(
        public readonly ?RouteEndpoint $origin,
        public readonly ?RouteEndpoint $destination,
        public readonly ?int $transshipmentCount,
        public readonly ?int $transitTimeSeconds,
        public readonly ?int $transitPercentage,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            origin: isset($data['origin']) ? RouteEndpoint::fromArray((array) $data['origin'], 'date_of_dep') : null,
            destination: isset($data['destination']) ? RouteEndpoint::fromArray((array) $data['destination'], 'date_of_rcf') : null,
            transshipmentCount: isset($data['ts_count']) ? (int) $data['ts_count'] : null,
            transitTimeSeconds: isset($data['transit_time']) ? (int) $data['transit_time'] : null,
            transitPercentage: isset($data['transit_percentage']) ? (int) $data['transit_percentage'] : null,
        );
    }
}
