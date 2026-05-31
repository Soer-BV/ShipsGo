<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Enums\Ocean;

enum MovementEvent: string
{
    case EmptyShipper = 'EMSH';
    case GateIn = 'GTIN';
    case Loaded = 'LOAD';
    case Departed = 'DEPA';
    case Arrived = 'ARRV';
    case Discharged = 'DISC';
    case GateOut = 'GTOT';
    case EmptyReturn = 'EMRT';
}
