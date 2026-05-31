<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

use SoerBV\Shipsgo\Enums\MovementStatus;
use SoerBV\Shipsgo\Enums\Ocean\MovementEvent;

final class Movement
{
    public function __construct(
        public readonly MovementEvent $event,
        public readonly MovementStatus $status,
        public readonly ?Location $location,
        public readonly ?Vessel $vessel,
        public readonly ?string $voyage,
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
            location: isset($data['location']) ? Location::fromArray((array) $data['location']) : null,
            vessel: isset($data['vessel']) ? Vessel::fromArray((array) $data['vessel']) : null,
            voyage: isset($data['voyage']) ? (string) $data['voyage'] : null,
            timestamp: (string) ($data['timestamp'] ?? ''),
        );
    }
}
