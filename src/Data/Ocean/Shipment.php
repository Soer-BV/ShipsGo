<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Data\Ocean;

use SoerBV\Shipsgo\Data\Creator;
use SoerBV\Shipsgo\Data\Follower;
use SoerBV\Shipsgo\Data\Tag;
use SoerBV\Shipsgo\Enums\Ocean\ShipmentStatus;

final class Shipment
{
    /**
     * @param list<Container> $containers
     * @param array<string, string> $tokens
     * @param list<Follower> $followers
     * @param list<Tag> $tags
     */
    public function __construct(
        public readonly int $id,
        public readonly ?string $reference,
        public readonly ?string $bookingNumber,
        public readonly ?string $containerNumber,
        public readonly int $containerCount,
        public readonly ?CarrierRef $carrier,
        public readonly ShipmentStatus $status,
        public readonly ?Route $route,
        public readonly array $containers,
        public readonly array $tokens,
        public readonly Creator $creator,
        public readonly array $followers,
        public readonly array $tags,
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
            bookingNumber: isset($data['booking_number']) ? (string) $data['booking_number'] : null,
            containerNumber: isset($data['container_number']) ? (string) $data['container_number'] : null,
            containerCount: (int) ($data['container_count'] ?? 0),
            carrier: isset($data['carrier']) ? CarrierRef::fromArray((array) $data['carrier']) : null,
            status: ShipmentStatus::tryFrom((string) ($data['status'] ?? '')) ?? ShipmentStatus::New,
            route: isset($data['route']) ? Route::fromArray((array) $data['route']) : null,
            containers: array_map(fn ($c) => Container::fromArray((array) $c), (array) ($data['containers'] ?? [])),
            tokens: array_map('strval', (array) ($data['tokens'] ?? [])),
            creator: Creator::fromArray((array) ($data['creator'] ?? [])),
            followers: array_map(fn ($f) => Follower::fromArray((array) $f), (array) ($data['followers'] ?? [])),
            tags: array_map(fn ($t) => Tag::fromArray((array) $t), (array) ($data['tags'] ?? [])),
            createdAt: (string) ($data['created_at'] ?? ''),
            updatedAt: (string) ($data['updated_at'] ?? ''),
            checkedAt: isset($data['checked_at']) ? (string) $data['checked_at'] : null,
            discardedAt: isset($data['discarded_at']) ? (string) $data['discarded_at'] : null,
        );
    }
}
