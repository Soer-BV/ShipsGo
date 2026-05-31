<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Resources;

use SoerBV\Shipsgo\Http\HttpClient;
use SoerBV\Shipsgo\Resources\Air\Airlines;
use SoerBV\Shipsgo\Resources\Air\Shipments;

final class Air
{
    public readonly Airlines $airlines;
    public readonly Shipments $shipments;

    public function __construct(HttpClient $http)
    {
        $this->airlines = new Airlines($http);
        $this->shipments = new Shipments($http);
    }
}
