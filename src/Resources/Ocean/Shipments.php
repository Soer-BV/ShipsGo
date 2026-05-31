<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Resources\Ocean;

use InvalidArgumentException;
use SoerBV\Shipsgo\Data\Follower;
use SoerBV\Shipsgo\Data\ListMeta;
use SoerBV\Shipsgo\Data\Ocean\GeoJson;
use SoerBV\Shipsgo\Data\Ocean\Shipment;
use SoerBV\Shipsgo\Data\Ocean\ShipmentSummary;
use SoerBV\Shipsgo\Data\PaginatedList;
use SoerBV\Shipsgo\Data\Tag;
use SoerBV\Shipsgo\Http\HttpClient;

final class Shipments
{
    public function __construct(private readonly HttpClient $http) {}

    /**
     * Create a new ocean shipment. Either containerNumber or bookingNumber must be provided.
     *
     * @param list<string> $followers
     * @param list<string> $tags
     */
    public function create(
        ?string $containerNumber = null,
        ?string $bookingNumber = null,
        ?string $carrier = null,
        ?string $reference = null,
        array $followers = [],
        array $tags = [],
    ): Shipment {
        if ($containerNumber === null && $bookingNumber === null) {
            throw new InvalidArgumentException('Either containerNumber or bookingNumber must be provided.');
        }

        $body = [];
        if ($containerNumber !== null) $body['container_number'] = $containerNumber;
        if ($bookingNumber !== null) $body['booking_number'] = $bookingNumber;
        if ($carrier !== null) $body['carrier'] = $carrier;
        if ($reference !== null) $body['reference'] = $reference;
        if ($followers !== []) $body['followers'] = array_values($followers);
        if ($tags !== []) $body['tags'] = array_values($tags);

        $response = $this->http->post('/ocean/shipments', $body);

        return Shipment::fromArray((array) $response->body['shipment']);
    }

    /**
     * List ocean shipments.
     *
     * @param array<string, mixed> $filters
     * @return PaginatedList<ShipmentSummary>
     */
    public function list(
        array $filters = [],
        ?string $orderBy = null,
        int $skip = 0,
        int $take = 25,
    ): PaginatedList {
        $query = ['skip' => $skip, 'take' => $take];
        if ($filters !== []) {
            $query['filters'] = $filters;
        }
        if ($orderBy !== null) {
            $query['order_by'] = $orderBy;
        }

        $response = $this->http->get('/ocean/shipments', $query);

        $items = array_map(
            fn (array $r) => ShipmentSummary::fromArray($r),
            (array) ($response->body['shipments'] ?? []),
        );

        return new PaginatedList(
            data: $items,
            meta: ListMeta::fromArray((array) ($response->body['meta'] ?? [])),
            credits: $response->credits,
        );
    }

    public function get(int $shipmentId): Shipment
    {
        $response = $this->http->get("/ocean/shipments/{$shipmentId}");

        return Shipment::fromArray((array) $response->body['shipment']);
    }

    /**
     * Look up a full shipment by its container number. Returns null if no shipment matches.
     * Performs two API calls (list + get) when a match is found.
     */
    public function findByContainerNumber(string $containerNumber): ?Shipment
    {
        return $this->findOneFullBy('container_number', $containerNumber);
    }

    /**
     * Look up a full shipment by its booking number. Returns null if no shipment matches.
     * Performs two API calls (list + get) when a match is found.
     */
    public function findByBookingNumber(string $bookingNumber): ?Shipment
    {
        return $this->findOneFullBy('booking_number', $bookingNumber);
    }

    private function findOneFullBy(string $field, string $value): ?Shipment
    {
        $page = $this->list(filters: [$field => "eq:{$value}"], take: 1);
        $summary = $page->data[0] ?? null;
        if ($summary === null) {
            return null;
        }

        return $this->get($summary->id);
    }

    /**
     * Update a shipment's reference. The only field the API accepts for PATCH today.
     */
    public function update(int $shipmentId, string $reference): Shipment
    {
        $response = $this->http->patch("/ocean/shipments/{$shipmentId}", ['reference' => $reference]);

        return Shipment::fromArray((array) $response->body['shipment']);
    }

    public function delete(int $shipmentId): void
    {
        $this->http->delete("/ocean/shipments/{$shipmentId}");
    }

    public function geojson(int $shipmentId): GeoJson
    {
        $response = $this->http->get("/ocean/shipments/{$shipmentId}/geojson");

        return GeoJson::fromArray((array) $response->body['geojson']);
    }

    public function addTag(int $shipmentId, string $tag): Tag
    {
        $response = $this->http->post("/ocean/shipments/{$shipmentId}/tags", ['tag' => $tag]);

        return Tag::fromArray((array) $response->body['tag']);
    }

    public function removeTag(int $shipmentId, int $tagId): void
    {
        $this->http->delete("/ocean/shipments/{$shipmentId}/tags/{$tagId}");
    }

    public function addFollower(int $shipmentId, string $email): Follower
    {
        $response = $this->http->post("/ocean/shipments/{$shipmentId}/followers", ['follower' => $email]);

        return Follower::fromArray((array) $response->body['follower']);
    }

    public function removeFollower(int $shipmentId, int $followerId): void
    {
        $this->http->delete("/ocean/shipments/{$shipmentId}/followers/{$followerId}");
    }
}
