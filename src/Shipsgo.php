<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo;

use SoerBV\Shipsgo\Http\Credits;
use SoerBV\Shipsgo\Http\HttpClient;
use SoerBV\Shipsgo\Resources\Air;
use SoerBV\Shipsgo\Resources\Ocean;

/**
 * Main entry point.
 *
 *     $shipsgo = new Shipsgo('SHIPSGO_TOKEN');
 *     $shipment = $shipsgo->ocean->shipments->get(123);
 *     $airlines = $shipsgo->air->airlines->list();
 */
final class Shipsgo
{
    public readonly Air $air;
    public readonly Ocean $ocean;

    private readonly HttpClient $http;

    public function __construct(string|Config $token)
    {
        $config = $token instanceof Config ? $token : new Config($token);
        $this->http = new HttpClient($config);
        $this->air = new Air($this->http);
        $this->ocean = new Ocean($this->http);
    }

    /**
     * Credits cost and remaining balance from the most recent API call.
     */
    public function lastCredits(): ?Credits
    {
        return $this->http->lastCredits;
    }
}
