<?php

declare(strict_types=1);

namespace SoerBV\Shipsgo\Enums;

enum EntityStatus: string
{
    case Active = 'ACTIVE';
    case Passive = 'PASSIVE';
}
