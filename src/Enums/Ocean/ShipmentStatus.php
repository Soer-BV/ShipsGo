<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Enums\Ocean;

enum ShipmentStatus: string
{
    case New = 'NEW';
    case InProgress = 'INPROGRESS';
    case Booked = 'BOOKED';
    case Loaded = 'LOADED';
    case Sailing = 'SAILING';
    case Arrived = 'ARRIVED';
    case Discharged = 'DISCHARGED';
    case Untracked = 'UNTRACKED';
}
