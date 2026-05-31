<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Air;

use SoerBV\Shipsgo\Data\Creator;
use SoerBV\Shipsgo\Data\Follower;
use SoerBV\Shipsgo\Data\Tag;
use SoerBV\Shipsgo\Enums\Air\ShipmentStatus;

final class Shipment
{
    /**
     * @param array<string, int> $statusExtended
     * @param list<Movement> $movements
     * @param array<string, string> $tokens
     * @param list<Follower> $followers
     * @param list<Tag> $tags
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $reference,
        public readonly string $awbNumber,
        public readonly ?AirlineRef $airline,
        public readonly Cargo $cargo,
        public readonly ShipmentStatus $status,
        public readonly bool $statusSplit,
        public readonly array $statusExtended,
        public readonly ?Route $route,
        public readonly array $movements,
        public readonly array $tokens,
        public readonly array $followers,
        public readonly array $tags,
        public readonly Creator $creator,
        public readonly string $createdAt,
        public readonly string $updatedAt,
        public readonly ?string $checkedAt,
        public readonly ?string $discardedAt,
    ) {}

    /**
     * @param array<string, mixed> $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            id: (int) $data['id'],
            reference: isset($data['reference']) ? (string) $data['reference'] : null,
            awbNumber: (string) $data['awb_number'],
            airline: isset($data['airline']) ? AirlineRef::fromArray((array) $data['airline']) : null,
            cargo: Cargo::fromArray((array) ($data['cargo'] ?? [])),
            status: ShipmentStatus::from((string) $data['status']),
            statusSplit: (bool) ($data['status_split'] ?? false),
            statusExtended: array_map('intval', (array) ($data['status_extended'] ?? [])),
            route: isset($data['route']) ? Route::fromArray((array) $data['route']) : null,
            movements: array_map(fn ($m) => Movement::fromArray((array) $m), (array) ($data['movements'] ?? [])),
            tokens: array_map('strval', (array) ($data['tokens'] ?? [])),
            followers: array_map(fn ($f) => Follower::fromArray((array) $f), (array) ($data['followers'] ?? [])),
            tags: array_map(fn ($t) => Tag::fromArray((array) $t), (array) ($data['tags'] ?? [])),
            creator: Creator::fromArray((array) ($data['creator'] ?? [])),
            createdAt: (string) ($data['created_at'] ?? ''),
            updatedAt: (string) ($data['updated_at'] ?? ''),
            checkedAt: isset($data['checked_at']) ? (string) $data['checked_at'] : null,
            discardedAt: isset($data['discarded_at']) ? (string) $data['discarded_at'] : null,
        );
    }
}
