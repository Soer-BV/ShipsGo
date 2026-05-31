<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Resources\Air;

use SoerBV\Shipsgo\Data\Air\Airline;
use SoerBV\Shipsgo\Data\ListMeta;
use SoerBV\Shipsgo\Data\PaginatedList;
use SoerBV\Shipsgo\Http\HttpClient;

final class Airlines
{
    public function __construct(private readonly HttpClient $http) {}

    /**
     * List supported airlines.
     *
     * @param array<string, mixed> $filters Filter map, e.g. ['status' => 'eq:ACTIVE']
     * @return PaginatedList<Airline>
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

        $response = $this->http->get('/air/airlines', $query);

        $items = array_map(
            fn (array $r) => Airline::fromArray($r),
            (array) ($response->body['airlines'] ?? []),
        );

        return new PaginatedList(
            data: $items,
            meta: ListMeta::fromArray((array) ($response->body['meta'] ?? [])),
            credits: $response->credits,
        );
    }
}
