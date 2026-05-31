<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

use SoerBV\Shipsgo\Data\Country;

final class Location
{
    public function __construct(
        public readonly string $code,
        public readonly string $name,
        public readonly string $timezone,
        public readonly Country $country,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            code: (string) ($data['code'] ?? ''),
            name: (string) ($data['name'] ?? ''),
            timezone: (string) ($data['timezone'] ?? ''),
            country: Country::fromArray((array) ($data['country'] ?? [])),
        );
    }
}
