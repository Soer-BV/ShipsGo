<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Resources\Ocean;

use SoerBV\Shipsgo\Data\ListMeta;
use SoerBV\Shipsgo\Data\Ocean\Carrier;
use SoerBV\Shipsgo\Data\PaginatedList;
use SoerBV\Shipsgo\Http\HttpClient;

final class Carriers
{
    public function __construct(private readonly HttpClient $http) {}

    /**
     * List supported ocean carriers.
     *
     * @param array<string, mixed> $filters
     * @return PaginatedList<Carrier>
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

        $response = $this->http->get('/ocean/carriers', $query);

        $items = array_map(
            fn (array $r) => Carrier::fromArray($r),
            (array) ($response->body['carriers'] ?? []),
        );

        return new PaginatedList(
            data: $items,
            meta: ListMeta::fromArray((array) ($response->body['meta'] ?? [])),
            credits: $response->credits,
        );
    }
}
