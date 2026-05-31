<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Resources\Air;

use SoerBV\Shipsgo\Data\Air\GeoJson;
use SoerBV\Shipsgo\Data\Air\Shipment;
use SoerBV\Shipsgo\Data\Air\ShipmentSummary;
use SoerBV\Shipsgo\Data\Follower;
use SoerBV\Shipsgo\Data\ListMeta;
use SoerBV\Shipsgo\Data\PaginatedList;
use SoerBV\Shipsgo\Data\Tag;
use SoerBV\Shipsgo\Http\HttpClient;

final class Shipments
{
    public function __construct(private readonly HttpClient $http) {}

    /**
     * Create a new air shipment.
     *
     * @param list<string> $followers Email addresses subscribed to notifications.
     * @param list<string> $tags Labels for the shipment.
     */
    public function create(
        string $awbNumber,
        ?string $reference = null,
        array $followers = [],
        array $tags = [],
    ): Shipment {
        $body = ['awb_number' => $awbNumber];
        if ($reference !== null) $body['reference'] = $reference;
        if ($followers !== []) $body['followers'] = array_values($followers);
        if ($tags !== []) $body['tags'] = array_values($tags);

        $response = $this->http->post('/air/shipments', $body);

        return Shipment::fromArray((array) $response->body['shipment']);
    }

    /**
     * List air shipments.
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

        $response = $this->http->get('/air/shipments', $query);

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
        $response = $this->http->get("/air/shipments/{$shipmentId}");

        return Shipment::fromArray((array) $response->body['shipment']);
    }

    /**
     * Look up a full shipment by its AWB number. Returns null if no shipment matches.
     * Performs two API calls (list + get) when a match is found.
     */
    public function findByAwbNumber(string $awbNumber): ?Shipment
    {
        $page = $this->list(filters: ['awb_number' => "eq:{$awbNumber}"], take: 1);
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
        $response = $this->http->patch("/air/shipments/{$shipmentId}", ['reference' => $reference]);

        return Shipment::fromArray((array) $response->body['shipment']);
    }

    public function delete(int $shipmentId): void
    {
        $this->http->delete("/air/shipments/{$shipmentId}");
    }

    public function geojson(int $shipmentId): GeoJson
    {
        $response = $this->http->get("/air/shipments/{$shipmentId}/geojson");

        return GeoJson::fromArray((array) $response->body['geojson']);
    }

    public function addTag(int $shipmentId, string $tag): Tag
    {
        $response = $this->http->post("/air/shipments/{$shipmentId}/tags", ['tag' => $tag]);

        return Tag::fromArray((array) $response->body['tag']);
    }

    public function removeTag(int $shipmentId, int $tagId): void
    {
        $this->http->delete("/air/shipments/{$shipmentId}/tags/{$tagId}");
    }

    public function addFollower(int $shipmentId, string $email): Follower
    {
        $response = $this->http->post("/air/shipments/{$shipmentId}/followers", ['follower' => $email]);

        return Follower::fromArray((array) $response->body['follower']);
    }

    public function removeFollower(int $shipmentId, int $followerId): void
    {
        $this->http->delete("/air/shipments/{$shipmentId}/followers/{$followerId}");
    }
}
