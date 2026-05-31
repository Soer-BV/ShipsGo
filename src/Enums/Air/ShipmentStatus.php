<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Enums\Air;

enum ShipmentStatus: string
{
    case New = 'NEW';
    case InProgress = 'INPROGRESS';
    case Booked = 'BOOKED';
    case EnRoute = 'EN_ROUTE';
    case Landed = 'LANDED';
    case Delivered = 'DELIVERED';
    case Untracked = 'UNTRACKED';
}
