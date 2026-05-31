<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

final class RouteEndpoint
{
    public function __construct(
        public readonly Location $location,
        public readonly ?string $date,
        public readonly ?string $dateInitial,
    ) {}

    /**
     * @param array<string, mixed> $data
     * @param string $dateKey e.g. 'date_of_loading' or 'date_of_discharge'
     */
    public static function fromArray(array $data, string $dateKey): self
    {
        $initialKey = $dateKey . '_initial';
        return new self(
            location: Location::fromArray((array) ($data['location'] ?? [])),
            date: isset($data[$dateKey]) ? (string) $data[$dateKey] : null,
            dateInitial: isset($data[$initialKey]) ? (string) $data[$initialKey] : null,
        );
    }
}
