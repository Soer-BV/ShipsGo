<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Enums\Ocean;

enum ContainerStatus: string
{
    case EmptyShipper = 'EMPTY_SHIPPER';
    case GateIn = 'GATE_IN';
    case Loaded = 'LOADED';
    case Sailing = 'SAILING';
    case Arrived = 'ARRIVED';
    case Discharged = 'DISCHARGED';
    case GateOut = 'GATE_OUT';
    case EmptyReturn = 'EMPTY_RETURN';
    case Unknown = 'UNKNOWN';
}
