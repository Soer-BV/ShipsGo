<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Resources;

use SoerBV\Shipsgo\Http\HttpClient;
use SoerBV\Shipsgo\Resources\Ocean\Carriers;
use SoerBV\Shipsgo\Resources\Ocean\Shipments;

final class Ocean
{
    public readonly Carriers $carriers;
    public readonly Shipments $shipments;

    public function __construct(HttpClient $http)
    {
        $this->carriers = new Carriers($http);
        $this->shipments = new Shipments($http);
    }
}
