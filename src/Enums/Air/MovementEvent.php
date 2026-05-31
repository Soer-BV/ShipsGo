<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Enums\Air;

enum MovementEvent: string
{
    case ReceivedFromShipper = 'RCS';
    case Manifested = 'MAN';
    case Departed = 'DEP';
    case Arrived = 'ARR';
    case ReceivedFromFlight = 'RCF';
    case Delivered = 'DLV';
}
