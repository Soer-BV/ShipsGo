<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Air;

use SoerBV\Shipsgo\Enums\Air\MovementEvent;
use SoerBV\Shipsgo\Enums\MovementStatus;

final class Movement
{
    public function __construct(
        public readonly MovementEvent $event,
        public readonly MovementStatus $status,
        public readonly Cargo $cargo,
        public readonly ?Location $location,
        public readonly ?string $flight,
        public readonly string $timestamp,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            event: MovementEvent::from((string) $data['event']),
            status: MovementStatus::from((string) $data['status']),
            cargo: Cargo::fromArray((array) ($data['cargo'] ?? [])),
            location: isset($data['location']) ? Location::fromArray((array) $data['location']) : null,
            flight: isset($data['flight']) ? (string) $data['flight'] : null,
            timestamp: (string) ($data['timestamp'] ?? ''),
        );
    }
}
