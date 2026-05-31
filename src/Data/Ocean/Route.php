<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

final class Route
{
    public function __construct(
        public readonly ?RouteEndpoint $portOfLoading,
        public readonly ?RouteEndpoint $portOfDischarge,
        public readonly ?int $transshipmentCount,
        public readonly ?int $transitTimeDays,
        public readonly ?int $transitPercentage,
        public readonly ?float $co2EmissionTons,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            portOfLoading: isset($data['port_of_loading']) ? RouteEndpoint::fromArray((array) $data['port_of_loading'], 'date_of_loading') : null,
            portOfDischarge: isset($data['port_of_discharge']) ? RouteEndpoint::fromArray((array) $data['port_of_discharge'], 'date_of_discharge') : null,
            transshipmentCount: isset($data['ts_count']) ? (int) $data['ts_count'] : null,
            transitTimeDays: isset($data['transit_time']) ? (int) $data['transit_time'] : null,
            transitPercentage: isset($data['transit_percentage']) ? (int) $data['transit_percentage'] : null,
            co2EmissionTons: isset($data['co2_emission']) ? (float) $data['co2_emission'] : null,
        );
    }
}
